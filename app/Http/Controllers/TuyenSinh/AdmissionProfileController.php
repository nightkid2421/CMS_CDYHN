<?php

namespace App\Http\Controllers\TuyenSinh;

use App\Http\Controllers\Controller;
use App\Models\AdmissionCandidate;
use App\Models\AdmissionDocument;
use App\Models\AdmissionScore;
use Illuminate\Http\Request;

class AdmissionProfileController extends Controller
{
    public function index(Request $request)
    {
        $query = AdmissionCandidate::forUser()->with(['assignedUser', 'score', 'documents']);

        // CHỈ hiển thị các thí sinh đã được xác nhận nộp hồ sơ hoặc đã trúng tuyển (Tầng 2)
        if ($request->filled('crm_status')) {
            $query->where('crm_status', $request->input('crm_status'));
        } else {
            $query->whereIn('crm_status', [
                AdmissionCandidate::STATUS_DA_NOP_HO_SO,
                AdmissionCandidate::STATUS_DA_TRUNG_TUYEN,
            ]);
        }

        if ($request->filled('major_name')) {
            $query->where('major_name', $request->input('major_name'));
        }

        if ($request->filled('fee_status')) {
            if ($request->input('fee_status') === 'paid') {
                $query->where('application_fee_paid', true);
            } elseif ($request->input('fee_status') === 'unpaid') {
                $query->where('application_fee_paid', false);
            }
        }

        if ($request->filled('search')) {
            $search = trim($request->input('search'));
            $query->where(function ($q) use ($search) {
                $q->where('full_name', 'LIKE', "%{$search}%")
                  ->orWhere('phone', 'LIKE', "%{$search}%")
                  ->orWhere('candidate_code', 'LIKE', "%{$search}%");
            });
        }

        $candidates = $query->orderByDesc('updated_at')->paginate(20)->withQueryString();
        $majors = ['Dược', 'Điều dưỡng', 'Hộ sinh', 'Kỹ thuật Xét nghiệm y học', 'Kỹ thuật Phục hồi chức năng', 'Cao đẳng Chăm sóc Sắc đẹp'];

        return view('tuyen-sinh.profiles.index', compact('candidates', 'majors'));
    }

    public function show($id)
    {
        $candidate = AdmissionCandidate::forUser()->with([
            'assignedUser',
            'score',
            'documents',
            'notice',
            'fee',
        ])->findOrFail($id);

        $combinations = AdmissionScore::getCombinations();

        // Tính % hoàn thiện hồ sơ
        $totalDocs = $candidate->documents->count();
        $submittedDocs = $candidate->documents->where('submitted', true)->count();
        $docProgress = $totalDocs > 0 ? round(($submittedDocs / $totalDocs) * 100) : 0;

        return view('tuyen-sinh.profiles.show', compact('candidate', 'combinations', 'docProgress'));
    }

    /**
     * Cập nhật điểm xét tuyển học bạ & Đánh giá trúng tuyển
     */
    public function updateScore(Request $request, $id)
    {
        $candidate = AdmissionCandidate::forUser()->findOrFail($id);

        $request->validate([
            'combination_code' => 'required|string',
            'subject_1_score' => 'required|numeric|min:0|max:10',
            'subject_2_score' => 'required|numeric|min:0|max:10',
            'subject_3_score' => 'required|numeric|min:0|max:10',
            'priority_score' => 'nullable|numeric|min:0|max:5',
            'cutoff_score' => 'required|numeric|min:0|max:30',
        ]);

        $score = $candidate->score ?? new AdmissionScore(['candidate_id' => $candidate->id]);
        $score->combination_code = $request->input('combination_code');
        
        $combinations = AdmissionScore::getCombinations();
        $combInfo = $combinations[$score->combination_code] ?? ['s1' => 'Toán', 's2' => 'Hóa', 's3' => 'Sinh'];

        $score->subject_1_name = $combInfo['s1'];
        $score->subject_1_score = floatval($request->input('subject_1_score'));
        $score->subject_2_name = $combInfo['s2'];
        $score->subject_2_score = floatval($request->input('subject_2_score'));
        $score->subject_3_name = $combInfo['s3'];
        $score->subject_3_score = floatval($request->input('subject_3_score'));
        $score->priority_score = floatval($request->input('priority_score', 0));
        $score->cutoff_score = floatval($request->input('cutoff_score', 15.0));
        $score->evaluated_by = auth()->id();
        $score->evaluated_at = now();

        $score->calculateResult();
        $score->save();

        // Tự động nâng trạng thái hồ sơ
        if ($score->evaluation_result === 'dat') {
            if ($candidate->crm_status !== AdmissionCandidate::STATUS_DA_TRUNG_TUYEN) {
                $candidate->crm_status = AdmissionCandidate::STATUS_DA_NOP_HO_SO;
                $candidate->save();
            }
            return redirect()->route('tuyen-sinh.profiles.show', $candidate->id)->with('success', "Đã chấm điểm thành công! Tổng điểm: {$score->final_score}đ ➔ ĐỦ ĐIỀU KIỆN TRÚNG TUYỂN.");
        }

        return redirect()->route('tuyen-sinh.profiles.show', $candidate->id)->with('warning', "Đã chấm điểm: Tổng điểm {$score->final_score}đ (Dưới điểm chuẩn {$score->cutoff_score}đ) ➔ Chưa đạt điều kiện.");
    }

    /**
     * Cập nhật checklist giấy tờ hồ sơ
     */
    public function updateDocuments(Request $request, $id)
    {
        $candidate = AdmissionCandidate::forUser()->findOrFail($id);
        $submittedDocIds = $request->input('docs', []);

        foreach ($candidate->documents as $doc) {
            $isSubmitted = in_array($doc->id, $submittedDocIds);
            if ($doc->submitted != $isSubmitted) {
                $doc->submitted = $isSubmitted;
                $doc->submitted_at = $isSubmitted ? now() : null;
                $doc->verified_by = auth()->id();
                $doc->save();
            }
        }

        return redirect()->route('tuyen-sinh.profiles.show', $candidate->id)->with('success', 'Đã cập nhật danh mục hồ sơ giấy tờ thành công!');
    }
}
