<?php

namespace App\Http\Controllers\DaoTao;

use App\Http\Controllers\Controller;
use App\Models\WeeklySchedule;
use App\Models\StudentClass;
use App\Models\Staff;
use App\Models\Subject;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class WeeklyScheduleController extends Controller
{
    /**
     * TKB tuần: Lưới dọc (Sáng/Chiều/Tối × T2-T7)
     */
    public function index(Request $request, StudentClass $studentClass)
    {
        $weekDate = $request->get('week', now()->startOfWeek(Carbon::MONDAY)->format('Y-m-d'));
        $weekStart = Carbon::parse($weekDate)->startOfWeek(Carbon::MONDAY);

        $studentClass->load(['batch', 'organization']);

        // Lấy lịch tuần
        $schedules = WeeklySchedule::forClass($studentClass->id)
            ->forWeek($weekStart->format('Y-m-d'))
            ->with(['subject', 'teacher'])
            ->get();

        // Build grid: session => [day_of_week => schedule]
        $grid = [];
        foreach (['sang', 'chieu', 'toi'] as $session) {
            for ($d = 2; $d <= 7; $d++) {
                $grid[$session][$d] = null;
            }
        }

        foreach ($schedules as $ws) {
            $grid[$ws->session][$ws->day_of_week] = $ws;
        }

        // Ngày cụ thể
        $weekDays = [];
        for ($d = 2; $d <= 7; $d++) {
            $weekDays[$d] = [
                'label' => match($d) { 2 => 'T2', 3 => 'T3', 4 => 'T4', 5 => 'T5', 6 => 'T6', 7 => 'T7' },
                'date' => $weekStart->copy()->addDays($d - 2)->format('d/m'),
                'full' => $weekStart->copy()->addDays($d - 2)->format('Y-m-d'),
            ];
        }

        // Data cho dropdown — GV từ Staff TCHC
        $teachers = Staff::teachers()->active()->orderBy('full_name')->get();
        $subjects = Subject::active()->orderBy('name')->get();

        // Tuần trước / sau
        $prevWeek = $weekStart->copy()->subWeek()->format('Y-m-d');
        $nextWeek = $weekStart->copy()->addWeek()->format('Y-m-d');

        // Check xem tuần trước có lịch không (để hiện nút copy)
        $prevWeekHasData = WeeklySchedule::forClass($studentClass->id)
            ->forWeek($prevWeek)
            ->exists();

        return view('dao-tao.weekly-schedule.index', compact(
            'studentClass', 'grid', 'weekDays', 'weekStart',
            'prevWeek', 'nextWeek', 'teachers', 'subjects',
            'prevWeekHasData', 'schedules'
        ));
    }

    /**
     * Thêm 1 buổi dạy
     */
    public function store(Request $request, StudentClass $studentClass)
    {
        $data = $request->validate([
            'subject_id' => 'required|exists:subjects,id',
            'teacher_id' => 'nullable|exists:staff,id',
            'week_start_date' => 'required|date',
            'day_of_week' => 'required|integer|between:2,8',
            'session' => 'required|in:sang,chieu,toi',
            'room' => 'nullable|string|max:50',
            'lesson_type' => 'required|in:ly_thuyet,thuc_hanh,thi',
            'note' => 'nullable|string',
        ]);

        // Check duplicate slot
        $exists = WeeklySchedule::forClass($studentClass->id)
            ->forWeek($data['week_start_date'])
            ->where('day_of_week', $data['day_of_week'])
            ->where('session', $data['session'])
            ->exists();

        if ($exists) {
            return back()->with('error', 'Buổi này đã có lịch. Vui lòng xóa lịch cũ trước.');
        }

        $data['student_class_id'] = $studentClass->id;
        $data['created_by'] = auth()->id();

        // Check trùng lịch GV
        $conflictWarning = null;
        if ($data['teacher_id']) {
            $teacher = Staff::find($data['teacher_id']);
            $conflicts = $teacher->getConflicts($data['week_start_date'], $data['day_of_week'], $data['session']);
            if (count($conflicts) > 0) {
                $conflictWarning = 'GV ' . $teacher->full_name . ' đang có lịch: ' .
                    collect($conflicts)->map(fn($c) => $c['class_name'] . ' - ' . $c['subject_name'])->implode(', ');
            }
        }

        WeeklySchedule::create($data);

        $msg = 'Đã thêm lịch dạy.';
        if ($conflictWarning) {
            $msg .= ' ⚠️ ' . $conflictWarning;
        }

        return back()->with($conflictWarning ? 'warning' : 'success', $msg);
    }

    /**
     * Cập nhật 1 buổi
     */
    public function update(Request $request, WeeklySchedule $weeklySchedule)
    {
        $data = $request->validate([
            'subject_id' => 'nullable|exists:subjects,id',
            'student_class_id' => 'nullable|exists:student_classes,id',
            'teacher_id' => 'nullable|exists:staff,id',
            'room' => 'nullable|string|max:50',
            'lesson_type' => 'nullable|in:ly_thuyet,thuc_hanh,thi',
            'note' => 'nullable|string',
        ]);

        $weeklySchedule->update($data);
        return back()->with('success', 'Đã cập nhật.');
    }

    /**
     * Xóa 1 buổi
     */
    public function destroy(WeeklySchedule $weeklySchedule)
    {
        $classId = $weeklySchedule->student_class_id;
        $week = $weeklySchedule->week_start_date->format('Y-m-d');
        $weeklySchedule->delete();

        return back()->with('success', 'Đã xóa buổi dạy.');
    }

    /**
     * Dời lịch: chuyển sang ngày/buổi khác trong tuần
     */
    public function moveSlot(Request $request, WeeklySchedule $weeklySchedule)
    {
        $data = $request->validate([
            'new_day_of_week' => 'required|integer|between:2,8',
            'new_session' => 'required|in:sang,chieu,toi',
        ]);

        // Check slot mới có trống không
        $exists = WeeklySchedule::forClass($weeklySchedule->student_class_id)
            ->forWeek($weeklySchedule->week_start_date->format('Y-m-d'))
            ->where('day_of_week', $data['new_day_of_week'])
            ->where('session', $data['new_session'])
            ->where('id', '!=', $weeklySchedule->id)
            ->exists();

        if ($exists) {
            return back()->with('error', 'Buổi đích đã có lịch.');
        }

        $weeklySchedule->update([
            'day_of_week' => $data['new_day_of_week'],
            'session' => $data['new_session'],
        ]);

        return back()->with('success', 'Đã dời lịch.');
    }

    /**
     * Copy toàn bộ lịch tuần trước sang tuần này
     */
    public function copyWeek(Request $request, StudentClass $studentClass)
    {
        $data = $request->validate([
            'from_week' => 'required|date',
            'to_week' => 'required|date',
        ]);

        $existing = WeeklySchedule::forClass($studentClass->id)
            ->forWeek($data['to_week'])
            ->count();

        if ($existing > 0) {
            return back()->with('error', 'Tuần đích đã có lịch. Xóa hết trước khi copy.');
        }

        $prevSchedules = WeeklySchedule::forClass($studentClass->id)
            ->forWeek($data['from_week'])
            ->get();

        if ($prevSchedules->isEmpty()) {
            return back()->with('error', 'Tuần nguồn không có lịch.');
        }

        foreach ($prevSchedules as $ws) {
            WeeklySchedule::create([
                'student_class_id' => $ws->student_class_id,
                'subject_id' => $ws->subject_id,
                'teacher_id' => $ws->teacher_id,
                'week_start_date' => $data['to_week'],
                'day_of_week' => $ws->day_of_week,
                'session' => $ws->session,
                'room' => $ws->room,
                'lesson_type' => $ws->lesson_type,
                'note' => $ws->note,
                'created_by' => auth()->id(),
            ]);
        }

        return back()->with('success', 'Đã copy ' . $prevSchedules->count() . ' buổi từ tuần trước.');
    }

    /**
     * API endpoint: Lịch GV (cho liên trường sync)
     * GET /api/teacher-schedule?staff_code=GV001&week=2026-08-24
     */
    public function apiTeacherSchedule(Request $request)
    {
        $request->validate([
            'staff_code' => 'required|string',
            'week' => 'required|date',
        ]);

        $teacher = Staff::where('staff_code', $request->staff_code)->first();
        if (!$teacher) {
            return response()->json(['error' => 'Teacher not found'], 404);
        }

        $weekStart = Carbon::parse($request->week)->startOfWeek(Carbon::MONDAY)->format('Y-m-d');

        $schedules = WeeklySchedule::forTeacher($teacher->id)
            ->forWeek($weekStart)
            ->with(['studentClass:id,name', 'subject:id,name'])
            ->get()
            ->map(fn($ws) => [
                'day_of_week' => $ws->day_of_week,
                'session' => $ws->session,
                'subject' => $ws->subject->name ?? '',
                'class' => $ws->studentClass->name ?? '',
                'room' => $ws->room,
                'school' => config('app.name', 'CMS CĐYHN'),
            ]);

        return response()->json([
            'teacher' => $teacher->full_name,
            'week' => $weekStart,
            'schedules' => $schedules,
        ]);
    }
}
