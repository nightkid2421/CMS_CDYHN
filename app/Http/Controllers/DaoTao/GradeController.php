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
     * BƯỚC 2: Tổng quan lớp — Format theo HK
     * Cột: MSSV, Họ tên, Ngày sinh, HK1 TB, HK2 TB, ..., Tổng TB, Nợ
     * Click vào TB HK → popup chi tiết các môn
     */
    public function classOverview(StudentClass $studentClass)
    {
        $studentClass->load(['batch', 'organization', 'homeroomTeacher', 'trainingProgramModel']);

        // ── AUTO-DETECT CTĐT từ mã lớp nếu chưa gán ──
        if (!$studentClass->training_program_id) {
            $this->autoDetectTrainingProgram($studentClass);
            $studentClass->load('trainingProgramModel');
        }

        // ── AUTO-POPULATE: tạo class_subjects từ CTĐT nếu chưa có ──
        if ($studentClass->training_program_id) {
            $this->autoPopulateClassSubjects($studentClass);
        } else {
            $this->syncClassSubjectsFromSchedules($studentClass);
        }

        // Sinh viên đang học
        $students = Student::where('class_id', $studentClass->id)
            ->where('status', 'dang_hoc')
            ->orderBy('full_name')
            ->get();

        // Tất cả class_subjects cho lớp này
        $allClassSubjects = ClassSubject::where('student_class_id', $studentClass->id)
            ->with(['subject', 'semester'])
            ->orderBy('semester_id')
            ->get();

        if ($allClassSubjects->isEmpty()) {
            return view('dao-tao.grades.class-overview', [
                'studentClass' => $studentClass,
                'students' => $students,
                'semesters' => collect(),
                'semesterData' => [],
                'overallData' => [],
                'hasNoSubjects' => true,
            ]);
        }

        // Nhóm class_subjects theo semester
        $csBySemester = $allClassSubjects->groupBy('semester_id');
        $semesters = Semester::whereIn('id', $csBySemester->keys())->orderBy('id')->get();

        // Lấy tất cả điểm 1 lần
        $studentIds = $students->pluck('id')->toArray();
        $csIds = $allClassSubjects->pluck('id')->toArray();
        $allGrades = Grade::whereIn('student_id', $studentIds)
            ->whereIn('class_subject_id', $csIds)
            ->get();

        // Build: mỗi SV → mỗi HK → TB + nợ
        $semesterData = []; // [student_id][semester_id] => {gpa, debt, classification}
        $overallData = [];  // [student_id] => {gpa, totalDebt, classification}
        $debtStatuses = ['khong_dat', 'vang_thi', 'khong_du_dk'];

        foreach ($students as $student) {
            $studentGrades = $allGrades->where('student_id', $student->id);
            $overallCredits = 0;
            $overallWeighted = 0;
            $totalDebt = 0;

            foreach ($semesters as $sem) {
                $semCS = $csBySemester->get($sem->id, collect());
                $credits = 0;
                $weighted = 0;
                $debt = 0;

                foreach ($semCS as $cs) {
                    $grade = $studentGrades->firstWhere('class_subject_id', $cs->id);
                    $subCredits = $cs->subject->credits ?? 1;

                    if ($grade && $grade->average_score !== null) {
                        $credits += $subCredits;
                        $weighted += $grade->average_score * $subCredits;
                        if (in_array($grade->grade_status, $debtStatuses)) {
                            $debt++;
                        }
                    } else {
                        // HK đã qua mà chưa có điểm → nợ
                        if ($cs->semester && $cs->semester->end_date && $cs->semester->end_date->lt(now())) {
                            $debt++;
                        }
                    }
                }

                $gpa = $credits > 0 ? round($weighted / $credits, 2) : null;
                $semesterData[$student->id][$sem->id] = [
                    'gpa' => $gpa,
                    'debt' => $debt,
                    'credits' => $credits,
                    'classification' => $this->classify($gpa),
                ];

                $overallCredits += $credits;
                $overallWeighted += $weighted;
                $totalDebt += $debt;
            }

            $overallGPA = $overallCredits > 0 ? round($overallWeighted / $overallCredits, 2) : null;
            $overallData[$student->id] = [
                'gpa' => $overallGPA,
                'totalDebt' => $totalDebt,
                'classification' => $this->classify($overallGPA),
            ];
        }

        return view('dao-tao.grades.class-overview', compact(
            'studentClass', 'students', 'semesters', 'semesterData', 'overallData'
        ));
    }

    /** Xếp loại theo điểm */
    private function classify(?float $gpa): string
    {
        if ($gpa === null) return '—';
        return match(true) {
            $gpa >= 8.0 => 'Giỏi',
            $gpa >= 7.0 => 'Khá',
            $gpa >= 6.0 => 'TB-Khá',
            $gpa >= 5.0 => 'TB',
            default => 'Yếu',
        };
    }

    /**
     * AUTO-DETECT: Nhận diện CTĐT từ mã lớp
     * K24P1 → P = Dược, K24N1 → N = Điều dưỡng, K24C1 → C = CSSD, ...
     */
    private function autoDetectTrainingProgram(StudentClass $studentClass): void
    {
        $code = $studentClass->code ?? $studentClass->name ?? '';
        $letter = null;

        // Pattern: K{số}{chữ}{số} — VD: K24P1, K24N1
        if (preg_match('/K\d+([A-Z])/i', $code, $m)) {
            $letter = strtoupper($m[1]);
        }

        // Fallback: nhận diện từ tên lớp
        if (!$letter) {
            $nameUpper = mb_strtoupper($studentClass->name ?? '');
            if (str_contains($nameUpper, 'CSSD') || str_contains($nameUpper, 'CHĂM SÓC')) $letter = 'C';
            elseif (str_contains($nameUpper, 'DƯỢC')) $letter = 'P';
            elseif (str_contains($nameUpper, 'ĐIỀU DƯỠNG')) $letter = 'N';
            elseif (str_contains($nameUpper, 'Y SĨ') || str_contains($nameUpper, 'ĐA KHOA')) $letter = 'Y';
            elseif (str_contains($nameUpper, 'CỔ TRUYỀN') || str_contains($nameUpper, 'YHCT')) $letter = 'T';
        }

        if (!$letter) return;

        // Tìm training_program theo từ khóa
        $searchTerms = match($letter) {
            'P' => ['dược', 'duoc'],
            'N' => ['điều dưỡng', 'dieu duong'],
            'C' => ['chăm sóc', 'cssd', 'sắc đẹp'],
            'Y' => ['y sĩ', 'y si', 'đa khoa'],
            'T' => ['y học cổ truyền', 'yhct', 'cổ truyền'],
            default => [],
        };

        $program = null;
        foreach ($searchTerms as $term) {
            $program = \App\Models\TrainingProgram::where('name', 'like', "%{$term}%")
                ->orWhere('code', 'like', "%{$term}%")
                ->first();
            if ($program) break;
        }

        if ($program) {
            $studentClass->update(['training_program_id' => $program->id]);
            $studentClass->training_program_id = $program->id;
        }
    }

    /**
     * AUTO-POPULATE: Tạo class_subjects cho TẤT CẢ môn trong CTĐT nếu chưa có
     */
    private function autoPopulateClassSubjects(StudentClass $studentClass): int
    {
        $program = $studentClass->trainingProgramModel;
        if (!$program) return 0;

        $programSubjects = $program->subjects()->withPivot('semester_order')->get();
        if ($programSubjects->isEmpty()) {
            $programSubjects = $program->directSubjects()->get();
        }
        if ($programSubjects->isEmpty()) return 0;

        $semesters = Semester::orderBy('id')->get();
        if ($semesters->isEmpty()) return 0;

        $existingSubjectIds = ClassSubject::where('student_class_id', $studentClass->id)
            ->pluck('subject_id')->toArray();

        $count = 0;
        foreach ($programSubjects as $subject) {
            if (in_array($subject->id, $existingSubjectIds)) continue;

            $semOrder = $subject->pivot->semester_order ?? $subject->semester_order ?? 1;
            $targetSemester = $semesters->values()->get($semOrder - 1) ?? $semesters->first();

            $teacherId = \App\Models\WeeklySchedule::where('student_class_id', $studentClass->id)
                ->where('subject_id', $subject->id)
                ->whereNotNull('teacher_id')
                ->value('teacher_id');

            ClassSubject::create([
                'student_class_id' => $studentClass->id,
                'subject_id' => $subject->id,
                'semester_id' => $targetSemester->id,
                'teacher_id' => $teacherId,
                'status' => 'active',
                'created_by' => auth()->id(),
            ]);
            $count++;
        }
        return $count;
    }

    /**
     * AUTO-SYNC: Tạo class_subjects từ weekly_schedules
     * Khi cán bộ đã phân công GD (TKB) nhưng chưa tạo class_subjects
     */
    private function syncClassSubjectsFromSchedules(StudentClass $studentClass): int
    {
        // Lấy tất cả cặp (subject_id, teacher_id) duy nhất từ weekly_schedules
        $schedules = \App\Models\WeeklySchedule::where('student_class_id', $studentClass->id)
            ->select('subject_id', 'teacher_id')
            ->distinct()
            ->get();

        if ($schedules->isEmpty()) return 0;

        // Tìm HK hiện tại hoặc gần nhất
        $currentSemester = Semester::where('start_date', '<=', now())
            ->where('end_date', '>=', now())
            ->first();

        if (!$currentSemester) {
            $currentSemester = Semester::orderByDesc('id')->first();
        }

        if (!$currentSemester) return 0;

        $count = 0;
        foreach ($schedules as $ws) {
            if (!$ws->subject_id) continue;

            $exists = ClassSubject::where('student_class_id', $studentClass->id)
                ->where('subject_id', $ws->subject_id)
                ->exists();

            if (!$exists) {
                ClassSubject::create([
                    'student_class_id' => $studentClass->id,
                    'subject_id' => $ws->subject_id,
                    'semester_id' => $currentSemester->id,
                    'teacher_id' => $ws->teacher_id,
                    'status' => 'active',
                    'created_by' => auth()->id(),
                ]);
                $count++;
            }
        }

        return $count;
    }


    /**
     * API: Chi tiết điểm 1 SV trong 1 HK (cho popup AJAX)
     */
    public function semesterDetailApi(StudentClass $studentClass, Student $student, Semester $semester)
    {
        $classSubjects = ClassSubject::where('student_class_id', $studentClass->id)
            ->where('semester_id', $semester->id)
            ->with('subject')
            ->orderBy('id')
            ->get();

        $grades = Grade::where('student_id', $student->id)
            ->whereIn('class_subject_id', $classSubjects->pluck('id'))
            ->get()
            ->keyBy('class_subject_id');

        $rows = [];
        foreach ($classSubjects as $cs) {
            $grade = $grades->get($cs->id);
            $rows[] = [
                'subject_name' => $cs->subject->name ?? '',
                'subject_code' => $cs->subject->code ?? '',
                'credits' => $cs->subject->credits ?? 0,
                'scores' => $grade?->component_scores ?? [],
                'average' => $grade?->average_score,
                'status' => $grade?->grade_status,
                'status_label' => match($grade?->grade_status) {
                    'dat' => 'Đạt',
                    'khong_dat' => 'Không đạt',
                    'vang_thi' => 'Vắng thi',
                    'khong_du_dk' => 'Không đủ ĐK',
                    'thi_lai_dat' => 'Thi lại đạt',
                    default => '—',
                },
            ];
        }

        return response()->json([
            'student_name' => $student->full_name,
            'semester_name' => $semester->display_name,
            'rows' => $rows,
        ]);
    }

    /**
     * BƯỚC 2b: Chi tiết điểm 1 sinh viên trong lớp
     */
    public function studentDetail(StudentClass $studentClass, Student $student)
    {
        $studentClass->load(['batch', 'organization', 'trainingProgramModel']);

        // Tất cả class_subjects cho lớp → nhóm theo HK
        $classSubjects = ClassSubject::where('student_class_id', $studentClass->id)
            ->with(['subject', 'semester'])
            ->orderBy('semester_id')
            ->get();

        // Tất cả điểm của SV này
        $grades = Grade::where('student_id', $student->id)
            ->whereIn('class_subject_id', $classSubjects->pluck('id'))
            ->get()
            ->keyBy('class_subject_id');

        // Nhóm theo HK
        $grouped = $classSubjects->groupBy('semester_id');
        $semesters = Semester::whereIn('id', $grouped->keys())->orderBy('id')->get();

        // Tính GPA mỗi HK + tổng
        $semesterStats = [];
        $overallCredits = 0;
        $overallWeighted = 0;
        $totalDebt = 0;
        $debtStatuses = ['khong_dat', 'vang_thi', 'khong_du_dk'];

        foreach ($semesters as $sem) {
            $semCS = $grouped->get($sem->id, collect());
            $credits = 0;
            $weighted = 0;
            $debt = 0;

            foreach ($semCS as $cs) {
                $grade = $grades->get($cs->id);
                $subCredits = $cs->subject->credits ?? 1;
                if ($grade && $grade->average_score !== null) {
                    $credits += $subCredits;
                    $weighted += $grade->average_score * $subCredits;
                    if (in_array($grade->grade_status, $debtStatuses)) $debt++;
                }
            }

            $gpa = $credits > 0 ? round($weighted / $credits, 2) : null;
            $semesterStats[$sem->id] = [
                'gpa' => $gpa,
                'credits' => $credits,
                'debt' => $debt,
                'classification' => $this->classify($gpa),
            ];
            $overallCredits += $credits;
            $overallWeighted += $weighted;
            $totalDebt += $debt;
        }

        $overallGPA = $overallCredits > 0 ? round($overallWeighted / $overallCredits, 2) : null;

        return view('dao-tao.grades.student-detail', compact(
            'studentClass', 'student', 'semesters', 'grouped', 'grades',
            'semesterStats', 'overallGPA', 'overallCredits', 'totalDebt'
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
        $studentClass->load(['batch', 'trainingProgramModel']);

        // Auto-detect + auto-populate nếu chưa có
        if (!$studentClass->training_program_id) {
            $this->autoDetectTrainingProgram($studentClass);
            $studentClass->load('trainingProgramModel');
        }
        if ($studentClass->training_program_id) {
            $this->autoPopulateClassSubjects($studentClass);
        }

        // Lấy tất cả HK có phân công cho lớp này
        $semesters = Semester::whereIn('id', function ($q) use ($studentClass) {
            $q->select('semester_id')->from('class_subjects')
              ->where('student_class_id', $studentClass->id);
        })->orderByDesc('id')->get();

        // Chọn HK (mặc định = HK mới nhất)
        $semesterId = $request->input('semester_id', $semesters->first()?->id);
        $currentSemester = $semesters->firstWhere('id', $semesterId) ?? $semesters->first();

        if (!$currentSemester) {
            return redirect('/dao-tao/dao-tao/diem/lop/' . $studentClass->id)
                ->with('error', 'Lớp chưa có phân công HK. Hãy xếp lịch HK trước.');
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

    /**
     * IMPORT ĐIỂM TỪ EXCEL
     * Form: chọn lớp + HK + upload file
     * Template: MSSV | Họ tên | CC | GK | CK | TH
     */
    public function importForm(StudentClass $studentClass)
    {
        $studentClass->load('batch');
        $semesters = Semester::whereIn('id', function ($q) use ($studentClass) {
            $q->select('semester_id')->from('class_subjects')
              ->where('student_class_id', $studentClass->id);
        })->orderBy('id')->get();

        $classSubjects = ClassSubject::where('student_class_id', $studentClass->id)
            ->with('subject')
            ->orderBy('semester_id')
            ->get();

        return view('dao-tao.grades.import', compact('studentClass', 'semesters', 'classSubjects'));
    }

    /**
     * Tải template Excel (.xlsx) — đã điền sẵn MSSV + tên SV
     */
    public function downloadTemplate(Request $request, StudentClass $studentClass)
    {
        $subjectId = $request->input('subject_id');
        $classSubject = ClassSubject::where('student_class_id', $studentClass->id)
            ->where('subject_id', $subjectId)
            ->with(['subject', 'semester'])
            ->first();

        if (!$classSubject) {
            return back()->with('error', 'Môn chưa được phân công cho lớp.');
        }

        $students = Student::where('class_id', $studentClass->id)
            ->where('status', 'dang_hoc')
            ->orderBy('full_name')
            ->get();

        // Lấy cấu hình hệ số
        $gradeConfigs = GradeConfig::where('subject_id', $subjectId)
            ->orderBy('display_order')->get();

        if ($gradeConfigs->isEmpty()) {
            GradeConfig::createDefaultConfig($subjectId);
            $gradeConfigs = GradeConfig::where('subject_id', $subjectId)
                ->orderBy('display_order')->get();
        }

        $subjectCode = $classSubject->subject->code ?? 'mon';
        $classCode = $studentClass->code ?? $studentClass->name ?? 'lop';
        $filename = "NhapDiem_{$classCode}_{$subjectCode}.xlsx";

        $export = new \App\Exports\GradeTemplateExport($studentClass, $classSubject, $students, $gradeConfigs);

        return \Maatwebsite\Excel\Facades\Excel::download($export, $filename);
    }

    /**
     * Xử lý import file điểm (.xlsx hoặc .csv)
     */
    public function importGrades(Request $request, StudentClass $studentClass)
    {
        $request->validate([
            'file' => 'required|file|mimes:csv,txt,xlsx,xls',
        ]);

        $file = $request->file('file');
        $ext = strtolower($file->getClientOriginalExtension());

        // Đọc file: xlsx dùng GradeImport, csv dùng str_getcsv
        if (in_array($ext, ['xlsx', 'xls'])) {
            $import = new \App\Imports\GradeImport();
            \Maatwebsite\Excel\Facades\Excel::import($import, $file);
            $header = $import->getHeaderRow();
            $dataRows = $import->getDataRows();
            $subjectCode = $import->detectSubjectCode();
        } else {
            // CSV fallback
            $allRows = array_map('str_getcsv', file($file->getPathname()));
            $firstCell = trim(preg_replace('/[\x{FEFF}]/u', '', $allRows[0][0] ?? ''));
            if (str_starts_with($firstCell, '#MA_MON:')) {
                $subjectCode = str_replace('#MA_MON:', '', $firstCell);
                $header = $allRows[1] ?? [];
                $dataRows = array_slice($allRows, 2);
            } else {
                $subjectCode = null;
                $header = $allRows[0] ?? [];
                $dataRows = array_slice($allRows, 1);
            }
        }

        if (empty($header) || empty($dataRows)) {
            return back()->with('error', 'File rỗng hoặc không đúng format.');
        }

        // Auto-detect subject
        $subjectId = $request->input('subject_id');
        if ($subjectCode && !$subjectId) {
            $detectedSubject = \App\Models\Subject::where('code', $subjectCode)->first()
                ?? \App\Models\Subject::find($subjectCode);
            if ($detectedSubject) $subjectId = $detectedSubject->id;
        }

        if (!$subjectId) {
            return back()->with('error', 'Không xác định được môn. Hãy dùng file mẫu có mã môn.');
        }

        $classSubject = ClassSubject::where('student_class_id', $studentClass->id)
            ->where('subject_id', $subjectId)
            ->first();

        if (!$classSubject) {
            return back()->with('error', 'Môn chưa được phân công cho lớp.');
        }

        if ($classSubject->isGradeLocked()) {
            return back()->with('error', 'Điểm đã bị KHÓA.');
        }

        $gradeConfigs = GradeConfig::where('subject_id', $subjectId)
            ->orderBy('display_order')->get();
        $configCodes = $gradeConfigs->pluck('component_code')->toArray();

        // Bỏ BOM nếu có
        $header[0] = preg_replace('/[\x{FEFF}]/u', '', trim($header[0] ?? ''));

        // Tìm vị trí cột MSSV và các cột điểm
        $mssvCol = null;
        $scoreCols = [];

        foreach ($header as $i => $h) {
            $h = trim($h ?? '');
            if (in_array(strtoupper($h), ['MSSV', 'MA_SV', 'MASV'])) {
                $mssvCol = $i;
            }
            foreach ($configCodes as $code) {
                if (strtoupper($h) === strtoupper($code)) {
                    $scoreCols[$code] = $i;
                }
            }
        }

        if ($mssvCol === null) $mssvCol = 1; // Fallback: cột B

        $savedCount = 0;
        $errors = [];

        DB::transaction(function () use ($dataRows, $mssvCol, $scoreCols, $classSubject, $configCodes, &$savedCount, &$errors) {
            foreach ($dataRows as $ri => $row) {
                $mssv = trim($row[$mssvCol] ?? '');
                if (empty($mssv)) continue;

                $student = Student::where('student_code', $mssv)
                    ->where('class_id', $classSubject->student_class_id)
                    ->first();

                if (!$student) {
                    $errors[] = "Dòng " . ($ri + 3) . ": MSSV '{$mssv}' không tìm thấy.";
                    continue;
                }

                $componentScores = [];
                $hasAny = false;
                foreach ($configCodes as $code) {
                    $colIdx = $scoreCols[$code] ?? null;
                    if ($colIdx !== null && isset($row[$colIdx]) && $row[$colIdx] !== '' && $row[$colIdx] !== null) {
                        $val = str_replace(',', '.', trim($row[$colIdx]));
                        if (is_numeric($val) && $val >= 0 && $val <= 10) {
                            $componentScores[$code] = (float)$val;
                            $hasAny = true;
                        }
                    }
                }

                if (!$hasAny) continue;

                $grade = Grade::updateOrCreate(
                    [
                        'student_id' => $student->id,
                        'class_subject_id' => $classSubject->id,
                        'attempt_number' => 1,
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

                $savedCount++;
            }
        });

        $subjectName = \App\Models\Subject::find($subjectId)?->name ?? '';
        $msg = "Đã import điểm môn \"{$subjectName}\" cho {$savedCount} sinh viên.";
        if (!empty($errors)) {
            $msg .= ' Lỗi: ' . implode('; ', array_slice($errors, 0, 5));
        }

        return back()->with($savedCount > 0 ? 'success' : 'error', $msg);
    }
}
