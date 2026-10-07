<?php

namespace App\Http\Controllers\TchcHssv;

use App\Http\Controllers\Controller;
use App\Models\DisciplineRecord;
use App\Models\Student;
use Illuminate\Http\Request;

class StudentDisciplineController extends Controller
{
    public function index(Request $request)
    {
        $records = DisciplineRecord::with(['student.studentClass', 'creator'])
            ->when($request->search, function ($q) use ($request) {
                $q->whereHas('student', fn($sq) => $sq->where('full_name', 'LIKE', "%{$request->search}%")
                    ->orWhere('student_code', 'LIKE', "%{$request->search}%"));
            })
            ->when($request->level, fn($q) => $q->where('level', $request->level))
            ->orderByDesc('decision_date')
            ->paginate(15)
            ->withQueryString();

        return view('hssv.discipline.index', compact('records'));
    }

    public function create(Request $request)
    {
        $students = Student::with('studentClass')->orderBy('full_name')->get();
        $preselectedStudent = $request->student_id ? Student::find($request->student_id) : null;
        return view('hssv.discipline.create', compact('students', 'preselectedStudent'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'student_id'      => 'required|exists:students,id',
            'level'           => 'required|string',
            'decision_number' => 'nullable|string|max:100',
            'decision_date'   => 'required|date',
            'academic_year'   => 'nullable|string|max:50',
            'semester'        => 'nullable|string|max:20',
            'reason'          => 'required|string|max:1000',
            'duration_months' => 'nullable|integer|min:1',
        ]);
        $validated['created_by'] = auth()->id();

        DisciplineRecord::create($validated);
        return redirect()->route('tchc-hssv.hssv.discipline.index')->with('success', 'Thêm kỷ luật thành công.');
    }

    public function edit(DisciplineRecord $discipline)
    {
        $students = Student::with('studentClass')->orderBy('full_name')->get();
        return view('hssv.discipline.edit', compact('discipline', 'students'));
    }

    public function update(Request $request, DisciplineRecord $discipline)
    {
        $validated = $request->validate([
            'student_id'      => 'required|exists:students,id',
            'level'           => 'required|string',
            'decision_number' => 'nullable|string|max:100',
            'decision_date'   => 'required|date',
            'academic_year'   => 'nullable|string|max:50',
            'semester'        => 'nullable|string|max:20',
            'reason'          => 'required|string|max:1000',
            'duration_months' => 'nullable|integer|min:1',
        ]);

        $discipline->update($validated);
        return redirect()->route('tchc-hssv.hssv.discipline.index')->with('success', 'Cập nhật thành công.');
    }

    public function destroy(DisciplineRecord $discipline)
    {
        $discipline->delete();
        return back()->with('success', 'Đã xóa hồ sơ kỷ luật.');
    }
}
