@extends('layouts.admin')
@section('title', 'Bổ nhiệm / Điều chuyển')
@section('page-title', 'Bổ nhiệm')
@section('breadcrumb')
    <a href="{{ route('dashboard') }}">Dashboard</a><span class="separator">/</span><span>TCHC</span><span class="separator">/</span><span>Bổ nhiệm</span>
@endsection
@section('content')
<div class="page-header d-flex justify-between align-center">
    <div><h1 class="page-title">Bổ nhiệm / Điều chuyển</h1><p class="page-subtitle">Lịch sử bổ nhiệm, thuyên chuyển cán bộ (TCHC-06)</p></div>
    <a href="{{ route('tchc-hssv.tchc.assignments.create') }}" class="btn btn-primary"><i class="fa-solid fa-plus"></i> Thêm mới</a>
</div>
<div class="card p-0" style="overflow:hidden;">
    <table class="data-table">
        <thead><tr><th>Cán bộ</th><th>Loại</th><th>Từ đơn vị</th><th>Đến đơn vị</th><th>Chức vụ mới</th><th>Ngày QĐ</th><th>Số QĐ</th><th style="text-align:right;">Thao tác</th></tr></thead>
        <tbody>
            @forelse($assignments as $a)
            <tr>
                <td style="font-weight:600;">{{ $a->staff?->full_name }}</td>
                <td>{{ $a->assignment_type_name }}</td>
                <td style="font-size:13px;">{{ $a->fromOrganization?->name ?? '—' }}</td>
                <td style="font-size:13px;">{{ $a->toOrganization?->name ?? '—' }}</td>
                <td style="font-size:13px;font-weight:600;">{{ $a->newPosition?->name ?? '—' }}</td>
                <td style="font-size:13px;">{{ $a->decision_date?->format('d/m/Y') }}</td>
                <td style="font-family:var(--font-mono);font-size:12px;">{{ $a->decision_number ?? '—' }}</td>
                <td style="text-align:right;"><a href="{{ route('tchc-hssv.tchc.assignments.index', $a) }}" class="btn btn-sm btn-info"><i class="fa-solid fa-eye"></i></a></td>
            </tr>
            @empty
            <tr><td colspan="8" class="empty-state"><div class="empty-icon">🔄</div><div class="empty-text">Chưa có bổ nhiệm/điều chuyển</div></td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div style="margin-top:16px;display:flex;justify-content:center;">{{ $assignments->links() }}</div>
@endsection
