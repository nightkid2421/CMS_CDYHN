<?php

namespace App\Http\Controllers\TchcHssv;

use App\Http\Controllers\Controller;
use App\Models\EvaluationCriteriaSet;
use App\Models\EvaluationCriteria;
use App\Models\Evaluation;
use App\Models\EvaluationDetail;
use App\Models\Staff;
use Illuminate\Http\Request;

class EvaluationController extends Controller
{
    // ════════════════════════════════════════════
    // A. QUẢN LÝ BỘ TIÊU CHÍ (Trưởng phòng HC)
    // ════════════════════════════════════════════

    public function criteriaIndex()
    {
        $sets = EvaluationCriteriaSet::withCount('criteria')
            ->orderByDesc('year')->orderByDesc('month')->paginate(15);
        return view('tchc-hssv.to-chuc.evaluations.criteria-index', compact('sets'));
    }

    public function criteriaCreate()
    {
        return view('tchc-hssv.to-chuc.evaluations.criteria-create');
    }

    public function criteriaStore(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:200',
            'year' => 'required|integer|min:2020|max:2050',
            'month' => 'nullable|integer|min:1|max:12',
            'criteria' => 'required|array|min:1',
            'criteria.*.title' => 'required|string|max:300',
            'criteria.*.description' => 'nullable|string',
            'criteria.*.max_score' => 'required|integer|min:1|max:100',
            'criteria.*.category' => 'nullable|string|max:50',
        ]);

        $totalMax = collect($validated['criteria'])->sum('max_score');

        $set = EvaluationCriteriaSet::create([
            'name' => $validated['name'],
            'year' => $validated['year'],
            'month' => $validated['month'],
            'total_max_score' => $totalMax,
            'created_by' => auth()->id(),
        ]);

        foreach ($validated['criteria'] as $i => $c) {
            EvaluationCriteria::create([
                'criteria_set_id' => $set->id,
                'title' => $c['title'],
                'description' => $c['description'] ?? null,
                'max_score' => $c['max_score'],
                'category' => $c['category'] ?? null,
                'sort_order' => $i,
            ]);
        }

        return redirect()->route('tchc-hssv.tchc.evaluations.criteria')
            ->with('success', "Đã tạo bộ tiêu chí \"{$set->name}\" ({$totalMax} điểm).");
    }

    public function criteriaEdit(EvaluationCriteriaSet $set)
    {
        $set->load('criteria');
        return view('tchc-hssv.to-chuc.evaluations.criteria-edit', compact('set'));
    }

    public function criteriaUpdate(Request $request, EvaluationCriteriaSet $set)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:200',
            'year' => 'required|integer|min:2020|max:2050',
            'month' => 'nullable|integer|min:1|max:12',
            'is_active' => 'nullable|boolean',
            'criteria' => 'required|array|min:1',
            'criteria.*.id' => 'nullable|integer',
            'criteria.*.title' => 'required|string|max:300',
            'criteria.*.description' => 'nullable|string',
            'criteria.*.max_score' => 'required|integer|min:1|max:100',
            'criteria.*.category' => 'nullable|string|max:50',
        ]);

        $totalMax = collect($validated['criteria'])->sum('max_score');

        $set->update([
            'name' => $validated['name'],
            'year' => $validated['year'],
            'month' => $validated['month'],
            'total_max_score' => $totalMax,
            'is_active' => $request->boolean('is_active', true),
        ]);

        // Sync criteria: delete removed, update existing, create new
        $keepIds = [];
        foreach ($validated['criteria'] as $i => $c) {
            if (!empty($c['id'])) {
                EvaluationCriteria::where('id', $c['id'])->where('criteria_set_id', $set->id)->update([
                    'title' => $c['title'],
                    'description' => $c['description'] ?? null,
                    'max_score' => $c['max_score'],
                    'category' => $c['category'] ?? null,
                    'sort_order' => $i,
                ]);
                $keepIds[] = $c['id'];
            } else {
                $new = EvaluationCriteria::create([
                    'criteria_set_id' => $set->id,
                    'title' => $c['title'],
                    'description' => $c['description'] ?? null,
                    'max_score' => $c['max_score'],
                    'category' => $c['category'] ?? null,
                    'sort_order' => $i,
                ]);
                $keepIds[] = $new->id;
            }
        }
        EvaluationCriteria::where('criteria_set_id', $set->id)->whereNotIn('id', $keepIds)->delete();

        return redirect()->route('tchc-hssv.tchc.evaluations.criteria')
            ->with('success', 'Đã cập nhật bộ tiêu chí.');
    }

    // ════════════════════════════════════════════
    // B. TẠO PHIẾU ĐÁNH GIÁ HÀNG THÁNG
    // ════════════════════════════════════════════

    public function index(Request $request)
    {
        $query = Evaluation::with(['staff', 'criteriaSet']);

        if ($request->filled('year')) $query->where('year', $request->year);
        if ($request->filled('month')) $query->where('month', $request->month);
        if ($request->filled('status')) $query->where('status', $request->status);

        $evaluations = $query->orderByDesc('year')->orderByDesc('month')
            ->orderBy('staff_id')->paginate(30)->withQueryString();

        $years = range(date('Y'), date('Y') - 3);

        return view('tchc-hssv.to-chuc.evaluations.index', compact('evaluations', 'years'));
    }

    /**
     * Tạo phiếu đánh giá cho tất cả CB đang làm (bulk)
     */
    public function generate(Request $request)
    {
        $validated = $request->validate([
            'criteria_set_id' => 'required|exists:evaluation_criteria_sets,id',
            'year' => 'required|integer',
            'month' => 'required|integer|min:1|max:12',
        ]);

        $staffList = Staff::active()->get();
        $created = 0;

        foreach ($staffList as $staff) {
            $exists = Evaluation::where('staff_id', $staff->id)
                ->where('year', $validated['year'])
                ->where('month', $validated['month'])
                ->exists();

            if (!$exists) {
                $eval = Evaluation::create([
                    'criteria_set_id' => $validated['criteria_set_id'],
                    'staff_id' => $staff->id,
                    'year' => $validated['year'],
                    'month' => $validated['month'],
                    'status' => 'draft',
                ]);

                // Tạo sẵn detail rows cho mỗi tiêu chí
                $criteriaSet = EvaluationCriteriaSet::with('criteria')->find($validated['criteria_set_id']);
                foreach ($criteriaSet->criteria as $c) {
                    EvaluationDetail::create([
                        'evaluation_id' => $eval->id,
                        'criteria_id' => $c->id,
                    ]);
                }
                $created++;
            }
        }

        return redirect()->route('tchc-hssv.tchc.evaluations.index', [
            'year' => $validated['year'], 'month' => $validated['month']
        ])->with('success', "Đã tạo {$created} phiếu đánh giá tháng {$validated['month']}/{$validated['year']}.");
    }

    // ════════════════════════════════════════════
    // C. CB TỰ CHẤM ĐIỂM
    // ════════════════════════════════════════════

    public function selfScore(Evaluation $evaluation)
    {
        $evaluation->load(['staff', 'criteriaSet.criteria', 'details.criteria']);
        return view('tchc-hssv.to-chuc.evaluations.self-score', compact('evaluation'));
    }

    public function saveSelfScore(Request $request, Evaluation $evaluation)
    {
        $validated = $request->validate([
            'scores' => 'required|array',
            'scores.*.criteria_id' => 'required|exists:evaluation_criteria,id',
            'scores.*.self_score' => 'required|numeric|min:0',
            'scores.*.note' => 'nullable|string',
        ]);

        $total = 0;
        foreach ($validated['scores'] as $s) {
            $criteria = EvaluationCriteria::find($s['criteria_id']);
            $score = min($s['self_score'], $criteria->max_score); // Cap at max

            EvaluationDetail::where('evaluation_id', $evaluation->id)
                ->where('criteria_id', $s['criteria_id'])
                ->update([
                    'self_score' => $score,
                    'note' => $s['note'] ?? null,
                ]);
            $total += $score;
        }

        $evaluation->update([
            'self_total_score' => $total,
            'status' => 'submitted',
            'submitted_at' => now(),
        ]);

        return redirect()->route('tchc-hssv.tchc.evaluations.index')
            ->with('success', "Đã nộp phiếu tự đánh giá ({$total} điểm).");
    }

    // ════════════════════════════════════════════
    // D. TRƯỞNG PHÒNG DUYỆT + CHẤM LẠI
    // ════════════════════════════════════════════

    public function review(Evaluation $evaluation)
    {
        $evaluation->load(['staff', 'criteriaSet.criteria', 'details.criteria']);
        return view('tchc-hssv.to-chuc.evaluations.review', compact('evaluation'));
    }

    public function saveReview(Request $request, Evaluation $evaluation)
    {
        $validated = $request->validate([
            'scores' => 'required|array',
            'scores.*.criteria_id' => 'required|exists:evaluation_criteria,id',
            'scores.*.reviewer_score' => 'required|numeric|min:0',
            'note' => 'nullable|string',
        ]);

        $total = 0;
        foreach ($validated['scores'] as $s) {
            $criteria = EvaluationCriteria::find($s['criteria_id']);
            $score = min($s['reviewer_score'], $criteria->max_score);

            EvaluationDetail::where('evaluation_id', $evaluation->id)
                ->where('criteria_id', $s['criteria_id'])
                ->update(['reviewer_score' => $score]);
            $total += $score;
        }

        $grade = Evaluation::calculateGrade($total, $evaluation->criteriaSet->total_max_score);

        $evaluation->update([
            'reviewer_total_score' => $total,
            'final_grade' => $grade,
            'status' => 'approved',
            'reviewer_id' => auth()->id(),
            'reviewed_at' => now(),
            'note' => $validated['note'] ?? null,
        ]);

        return redirect()->route('tchc-hssv.tchc.evaluations.index')
            ->with('success', "Đã duyệt: {$evaluation->staff->full_name} — {$total} điểm — " . Evaluation::GRADES[$grade]);
    }
}
