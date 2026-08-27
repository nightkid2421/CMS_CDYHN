<?php
namespace App\Http\Controllers\TchcHssv;
use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Batch;
use Illuminate\Http\Request;

class BatchController extends Controller
{
    public function index(Request $request)
    {
        $query = Batch::withCount(['classes', 'students']);
        if ($status = $request->input('status')) { $query->ofStatus($status); }
        $batches = $query->orderByDesc('start_year')->paginate(20)->withQueryString();
        return view('tchc-hssv.hssv.batches.index', compact('batches'));
    }

    public function create()
    {
        $currentYear = date('Y');
        return view('tchc-hssv.hssv.batches.create', compact('currentYear'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'code'           => 'required|string|max:20|unique:batches',
            'name'           => 'required|string|max:200',
            'start_year'     => 'required|integer|min:2000|max:2100',
            'end_year'       => 'nullable|integer|min:2000|max:2100|gte:start_year',
            'duration_years' => 'required|integer|min:1|max:7',
            'status'         => 'required|in:dang_tuyen,dang_hoc,da_tot_nghiep,dong',
            'note'           => 'nullable|string',
        ], ['code.unique' => 'Mã khóa đã tồn tại']);

        $validated['created_by'] = auth()->id();
        if (!$validated['end_year']) {
            $validated['end_year'] = $validated['start_year'] + $validated['duration_years'];
        }
        $batch = Batch::create($validated);

        AuditLog::log('create', 'TCHC_HSSV', [
            'description' => "Tạo khóa: {$batch->name}",
            'entity_type' => Batch::class, 'entity_id' => $batch->id,
        ]);

        return redirect()->route('tchc-hssv.hssv.batches.index')->with('success', "Tạo khóa \"{$batch->name}\" thành công!");
    }

    public function show(Batch $batch)
    {
        $batch->load(['classes' => fn($q) => $q->withCount('students')->mainClasses()->orderBy('sort_order')]);
        $batch->classes->each(fn($c) => $c->load(['groups' => fn($q) => $q->withCount('students'), 'organization', 'homeroomTeacher']));
        return view('tchc-hssv.hssv.batches.show', compact('batch'));
    }

    public function edit(Batch $batch)
    {
        return view('tchc-hssv.hssv.batches.edit', compact('batch'));
    }

    public function update(Request $request, Batch $batch)
    {
        $validated = $request->validate([
            'name'           => 'required|string|max:200',
            'start_year'     => 'required|integer|min:2000|max:2100',
            'end_year'       => 'nullable|integer|min:2000|max:2100',
            'duration_years' => 'required|integer|min:1|max:7',
            'status'         => 'required|in:dang_tuyen,dang_hoc,da_tot_nghiep,dong',
            'note'           => 'nullable|string',
        ]);
        $batch->update($validated);
        return redirect()->route('tchc-hssv.hssv.batches.show', $batch)->with('success', 'Cập nhật khóa thành công!');
    }

    public function destroy(Batch $batch)
    {
        if ($batch->students()->count() > 0) {
            return back()->with('error', 'Không thể xóa khóa còn sinh viên.');
        }
        $batch->delete();
        return redirect()->route('tchc-hssv.hssv.batches.index')->with('success', 'Đã xóa khóa.');
    }
}
