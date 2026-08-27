@extends('layouts.admin')
@section('title', 'Học kỳ')
@section('page-title', 'Học kỳ')
@section('breadcrumb')<a href="{{ route('dashboard') }}">Dashboard</a><span class="separator">/</span><span>Đào tạo</span><span class="separator">/</span><span>Học kỳ</span>@endsection
@section('content')
<div class="page-header d-flex justify-between align-center">
    <div><h1 class="page-title">Quản lý học kỳ</h1></div>
    <a href="{{ route('dao-tao.dt.semesters.create') }}" class="btn btn-primary"><i class="fa-solid fa-plus"></i> Thêm HK</a>
</div>
<div class="card p-0" style="overflow:hidden;">
    <table class="data-table">
        <thead><tr><th>Mã</th><th>Tên</th><th>Năm học</th><th>Bắt đầu</th><th>Kết thúc</th><th>TT</th><th style="text-align:right;">Thao tác</th></tr></thead>
        <tbody>
            @forelse($semesters as $s)
            <tr>
                <td style="font-family:var(--font-mono);font-size:13px;">{{ $s->code }}</td>
                <td style="font-weight:600;">{{ $s->name }}</td>
                <td>{{ $s->academicYear?->code ?? '—' }}</td>
                <td style="font-size:13px;">{{ $s->start_date?->format('d/m/Y') ?? '—' }}</td>
                <td style="font-size:13px;">{{ $s->end_date?->format('d/m/Y') ?? '—' }}</td>
                <td><span class="status-badge {{ $s->status === 'active' ? 'status-active' : 'status-disabled' }}">{{ $s->status_label }}</span></td>
                <td style="text-align:right;"><a href="{{ route('dao-tao.dt.semesters.edit', $s) }}" class="btn btn-sm btn-primary"><i class="fa-solid fa-pen"></i></a></td>
            </tr>
            @empty
            <tr><td colspan="7" class="empty-state"><div class="empty-icon">📅</div><div class="empty-text">Chưa có học kỳ</div></td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div style="margin-top:16px;display:flex;justify-content:center;">{{ $semesters->links() }}</div>
@endsection
