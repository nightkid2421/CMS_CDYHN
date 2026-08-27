@extends('layouts.admin')
@section('title', 'Công văn đi')
@section('page-title', 'Công văn đi')
@section('breadcrumb')
    <a href="{{ route('dashboard') }}">Dashboard</a><span class="separator">/</span><span>TCHC-HSSV</span><span class="separator">/</span><span>Công văn đi</span>
@endsection
@section('content')
<div class="page-header d-flex justify-between align-center">
    <div><h1 class="page-title">Công văn đi</h1><p class="page-subtitle">Quản lý soạn thảo và gửi công văn đi (CV-02)</p></div>
    <a href="{{ route('tchc-hssv.congvan.outgoing.create') }}" class="btn btn-primary"><i class="fa-solid fa-plus"></i> Soạn CV mới</a>
</div>
<div class="d-flex gap-4 flex-wrap" style="margin-bottom:20px;">
    <div class="card" style="flex:1;min-width:140px;padding:16px;"><div style="font-size:12px;color:var(--text-muted);">Tổng cộng</div><div style="font-size:24px;font-weight:700;color:var(--primary);">{{ $stats['total'] }}</div></div>
    <div class="card" style="flex:1;min-width:140px;padding:16px;"><div style="font-size:12px;color:var(--text-muted);">Chờ duyệt</div><div style="font-size:24px;font-weight:700;color:#FF9500;">{{ $stats['cho_duyet'] }}</div></div>
    <div class="card" style="flex:1;min-width:140px;padding:16px;"><div style="font-size:12px;color:var(--text-muted);">Đã gửi</div><div style="font-size:24px;font-weight:700;color:var(--success);">{{ $stats['da_gui'] }}</div></div>
</div>
<div class="card" style="padding:16px;margin-bottom:20px;">
    <form method="GET" class="d-flex gap-4 align-center flex-wrap">
        <input type="text" name="search" class="form-input" style="max-width:280px;" placeholder="🔍 Tìm trích yếu, số CV, nơi nhận..." value="{{ request('search') }}">
        <select name="status" class="form-select" style="max-width:160px;"><option value="">— Trạng thái —</option>
            @foreach(['du_thao'=>'Dự thảo','cho_duyet'=>'Chờ duyệt','da_gui'=>'Đã gửi','huy'=>'Đã hủy'] as $v=>$l)<option value="{{ $v }}" {{ request('status')==$v?'selected':'' }}>{{ $l }}</option>@endforeach
        </select>
        <button type="submit" class="btn btn-primary btn-sm"><i class="fa-solid fa-filter"></i> Lọc</button>
    </form>
</div>
<div class="card p-0" style="overflow:hidden;">
    <div style="overflow-x:auto;">
        <table class="data-table">
            <thead><tr><th>Số CV</th><th>Ngày</th><th>Nơi nhận</th><th>Trích yếu</th><th>Khẩn</th><th>Người soạn</th><th>TT</th><th style="text-align:right;">Thao tác</th></tr></thead>
            <tbody>
                @forelse($documents as $doc)
                <tr>
                    <td style="font-family:var(--font-mono);font-size:13px;font-weight:600;">{{ $doc->document_number ?? '—' }}</td>
                    <td style="font-size:13px;">{{ $doc->issued_date?->format('d/m/Y') }}</td>
                    <td>{{ Str::limit($doc->recipient, 40) }}</td>
                    <td style="max-width:250px;">{{ Str::limit($doc->subject, 50) }}</td>
                    <td>@if($doc->urgency !== 'thuong')<span class="status-badge status-danger">{{ $doc->urgency_label }}</span>@else <span style="font-size:13px;color:var(--text-muted);">Thường</span>@endif</td>
                    <td style="font-size:13px;">{{ $doc->drafter?->name ?? '—' }}</td>
                    <td><span class="status-badge {{ $doc->status === 'da_gui' ? 'status-active' : ($doc->status === 'cho_duyet' ? 'status-warning' : ($doc->status === 'huy' ? 'status-danger' : '')) }}">{{ $doc->status_label }}</span></td>
                    <td style="text-align:right;">
                        <div class="d-flex gap-2 justify-end">
                            <a href="{{ route('tchc-hssv.congvan.outgoing.show', $doc) }}" class="btn btn-sm btn-info"><i class="fa-solid fa-eye"></i></a>
                            @if($doc->status !== 'da_gui')<a href="{{ route('tchc-hssv.congvan.outgoing.edit', $doc) }}" class="btn btn-sm btn-primary"><i class="fa-solid fa-pen"></i></a>@endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="8" class="empty-state"><div class="empty-icon">📤</div><div class="empty-text">Chưa có công văn đi nào</div></td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
<div style="margin-top:16px;display:flex;justify-content:center;">{{ $documents->links() }}</div>
@endsection
