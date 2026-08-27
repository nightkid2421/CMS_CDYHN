<?php

namespace App\Http\Controllers\TchcHssv;

use App\Http\Controllers\Controller;
use App\Models\Facility;
use App\Models\FacilityMaintenance;
use App\Models\Organization;
use Illuminate\Http\Request;

class FacilityController extends Controller
{
    public function index(Request $request)
    {
        $query = Facility::with('assignedOrg');

        if ($request->filled('category')) $query->where('category', $request->category);
        if ($request->filled('status')) $query->where('status', $request->status);
        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(fn($q) => $q->where('name', 'like', "%{$s}%")->orWhere('code', 'like', "%{$s}%"));
        }

        $facilities = $query->orderBy('category')->orderBy('code')->paginate(20)->withQueryString();

        $stats = [
            'total' => Facility::count(),
            'phong_hoc' => Facility::ofCategory('phong_hoc')->count(),
            'thiet_bi' => Facility::ofCategory('thiet_bi')->count(),
            'maintenance' => Facility::where('status', 'maintenance')->count(),
        ];

        return view('tchc-hssv.to-chuc.facilities.index', compact('facilities', 'stats'));
    }

    public function create()
    {
        $organizations = Organization::active()->orderBy('sort_order')->get();
        return view('tchc-hssv.to-chuc.facilities.create', compact('organizations'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'code' => 'required|string|max:30|unique:facilities',
            'name' => 'required|string|max:200',
            'category' => 'required|in:phong_hoc,phong_thuc_hanh,van_phong,thiet_bi,phuong_tien',
            'location' => 'nullable|string|max:200',
            'capacity' => 'nullable|integer|min:0',
            'status' => 'required|in:available,in_use,maintenance,broken',
            'purchase_date' => 'nullable|date',
            'purchase_price' => 'nullable|numeric|min:0',
            'current_condition' => 'nullable|string|max:50',
            'assigned_to_org_id' => 'nullable|exists:organizations,id',
            'note' => 'nullable|string',
        ]);

        $validated['created_by'] = auth()->id();
        Facility::create($validated);

        return redirect()->route('tchc-hssv.tchc.facilities.index')
            ->with('success', 'Đã thêm cơ sở vật chất.');
    }

    public function show(Facility $facility)
    {
        $facility->load(['assignedOrg', 'maintenances']);
        return view('tchc-hssv.to-chuc.facilities.show', compact('facility'));
    }

    public function edit(Facility $facility)
    {
        $organizations = Organization::active()->orderBy('sort_order')->get();
        return view('tchc-hssv.to-chuc.facilities.edit', compact('facility', 'organizations'));
    }

    public function update(Request $request, Facility $facility)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:200',
            'category' => 'required|in:phong_hoc,phong_thuc_hanh,van_phong,thiet_bi,phuong_tien',
            'location' => 'nullable|string|max:200',
            'capacity' => 'nullable|integer|min:0',
            'status' => 'required|in:available,in_use,maintenance,broken',
            'purchase_date' => 'nullable|date',
            'purchase_price' => 'nullable|numeric|min:0',
            'current_condition' => 'nullable|string|max:50',
            'assigned_to_org_id' => 'nullable|exists:organizations,id',
            'note' => 'nullable|string',
        ]);

        $facility->update($validated);
        return redirect()->route('tchc-hssv.tchc.facilities.show', $facility)
            ->with('success', 'Đã cập nhật.');
    }

    public function destroy(Facility $facility)
    {
        $facility->delete();
        return redirect()->route('tchc-hssv.tchc.facilities.index')
            ->with('success', 'Đã xóa.');
    }

    // ── Bảo trì ──
    public function addMaintenance(Request $request, Facility $facility)
    {
        $validated = $request->validate([
            'type' => 'required|in:bao_tri,sua_chua,nang_cap',
            'description' => 'required|string',
            'cost' => 'nullable|numeric|min:0',
            'start_date' => 'required|date',
            'end_date' => 'nullable|date',
            'performed_by' => 'nullable|string|max:200',
            'status' => 'required|in:planned,in_progress,completed',
        ]);

        $validated['facility_id'] = $facility->id;
        $validated['created_by'] = auth()->id();
        FacilityMaintenance::create($validated);

        return back()->with('success', 'Đã thêm lịch bảo trì.');
    }
}
