<?php

namespace App\Http\Controllers\TuyenSinh;

use App\Http\Controllers\Controller;
use App\Models\AdmissionCandidate;
use App\Models\AdmissionFee;
use App\Models\AdmissionInteraction;
use App\Models\User;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $isManager = $user->isSuperAdmin() 
            || $user->hasRole('admin_tuyen_sinh') 
            || $user->username === 'tuyensinh.tp'
            || $user->hasRole('ke_toan');

        if ($isManager) {
            // === 1. BÁO CÁO TỔNG HỢP TOÀN TRƯỜNG CHO TRƯỞNG PHÒNG / SUPER ADMIN ===

            // 1.1. Thống kê KPI tổng thể toàn trường
            $totalStats = [
                'total_leads' => AdmissionCandidate::count(),
                'new_leads' => AdmissionCandidate::where('crm_status', AdmissionCandidate::STATUS_MOI_TIEP_NHAN)->count(),
                'contacting_leads' => AdmissionCandidate::whereIn('crm_status', [AdmissionCandidate::STATUS_DANG_LIEN_HE, AdmissionCandidate::STATUS_DANG_TU_VAN])->count(),
                'appointments' => AdmissionCandidate::where('crm_status', AdmissionCandidate::STATUS_HEN_NOP_HO_SO)->count(),
                'profiles_count' => AdmissionCandidate::whereIn('crm_status', [AdmissionCandidate::STATUS_DA_NOP_HO_SO, AdmissionCandidate::STATUS_DA_TRUNG_TUYEN])->count(),
                'admitted_count' => AdmissionCandidate::where('crm_status', AdmissionCandidate::STATUS_DA_TRUNG_TUYEN)->count(),
                'total_app_fees' => AdmissionCandidate::where('application_fee_paid', true)->sum('application_fee_amount'),
                'total_app_fee_count' => AdmissionCandidate::where('application_fee_paid', true)->count(),
                'total_tuition_fees' => AdmissionFee::sum('total_paid'),
                'total_calls' => AdmissionInteraction::where('interaction_type', 'call')->count(),
            ];

            // 1.2. Bảng xếp hạng KPI 20 Tư vấn viên (Toàn trường)
            $consultants = User::where('status', 'active')
                ->where(function ($q) {
                    $q->where('username', 'LIKE', 'tv%');
                })
                ->where('username', '!=', 'tuyensinh.tp')
                ->withCount([
                    'assignedCandidates as total_assigned',
                    'assignedCandidates as uncontacted_count' => function ($q) {
                        $q->where('crm_status', AdmissionCandidate::STATUS_MOI_TIEP_NHAN);
                    },
                    'assignedCandidates as contacting_count' => function ($q) {
                        $q->whereIn('crm_status', [AdmissionCandidate::STATUS_DANG_LIEN_HE, AdmissionCandidate::STATUS_DANG_TU_VAN]);
                    },
                    'assignedCandidates as profiles_count' => function ($q) {
                        $q->whereIn('crm_status', [AdmissionCandidate::STATUS_DA_NOP_HO_SO, AdmissionCandidate::STATUS_DA_TRUNG_TUYEN]);
                    },
                    'assignedCandidates as admitted_count' => function ($q) {
                        $q->where('crm_status', AdmissionCandidate::STATUS_DA_TRUNG_TUYEN);
                    },
                    'assignedCandidates as app_fee_count' => function ($q) {
                        $q->where('application_fee_paid', true);
                    },
                ])
                ->get()
                ->map(function ($c) {
                    $c->calls_count = AdmissionInteraction::where('user_id', $c->id)->where('interaction_type', 'call')->count();
                    $c->conversion_rate = $c->total_assigned > 0 ? round(($c->profiles_count / $c->total_assigned) * 100, 1) : 0;
                    $candidateIds = AdmissionCandidate::where('assigned_user_id', $c->id)->pluck('id');
                    $c->app_fee_amount = AdmissionCandidate::where('assigned_user_id', $c->id)->where('application_fee_paid', true)->sum('application_fee_amount');
                    $c->revenue = AdmissionFee::whereIn('candidate_id', $candidateIds)->sum('total_paid');
                    return $c;
                })
                ->sortByDesc('profiles_count')
                ->values();

            // 1.3. Thống kê theo Kênh / Nguồn Lead
            $channelStats = AdmissionCandidate::selectRaw('channel_source, count(*) as count, sum(case when crm_status in ("da_nop_ho_so", "da_trung_tuyen") then 1 else 0 end) as profiles')
                ->groupBy('channel_source')
                ->orderByDesc('count')
                ->get();

            // 1.4. Thống kê theo Tỉnh / Thành phố
            $provinceStats = AdmissionCandidate::selectRaw('province, count(*) as count')
                ->whereNotNull('province')
                ->groupBy('province')
                ->orderByDesc('count')
                ->take(10)
                ->get();

            // 1.5. Thống kê theo Ngành
            $majorStats = AdmissionCandidate::selectRaw('major_name, count(*) as count, sum(case when crm_status in ("da_nop_ho_so", "da_trung_tuyen") then 1 else 0 end) as profiles, sum(case when crm_status = "da_trung_tuyen" then 1 else 0 end) as admitted')
                ->whereNotNull('major_name')
                ->groupBy('major_name')
                ->orderByDesc('count')
                ->get();

            return view('tuyen-sinh.reports.index', compact(
                'isManager',
                'totalStats',
                'consultants',
                'channelStats',
                'provinceStats',
                'majorStats'
            ));

        } else {
            // === 2. BÁO CÁO HIỆU SUẤT CÁ NHÂN CHO TỪNG TƯ VẤN VIÊN (TV01 -> TV20) ===
            $myScope = AdmissionCandidate::where('assigned_user_id', $user->id);

            $myStats = [
                'total_assigned' => (clone $myScope)->count(),
                'new_count' => (clone $myScope)->where('crm_status', AdmissionCandidate::STATUS_MOI_TIEP_NHAN)->count(),
                'contacting_count' => (clone $myScope)->whereIn('crm_status', [AdmissionCandidate::STATUS_DANG_LIEN_HE, AdmissionCandidate::STATUS_DANG_TU_VAN])->count(),
                'appointments_count' => (clone $myScope)->where('crm_status', AdmissionCandidate::STATUS_HEN_NOP_HO_SO)->count(),
                'profiles_count' => (clone $myScope)->whereIn('crm_status', [AdmissionCandidate::STATUS_DA_NOP_HO_SO, AdmissionCandidate::STATUS_DA_TRUNG_TUYEN])->count(),
                'admitted_count' => (clone $myScope)->where('crm_status', AdmissionCandidate::STATUS_DA_TRUNG_TUYEN)->count(),
                'rejected_count' => (clone $myScope)->where('crm_status', AdmissionCandidate::STATUS_TU_CHOI)->count(),
                'calls_count' => AdmissionInteraction::where('user_id', $user->id)->where('interaction_type', 'call')->count(),
                'app_fee_count' => (clone $myScope)->where('application_fee_paid', true)->count(),
                'app_fee_amount' => (clone $myScope)->where('application_fee_paid', true)->sum('application_fee_amount'),
                'tuition_amount' => AdmissionFee::whereIn('candidate_id', (clone $myScope)->pluck('id'))->sum('total_paid'),
            ];
            $myStats['conversion_rate'] = $myStats['total_assigned'] > 0 
                ? round(($myStats['profiles_count'] / $myStats['total_assigned']) * 100, 1) 
                : 0;

            // Thống kê theo Kênh riêng của TVV
            $channelStats = (clone $myScope)->selectRaw('channel_source, count(*) as count, sum(case when crm_status in ("da_nop_ho_so", "da_trung_tuyen") then 1 else 0 end) as profiles')
                ->groupBy('channel_source')
                ->orderByDesc('count')
                ->get();

            // Thống kê theo Tỉnh thành riêng của TVV
            $provinceStats = (clone $myScope)->selectRaw('province, count(*) as count')
                ->whereNotNull('province')
                ->groupBy('province')
                ->orderByDesc('count')
                ->take(8)
                ->get();

            // Thống kê theo Ngành riêng của TVV
            $majorStats = (clone $myScope)->selectRaw('major_name, count(*) as count, sum(case when crm_status in ("da_nop_ho_so", "da_trung_tuyen") then 1 else 0 end) as profiles, sum(case when crm_status = "da_trung_tuyen" then 1 else 0 end) as admitted')
                ->whereNotNull('major_name')
                ->groupBy('major_name')
                ->orderByDesc('count')
                ->get();

            // 8 Cuộc tương tác gần nhất của TVV
            $recentInteractions = AdmissionInteraction::where('user_id', $user->id)
                ->with('candidate')
                ->orderByDesc('created_at')
                ->take(8)
                ->get();

            return view('tuyen-sinh.reports.index', compact(
                'isManager',
                'myStats',
                'channelStats',
                'provinceStats',
                'majorStats',
                'recentInteractions'
            ));
        }
    }
}
