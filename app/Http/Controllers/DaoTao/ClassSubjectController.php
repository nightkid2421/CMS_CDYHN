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
}
