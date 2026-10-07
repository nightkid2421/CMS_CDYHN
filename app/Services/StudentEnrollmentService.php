<?php

namespace App\Services;

use App\Models\AdmissionCandidate;
use App\Models\AdmissionFee;
use App\Models\FeeReceipt;
use App\Models\FeeCatalog;
use App\Models\FeeRevenueSource;
use App\Models\StudentDebt;
use App\Models\Notification;
use App\Models\Student;
use App\Models\StudentClass;
use App\Models\Batch;
use App\Models\StudentDocument;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class StudentEnrollmentService
{
    /**
     * Tự động sinh MSSV chính thức, xếp lớp theo ngành trong HSSV và chuyển giao hồ sơ
     * Áp dụng khi thí sinh đóng 1 trong 2 khoản (Học phí HOẶC Lệ phí) hoặc cả 2
     */
    public function findOrCreateStudent(AdmissionCandidate $candidate): Student
    {
        // 1. Kiểm tra xem Thí sinh này đã có hồ sơ Sinh viên chưa
        $existingFee = AdmissionFee::where('candidate_id', $candidate->id)->first();
        if ($existingFee && $existingFee->student_id) {
            $student = Student::find($existingFee->student_id);
            if ($student) {
                return $student;
            }
        }

        $student = null;
        if (!empty($candidate->id_number)) {
            $student = Student::where('id_number', $candidate->id_number)->first();
        }
        if (!$student && !empty($candidate->phone)) {
            $student = Student::where('phone', $candidate->phone)->first();
        }

        if ($student) {
            // Đã có sinh viên từ trước, cập nhật trạng thái
            if ($student->status !== 'dang_hoc') {
                $student->update(['status' => 'dang_hoc']);
            }
            $candidate->update(['crm_status' => AdmissionCandidate::STATUS_DA_TRUNG_TUYEN]);
            return $student;
        }

        // 2. Tự động sinh MSSV chính thức (SV2026xxxx)
        $studentCode = $this->generateStudentCode();

        // Tách họ và tên
        $nameParts = explode(' ', trim($candidate->full_name));
        $lastName = count($nameParts) > 1 ? array_pop($nameParts) : $candidate->full_name;
        $firstName = implode(' ', $nameParts);

        $gender = match(mb_strtolower(trim($candidate->gender ?? ''))) {
            'nam', 'male' => 'male',
            'nữ', 'nu', 'female' => 'female',
            default => 'female'
        };

        // Khóa đào tạo K26 (2026 - 2029)
        $batch = Batch::firstOrCreate(
            ['code' => 'K26'],
            ['name' => 'Khóa K26 (2026 - 2029)', 'academic_year' => '2026 - 2027', 'start_year' => 2026, 'end_year' => 2029, 'is_active' => true]
        );

        // Xác định Lớp học mặc định theo Ngành đào tạo
        $studentClass = $this->resolveClassByMajor($candidate->major_name, $batch);

        // 3. Tạo bản ghi Sinh viên chính thức trong module HSSV (Nằm trong K26 chung - Chưa phân lớp)
        $student = Student::create([
            'student_code' => $studentCode,
            'first_name' => $firstName ?: $lastName,
            'last_name' => $lastName,
            'full_name' => $candidate->full_name,
            'gender' => $gender,
            'birth_date' => $candidate->birth_date,
            'id_number' => $candidate->id_number,
            'phone' => $candidate->phone,
            'email' => $candidate->email,
            'address' => $candidate->address ?: $candidate->province,
            'permanent_address' => $candidate->permanent_address ?: ($candidate->address ?: $candidate->province),
            'enrollment_date' => now()->format('Y-m-d'),
            'class_id' => null, // Nằm trong danh sách K26 chung (chờ HSSV phân lớp)
            'batch_id' => $batch->id,
            'status' => 'dang_hoc',
            'created_by' => auth()->id(),
        ]);

        // 4. Sao chép checklist hồ sơ từ Tuyển sinh sang HSSV
        if ($candidate->documents) {
            foreach ($candidate->documents as $doc) {
                StudentDocument::create([
                    'student_id' => $student->id,
                    'document_name' => $doc->document_name,
                    'required' => true,
                    'submitted' => (bool)$doc->submitted,
                    'submitted_date' => $doc->submitted_at ? $doc->submitted_at->format('Y-m-d') : ($doc->submitted ? now()->format('Y-m-d') : null),
                    'note' => $doc->note,
                    'verified_by' => auth()->id(),
                ]);
            }
        }

        // 5. Cập nhật trạng thái CRM Tuyển sinh
        $candidate->update([
            'crm_status' => AdmissionCandidate::STATUS_DA_TRUNG_TUYEN,
        ]);

        // 6. Gửi thông báo đến phòng HSSV
        $hssvUsers = User::whereHas('modules', function ($q) {
            $q->where('code', 'HSSV')->orWhere('code', 'TCHC_HSSV');
        })->get();

        if ($hssvUsers->isNotEmpty()) {
            $className = $studentClass ? $studentClass->name : 'Chờ xếp lớp';
            $notif = Notification::create([
                'title' => "🎓 Sinh viên mới nhập học: {$candidate->full_name}",
                'body' => "Thí sinh {$candidate->full_name} đã nộp kinh phí nhập học (Mã SV: {$studentCode}) — Xếp vào Lớp: {$className}. Hồ sơ đã sẵn sàng bên HSSV & Kế toán!",
                'type' => 'action',
                'link' => route('hssv.students.show', $student->id),
                'module_source' => 'TUYEN_SINH',
                'module_target' => 'HSSV',
                'event_type' => 'student_enrolled',
            ]);
            foreach ($hssvUsers as $hu) {
                $notif->recipients()->create(['user_id' => $hu->id]);
            }
        }

        return $student;
    }

    /**
     * Ghi nhận khoản thu (Học phí HOẶC Lệ phí HOẶC Cả 2) & Cấp MSSV, Xếp Lớp & Đồng bộ Công nợ Lớp/Kỳ
     */
    public function recordFeeAndEnroll(AdmissionCandidate $candidate, array $feeData): AdmissionFee
    {
        return DB::transaction(function () use ($candidate, $feeData) {
            // 1. Luôn tự động cấp MSSV, tạo hồ sơ Sinh viên & Xếp vào Lớp tương ứng theo ngành
            $student = $this->findOrCreateStudent($candidate);

            // 2. Tìm hoặc khởi tạo bản ghi AdmissionFee
            $fee = AdmissionFee::firstOrNew(['candidate_id' => $candidate->id]);
            $fee->student_id = $student->id;

            if (!$fee->receipt_number) {
                $fee->receipt_number = AdmissionFee::generateReceiptNumber();
            }

            $feeType = $feeData['fee_type'] ?? 'full'; // 'full', 'tuition_only', 'other_fees_only'
            $payMethod = $feeData['payment_method'] ?? 'tien_mat';
            $payDate = $feeData['payment_date'] ?? now();
            $collectorId = auth()->id();

            $feeConfig = AdmissionFee::getFeeConfigByMajor($candidate->major_name);
            $tuitionRate = $feeConfig['tuition_fee'];

            if ($feeType === 'tuition_only' || ($feeType === 'full' && !empty($feeData['tuition_fee']))) {
                if (!$fee->tuition_receipt_number) {
                    $fee->tuition_receipt_number = AdmissionFee::generateTuitionReceiptNumber();
                }
                $fee->tuition_fee = floatval($feeData['tuition_fee'] ?? $tuitionRate);
                $fee->tuition_paid = true;
                $fee->tuition_paid_at = $payDate;
                $fee->tuition_payment_method = $payMethod;

                // Ghi sổ Phiếu thu Kế toán
                FeeReceipt::create([
                    'receipt_number' => $fee->tuition_receipt_number,
                    'student_id' => $student->id,
                    'class_id' => $student->class_id,
                    'candidate_id' => $candidate->id,
                    'payer_name' => $candidate->full_name,
                    'payer_phone' => $candidate->phone,
                    'amount' => floatval($feeData['tuition_paid'] ?? ($fee->tuition_fee - ($feeData['discount_amount'] ?? 0))),
                    'payment_method' => $payMethod,
                    'collector_id' => $collectorId,
                    'collected_at' => $payDate,
                    'content' => "Thu học phí Kỳ 1 — Ngành {$candidate->major_name}",
                    'status' => 'da_thu',
                ]);
            }

            if ($feeType === 'other_fees_only' || $feeType === 'full') {
                if (!$fee->other_fee_receipt_number) {
                    $fee->other_fee_receipt_number = AdmissionFee::generateOtherFeeReceiptNumber();
                }
                $fee->material_fee = floatval($feeData['material_fee'] ?? 1000000);
                $fee->admission_fee = floatval($feeData['admission_fee'] ?? 150000);
                $fee->student_card_fee = floatval($feeData['student_card_fee'] ?? 50000);
                $fee->health_check_fee = floatval($feeData['health_check_fee'] ?? 200000);
                $fee->practice_uniform_fee = floatval($feeData['practice_uniform_fee'] ?? 200000);
                $fee->uniform_fee = floatval($feeData['uniform_fee'] ?? 400000);
                $fee->insurance_fee = floatval($feeData['insurance_fee'] ?? 850000);
                $fee->other_fee_paid = true;
                $fee->other_fee_paid_at = $payDate;
                $fee->other_fee_payment_method = $payMethod;

                // Ghi sổ Phiếu thu Kế toán
                FeeReceipt::create([
                    'receipt_number' => $fee->other_fee_receipt_number,
                    'student_id' => $student->id,
                    'class_id' => $student->class_id,
                    'candidate_id' => $candidate->id,
                    'payer_name' => $candidate->full_name,
                    'payer_phone' => $candidate->phone,
                    'amount' => floatval($feeData['other_fee_paid'] ?? 2850000),
                    'payment_method' => $payMethod,
                    'collector_id' => $collectorId,
                    'collected_at' => $payDate,
                    'content' => "Thu 8 khoản Lệ phí đầu khóa — Ngành {$candidate->major_name}",
                    'status' => 'da_thu',
                ]);
            }

            $fee->discount_amount = floatval($feeData['discount_amount'] ?? 0);
            
            // Tính lại tổng tiền thực thu tích luỹ
            $calculatedTotal = 0;
            if ($fee->tuition_paid) {
                $calculatedTotal += ($fee->tuition_fee ?? $tuitionRate);
            }
            if ($fee->other_fee_paid) {
                $calculatedTotal += 2850000;
            }
            $calculatedTotal = max(0, $calculatedTotal - ($fee->discount_amount ?? 0));

            $fee->total_paid = $feeData['total_paid'] ?? $calculatedTotal;
            $fee->payment_method = $payMethod;
            $fee->payment_date = $payDate;
            $fee->collector_user_id = $collectorId;
            $fee->status = 'da_thu';
            $fee->note = $feeData['note'] ?? ($fee->note ?: 'Thu kinh phí nhập học');
            $fee->save();

            // 3. ĐỒNG BỘ CÔNG NỢ HỌC PHÍ KỲ I VÀO PHÂN HỆ THU THEO LỚP / KỲ
            $source = FeeRevenueSource::firstOrCreate(
                ['code' => 'HP_CHINH_QUY'],
                ['name' => 'Thu học phí chính quy', 'type' => 'hoc_phi', 'status' => 'active']
            );

            $catalog = FeeCatalog::firstOrCreate(
                ['code' => 'HP_KY_1'],
                [
                    'name' => 'Học phí Học kỳ I',
                    'source_id' => $source->id,
                    'semester_number' => 1,
                    'amount' => $tuitionRate,
                    'status' => 'active',
                ]
            );

            $discountAmount = $fee->discount_amount ?? 0;
            $netTuition = max(0, $tuitionRate - $discountAmount);

            $debt = StudentDebt::firstOrNew([
                'student_id' => $student->id,
                'semester_number' => 1,
            ]);

            $debt->class_id = $student->class_id;
            $debt->fee_catalog_id = $catalog->id;
            $debt->billing_period = 'Học phí Học kỳ I (Năm học 2026 - 2027)';
            $debt->original_amount = $tuitionRate;
            $debt->discount_amount = $discountAmount;
            $debt->payable_amount = $netTuition;
            $debt->due_date = now()->addDays(30);

            if ($fee->tuition_paid) {
                $debt->paid_amount = $netTuition;
                $debt->remaining_amount = 0;
                $debt->status = StudentDebt::STATUS_DA_HOAN_THANH;
            } else {
                $debt->paid_amount = 0;
                $debt->remaining_amount = $netTuition;
                $debt->status = StudentDebt::STATUS_CHUA_NOP;
            }
            $debt->save();

            return $fee;
        });
    }

    /**
     * Xác định Lớp học mặc định theo Ngành đào tạo
     */
    public function resolveClassByMajor(?string $majorName, Batch $batch): ?StudentClass
    {
        $major = trim($majorName ?? '');
        $classCode = match(true) {
            str_contains($major, 'Điều dưỡng') || str_contains($major, 'DD') => 'K26-DD1',
            str_contains($major, 'Dược') || str_contains($major, 'DUOC') => 'K26-DUOC1',
            str_contains($major, 'Y sĩ') || str_contains($major, 'YSI') => 'K26-YSI1',
            str_contains($major, 'Sắc đẹp') || str_contains($major, 'CSSD') => 'K26-CSSD1',
            str_contains($major, 'Y học cổ truyền') || str_contains($major, 'YHCT') => 'K26-YHCT1',
            default => 'K26-DUOC1'
        };

        $className = match($classCode) {
            'K26-DD1' => 'Cao đẳng Điều dưỡng K26 Lớp 1',
            'K26-DUOC1' => 'Cao đẳng Dược K26 Lớp 1',
            'K26-YSI1' => 'Cao đẳng Y sĩ đa khoa K26 Lớp 1',
            'K26-CSSD1' => 'Cao đẳng Chăm sóc sắc đẹp K26 Lớp 1',
            'K26-YHCT1' => 'Cao đẳng Y học cổ truyền K26 Lớp 1',
            default => 'Cao đẳng Dược K26 Lớp 1'
        };

        return StudentClass::firstOrCreate(
            ['code' => $classCode],
            [
                'name' => $className,
                'batch_id' => $batch->id,
                'status' => 'active',
                'capacity' => 40,
                'training_program' => 'Chính quy tập trung 03 năm',
            ]
        );
    }

    /**
     * Sinh mã sinh viên chuẩn SV2026xxxx
     */
    protected function generateStudentCode(): string
    {
        $year = date('Y');
        $prefix = 'SV' . $year;

        $latest = Student::withTrashed()
            ->where('student_code', 'LIKE', "{$prefix}%")
            ->orderBy('id', 'desc')
            ->first();

        if ($latest && preg_match('/SV' . $year . '(\d{4,6})/', $latest->student_code, $matches)) {
            $nextNumber = intval($matches[1]) + 1;
        } else {
            $nextNumber = 1;
        }

        return $prefix . str_pad((string)$nextNumber, 4, '0', STR_PAD_LEFT);
    }
}
