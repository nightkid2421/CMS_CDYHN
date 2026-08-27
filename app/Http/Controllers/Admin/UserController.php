<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Module;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class UserController extends Controller
{
    /**
     * CORE-04: Danh sách tài khoản
     */
    public function index(Request $request)
    {
        $query = User::with(['roles', 'modules'])->withTrashed();

        // Tìm kiếm
        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('full_name', 'like', "%{$search}%")
                  ->orWhere('username', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('staff_code', 'like', "%{$search}%");
            });
        }

        // Lọc theo trạng thái
        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        // Lọc theo vai trò
        if ($role = $request->input('role')) {
            $query->whereHas('roles', fn($q) => $q->where('name', $role));
        }

        $users = $query->orderBy('full_name')->paginate(20)->withQueryString();
        $roles = Role::orderBy('name')->get();
        $modules = Module::active()->orderBy('sort_order')->get();

        return view('admin.users.index', compact('users', 'roles', 'modules'));
    }

    /**
     * CORE-04: Form tạo tài khoản mới
     */
    public function create()
    {
        $roles = Role::orderBy('name')->get();
        $modules = Module::active()->with('groups')->orderBy('sort_order')->get();
        return view('admin.users.create', compact('roles', 'modules'));
    }

    /**
     * CORE-04: Lưu tài khoản mới
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'username' => 'required|string|max:50|unique:users',
            'email' => 'nullable|email|max:100|unique:users',
            'staff_code' => 'nullable|string|max:20|unique:users',
            'full_name' => 'required|string|max:100',
            'phone' => 'nullable|string|max:20',
            'password' => 'required|string|min:8',
            'roles' => 'required|array|min:1',
            'modules' => 'nullable|array',
            'module_groups' => 'nullable|array',
            'valid_from' => 'nullable|date',
            'valid_until' => 'nullable|date|after:valid_from',
        ], [
            'username.required' => 'Tên đăng nhập là bắt buộc',
            'username.unique' => 'Tên đăng nhập đã tồn tại',
            'full_name.required' => 'Họ tên là bắt buộc',
            'password.required' => 'Mật khẩu là bắt buộc',
            'password.min' => 'Mật khẩu tối thiểu 8 ký tự',
            'roles.required' => 'Vui lòng chọn ít nhất một vai trò',
        ]);

        $user = User::create([
            'username' => $validated['username'],
            'email' => $validated['email'] ?? null,
            'staff_code' => $validated['staff_code'] ?? null,
            'full_name' => $validated['full_name'],
            'phone' => $validated['phone'] ?? null,
            'password' => $validated['password'],
            'valid_from' => $validated['valid_from'] ?? null,
            'valid_until' => $validated['valid_until'] ?? null,
            'must_change_password' => true,
            'status' => 'active',
        ]);

        // Gán vai trò
        $user->syncRoles($validated['roles']);

        // Gán module (CORE-21)
        if (!empty($validated['modules'])) {
            foreach ($validated['modules'] as $moduleId) {
                $user->modules()->attach($moduleId, ['granted_by' => auth()->id()]);
            }
        }

        // Gán nhóm menu
        if (!empty($validated['module_groups'])) {
            foreach ($validated['module_groups'] as $groupId) {
                $user->moduleGroups()->attach($groupId, ['granted_by' => auth()->id()]);
            }
        }

        AuditLog::log('create', 'CORE', [
            'description' => "Tạo tài khoản: {$user->username} ({$user->full_name})",
            'entity_type' => User::class,
            'entity_id' => $user->id,
            'new_values' => $user->only(['username', 'email', 'staff_code', 'full_name', 'status']),
        ]);

        return redirect()->route('admin.users.index')
            ->with('success', "Tạo tài khoản {$user->full_name} thành công!");
    }

    /**
     * CORE-04: Xem chi tiết tài khoản
     */
    public function show(User $user)
    {
        $user->load(['roles', 'modules.groups', 'moduleGroups', 'campuses']);
        $recentActivity = AuditLog::where('user_id', $user->id)
            ->orderByDesc('created_at')->limit(20)->get();

        return view('admin.users.show', compact('user', 'recentActivity'));
    }

    /**
     * CORE-04: Form sửa tài khoản
     */
    public function edit(User $user)
    {
        $user->load(['roles', 'modules', 'moduleGroups']);
        $roles = Role::orderBy('name')->get();
        $modules = Module::active()->with('groups')->orderBy('sort_order')->get();
        return view('admin.users.edit', compact('user', 'roles', 'modules'));
    }

    /**
     * CORE-04: Cập nhật tài khoản
     */
    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'email' => "nullable|email|max:100|unique:users,email,{$user->id}",
            'staff_code' => "nullable|string|max:20|unique:users,staff_code,{$user->id}",
            'full_name' => 'required|string|max:100',
            'phone' => 'nullable|string|max:20',
            'roles' => 'required|array|min:1',
            'modules' => 'nullable|array',
            'module_groups' => 'nullable|array',
            'valid_from' => 'nullable|date',
            'valid_until' => 'nullable|date|after:valid_from',
        ]);

        $oldValues = $user->only(['email', 'staff_code', 'full_name', 'phone']);

        $user->update([
            'email' => $validated['email'] ?? null,
            'staff_code' => $validated['staff_code'] ?? null,
            'full_name' => $validated['full_name'],
            'phone' => $validated['phone'] ?? null,
            'valid_from' => $validated['valid_from'] ?? null,
            'valid_until' => $validated['valid_until'] ?? null,
        ]);

        $user->syncRoles($validated['roles']);

        // Cập nhật modules
        $user->modules()->detach();
        if (!empty($validated['modules'])) {
            foreach ($validated['modules'] as $moduleId) {
                $user->modules()->attach($moduleId, ['granted_by' => auth()->id()]);
            }
        }

        // Cập nhật module groups
        $user->moduleGroups()->detach();
        if (!empty($validated['module_groups'])) {
            foreach ($validated['module_groups'] as $groupId) {
                $user->moduleGroups()->attach($groupId, ['granted_by' => auth()->id()]);
            }
        }

        AuditLog::log('update', 'CORE', [
            'description' => "Cập nhật tài khoản: {$user->username}",
            'entity_type' => User::class,
            'entity_id' => $user->id,
            'old_values' => $oldValues,
            'new_values' => $user->only(['email', 'staff_code', 'full_name', 'phone']),
        ]);

        return redirect()->route('admin.users.index')
            ->with('success', "Cập nhật tài khoản {$user->full_name} thành công!");
    }

    /**
     * CORE-04: Chuyển đổi trạng thái tài khoản (khóa/mở)
     */
    public function toggleStatus(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'Không thể thay đổi trạng thái tài khoản của chính mình.');
        }

        if ($user->status === 'active') {
            $user->update(['status' => 'locked']);
            $action = 'lock';
            $message = "Đã khóa tài khoản {$user->full_name}.";
        } else {
            $user->update([
                'status' => 'active',
                'locked_until' => null,
                'failed_login_count' => 0,
            ]);
            $action = 'unlock';
            $message = "Đã mở khóa tài khoản {$user->full_name}.";
        }

        AuditLog::log($action, 'CORE', [
            'description' => "{$action} tài khoản: {$user->username}",
            'entity_type' => User::class,
            'entity_id' => $user->id,
        ]);

        return back()->with('success', $message);
    }

    /**
     * CORE-21: Hiển thị form cấp quyền module cho user
     */
    public function modules(User $user)
    {
        $modules = Module::with('groups')->where('is_active', true)->orderBy('sort_order')->get();
        $assignedModuleIds = $user->modules->pluck('id')->toArray();
        $assignedGroupIds = $user->moduleGroups->pluck('id')->toArray();

        return view('admin.users.modules', compact('user', 'modules', 'assignedModuleIds', 'assignedGroupIds'));
    }

    /**
     * CORE-21: Cập nhật modules cho user
     */
    public function updateModules(Request $request, User $user)
    {
        $validated = $request->validate([
            'modules' => 'nullable|array',
            'module_groups' => 'nullable|array',
        ]);

        $oldModules = $user->modules->pluck('code')->toArray();
        $oldGroups = $user->moduleGroups->pluck('code')->toArray();

        // Cập nhật modules
        $user->modules()->detach();
        if (!empty($validated['modules'])) {
            foreach ($validated['modules'] as $moduleId) {
                $user->modules()->attach($moduleId, ['granted_by' => auth()->id()]);
            }
        }

        // Cập nhật module groups
        $user->moduleGroups()->detach();
        if (!empty($validated['module_groups'])) {
            foreach ($validated['module_groups'] as $groupId) {
                $user->moduleGroups()->attach($groupId, ['granted_by' => auth()->id()]);
            }
        }

        AuditLog::log('update_modules', 'CORE', [
            'description' => "Cập nhật quyền module cho: {$user->username}",
            'entity_type' => User::class,
            'entity_id' => $user->id,
            'old_values' => ['modules' => $oldModules, 'groups' => $oldGroups],
            'new_values' => ['modules' => $validated['modules'] ?? [], 'groups' => $validated['module_groups'] ?? []],
        ]);

        return back()->with('success', "Cập nhật quyền module cho {$user->full_name} thành công!");
    }

    /**
     * CORE-17: Reset mật khẩu (Admin reset)
     */
    public function resetPassword(User $user)
    {
        $tempPassword = 'CdYhn@' . rand(1000, 9999);
        $user->update([
            'password' => $tempPassword,
            'must_change_password' => true,
        ]);

        AuditLog::log('reset_password', 'CORE', [
            'description' => "Reset mật khẩu cho: {$user->username}",
            'entity_type' => User::class,
            'entity_id' => $user->id,
        ]);

        return back()->with('success', "Đã reset mật khẩu cho {$user->full_name}. Mật khẩu tạm: {$tempPassword}");
    }

    /**
     * Soft delete tài khoản (không xóa cứng)
     */
    public function destroy(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'Không thể xóa tài khoản của chính mình.');
        }

        $user->update(['status' => 'disabled']);
        $user->delete(); // soft delete

        AuditLog::log('delete', 'CORE', [
            'description' => "Vô hiệu hóa tài khoản: {$user->username}",
            'entity_type' => User::class,
            'entity_id' => $user->id,
        ]);

        return redirect()->route('admin.users.index')
            ->with('success', "Đã vô hiệu hóa tài khoản {$user->full_name}.");
    }
}
