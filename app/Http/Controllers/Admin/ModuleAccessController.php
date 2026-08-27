<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Module;
use App\Models\ModuleGroup;
use App\Models\User;
use Illuminate\Http\Request;

class ModuleAccessController extends Controller
{
    /**
     * CORE-21: Giao diện cấp quyền module cho user
     * Hiển thị danh sách module + nhóm menu dạng checkbox tree
     */
    public function edit(User $user)
    {
        $user->load(['modules', 'moduleGroups']);
        $modules = Module::active()->with('groups')->orderBy('sort_order')->get();

        // Lấy danh sách module_id và group_id đã gán
        $assignedModuleIds = $user->modules->pluck('id')->toArray();
        $assignedGroupIds = $user->moduleGroups->pluck('id')->toArray();

        return view('admin.users.modules', compact('user', 'modules', 'assignedModuleIds', 'assignedGroupIds'));
    }

    /**
     * CORE-21: Lưu cấp quyền module cho user
     */
    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'modules' => 'nullable|array',
            'modules.*' => 'exists:modules,id',
            'module_groups' => 'nullable|array',
            'module_groups.*' => 'exists:module_groups,id',
        ]);

        $oldModules = $user->modules->pluck('code')->toArray();
        $oldGroups = $user->moduleGroups->pluck('code')->toArray();

        // Cập nhật modules
        $user->modules()->detach();
        $moduleIds = $validated['modules'] ?? [];
        foreach ($moduleIds as $moduleId) {
            $user->modules()->attach($moduleId, ['granted_by' => auth()->id()]);
        }

        // Cập nhật module groups
        $user->moduleGroups()->detach();
        $groupIds = $validated['module_groups'] ?? [];
        foreach ($groupIds as $groupId) {
            $user->moduleGroups()->attach($groupId, ['granted_by' => auth()->id()]);
        }

        // Lấy tên mới để log
        $newModules = Module::whereIn('id', $moduleIds)->pluck('code')->toArray();
        $newGroups = ModuleGroup::whereIn('id', $groupIds)->pluck('code')->toArray();

        AuditLog::log('assign_modules', 'CORE', [
            'description' => "Cấp quyền module cho user: {$user->username}",
            'entity_type' => User::class,
            'entity_id' => $user->id,
            'old_values' => ['modules' => $oldModules, 'groups' => $oldGroups],
            'new_values' => ['modules' => $newModules, 'groups' => $newGroups],
        ]);

        return redirect()->route('admin.users.show', $user)
            ->with('success', "Cập nhật quyền truy cập module cho {$user->full_name} thành công!");
    }
}
