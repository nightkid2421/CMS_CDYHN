@extends('layouts.admin')
@section('title', 'Hợp đồng lao động')
@section('page-title', 'Hợp đồng')
@section('breadcrumb')
    <a href="{{ route('dashboard') }}">Dashboard</a><span class="separator">/</span><span>TCHC</span><span class="separator">/</span><span>Hợp đồng</span>
@endsection
@section('content')
<div class="page-header d-flex justify-between align-center">
    <div><h1 class="page-title">Hợp đồng lao động</h1><p class="page-subtitle">Quản lý HĐLĐ, phụ lục (TCHC-05)</p></div>
    <a href="{{ route('tchc-hssv.tchc.contracts.create') }}" class="btn btn-primary"><i class="fa-solid fa-plus"></i> Thêm HĐ</a>
</div>
<div class="card" style="padding:16px;margin-bottom:20px;">
    <form method="GET" class="d-flex gap-4 align-center flex-wrap">
        <input type="text" name="search" class="form-input" style="max-width:200px;" placeholder="🔍 Tìm theo tên, số HĐ..." value="{{ request('search') }}">
        <select name="status" class="form-select" style="max-width:160px;"><option value="">— Trạng thái —</option>
            @foreach(['hieu_luc'=>'Hiệu lực','het_han'=>'Hết hạn','cham_dut'=>'Chấm dứt','du_thao'=>'Dự thảo'] as $v=>$l)<option value="{{ $v }}" {{ request('status')==$v?'selected':'' }}>{{ $l }}</option>@endforeach
        </select>
        <button type="submit" class="btn btn-primary btn-sm"><i class="fa-solid fa-filter"></i></button>
    </form>
</div>
<div class="card p-0" style="overflow:hidden;">
    <table class="data-table">
        <thead><tr><th>Số HĐ</th><th>Cán bộ</th><th>Loại HĐ</th><th>Từ ngày</th><th>Đến ngày</th><th>TT</th><th style="text-align:right;">Thao tác</th></tr></thead>
        <tbody>
            @forelse($contracts as $c)
            <tr>
                <td style="font-family:var(--font-mono);font-size:13px;font-weight:600;">{{ $c->contract_number }}</td>
                <td style="font-weight:600;">{{ $c->staff?->full_name ?? '—' }}</td>
                <td style="font-size:13px;">{{ $c->contract_type_name }}</td>
                <td style="font-size:13px;">{{ $c->start_date?->format('d/m/Y') }}</td>
                <td style="font-size:13px;">{{ $c->end_date?->format('d/m/Y') ?? 'Vô hạn' }}</td>
                <td><span class="status-badge {{ $c->status === 'hieu_luc' ? 'status-active' : ($c->status === 'het_han' ? 'status-warning' : ($c->status === 'cham_dut' ? 'status-danger' : '')) }}">{{ $c->status_label }}</span></td>
                <td style="text-align:right;">
                    <div class="d-flex gap-2 justify-end">
                        <a href="{{ route('tchc-hssv.tchc.contracts.index', $c) }}" class="btn btn-sm btn-info"><i class="fa-solid fa-eye"></i></a>
                        <a href="{{ route('tchc-hssv.tchc.contracts.edit', $c) }}" class="btn btn-sm btn-primary"><i class="fa-solid fa-pen"></i></a>
                    </div>
                </td>
            </tr>
            @empty
            <tr><td colspan="7" class="empty-state"><div class="empty-icon">📋</div><div class="empty-text">Chưa có hợp đồng nào</div></td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div style="margin-top:16px;display:flex;justify-content:center;">{{ $contracts->links() }}</div>
@endsection
