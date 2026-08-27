@extends('layouts.admin')
@section('title', 'Sửa tài khoản')
@section('page-title', 'Sửa tài khoản')

@section('breadcrumb')
    <a href="{{ route('dashboard') }}">Dashboard</a>
    <span class="separator">/</span>
    <a href="{{ route('admin.users.index') }}">Tài khoản</a>
    <span class="separator">/</span>
    <span>Sửa: {{ $user->full_name }}</span>
@endsection

@section('content')
<div style="max-width:900px;">
    <form method="POST" action="{{ route('admin.users.update', $user) }}">
        @csrf
        @method('PUT')

        <div class="card">
            <h3 class="section-title" style="margin-top:0;">Thông tin cơ bản</h3>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">
                <div class="form-group">
                    <label class="form-label">Tên đăng nhập</label>
                    <input type="text" class="form-input" value="{{ $user->username }}" disabled style="opacity:0.6;">
                    <span class="form-hint">Không thể thay đổi</span>
                </div>
                <div class="form-group">
                    <label class="form-label" for="full_name">Họ tên *</label>
                    <input type="text" name="full_name" id="full_name" class="form-input @error('full_name') is-error @enderror" value="{{ old('full_name', $user->full_name) }}" required>
                    @error('full_name') <span class="form-error">{{ $message }}</span> @enderror
                </div>
                <div class="form-group">
                    <label class="form-label" for="email">Email</label>
                    <input type="email" name="email" id="email" class="form-input @error('email') is-error @enderror" value="{{ old('email', $user->email) }}">
                    @error('email') <span class="form-error">{{ $message }}</span> @enderror
                </div>
                <div class="form-group">
                    <label class="form-label" for="staff_code">Mã cán bộ</label>
                    <input type="text" name="staff_code" id="staff_code" class="form-input @error('staff_code') is-error @enderror" value="{{ old('staff_code', $user->staff_code) }}">
                    @error('staff_code') <span class="form-error">{{ $message }}</span> @enderror
                </div>
                <div class="form-group">
                    <label class="form-label" for="phone">Điện thoại</label>
                    <input type="text" name="phone" id="phone" class="form-input" value="{{ old('phone', $user->phone) }}">
                </div>
            </div>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-top:8px;">
                <div class="form-group">
                    <label class="form-label" for="valid_from">Hiệu lực từ</label>
                    <input type="date" name="valid_from" id="valid_from" class="form-input" value="{{ old('valid_from', $user->valid_from?->format('Y-m-d')) }}">
                </div>
                <div class="form-group">
                    <label class="form-label" for="valid_until">Hiệu lực đến</label>
                    <input type="date" name="valid_until" id="valid_until" class="form-input" value="{{ old('valid_until', $user->valid_until?->format('Y-m-d')) }}">
                </div>
            </div>
        </div>

        {{-- Vai trò --}}
        <div class="card">
            <h3 class="section-title" style="margin-top:0;"><i class="fa-solid fa-shield-halved"></i> Vai trò</h3>
            <div style="display:flex;flex-wrap:wrap;gap:12px;">
                @foreach($roles as $role)
                <label class="form-check" style="padding:8px 16px;border-radius:8px;background:var(--primary-light);border:var(--border);">
                    <input type="checkbox" name="roles[]" value="{{ $role->name }}"
                        {{ $user->hasRole($role->name) ? 'checked' : '' }}>
                    <span style="font-size:13px;">{{ $role->name }}</span>
                </label>
                @endforeach
            </div>
            @error('roles') <span class="form-error">{{ $message }}</span> @enderror
        </div>

        {{-- Module Access --}}
        <div class="card">
            <h3 class="section-title" style="margin-top:0;"><i class="fa-solid fa-cubes"></i> Cấp quyền Module</h3>
            @php $userModuleIds = $user->modules->pluck('id')->toArray(); @endphp
            @php $userGroupIds = $user->moduleGroups->pluck('id')->toArray(); @endphp

            @foreach($modules as $module)
            <div style="margin-bottom:14px;padding:14px;border-radius:8px;background:{{ $module->color ?? '#3498db' }}08;border:1px solid {{ $module->color ?? '#3498db' }}20;">
                <label class="form-check" style="font-weight:600;">
                    <input type="checkbox" name="modules[]" value="{{ $module->id }}"
                        {{ in_array($module->id, $userModuleIds) ? 'checked' : '' }}
                        onchange="toggleModuleGroups(this, 'module-{{ $module->id }}')">
                    <span style="color:{{ $module->color ?? '#3498db' }};">{{ $module->name }}</span>
                    <span style="font-size:12px;color:var(--text-muted);font-weight:400;margin-left:8px;">{{ $module->description }}</span>
                </label>
                @if($module->groups->isNotEmpty())
                <div id="module-{{ $module->id }}" style="margin-top:10px;margin-left:28px;display:flex;flex-wrap:wrap;gap:8px;{{ in_array($module->id, $userModuleIds) ? '' : 'opacity:0.4;pointer-events:none;' }}">
                    @foreach($module->groups as $group)
                    <label class="form-check" style="padding:5px 12px;border-radius:6px;background:rgba(255,255,255,0.6);border:var(--border);">
                        <input type="checkbox" name="module_groups[]" value="{{ $group->id }}"
                            {{ in_array($group->id, $userGroupIds) ? 'checked' : '' }}
                            style="width:14px;height:14px;">
                        <span style="font-size:12px;">{{ $group->name }}</span>
                    </label>
                    @endforeach
                </div>
                @endif
            </div>
            @endforeach
        </div>

        <div class="d-flex gap-3">
            <button type="submit" class="btn btn-primary"><i class="fa-solid fa-save"></i> Lưu thay đổi</button>
            <a href="{{ route('admin.users.index') }}" class="btn btn-secondary"><i class="fa-solid fa-arrow-left"></i> Quay lại</a>
        </div>
    </form>
</div>

@push('scripts')
<script>
function toggleModuleGroups(checkbox, groupId) {
    const container = document.getElementById(groupId);
    if (container) {
        container.style.opacity = checkbox.checked ? '1' : '0.4';
        container.style.pointerEvents = checkbox.checked ? 'auto' : 'none';
        if (!checkbox.checked) {
            container.querySelectorAll('input[type=checkbox]').forEach(cb => cb.checked = false);
        }
    }
}
</script>
@endpush
@endsection
