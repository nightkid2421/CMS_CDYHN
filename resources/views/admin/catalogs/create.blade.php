@extends('layouts.admin')
@section('title', 'Thêm danh mục')
@section('page-title', 'Thêm danh mục')

@section('breadcrumb')
    <a href="{{ route('dashboard') }}">Dashboard</a>
    <span class="separator">/</span>
    <a href="{{ route('admin.catalogs.index', ['type' => $type]) }}">Danh mục dùng chung</a>
    <span class="separator">/</span>
    <span>Thêm mới</span>
@endsection

@section('content')
<div class="page-header">
    <h1 class="page-title">Thêm danh mục — {{ \App\Models\Catalog::typeLabel($type) }}</h1>
    <p class="page-subtitle">Thêm mục mới vào danh mục "{{ \App\Models\Catalog::typeLabel($type) }}"</p>
</div>

<div class="card" style="max-width:640px;padding:24px;">
    <form method="POST" action="{{ route('admin.catalogs.store') }}">
        @csrf
        <input type="hidden" name="type" value="{{ $type }}">

        <div class="form-group">
            <label class="form-label" for="code">Mã <span style="color:var(--danger);">*</span></label>
            <input type="text" name="code" id="code" class="form-input @error('code') is-invalid @enderror"
                   value="{{ old('code') }}" placeholder="VD: KINH, TRIEN_LAM..." required>
            @error('code') <div class="form-error">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label class="form-label" for="name">Tên <span style="color:var(--danger);">*</span></label>
            <input type="text" name="name" id="name" class="form-input @error('name') is-invalid @enderror"
                   value="{{ old('name') }}" placeholder="VD: Kinh, Triển lãm..." required>
            @error('name') <div class="form-error">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label class="form-label" for="description">Mô tả</label>
            <input type="text" name="description" id="description" class="form-input"
                   value="{{ old('description') }}" placeholder="Mô tả ngắn (không bắt buộc)">
        </div>

        @if($parents->isNotEmpty())
        <div class="form-group">
            <label class="form-label" for="parent_id">Thuộc nhóm cha</label>
            <select name="parent_id" id="parent_id" class="form-select">
                <option value="">— Không (mục gốc) —</option>
                @foreach($parents as $parent)
                <option value="{{ $parent->id }}" {{ old('parent_id') == $parent->id ? 'selected' : '' }}>
                    {{ $parent->name }} ({{ $parent->code }})
                </option>
                @endforeach
            </select>
        </div>
        @endif

        <div class="d-flex gap-4">
            <div class="form-group" style="flex:1;">
                <label class="form-label" for="sort_order">Thứ tự sắp xếp</label>
                <input type="number" name="sort_order" id="sort_order" class="form-input"
                       value="{{ old('sort_order', 0) }}" min="0">
            </div>
            <div class="form-group" style="flex:1;">
                <label class="form-label">Trạng thái</label>
                <div style="padding-top:8px;">
                    <label style="display:flex;align-items:center;gap:8px;cursor:pointer;">
                        <input type="checkbox" name="is_active" value="1"
                               {{ old('is_active', true) ? 'checked' : '' }}
                               style="width:18px;height:18px;">
                        <span>Hoạt động</span>
                    </label>
                </div>
            </div>
        </div>

        <div class="d-flex gap-3" style="margin-top:20px;">
            <button type="submit" class="btn btn-primary"><i class="fa-solid fa-check"></i> Lưu danh mục</button>
            <a href="{{ route('admin.catalogs.index', ['type' => $type]) }}" class="btn btn-secondary">
                <i class="fa-solid fa-arrow-left"></i> Quay lại
            </a>
        </div>
    </form>
</div>
@endsection
