@extends('layouts.admin')
@section('title', 'Sửa: ' . $organization->name)
@section('page-title', 'Sửa đơn vị')

@section('breadcrumb')
    <a href="{{ route('dashboard') }}">Dashboard</a>
    <span class="separator">/</span>
    <a href="{{ route('tchc-hssv.tchc.organizations.index') }}">Cơ cấu tổ chức</a>
    <span class="separator">/</span>
    <span>{{ $organization->name }}</span>
@endsection

@section('content')
<div class="page-header">
    <h1 class="page-title">Sửa đơn vị: {{ $organization->name }}</h1>
    <p class="page-subtitle">Cập nhật thông tin đơn vị (TCHC-01)</p>
</div>

<div class="card" style="max-width:640px;padding:24px;">
    <form method="POST" action="{{ route('tchc-hssv.tchc.organizations.update', $organization) }}">
        @csrf @method('PUT')

        <div class="d-flex gap-4">
            <div class="form-group" style="flex:1;">
                <label class="form-label" for="code">Mã đơn vị</label>
                <input type="text" class="form-input" value="{{ $organization->code }}" disabled style="opacity:0.6;">
                <div style="font-size:11px;color:var(--text-muted);margin-top:2px;">Không thể thay đổi mã đơn vị</div>
            </div>
            <div class="form-group" style="flex:1;">
                <label class="form-label" for="type">Loại đơn vị <span style="color:var(--danger);">*</span></label>
                <select name="type" id="type" class="form-select" required>
                    @foreach(['truong' => '🏫 Trường', 'khoa' => '🎓 Khoa', 'phong' => '🏢 Phòng', 'bo_mon' => '📚 Bộ môn', 'to_bo_mon' => '📁 Tổ bộ môn', 'trung_tam' => '🔬 Trung tâm', 'khac' => '📂 Khác'] as $val => $label)
                    <option value="{{ $val }}" {{ old('type', $organization->type) == $val ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="form-group">
            <label class="form-label" for="name">Tên đơn vị <span style="color:var(--danger);">*</span></label>
            <input type="text" name="name" id="name" class="form-input @error('name') is-invalid @enderror"
                   value="{{ old('name', $organization->name) }}" required>
            @error('name') <div class="form-error">{{ $message }}</div> @enderror
        </div>

        <div class="d-flex gap-4">
            <div class="form-group" style="flex:1;">
                <label class="form-label" for="parent_id">Đơn vị cha</label>
                <select name="parent_id" id="parent_id" class="form-select">
                    <option value="">— Không (đơn vị gốc) —</option>
                    @foreach($parents as $parent)
                    <option value="{{ $parent->id }}" {{ old('parent_id', $organization->parent_id) == $parent->id ? 'selected' : '' }}>
                        {{ $parent->name }} ({{ $parent->type_label }})
                    </option>
                    @endforeach
                </select>
            </div>
            <div class="form-group" style="flex:1;">
                <label class="form-label" for="head_staff_id">Người đứng đầu</label>
                <select name="head_staff_id" id="head_staff_id" class="form-select">
                    <option value="">— Chưa chỉ định —</option>
                    @foreach($heads as $staff)
                    <option value="{{ $staff->id }}" {{ old('head_staff_id', $organization->head_staff_id) == $staff->id ? 'selected' : '' }}>
                        {{ $staff->full_name }}
                    </option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="d-flex gap-4">
            <div class="form-group" style="flex:1;">
                <label class="form-label" for="phone">Số điện thoại</label>
                <input type="text" name="phone" id="phone" class="form-input" value="{{ old('phone', $organization->phone) }}">
            </div>
            <div class="form-group" style="flex:1;">
                <label class="form-label" for="email">Email</label>
                <input type="email" name="email" id="email" class="form-input" value="{{ old('email', $organization->email) }}">
            </div>
        </div>

        <div class="d-flex gap-4">
            <div class="form-group" style="flex:1;">
                <label class="form-label" for="status">Trạng thái</label>
                <select name="status" id="status" class="form-select">
                    <option value="active" {{ old('status', $organization->status) == 'active' ? 'selected' : '' }}>✅ Hoạt động</option>
                    <option value="inactive" {{ old('status', $organization->status) == 'inactive' ? 'selected' : '' }}>⛔ Ngừng hoạt động</option>
                </select>
            </div>
            <div class="form-group" style="flex:1;">
                <label class="form-label" for="sort_order">Thứ tự</label>
                <input type="number" name="sort_order" id="sort_order" class="form-input" value="{{ old('sort_order', $organization->sort_order) }}" min="0">
            </div>
        </div>

        <div class="d-flex gap-4">
            <div class="form-group" style="flex:1;">
                <label class="form-label" for="effective_from">Hiệu lực từ</label>
                <input type="date" name="effective_from" id="effective_from" class="form-input" value="{{ old('effective_from', $organization->effective_from?->format('Y-m-d')) }}">
            </div>
            <div class="form-group" style="flex:1;">
                <label class="form-label" for="effective_to">Hiệu lực đến</label>
                <input type="date" name="effective_to" id="effective_to" class="form-input" value="{{ old('effective_to', $organization->effective_to?->format('Y-m-d')) }}">
            </div>
        </div>

        <div class="d-flex gap-3" style="margin-top:20px;">
            <button type="submit" class="btn btn-primary"><i class="fa-solid fa-check"></i> Lưu thay đổi</button>
            <a href="{{ route('tchc-hssv.tchc.organizations.index') }}" class="btn btn-secondary">
                <i class="fa-solid fa-arrow-left"></i> Quay lại
            </a>
        </div>
    </form>
</div>
@endsection
