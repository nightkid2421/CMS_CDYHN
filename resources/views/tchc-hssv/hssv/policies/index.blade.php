@extends('layouts.admin')
@section('title', 'Đối tượng chính sách')
@section('page-title', 'ĐTCS')
@section('breadcrumb')
    <a href="{{ route('dashboard') }}">Dashboard</a><span class="separator">/</span><span>HSSV</span><span class="separator">/</span><span>Đối tượng CS</span>
@endsection
@section('content')
<div class="page-header d-flex justify-between align-center">
    <div><h1 class="page-title">Đối tượng chính sách</h1><p class="page-subtitle">SV diện chính sách, miễn giảm, học bổng (HSSV-08)</p></div>
    <a href="{{ route('tchc-hssv.hssv.policies.create') }}" class="btn btn-primary"><i class="fa-solid fa-plus"></i> Thêm mới</a>
</div>
<div class="card p-0" style="overflow:hidden;">
    <table class="data-table">
        <thead><tr><th>Sinh viên</th><th>Loại chính sách</th><th>Mức hưởng</th><th>Từ ngày</th><th>Đến ngày</th><th>TT</th><th style="text-align:right;">Thao tác</th></tr></thead>
        <tbody>
            @forelse($policies as $p)
            <tr>
                <td style="font-weight:600;">{{ $p->student?->full_name }}</td>
                <td>{{ $p->policy_type_name }}</td>
                <td style="font-weight:600;color:var(--primary);">{{ $p->benefit_level ?? '—' }}</td>
                <td style="font-size:13px;">{{ $p->start_date?->format('d/m/Y') ?? '—' }}</td>
                <td style="font-size:13px;">{{ $p->end_date?->format('d/m/Y') ?? 'Vô hạn' }}</td>
                <td><span class="status-badge {{ $p->status === 'active' ? 'status-active' : 'status-disabled' }}">{{ $p->status === 'active' ? 'Đang hưởng' : 'Hết hạn' }}</span></td>
                <td style="text-align:right;"><a href="{{ route('tchc-hssv.hssv.policies.edit', $p) }}" class="btn btn-sm btn-primary"><i class="fa-solid fa-pen"></i></a></td>
            </tr>
            @empty
            <tr><td colspan="7" class="empty-state"><div class="empty-icon">🏛️</div><div class="empty-text">Chưa có đối tượng chính sách</div></td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div style="margin-top:16px;display:flex;justify-content:center;">{{ $policies->links() }}</div>
@endsection
