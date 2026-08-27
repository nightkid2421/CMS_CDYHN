<?php
namespace App\Http\Controllers\TchcHssv;
use App\Http\Controllers\Controller;
use App\Models\ConductScore;
use App\Models\Student;
use Illuminate\Http\Request;

class ConductScoreController extends Controller
{
    public function index(Request $request)
    {
        $query = ConductScore::with(['student', 'evaluator']);
        if ($semesterId = $request->input('semester_id')) { $query->where('semester_id', $semesterId); }
        $scores = $query->orderByDesc('created_at')->paginate(20)->withQueryString();
        return view('tchc-hssv.hssv.conduct.index', compact('scores'));
    }

    public function create()
    {
        $students = Student::active()->orderBy('full_name')->get();
        return view('tchc-hssv.hssv.conduct.create', compact('students'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'student_id'  => 'required|exists:students,id',
            'semester_id' => 'nullable|integer',
            'score'       => 'required|integer|min:0|max:100',
            'note'        => 'nullable|string',
        ]);
        $validated['grade'] = ConductScore::calculateGrade($validated['score']);
        $validated['evaluator_id'] = auth()->id();
        ConductScore::updateOrCreate(
            ['student_id' => $validated['student_id'], 'semester_id' => $validated['semester_id']],
            $validated
        );
        return redirect()->route('tchc-hssv.hssv.conduct.index')->with('success', 'Chấm điểm rèn luyện thành công!');
    }

    public function edit(ConductScore $conductScore)
    {
        $conductScore->load('student');
        return view('tchc-hssv.hssv.conduct.edit', compact('conductScore'));
    }

    public function update(Request $request, ConductScore $conductScore)
    {
        $validated = $request->validate([
            'score' => 'required|integer|min:0|max:100',
            'note'  => 'nullable|string',
        ]);
        $validated['grade'] = ConductScore::calculateGrade($validated['score']);
        $validated['evaluator_id'] = auth()->id();
        $conductScore->update($validated);
        return redirect()->route('tchc-hssv.hssv.conduct.index')->with('success', 'Cập nhật điểm thành công!');
    }

    public function destroy(ConductScore $conductScore)
    {
        $conductScore->delete();
        return redirect()->route('tchc-hssv.hssv.conduct.index')->with('success', 'Đã xóa.');
    }
}
