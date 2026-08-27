<?php

namespace App\Http\Controllers\DaoTao;

use App\Http\Controllers\Controller;
use App\Models\Staff;
use App\Models\WeeklySchedule;
use App\Models\StudentClass;
use App\Models\Subject;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TeachingAssignmentController extends Controller
{
    /**
     * Phân công GD: Bảng Excel ngang
     * Cột dọc = Giảng viên (từ Staff TCHC), Hàng ngang = Thứ + Ngày, Nội dung = Môn + Lớp + Phòng
     */
    public function index(Request $request)
    {
        // Xác định tuần
        $weekDate = $request->get('week', now()->startOfWeek(Carbon::MONDAY)->format('Y-m-d'));
        $weekStart = Carbon::parse($weekDate)->startOfWeek(Carbon::MONDAY);
        $weekEnd = $weekStart->copy()->endOfWeek(Carbon::FRIDAY);

        // Danh sách GV active (lấy từ Staff — scope teachers: co_huu + thinh_giang)
        $teachers = Staff::teachers()->active()->orderBy('full_name')->get();

        // Lấy tất cả lịch tuần này
        $schedules = WeeklySchedule::where('week_start_date', $weekStart->format('Y-m-d'))
            ->with(['studentClass', 'subject', 'teacher'])
            ->get();

        // Build matrix: teacher_id => [day_of_week => [session => schedule]]
        $matrix = [];
        foreach ($teachers as $teacher) {
            $matrix[$teacher->id] = [];
            for ($d = 2; $d <= 7; $d++) {
                $matrix[$teacher->id][$d] = [
                    'sang' => null,
                    'chieu' => null,
                    'toi' => null,
                ];
            }
        }

        foreach ($schedules as $ws) {
            if (isset($matrix[$ws->teacher_id][$ws->day_of_week][$ws->session])) {
                $matrix[$ws->teacher_id][$ws->day_of_week][$ws->session] = $ws;
            }
        }

        // Ngày cụ thể trong tuần
        $weekDays = [];
        for ($d = 2; $d <= 7; $d++) {
            $weekDays[$d] = $weekStart->copy()->addDays($d - 2)->format('d/m');
        }

        // DS Lớp & Môn cho dropdown
        $classes = StudentClass::active()->mainClasses()->orderBy('name')->get();
        $subjects = Subject::active()->orderBy('name')->get();

        // Tuần trước / sau
        $prevWeek = $weekStart->copy()->subWeek()->format('Y-m-d');
        $nextWeek = $weekStart->copy()->addWeek()->format('Y-m-d');

        return view('dao-tao.teaching-assignments.index', compact(
            'teachers', 'matrix', 'weekDays', 'weekStart', 'weekEnd',
            'prevWeek', 'nextWeek', 'classes', 'subjects', 'schedules'
        ));
    }

    /**
     * DS Giảng viên — chỉ xem, CRUD qua TCHC
     */
    public function teacherList()
    {
        $teachers = Staff::teachers()
            ->withCount(['weeklySchedules' => function ($q) {
                $q->where('week_start_date', '>=', now()->startOfWeek(Carbon::MONDAY)->format('Y-m-d'));
            }])
            ->with('organization')
            ->orderBy('full_name')
            ->paginate(30);

        return view('dao-tao.teaching-assignments.teachers', compact('teachers'));
    }

    /**
     * API: Kiểm tra trùng lịch GV
     */
    public function checkConflict(Request $request)
    {
        $request->validate([
            'teacher_id' => 'required|exists:staff,id',
            'week_start_date' => 'required|date',
            'day_of_week' => 'required|integer|between:2,8',
            'session' => 'required|in:sang,chieu,toi',
            'exclude_id' => 'nullable|integer',
        ]);

        $teacher = Staff::find($request->teacher_id);
        $conflicts = $teacher->getConflicts(
            $request->week_start_date,
            $request->day_of_week,
            $request->session,
            $request->exclude_id
        );

        return response()->json([
            'has_conflict' => count($conflicts) > 0,
            'conflicts' => $conflicts,
        ]);
    }
}
