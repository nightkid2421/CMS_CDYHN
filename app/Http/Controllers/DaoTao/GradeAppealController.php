<?php

namespace App\Http\Controllers\DaoTao;

use App\Http\Controllers\Controller;
use App\Models\GradeAppeal;
use App\Models\Grade;
use Illuminate\Http\Request;

class GradeAppealController extends Controller
{
    public function index(Request $request)
    {
        $query = GradeAppeal::with(['student', 'grade.classSubject.subject']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $appeals = $query->orderByDesc('created_at')->paginate(15)->withQueryString();
        return view('dao-tao.appeals.index', compact('appeals'));
    }

    public function show(GradeAppeal $gradeAppeal)
    {
        $gradeAppeal->load(['student', 'grade.classSubject.subject', 'grade.classSubject.semester', 'resolver']);
        return view('dao-tao.appeals.show', compact('gradeAppeal'));
    }

    public function resolve(Request $request, GradeAppeal $gradeAppeal)
    {
        $validated = $request->validate([
            'status' => 'required|in:chap_nhan,tu_choi',
            'new_score' => 'nullable|numeric|min:0|max:10',
            'resolution_note' => 'nullable|string',
        ]);

        $gradeAppeal->update([
            'status' => $validated['status'],
            'new_score' => $validated['new_score'],
            'resolution_note' => $validated['resolution_note'],
            'resolved_by' => auth()->id(),
            'resolved_at' => now(),
        ]);

        // If accepted, update the actual grade
        if ($validated['status'] === 'chap_nhan' && $validated['new_score'] !== null) {
            $grade = $gradeAppeal->grade;
            $grade->update([
                'final_score' => $validated['new_score'],
            ]);
            // Recalculate average
            $avg = $grade->calculateAverage();
            $letter = $grade->calculateGradeLetter();
            $grade->update([
                'average_score' => $avg,
                'grade_letter' => $letter,
                'grade_status' => $avg >= 5.0 ? 'dat' : 'khong_dat',
            ]);
        }

        return redirect()->route('dao-tao.dt.appeals.index')
            ->with('success', 'Đã xử lý đơn phúc khảo.');
    }
}
