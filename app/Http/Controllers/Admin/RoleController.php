<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RoleController extends Controller
{
    public function index()
    {
        $roles = Role::withCount('permissions', 'users')->orderBy('name')->get();
        return view('admin.roles.index', compact('roles'));
    }

    public function create()
    {
        $permissions = Permission::orderBy('name')->get()->groupBy(fn($p) => explode('.', $p->name)[0]);
        return view('admin.roles.create', compact('permissions'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:50|unique:roles',
            'permissions' => 'nullable|array',
        ], ['name.required' => 'Tên vai trò là bắt buộc', 'name.unique' => 'Tên vai trò đã tồn tại']);

        $role = Role::create(['name' => $validated['name'], 'guard_name' => 'web']);
        if (!empty($validated['permissions'])) {
            $role->syncPermissions($validated['permissions']);
        }

        AuditLog::log('create', 'CORE', [
            'description' => "Tạo vai trò: {$role->name}",
            'entity_type' => Role::class,
            'entity_id' => $role->id,
        ]);

        return redirect()->route('admin.roles.index')->with('success', "Tạo vai trò {$role->name} thành công!");
    }

    public function edit(Role $role)
    {
        $role->load('permissions');
        $permissions = Permission::orderBy('name')->get()->groupBy(fn($p) => explode('.', $p->name)[0]);
        $rolePermissions = $role->permissions->pluck('name')->toArray();
        return view('admin.roles.edit', compact('role', 'permissions', 'rolePermissions'));
    }

    public function update(Request $request, Role $role)
    {
        if ($role->name === 'super_admin') {
            return back()->with('error', 'Không thể sửa vai trò Super Admin.');
        }

        $validated = $request->validate([
            'permissions' => 'nullable|array',
        ]);

        $old = $role->permissions->pluck('name')->toArray();
        $role->syncPermissions($validated['permissions'] ?? []);

        AuditLog::log('update', 'CORE', [
            'description' => "Cập nhật quyền vai trò: {$role->name}",
            'entity_type' => Role::class,
            'entity_id' => $role->id,
            'old_values' => ['permissions' => $old],
            'new_values' => ['permissions' => $validated['permissions'] ?? []],
        ]);

        return redirect()->route('admin.roles.index')->with('success', "Cập nhật vai trò {$role->name} thành công!");
    }

    public function destroy(Role $role)
    {
        if (in_array($role->name, ['super_admin'])) {
            return back()->with('error', 'Không thể xóa vai trò hệ thống.');
        }
        if ($role->users()->count() > 0) {
            return back()->with('error', 'Không thể xóa vai trò đang được gán cho người dùng.');
        }

        AuditLog::log('delete', 'CORE', [
            'description' => "Xóa vai trò: {$role->name}",
            'entity_type' => Role::class,
            'entity_id' => $role->id,
        ]);

        $role->delete();
        return redirect()->route('admin.roles.index')->with('success', 'Đã xóa vai trò.');
    }
}
