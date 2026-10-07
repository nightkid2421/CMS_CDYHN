<?php

namespace App\Http\Controllers\DaoTao;

use App\Http\Controllers\Controller;
use App\Models\Subject;
use App\Models\TrainingProgram;
use Illuminate\Http\Request;

class SubjectController extends Controller
{
    public function index(Request $request)
    {
        $query = Subject::with('trainingPrograms');

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('code', 'like', "%{$s}%")->orWhere('name', 'like', "%{$s}%");
            });
        }

        if ($request->filled('program_id')) {
            $pid = $request->program_id;
            $query->whereHas('trainingPrograms', fn($q) => $q->where('training_programs.id', $pid));
        }

        if ($request->filled('type')) {
            $query->where('subject_type', $request->type);
        }

        $subjects = $query->orderBy('code')->paginate(20)->withQueryString();
        $programs = TrainingProgram::active()->orderBy('name')->get();

        return view('dao-tao.subjects.index', compact('subjects', 'programs'));
    }

    public function create()
    {
        $programs = TrainingProgram::active()->orderBy('name')->get();
        $allSubjects = Subject::active()->orderBy('name')->get();
        return view('dao-tao.subjects.create', compact('programs', 'allSubjects'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'code' => 'required|string|max:20|unique:subjects,code',
            'name' => 'required|string|max:200',
            'credits' => 'required|integer|min:1|max:20',
            'theory_hours' => 'required|integer|min:0',
            'practice_hours' => 'required|integer|min:0',
            'subject_type' => 'required|in:bat_buoc,tu_chon,thuc_tap,lam_sang',
            'semester_order' => 'required|integer|min:1|max:12',
            'description' => 'nullable|string',
            'prerequisites' => 'nullable|array',
            'prerequisites.*' => 'exists:subjects,id',
            'training_program_ids' => 'nullable|array',
            'training_program_ids.*' => 'exists:training_programs,id',
        ]);

        $validated['created_by'] = auth()->id();
        // Giữ training_program_id = CTĐT đầu tiên (backward compat)
        $programIds = $validated['training_program_ids'] ?? [];
        $validated['training_program_id'] = $programIds[0] ?? null;
        unset($validated['training_program_ids'], $validated['prerequisites']);

        $subject = Subject::create($validated);

        // Sync pivot
        $syncData = [];
        foreach ($programIds as $pid) {
            $syncData[$pid] = ['semester_order' => $validated['semester_order']];
        }
        $subject->trainingPrograms()->sync($syncData);

        if (!empty($request->prerequisites)) {
            $subject->prerequisites()->sync($request->prerequisites);
        }

        return redirect()->route('dao-tao.dt.subjects.index')
            ->with('success', 'Đã tạo môn học thành công.');
    }

    public function edit(Subject $subject)
    {
        $subject->load('trainingPrograms');
        $programs = TrainingProgram::active()->orderBy('name')->get();
        $allSubjects = Subject::active()->where('id', '!=', $subject->id)->orderBy('name')->get();
        $selectedPrereqs = $subject->prerequisites->pluck('id')->toArray();
        $selectedPrograms = $subject->trainingPrograms->pluck('id')->toArray();
        return view('dao-tao.subjects.edit', compact('subject', 'programs', 'allSubjects', 'selectedPrereqs', 'selectedPrograms'));
    }

    public function update(Request $request, Subject $subject)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:200',
            'credits' => 'required|integer|min:1|max:20',
            'theory_hours' => 'required|integer|min:0',
            'practice_hours' => 'required|integer|min:0',
            'subject_type' => 'required|in:bat_buoc,tu_chon,thuc_tap,lam_sang',
            'semester_order' => 'required|integer|min:1|max:12',
            'status' => 'required|in:active,inactive',
            'description' => 'nullable|string',
            'prerequisites' => 'nullable|array',
            'prerequisites.*' => 'exists:subjects,id',
            'training_program_ids' => 'nullable|array',
            'training_program_ids.*' => 'exists:training_programs,id',
        ]);

        $programIds = $validated['training_program_ids'] ?? [];
        $validated['training_program_id'] = $programIds[0] ?? null;
        unset($validated['training_program_ids'], $validated['prerequisites']);

        $subject->update($validated);

        // Sync pivot
        $syncData = [];
        foreach ($programIds as $pid) {
            $syncData[$pid] = ['semester_order' => $validated['semester_order']];
        }
        $subject->trainingPrograms()->sync($syncData);
        $subject->prerequisites()->sync($request->prerequisites ?? []);

        return redirect()->route('dao-tao.dt.subjects.index')
            ->with('success', 'Đã cập nhật môn học.');
    }

    public function destroy(Subject $subject)
    {
        if ($subject->classSubjects()->exists()) {
            return back()->with('error', 'Không thể xóa: đã có phân công giảng dạy cho môn này.');
        }
        $subject->prerequisites()->detach();
        $subject->trainingPrograms()->detach();
        $subject->delete();
        return redirect()->route('dao-tao.dt.subjects.index')
            ->with('success', 'Đã xóa môn học.');
    }

    public function show(Subject $subject)
    {
        return redirect()->route('dao-tao.dt.subjects.edit', $subject);
    }
}
