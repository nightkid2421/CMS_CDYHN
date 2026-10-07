<?php

namespace App\Http\Controllers\TchcHssv;

use App\Http\Controllers\Controller;
use App\Models\Reward;
use App\Models\Student;
use Illuminate\Http\Request;

class StudentRewardController extends Controller
{
    public function index(Request $request)
    {
        $rewards = Reward::with(['student.studentClass', 'creator'])
            ->when($request->search, function ($q) use ($request) {
                $q->whereHas('student', fn($sq) => $sq->where('full_name', 'LIKE', "%{$request->search}%")
                    ->orWhere('student_code', 'LIKE', "%{$request->search}%"));
            })
            ->when($request->type, fn($q) => $q->where('type', $request->type))
            ->orderByDesc('decision_date')
            ->paginate(15)
            ->withQueryString();

        return view('hssv.rewards.index', compact('rewards'));
    }

    public function create(Request $request)
    {
        $students = Student::with('studentClass')->orderBy('full_name')->get();
        $preselectedStudent = $request->student_id ? Student::find($request->student_id) : null;
        return view('hssv.rewards.create', compact('students', 'preselectedStudent'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'student_id'      => 'required|exists:students,id',
            'type'            => 'required|string',
            'decision_number' => 'nullable|string|max:100',
            'decision_date'   => 'required|date',
            'academic_year'   => 'nullable|string|max:50',
            'semester'        => 'nullable|string|max:20',
            'amount'          => 'nullable|numeric|min:0',
            'content'         => 'required|string|max:1000',
        ]);
        $validated['created_by'] = auth()->id();

        Reward::create($validated);
        return redirect()->route('tchc-hssv.hssv.rewards.index')->with('success', 'Thêm khen thưởng thành công.');
    }

    public function edit(Reward $reward)
    {
        $students = Student::with('studentClass')->orderBy('full_name')->get();
        return view('hssv.rewards.edit', compact('reward', 'students'));
    }

    public function update(Request $request, Reward $reward)
    {
        $validated = $request->validate([
            'student_id'      => 'required|exists:students,id',
            'type'            => 'required|string',
            'decision_number' => 'nullable|string|max:100',
            'decision_date'   => 'required|date',
            'academic_year'   => 'nullable|string|max:50',
            'semester'        => 'nullable|string|max:20',
            'amount'          => 'nullable|numeric|min:0',
            'content'         => 'required|string|max:1000',
        ]);

        $reward->update($validated);
        return redirect()->route('tchc-hssv.hssv.rewards.index')->with('success', 'Cập nhật khen thưởng thành công.');
    }

    public function destroy(Reward $reward)
    {
        $reward->delete();
        return back()->with('success', 'Đã xóa khen thưởng.');
    }
}
