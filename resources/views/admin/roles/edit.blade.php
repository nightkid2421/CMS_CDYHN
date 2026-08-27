@extends('layouts.admin')
@section('title', 'Sửa vai trò')
@section('page-title', 'Sửa vai trò')

@section('breadcrumb')
    <a href="{{ route('dashboard') }}">Dashboard</a>
    <span class="separator">/</span>
    <a href="{{ route('admin.roles.index') }}">Vai trò</a>
    <span class="separator">/</span>
    <span>{{ $role->name }}</span>
@endsection

@section('content')
<div style="max-width:900px;">
    @if($role->name === 'super_admin')
    <div class="card" style="border-left:4px solid var(--warning);padding:16px;margin-bottom:20px;">
        <strong><i class="fa-solid fa-triangle-exclamation" style="color:var(--warning);"></i> Lưu ý:</strong>
        Vai trò Super Admin là vai trò hệ thống, có toàn quyền và không thể thay đổi.
    </div>
    @else
    <form method="POST" action="{{ route('admin.roles.update', $role) }}">
        @csrf
        @method('PUT')

        <div class="card" style="margin-bottom:20px;">
            <h3 class="section-title" style="margin-top:0;"><i class="fa-solid fa-key"></i> Ma trận quyền — {{ $role->name }}</h3>

            @foreach($permissions as $group => $perms)
            <div style="margin-bottom:14px;padding:14px;border-radius:8px;border:var(--border);background:var(--bg-body);">
                <div style="font-weight:700;font-size:14px;margin-bottom:10px;text-transform:uppercase;color:var(--primary);display:flex;align-items:center;gap:8px;">
                    {{ $group }}
                    <button type="button" onclick="toggleGroup(this, '{{ $group }}')" class="btn btn-sm btn-outline-primary" style="font-size:11px;padding:3px 10px;">Chọn tất cả</button>
                </div>
                <div style="display:flex;flex-wrap:wrap;gap:8px;">
                    @foreach($perms as $perm)
                    <label class="form-check" style="padding:5px 12px;border-radius:6px;background:var(--bg-card);border:var(--border);{{ in_array($perm->name, $rolePermissions) ? 'box-shadow:inset 0 0 0 2px var(--primary);' : '' }}">
                        <input type="checkbox" name="permissions[]" value="{{ $perm->name }}" class="perm-{{ $group }}"
                            {{ in_array($perm->name, old('permissions', $rolePermissions)) ? 'checked' : '' }}
                            style="width:14px;height:14px;">
                        <span style="font-size:13px;">{{ explode('.', $perm->name)[1] }}</span>
                    </label>
                    @endforeach
                </div>
            </div>
            @endforeach
        </div>

        <div class="d-flex gap-3">
            <button type="submit" class="btn btn-primary"><i class="fa-solid fa-save"></i> Lưu thay đổi</button>
            <a href="{{ route('admin.roles.index') }}" class="btn btn-secondary"><i class="fa-solid fa-arrow-left"></i> Quay lại</a>
        </div>
    </form>
    @endif
</div>

@push('scripts')
<script>
function toggleGroup(btn, group) {
    const boxes = document.querySelectorAll(`.perm-${group}`);
    const allChecked = [...boxes].every(b => b.checked);
    boxes.forEach(b => b.checked = !allChecked);
    btn.textContent = allChecked ? 'Chọn tất cả' : 'Bỏ chọn tất cả';
}
</script>
@endpush
@endsection
