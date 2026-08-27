@extends('layouts.admin')
@section('title', 'Văn bằng / Chứng chỉ')
@section('page-title', 'Văn bằng')
@section('breadcrumb')<a href="{{ route('dashboard') }}">Dashboard</a><span class="separator">/</span><span>Tốt nghiệp</span><span class="separator">/</span><span>Văn bằng</span>@endsection
@section('content')
<div class="page-header d-flex justify-between align-center">
    <div><h1 class="page-title">Sổ cấp văn bằng</h1><p class="page-subtitle">Quản lý VB/CC cấp cho SV</p></div>
    <div class="d-flex gap-2">
        <a href="{{ route('dao-tao.tn.diplomas.lookup') }}" class="btn btn-info"><i class="fa-solid fa-search"></i> Tra cứu</a>
        <a href="{{ route('dao-tao.tn.diplomas.create') }}" class="btn btn-primary"><i class="fa-solid fa-plus"></i> Cấp VB</a>
    </div>
</div>

<div class="d-flex gap-4 flex-wrap" style="margin-bottom:20px;">
    <div class="card" style="flex:1;min-width:100px;padding:12px;text-align:center;"><div style="font-size:11px;color:var(--text-muted);">Tổng VB</div><div style="font-size:24px;font-weight:700;">{{ $stats['total'] }}</div></div>
    <div class="card" style="flex:1;min-width:100px;padding:12px;text-align:center;"><div style="font-size:11px;color:var(--text-muted);">Đã nhận</div><div style="font-size:24px;font-weight:700;color:var(--success);">{{ $stats['da_nhan'] }}</div></div>
    <div class="card" style="flex:1;min-width:100px;padding:12px;text-align:center;"><div style="font-size:11px;color:var(--text-muted);">Chưa nhận</div><div style="font-size:24px;font-weight:700;color:var(--warning);">{{ $stats['chua_nhan'] }}</div></div>
</div>

<div class="card" style="padding:16px;margin-bottom:20px;">
    <form method="GET" class="d-flex gap-4 align-center flex-wrap">
        <input type="text" name="search" class="form-input" style="max-width:240px;" placeholder="🔍 Số hiệu, MSSV, tên SV..." value="{{ request('search') }}">
        <select name="status" class="form-select" style="max-width:140px;"><option value="">— TT —</option>@foreach(['da_cap'=>'Đã cấp','chua_nhan'=>'Chưa nhận','da_nhan'=>'Đã nhận','huy'=>'Đã hủy'] as $v=>$l)<option value="{{ $v }}" {{ request('status')==$v?'selected':'' }}>{{ $l }}</option>@endforeach</select>
        <button type="submit" class="btn btn-primary btn-sm"><i class="fa-solid fa-filter"></i></button>
    </form>
</div>

<div class="card p-0" style="overflow:hidden;">
    <table class="data-table">
        <thead><tr><th>Số hiệu</th><th>Số sổ</th><th>MSSV</th><th>Họ tên SV</th><th>CTĐT</th><th>XL</th><th>Ngày cấp</th><th>TT</th><th style="text-align:right;">Thao tác</th></tr></thead>
        <tbody>
            @forelse($diplomas as $d)
            <tr>
                <td style="font-family:var(--font-mono);font-weight:600;">{{ $d->diploma_number }}</td>
                <td style="font-size:12px;">{{ $d->diploma_book_number ?? '—' }}</td>
                <td style="font-family:var(--font-mono);font-size:13px;">{{ $d->student?->student_code }}</td>
                <td style="font-weight:600;">{{ $d->student?->full_name }}</td>
                <td style="font-size:12px;">{{ $d->training_program_name }}</td>
                <td><span class="status-badge status-info">{{ $d->classification_label }}</span></td>
                <td style="font-size:13px;">{{ $d->issued_date->format('d/m/Y') }}</td>
                <td><span class="status-badge {{ $d->status === 'da_nhan' ? 'status-active' : ($d->status === 'huy' ? 'status-danger' : 'status-warning') }}">{{ $d->status_label }}</span></td>
                <td style="text-align:right;"><a href="{{ route('dao-tao.tn.diplomas.show', $d) }}" class="btn btn-sm btn-info"><i class="fa-solid fa-eye"></i></a></td>
            </tr>
            @empty
            <tr><td colspan="9" class="empty-state"><div class="empty-icon">📜</div><div class="empty-text">Chưa có văn bằng nào</div></td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div style="margin-top:16px;display:flex;justify-content:center;">{{ $diplomas->links() }}</div>
@endsection
