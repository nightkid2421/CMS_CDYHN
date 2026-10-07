<?php

namespace App\Http\Controllers\DaoTao;

use App\Http\Controllers\Controller;
use App\Models\ClassSubject;
use App\Models\StudentClass;
use App\Models\Subject;
use App\Models\Semester;
use App\Models\Staff;
use Illuminate\Http\Request;

class ClassSubjectController extends Controller
{
    public function index(Request $request)
    {
        $query = ClassSubject::with(['studentClass', 'subject', 'semester', 'teacher']);

        if ($request->filled('semester_id')) {
            $query->where('semester_id', $request->semester_id);
        }

        if ($request->filled('class_id')) {
            $query->where('student_class_id', $request->class_id);
        }

        $classSubjects = $query->orderByDesc('semester_id')->paginate(20)->withQueryString();
        $semesters = Semester::orderByDesc('id')->get();
        $classes = StudentClass::whereNull('parent_class_id')->orderBy('name')->get();

        return view('dao-tao.class-subjects.index', compact('classSubjects', 'semesters', 'classes'));
    }

    public function create()
    {
        $classes = StudentClass::whereNull('parent_class_id')->orderBy('name')->get();
        $subjects = Subject::active()->orderBy('name')->get();
        $semesters = Semester::orderByDesc('id')->get();
        $teachers = Staff::where('status', 'dang_lam')
            ->orderBy('full_name')->get();

        return view('dao-tao.class-subjects.create', compact('classes', 'subjects', 'semesters', 'teachers'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'student_class_id' => 'required|exists:student_classes,id',
            'subject_id' => 'required|exists:subjects,id',
            'semester_id' => 'required|exists:semesters,id',
            'teacher_id' => 'nullable|exists:staff,id',
            'room' => 'nullable|string|max:50',
            'max_students' => 'nullable|integer|min:1',
            'note' => 'nullable|string',
        ]);

        // Check duplicate
        $exists = ClassSubject::where('student_class_id', $validated['student_class_id'])
            ->where('subject_id', $validated['subject_id'])
            ->where('semester_id', $validated['semester_id'])
            ->exists();

        if ($exists) {
            return back()->withInput()->with('error', 'Lớp-Môn-HK này đã được phân công.');
        }

        $validated['created_by'] = auth()->id();
        ClassSubject::create($validated);

        return redirect()->route('dao-tao.dt.class-subjects.index')
            ->with('success', 'Đã phân công giảng dạy thành công.');
    }

    public function edit(ClassSubject $classSubject)
    {
        $classSubject->load(['studentClass', 'subject', 'semester']);
        $teachers = Staff::where('status', 'dang_lam')
            ->orderBy('full_name')->get();

        return view('dao-tao.class-subjects.edit', compact('classSubject', 'teachers'));
    }

    public function update(Request $request, ClassSubject $classSubject)
    {
        $validated = $request->validate([
            'teacher_id' => 'nullable|exists:staff,id',
            'room' => 'nullable|string|max:50',
            'max_students' => 'nullable|integer|min:1',
            'status' => 'required|in:active,completed,cancelled',
            'note' => 'nullable|string',
        ]);

        $classSubject->update($validated);

        return redirect()->route('dao-tao.dt.class-subjects.index')
            ->with('success', 'Đã cập nhật phân công.');
    }

    public function destroy(ClassSubject $classSubject)
    {
        if ($classSubject->grades()->exists()) {
            return back()->with('error', 'Không thể xóa: đã có điểm cho phân công này.');
        }
        $classSubject->delete();
        return redirect()->route('dao-tao.dt.class-subjects.index')
            ->with('success', 'Đã xóa phân công.');
    }

    /**
     * Xếp lịch HK cho 1 lớp
     * - Nếu có CTĐT: hiện môn từ CTĐT
     * - Nếu không: hiện môn từ weekly_schedules + tất cả môn active
     */
    public function classSchedule(StudentClass $studentClass)
    {
        $studentClass->load(['batch', 'organization', 'trainingProgramModel']);

        // Auto-detect CTĐT từ mã lớp nếu chưa gán
        if (!$studentClass->training_program_id) {
            $this->autoDetectTrainingProgram($studentClass);
            $studentClass->load('trainingProgramModel');
        }

        $trainingProgram = $studentClass->trainingProgramModel;

        // Lấy môn để hiển thị
        if ($trainingProgram) {
            // Có CTĐT → hiện môn thuộc CTĐT
            $programSubjects = $trainingProgram->subjects()->withPivot('semester_order', 'sort_order')->get();
        } else {
            // Không có CTĐT → lấy môn từ weekly_schedules + class_subjects đã có
            $wsSubjectIds = \App\Models\WeeklySchedule::where('student_class_id', $studentClass->id)
                ->whereNotNull('subject_id')
                ->pluck('subject_id')
                ->unique();

            $csSubjectIds = ClassSubject::where('student_class_id', $studentClass->id)
                ->pluck('subject_id')
                ->unique();

            $allSubjectIds = $wsSubjectIds->merge($csSubjectIds)->unique();

            if ($allSubjectIds->isNotEmpty()) {
                $programSubjects = Subject::whereIn('id', $allSubjectIds)->orderBy('name')->get();
            } else {
                // Fallback: hiện tất cả môn active
                $programSubjects = Subject::where('status', 'active')->orderBy('name')->get();
            }
        }

        // Đã phân công cho lớp này
        $assigned = ClassSubject::where('student_class_id', $studentClass->id)
            ->get()
            ->keyBy(fn($cs) => $cs->subject_id . '_' . $cs->semester_id);

        // Cũng track theo subject_id để biết môn nào đã được assign
        $assignedBySubject = ClassSubject::where('student_class_id', $studentClass->id)
            ->get()
            ->groupBy('subject_id');

        // DS HK
        $semesters = Semester::orderBy('id')->get();

        return view('dao-tao.class-subjects.class-schedule', compact(
            'studentClass', 'trainingProgram', 'programSubjects', 'assigned', 'assignedBySubject', 'semesters'
        ));
    }

    /**
     * Lưu xếp lịch HK cho lớp — batch create/delete class_subjects
     */
    public function storeClassSchedule(Request $request, StudentClass $studentClass)
    {
        $validated = $request->validate([
            'assignments' => 'nullable|array',
            'assignments.*.subject_id' => 'required|exists:subjects,id',
            'assignments.*.semester_id' => 'required|exists:semesters,id',
        ]);

        $assignments = $validated['assignments'] ?? [];

        // Lấy class_subjects hiện tại (chưa có điểm)
        $existing = ClassSubject::where('student_class_id', $studentClass->id)->get();

        // Build set mới: subject_id_semesterId
        $newKeys = [];
        foreach ($assignments as $a) {
            $newKeys[$a['subject_id'] . '_' . $a['semester_id']] = $a;
        }

        // Xóa những cái không còn trong danh sách mới (nếu chưa có điểm)
        foreach ($existing as $cs) {
            $key = $cs->subject_id . '_' . $cs->semester_id;
            if (!isset($newKeys[$key])) {
                if (!$cs->grades()->exists()) {
                    $cs->delete();
                }
            }
        }

        // Thêm mới
        $addedCount = 0;
        foreach ($assignments as $a) {
            $key = $a['subject_id'] . '_' . $a['semester_id'];
            $existsAlready = $existing->first(fn($cs) => $cs->subject_id == $a['subject_id'] && $cs->semester_id == $a['semester_id']);
            if (!$existsAlready) {
                ClassSubject::create([
                    'student_class_id' => $studentClass->id,
                    'subject_id' => $a['subject_id'],
                    'semester_id' => $a['semester_id'],
                    'status' => 'active',
                    'created_by' => auth()->id(),
                ]);
                $addedCount++;
            }
        }

        return back()->with('success', "Đã lưu xếp lịch. Thêm {$addedCount} phân công mới.");
    }

    /**
     * AUTO-DETECT: Nhận diện CTĐT từ mã lớp
     */
    private function autoDetectTrainingProgram(StudentClass $studentClass): void
    {
        $code = $studentClass->code ?? $studentClass->name ?? '';
        $letter = null;

        if (preg_match('/K\d+([A-Z])/i', $code, $m)) {
            $letter = strtoupper($m[1]);
        }

        if (!$letter) {
            $nameUpper = mb_strtoupper($studentClass->name ?? '');
            if (str_contains($nameUpper, 'CSSD') || str_contains($nameUpper, 'CHĂM SÓC')) $letter = 'C';
            elseif (str_contains($nameUpper, 'DƯỢC')) $letter = 'P';
            elseif (str_contains($nameUpper, 'ĐIỀU DƯỠNG')) $letter = 'N';
            elseif (str_contains($nameUpper, 'Y SĨ') || str_contains($nameUpper, 'ĐA KHOA')) $letter = 'Y';
            elseif (str_contains($nameUpper, 'CỔ TRUYỀN') || str_contains($nameUpper, 'YHCT')) $letter = 'T';
        }

        if (!$letter) return;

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

    public function show(\App\Models\ClassSubject $classSubject)
    {
        return redirect()->route('dao-tao.dt.class-subjects.edit', $classSubject);
    }
}
