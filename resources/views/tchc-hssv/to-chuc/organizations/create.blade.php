@extends('layouts.admin')
@section('title', 'Thêm đơn vị')
@section('page-title', 'Thêm đơn vị')

@section('breadcrumb')
    <a href="{{ route('dashboard') }}">Dashboard</a>
    <span class="separator">/</span>
    <a href="{{ route('tchc-hssv.tchc.organizations.index') }}">Cơ cấu tổ chức</a>
    <span class="separator">/</span>
    <span>Thêm mới</span>
@endsection

@section('content')
<div class="page-header">
    <h1 class="page-title">Thêm đơn vị mới</h1>
    <p class="page-subtitle">Tạo đơn vị trong cơ cấu tổ chức trường (TCHC-01)</p>
</div>

<div class="card" style="max-width:640px;padding:24px;">
    <form method="POST" action="{{ route('tchc-hssv.tchc.organizations.store') }}">
        @csrf

        <div class="d-flex gap-4">
            <div class="form-group" style="flex:1;">
                <label class="form-label" for="code">Mã đơn vị <span style="color:var(--danger);">*</span></label>
                <input type="text" name="code" id="code" class="form-input @error('code') is-invalid @enderror"
                       value="{{ old('code') }}" placeholder="VD: KHOA_DD, PHONG_HC..." required>
                @error('code') <div class="form-error">{{ $message }}</div> @enderror
            </div>
            <div class="form-group" style="flex:1;">
                <label class="form-label" for="type">Loại đơn vị <span style="color:var(--danger);">*</span></label>
                <select name="type" id="type" class="form-select" required>
                    <option value="truong" {{ old('type') == 'truong' ? 'selected' : '' }}>🏫 Trường</option>
                    <option value="khoa" {{ old('type') == 'khoa' ? 'selected' : '' }}>🎓 Khoa</option>
                    <option value="phong" {{ old('type', 'phong') == 'phong' ? 'selected' : '' }}>🏢 Phòng</option>
                    <option value="bo_mon" {{ old('type') == 'bo_mon' ? 'selected' : '' }}>📚 Bộ môn</option>
                    <option value="to_bo_mon" {{ old('type') == 'to_bo_mon' ? 'selected' : '' }}>📁 Tổ bộ môn</option>
                    <option value="trung_tam" {{ old('type') == 'trung_tam' ? 'selected' : '' }}>🔬 Trung tâm</option>
                    <option value="khac" {{ old('type') == 'khac' ? 'selected' : '' }}>📂 Khác</option>
                </select>
            </div>
        </div>

        <div class="form-group">
            <label class="form-label" for="name">Tên đơn vị <span style="color:var(--danger);">*</span></label>
            <input type="text" name="name" id="name" class="form-input @error('name') is-invalid @enderror"
                   value="{{ old('name') }}" placeholder="VD: Khoa Điều dưỡng" required>
            @error('name') <div class="form-error">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label class="form-label" for="parent_id">Đơn vị cha</label>
            <select name="parent_id" id="parent_id" class="form-select">
                <option value="">— Không (đơn vị gốc) —</option>
                @foreach($parents as $parent)
                <option value="{{ $parent->id }}" {{ old('parent_id') == $parent->id ? 'selected' : '' }}>
                    {{ $parent->name }} ({{ $parent->type_label }})
                </option>
                @endforeach
            </select>
        </div>

        <div class="d-flex gap-4">
            <div class="form-group" style="flex:1;">
                <label class="form-label" for="phone">Số điện thoại</label>
                <input type="text" name="phone" id="phone" class="form-input" value="{{ old('phone') }}">
            </div>
            <div class="form-group" style="flex:1;">
                <label class="form-label" for="email">Email</label>
                <input type="email" name="email" id="email" class="form-input" value="{{ old('email') }}">
            </div>
        </div>

        <div class="d-flex gap-4">
            <div class="form-group" style="flex:1;">
                <label class="form-label" for="effective_from">Hiệu lực từ</label>
                <input type="date" name="effective_from" id="effective_from" class="form-input" value="{{ old('effective_from') }}">
            </div>
            <div class="form-group" style="flex:1;">
                <label class="form-label" for="sort_order">Thứ tự</label>
                <input type="number" name="sort_order" id="sort_order" class="form-input" value="{{ old('sort_order', 0) }}" min="0">
            </div>
        </div>

        <div class="d-flex gap-3" style="margin-top:20px;">
            <button type="submit" class="btn btn-primary"><i class="fa-solid fa-check"></i> Tạo đơn vị</button>
            <a href="{{ route('tchc-hssv.tchc.organizations.index') }}" class="btn btn-secondary">
                <i class="fa-solid fa-arrow-left"></i> Quay lại
            </a>
        </div>
    </form>
</div>
@endsection
