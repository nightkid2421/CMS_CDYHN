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
     * Phân công GD: Layout mới
     * Cột dọc (bên trái) = Tên GV — chỉ GV đã chọn từ DS
     * Hàng ngang (tiêu đề) = T2 Sáng/Chiều/Tối | T3 ... | T7
     */
    public function index(Request $request)
    {
        // Xác định tuần
        $weekDate = $request->get('week', now()->startOfWeek(Carbon::MONDAY)->format('Y-m-d'));
        $weekStart = Carbon::parse($weekDate)->startOfWeek(Carbon::MONDAY);
        $weekEnd = $weekStart->copy()->addDays(5); // T7

        // GV trên board + GV có lịch tuần này (lịch sử)
        $selectedStaffIds = DB::table('teaching_board_staff')
            ->orderBy('sort_order')
            ->pluck('staff_id')
            ->toArray();

        // GV có lịch tuần này (kể cả đã bỏ khỏi board)
        $weekScheduleTeacherIds = WeeklySchedule::where('week_start_date', $weekStart->format('Y-m-d'))
            ->pluck('teacher_id')
            ->unique()
            ->toArray();

        // Gộp: board + lịch sử tuần này
        $allTeacherIds = array_unique(array_merge($selectedStaffIds, $weekScheduleTeacherIds));

        $teachers = Staff::whereIn('id', $allTeacherIds)
            ->orderByRaw('FIELD(id,' . (count($allTeacherIds) > 0 ? implode(',', $allTeacherIds) : '0') . ')')
            ->get();

        $teacherIds = $teachers->pluck('id')->toArray();

        // Lấy tất cả lịch tuần này
        $schedules = WeeklySchedule::where('week_start_date', $weekStart->format('Y-m-d'))
            ->whereIn('teacher_id', $teacherIds)
            ->with(['studentClass', 'subject'])
            ->get();

        // Build matrix: staff_id => [day_of_week => [session => schedule]]
        $matrix = [];
        foreach ($teachers as $t) {
            $matrix[$t->id] = [];
            for ($d = 2; $d <= 7; $d++) {
                $matrix[$t->id][$d] = [
                    'sang' => null,
                    'chieu' => null,
                    'toi' => null,
                ];
            }
        }

        $matrixFilled = 0;
        foreach ($schedules as $ws) {
            $tid = (int)$ws->teacher_id;
            $dow = (int)$ws->day_of_week;
            $ses = (string)$ws->session;
            // isset() trả về false cho null → dùng array_key_exists
            if (isset($matrix[$tid]) && isset($matrix[$tid][$dow]) && array_key_exists($ses, $matrix[$tid][$dow])) {
                $matrix[$tid][$dow][$ses] = $ws;
                $matrixFilled++;
            }
        }

        // Ngày cụ thể trong tuần (cho tiêu đề ngang)
        $weekDays = [];
        for ($d = 2; $d <= 7; $d++) {
            $date = $weekStart->copy()->addDays($d - 2);
            $weekDays[$d] = [
                'label' => match($d) { 2 => 'T2', 3 => 'T3', 4 => 'T4', 5 => 'T5', 6 => 'T6', 7 => 'T7' },
                'date' => $date->format('d/m'),
                'full' => $date->format('Y-m-d'),
                'isToday' => $date->isToday(),
            ];
        }

        // Tuần trước / sau
        $prevWeek = $weekStart->copy()->subWeek()->format('Y-m-d');
        $nextWeek = $weekStart->copy()->addWeek()->format('Y-m-d');

        // DS Lớp & Môn cho modal thêm lịch
        $classes = StudentClass::active()->mainClasses()->orderBy('name')->get();
        $subjects = Subject::active()->orderBy('name')->get();

        return view('dao-tao.teaching-assignments.index', compact(
            'teachers', 'matrix', 'weekDays', 'weekStart', 'weekEnd',
            'prevWeek', 'nextWeek', 'schedules', 'classes', 'subjects', 'matrixFilled'
        ));
    }

    /**
     * Thêm lịch từ bảng phân công GD
     * Tất cả trường tùy chọn (chỉ cần GV + ngày + buổi + ít nhất môn hoặc ghi chú)
     */
    public function storeSchedule(Request $request)
    {
        $data = $request->validate([
            'teacher_id' => 'required|exists:staff,id',
            'week_start_date' => 'required|date',
            'day_of_week' => 'required|integer|between:2,8',
            'session' => 'required|in:sang,chieu,toi',
            'student_class_id' => 'nullable|exists:student_classes,id',
            'subject_id' => 'nullable|exists:subjects,id',
            'room' => 'nullable|string|max:50',
            'lesson_type' => 'nullable|in:ly_thuyet,thuc_hanh,thi',
            'note' => 'nullable|string|max:500',
        ]);

        // Kiểm tra GV thực sự tồn tại (không bị soft-delete)
        $staff = Staff::find($data['teacher_id']);
        if (!$staff) {
            return back()->with('error', 'Giảng viên không tồn tại hoặc đã bị xóa.');
        }

        if (empty($data['subject_id']) && empty($data['note'])) {
            return back()->with('error', 'Vui lòng chọn môn học hoặc nhập ghi chú.');
        }

        $exists = WeeklySchedule::where('teacher_id', $data['teacher_id'])
            ->where('week_start_date', $data['week_start_date'])
            ->where('day_of_week', $data['day_of_week'])
            ->where('session', $data['session'])
            ->exists();

        if ($exists) {
            return back()->with('error', 'GV đã có lịch buổi này.');
        }

        $data['lesson_type'] = $data['lesson_type'] ?? 'ly_thuyet';
        $data['created_by'] = auth()->id();
        WeeklySchedule::create($data);

        return back()->with('success', 'Đã thêm lịch.');
    }

    /**
     * DS Giảng viên — xem tất cả từ TCHC, tick chọn ai thì hiện ở phân công GD
     */
    public function teacherList()
    {
        // Tất cả GV từ TCHC
        $allTeachers = Staff::teachers()
            ->active()
            ->with('organization')
            ->withCount(['weeklySchedules' => function ($q) {
                $q->where('week_start_date', '>=', now()->startOfWeek(Carbon::MONDAY)->format('Y-m-d'));
            }])
            ->orderBy('full_name')
            ->paginate(50);

        // Danh sách đã chọn
        $selectedIds = DB::table('teaching_board_staff')->pluck('staff_id')->toArray();

        return view('dao-tao.teaching-assignments.teachers', compact('allTeachers', 'selectedIds'));
    }

    /**
     * Thêm GV vào bảng phân công
     */
    public function addToBoard(Request $request)
    {
        $request->validate(['staff_id' => 'required|exists:staff,id']);

        $exists = DB::table('teaching_board_staff')->where('staff_id', $request->staff_id)->exists();
        if (!$exists) {
            $maxOrder = DB::table('teaching_board_staff')->max('sort_order') ?? 0;
            DB::table('teaching_board_staff')->insert([
                'staff_id' => $request->staff_id,
                'sort_order' => $maxOrder + 1,
                'added_by' => auth()->id(),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        return back()->with('success', 'Đã thêm GV vào phân công.');
    }

    /**
     * Bỏ GV khỏi bảng phân công
     * Lịch cũ vẫn giữ — tuần nào có lịch vẫn hiện GV đó (lịch sử)
     */
    public function removeFromBoard(Request $request)
    {
        $request->validate(['staff_id' => 'required|exists:staff,id']);

        DB::table('teaching_board_staff')->where('staff_id', $request->staff_id)->delete();
        return back()->with('success', 'Đã bỏ GV khỏi phân công. Lịch cũ vẫn được giữ.');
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
