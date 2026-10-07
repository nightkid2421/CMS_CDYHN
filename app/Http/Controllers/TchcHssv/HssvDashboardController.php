<?php

namespace App\Http\Controllers\TchcHssv;

use App\Http\Controllers\Controller;
use App\Models\Batch;
use App\Models\ConductScore;
use App\Models\DisciplineRecord;
use App\Models\Reward;
use App\Models\Semester;
use App\Models\Student;
use App\Models\StudentClass;
use App\Models\StudentDecision;
use App\Models\StudentRequest;

class HssvDashboardController extends Controller
{
    public function index()
    {
        $batches = Batch::orderByDesc('start_year')->get();

        // ── KPI tổng quan ──
        $stats = [
            'total'        => Student::count(),
            'dang_hoc'     => Student::ofStatus('dang_hoc')->count(),
            'bao_luu'      => Student::ofStatus('bao_luu')->count(),
            'thoi_hoc'     => Student::ofStatus('thoi_hoc')->count(),
            'dinh_chi'     => Student::ofStatus('dinh_chi')->count(),
            'tot_nghiep'   => Student::ofStatus('tot_nghiep')->count(),
            'unassigned'   => Student::whereNull('class_id')->where('status', 'dang_hoc')->count(),
        ];

        // ── Cơ cấu theo Khóa ──
        $byBatch = [];
        foreach ($batches as $b) {
            $byBatch[] = [
                'batch'      => $b,
                'total'      => Student::where('batch_id', $b->id)->count(),
                'dang_hoc'   => Student::where('batch_id', $b->id)->where('status', 'dang_hoc')->count(),
                'unassigned' => Student::where('batch_id', $b->id)->whereNull('class_id')->where('status', 'dang_hoc')->count(),
            ];
        }

        // ── Cơ cấu theo Ngành (K26 đang học) ──
        $byMajor = StudentClass::where('status', '!=', 'inactive')
            ->whereNull('parent_class_id')
            ->with('batch')
            ->get()
            ->groupBy('major_name')
            ->map(function ($classes) {
                $classIds = $classes->pluck('id');
                return [
                    'major'    => $classes->first()->major_name,
                    'classes'  => $classes->count(),
                    'students' => Student::whereIn('class_id', $classIds)->where('status', 'dang_hoc')->count(),
                ];
            })->values();

        // ── Yêu cầu chờ xử lý ──
        $pendingRequests = StudentRequest::with(['student'])
            ->where('status', 'cho_xu_ly')
            ->orderByDesc('created_at')
            ->take(8)
            ->get();

        // ── Quyết định gần đây ──
        $recentDecisions = StudentDecision::with(['student'])
            ->orderByDesc('created_at')
            ->take(6)
            ->get();

        // ── Kỷ luật đang hiệu lực ──
        $activeDisciplines = DisciplineRecord::with(['student.studentClass'])
            ->where('status', DisciplineRecord::STATUS_HIEU_LUC)
            ->orderByDesc('decision_date')
            ->take(5)
            ->get();

        // ── Khen thưởng gần đây ──
        $recentRewards = Reward::with(['student.studentClass'])
            ->orderByDesc('decision_date')
            ->take(5)
            ->get();

        // ── Điểm rèn luyện chưa nhập (lớp chưa có điểm HK hiện tại) ──
        $currentSemester = Semester::where('is_current', true)->first() ?? Semester::first();
        $currentSemesterId = $currentSemester?->id;
        $classesWithoutConduct = StudentClass::whereNull('parent_class_id')
            ->where('status', '!=', 'inactive')
            ->get()
            ->filter(function ($class) use ($currentSemesterId) {
                return !ConductScore::whereHas('student', fn($q) => $q->where('class_id', $class->id))
                    ->when($currentSemesterId, fn($q) => $q->where('semester_id', $currentSemesterId))
                    ->exists();
            })
            ->take(5);

        // ── Hồ sơ thiếu giấy tờ ──
        $studentsWithIncompleteDoc = Student::where('status', 'dang_hoc')
            ->whereHas('documents', fn($q) => $q->where('required', true)->where('submitted', false))
            ->with(['studentClass', 'batch'])
            ->take(5)
            ->get();

        return view('hssv.dashboard', compact(
            'stats', 'byBatch', 'byMajor',
            'pendingRequests', 'recentDecisions',
            'activeDisciplines', 'recentRewards',
            'classesWithoutConduct', 'studentsWithIncompleteDoc'
        ));
    }
}
