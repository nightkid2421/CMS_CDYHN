<?php

namespace App\Http\Controllers\KeToan;

use App\Http\Controllers\Controller;
use App\Models\AdmissionCandidate;
use App\Models\AdmissionFee;
use App\Models\FeeReceipt;
use App\Models\Student;
use App\Models\User;
use App\Services\StudentEnrollmentService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class EnrollmentFeeController extends Controller
{
    /**
     * Danh sách Thí sinh Dự tuyển & Thu học phí nhập học
     */
    public function index(Request $request)
    {
        $query = AdmissionCandidate::with(['assignedUser', 'admissionFee', 'score']);

        // Bộ lọc tìm kiếm
        if ($request->filled('search')) {
            $search = trim($request->input('search'));
            $query->where(function ($q) use ($search) {
                $q->where('full_name', 'LIKE', "%{$search}%")
                  ->orWhere('phone', 'LIKE', "%{$search}%")
                  ->orWhere('candidate_code', 'LIKE', "%{$search}%")
                  ->orWhere('id_number', 'LIKE', "%{$search}%");
            });
        }

        // Bộ lọc ngành
        if ($request->filled('major_name')) {
            $query->where('major_name', $request->input('major_name'));
        }

        // Bộ lọc trạng thái nộp học phí qua Bank
        if ($request->filled('tuition_status')) {
            $status = $request->input('tuition_status');
            if ($status === 'paid') {
                $query->whereHas('admissionFee', function ($q) {
                    $q->where('tuition_paid', true);
                });
            } elseif ($status === 'unpaid') {
                $query->where(function ($q) {
                    $q->whereDoesntHave('admissionFee')
                      ->orWhereHas('admissionFee', function ($sub) {
                          $sub->where('tuition_paid', false);
                      });
                });
            }
        }

        // Bộ lọc trạng thái nộp lệ phí
        if ($request->filled('other_fee_status')) {
            $status = $request->input('other_fee_status');
            if ($status === 'paid') {
                $query->whereHas('admissionFee', function ($q) {
                    $q->where('other_fee_paid', true);
                });
            } elseif ($status === 'unpaid') {
                $query->where(function ($q) {
                    $q->whereDoesntHave('admissionFee')
                      ->orWhereHas('admissionFee', function ($sub) {
                          $sub->where('other_fee_paid', false);
                      });
                });
            }
        }

        // 4 Thẻ KPI thống kê
        $totalCandidates = AdmissionCandidate::count();
        $tuitionPaidCount = AdmissionFee::where('tuition_paid', true)->count();
        $otherFeePaidCount = AdmissionFee::where('other_fee_paid', true)->count();
        $totalCollected = AdmissionFee::sum('total_paid');

        $stats = [
            'total_candidates' => $totalCandidates,
            'tuition_paid_count' => $tuitionPaidCount,
            'other_fee_paid_count' => $otherFeePaidCount,
            'total_collected' => $totalCollected,
        ];

        $candidates = $query->orderByDesc('id')->paginate(25)->withQueryString();
        $majors = AdmissionFee::getAllMajors();

        return view('ke-toan.enrollment-fees.index', compact('candidates', 'stats', 'majors'));
    }

    /**
     * 1. THU HỌC PHÍ KỲ I (QUA BANK / VIETQR MB BANK)
     */
    public function collectTuition($candidateId)
    {
        $candidate = AdmissionCandidate::with(['assignedUser', 'admissionFee', 'score'])->findOrFail($candidateId);

        if ($candidate->admissionFee && $candidate->admissionFee->tuition_paid) {
            return redirect()->route('ke-toan.enrollment-fees.receipt-tuition', $candidate->admissionFee->id)
                ->with('info', 'Thí sinh này đã nộp Học phí Kỳ I qua Ngân hàng.');
        }

        $feeConfig = AdmissionFee::getFeeConfigByMajor($candidate->major_name);

        $bankAccount = '8381668888';
        $bankName = 'MB Bank';
        $accountHolder = 'TRUONG CAO DANG Y HA NOI';
        $amount = $feeConfig['tuition_fee'];
        $transferContent = $candidate->getTuitionTransferContent();

        $vietQrUrl = "https://img.vietqr.io/image/MB-{$bankAccount}-compact2.png?amount={$amount}&addInfo=" . urlencode($transferContent) . "&accountName=" . urlencode($accountHolder);

        return view('ke-toan.enrollment-fees.collect-tuition', compact(
            'candidate',
            'feeConfig',
            'bankAccount',
            'bankName',
            'accountHolder',
            'amount',
            'transferContent',
            'vietQrUrl'
        ));
    }

    /**
     * Lưu xác nhận Thu học phí qua Bank
     * Tự động sinh MSSV chính thức và chuyển sang HSSV
     */
    public function storeTuition(Request $request, $candidateId, StudentEnrollmentService $service)
    {
        $candidate = AdmissionCandidate::findOrFail($candidateId);

        $validated = $request->validate([
            'tuition_fee' => 'required|numeric|min:0',
            'discount_amount' => 'nullable|numeric|min:0',
            'total_paid' => 'required|numeric|min:0',
            'payment_date' => 'required|date',
            'bank_transaction_id' => 'nullable|string|max:100',
            'note' => 'nullable|string|max:500',
        ]);

        $feeData = [
            'fee_type' => 'tuition_only',
            'tuition_fee' => $validated['tuition_fee'],
            'tuition_paid' => $validated['total_paid'],
            'discount_amount' => $validated['discount_amount'] ?? 0,
            'total_paid' => $validated['total_paid'],
            'payment_method' => 'chuyen_khoan',
            'payment_date' => $validated['payment_date'],
            'note' => "Thu HP Bank: " . ($validated['note'] ?? ''),
        ];

        $fee = $service->recordFeeAndEnroll($candidate, $feeData);

        return redirect()->route('ke-toan.enrollment-fees.receipt-tuition', $fee->id)
            ->with('success', "Thu Học phí qua Ngân hàng thành công! Đã cấp MSSV: {$fee->student->student_code} và chuyển sang HSSV.");
    }

    /**
     * 2. THU CÁC KHOẢN LỆ PHÍ ĐẦU KHÓA (THU RIÊNG / 2.850.000Đ)
     */
    public function collectOtherFees($candidateId)
    {
        $candidate = AdmissionCandidate::with(['assignedUser', 'admissionFee', 'score'])->findOrFail($candidateId);

        if ($candidate->admissionFee && $candidate->admissionFee->other_fee_paid) {
            return redirect()->route('ke-toan.enrollment-fees.receipt-other-fees', $candidate->admissionFee->id)
                ->with('info', 'Thí sinh này đã nộp 8 khoản Lệ phí đầu khóa.');
        }

        $feeConfig = AdmissionFee::getFeeConfigByMajor($candidate->major_name);

        return view('ke-toan.enrollment-fees.collect-other-fees', compact('candidate', 'feeConfig'));
    }

    /**
     * Lưu xác nhận Thu các khoản Lệ phí đầu khóa
     * Tự động sinh MSSV chính thức và chuyển sang HSSV
     */
    public function storeOtherFees(Request $request, $candidateId, StudentEnrollmentService $service)
    {
        $candidate = AdmissionCandidate::findOrFail($candidateId);

        $validated = $request->validate([
            'admission_fee' => 'required|numeric|min:0',
            'student_card_fee' => 'required|numeric|min:0',
            'material_fee' => 'required|numeric|min:0',
            'health_check_fee' => 'required|numeric|min:0',
            'practice_uniform_fee' => 'required|numeric|min:0',
            'uniform_fee' => 'required|numeric|min:0',
            'insurance_fee' => 'required|numeric|min:0',
            'discount_amount' => 'nullable|numeric|min:0',
            'total_paid' => 'required|numeric|min:0',
            'payment_method' => 'required|in:tien_mat,chuyen_khoan',
            'payment_date' => 'required|date',
            'note' => 'nullable|string|max:500',
        ]);

        $feeData = [
            'fee_type' => 'other_fees_only',
            'admission_fee' => $validated['admission_fee'],
            'student_card_fee' => $validated['student_card_fee'],
            'material_fee' => $validated['material_fee'],
            'health_check_fee' => $validated['health_check_fee'],
            'practice_uniform_fee' => $validated['practice_uniform_fee'],
            'uniform_fee' => $validated['uniform_fee'],
            'insurance_fee' => $validated['insurance_fee'],
            'discount_amount' => $validated['discount_amount'] ?? 0,
            'other_fee_paid' => $validated['total_paid'],
            'total_paid' => $validated['total_paid'],
            'payment_method' => $validated['payment_method'],
            'payment_date' => $validated['payment_date'],
            'note' => "Thu Lệ phí: " . ($validated['note'] ?? ''),
        ];

        $fee = $service->recordFeeAndEnroll($candidate, $feeData);

        return redirect()->route('ke-toan.enrollment-fees.receipt-other-fees', $fee->id)
            ->with('success', "Thu Lệ phí đầu khóa thành công! Đã cấp MSSV: {$fee->student->student_code} và chuyển sang HSSV.");
    }

    /**
     * 3. THU GỘP CẢ 2 (HỌC PHÍ + LỆ PHÍ)
     */
    public function collect($candidateId)
    {
        $candidate = AdmissionCandidate::with(['assignedUser', 'admissionFee', 'score'])->findOrFail($candidateId);

        if ($candidate->admissionFee && $candidate->admissionFee->tuition_paid && $candidate->admissionFee->other_fee_paid) {
            return redirect()->route('ke-toan.enrollment-fees.receipt', $candidate->admissionFee->id)
                ->with('info', 'Thí sinh này đã hoàn thành toàn bộ học phí và lệ phí.');
        }

        $feeConfig = AdmissionFee::getFeeConfigByMajor($candidate->major_name);

        $bankAccount = '8381668888';
        $bankName = 'MB Bank';
        $accountHolder = 'TRUONG CAO DANG Y HA NOI';
        $amount = $feeConfig['total_fee'];
        $transferContent = $candidate->getTuitionTransferContent();

        $vietQrUrl = "https://img.vietqr.io/image/MB-{$bankAccount}-compact2.png?amount={$amount}&addInfo=" . urlencode($transferContent) . "&accountName=" . urlencode($accountHolder);

        return view('ke-toan.enrollment-fees.collect', compact(
            'candidate',
            'feeConfig',
            'bankAccount',
            'bankName',
            'accountHolder',
            'amount',
            'transferContent',
            'vietQrUrl'
        ));
    }

    /**
     * Lưu xác nhận Thu gộp cả 2 (Học phí + Lệ phí)
     */
    public function store(Request $request, $candidateId, StudentEnrollmentService $service)
    {
        $candidate = AdmissionCandidate::findOrFail($candidateId);

        $validated = $request->validate([
            'tuition_fee' => 'required|numeric|min:0',
            'material_fee' => 'required|numeric|min:0',
            'admission_fee' => 'required|numeric|min:0',
            'student_card_fee' => 'required|numeric|min:0',
            'health_check_fee' => 'required|numeric|min:0',
            'practice_uniform_fee' => 'required|numeric|min:0',
            'uniform_fee' => 'required|numeric|min:0',
            'insurance_fee' => 'required|numeric|min:0',
            'discount_amount' => 'nullable|numeric|min:0',
            'total_paid' => 'required|numeric|min:0',
            'payment_method' => 'required|in:tien_mat,chuyen_khoan',
            'payment_date' => 'required|date',
            'note' => 'nullable|string|max:500',
        ]);

        $feeData = [
            'fee_type' => 'full',
            'tuition_fee' => $validated['tuition_fee'],
            'material_fee' => $validated['material_fee'],
            'admission_fee' => $validated['admission_fee'],
            'student_card_fee' => $validated['student_card_fee'],
            'health_check_fee' => $validated['health_check_fee'],
            'practice_uniform_fee' => $validated['practice_uniform_fee'],
            'uniform_fee' => $validated['uniform_fee'],
            'insurance_fee' => $validated['insurance_fee'],
            'discount_amount' => $validated['discount_amount'] ?? 0,
            'total_paid' => $validated['total_paid'],
            'payment_method' => $validated['payment_method'],
            'payment_date' => $validated['payment_date'],
            'note' => $validated['note'] ?? 'Thu kinh phí nhập học & học phí kỳ I',
        ];

        $fee = $service->recordFeeAndEnroll($candidate, $feeData);

        return redirect()->route('ke-toan.enrollment-fees.receipt', $fee->id)
            ->with('success', "Thu tiền nhập học thành công! Đã cấp MSSV: {$fee->student->student_code} và chuyển giao sang HSSV.");
    }

    /**
     * Mẫu in Phiếu thu Học phí (Bank)
     */
    public function receiptTuition($feeId)
    {
        $fee = AdmissionFee::with(['candidate', 'student', 'collector'])->findOrFail($feeId);
        $candidate = $fee->candidate;
        $student = $fee->student;

        return view('ke-toan.enrollment-fees.receipt-tuition', compact('fee', 'candidate', 'student'));
    }

    /**
     * Mẫu in Phiếu thu Lệ phí đầu khóa (Thu riêng)
     */
    public function receiptOtherFees($feeId)
    {
        $fee = AdmissionFee::with(['candidate', 'student', 'collector'])->findOrFail($feeId);
        $candidate = $fee->candidate;
        $student = $fee->student;

        return view('ke-toan.enrollment-fees.receipt-other-fees', compact('fee', 'candidate', 'student'));
    }

    /**
     * Mẫu in Phiếu thu Tổng hợp (Mẫu 01-TT)
     */
    public function receipt($feeId)
    {
        $fee = AdmissionFee::with(['candidate', 'student', 'collector'])->findOrFail($feeId);
        $candidate = $fee->candidate;
        $student = $fee->student;

        return view('ke-toan.enrollment-fees.receipt', compact('fee', 'candidate', 'student'));
    }

    /**
     * Chi tiết hồ sơ tài chính thí sinh
     */
    public function show($candidateId)
    {
        $candidate = AdmissionCandidate::with(['assignedUser', 'admissionFee.student', 'score'])->findOrFail($candidateId);
        $fee = $candidate->admissionFee;
        $feeConfig = AdmissionFee::getFeeConfigByMajor($candidate->major_name);

        return view('ke-toan.enrollment-fees.show', compact('candidate', 'fee', 'feeConfig'));
    }
}
