<?php

namespace App\Http\Controllers\TuyenSinh;

use App\Http\Controllers\Controller;
use App\Models\AdmissionCandidate;
use App\Models\AdmissionFee;
use App\Services\StudentEnrollmentService;
use Illuminate\Http\Request;

class EnrollmentFeeController extends Controller
{
    private function checkTuitionFeePermission()
    {
        $user = auth()->user();
        if ($user && $user->username !== 'tuyensinh.tp' && !$user->isSuperAdmin() && !$user->hasRole('admin_tuyen_sinh') && !$user->hasRole('ke_toan')) {
            abort(403, 'Tư vấn viên chỉ thực hiện thu Lệ phí xét tuyển (30.000đ). Nghiệp vụ Thu học phí nhập học / Lệ phí đầu khóa và cấp MSSV do Phòng Kế toán / Trưởng phòng Tuyển sinh phụ trách.');
        }
    }

    public function index(Request $request)
    {
        $this->checkTuitionFeePermission();

        $feesQuery = AdmissionFee::with(['candidate', 'student', 'collector']);

        if ($request->filled('search')) {
            $search = trim($request->input('search'));
            $feesQuery->where(function ($q) use ($search) {
                $q->where('receipt_number', 'LIKE', "%{$search}%")
                  ->orWhere('tuition_receipt_number', 'LIKE', "%{$search}%")
                  ->orWhere('other_fee_receipt_number', 'LIKE', "%{$search}%")
                  ->orWhereHas('candidate', function ($cq) use ($search) {
                      $cq->where('full_name', 'LIKE', "%{$search}%")
                         ->orWhere('phone', 'LIKE', "%{$search}%")
                         ->orWhere('candidate_code', 'LIKE', "%{$search}%");
                  })
                  ->orWhereHas('student', function ($sq) use ($search) {
                      $sq->where('student_code', 'LIKE', "%{$search}%");
                  });
            });
        }

        $fees = $feesQuery->orderByDesc('created_at')->paginate(20)->withQueryString();

        // Danh sách thí sinh đủ điều kiện / trúng tuyển nhưng chưa đóng học phí hoặc lệ phí
        $pendingCandidates = AdmissionCandidate::whereIn('crm_status', [
            AdmissionCandidate::STATUS_DA_NOP_HO_SO,
            AdmissionCandidate::STATUS_HEN_NOP_HO_SO,
            AdmissionCandidate::STATUS_DANG_TU_VAN,
        ])->whereDoesntHave('fee')->orderByDesc('updated_at')->take(10)->get();

        return view('tuyen-sinh.fees.index', compact('fees', 'pendingCandidates'));
    }

    /**
     * Màn hình thu học phí / lệ phí nhập học
     */
    public function show($candidateId)
    {
        $this->checkTuitionFeePermission();

        $candidate = AdmissionCandidate::with(['score', 'notice', 'fee'])->findOrFail($candidateId);

        if ($candidate->fee && $candidate->fee->tuition_paid && $candidate->fee->other_fee_paid) {
            return redirect()->route('tuyen-sinh.fees.receipt', $candidate->fee->id);
        }

        $feeConfig = AdmissionFee::getFeeConfigByMajor($candidate->major_name);

        return view('tuyen-sinh.fees.show', compact('candidate', 'feeConfig'));
    }

    /**
     * Xác nhận thu tiền (Học phí HOẶC Lệ phí HOẶC Cả 2) & Chuyển đổi thành Sinh viên chính thức HSSV
     */
    public function collect(Request $request, $candidateId, StudentEnrollmentService $service)
    {
        $this->checkTuitionFeePermission();

        $candidate = AdmissionCandidate::findOrFail($candidateId);

        $request->validate([
            'fee_type' => 'required|in:full,tuition_only,other_fees_only',
            'payment_method' => 'required|string',
            'total_paid' => 'required|numeric|min:0',
        ]);

        $feeType = $request->input('fee_type');
        $feeConfig = AdmissionFee::getFeeConfigByMajor($candidate->major_name);

        $feeData = [
            'fee_type' => $feeType,
            'tuition_fee' => floatval($request->input('tuition_fee', $feeConfig['tuition_fee'])),
            'material_fee' => floatval($request->input('material_fee', $feeConfig['material_fee'])),
            'admission_fee' => floatval($request->input('admission_fee', $feeConfig['admission_fee'])),
            'student_card_fee' => floatval($request->input('student_card_fee', $feeConfig['student_card_fee'])),
            'health_check_fee' => floatval($request->input('health_check_fee', $feeConfig['health_check_fee'])),
            'practice_uniform_fee' => floatval($request->input('practice_uniform_fee', $feeConfig['practice_uniform_fee'])),
            'uniform_fee' => floatval($request->input('uniform_fee', $feeConfig['uniform_fee'])),
            'insurance_fee' => floatval($request->input('insurance_fee', $feeConfig['insurance_fee'])),
            'discount_amount' => floatval($request->input('discount_amount', 0)),
            'total_paid' => floatval($request->input('total_paid')),
            'payment_method' => $request->input('payment_method', 'tien_mat'),
            'payment_date' => now(),
            'note' => $request->input('note'),
        ];

        $fee = $service->recordFeeAndEnroll($candidate, $feeData);

        return redirect()->route('tuyen-sinh.fees.receipt', $fee->id)->with('success', "Thu tiền thành công! Thí sinh {$candidate->full_name} đã được chuyển sang HSSV và cấp MSSV chính thức: {$fee->student->student_code}.");
    }

    /**
     * Mẫu in Phiếu thu tiền Mẫu 01-TT (2 liên: Kế toán lưu & Sinh viên giữ)
     */
    public function receipt($id)
    {
        $fee = AdmissionFee::with(['candidate', 'student', 'collector'])->findOrFail($id);
        return view('tuyen-sinh.fees.receipt', compact('fee'));
    }
}
