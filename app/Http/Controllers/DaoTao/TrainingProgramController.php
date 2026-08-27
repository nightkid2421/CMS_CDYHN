<?php

namespace App\Http\Controllers\DaoTao;

use App\Http\Controllers\Controller;
use App\Models\TrainingProgram;
use App\Models\Organization;
use Illuminate\Http\Request;

class TrainingProgramController extends Controller
{
    public function index(Request $request)
    {
        $query = TrainingProgram::with('organization')
            ->withCount('subjects');

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('code', 'like', "%{$s}%")
                  ->orWhere('name', 'like', "%{$s}%");
            });
        }

        if ($request->filled('level')) {
            $query->where('level', $request->level);
        }

        $programs = $query->orderBy('name')->paginate(15)->withQueryString();

        return view('dao-tao.programs.index', compact('programs'));
    }

    public function create()
    {
        $organizations = Organization::where('type', 'khoa')->orderBy('name')->get();
        return view('dao-tao.programs.create', compact('organizations'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'code' => 'required|string|max:30|unique:training_programs,code',
            'name' => 'required|string|max:200',
            'level' => 'required|in:cao_dang,trung_cap,so_cap,chung_chi',
            'duration_months' => 'required|integer|min:1|max:60',
            'total_credits' => 'nullable|integer|min:0',
            'organization_id' => 'nullable|exists:organizations,id',
            'description' => 'nullable|string',
            'objectives' => 'nullable|string',
        ]);

        $validated['created_by'] = auth()->id();
        TrainingProgram::create($validated);

        return redirect()->route('dao-tao.dt.programs.index')
            ->with('success', 'Đã tạo chương trình đào tạo thành công.');
    }

    public function show(TrainingProgram $trainingProgram)
    {
        $trainingProgram->load(['organization', 'subjects']);

        // Nhóm môn học theo học kỳ (pivot semester_order)
        $subjectsBySemester = $trainingProgram->subjects->groupBy(fn($s) => $s->pivot->semester_order ?? $s->semester_order);

        return view('dao-tao.programs.show', compact('trainingProgram', 'subjectsBySemester'));
    }

    public function edit(TrainingProgram $trainingProgram)
    {
        $organizations = Organization::where('type', 'khoa')->orderBy('name')->get();
        return view('dao-tao.programs.edit', compact('trainingProgram', 'organizations'));
    }

    public function update(Request $request, TrainingProgram $trainingProgram)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:200',
            'level' => 'required|in:cao_dang,trung_cap,so_cap,chung_chi',
            'duration_months' => 'required|integer|min:1|max:60',
            'total_credits' => 'nullable|integer|min:0',
            'organization_id' => 'nullable|exists:organizations,id',
            'status' => 'required|in:active,draft,archived',
            'description' => 'nullable|string',
            'objectives' => 'nullable|string',
        ]);

        $trainingProgram->update($validated);

        return redirect()->route('dao-tao.dt.programs.show', $trainingProgram)
            ->with('success', 'Đã cập nhật chương trình đào tạo.');
    }

    public function destroy(TrainingProgram $trainingProgram)
    {
        if ($trainingProgram->subjects()->exists()) {
            return back()->with('error', 'Không thể xóa: CTĐT còn môn học. Hãy xóa môn học trước.');
        }
        $trainingProgram->delete();
        return redirect()->route('dao-tao.dt.programs.index')
            ->with('success', 'Đã xóa chương trình đào tạo.');
    }
}
