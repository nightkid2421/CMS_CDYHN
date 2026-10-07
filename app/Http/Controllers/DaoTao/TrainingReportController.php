<?php

namespace App\Http\Controllers\DaoTao;

use App\Http\Controllers\Controller;
use App\Models\TrainingProgram;
use App\Models\Subject;
use App\Models\ClassSubject;
use App\Models\Grade;
use App\Models\Student;
use App\Models\StudentClass;
use App\Models\Semester;
use App\Models\WeeklySchedule;
use App\Models\Staff;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TrainingReportController extends Controller
{
    public function index(Request $request)
    {
        // ── Tổng quan ──
        $stats = [
            'programs' => TrainingProgram::active()->count(),
            'subjects' => Subject::active()->count(),
            'class_subjects' => ClassSubject::where('status', 'active')->count(),
            'grades_entered' => Grade::whereNotNull('average_score')->count(),
            'pass_rate' => $this->calculatePassRate(),
            'total_students' => Student::where('status', 'dang_hoc')->count(),
            'students_with_debt' => $this->countStudentsWithDebt(),
            'teachers_count' => Staff::teachers()->active()->count(),
        ];

        // ── Thống kê theo CTĐT ──
        $byProgram = TrainingProgram::active()
            ->withCount('subjects')
            ->orderBy('name')
            ->get();

        // ── Phân bố xếp loại điểm ──
        $gradeDistribution = Grade::whereNotNull('average_score')
            ->select(
                DB::raw("SUM(CASE WHEN average_score >= 8.0 THEN 1 ELSE 0 END) as gioi"),
                DB::raw("SUM(CASE WHEN average_score >= 7.0 AND average_score < 8.0 THEN 1 ELSE 0 END) as kha"),
                DB::raw("SUM(CASE WHEN average_score >= 5.0 AND average_score < 7.0 THEN 1 ELSE 0 END) as tb"),
                DB::raw("SUM(CASE WHEN average_score < 5.0 THEN 1 ELSE 0 END) as yeu"),
                DB::raw("COUNT(*) as total")
            )->first();

        // ── Tỉ lệ đạt theo HK ──
        $semesterStats = Semester::orderByDesc('start_date')
            ->take(6)
            ->get()
            ->map(function ($sem) {
                $csIds = ClassSubject::where('semester_id', $sem->id)->pluck('id');
                $total = Grade::whereIn('class_subject_id', $csIds)
                    ->whereNotNull('average_score')->count();
                $passed = Grade::whereIn('class_subject_id', $csIds)
                    ->where('grade_status', 'dat')->count();

                return [
                    'name' => $sem->display_name ?? $sem->name,
                    'total' => $total,
                    'passed' => $passed,
                    'rate' => $total > 0 ? round($passed / $total * 100, 1) : 0,
                ];
            });

        // ── TOP 10 SV NỢ NHIỀU MÔN NHẤT (thay top 10 GPA) ──
        $debtStatuses = ['khong_dat', 'vang_thi', 'khong_du_dk'];
        $topDebtStudents = DB::table('grades')
            ->join('students', 'grades.student_id', '=', 'students.id')
            ->join('class_subjects', 'grades.class_subject_id', '=', 'class_subjects.id')
            ->join('subjects', 'class_subjects.subject_id', '=', 'subjects.id')
            ->where('students.status', 'dang_hoc')
            ->whereIn('grades.grade_status', $debtStatuses)
            ->select(
                'students.id', 'students.student_code', 'students.full_name',
                DB::raw('COUNT(*) as debt_count'),
                DB::raw("GROUP_CONCAT(subjects.name SEPARATOR ', ') as debt_subjects")
            )
            ->groupBy('students.id', 'students.student_code', 'students.full_name')
            ->havingRaw('COUNT(*) >= 1')
            ->orderByDesc('debt_count')
            ->limit(10)
            ->get();

        // ── SỐ SV NỢ MÔN THEO LỚP ──
        $debtByClass = DB::table('grades')
            ->join('students', 'grades.student_id', '=', 'students.id')
            ->join('student_classes', 'students.class_id', '=', 'student_classes.id')
            ->where('students.status', 'dang_hoc')
            ->whereIn('grades.grade_status', $debtStatuses)
            ->select(
                'student_classes.name as class_name',
                DB::raw('COUNT(DISTINCT students.id) as students_with_debt'),
                DB::raw('COUNT(*) as total_debt_records')
            )
            ->groupBy('student_classes.name')
            ->orderByDesc('students_with_debt')
            ->limit(15)
            ->get();

        // ── LỚP CÓ TỈ LỆ ĐẠT THẤP NHẤT ──
        $weakClasses = DB::table('grades')
            ->join('class_subjects', 'grades.class_subject_id', '=', 'class_subjects.id')
            ->join('student_classes', 'class_subjects.student_class_id', '=', 'student_classes.id')
            ->join('subjects', 'class_subjects.subject_id', '=', 'subjects.id')
            ->whereNotNull('grades.average_score')
            ->select(
                'student_classes.name as class_name',
                'subjects.name as subject_name',
                DB::raw('COUNT(*) as total'),
                DB::raw("SUM(CASE WHEN grades.grade_status = 'khong_dat' THEN 1 ELSE 0 END) as failed"),
                DB::raw("ROUND(SUM(CASE WHEN grades.grade_status = 'khong_dat' THEN 1 ELSE 0 END) * 100.0 / COUNT(*), 1) as fail_rate")
            )
            ->groupBy('student_classes.name', 'subjects.name')
            ->havingRaw('COUNT(*) >= 5')
            ->orderByDesc('fail_rate')
            ->limit(10)
            ->get();

        // ── TOP 5 GV DẠY NHIỀU BUỔI NHẤT (tuần này) ──
        $weekStart = now()->startOfWeek(Carbon::MONDAY)->format('Y-m-d');
        $topTeachers = DB::table('weekly_schedules')
            ->join('staff', 'weekly_schedules.teacher_id', '=', 'staff.id')
            ->where('weekly_schedules.week_start_date', $weekStart)
            ->select(
                'staff.full_name',
                'staff.staff_code as code',
                DB::raw('COUNT(*) as sessions_count')
            )
            ->groupBy('staff.full_name', 'staff.staff_code')
            ->orderByDesc('sessions_count')
            ->limit(5)
            ->get();

        return view('dao-tao.reports.index', compact(
            'stats', 'byProgram', 'gradeDistribution', 'semesterStats',
            'topDebtStudents', 'debtByClass', 'weakClasses', 'topTeachers'
        ));
    }

    public function export(Request $request)
    {
        return back()->with('info', 'Tính năng xuất báo cáo đang phát triển.');
    }

    private function calculatePassRate(): float
    {
        $total = Grade::whereNotNull('average_score')->count();
        if ($total === 0) return 0;
        $passed = Grade::where('grade_status', 'dat')->count();
        return round($passed / $total * 100, 1);
    }

    private function countStudentsWithDebt(): int
    {
        $debtStatuses = ['khong_dat', 'vang_thi', 'khong_du_dk'];
        return DB::table('grades')
            ->join('students', 'grades.student_id', '=', 'students.id')
            ->where('students.status', 'dang_hoc')
            ->whereIn('grades.grade_status', $debtStatuses)
            ->distinct('students.id')
            ->count('students.id');
    }
}
