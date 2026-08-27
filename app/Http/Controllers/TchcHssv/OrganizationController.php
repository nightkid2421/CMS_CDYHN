<?php

namespace App\Http\Controllers\TchcHssv;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Organization;
use App\Models\Staff;
use Illuminate\Http\Request;

class OrganizationController extends Controller
{
    /**
     * TCHC-01: Danh sách cơ cấu tổ chức (dạng cây)
     */
    public function index()
    {
        $organizations = Organization::with(['children.children', 'head', 'staff' => fn($q) => $q->active()])
            ->roots()
            ->orderBy('sort_order')
            ->get();

        $totalOrgs = Organization::count();
        $activeStaff = Staff::active()->count();

        return view('tchc-hssv.to-chuc.organizations.index', compact('organizations', 'totalOrgs', 'activeStaff'));
    }

    /**
     * Form tạo đơn vị mới
     */
    public function create()
    {
        $parents = Organization::active()->orderBy('sort_order')->get();
        return view('tchc-hssv.to-chuc.organizations.create', compact('parents'));
    }

    /**
     * Lưu đơn vị mới
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'code'           => 'required|string|max:30|unique:organizations',
            'name'           => 'required|string|max:200',
            'parent_id'      => 'nullable|exists:organizations,id',
            'type'           => 'required|in:truong,khoa,phong,bo_mon,to_bo_mon,trung_tam,khac',
            'phone'          => 'nullable|string|max:20',
            'email'          => 'nullable|email|max:100',
            'effective_from' => 'nullable|date',
            'effective_to'   => 'nullable|date|after:effective_from',
            'sort_order'     => 'nullable|integer|min:0',
        ], [
            'code.required' => 'Mã đơn vị là bắt buộc',
            'code.unique'   => 'Mã đơn vị đã tồn tại',
            'name.required' => 'Tên đơn vị là bắt buộc',
        ]);

        $validated['status'] = 'active';
        $validated['sort_order'] = $validated['sort_order'] ?? 0;

        $org = Organization::create($validated);

        AuditLog::log('create', 'TCHC_HSSV', [
            'description' => "Tạo đơn vị: {$org->name} ({$org->code})",
            'entity_type' => Organization::class,
            'entity_id'   => $org->id,
            'new_values'  => $org->only(['code', 'name', 'type']),
        ]);

        return redirect()->route('tchc-hssv.tchc.organizations.index')
            ->with('success', "Tạo đơn vị \"{$org->name}\" thành công!");
    }

    /**
     * Xem chi tiết đơn vị + danh sách nhân sự
     */
    public function show(Organization $organization)
    {
        $organization->load(['parent', 'children', 'head', 'staff' => fn($q) => $q->with('position')->orderBy('full_name')]);
        return view('tchc-hssv.to-chuc.organizations.show', compact('organization'));
    }

    /**
     * Form sửa đơn vị
     */
    public function edit(Organization $organization)
    {
        $parents = Organization::active()
            ->where('id', '!=', $organization->id)
            ->orderBy('sort_order')
            ->get();
        $heads = Staff::active()
            ->where('organization_id', $organization->id)
            ->orderBy('full_name')
            ->get();
        return view('tchc-hssv.to-chuc.organizations.edit', compact('organization', 'parents', 'heads'));
    }

    /**
     * Cập nhật đơn vị
     */
    public function update(Request $request, Organization $organization)
    {
        $validated = $request->validate([
            'name'           => 'required|string|max:200',
            'parent_id'      => 'nullable|exists:organizations,id',
            'type'           => 'required|in:truong,khoa,phong,bo_mon,to_bo_mon,trung_tam,khac',
            'head_staff_id'  => 'nullable|exists:staff,id',
            'phone'          => 'nullable|string|max:20',
            'email'          => 'nullable|email|max:100',
            'status'         => 'required|in:active,inactive',
            'effective_from' => 'nullable|date',
            'effective_to'   => 'nullable|date',
            'sort_order'     => 'nullable|integer|min:0',
        ]);

        $oldValues = $organization->only(['name', 'type', 'status', 'head_staff_id']);
        $validated['sort_order'] = $validated['sort_order'] ?? 0;

        $organization->update($validated);

        AuditLog::log('update', 'TCHC_HSSV', [
            'description' => "Cập nhật đơn vị: {$organization->name}",
            'entity_type' => Organization::class,
            'entity_id'   => $organization->id,
            'old_values'  => $oldValues,
            'new_values'  => $organization->only(['name', 'type', 'status', 'head_staff_id']),
        ]);

        return redirect()->route('tchc-hssv.tchc.organizations.index')
            ->with('success', "Cập nhật đơn vị \"{$organization->name}\" thành công!");
    }

    /**
     * Xóa mềm đơn vị
     */
    public function destroy(Organization $organization)
    {
        if ($organization->children()->count() > 0) {
            return back()->with('error', 'Không thể xóa đơn vị có đơn vị con.');
        }

        if ($organization->staff()->active()->count() > 0) {
            return back()->with('error', 'Không thể xóa đơn vị còn nhân sự đang làm việc.');
        }

        $name = $organization->name;
        $organization->update(['status' => 'inactive']);
        $organization->delete();

        AuditLog::log('delete', 'TCHC_HSSV', [
            'description' => "Xóa đơn vị: {$name}",
            'entity_type' => Organization::class,
            'entity_id'   => $organization->id,
        ]);

        return redirect()->route('tchc-hssv.tchc.organizations.index')
            ->with('success', "Đã xóa đơn vị \"{$name}\".");
    }
}
