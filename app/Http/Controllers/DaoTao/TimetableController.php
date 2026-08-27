<?php

namespace App\Http\Controllers\DaoTao;

use App\Http\Controllers\Controller;
use App\Models\Timetable;
use App\Models\ClassSubject;
use App\Models\StudentClass;
use App\Models\Semester;
use Illuminate\Http\Request;

class TimetableController extends Controller
{
    /**
     * TKB dạng lưới — theo lớp + HK
     */
    public function index(Request $request)
    {
        $classes = StudentClass::with('groups')->orderBy('name')->get();
        $semesters = Semester::orderByDesc('id')->get();

        $selectedClassId = $request->input('class_id');
        $selectedSemesterId = $request->input('semester_id');

        $timetableData = [];

        if ($selectedClassId) {
            $selectedClass = StudentClass::with('groups')->findOrFail($selectedClassId);
            $groupIds = $selectedClass->groups->pluck('id')->toArray();
            $allClassIds = array_merge([$selectedClassId], $groupIds);

            $query = Timetable::with(['classSubject.subject', 'classSubject.semester', 'studentClass'])
                ->where(function ($q) use ($allClassIds) {
                    $q->whereIn('student_class_id', $allClassIds)
                      ->orWhereHas('classSubject', fn($q2) => $q2->whereIn('student_class_id', $allClassIds));
                });

            if ($selectedSemesterId) {
                $query->whereHas('classSubject', fn($q) => $q->where('semester_id', $selectedSemesterId));
            }

            $entries = $query->orderBy('day_of_week')->orderBy('session')->get();

            // Build grid: day => session => entries
            foreach (Timetable::DAYS as $day => $label) {
                foreach (['sang', 'chieu'] as $sess) {
                    $timetableData[$day][$sess] = $entries->filter(function ($e) use ($day, $sess) {
                        return $e->day_of_week == $day && $e->session === $sess;
                    })->values();
                }
            }
        }

        return view('dao-tao.timetable.index', compact(
            'classes', 'semesters', 'timetableData', 'selectedClassId', 'selectedSemesterId'
        ));
    }

    /**
     * Form thêm giờ học
     */
    public function create(Request $request)
    {
        $classSubjects = ClassSubject::with(['subject', 'studentClass', 'semester'])
            ->where('status', 'active')
            ->orderByDesc('semester_id')
            ->get();

        // Nếu có class_subject_id sẵn
        $preselected = $request->input('class_subject_id');
        $preClassSubject = $preselected ? ClassSubject::with(['studentClass.groups'])->find($preselected) : null;

        // DS lớp con (nhóm A, B) cho dropdown
        $subGroups = [];
        if ($preClassSubject && $preClassSubject->studentClass) {
            $subGroups = $preClassSubject->studentClass->groups()->orderBy('class_group')->get();
        }

        return view('dao-tao.timetable.create', compact('classSubjects', 'preClassSubject', 'subGroups'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'class_subject_id' => 'required|exists:class_subjects,id',
            'student_class_id' => 'nullable|exists:student_classes,id',
            'day_of_week' => 'required|integer|min:2|max:8',
            'session' => 'required|in:sang,chieu',
            'lesson_type' => 'required|in:ly_thuyet,thuc_hanh',
            'time_start' => 'nullable|string|max:5',
            'time_end' => 'nullable|string|max:5',
            'room' => 'nullable|string|max:50',
            'effective_date' => 'nullable|date',
            'end_date' => 'nullable|date',
            'week_start' => 'nullable|integer|min:1',
            'week_end' => 'nullable|integer|min:1',
            'note' => 'nullable|string',
        ]);

        $validated['created_by'] = auth()->id();

        // Default times
        if (empty($validated['time_start'])) {
            $validated['time_start'] = $validated['session'] === 'sang' ? '07:30' : '13:00';
        }
        if (empty($validated['time_end'])) {
            $validated['time_end'] = $validated['session'] === 'sang' ? '11:15' : '16:15';
        }

        Timetable::create($validated);

        return redirect()->route('dao-tao.dt.timetable.index')
            ->with('success', 'Đã thêm vào thời khóa biểu.');
    }

    public function edit(Timetable $timetable)
    {
        $timetable->load(['classSubject.subject', 'classSubject.studentClass.groups']);
        $subGroups = $timetable->classSubject?->studentClass?->groups ?? collect();

        return view('dao-tao.timetable.edit', compact('timetable', 'subGroups'));
    }

    public function update(Request $request, Timetable $timetable)
    {
        $validated = $request->validate([
            'student_class_id' => 'nullable|exists:student_classes,id',
            'day_of_week' => 'required|integer|min:2|max:8',
            'session' => 'required|in:sang,chieu',
            'lesson_type' => 'required|in:ly_thuyet,thuc_hanh',
            'time_start' => 'nullable|string|max:5',
            'time_end' => 'nullable|string|max:5',
            'room' => 'nullable|string|max:50',
            'effective_date' => 'nullable|date',
            'end_date' => 'nullable|date',
            'note' => 'nullable|string',
        ]);

        $timetable->update($validated);
        return redirect()->route('dao-tao.dt.timetable.index')
            ->with('success', 'Đã cập nhật TKB.');
    }

    public function destroy(Timetable $timetable)
    {
        $timetable->delete();
        return back()->with('success', 'Đã xóa.');
    }
}
