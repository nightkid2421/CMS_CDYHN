@extends('layouts.admin')
@section('title', 'Đơn từ sinh viên')
@section('page-title', 'Đơn từ SV')
@section('breadcrumb')
    <a href="{{ route('dashboard') }}">Dashboard</a><span class="separator">/</span><span>HSSV</span><span class="separator">/</span><span>Đơn từ</span>
@endsection
@section('content')
<div class="page-header d-flex justify-between align-center">
    <div><h1 class="page-title">Đơn từ sinh viên</h1><p class="page-subtitle">Đơn xin phép, đơn khiếu nại (HSSV-05)</p></div>
    <a href="{{ route('tchc-hssv.hssv.requests.create') }}" class="btn btn-primary"><i class="fa-solid fa-plus"></i> Tạo đơn mới</a>
</div>
<div class="card p-0" style="overflow:hidden;">
    <table class="data-table">
        <thead><tr><th>Mã đơn</th><th>Loại</th><th>Sinh viên</th><th>Ngày nộp</th><th>Trạng thái</th><th style="text-align:right;">Thao tác</th></tr></thead>
        <tbody>
            @forelse($requests as $r)
            <tr>
                <td style="font-family:var(--font-mono);font-size:13px;">{{ $r->request_code ?? '#'.$r->id }}</td>
                <td style="font-weight:600;">{{ $r->request_type_name }}</td>
                <td>{{ $r->student?->full_name ?? '—' }}</td>
                <td style="font-size:13px;">{{ $r->submitted_date?->format('d/m/Y') ?? '—' }}</td>
                <td><span class="status-badge {{ $r->status === 'da_duyet' ? 'status-active' : ($r->status === 'cho_duyet' ? 'status-warning' : ($r->status === 'tu_choi' ? 'status-danger' : '')) }}">{{ $r->status_label }}</span></td>
                <td style="text-align:right;">
                    <div class="d-flex gap-2 justify-end">
                        <a href="{{ route('tchc-hssv.hssv.requests.show', $r) }}" class="btn btn-sm btn-info"><i class="fa-solid fa-eye"></i></a>
                    </div>
                </td>
            </tr>
            @empty
            <tr><td colspan="6" class="empty-state"><div class="empty-icon">📝</div><div class="empty-text">Chưa có đơn từ nào</div></td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div style="margin-top:16px;display:flex;justify-content:center;">{{ $requests->links() }}</div>
@endsection
