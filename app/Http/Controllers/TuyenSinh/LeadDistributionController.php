<?php

namespace App\Http\Controllers\TuyenSinh;

use App\Http\Controllers\Controller;
use App\Models\AdmissionCandidate;
use App\Services\LeadDistributionService;
use Illuminate\Http\Request;

class LeadDistributionController extends Controller
{
    public function index(LeadDistributionService $service)
    {
        $unassignedCount = AdmissionCandidate::whereNull('assigned_user_id')->count();
        $consultants = $service->getActiveConsultants();

        // Thống kê số lượng lead hiện tại của từng TVV
        $consultants->loadCount([
            'assignedCandidates as total_leads',
            'assignedCandidates as uncontacted_leads' => function ($q) {
                $q->where('crm_status', AdmissionCandidate::STATUS_MOI_TIEP_NHAN);
            },
            'assignedCandidates as profile_leads' => function ($q) {
                $q->whereIn('crm_status', [AdmissionCandidate::STATUS_DA_NOP_HO_SO, AdmissionCandidate::STATUS_DA_TRUNG_TUYEN]);
            },
        ]);

        return view('tuyen-sinh.distribution.index', compact('unassignedCount', 'consultants'));
    }

    /**
     * Chia thủ công: nhận mảng số lượng cho từng TVV
     */
    public function manual(Request $request, LeadDistributionService $service)
    {
        $distribution = $request->input('distribution', []);
        
        $result = $service->distributeManual($distribution);

        if ($result['total_distributed'] > 0) {
            return redirect()->route('tuyen-sinh.distribution.index')->with('success', "Đã phân bổ thành công {$result['total_distributed']} Lead cho các Tư vấn viên!");
        }

        return redirect()->route('tuyen-sinh.distribution.index')->with('warning', 'Không có Lead nào được phân bổ (kho Lead trống hoặc chưa nhập số lượng).');
    }

    /**
     * Bấm nút [⚡ Chia tự động] cho 20 TVV
     */
    public function auto(LeadDistributionService $service)
    {
        $result = $service->distributeAuto();

        if ($result['total_distributed'] > 0) {
            return redirect()->route('tuyen-sinh.distribution.index')->with('success', "⚡ Đã chia đều tự động {$result['total_distributed']} Lead cho toàn bộ 20 Tư vấn viên!");
        }

        return redirect()->route('tuyen-sinh.distribution.index')->with('info', 'Hiện tại không có Lead mới nào chưa phân bổ trong kho.');
    }
}
