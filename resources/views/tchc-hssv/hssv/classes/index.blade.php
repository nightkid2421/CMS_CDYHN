@extends('layouts.admin')
@section('title', 'Quản lý Lớp học')
@section('page-title', 'Lớp học')
@section('breadcrumb')
    <a href="{{ route('dashboard') }}">Dashboard</a><span class="separator">/</span><span>TCHC-HSSV</span><span class="separator">/</span><span>Lớp học</span>
@endsection
@section('content')
<div class="page-header d-flex justify-between align-center">
    <div><h1 class="page-title">Quản lý Lớp học</h1><p class="page-subtitle">Danh sách các lớp theo khóa, khoa</p></div>
    <a href="{{ route('tchc-hssv.hssv.classes.create') }}" class="btn btn-primary"><i class="fa-solid fa-plus"></i> Tạo lớp mới</a>
</div>

<div class="card" style="padding:16px;margin-bottom:20px;">
    <form method="GET" class="d-flex gap-4 align-center flex-wrap">
        <input type="text" name="search" class="form-input" style="max-width:200px;" placeholder="🔍 Mã lớp, tên..." value="{{ request('search') }}">
        <select name="batch_id" class="form-select" style="max-width:200px;">
            <option value="">— Tất cả khóa —</option>
            @foreach($batches as $b)<option value="{{ $b->id }}" {{ request('batch_id') == $b->id ? 'selected' : '' }}>{{ $b->name }}</option>@endforeach
        </select>
        <select name="status" class="form-select" style="max-width:160px;">
            <option value="">— Trạng thái —</option>
            <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Đang hoạt động</option>
            <option value="graduated" {{ request('status') == 'graduated' ? 'selected' : '' }}>Đã TN</option>
            <option value="closed" {{ request('status') == 'closed' ? 'selected' : '' }}>Đã đóng</option>
        </select>
        <button type="submit" class="btn btn-primary btn-sm"><i class="fa-solid fa-filter"></i> Lọc</button>
        @if(request()->hasAny(['search','batch_id','status']))
        <a href="{{ route('tchc-hssv.hssv.classes.index') }}" class="btn btn-secondary btn-sm"><i class="fa-solid fa-xmark"></i> Xóa lọc</a>
        @endif
    </form>
</div>

<div class="card p-0" style="overflow:hidden;">
    <table class="data-table">
        <thead><tr><th>Mã</th><th>Tên lớp</th><th>Khóa</th><th>Khoa</th><th>GVCN</th><th style="text-align:center;">SV</th><th style="text-align:center;">Sức chứa</th><th>TT</th><th style="text-align:right;">Thao tác</th></tr></thead>
        <tbody>
            @forelse($classes as $c)
            <tr>
                <td style="font-family:var(--font-mono);font-size:13px;font-weight:600;">{{ $c->code }}</td>
                <td style="font-weight:600;"><a href="{{ route('tchc-hssv.hssv.classes.show', $c) }}" style="color:var(--primary);text-decoration:none;">{{ $c->display_name }}</a></td>
                <td style="font-size:13px;">{{ $c->batch?->code ?? '—' }}</td>
                <td style="font-size:13px;">{{ $c->organization?->name ?? '—' }}</td>
                <td style="font-size:13px;">{{ $c->homeroomTeacher?->full_name ?? '—' }}</td>
                <td style="text-align:center;font-weight:700;color:var(--primary);">{{ $c->student_count }}</td>
                <td style="text-align:center;font-size:13px;">
                    @if($c->capacity)
                        {{ $c->capacity }}
                        @if($c->occupancy_rate >= 90) <span style="color:var(--danger);">⚠️</span> @endif
                    @else — @endif
                </td>
                <td><span class="status-badge {{ $c->status_color }}">{{ $c->status_label }}</span></td>
                <td style="text-align:right;">
                    <div class="d-flex gap-2 justify-end">
                        <a href="{{ route('tchc-hssv.hssv.classes.show', $c) }}" class="btn btn-sm btn-info"><i class="fa-solid fa-eye"></i></a>
                        <a href="{{ route('tchc-hssv.hssv.classes.edit', $c) }}" class="btn btn-sm btn-primary"><i class="fa-solid fa-pen"></i></a>
                    </div>
                </td>
            </tr>
            @empty
            <tr><td colspan="9" class="empty-state"><div class="empty-icon">🏫</div><div class="empty-text">Chưa có lớp nào</div></td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div style="margin-top:16px;display:flex;justify-content:center;">{{ $classes->links() }}</div>
@endsection
