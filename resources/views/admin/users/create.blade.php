@extends('layouts.admin')
@section('title', 'Tạo tài khoản mới')
@section('page-title', 'Tạo tài khoản mới')

@section('breadcrumb')
    <a href="{{ route('dashboard') }}">Dashboard</a>
    <span class="separator">/</span>
    <a href="{{ route('admin.users.index') }}">Tài khoản</a>
    <span class="separator">/</span>
    <span>Tạo mới</span>
@endsection

@section('content')
<form method="POST" action="{{ route('admin.users.store') }}">
    @csrf

    <div style="display:grid;grid-template-columns:2fr 1fr;gap:20px;">
        {{-- Thông tin cơ bản --}}
        <div class="card">
            <h3 class="section-title" style="margin-top:0;">Thông tin tài khoản</h3>

            <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">
                <div class="form-group">
                    <label class="form-label" for="username">Tên đăng nhập *</label>
                    <input type="text" id="username" name="username" class="form-input {{ $errors->has('username') ? 'is-error' : '' }}" value="{{ old('username') }}" required placeholder="Nhập tên đăng nhập...">
                    @error('username') <div class="form-error">{{ $message }}</div> @enderror
                </div>

                <div class="form-group">
                    <label class="form-label" for="full_name">Họ tên *</label>
                    <input type="text" id="full_name" name="full_name" class="form-input {{ $errors->has('full_name') ? 'is-error' : '' }}" value="{{ old('full_name') }}" required placeholder="Nhập họ và tên...">
                    @error('full_name') <div class="form-error">{{ $message }}</div> @enderror
                </div>

                <div class="form-group">
                    <label class="form-label" for="email">Email</label>
                    <input type="email" id="email" name="email" class="form-input" value="{{ old('email') }}" placeholder="example@email.com">
                    @error('email') <div class="form-error">{{ $message }}</div> @enderror
                </div>

                <div class="form-group">
                    <label class="form-label" for="staff_code">Mã cán bộ</label>
                    <input type="text" id="staff_code" name="staff_code" class="form-input" value="{{ old('staff_code') }}" placeholder="VD: CB001">
                    @error('staff_code') <div class="form-error">{{ $message }}</div> @enderror
                </div>

                <div class="form-group">
                    <label class="form-label" for="phone">Số điện thoại</label>
                    <input type="text" id="phone" name="phone" class="form-input" value="{{ old('phone') }}" placeholder="VD: 0912345678">
                </div>

                <div class="form-group">
                    <label class="form-label" for="password">Mật khẩu *</label>
                    <input type="password" id="password" name="password" class="form-input" required minlength="8" placeholder="Tối thiểu 8 ký tự">
                    @error('password') <div class="form-error">{{ $message }}</div> @enderror
                </div>

                <div class="form-group">
                    <label class="form-label" for="valid_from">Hiệu lực từ</label>
                    <input type="date" id="valid_from" name="valid_from" class="form-input" value="{{ old('valid_from') }}">
                </div>

                <div class="form-group">
                    <label class="form-label" for="valid_until">Hiệu lực đến</label>
                    <input type="date" id="valid_until" name="valid_until" class="form-input" value="{{ old('valid_until') }}">
                </div>
            </div>
        </div>

        {{-- Vai trò & Module --}}
        <div>
            {{-- Vai trò --}}
            <div class="card" style="margin-bottom:20px;">
                <h3 class="section-title" style="margin-top:0;"><i class="fa-solid fa-shield-halved"></i> Vai trò *</h3>
                @foreach($roles as $role)
                <label class="form-check" style="padding:6px 0;">
                    <input type="checkbox" name="roles[]" value="{{ $role->name }}"
                           {{ in_array($role->name, old('roles', [])) ? 'checked' : '' }}>
                    <span style="font-size:14px;">{{ $role->name }}</span>
                </label>
                @endforeach
                @error('roles') <div class="form-error">{{ $message }}</div> @enderror
            </div>

            {{-- Module Access --}}
            <div class="card">
                <h3 class="section-title" style="margin-top:0;"><i class="fa-solid fa-cubes"></i> Quyền truy cập Module</h3>
                @foreach($modules as $module)
                <div style="margin-bottom:14px;padding:12px;border-radius:8px;background:{{ $module->color ?? '#3498db' }}08;border:1px solid {{ $module->color ?? '#3498db' }}20;">
                    <label class="form-check" style="font-weight:600;">
                        <input type="checkbox" name="modules[]" value="{{ $module->id }}"
                               class="module-checkbox" data-module="{{ $module->id }}"
                               {{ in_array($module->id, old('modules', [])) ? 'checked' : '' }}>
                        <span style="color:{{ $module->color ?? '#3498db' }};">{{ $module->name }}</span>
                    </label>
                    @if($module->groups->isNotEmpty())
                    <div style="margin-left:28px;margin-top:8px;" class="module-groups" data-parent="{{ $module->id }}">
                        @foreach($module->groups as $group)
                        <label class="form-check" style="padding:3px 0;">
                            <input type="checkbox" name="module_groups[]" value="{{ $group->id }}"
                                   {{ in_array($group->id, old('module_groups', [])) ? 'checked' : '' }}
                                   style="width:14px;height:14px;">
                            <span style="font-size:13px;">{{ $group->name }}</span>
                        </label>
                        @endforeach
                    </div>
                    @endif
                </div>
                @endforeach
            </div>
        </div>
    </div>

    <div style="margin-top:20px;display:flex;gap:12px;">
        <button type="submit" class="btn btn-primary btn-lg"><i class="fa-solid fa-check"></i> Tạo tài khoản</button>
        <a href="{{ route('admin.users.index') }}" class="btn btn-secondary btn-lg"><i class="fa-solid fa-arrow-left"></i> Quay lại</a>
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
