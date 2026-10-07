<?php

namespace App\Http\Controllers\KeToan;

use App\Http\Controllers\Controller;
use App\Models\Batch;
use App\Models\RetakeFee;
use App\Models\Student;
use App\Models\StudentClass;
use App\Models\Subject;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RetakeFeeController extends Controller
{
    /**
     * Danh sách & Thống kê Thu tiền Học lại, Thi lại, Học cải thiện
     */
    public function index(Request $request)
    {
        $query = RetakeFee::with(['student.studentClass', 'student.batch', 'studentClass', 'batch', 'subject', 'collector']);

        // Lọc theo Loại: Học lại / Thi lại / Cải thiện
        if ($request->filled('type') && $request->type !== 'all') {
            $query->where('type', $request->type);
        }

        // Lọc theo Khóa học (K24, K25, K26)
        if ($request->filled('batch_id') && $request->batch_id !== 'all') {
            $query->where(function ($q) use ($request) {
                $q->where('batch_id', $request->batch_id)
                  ->orWhereHas('student', fn($sq) => $sq->where('batch_id', $request->batch_id));
            });
        }

        // Lọc theo Lớp học
        if ($request->filled('class_id') && $request->class_id !== 'all') {
            $query->where(function ($q) use ($request) {
                $q->where('class_id', $request->class_id)
                  ->orWhereHas('student', fn($sq) => $sq->where('class_id', $request->class_id));
            });
        }

        // Lọc theo Trạng thái thu tiền
        if ($request->filled('status') && $request->status !== 'all') {
            $query->where('status', $request->status);
        }

        // Lọc theo Học kỳ
        if ($request->filled('semester_number')) {
            $query->where('semester_number', $request->semester_number);
        }

        // Tìm kiếm nhanh (MSSV, Họ tên, SĐT, Số phiếu thu, Tên môn học)
        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where(function ($q) use ($search) {
                $q->where('receipt_number', 'LIKE', "%{$search}%")
                  ->orWhere('subject_name', 'LIKE', "%{$search}%")
                  ->orWhere('subject_code', 'LIKE', "%{$search}%")
                  ->orWhereHas('student', function ($sq) use ($search) {
                      $sq->where('full_name', 'LIKE', "%{$search}%")
                        ->orWhere('student_code', 'LIKE', "%{$search}%")
                        ->orWhere('phone', 'LIKE', "%{$search}%");
                  });
            });
        }

        // 4 Thẻ KPI thống kê
        $totalHocLai = (clone $query)->where('type', RetakeFee::TYPE_HOC_LAI)->where('status', RetakeFee::STATUS_DA_THU)->sum('paid_amount');
        $totalThiLai = (clone $query)->where('type', RetakeFee::TYPE_THI_LAI)->where('status', RetakeFee::STATUS_DA_THU)->sum('paid_amount');
        $totalCaiThien = (clone $query)->where('type', RetakeFee::TYPE_CAI_THIEN)->where('status', RetakeFee::STATUS_DA_THU)->sum('paid_amount');
        $countCollected = (clone $query)->where('status', RetakeFee::STATUS_DA_THU)->count();
        $countPending = (clone $query)->where('status', RetakeFee::STATUS_CHUA_THU)->count();

        $stats = [
            'total_hoc_lai' => $totalHocLai,
            'total_thi_lai' => $totalThiLai,
            'total_cai_thien' => $totalCaiThien,
            'total_collected' => $totalHocLai + $totalThiLai + $totalCaiThien,
            'count_collected' => $countCollected,
            'count_pending' => $countPending,
        ];

        $batches = Batch::orderByDesc('start_year')->get();
        $classes = StudentClass::whereNull('parent_class_id')->orderBy('name')->get();
        $classesByMajor = $classes->groupBy('major_name');

        $fees = $query->orderByDesc('id')->paginate(20)->withQueryString();

        return view('ke-toan.retake-fees.index', compact(
            'fees',
            'stats',
            'batches',
            'classes',
            'classesByMajor'
        ));
    }

    /**
     * Màn hình Tạo phiếu thu tiền Học lại / Thi lại mới
     */
    public function create(Request $request)
    {
        $batches = Batch::orderByDesc('start_year')->get();
        $classes = StudentClass::whereNull('parent_class_id')->orderBy('name')->get();
        $subjects = Subject::active()->orderBy('name')->get();

        // Gợi ý danh sách môn học tiêu biểu ngành Y Dược
        $defaultSubjects = [
            ['code' => 'GP-SL', 'name' => 'Giải phẫu - Sinh lý', 'credits' => 3, 'price_hl' => 1050000, 'price_tl' => 200000],
            ['code' => 'DUOC-LY', 'name' => 'Dược lý học', 'credits' => 3, 'price_hl' => 1050000, 'price_tl' => 200000],
            ['code' => 'DD-CB', 'name' => 'Điều dưỡng cơ bản', 'credits' => 4, 'price_hl' => 1400000, 'price_tl' => 200000],
            ['code' => 'HOA-SINH', 'name' => 'Hóa sinh y học', 'credits' => 2, 'price_hl' => 700000, 'price_tl' => 200000],
            ['code' => 'DUOC-LIEU', 'name' => 'Dược liệu học', 'credits' => 3, 'price_hl' => 1050000, 'price_tl' => 200000],
            ['code' => 'BAO-CHE', 'name' => 'Bào chế và sinh dược học', 'credits' => 3, 'price_hl' => 1050000, 'price_tl' => 200000],
            ['code' => 'VI-SINH', 'name' => 'Vi sinh - Ký sinh trùng', 'credits' => 2, 'price_hl' => 700000, 'price_tl' => 200000],
            ['code' => 'YHCT-CB', 'name' => 'Lý luận Y học cổ truyền', 'credits' => 3, 'price_hl' => 1050000, 'price_tl' => 200000],
            ['code' => 'NOI-BL', 'name' => 'Bệnh học Nội khoa', 'credits' => 4, 'price_hl' => 1400000, 'price_tl' => 200000],
            ['code' => 'NGOAI-BL', 'name' => 'Bệnh học Ngoại khoa', 'credits' => 4, 'price_hl' => 1400000, 'price_tl' => 200000],
            ['code' => 'CS-DA', 'name' => 'Kỹ thuật chăm sóc da chuyên sâu', 'credits' => 3, 'price_hl' => 1050000, 'price_tl' => 200000],
        ];

        // Lấy danh sách sinh viên đang học để tìm kiếm
        $students = Student::with(['studentClass', 'batch'])
            ->where('status', 'dang_hoc')
            ->orderBy('full_name')
            ->limit(200)
            ->get();

        $selectedStudent = null;
        if ($request->filled('student_id')) {
            $selectedStudent = Student::with(['studentClass', 'batch'])->find($request->student_id);
        }

        return view('ke-toan.retake-fees.create', compact(
            'batches',
            'classes',
            'subjects',
            'defaultSubjects',
            'students',
            'selectedStudent'
        ));
    }

    /**
     * Lưu phiếu thu Học lại / Thi lại
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'student_id' => 'required|exists:students,id',
            'type' => 'required|in:hoc_lai,thi_lai,cai_thien',
            'subject_name' => 'required|string|max:255',
            'subject_code' => 'nullable|string|max:50',
            'credits' => 'required|integer|min:1|max:10',
            'unit_price' => 'required|numeric|min:0',
            'total_amount' => 'required|numeric|min:0',
            'payment_method' => 'required|in:tien_mat,chuyen_khoan',
            'payment_status' => 'required|in:da_thu,chua_thu',
            'payment_date' => 'nullable|date',
            'semester_number' => 'nullable|integer|between:1,6',
            'academic_year' => 'nullable|string|max:50',
            'session_name' => 'nullable|string|max:255',
            'note' => 'nullable|string|max:500',
        ]);

        $student = Student::findOrFail($validated['student_id']);
        $receiptNumber = RetakeFee::generateReceiptNumber($validated['type']);
        $isPaid = $validated['payment_status'] === RetakeFee::STATUS_DA_THU;

        $retakeFee = DB::transaction(function () use ($validated, $student, $receiptNumber, $isPaid) {
            return RetakeFee::create([
                'receipt_number' => $receiptNumber,
                'student_id' => $student->id,
                'class_id' => $student->class_id,
                'batch_id' => $student->batch_id,
                'type' => $validated['type'],
                'subject_name' => $validated['subject_name'],
                'subject_code' => $validated['subject_code'],
                'credits' => $validated['credits'],
                'unit_price' => $validated['unit_price'],
                'total_amount' => $validated['total_amount'],
                'paid_amount' => $isPaid ? $validated['total_amount'] : 0,
                'payment_method' => $validated['payment_method'],
                'payment_date' => $isPaid ? ($validated['payment_date'] ?: now()) : null,
                'status' => $validated['payment_status'],
                'semester_number' => $validated['semester_number'] ?: 1,
                'academic_year' => $validated['academic_year'] ?: '2026 - 2027',
                'session_name' => $validated['session_name'] ?: 'Đợt 1 - Học kỳ I',
                'note' => $validated['note'],
                'collector_id' => auth()->id(),
            ]);
        });

        if ($isPaid) {
            return redirect()->route('ke-toan.retake-fees.print', $retakeFee->id)
                ->with('success', "Tạo phiếu thu thành công số tiền " . number_format($retakeFee->paid_amount) . " đ. Mã phiếu: {$receiptNumber}");
        }

        return redirect()->route('ke-toan.retake-fees.collect', $retakeFee->id)
            ->with('info', "Đã tạo phiếu đăng ký {$retakeFee->type_label}. Vui lòng xác nhận thu tiền hoặc hướng dẫn sinh viên quét mã VietQR MB Bank.");
    }

    /**
     * Màn hình thu tiền nhanh qua VietQR MB Bank hoặc Tiền mặt
     */
    public function collect($id)
    {
        $fee = RetakeFee::with(['student.studentClass', 'student.batch'])->findOrFail($id);
        $student = $fee->student;

        // Sinh nội dung chuyển khoản VietQR MB Bank
        $bankAccount = '8381668888';
        $bankName = 'MB Bank';
        $accountHolder = 'TRUONG CAO DANG Y HA NOI';
        $amount = $fee->total_amount;
        
        $prefix = ($fee->type === RetakeFee::TYPE_THI_LAI) ? 'Thilai' : 'Hoclai';
        $code = $student ? ($student->student_code ?: "SV{$student->id}") : 'SV';
        $cleanName = $student ? \Illuminate\Support\Str::ascii($student->full_name) : 'SV';
        $cleanName = preg_replace('/[^A-Za-z0-9 ]/', '', $cleanName);
        $cleanName = trim(preg_replace('/\s+/', ' ', $cleanName));
        $dob = $student && $student->birth_date ? $student->birth_date->format('dmY') : '01012008';
        $cleanSubject = preg_replace('/[^A-Za-z0-9]/', '', $fee->subject_code ?: 'MON');

        $transferContent = "{$prefix}_{$code}_{$cleanName}_{$dob}_{$cleanSubject}";

        $vietQrUrl = "https://img.vietqr.io/image/MB-{$bankAccount}-compact2.png?amount={$amount}&addInfo=" . urlencode($transferContent) . "&accountName=" . urlencode($accountHolder);

        return view('ke-toan.retake-fees.collect', compact(
            'fee',
            'student',
            'bankAccount',
            'bankName',
            'accountHolder',
            'amount',
            'transferContent',
            'vietQrUrl'
        ));
    }

    /**
     * Xác nhận thu tiền thành công
     */
    public function processPayment(Request $request, $id)
    {
        $fee = RetakeFee::findOrFail($id);

        $validated = $request->validate([
            'payment_method' => 'required|in:tien_mat,chuyen_khoan',
            'payment_date' => 'required|date',
            'note' => 'nullable|string|max:500',
        ]);

        $fee->update([
            'paid_amount' => $fee->total_amount,
            'payment_method' => $validated['payment_method'],
            'payment_date' => $validated['payment_date'],
            'status' => RetakeFee::STATUS_DA_THU,
            'collector_id' => auth()->id(),
            'note' => $validated['note'] ?: $fee->note,
        ]);

        return redirect()->route('ke-toan.retake-fees.print', $fee->id)
            ->with('success', "Xác nhận thu tiền thành công số tiền " . number_format($fee->paid_amount) . " đ. Mã phiếu: {$fee->receipt_number}");
    }

    /**
     * In Phiếu Thu Tiền Học Lại / Thi Lại Mẫu 01-TT (2 liên trên 1 trang A4)
     */
    public function printReceipt($id)
    {
        $fee = RetakeFee::with(['student.studentClass', 'student.batch', 'collector'])->findOrFail($id);
        $student = $fee->student;
        $amountInWords = RetakeFee::convertNumberToWords($fee->paid_amount ?: $fee->total_amount);

        return view('ke-toan.retake-fees.print', compact('fee', 'student', 'amountInWords'));
    }

    /**
     * In Bảng kê thu tiền Học lại / Thi lại theo đợt (Khổ A4 ngang chuẩn Trường)
     */
    public function printReport(Request $request)
    {
        $query = RetakeFee::with(['student.studentClass', 'student.batch', 'collector']);

        if ($request->filled('type') && $request->type !== 'all') {
            $query->where('type', $request->type);
        }
        if ($request->filled('batch_id') && $request->batch_id !== 'all') {
            $query->where('batch_id', $request->batch_id);
        }
        if ($request->filled('class_id') && $request->class_id !== 'all') {
            $query->where('class_id', $request->class_id);
        }
        if ($request->filled('status') && $request->status !== 'all') {
            $query->where('status', $request->status);
        }

        $fees = $query->orderBy('id')->get();
        $totalAmount = $fees->sum('total_amount');
        $totalPaid = $fees->sum('paid_amount');

        $typeLabel = match ($request->type) {
            'hoc_lai' => 'HỌC LẠI',
            'thi_lai' => 'THI LẠI',
            'cai_thien' => 'HỌC CẢI THIỆN ĐIỂM',
            default => 'HỌC LẠI & THI LẠI',
        };

        return view('ke-toan.retake-fees.print-report', compact(
            'fees',
            'totalAmount',
            'totalPaid',
            'typeLabel'
        ));
    }

    /**
     * Hủy phiếu thu
     */
    public function cancel(Request $request, $id)
    {
        $fee = RetakeFee::findOrFail($id);
        $reason = $request->input('cancel_reason', 'Kế toán hủy phiếu');

        $fee->update([
            'status' => RetakeFee::STATUS_DA_HUY,
            'note' => ($fee->note ? $fee->note . " | " : "") . "LÝ DO HỦY: " . $reason,
        ]);

        return back()->with('success', "Đã hủy phiếu thu {$fee->receipt_number} thành công.");
    }
}
