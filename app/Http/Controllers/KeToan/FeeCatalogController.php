<?php

namespace App\Http\Controllers\KeToan;

use App\Http\Controllers\Controller;
use App\Models\FeeCatalog;
use App\Models\FeeRevenueSource;
use App\Models\TrainingProgram;
use App\Models\Batch;
use Illuminate\Http\Request;

class FeeCatalogController extends Controller
{
    /**
     * Danh mục Biểu học phí & Định mức thu
     */
    public function index(Request $request)
    {
        $sources = FeeRevenueSource::where('is_active', true)->orderBy('sort_order')->get();
        $catalogs = FeeCatalog::with(['source', 'program', 'batch'])->orderByDesc('id')->paginate(25);
        $programs = TrainingProgram::where('status', 'active')->get();
        $batches = Batch::where('status', 'active')->get();

        return view('ke-toan.catalogs.index', compact('catalogs', 'sources', 'programs', 'batches'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'code' => 'required|string|unique:fee_catalogs,code',
            'name' => 'required|string|max:255',
            'source_id' => 'nullable|exists:fee_revenue_sources,id',
            'program_id' => 'nullable|exists:training_programs,id',
            'batch_id' => 'nullable|exists:batches,id',
            'semester_number' => 'nullable|integer|min:1|max:6',
            'amount' => 'required|numeric|min:0',
            'calculation_unit' => 'nullable|string|max:50',
            'is_mandatory' => 'nullable|boolean',
            'due_days' => 'nullable|integer|min:1',
            'description' => 'nullable|string|max:500',
        ]);

        FeeCatalog::create([
            'code' => $validated['code'],
            'name' => $validated['name'],
            'source_id' => $validated['source_id'] ?? null,
            'program_id' => $validated['program_id'] ?? null,
            'batch_id' => $validated['batch_id'] ?? null,
            'semester_number' => $validated['semester_number'] ?? null,
            'amount' => $validated['amount'],
            'calculation_unit' => $validated['calculation_unit'] ?? 'Học kỳ',
            'is_mandatory' => $request->has('is_mandatory'),
            'due_days' => $validated['due_days'] ?? 30,
            'description' => $validated['description'] ?? null,
            'status' => 'active',
        ]);

        return back()->with('success', 'Đã thêm biểu học phí mới thành công!');
    }

    public function update(Request $request, $id)
    {
        $catalog = FeeCatalog::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0',
            'calculation_unit' => 'nullable|string|max:50',
            'due_days' => 'nullable|integer|min:1',
            'status' => 'required|in:active,inactive',
            'description' => 'nullable|string|max:500',
        ]);

        $catalog->update($validated);

        return back()->with('success', 'Đã cập nhật biểu học phí thành công!');
    }
}
