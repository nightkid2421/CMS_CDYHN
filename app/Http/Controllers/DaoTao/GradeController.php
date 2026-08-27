<?php

namespace App\Http\Controllers\DaoTao;

use App\Http\Controllers\Controller;
use App\Models\Grade;
use App\Models\GradeConfig;
use App\Models\ClassSubject;
use App\Models\Student;
use App\Models\StudentClass;
use App\Models\Semester;
use App\Models\Subject;
use App\Models\Batch;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class GradeController extends Controller
{
    /**
     * BƯỚC 1: Danh sách LỚP — chọn lớp để quản lý điểm
     * Flow: Lớp → Sinh viên → Môn → Nhập điểm
     */
    public function index(Request $request)
    {
        $query = StudentClass::with(['batch', 'organization', 'homeroomTeacher'])
            ->withCount(['students' => fn($q) => $q->where('status', 'dang_hoc')]);

        if ($request->filled('batch_id')) {
            $query->where('batch_id', $request->batch_id);
        }

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('name', 'like', "%{$s}%")->orWhere('code', 'like', "%{$s}%");
            });
        }

        // Chỉ lấy lớp chính (không lấy nhóm con) hoặc tất cả
        if (!$request->filled('show_groups')) {
            $query->mainClasses();
        }

        $classes = $query->active()->orderBy('name')->paginate(20)->withQueryString();
        $batches = Batch::orderByDesc('start_year')->get();

        return view('dao-tao.grades.class-list', compact('classes', 'batches'));
    }

    /**
     * BƯỚC 2: Tổng quan lớp — Format Excel ngang
     * Cột dọc: MSSV, Họ tên, Ngày sinh
     * Cột Nợ: đếm số môn nợ (khong_dat / vang_thi / khong_du_dk)
     * Hàng ngang: Tên môn → Điểm TB
     */
    public function classOverview(StudentClass $studentClass)
    {
        $studentClass->load(['batch', 'organization', 'homeroomTeacher']);

        // Lấy DS sinh viên đang học
        $students = Student::where('class_id', $studentClass->id)
            ->where('status', 'dang_hoc')
            ->orderBy('full_name')
            ->get();

        // Lấy tất cả môn đã phân công cho lớp này
        $classSubjects = ClassSubject::where('student_class_id', $studentClass->id)
            ->with(['subject', 'semester'])
            ->orderBy('semester_id')
            ->get();

        // Lấy tất cả điểm
        $studentIds = $students->pluck('id')->toArray();
        $classSubjectIds = $classSubjects->pluck('id')->toArray();

        $allGrades = Grade::whereIn('student_id', $studentIds)
            ->whereIn('class_subject_id', $classSubjectIds)
            ->get();

        // Các trạng thái tính là nợ môn
        $debtStatuses = ['khong_dat', 'vang_thi', 'khong_du_dk'];

        // Build matrix: student_id => [class_subject_id => grade_info]
        $gradeMatrix = [];
        $debtCounts = [];

        foreach ($students as $student) {
            $studentGrades = $allGrades->where('student_id', $student->id);
            $debt = 0;
            $subjectGrades = [];

            foreach ($classSubjects as $cs) {
                $grade = $studentGrades->firstWhere('class_subject_id', $cs->id);
                $info = [
                    'score' => null,
                    'status' => null,
                    'status_label' => null,
                    'is_debt' => false,
                ];

                if ($grade) {
                    $info['score'] = $grade->average_score;
                    $info['status'] = $grade->grade_status;

                    if (in_array($grade->grade_status, $debtStatuses)) {
                        $info['is_debt'] = true;
                        $debt++;
                        $info['status_label'] = match($grade->grade_status) {
                            'vang_thi' => 'VT',
                            'khong_du_dk' => 'KĐĐ',
                            'khong_dat' => 'KĐ',
                            default => $grade->grade_status,
                        };
                    }
                } else {
                    // Môn chưa có điểm — nếu HK đã kết thúc → coi là thiếu
                    if ($cs->semester && $cs->semester->end_date && $cs->semester->end_date->lt(now())) {
                        $info['is_debt'] = true;
                        $info['status_label'] = '—';
                        $debt++;
                    }
                }

                $subjectGrades[$cs->id] = $info;
            }

            $gradeMatrix[$student->id] = $subjectGrades;
            $debtCounts[$student->id] = $debt;
        }

        // Xác định môn nào quá hạn chưa nhập điểm (cho cả lớp)
        $overdueSubjectIds = [];
        foreach ($classSubjects as $cs) {
            if ($cs->semester && $cs->semester->end_date && $cs->semester->end_date->lt(now())) {
                $hasAnyGrade = $allGrades->contains('class_subject_id', $cs->id);
                if (!$hasAnyGrade) {
                    $overdueSubjectIds[] = $cs->id;
                }
            }
        }

        return view('dao-tao.grades.class-overview', compact(
            'studentClass', 'students', 'classSubjects',
            'gradeMatrix', 'debtCounts', 'overdueSubjectIds'
        ));
    }

    /**
     * BƯỚC 2b: Chi tiết điểm 1 sinh viên trong lớp
     */
    public function studentDetail(StudentClass $studentClass, Student $student)
    {
        $studentClass->load(['batch', 'organization']);

        $classSubjects = ClassSubject::where('student_class_id', $studentClass->id)
            ->with(['subject', 'semester'])
            ->orderBy('semester_id')
            ->get();

        $grades = Grade::where('student_id', $student->id)
            ->whereIn('class_subject_id', $classSubjects->pluck('id'))
            ->get()
            ->keyBy('class_subject_id');

        return view('dao-tao.grades.student-detail', compact(
            'studentClass', 'student', 'classSubjects', 'grades'
        ));
    }

    /**
     * BƯỚC 3: Nhập điểm nhanh — 1 môn, 1 lớp, kiểu Excel
     */
    public function subjectEntry(StudentClass $studentClass, Subject $subject)
    {
        // Tìm class_subject tương ứng
        $classSubject = ClassSubject::where('student_class_id', $studentClass->id)
            ->where('subject_id', $subject->id)
            ->with(['semester', 'teacher'])
            ->first();

        if (!$classSubject) {
            return back()->with('error', 'Môn học chưa được phân công cho lớp này.');
        }

        // Lấy cấu hình hệ số
        $gradeConfigs = GradeConfig::where('subject_id', $subject->id)
            ->orderBy('display_order')
            ->get();

        // Nếu chưa có config, tạo mặc định
        if ($gradeConfigs->isEmpty()) {
            GradeConfig::createDefaultConfig($subject->id);
            $gradeConfigs = GradeConfig::where('subject_id', $subject->id)
                ->orderBy('display_order')
                ->get();
        }

        // DS sinh viên
        $students = Student::where('class_id', $studentClass->id)
            ->where('status', 'dang_hoc')
            ->orderBy('full_name')
            ->get();

        // Điểm đã nhập
        $existingGrades = Grade::where('class_subject_id', $classSubject->id)
            ->get()
            ->keyBy('student_id');

        return view('dao-tao.grades.subject-entry', compact(
            'studentClass', 'subject', 'classSubject', 'gradeConfigs',
            'students', 'existingGrades'
        ));
    }

    /**
     * Lưu điểm nhanh — batch save
     */
    public function storeSubjectGrades(Request $request, StudentClass $studentClass, Subject $subject)
    {
        $classSubject = ClassSubject::where('student_class_id', $studentClass->id)
            ->where('subject_id', $subject->id)
            ->firstOrFail();

        // Kiểm tra khóa điểm
        if ($classSubject->isGradeLocked()) {
            return back()->with('error', 'Điểm đã bị KHÓA. Vui lòng mở khóa trước khi nhập.');
        }

        $gradeConfigs = GradeConfig::where('subject_id', $subject->id)
            ->orderBy('display_order')
            ->get();

        $validated = $request->validate([
            'grades' => 'required|array',
            'grades.*.student_id' => 'required|exists:students,id',
        ]);

        $savedCount = 0;

        DB::transaction(function () use ($validated, $classSubject, $gradeConfigs, &$savedCount) {
            foreach ($validated['grades'] as $gradeData) {
                $studentId = $gradeData['student_id'];
                $componentScores = $gradeData['scores'] ?? [];

                // Bỏ qua nếu không có điểm nào
                $hasAnyScore = false;
                foreach ($componentScores as $v) {
                    if ($v !== null && $v !== '') { $hasAnyScore = true; break; }
                }
                if (!$hasAnyScore) continue;

                $grade = Grade::updateOrCreate(
                    [
                        'student_id' => $studentId,
                        'class_subject_id' => $classSubject->id,
                        'attempt_number' => 1,
                    ],
                    [
                        'component_scores' => $componentScores,
                        // Cũng lưu vào 4 cột legacy nếu có
                        'attendance_score' => $componentScores['CC'] ?? null,
                        'midterm_score' => $componentScores['GK'] ?? null,
                        'final_score' => $componentScores['CK'] ?? null,
                        'practice_score' => $componentScores['TH'] ?? null,
                        'graded_by' => auth()->id(),
                    ]
                );

                // Tính TB và xếp loại
                $avg = $grade->calculateAverage();
                $letter = $grade->calculateGradeLetter();
                $status = $avg >= 5.0 ? 'dat' : 'khong_dat';

                $grade->update([
                    'average_score' => $avg,
                    'grade_letter' => $letter,
                    'grade_status' => $status,
                ]);

                $savedCount++;
            }
        });

        return redirect()->route('dao-tao.dt.grades.subject-entry', [$studentClass, $subject])
            ->with('success', "Đã lưu điểm cho {$savedCount} sinh viên.");
    }

    /**
     * Bảng điểm cá nhân sinh viên
     */
    public function transcript(Student $student)
    {
        $grades = Grade::where('student_id', $student->id)
            ->with(['classSubject.subject', 'classSubject.semester'])
            ->orderBy('created_at')
            ->get();

        // Group by semester
        $gradesBySemester = $grades->groupBy(function ($g) {
            return $g->classSubject?->semester?->display_name ?? 'Không xác định';
        });

        // Tính GPA
        $totalCredits = 0;
        $weightedSum = 0;
        foreach ($grades as $g) {
            if ($g->average_score !== null) {
                $credits = $g->classSubject?->subject?->credits ?? 0;
                $totalCredits += $credits;
                $weightedSum += $g->average_score * $credits;
            }
        }
        $gpa = $totalCredits > 0 ? round($weightedSum / $totalCredits, 2) : 0;

        // Xếp loại tổng
        $classification = match(true) {
            $gpa >= 8.0 => 'Giỏi',
            $gpa >= 7.0 => 'Khá',
            $gpa >= 6.0 => 'Trung bình - Khá',
            $gpa >= 5.0 => 'Trung bình',
            default => 'Yếu',
        };

        // Nợ môn
        $failedGrades = $grades->where('grade_status', 'khong_dat');

        return view('dao-tao.grades.transcript', compact(
            'student', 'gradesBySemester', 'gpa', 'totalCredits', 'classification', 'failedGrades'
        ));
    }

    /**
     * Cấu hình hệ số điểm cho 1 môn
     */
    public function configSubject(Subject $subject)
    {
        $configs = GradeConfig::where('subject_id', $subject->id)
            ->orderBy('display_order')
            ->get();

        if ($configs->isEmpty()) {
            GradeConfig::createDefaultConfig($subject->id);
            $configs = GradeConfig::where('subject_id', $subject->id)
                ->orderBy('display_order')
                ->get();
        }

        return view('dao-tao.grades.config-subject', compact('subject', 'configs'));
    }

    /**
     * Lưu cấu hình hệ số
     */
    public function storeConfig(Request $request, Subject $subject)
    {
        $validated = $request->validate([
            'configs' => 'required|array|min:1',
            'configs.*.component_code' => 'required|string|max:20',
            'configs.*.component_name' => 'required|string|max:100',
            'configs.*.coefficient' => 'required|integer|min:1|max:10',
            'configs.*.display_order' => 'required|integer|min:0',
        ]);

        DB::transaction(function () use ($validated, $subject) {
            // Xóa configs cũ
            GradeConfig::where('subject_id', $subject->id)->delete();

            // Tạo mới
            foreach ($validated['configs'] as $cfg) {
                GradeConfig::create([
                    'subject_id' => $subject->id,
                    'component_code' => strtoupper($cfg['component_code']),
                    'component_name' => $cfg['component_name'],
                    'coefficient' => $cfg['coefficient'],
                    'display_order' => $cfg['display_order'],
                ]);
            }
        });

        return back()->with('success', 'Đã lưu cấu hình hệ số điểm.');
    }

    /**
     * BẢNG ĐIỂM LỚP TOÀN HK — Giống file Excel
     * Tất cả môn × tất cả SV trong 1 bảng cho 1 HK
     */
    public function classSemesterGrades(Request $request, StudentClass $studentClass)
    {
        $studentClass->load(['batch']);

        // Lấy tất cả HK có phân công cho lớp này
        $semesters = Semester::whereIn('id', function ($q) use ($studentClass) {
            $q->select('semester_id')->from('class_subjects')
              ->where('student_class_id', $studentClass->id);
        })->orderByDesc('id')->get();

        // Chọn HK (mặc định = HK mới nhất)
        $semesterId = $request->input('semester_id', $semesters->first()?->id);
        $currentSemester = $semesters->firstWhere('id', $semesterId) ?? $semesters->first();

        if (!$currentSemester) {
            return back()->with('error', 'Lớp chưa có phân công môn học.');
        }

        // Lấy các môn trong HK này cho lớp
        $classSubjects = ClassSubject::where('student_class_id', $studentClass->id)
            ->where('semester_id', $currentSemester->id)
            ->with(['subject', 'teacher'])
            ->orderBy('id')
            ->get();

        // DS sinh viên
        $students = Student::where('class_id', $studentClass->id)
            ->where('status', 'dang_hoc')
            ->orderBy('full_name')
            ->get();

        $studentIds = $students->pluck('id')->toArray();
        $csIds = $classSubjects->pluck('id')->toArray();

        // Lấy tất cả điểm
        $allGrades = Grade::whereIn('student_id', $studentIds)
            ->whereIn('class_subject_id', $csIds)
            ->get();

        // Build ma trận điểm: [student_id][class_subject_id] => Grade
        $gradeMatrix = [];
        foreach ($allGrades as $g) {
            $gradeMatrix[$g->student_id][$g->class_subject_id] = $g;
        }

        // Tính TB HK cho mỗi SV
        $semesterGPA = [];
        foreach ($students as $student) {
            $totalCredits = 0;
            $weightedSum = 0;
            foreach ($classSubjects as $cs) {
                $grade = $gradeMatrix[$student->id][$cs->id] ?? null;
                if ($grade && $grade->average_score !== null) {
                    $credits = $cs->subject->credits ?? 1;
                    $totalCredits += $credits;
                    $weightedSum += $grade->average_score * $credits;
                }
            }
            $gpa = $totalCredits > 0 ? round($weightedSum / $totalCredits, 2) : null;
            $classification = match(true) {
                $gpa === null => '—',
                $gpa >= 8.0 => 'Giỏi',
                $gpa >= 7.0 => 'Khá',
                $gpa >= 6.0 => 'TB-Khá',
                $gpa >= 5.0 => 'TB',
                default => 'Yếu',
            };
            $semesterGPA[$student->id] = [
                'gpa' => $gpa,
                'classification' => $classification,
                'total_credits' => $totalCredits,
            ];
        }

        return view('dao-tao.grades.class-semester', compact(
            'studentClass', 'semesters', 'currentSemester', 'classSubjects',
            'students', 'gradeMatrix', 'semesterGPA'
        ));
    }

    /**
     * KHÓA/MỞ ĐIỂM cho 1 phân công lớp-môn
     */
    public function toggleLock(ClassSubject $classSubject)
    {
        $classSubject->load('subject');
        $newState = !$classSubject->grade_locked;
        $classSubject->update([
            'grade_locked' => $newState,
            'grade_locked_at' => $newState ? now() : null,
            'grade_locked_by' => $newState ? auth()->id() : null,
        ]);

        $msg = $newState
            ? "Đã KHÓA điểm: {$classSubject->subject->name}"
            : "Đã MỞ KHÓA điểm: {$classSubject->subject->name}";

        return back()->with('success', $msg);
    }

    /**
     * NHẬP ĐIỂM THI LẠI (lần 2)
     */
    public function retakeEntry(StudentClass $studentClass, Subject $subject)
    {
        $classSubject = ClassSubject::where('student_class_id', $studentClass->id)
            ->where('subject_id', $subject->id)
            ->with(['semester', 'teacher'])
            ->first();

        if (!$classSubject) {
            return back()->with('error', 'Môn học chưa được phân công.');
        }

        $gradeConfigs = GradeConfig::where('subject_id', $subject->id)
            ->orderBy('display_order')->get();

        if ($gradeConfigs->isEmpty()) {
            GradeConfig::createDefaultConfig($subject->id);
            $gradeConfigs = GradeConfig::where('subject_id', $subject->id)
                ->orderBy('display_order')->get();
        }

        // Chỉ lấy SV đã rớt lần 1
        $failedStudentIds = Grade::where('class_subject_id', $classSubject->id)
            ->where('attempt_number', 1)
            ->where('grade_status', 'khong_dat')
            ->pluck('student_id');

        $students = Student::whereIn('id', $failedStudentIds)
            ->orderBy('full_name')->get();

        $firstAttemptGrades = Grade::where('class_subject_id', $classSubject->id)
            ->where('attempt_number', 1)
            ->whereIn('student_id', $failedStudentIds)
            ->get()->keyBy('student_id');

        $existingGrades = Grade::where('class_subject_id', $classSubject->id)
            ->where('attempt_number', 2)
            ->get()->keyBy('student_id');

        return view('dao-tao.grades.retake-entry', compact(
            'studentClass', 'subject', 'classSubject', 'gradeConfigs',
            'students', 'firstAttemptGrades', 'existingGrades'
        ));
    }

    /**
     * Lưu điểm thi lại (attempt=2)
     */
    public function storeRetakeGrades(Request $request, StudentClass $studentClass, Subject $subject)
    {
        $classSubject = ClassSubject::where('student_class_id', $studentClass->id)
            ->where('subject_id', $subject->id)->firstOrFail();

        $validated = $request->validate([
            'grades' => 'required|array',
            'grades.*.student_id' => 'required|exists:students,id',
        ]);

        $savedCount = 0;
        DB::transaction(function () use ($validated, $classSubject, &$savedCount) {
            foreach ($validated['grades'] as $gradeData) {
                $studentId = $gradeData['student_id'];
                $componentScores = $gradeData['scores'] ?? [];

                $hasAnyScore = false;
                foreach ($componentScores as $v) {
                    if ($v !== null && $v !== '') { $hasAnyScore = true; break; }
                }
                if (!$hasAnyScore) continue;

                $grade = Grade::updateOrCreate(
                    [
                        'student_id' => $studentId,
                        'class_subject_id' => $classSubject->id,
                        'attempt_number' => 2,
                    ],
                    [
                        'component_scores' => $componentScores,
                        'attendance_score' => $componentScores['CC'] ?? null,
                        'midterm_score' => $componentScores['GK'] ?? null,
                        'final_score' => $componentScores['CK'] ?? null,
                        'practice_score' => $componentScores['TH'] ?? null,
                        'graded_by' => auth()->id(),
                    ]
                );

                $avg = $grade->calculateAverage();
                $letter = $grade->calculateGradeLetter();
                $status = $avg >= 5.0 ? 'dat' : 'khong_dat';

                $grade->update([
                    'average_score' => $avg,
                    'grade_letter' => $letter,
                    'grade_status' => $status,
                ]);

                if ($status === 'dat') {
                    Grade::where('student_id', $studentId)
                        ->where('class_subject_id', $classSubject->id)
                        ->where('attempt_number', 1)
                        ->update(['grade_status' => 'thi_lai_dat']);
                }

                $savedCount++;
            }
        });

        return redirect()->route('dao-tao.dt.grades.retake-entry', [$studentClass, $subject])
            ->with('success', "Đã lưu điểm thi lại cho {$savedCount} sinh viên.");
    }

    /**
     * EXPORT BẢNG ĐIỂM HK ra CSV
     */
    public function exportSemester(Request $request, StudentClass $studentClass)
    {
        $semesterId = $request->input('semester_id');
        $semester = Semester::findOrFail($semesterId);

        $classSubjects = ClassSubject::where('student_class_id', $studentClass->id)
            ->where('semester_id', $semesterId)->with('subject')->orderBy('id')->get();

        $students = Student::where('class_id', $studentClass->id)
            ->where('status', 'dang_hoc')->orderBy('full_name')->get();

        $studentIds = $students->pluck('id')->toArray();
        $csIds = $classSubjects->pluck('id')->toArray();

        $allGrades = Grade::whereIn('student_id', $studentIds)
            ->whereIn('class_subject_id', $csIds)->get();

        $gradeMatrix = [];
        foreach ($allGrades as $g) {
            $gradeMatrix[$g->student_id][$g->class_subject_id] = $g;
        }

        $filename = "BangDiem_{$studentClass->code}_{$semester->name}.csv";

        $headers = ['STT', 'MSSV', 'Ho ten'];
        foreach ($classSubjects as $cs) {
            $headers[] = $cs->subject->code ?? $cs->subject->name;
        }
        $headers[] = 'TB HK';
        $headers[] = 'Xep loai';

        $callback = function () use ($students, $classSubjects, $gradeMatrix, $headers) {
            $file = fopen('php://output', 'w');
            fprintf($file, chr(0xEF) . chr(0xBB) . chr(0xBF));
            fputcsv($file, $headers);

            foreach ($students as $i => $student) {
                $row = [$i + 1, $student->student_code, $student->full_name];
                $totalCredits = 0;
                $weightedSum = 0;

                foreach ($classSubjects as $cs) {
                    $grade = $gradeMatrix[$student->id][$cs->id] ?? null;
                    $avg = $grade?->average_score;
                    $row[] = $avg !== null ? number_format($avg, 1) : '';
                    if ($avg !== null) {
                        $credits = $cs->subject->credits ?? 1;
                        $totalCredits += $credits;
                        $weightedSum += $avg * $credits;
                    }
                }

                $gpa = $totalCredits > 0 ? round($weightedSum / $totalCredits, 2) : '';
                $classification = $gpa !== '' ? match(true) {
                    $gpa >= 8.0 => 'Gioi', $gpa >= 7.0 => 'Kha',
                    $gpa >= 6.0 => 'TB-Kha', $gpa >= 5.0 => 'TB', default => 'Yeu',
                } : '';

                $row[] = $gpa;
                $row[] = $classification;
                fputcsv($file, $row);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ]);
    }
}
