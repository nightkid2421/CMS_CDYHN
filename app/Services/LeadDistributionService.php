<?php

namespace App\Services;

use App\Models\AdmissionCandidate;
use App\Models\User;

class LeadDistributionService
{
    /**
     * Lấy danh sách Tư vấn viên đang hoạt động (role: tuyen_sinh)
     */
    public function getActiveConsultants()
    {
        return User::where('status', 'active')
            ->where('username', '!=', 'tuyensinh.tp')
            ->whereDoesntHave('roles', fn($q) => $q->where('name', 'super_admin'))
            ->where(function ($q) {
                $q->where('username', 'LIKE', 'tv%')
                  ->orWhereHas('modules', fn($m) => $m->where('code', 'TUYEN_SINH'))
                  ->orWhereHas('roles', fn($r) => $r->whereIn('name', ['tuyen_sinh', 'admin_tuyen_sinh']));
            })
            ->orderBy('full_name')
            ->get();
    }

    /**
     * Phân bổ thủ công: nhận mảng [user_id => quantity]
     */
    public function distributeManual(array $distribution): array
    {
        $totalDistributed = 0;
        $unassigned = AdmissionCandidate::whereNull('assigned_user_id')
            ->orderBy('id')
            ->get();

        $offset = 0;
        foreach ($distribution as $userId => $quantity) {
            $quantity = (int) $quantity;
            if ($quantity <= 0) continue;

            $batch = $unassigned->slice($offset, $quantity);
            foreach ($batch as $candidate) {
                $candidate->update(['assigned_user_id' => $userId]);
                $totalDistributed++;
            }
            $offset += $quantity;
        }

        return ['total_distributed' => $totalDistributed];
    }

    /**
     * Chia tự động đều cho tất cả TVV
     */
    public function distributeAuto(): array
    {
        $consultants = $this->getActiveConsultants();
        
        if ($consultants->isEmpty()) {
            return ['total_distributed' => 0];
        }

        $unassigned = AdmissionCandidate::whereNull('assigned_user_id')
            ->orderBy('id')
            ->get();

        if ($unassigned->isEmpty()) {
            return ['total_distributed' => 0];
        }

        $totalDistributed = 0;
        $consultantCount = $consultants->count();
        $chunks = $unassigned->split($consultantCount);

        foreach ($consultants->values() as $index => $consultant) {
            if (!isset($chunks[$index])) break;

            foreach ($chunks[$index] as $candidate) {
                $candidate->update(['assigned_user_id' => $consultant->id]);
                $totalDistributed++;
            }
        }

        return ['total_distributed' => $totalDistributed];
    }
}
