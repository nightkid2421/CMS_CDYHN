<?php

namespace App\Http\Controllers\DaoTao;

use App\Http\Controllers\Controller;
use App\Models\Diploma;
use App\Models\GraduationResult;
use App\Models\TrainingProgram;
use Illuminate\Http\Request;

class DiplomaController extends Controller
{
    public function index(Request $request)
    {
        $query = Diploma::with('student');

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('diploma_number', 'like', "%{$s}%")
                  ->orWhereHas('student', fn($sq) => $sq->where('full_name', 'like', "%{$s}%")->orWhere('student_code', 'like', "%{$s}%"));
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $diplomas = $query->orderByDesc('issued_date')->paginate(15)->withQueryString();

        $stats = [
            'total' => Diploma::count(),
            'da_nhan' => Diploma::where('status', 'da_nhan')->count(),
            'chua_nhan' => Diploma::where('status', 'chua_nhan')->count(),
        ];

        return view('dao-tao.diplomas.index', compact('diplomas', 'stats'));
    }

    public function create()
    {
        // Lấy kết quả TN đủ điều kiện mà chưa cấp VB
        $eligibleResults = GraduationResult::where('is_eligible', true)
            ->whereDoesntHave('diploma')
            ->with('student')
            ->orderByDesc('gpa')
            ->get();

        $programs = TrainingProgram::active()->orderBy('name')->get();

        return view('dao-tao.diplomas.create', compact('eligibleResults', 'programs'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'graduation_result_id' => 'required|exists:graduation_results,id',
            'diploma_number' => 'required|string|max:50|unique:diplomas,diploma_number',
            'diploma_book_number' => 'nullable|string|max:50',
            'issued_date' => 'required|date',
            'training_program_name' => 'required|string|max:200',
            'classification' => 'nullable|in:xuat_sac,gioi,kha,trung_binh',
            'signer_name' => 'nullable|string|max:100',
            'signer_title' => 'nullable|string|max:100',
        ]);

        $result = GraduationResult::findOrFail($validated['graduation_result_id']);
        $validated['student_id'] = $result->student_id;
        $validated['classification'] = $validated['classification'] ?? $result->classification;
        $validated['status'] = 'da_cap';
        $validated['created_by'] = auth()->id();

        Diploma::create($validated);

        return redirect()->route('dao-tao.tn.diplomas.index')
            ->with('success', 'Đã cấp văn bằng thành công.');
    }

    public function show(Diploma $diploma)
    {
        $diploma->load(['student', 'graduationResult.graduationBatch']);
        return view('dao-tao.diplomas.show', compact('diploma'));
    }

    public function markReceived(Request $request, Diploma $diploma)
    {
        $validated = $request->validate([
            'received_by' => 'required|string|max:200',
            'received_date' => 'required|date',
        ]);

        $diploma->update([
            'status' => 'da_nhan',
            'received_by' => $validated['received_by'],
            'received_date' => $validated['received_date'],
        ]);

        return back()->with('success', 'Đã ghi nhận nhận bằng.');
    }

    public function lookup(Request $request)
    {
        $diploma = null;
        if ($request->filled('q')) {
            $diploma = Diploma::with('student')
                ->where('diploma_number', $request->q)
                ->first();
        }
        return view('dao-tao.diplomas.lookup', compact('diploma'));
    }

    public function edit(Diploma $diploma)
    {
        return view('dao-tao.diplomas.edit', compact('diploma'));
    }

    public function update(Request $request, Diploma $diploma)
    {
        $validated = $request->validate([
            'diploma_book_number' => 'nullable|string|max:50',
            'signer_name' => 'nullable|string|max:100',
            'signer_title' => 'nullable|string|max:100',
            'note' => 'nullable|string',
            'status' => 'required|in:da_cap,chua_nhan,da_nhan,huy',
        ]);

        $diploma->update($validated);
        return redirect()->route('dao-tao.tn.diplomas.show', $diploma)
            ->with('success', 'Đã cập nhật văn bằng.');
    }

    public function destroy(\App\Models\Diploma $diploma)
    {
        $diploma->delete();
        return redirect()->route('dao-tao.tn.diplomas.index')
            ->with('success', 'Đã xóa văn bằng.');
    }
}
