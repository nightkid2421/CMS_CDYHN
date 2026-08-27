@extends('layouts.admin')
@section('title', 'Quản lý điểm')
@section('page-title', 'Điểm')
@section('breadcrumb')<a href="{{ route('dashboard') }}">Dashboard</a><span class="separator">/</span><span>Đào tạo</span><span class="separator">/</span><span>Điểm</span>@endsection
@section('content')
<div class="page-header d-flex justify-between align-center">
    <div><h1 class="page-title">Quản lý điểm</h1><p class="page-subtitle">Chọn lớp để xem và nhập điểm sinh viên</p></div>
</div>

<div class="card" style="padding:16px;margin-bottom:20px;">
    <form method="GET" class="d-flex gap-4 align-center flex-wrap">
        <input type="text" name="search" class="form-input" style="max-width:200px;" placeholder="🔍 Tìm lớp..." value="{{ request('search') }}">
        <select name="batch_id" class="form-select" style="max-width:200px;">
            <option value="">— Tất cả khóa —</option>
            @foreach($batches as $b)<option value="{{ $b->id }}" {{ request('batch_id')==$b->id?'selected':'' }}>{{ $b->name }}</option>@endforeach
        </select>
        <button type="submit" class="btn btn-primary btn-sm"><i class="fa-solid fa-filter"></i> Lọc</button>
    </form>
</div>

<div class="card p-0" style="overflow:hidden;">
    <table class="data-table">
        <thead>
            <tr>
                <th>Mã lớp</th>
                <th>Tên lớp</th>
                <th>Khóa</th>
                <th>Khoa</th>
                <th>GVCN</th>
                <th style="text-align:center;">Sĩ số</th>
                <th style="text-align:right;">Thao tác</th>
            </tr>
        </thead>
        <tbody>
            @forelse($classes as $class)
            <tr>
                <td style="font-family:var(--font-mono);font-size:13px;font-weight:600;">{{ $class->code }}</td>
                <td>
                    <div style="font-weight:600;">{{ $class->name }}</div>
                    @if($class->groups->count() > 0)
                    <div style="font-size:11px;color:var(--text-muted);margin-top:2px;">
                        {{ $class->groups->count() }} nhóm: {{ $class->groups->pluck('class_group')->join(', ') }}
                    </div>
                    @endif
                </td>
                <td style="font-size:13px;">{{ $class->batch?->name ?? '—' }}</td>
                <td style="font-size:13px;">{{ $class->organization?->name ?? '—' }}</td>
                <td style="font-size:13px;">{{ $class->homeroomTeacher?->full_name ?? '—' }}</td>
                <td style="text-align:center;">
                    <span style="font-size:16px;font-weight:700;color:var(--primary);">{{ $class->students_count }}</span>
                </td>
                <td style="text-align:right;">
                    <a href="{{ route('dao-tao.dt.grades.class-overview', $class) }}" class="btn btn-sm btn-primary">
                        <i class="fa-solid fa-table-list"></i> Xem điểm
                    </a>
                </td>
            </tr>
            @empty
            <tr><td colspan="7" class="empty-state"><div class="empty-icon">📋</div><div class="empty-text">Chưa có lớp nào. Vui lòng tạo lớp tại <a href="{{ route('tchc-hssv.hssv.classes.index') }}">Module HSSV</a></div></td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div style="margin-top:16px;display:flex;justify-content:center;">{{ $classes->links() }}</div>
@endsection
