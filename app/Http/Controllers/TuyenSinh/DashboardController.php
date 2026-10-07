<?php

namespace App\Http\Controllers\TuyenSinh;

use App\Http\Controllers\Controller;
use App\Models\AdmissionCandidate;
use App\Models\AdmissionFee;
use App\Models\AdmissionNotice;
use App\Models\AdmissionSheetSetting;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $isConsultant = !$user->isSuperAdmin() && !$user->hasRole('admin_tuyen_sinh') && $user->username !== 'tuyensinh.tp';

        $baseQuery = AdmissionCandidate::forUser();

        // 1. Số liệu thống kê chính (Chỉ tính trên tệp Lead được phân bổ cho User)
        $stats = [
            'total_leads' => (clone $baseQuery)->count(),
            'today_leads' => (clone $baseQuery)->whereDate('created_at', today())->count(),
            'unassigned_leads' => $isConsultant ? 0 : AdmissionCandidate::whereNull('assigned_user_id')->count(),
            'contacting' => (clone $baseQuery)->whereIn('crm_status', [AdmissionCandidate::STATUS_DANG_LIEN_HE, AdmissionCandidate::STATUS_DANG_TU_VAN])->count(),
            'appointments' => (clone $baseQuery)->where('crm_status', AdmissionCandidate::STATUS_HEN_NOP_HO_SO)->count(),
            'submitted_profiles' => (clone $baseQuery)->where('crm_status', AdmissionCandidate::STATUS_DA_NOP_HO_SO)->count(),
            'admitted' => (clone $baseQuery)->where('crm_status', AdmissionCandidate::STATUS_DA_TRUNG_TUYEN)->count(),
            'total_fees_collected' => AdmissionFee::whereIn('candidate_id', (clone $baseQuery)->pluck('id'))->sum('total_paid'),
            'total_app_fees_collected' => (clone $baseQuery)->where('application_fee_paid', true)->sum('application_fee_amount'),
        ];

        // 2. Phễu chuyển đổi tuyển sinh (Funnel)
        $funnel = [
            'total' => $stats['total_leads'],
            'contacting' => $stats['contacting'],
            'profiles' => $stats['submitted_profiles'] + $stats['admitted'],
            'admitted' => $stats['admitted'],
        ];

        // 3. Cơ cấu theo Ngành xét tuyển
        $majorStats = (clone $baseQuery)
            ->selectRaw('major_name, count(*) as count')
            ->whereNotNull('major_name')
            ->groupBy('major_name')
            ->orderByDesc('count')
            ->get();

        // 4. Bảng xếp hạng KPI Tư vấn viên (Top 5)
        $topConsultants = User::where('status', 'active')
            ->where(function ($q) {
                $q->where('username', 'LIKE', 'tv%')
                  ->orWhereHas('roles', function ($rq) {
                      $rq->where('name', 'admin_tuyen_sinh');
                  });
            })
            ->withCount([
                'assignedCandidates as total_assigned',
                'assignedCandidates as total_profiles' => function ($q) {
                    $q->whereIn('crm_status', [AdmissionCandidate::STATUS_DA_NOP_HO_SO, AdmissionCandidate::STATUS_DA_TRUNG_TUYEN]);
                },
                'assignedCandidates as total_admitted' => function ($q) {
                    $q->where('crm_status', AdmissionCandidate::STATUS_DA_TRUNG_TUYEN);
                },
            ])
            ->orderByDesc('total_profiles')
            ->take(5)
            ->get();

        // 5. Cấu hình Google Sheet
        $sheetSetting = AdmissionSheetSetting::first();

        // 6. Lead cần gọi lại hôm nay
        $todayFollowups = (clone $baseQuery)
            ->whereNotNull('next_followup_at')
            ->whereDate('next_followup_at', '<=', today())
            ->orderBy('next_followup_at', 'asc')
            ->take(8)
            ->get();

        // 7. Lead mới tiếp nhận
        $recentLeads = (clone $baseQuery)
            ->orderByDesc('created_at')
            ->take(10)
            ->get();

        return view('tuyen-sinh.dashboard', compact(
            'stats',
            'funnel',
            'majorStats',
            'topConsultants',
            'sheetSetting',
            'todayFollowups',
            'recentLeads',
            'isConsultant'
        ));
    }
}
