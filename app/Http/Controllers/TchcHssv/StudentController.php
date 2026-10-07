<?php
namespace App\Http\Controllers\TchcHssv;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Batch;
use App\Models\Catalog;
use App\Models\Student;
use App\Models\StudentClass;
use App\Services\FileUploadService;
use Carbon\Carbon;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function index(Request $request)
    {
        $query = Student::with(['studentClass', 'batch']);

        if ($search = trim($request->input('search', ''))) {
            $query->where(function ($q) use ($search) {
                $q->where('full_name', 'like', "%{$search}%")
                  ->orWhere('student_code', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('id_number', 'like', "%{$search}%")
                  ->orWhere('high_school', 'like', "%{$search}%")
                  ->orWhere('province', 'like', "%{$search}%")
                  ->orWhere('ward', 'like', "%{$search}%")
                  ->orWhere('father_name', 'like', "%{$search}%")
                  ->orWhere('father_phone', 'like', "%{$search}%")
                  ->orWhere('mother_name', 'like', "%{$search}%")
                  ->orWhere('mother_phone', 'like', "%{$search}%");
            });
        }

        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        if ($batchId = $request->input('batch_id')) {
            $query->where('batch_id', $batchId);
        }

        if ($classId = $request->input('class_id')) {
            $query->where('class_id', $classId);
        }

        if ($area = $request->input('admission_area')) {
            $query->where('admission_area', $area);
        }

        if ($group = $request->input('admission_exam_group')) {
            $query->where('admission_exam_group', $group);
        }

        $students = $query->orderBy('student_code')->paginate(25)->withQueryString();

        $batches = Batch::orderByDesc('start_year')->get();
        $classes = StudentClass::active()->with('batch')->orderBy('name')->get();

        $stats = [
            'total'      => Student::count(),
            'dang_hoc'   => Student::where('status', 'dang_hoc')->count(),
            'bao_luu'    => Student::where('status', 'bao_luu')->count(),
            'tot_nghiep' => Student::where('status', 'tot_nghiep')->count(),
        ];

        return view('tchc-hssv.hssv.students.index', compact('students', 'stats', 'batches', 'classes'));
    }

    public function create()
    {
        $ethnicities = Catalog::where('type', 'ethnicity')->active()->ordered()->get();
        $religions = Catalog::where('type', 'religion')->active()->ordered()->get();
        $batches = Batch::active()->orderByDesc('start_year')->get();
        $classes = StudentClass::active()->with('batch')->orderBy('name')->get();
        return view('tchc-hssv.hssv.students.create', compact('ethnicities', 'religions', 'batches', 'classes'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'student_code' => 'required|string|max:30|unique:students,student_code',
            'first_name'   => 'required|string|max:50',
            'last_name'    => 'required|string|max:50',
            'gender'       => 'nullable|in:male,female,other',
            'birth_date'   => 'nullable|date',
            'birth_place'  => 'nullable|string|max:200',
            'id_number'    => 'nullable|string|max:30',
            'phone'        => 'nullable|string|max:30',
            'email'        => 'nullable|email|max:100',
            'address'      => 'nullable|string',
            'permanent_address' => 'nullable|string',
            'hamlet'       => 'nullable|string|max:200',
            'ward'         => 'nullable|string|max:200',
            'province'     => 'nullable|string|max:200',
            'ethnicity'    => 'nullable|string|max:50',
            'religion'     => 'nullable|string|max:50',
            'enrollment_date' => 'nullable|date',
            'class_id'     => 'nullable|exists:student_classes,id',
            'batch_id'     => 'nullable|exists:batches,id',
            'photo'        => 'nullable|image|max:2048',

            // Tuyển sinh & Điểm thi
            'high_school'          => 'nullable|string|max:200',
            'admission_area'       => 'nullable|string|max:30',
            'priority_object'      => 'nullable|string|max:30',
            'admission_exam_group' => 'nullable|string|max:20',
            'exam_score_1'         => 'nullable|numeric|min:0|max:10',
            'exam_score_2'         => 'nullable|numeric|min:0|max:10',
            'exam_score_3'         => 'nullable|numeric|min:0|max:10',
            'exam_total_score'     => 'nullable|numeric|min:0|max:30',
            'note'                 => 'nullable|string',

            // Phụ huynh
            'father_name'  => 'nullable|string|max:100',
            'father_phone' => 'nullable|string|max:30',
            'mother_name'  => 'nullable|string|max:100',
            'mother_phone' => 'nullable|string|max:30',

            // Hồ sơ giấy tờ
            'doc_admission_notice'      => 'nullable|string|max:50',
            'doc_curriculum_vitae'      => 'nullable|string|max:50',
            'doc_exam_registration'     => 'nullable|string|max:50',
            'doc_id_card'               => 'nullable|string|max:50',
            'doc_high_school_diploma'   => 'nullable|string|max:100',
            'doc_high_school_transcript'=> 'nullable|string|max:50',
        ], [
            'student_code.required' => 'Mã sinh viên / học sinh là bắt buộc',
            'student_code.unique'   => 'Mã sinh viên đã tồn tại trên hệ thống',
        ]);

        $validated['full_name'] = trim($validated['last_name'] . ' ' . $validated['first_name']);
        $validated['status'] = $request->input('status', 'dang_hoc');
        $validated['created_by'] = auth()->id();

        // Tự động tính tổng điểm nếu có điểm thành phần và chưa có tổng
        if (isset($validated['exam_score_1']) || isset($validated['exam_score_2']) || isset($validated['exam_score_3'])) {
            if (empty($validated['exam_total_score'])) {
                $validated['exam_total_score'] = (float)($validated['exam_score_1'] ?? 0)
                    + (float)($validated['exam_score_2'] ?? 0)
                    + (float)($validated['exam_score_3'] ?? 0);
            }
        }

        if ($request->hasFile('photo')) {
            $svc = app(FileUploadService::class);
            $att = $svc->upload($request->file('photo'), 'students/photos');
            $validated['photo'] = $att->stored_path;
        }

        $student = Student::create($validated);
        $student->syncContactsAndDocuments();

        AuditLog::log('create', 'TCHC_HSSV', [
            'description' => "Tạo hồ sơ SV: {$student->full_name} ({$student->student_code})",
            'entity_type' => Student::class, 'entity_id' => $student->id,
        ]);

        return redirect()->route('tchc-hssv.hssv.students.show', $student)->with('success', "Tạo hồ sơ sinh viên \"{$student->full_name}\" thành công!");
    }

    public function show(Student $student)
    {
        $student->load([
            'contacts', 'documents', 'decisions', 'requests', 'conductScores',
            'policyObjects', 'attachments', 'studentClass.batch', 'batch',
            'classHistory.fromClass', 'classHistory.toClass'
        ]);
        return view('tchc-hssv.hssv.students.show', compact('student'));
    }

    public function edit(Student $student)
    {
        $ethnicities = Catalog::where('type', 'ethnicity')->active()->ordered()->get();
        $religions = Catalog::where('type', 'religion')->active()->ordered()->get();
        $batches = Batch::orderByDesc('start_year')->get();
        $classes = StudentClass::active()->with('batch')->orderBy('name')->get();
        return view('tchc-hssv.hssv.students.edit', compact('student', 'ethnicities', 'religions', 'batches', 'classes'));
    }

    public function update(Request $request, Student $student)
    {
        $validated = $request->validate([
            'student_code' => "required|string|max:30|unique:students,student_code,{$student->id}",
            'first_name'   => 'required|string|max:50',
            'last_name'    => 'required|string|max:50',
            'gender'       => 'nullable|in:male,female,other',
            'birth_date'   => 'nullable|date',
            'birth_place'  => 'nullable|string|max:200',
            'id_number'    => 'nullable|string|max:30',
            'phone'        => 'nullable|string|max:30',
            'email'        => 'nullable|email|max:100',
            'address'      => 'nullable|string',
            'permanent_address' => 'nullable|string',
            'hamlet'       => 'nullable|string|max:200',
            'ward'         => 'nullable|string|max:200',
            'province'     => 'nullable|string|max:200',
            'ethnicity'    => 'nullable|string|max:50',
            'religion'     => 'nullable|string|max:50',
            'batch_id'     => 'nullable|exists:batches,id',
            'class_id'     => 'nullable|exists:student_classes,id',
            'status'       => 'required|in:dang_hoc,bao_luu,thoi_hoc,dinh_chi,tot_nghiep,chuyen_truong',
            'photo'        => 'nullable|image|max:2048',

            // Tuyển sinh & Điểm thi
            'high_school'          => 'nullable|string|max:200',
            'admission_area'       => 'nullable|string|max:30',
            'priority_object'      => 'nullable|string|max:30',
            'admission_exam_group' => 'nullable|string|max:20',
            'exam_score_1'         => 'nullable|numeric|min:0|max:10',
            'exam_score_2'         => 'nullable|numeric|min:0|max:10',
            'exam_score_3'         => 'nullable|numeric|min:0|max:10',
            'exam_total_score'     => 'nullable|numeric|min:0|max:30',
            'note'                 => 'nullable|string',

            // Phụ huynh
            'father_name'  => 'nullable|string|max:100',
            'father_phone' => 'nullable|string|max:30',
            'mother_name'  => 'nullable|string|max:100',
            'mother_phone' => 'nullable|string|max:30',

            // Hồ sơ giấy tờ
            'doc_admission_notice'      => 'nullable|string|max:50',
            'doc_curriculum_vitae'      => 'nullable|string|max:50',
            'doc_exam_registration'     => 'nullable|string|max:50',
            'doc_id_card'               => 'nullable|string|max:50',
            'doc_high_school_diploma'   => 'nullable|string|max:100',
            'doc_high_school_transcript'=> 'nullable|string|max:50',
        ]);

        $validated['full_name'] = trim($validated['last_name'] . ' ' . $validated['first_name']);
        $validated['updated_by'] = auth()->id();

        // Tự động tính tổng điểm nếu có điểm thành phần
        if (isset($validated['exam_score_1']) || isset($validated['exam_score_2']) || isset($validated['exam_score_3'])) {
            if (empty($validated['exam_total_score'])) {
                $validated['exam_total_score'] = (float)($validated['exam_score_1'] ?? 0)
                    + (float)($validated['exam_score_2'] ?? 0)
                    + (float)($validated['exam_score_3'] ?? 0);
            }
        }

        if ($request->hasFile('photo')) {
            $svc = app(FileUploadService::class);
            $att = $svc->upload($request->file('photo'), 'students/photos');
            $validated['photo'] = $att->stored_path;
        }

        $student->update($validated);
        $student->syncContactsAndDocuments();

        AuditLog::log('update', 'TCHC_HSSV', [
            'description' => "Cập nhật hồ sơ SV: {$student->full_name} ({$student->student_code})",
            'entity_type' => Student::class, 'entity_id' => $student->id,
        ]);

        return redirect()->route('tchc-hssv.hssv.students.show', $student)->with('success', 'Cập nhật hồ sơ sinh viên thành công!');
    }

    public function destroy(Student $student)
    {
        $name = $student->full_name;
        $student->delete();
        return redirect()->route('tchc-hssv.hssv.students.index')->with('success', "Đã lưu trữ hồ sơ \"{$name}\".");
    }

    /**
     * Tải file mẫu CSV import sinh viên chuẩn Phòng CT HSSV (K26)
     */
    public function template()
    {
        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="mau_danh_sach_ho_so_hssv_k26.csv"',
        ];

        $callback = function () {
            $file = fopen('php://output', 'w');
            fprintf($file, chr(0xEF) . chr(0xBB) . chr(0xBF)); // UTF-8 BOM

            // Row 1 - 3: Tiêu đề
            fputcsv($file, ['TRƯỜNG CAO ĐẲNG Y HÀ NỘI']);
            fputcsv($file, ['PHÒNG CT HSSV']);
            fputcsv($file, ['DANH SÁCH HỒ SƠ LỚP']);

            // Row 4: Header chính
            fputcsv($file, [
                'STT', 'Mã HS', 'Họ và', 'tên', 'Ngày sinh', 'Giới tính', 'Dân tộc',
                'Xóm', 'Xã', 'Tỉnh', 'Xã, Tỉnh',
                'Học trường THPT', 'Khu vực', 'Đối tượng ưu tiên', 'Số điện thoại',
                'Giấy báo NH', 'Sơ yếu lý lịch', 'Phiếu ĐKDT', 'CCCD', 'Bằng TN THPT (CNTN)',
                'Khối xét tuyển', 'Điểm môn 1', 'Điểm môn 2', 'Điểm môn 3', 'Tổng',
                'Họ tên Bố', 'SĐT Bố', 'Họ tên Mẹ', 'SĐT Mẹ'
            ]);

            // Dòng dữ liệu mẫu
            fputcsv($file, [
                '1', '26T101', 'Ngô Tiến', 'Anh', '27.11.2005', 'Nam', 'Kinh',
                'Tổ Dân Phố Thôn Nộ', 'Phường Đồng Văn', 'Ninh Bình', 'Phường Đồng Văn, Tỉnh Ninh Bình',
                'Cao Đẳng Nghề Hà Nam', 'KV2', '', '0961659169',
                '1', '1', '1', '1', '2',
                'B00', '6.4', '7.9', '7.8', '22.10',
                'Ngô Văn Huê', '0986211115', 'Vũ Thị Huệ', '0982795085'
            ]);

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Import sinh viên từ file CSV (hỗ trợ cả mẫu K26 thực tế và mẫu cơ bản)
     */
    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:csv,txt|max:10240',
            'batch_id' => 'nullable|exists:batches,id',
            'class_id' => 'nullable|exists:student_classes,id',
        ], [
            'file.required' => 'Vui lòng chọn file CSV để import.',
            'file.mimes'    => 'File phải có định dạng CSV.',
        ]);

        $defaultBatchId = $request->input('batch_id');
        if (!$defaultBatchId) {
            $defaultBatchId = Batch::where('code', 'K26')->value('id');
        }
        $defaultClassId = $request->input('class_id');

        $file = $request->file('file');
        $handle = fopen($file->getRealPath(), 'r');
        if (!$handle) {
            return back()->with('error', 'Không thể đọc file đã upload.');
        }

        // Bỏ qua BOM nếu có
        $bom = fread($handle, 3);
        if ($bom !== "\xEF\xBB\xBF") {
            rewind($handle);
        }

        $imported = 0;
        $errors = [];
        $rowNum = 0;

        while (($row = fgetcsv($handle)) !== false) {
            $rowNum++;
            if (empty(array_filter($row))) {
                continue;
            }

            // Bỏ qua các dòng tiêu đề (Header rows)
            $firstCol = trim($row[0] ?? '');
            $secondCol = trim($row[1] ?? '');
            if (
                stripos($firstCol, 'TRƯỜNG') !== false ||
                stripos($firstCol, 'PHÒNG') !== false ||
                stripos($firstCol, 'DANH SÁCH') !== false ||
                stripos($firstCol, 'STT') !== false ||
                stripos($secondCol, 'Mã') !== false ||
                stripos($secondCol, 'MSSV') !== false
            ) {
                continue;
            }

            // Kiểm tra xem dòng có phải là data record (có mã sinh viên ở col 1 hoặc col 0)
            $code = '';
            $lastName = '';
            $firstName = '';
            $birthDateStr = '';
            $genderStr = '';
            $ethnicity = '';
            $hamlet = '';
            $ward = '';
            $province = '';
            $highSchool = '';
            $area = '';
            $priority = '';
            $phone = '';
            $docNH = '';
            $docLL = '';
            $docDK = '';
            $docCC = '';
            $docTN = '';
            $examGroup = '';
            $score1 = null;
            $score2 = null;
            $score3 = null;
            $totalScore = null;
            $fatherName = '';
            $fatherPhone = '';
            $motherName = '';
            $motherPhone = '';

            // Định dạng File K26 (STT ở col 0, Mã HS ở col 1)
            if (count($row) >= 20 && !empty($row[1]) && !empty($row[3])) {
                $code = trim($row[1]);
                $lastName = trim($row[2]);
                $firstName = trim($row[3]);
                $birthDateStr = trim($row[4] ?? '');
                $genderStr = trim($row[5] ?? '');
                $ethnicity = trim($row[6] ?? '');
                $hamlet = trim($row[7] ?? '');
                $ward = trim($row[8] ?? '');
                $province = trim($row[9] ?? '');
                $highSchool = trim($row[11] ?? '');
                $area = trim($row[12] ?? '');
                $priority = trim($row[13] ?? '');
                $phone = trim($row[14] ?? '');
                $docNH = trim($row[15] ?? '');
                $docLL = trim($row[16] ?? '');
                $docDK = trim($row[17] ?? '');
                $docCC = trim($row[18] ?? '');
                $docTN = trim($row[19] ?? '');
                $examGroup = trim($row[20] ?? '');
                $score1 = is_numeric(trim($row[21] ?? '')) ? (float)trim($row[21]) : null;
                $score2 = is_numeric(trim($row[22] ?? '')) ? (float)trim($row[22]) : null;
                $score3 = is_numeric(trim($row[23] ?? '')) ? (float)trim($row[23]) : null;
                $totalScore = is_numeric(trim($row[24] ?? '')) ? (float)trim($row[24]) : null;
                $fatherName = trim($row[25] ?? '');
                $fatherPhone = trim($row[26] ?? '');
                $motherName = trim($row[27] ?? '');
                $motherPhone = trim($row[28] ?? '');
            } else {
                // Định dạng chuẩn rút gọn (MSSV ở col 0)
                $code = trim($row[0] ?? '');
                $lastName = trim($row[1] ?? '');
                $firstName = trim($row[2] ?? '');
                $genderStr = trim($row[3] ?? '');
                $birthDateStr = trim($row[4] ?? '');
                $phone = trim($row[6] ?? '');
                $province = trim($row[8] ?? '');
                $ethnicity = trim($row[10] ?? '');
            }

            if (empty($code) || (empty($firstName) && empty($lastName))) {
                continue;
            }

            // Chuẩn hóa giới tính
            $gender = 'other';
            $gLower = mb_strtolower($genderStr, 'UTF-8');
            if (in_array($gLower, ['nam', 'male', 'm'])) {
                $gender = 'male';
            } elseif (in_array($gLower, ['nữ', 'nu', 'female', 'f'])) {
                $gender = 'female';
            }

            // Parse ngày sinh (hỗ trợ d.m.Y, d/m/Y, Y-m-d)
            $birthDate = null;
            if (!empty($birthDateStr)) {
                try {
                    $cleanDate = str_replace(['/', '-'], '.', $birthDateStr);
                    $parts = explode('.', $cleanDate);
                    if (count($parts) === 3) {
                        if (strlen($parts[0]) === 4) {
                            $birthDate = Carbon::createFromFormat('Y.m.d', $cleanDate)->format('Y-m-d');
                        } else {
                            $birthDate = Carbon::createFromFormat('d.m.Y', $cleanDate)->format('Y-m-d');
                        }
                    }
                } catch (\Throwable) {
                    $birthDate = null;
                }
            }

            // Địa chỉ thường trú kết hợp
            $permParts = array_filter([$hamlet, $ward, $province]);
            $permAddress = !empty($permParts) ? implode(', ', $permParts) : null;

            try {
                $student = Student::updateOrCreate(
                    ['student_code' => $code],
                    [
                        'first_name'        => $firstName,
                        'last_name'         => $lastName,
                        'full_name'         => trim("{$lastName} {$firstName}"),
                        'gender'            => $gender,
                        'birth_date'        => $birthDate,
                        'ethnicity'         => $ethnicity ?: null,
                        'phone'             => $phone ?: null,
                        'hamlet'            => $hamlet ?: null,
                        'ward'              => $ward ?: null,
                        'province'          => $province ?: null,
                        'permanent_address' => $permAddress,
                        'high_school'       => $highSchool ?: null,
                        'admission_area'    => $area ?: null,
                        'priority_object'   => $priority ?: null,
                        'doc_admission_notice'    => $docNH ?: null,
                        'doc_curriculum_vitae'    => $docLL ?: null,
                        'doc_exam_registration'   => $docDK ?: null,
                        'doc_id_card'             => $docCC ?: null,
                        'doc_high_school_diploma' => $docTN ?: null,
                        'admission_exam_group'    => $examGroup ?: null,
                        'exam_score_1'            => $score1,
                        'exam_score_2'            => $score2,
                        'exam_score_3'            => $score3,
                        'exam_total_score'        => $totalScore,
                        'father_name'       => $fatherName ?: null,
                        'father_phone'      => $fatherPhone ?: null,
                        'mother_name'       => $motherName ?: null,
                        'mother_phone'      => $motherPhone ?: null,
                        'batch_id'          => $defaultBatchId,
                        'class_id'          => $defaultClassId,
                        'status'            => 'dang_hoc',
                    ]
                );

                $student->syncContactsAndDocuments();
                $imported++;
            } catch (\Throwable $e) {
                $errors[] = "Dòng {$rowNum} ({$code}): " . $e->getMessage();
            }
        }

        fclose($handle);

        AuditLog::log('import', 'TCHC_HSSV', [
            'description' => "Import hồ sơ HSSV K26: {$imported} sinh viên thành công.",
        ]);

        $msg = "Import thành công {$imported} hồ sơ sinh viên K26!";
        if (!empty($errors)) {
            $msg .= ' (Lưu ý có ' . count($errors) . ' dòng cảnh báo: ' . implode('; ', array_slice($errors, 0, 2)) . ')';
        }

        return redirect()->route('tchc-hssv.hssv.students.index')->with('success', $msg);
    }
}
