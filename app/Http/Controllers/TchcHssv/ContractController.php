<?php

namespace App\Http\Controllers\TchcHssv;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Contract;
use App\Models\Staff;
use Illuminate\Http\Request;

class ContractController extends Controller
{
    public function index(Request $request)
    {
        $query = Contract::with(['staff', 'creator']);
        if ($search = $request->input('search')) {
            $query->whereHas('staff', fn($q) => $q->where('full_name', 'like', "%{$search}%")->orWhere('staff_code', 'like', "%{$search}%"));
        }
        if ($status = $request->input('status')) { $query->where('status', $status); }
        $contracts = $query->orderByDesc('start_date')->paginate(20)->withQueryString();
        return view('tchc-hssv.to-chuc.contracts.index', compact('contracts'));
    }

    public function create(Request $request)
    {
        $staffList = Staff::active()->orderBy('full_name')->get();
        $selectedStaff = $request->input('staff_id');
        return view('tchc-hssv.to-chuc.contracts.create', compact('staffList', 'selectedStaff'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'staff_id'        => 'required|exists:staff,id',
            'contract_type'   => 'required|in:thu_viec,co_thoi_han,khong_thoi_han',
            'contract_number' => 'nullable|string|max:50',
            'start_date'      => 'required|date',
            'end_date'        => 'nullable|date|after:start_date',
            'note'            => 'nullable|string',
        ]);
        $validated['status'] = 'active';
        $validated['created_by'] = auth()->id();
        $contract = Contract::create($validated);
        $staff = Staff::find($validated['staff_id']);

        AuditLog::log('create', 'TCHC_HSSV', [
            'description' => "Tạo HĐ {$contract->type_label} cho {$staff->full_name}",
            'entity_type' => Contract::class, 'entity_id' => $contract->id,
        ]);

        return redirect()->route('tchc-hssv.tchc.staff.show', $staff)->with('success', 'Tạo hợp đồng thành công!');
    }

    public function edit(Contract $contract)
    {
        $contract->load('staff');
        return view('tchc-hssv.to-chuc.contracts.edit', compact('contract'));
    }

    public function update(Request $request, Contract $contract)
    {
        $validated = $request->validate([
            'contract_type'   => 'required|in:thu_viec,co_thoi_han,khong_thoi_han',
            'contract_number' => 'nullable|string|max:50',
            'start_date'      => 'required|date',
            'end_date'        => 'nullable|date|after:start_date',
            'status'          => 'required|in:active,expired,terminated,renewed',
            'note'            => 'nullable|string',
        ]);
        $contract->update($validated);

        AuditLog::log('update', 'TCHC_HSSV', [
            'description' => "Cập nhật HĐ #{$contract->id} của {$contract->staff->full_name}",
            'entity_type' => Contract::class, 'entity_id' => $contract->id,
        ]);

        return redirect()->route('tchc-hssv.tchc.staff.show', $contract->staff)->with('success', 'Cập nhật hợp đồng thành công!');
    }

    public function destroy(Contract $contract)
    {
        $staff = $contract->staff;
        $contract->delete();
        return redirect()->route('tchc-hssv.tchc.staff.show', $staff)->with('success', 'Đã xóa hợp đồng.');
    }
}
