<?php

namespace App\Http\Controllers\DaoTao;

use App\Http\Controllers\Controller;
use App\Models\ExamSchedule;
use App\Models\ClassSubject;
use App\Models\StudentClass;
use App\Models\Semester;
use App\Models\Staff;
use Illuminate\Http\Request;

class ExamScheduleController extends Controller
{
    /**
     * DS lịch thi — theo HK hoặc ngày
     */
    public function index(Request $request)
    {
        $query = ExamSchedule::with(['classSubject.subject', 'classSubject.studentClass', 'studentClass']);

        if ($request->filled('semester_id')) {
            $query->whereHas('classSubject', fn($q) => $q->where('semester_id', $request->semester_id));
        }

        if ($request->filled('exam_type')) {
            $query->where('exam_type', $request->exam_type);
        }

        if ($request->filled('exam_date')) {
            $query->whereDate('exam_date', $request->exam_date);
        }

        if ($request->filled('class_id')) {
            $classId = $request->class_id;
            $query->where(function ($q) use ($classId) {
                $q->where('student_class_id', $classId)
                  ->orWhereHas('classSubject', fn($q2) => $q2->where('student_class_id', $classId));
            });
        }

        $exams = $query->orderBy('exam_date')->orderBy('exam_slot')->paginate(30)->withQueryString();
        $semesters = Semester::orderByDesc('id')->get();
        $classes = StudentClass::whereNull('parent_class_id')->orderBy('name')->get();

        return view('dao-tao.exam.index', compact('exams', 'semesters', 'classes'));
    }

    /**
     * Form xếp lịch thi — với listbox chọn lớp/nhóm + ca
     */
    public function create(Request $request)
    {
        $classSubjects = ClassSubject::with(['subject', 'studentClass.groups', 'semester'])
            ->where('status', 'active')
            ->orderByDesc('semester_id')
            ->get();

        $teachers = Staff::where('status', 'dang_lam')->orderBy('full_name')->get();

        $preselected = $request->input('class_subject_id');

        return view('dao-tao.exam.create', compact('classSubjects', 'teachers', 'preselected'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'class_subject_id' => 'required|exists:class_subjects,id',
            'entries' => 'required|array|min:1',
            'entries.*.student_class_id' => 'nullable|exists:student_classes,id',
            'entries.*.exam_date' => 'required|date',
            'entries.*.exam_slot' => 'required|in:ca1,ca2,ca3,ca4',
            'entries.*.room' => 'nullable|string|max:50',
            'exam_type' => 'required|in:giua_ky,cuoi_ky,phuc_khao',
            'supervisor_ids' => 'nullable|array',
            'note' => 'nullable|string',
        ]);

        $created = 0;
        foreach ($validated['entries'] as $entry) {
            ExamSchedule::create([
                'class_subject_id' => $validated['class_subject_id'],
                'student_class_id' => $entry['student_class_id'] ?: null,
                'exam_date' => $entry['exam_date'],
                'exam_slot' => $entry['exam_slot'],
                'exam_type' => $validated['exam_type'],
                'room' => $entry['room'] ?? null,
                'supervisor_ids' => $validated['supervisor_ids'] ?? null,
                'note' => $validated['note'] ?? null,
                'created_by' => auth()->id(),
            ]);
            $created++;
        }

        return redirect()->route('dao-tao.dt.exams.index')
            ->with('success', "Đã xếp {$created} ca thi.");
    }

    public function edit(ExamSchedule $exam)
    {
        $exam->load(['classSubject.subject', 'classSubject.studentClass.groups']);
        $teachers = Staff::where('status', 'dang_lam')->orderBy('full_name')->get();

        return view('dao-tao.exam.edit', compact('exam', 'teachers'));
    }

    public function update(Request $request, ExamSchedule $exam)
    {
        $validated = $request->validate([
            'student_class_id' => 'nullable|exists:student_classes,id',
            'exam_date' => 'required|date',
            'exam_slot' => 'required|in:ca1,ca2,ca3,ca4',
            'exam_type' => 'required|in:giua_ky,cuoi_ky,phuc_khao',
            'room' => 'nullable|string|max:50',
            'supervisor_ids' => 'nullable|array',
            'note' => 'nullable|string',
        ]);

        $exam->update($validated);
        return redirect()->route('dao-tao.dt.exams.index')
            ->with('success', 'Đã cập nhật lịch thi.');
    }

    public function destroy(ExamSchedule $exam)
    {
        $exam->delete();
        return back()->with('success', 'Đã xóa lịch thi.');
    }
}
