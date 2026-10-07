<?php

namespace App\Http\Controllers\TuyenSinh;

use App\Http\Controllers\Controller;
use App\Models\AdmissionCandidate;
use App\Models\AdmissionNotice;
use App\Models\AdmissionFee;
use App\Services\QrCodeService;
use Illuminate\Http\Request;

class AdmissionNoticeController extends Controller
{
    public function index(Request $request)
    {
        $query = AdmissionNotice::whereHas('candidate', function ($cq) {
            $cq->forUser();
        })->with(['candidate.assignedUser']);

        if ($request->filled('major_name')) {
            $query->where('major_name', $request->input('major_name'));
        }

        if ($request->filled('search')) {
            $search = trim($request->input('search'));
            $query->where(function ($q) use ($search) {
                $q->where('notice_number', 'LIKE', "%{$search}%")
                  ->orWhereHas('candidate', function ($cq) use ($search) {
                      $cq->where('full_name', 'LIKE', "%{$search}%")
                         ->orWhere('phone', 'LIKE', "%{$search}%")
                         ->orWhere('candidate_code', 'LIKE', "%{$search}%");
                  });
            });
        }

        $notices = $query->orderByDesc('created_at')->paginate(20)->withQueryString();
        $majors = AdmissionFee::getAllMajors();

        return view('tuyen-sinh.notices.index', compact('notices', 'majors'));
    }

    /**
     * Cấp Giấy báo trúng tuyển cho 1 thí sinh
     */
    public function issueSingle($candidateId)
    {
        $candidate = AdmissionCandidate::forUser()->findOrFail($candidateId);

        $existing = AdmissionNotice::where('candidate_id', $candidate->id)->first();
        if ($existing) {
            return redirect()->route('tuyen-sinh.notices.print', $existing->id);
        }

        $feeConfig = AdmissionFee::getFeeConfigByMajor($candidate->major_name);
        $noticeNumber = AdmissionNotice::generateNoticeNumber();
        $token = AdmissionNotice::generateVerificationToken();

        $notice = AdmissionNotice::create([
            'candidate_id' => $candidate->id,
            'notice_number' => $noticeNumber,
            'issue_date' => now()->format('Y-m-d'),
            'enrollment_deadline' => $feeConfig['enrollment_deadline_date'] ?? '2026-08-15',
            'major_name' => $feeConfig['major_name'],
            'degree_level' => 'Cao đẳng hệ chính quy',
            'study_duration' => '3 năm',
            'campus_name' => 'Số 456 đường Khương Đình, phường Khương Đình, TP. Hà Nội',
            'total_estimate_fee' => $feeConfig['total_fee'],
            'verification_token' => $token,
            'status' => 'da_tao',
            'signer_name' => 'GS.TS. Lê Trung Hải',
            'signer_title' => 'CHỦ TỊCH HỘI ĐỒNG TUYỂN SINH - HIỆU TRƯỞNG',
        ]);

        return redirect()->route('tuyen-sinh.notices.print', $notice->id)->with('success', 'Đã cấp Giấy báo trúng tuyển thành công!');
    }

    /**
     * Mở trực tiếp mẫu in Giấy báo trúng tuyển (Tự động khởi tạo nếu chưa có)
     */
    public function printOrIssueCandidateNotice($candidateId)
    {
        $candidate = AdmissionCandidate::forUser()->findOrFail($candidateId);

        $notice = AdmissionNotice::where('candidate_id', $candidate->id)->first();
        if (!$notice) {
            $feeConfig = AdmissionFee::getFeeConfigByMajor($candidate->major_name);
            $noticeNumber = AdmissionNotice::generateNoticeNumber();
            $token = AdmissionNotice::generateVerificationToken();

            $notice = AdmissionNotice::create([
                'candidate_id' => $candidate->id,
                'notice_number' => $noticeNumber,
                'issue_date' => now()->format('Y-m-d'),
                'enrollment_deadline' => $feeConfig['enrollment_deadline_date'] ?? '2026-08-15',
                'major_name' => $feeConfig['major_name'],
                'degree_level' => 'Cao đẳng hệ chính quy',
                'study_duration' => '3 năm',
                'campus_name' => 'Số 456 đường Khương Đình, phường Khương Đình, TP. Hà Nội',
                'total_estimate_fee' => $feeConfig['total_fee'],
                'verification_token' => $token,
                'status' => 'da_tao',
                'signer_name' => 'GS.TS. Lê Trung Hải',
                'signer_title' => 'CHỦ TỊCH HỘI ĐỒNG TUYỂN SINH - HIỆU TRƯỞNG',
            ]);
        }

        return redirect()->route('tuyen-sinh.notices.print', $notice->id);
    }

    /**
     * Cấp Giấy báo trúng tuyển hàng loạt
     */
    public function batchIssue(Request $request)
    {
        $candidateIds = $request->input('candidate_ids', []);
        if (empty($candidateIds)) {
            return back()->with('warning', 'Vui lòng chọn ít nhất một thí sinh để cấp giấy báo.');
        }

        $candidates = AdmissionCandidate::forUser()->whereIn('id', $candidateIds)->get();
        $issuedCount = 0;

        foreach ($candidates as $candidate) {
            $existing = AdmissionNotice::where('candidate_id', $candidate->id)->first();
            if ($existing) continue;

            $feeConfig = AdmissionFee::getFeeConfigByMajor($candidate->major_name);

            AdmissionNotice::create([
                'candidate_id' => $candidate->id,
                'notice_number' => AdmissionNotice::generateNoticeNumber(),
                'issue_date' => now()->format('Y-m-d'),
                'enrollment_deadline' => $feeConfig['enrollment_deadline_date'] ?? '2026-08-15',
                'major_name' => $feeConfig['major_name'],
                'degree_level' => 'Cao đẳng hệ chính quy',
                'study_duration' => '3 năm',
                'campus_name' => 'Số 456 đường Khương Đình, phường Khương Đình, TP. Hà Nội',
                'total_estimate_fee' => $feeConfig['total_fee'],
                'verification_token' => AdmissionNotice::generateVerificationToken(),
                'status' => 'da_tao',
                'signer_name' => 'GS.TS. Lê Trung Hải',
                'signer_title' => 'CHỦ TỊCH HỘI ĐỒNG TUYỂN SINH - HIỆU TRƯỞNG',
            ]);
            $issuedCount++;
        }

        return redirect()->route('tuyen-sinh.notices.index')->with('success', "Đã cấp thành công {$issuedCount} Giấy báo trúng tuyển mới!");
    }

    /**
     * Mẫu in Giấy báo trúng tuyển khổ A4 chuẩn nhận diện CDYHN có QR Code
     */
    public function print($id)
    {
        $notice = AdmissionNotice::whereHas('candidate', function ($cq) {
            $cq->forUser();
        })->with(['candidate.assignedUser'])->findOrFail($id);

        $candidate = $notice->candidate;

        // Cập nhật trạng thái in
        $notice->update([
            'status' => 'da_in',
            'printed_at' => now(),
        ]);

        // Đường dẫn xác thực QR Code công khai
        $verifyUrl = route('tuyen-sinh.verify', $notice->verification_token);
        $qrImgHtml = QrCodeService::renderImg($verifyUrl, 90, 'qr-img');

        return view('tuyen-sinh.notices.print', compact('notice', 'candidate', 'verifyUrl', 'qrImgHtml'));
    }

    /**
     * In hàng loạt Giấy báo trúng tuyển A4
     */
    public function batchPrint(Request $request)
    {
        $noticeIds = $request->input('notice_ids', []);
        if (empty($noticeIds)) {
            return back()->with('warning', 'Vui lòng chọn ít nhất một giấy báo để in.');
        }

        $notices = AdmissionNotice::whereHas('candidate', function ($cq) {
            $cq->forUser();
        })->with(['candidate.assignedUser'])
            ->whereIn('id', $noticeIds)
            ->get();

        foreach ($notices as $n) {
            $n->update(['status' => 'da_in', 'printed_at' => now()]);
        }

        return view('tuyen-sinh.notices.batch-print', compact('notices'));
    }
}
