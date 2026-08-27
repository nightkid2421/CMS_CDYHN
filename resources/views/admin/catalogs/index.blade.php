@extends('layouts.admin')
@section('title', 'Danh mục dùng chung')
@section('page-title', 'Danh mục dùng chung')

@section('breadcrumb')
    <a href="{{ route('dashboard') }}">Dashboard</a>
    <span class="separator">/</span>
    <span>Danh mục dùng chung</span>
@endsection

@section('content')
<div class="page-header d-flex justify-between align-center">
    <div>
        <h1 class="page-title">Danh mục dùng chung</h1>
        <p class="page-subtitle">Quản lý danh mục hệ thống dùng chung cho toàn bộ module (CORE-07)</p>
    </div>
    <a href="{{ route('admin.catalogs.create', ['type' => $currentType]) }}" class="btn btn-primary">
        <i class="fa-solid fa-plus"></i> Thêm mục mới
    </a>
</div>

{{-- Category Type Tabs --}}
<div class="card" style="padding:12px 16px;margin-bottom:20px;">
    <div class="d-flex gap-2 flex-wrap">
        @foreach($types as $type)
            <a href="{{ route('admin.catalogs.index', ['type' => $type]) }}"
               class="btn {{ $currentType === $type ? 'btn-primary' : 'btn-secondary' }} btn-sm">
                {{ \App\Models\Catalog::typeLabel($type) }}
            </a>
        @endforeach
    </div>
</div>

{{-- Search --}}
<div class="card" style="padding:16px;margin-bottom:20px;">
    <form method="GET" class="d-flex gap-4 align-center flex-wrap">
        <input type="hidden" name="type" value="{{ $currentType }}">
        <input type="text" name="search" class="form-input" style="max-width:300px;"
               placeholder="🔍 Tìm theo mã hoặc tên..." value="{{ $search }}">
        <button type="submit" class="btn btn-primary btn-sm"><i class="fa-solid fa-search"></i> Tìm</button>
        @if($search)
        <a href="{{ route('admin.catalogs.index', ['type' => $currentType]) }}" class="btn btn-secondary btn-sm">
            <i class="fa-solid fa-xmark"></i> Xóa lọc
        </a>
        @endif
    </form>
</div>

{{-- Category Label --}}
<div style="margin-bottom:12px;">
    <span style="font-size:15px;font-weight:600;color:var(--text-primary);">
        📋 {{ \App\Models\Catalog::typeLabel($currentType) }}
    </span>
    <span class="text-muted" style="font-size:13px;margin-left:8px;">
        ({{ $catalogs->total() }} mục)
    </span>
</div>

{{-- Data Table --}}
<div class="card p-0" style="overflow:hidden;">
    <div style="overflow-x:auto;">
        <table class="data-table">
            <thead>
                <tr>
                    <th style="width:60px;">STT</th>
                    <th>Mã</th>
                    <th>Tên</th>
                    <th>Mô tả</th>
                    <th style="width:80px;">Thứ tự</th>
                    <th>Trạng thái</th>
                    <th style="text-align:right;">Thao tác</th>
                </tr>
            </thead>
            <tbody>
                @forelse($catalogs as $index => $catalog)
                <tr>
                    <td style="text-align:center;color:var(--text-muted);">
                        {{ $catalogs->firstItem() + $index }}
                    </td>
                    <td style="font-family:var(--font-mono);font-size:13px;font-weight:600;">
                        {{ $catalog->code }}
                    </td>
                    <td style="font-weight:600;">{{ $catalog->name }}</td>
                    <td style="color:var(--text-secondary);font-size:13px;">
                        {{ $catalog->description ?? '—' }}
                    </td>
                    <td style="text-align:center;">{{ $catalog->sort_order }}</td>
                    <td>
                        @if($catalog->is_active)
                            <span class="status-badge status-active">● Hoạt động</span>
                        @else
                            <span class="status-badge status-disabled">● Ngừng</span>
                        @endif
                    </td>
                    <td style="text-align:right;">
                        <div class="d-flex gap-2 justify-end">
                            <a href="{{ route('admin.catalogs.edit', $catalog) }}" class="btn btn-sm btn-primary" title="Sửa">
                                <i class="fa-solid fa-pen"></i>
                            </a>
                            <form method="POST" action="{{ route('admin.catalogs.destroy', $catalog) }}"
                                  style="display:inline;"
                                  onsubmit="return confirm('Xóa danh mục {{ $catalog->name }}?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" title="Xóa">
                                    <i class="fa-solid fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                {{-- Children (nếu có) --}}
                @foreach($catalog->children as $child)
                <tr style="background:var(--glass-bg-hover,rgba(0,0,0,0.02));">
                    <td></td>
                    <td style="font-family:var(--font-mono);font-size:13px;padding-left:28px;">
                        └ {{ $child->code }}
                    </td>
                    <td style="padding-left:28px;">{{ $child->name }}</td>
                    <td style="color:var(--text-secondary);font-size:13px;">{{ $child->description ?? '—' }}</td>
                    <td style="text-align:center;">{{ $child->sort_order }}</td>
                    <td>
                        @if($child->is_active)
                            <span class="status-badge status-active">● Hoạt động</span>
                        @else
                            <span class="status-badge status-disabled">● Ngừng</span>
                        @endif
                    </td>
                    <td style="text-align:right;">
                        <div class="d-flex gap-2 justify-end">
                            <a href="{{ route('admin.catalogs.edit', $child) }}" class="btn btn-sm btn-primary" title="Sửa">
                                <i class="fa-solid fa-pen"></i>
                            </a>
                            <form method="POST" action="{{ route('admin.catalogs.destroy', $child) }}"
                                  style="display:inline;"
                                  onsubmit="return confirm('Xóa danh mục {{ $child->name }}?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" title="Xóa">
                                    <i class="fa-solid fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
                @empty
                <tr>
                    <td colspan="7" class="empty-state">
                        <div class="empty-icon">📭</div>
                        <div class="empty-text">Chưa có danh mục nào trong nhóm "{{ \App\Models\Catalog::typeLabel($currentType) }}"</div>
                        <a href="{{ route('admin.catalogs.create', ['type' => $currentType]) }}" class="btn btn-primary btn-sm" style="margin-top:12px;">
                            <i class="fa-solid fa-plus"></i> Thêm mục đầu tiên
                        </a>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- Pagination --}}
<div style="margin-top:16px;display:flex;justify-content:center;">
    {{ $catalogs->links() }}
</div>
@endsection
