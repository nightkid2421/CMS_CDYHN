@extends('layouts.admin')
@section('title', 'Cơ sở vật chất')
@section('content')
<div class="page-header d-flex justify-between align-center">
    <div><h1 class="page-title">Quản lý cơ sở vật chất</h1><p class="page-subtitle">Phòng học, thiết bị, tài sản</p></div>
    <a href="{{ route('tchc-hssv.tchc.facilities.create') }}" class="btn btn-primary"><i class="fa-solid fa-plus"></i> Thêm mới</a>
</div>

{{-- Stats --}}
<div class="stats-row" style="display:grid;grid-template-columns:repeat(auto-fit,minmax(140px,1fr));gap:12px;margin-bottom:20px;">
    <div class="card" style="padding:16px;text-align:center;"><div style="font-size:28px;font-weight:700;color:var(--primary);">{{ $stats['total'] }}</div><div style="font-size:12px;color:var(--text-muted);">Tổng tài sản</div></div>
    <div class="card" style="padding:16px;text-align:center;"><div style="font-size:28px;font-weight:700;color:#007AFF;">{{ $stats['phong_hoc'] }}</div><div style="font-size:12px;color:var(--text-muted);">Phòng học</div></div>
    <div class="card" style="padding:16px;text-align:center;"><div style="font-size:28px;font-weight:700;color:#34C759;">{{ $stats['thiet_bi'] }}</div><div style="font-size:12px;color:var(--text-muted);">Thiết bị</div></div>
    <div class="card" style="padding:16px;text-align:center;"><div style="font-size:28px;font-weight:700;color:#FF9500;">{{ $stats['maintenance'] }}</div><div style="font-size:12px;color:var(--text-muted);">Đang bảo trì</div></div>
</div>

{{-- Filter --}}
<div class="card" style="padding:14px;margin-bottom:16px;">
    <form class="d-flex gap-3 flex-wrap align-end">
        <div class="form-group" style="margin:0;"><label class="form-label" style="font-size:12px;">Tìm kiếm</label><input type="text" name="search" class="form-input" value="{{ request('search') }}" placeholder="Mã / Tên..." style="width:180px;"></div>
        <div class="form-group" style="margin:0;"><label class="form-label" style="font-size:12px;">Loại</label>
        <select name="category" class="form-select" style="width:150px;"><option value="">Tất cả</option>
        @foreach(\App\Models\Facility::CATEGORIES as $k=>$v)<option value="{{ $k }}" {{ request('category')==$k?'selected':'' }}>{{ $v }}</option>@endforeach
        </select></div>
        <div class="form-group" style="margin:0;"><label class="form-label" style="font-size:12px;">Trạng thái</label>
        <select name="status" class="form-select" style="width:130px;"><option value="">Tất cả</option>
        @foreach(\App\Models\Facility::STATUSES as $k=>$v)<option value="{{ $k }}" {{ request('status')==$k?'selected':'' }}>{{ $v }}</option>@endforeach
        </select></div>
        <button type="submit" class="btn btn-primary btn-sm"><i class="fa-solid fa-filter"></i> Lọc</button>
    </form>
</div>

<div class="card p-0" style="overflow:hidden;">
    <table class="data-table">
        <thead><tr><th>Mã</th><th>Tên</th><th>Loại</th><th>Vị trí</th><th>Sức chứa</th><th>Trạng thái</th><th style="text-align:right;">Thao tác</th></tr></thead>
        <tbody>
            @forelse($facilities as $f)
            <tr>
                <td style="font-weight:600;font-family:var(--font-mono);">{{ $f->code }}</td>
                <td style="font-weight:600;">{{ $f->name }}</td>
                <td>{{ $f->category_label }}</td>
                <td style="font-size:13px;">{{ $f->location ?? '—' }}</td>
                <td style="text-align:center;">{{ $f->capacity ?? '—' }}</td>
                <td>
                    @php $sc = match($f->status){ 'available'=>'status-active', 'in_use'=>'status-info', 'maintenance'=>'status-warning', default=>'status-danger' }; @endphp
                    <span class="status-badge {{ $sc }}">{{ $f->status_label }}</span>
                </td>
                <td style="text-align:right;">
                    <a href="{{ route('tchc-hssv.tchc.facilities.show', $f) }}" class="btn btn-sm btn-info"><i class="fa-solid fa-eye"></i></a>
                    <a href="{{ route('tchc-hssv.tchc.facilities.edit', $f) }}" class="btn btn-sm btn-primary"><i class="fa-solid fa-pen"></i></a>
                </td>
            </tr>
            @empty
            <tr><td colspan="7" class="empty-state"><div class="empty-icon">🏫</div><div class="empty-text">Chưa có dữ liệu</div></td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div style="margin-top:16px;display:flex;justify-content:center;">{{ $facilities->links() }}</div>
@endsection
