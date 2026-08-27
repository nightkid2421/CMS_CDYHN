@extends('layouts.admin')
@section('title', 'Sửa danh mục')
@section('page-title', 'Sửa danh mục')

@section('breadcrumb')
    <a href="{{ route('dashboard') }}">Dashboard</a>
    <span class="separator">/</span>
    <a href="{{ route('admin.catalogs.index', ['type' => $catalog->type]) }}">Danh mục dùng chung</a>
    <span class="separator">/</span>
    <span>Sửa: {{ $catalog->name }}</span>
@endsection

@section('content')
<div class="page-header">
    <h1 class="page-title">Sửa danh mục</h1>
    <p class="page-subtitle">Cập nhật danh mục "{{ $catalog->name }}" — {{ \App\Models\Catalog::typeLabel($catalog->type) }}</p>
</div>

<div class="card" style="max-width:640px;padding:24px;">
    <form method="POST" action="{{ route('admin.catalogs.update', $catalog) }}">
        @csrf @method('PUT')

        <div class="form-group">
            <label class="form-label">Loại</label>
            <div class="form-input" style="background:var(--bg-disabled,#f5f5f5);cursor:not-allowed;">
                {{ \App\Models\Catalog::typeLabel($catalog->type) }}
            </div>
        </div>

        <div class="form-group">
            <label class="form-label">Mã</label>
            <div class="form-input" style="background:var(--bg-disabled,#f5f5f5);cursor:not-allowed;font-family:var(--font-mono);">
                {{ $catalog->code }}
            </div>
            <div style="font-size:12px;color:var(--text-muted);margin-top:4px;">
                Mã không thể thay đổi sau khi tạo
            </div>
        </div>

        <div class="form-group">
            <label class="form-label" for="name">Tên <span style="color:var(--danger);">*</span></label>
            <input type="text" name="name" id="name" class="form-input @error('name') is-invalid @enderror"
                   value="{{ old('name', $catalog->name) }}" required>
            @error('name') <div class="form-error">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label class="form-label" for="description">Mô tả</label>
            <input type="text" name="description" id="description" class="form-input"
                   value="{{ old('description', $catalog->description) }}">
        </div>

        @if($parents->isNotEmpty())
        <div class="form-group">
            <label class="form-label" for="parent_id">Thuộc nhóm cha</label>
            <select name="parent_id" id="parent_id" class="form-select">
                <option value="">— Không (mục gốc) —</option>
                @foreach($parents as $parent)
                <option value="{{ $parent->id }}" {{ old('parent_id', $catalog->parent_id) == $parent->id ? 'selected' : '' }}>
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
                       value="{{ old('sort_order', $catalog->sort_order) }}" min="0">
            </div>
            <div class="form-group" style="flex:1;">
                <label class="form-label">Trạng thái</label>
                <div style="padding-top:8px;">
                    <label style="display:flex;align-items:center;gap:8px;cursor:pointer;">
                        <input type="checkbox" name="is_active" value="1"
                               {{ old('is_active', $catalog->is_active) ? 'checked' : '' }}
                               style="width:18px;height:18px;">
                        <span>Hoạt động</span>
                    </label>
                </div>
            </div>
        </div>

        <div class="d-flex gap-3" style="margin-top:20px;">
            <button type="submit" class="btn btn-primary"><i class="fa-solid fa-check"></i> Lưu thay đổi</button>
            <a href="{{ route('admin.catalogs.index', ['type' => $catalog->type]) }}" class="btn btn-secondary">
                <i class="fa-solid fa-arrow-left"></i> Quay lại
            </a>
        </div>
    </form>
</div>
@endsection
