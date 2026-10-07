<?php

namespace App\Http\Controllers\TuyenSinh;

use App\Http\Controllers\Controller;
use App\Models\AdmissionCandidate;
use App\Models\User;
use Illuminate\Http\Request;

class ApplicationFeeController extends Controller
{
    /**
     * Danh sách Nộp Lệ phí xét tuyển (30.000đ)
     */
    public function index(Request $request)
    {
        $isManager = auth()->user()->isSuperAdmin() 
            || auth()->user()->hasRole('admin_tuyen_sinh') 
            || auth()->user()->username === 'tuyensinh.tp'
            || auth()->user()->hasRole('ke_toan');

        // CHỈ hiển thị danh sách các thí sinh ĐÃ ĐƯỢC TƯ VẤN VIÊN XÁC NHẬN NỘP LỆ PHÍ (30.000đ)
        $query = AdmissionCandidate::forUser()
            ->where('application_fee_paid', true)
            ->with(['assignedUser', 'applicationFeeCollector', 'score']);

        // Lọc hình thức thanh toán
        if ($request->filled('payment_method')) {
            $query->where('application_fee_method', $request->input('payment_method'));
        }

        // Lọc theo Tư vấn viên phụ trách
        if ($isManager && $request->filled('assigned_user_id')) {
            if ($request->input('assigned_user_id') === 'unassigned') {
                $query->whereNull('assigned_user_id');
            } else {
                $query->where('assigned_user_id', $request->input('assigned_user_id'));
            }
        }

        // Lọc theo Ngành
        if ($request->filled('major_name')) {
            $query->where('major_name', $request->input('major_name'));
        }

        // Lọc từ ngày - đến ngày
        if ($request->filled('date_from')) {
            $query->whereDate('application_fee_paid_at', '>=', $request->input('date_from'));
        }
        if ($request->filled('date_to')) {
            $query->whereDate('application_fee_paid_at', '<=', $request->input('date_to'));
        }

        // Tìm kiếm
        if ($request->filled('search')) {
            $search = trim($request->input('search'));
            $query->where(function ($q) use ($search) {
                $q->where('full_name', 'LIKE', "%{$search}%")
                  ->orWhere('phone', 'LIKE', "%{$search}%")
                  ->orWhere('candidate_code', 'LIKE', "%{$search}%")
                  ->orWhere('application_fee_receipt_no', 'LIKE', "%{$search}%");
            });
        }

        // Thống kê nhanh KPI
        $baseScope = AdmissionCandidate::forUser()->where('application_fee_paid', true);
        $today = now()->format('Y-m-d');
        $stats = [
            'paid_count' => (clone $baseScope)->count(),
            'total_amount' => (clone $baseScope)->sum('application_fee_amount'),
            'bank_count' => (clone $baseScope)->where('application_fee_method', 'chuyen_khoan')->count(),
            'cash_count' => (clone $baseScope)->where('application_fee_method', 'tien_mat')->count(),
            'today_count' => (clone $baseScope)->whereDate('application_fee_paid_at', $today)->count(),
            'today_amount' => (clone $baseScope)->whereDate('application_fee_paid_at', $today)->sum('application_fee_amount'),
        ];

        $candidates = $query->orderByDesc('application_fee_paid_at')
            ->paginate(20)
            ->withQueryString();

        $consultants = User::where('status', 'active')
            ->where(function ($q) {
                $q->where('username', 'LIKE', 'tv%');
            })
            ->where('username', '!=', 'tuyensinh.tp')
            ->orderBy('id')
            ->get();

        $majors = ['Dược', 'Điều dưỡng', 'Hộ sinh', 'Kỹ thuật Xét nghiệm y học', 'Kỹ thuật Phục hồi chức năng'];

        return view('tuyen-sinh.application-fees.index', compact('candidates', 'stats', 'consultants', 'majors', 'isManager'));
    }
}
