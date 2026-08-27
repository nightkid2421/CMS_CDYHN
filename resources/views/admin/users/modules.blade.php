@extends('layouts.admin')
@section('title', 'Cấp quyền module — ' . $user->full_name)
@section('page-title', 'Cấp quyền Module')

@section('breadcrumb')
    <a href="{{ route('dashboard') }}">Dashboard</a>
    <span class="separator">/</span>
    <a href="{{ route('admin.users.index') }}">Tài khoản</a>
    <span class="separator">/</span>
    <span>Cấp quyền module</span>
@endsection

@section('content')
<div class="page-header">
    <h1 class="page-title"><i class="fa-solid fa-cubes" style="color:var(--primary);"></i> Cấp quyền truy cập Module</h1>
    <p class="page-subtitle">Tài khoản: <strong>{{ $user->full_name }}</strong> ({{ $user->username }})</p>
</div>

<form method="POST" action="{{ route('admin.users.modules.update', $user) }}">
    @csrf
    @method('PUT')

    <div class="card" style="max-width:700px;">
        <p style="margin-bottom:16px;color:var(--text-secondary);font-size:14px;">
            <i class="fa-solid fa-info-circle" style="color:var(--primary);"></i>
            Tick chọn module và nhóm menu mà <strong>{{ $user->full_name }}</strong> được phép truy cập.
            User chỉ thấy menu/module được gán.
        </p>

        @foreach($modules as $module)
        <div style="margin-bottom:16px;padding:14px;border-radius:8px;background:{{ $module->color ?? '#3498db' }}08;border:1px solid {{ $module->color ?? '#3498db' }}20;">
            <label class="form-check" style="font-weight:600;">
                <input type="checkbox" name="modules[]" value="{{ $module->id }}"
                       class="module-checkbox" data-module="{{ $module->id }}"
                       {{ in_array($module->id, $assignedModuleIds) ? 'checked' : '' }}
                       style="width:18px;height:18px;">
                <span style="color:{{ $module->color ?? '#3498db' }};font-size:15px;">
                    @switch($module->icon)
                        @case('users') <i class="fa-solid fa-users"></i> @break
                        @case('book-open') <i class="fa-solid fa-book-open"></i> @break
                        @case('dollar-sign') <i class="fa-solid fa-dollar-sign"></i> @break
                        @case('user-plus') <i class="fa-solid fa-user-plus"></i> @break
                        @default <i class="fa-solid fa-folder"></i>
                    @endswitch
                    {{ $module->name }}
                </span>
                <span style="font-size:12px;color:var(--text-muted);margin-left:auto;font-weight:400;">{{ $module->description }}</span>
            </label>

            @if($module->groups->isNotEmpty())
            <div style="margin-left:32px;margin-top:10px;padding-top:10px;border-top:1px solid {{ $module->color ?? '#3498db' }}15;" class="module-groups" data-parent="{{ $module->id }}">
                <div style="font-size:12px;color:var(--text-muted);margin-bottom:6px;font-weight:600;">Nhóm menu:</div>
                @foreach($module->groups as $group)
                <label class="form-check" style="padding:4px 0;">
                    <input type="checkbox" name="module_groups[]" value="{{ $group->id }}"
                           {{ in_array($group->id, $assignedGroupIds) ? 'checked' : '' }}
                           style="width:15px;height:15px;">
                    <span style="font-size:14px;">
                        @switch($group->icon)
                            @case('building') <i class="fa-solid fa-building"></i> @break
                            @case('graduation-cap') <i class="fa-solid fa-graduation-cap"></i> @break
                            @case('file-text') <i class="fa-solid fa-file-lines"></i> @break
                            @case('book-open') <i class="fa-solid fa-book-open"></i> @break
                            @case('award') <i class="fa-solid fa-award"></i> @break
                            @default <i class="fa-solid fa-folder"></i>
                        @endswitch
                        {{ $group->name }}
                    </span>
                </label>
                @endforeach
            </div>
            @endif
        </div>
        @endforeach

        <div style="margin-top:20px;display:flex;gap:12px;">
            <button type="submit" class="btn btn-primary btn-lg"><i class="fa-solid fa-save"></i> Lưu quyền module</button>
            <a href="{{ route('admin.users.show', $user) }}" class="btn btn-secondary btn-lg"><i class="fa-solid fa-arrow-left"></i> Quay lại</a>
        </div>
    </div>
</form>

@push('scripts')
<script>
    document.querySelectorAll('.module-checkbox').forEach(cb => {
        cb.addEventListener('change', function() {
            const groups = document.querySelector(`.module-groups[data-parent="${this.dataset.module}"]`);
            if (groups) {
                groups.querySelectorAll('input[type=checkbox]').forEach(g => g.checked = this.checked);
            }
        });
    });
</script>
@endpush
@endsection
