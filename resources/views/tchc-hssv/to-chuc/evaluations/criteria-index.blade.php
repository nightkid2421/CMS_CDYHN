@extends('layouts.admin')
@section('title', 'Bộ tiêu chí đánh giá')
@section('content')
<div class="page-header d-flex justify-between align-center">
    <div><h1 class="page-title">Bộ tiêu chí đánh giá CB</h1><p class="page-subtitle">Trưởng phòng HC tạo và quản lý</p></div>
    <a href="{{ route('tchc-hssv.tchc.evaluations.criteria.create') }}" class="btn btn-primary"><i class="fa-solid fa-plus"></i> Tạo bộ tiêu chí</a>
</div>
<div class="card p-0" style="overflow:hidden;">
    <table class="data-table">
        <thead><tr><th>Tên</th><th>Năm</th><th>Tháng</th><th>Số TC</th><th>Tổng điểm</th><th>TT</th><th style="text-align:right;">Thao tác</th></tr></thead>
        <tbody>
            @forelse($sets as $s)
            <tr>
                <td style="font-weight:600;">{{ $s->name }}</td>
                <td>{{ $s->year }}</td>
                <td>{{ $s->month ?? 'Cả năm' }}</td>
                <td style="text-align:center;">{{ $s->criteria_count }}</td>
                <td style="font-weight:700;color:var(--primary);">{{ $s->total_max_score }}</td>
                <td><span class="status-badge {{ $s->is_active ? 'status-active' : 'status-disabled' }}">{{ $s->is_active ? 'Đang dùng' : 'Tắt' }}</span></td>
                <td style="text-align:right;">
                    <a href="{{ route('tchc-hssv.tchc.evaluations.criteria.edit', $s) }}" class="btn btn-sm btn-primary"><i class="fa-solid fa-pen"></i></a>
                </td>
            </tr>
            @empty
            <tr><td colspan="7" class="empty-state"><div class="empty-icon">📋</div><div class="empty-text">Chưa có bộ tiêu chí</div></td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div style="margin-top:16px;display:flex;justify-content:center;">{{ $sets->links() }}</div>
@endsection
