@extends('layouts.admin')
@section('title', 'Công văn đến')
@section('page-title', 'Công văn đến')
@section('breadcrumb')
    <a href="{{ route('dashboard') }}">Dashboard</a><span class="separator">/</span>
    <span>TCHC-HSSV</span><span class="separator">/</span><span>Công văn đến</span>
@endsection
@section('content')
<div class="page-header d-flex justify-between align-center">
    <div>
        <h1 class="page-title">Công văn đến</h1>
        <p class="page-subtitle">Quản lý tiếp nhận và xử lý công văn đến (CV-01)</p>
    </div>
    <a href="{{ route('tchc-hssv.congvan.incoming.create') }}" class="btn btn-primary"><i class="fa-solid fa-plus"></i> Tiếp nhận CV</a>
</div>

<div class="d-flex gap-4 flex-wrap" style="margin-bottom:20px;">
    <div class="card" style="flex:1;min-width:140px;padding:16px;">
        <div style="font-size:12px;color:var(--text-muted);">Tổng cộng</div>
        <div style="font-size:24px;font-weight:700;color:var(--primary);">{{ $stats['total'] }}</div>
    </div>
    <div class="card" style="flex:1;min-width:140px;padding:16px;">
        <div style="font-size:12px;color:var(--text-muted);">Chưa xử lý</div>
        <div style="font-size:24px;font-weight:700;color:var(--danger);">{{ $stats['chua_xu_ly'] }}</div>
    </div>
    <div class="card" style="flex:1;min-width:140px;padding:16px;">
        <div style="font-size:12px;color:var(--text-muted);">Đang xử lý</div>
        <div style="font-size:24px;font-weight:700;color:#FF9500;">{{ $stats['dang_xu_ly'] }}</div>
    </div>
</div>

<div class="card" style="padding:16px;margin-bottom:20px;">
    <form method="GET" class="d-flex gap-4 align-center flex-wrap">
        <input type="text" name="search" class="form-input" style="max-width:280px;" placeholder="🔍 Tìm trích yếu, số CV, cơ quan..." value="{{ request('search') }}">
        <select name="status" class="form-select" style="max-width:160px;">
            <option value="">— Trạng thái —</option>
            <option value="chua_xu_ly" {{ request('status')=='chua_xu_ly'?'selected':'' }}>Chưa xử lý</option>
            <option value="dang_xu_ly" {{ request('status')=='dang_xu_ly'?'selected':'' }}>Đang xử lý</option>
            <option value="da_xu_ly" {{ request('status')=='da_xu_ly'?'selected':'' }}>Đã xử lý</option>
        </select>
        <select name="urgency" class="form-select" style="max-width:140px;">
            <option value="">— Độ khẩn —</option>
            <option value="thuong" {{ request('urgency')=='thuong'?'selected':'' }}>Thường</option>
            <option value="khan" {{ request('urgency')=='khan'?'selected':'' }}>Khẩn</option>
            <option value="hoa_toc" {{ request('urgency')=='hoa_toc'?'selected':'' }}>Hỏa tốc</option>
        </select>
        <button type="submit" class="btn btn-primary btn-sm"><i class="fa-solid fa-filter"></i> Lọc</button>
    </form>
</div>

<div class="card p-0" style="overflow:hidden;">
    <div style="overflow-x:auto;">
        <table class="data-table">
            <thead><tr><th>Ngày nhận</th><th>Số CV</th><th>Cơ quan gửi</th><th>Trích yếu</th><th>Khẩn</th><th>Trạng thái</th><th style="text-align:right;">Thao tác</th></tr></thead>
            <tbody>
                @forelse($documents as $doc)
                <tr>
                    <td style="font-size:13px;">{{ $doc->received_date->format('d/m/Y') }}</td>
                    <td style="font-family:var(--font-mono);font-size:13px;">{{ $doc->reference_number ?? '—' }}</td>
                    <td>{{ $doc->sender }}</td>
                    <td style="max-width:300px;">{{ Str::limit($doc->subject, 60) }}</td>
                    <td>
                        @if($doc->urgency !== 'thuong')
                        <span class="status-badge status-danger">{{ $doc->urgency_label }}</span>
                        @else
                        <span style="font-size:13px;color:var(--text-muted);">Thường</span>
                        @endif
                    </td>
                    <td><span class="status-badge {{ $doc->status === 'da_xu_ly' ? 'status-active' : ($doc->status === 'dang_xu_ly' ? 'status-warning' : 'status-danger') }}">{{ $doc->status_label }}</span></td>
                    <td style="text-align:right;">
                        <div class="d-flex gap-2 justify-end">
                            <a href="{{ route('tchc-hssv.congvan.incoming.show', $doc) }}" class="btn btn-sm btn-info"><i class="fa-solid fa-eye"></i></a>
                            <a href="{{ route('tchc-hssv.congvan.incoming.edit', $doc) }}" class="btn btn-sm btn-primary"><i class="fa-solid fa-pen"></i></a>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="empty-state"><div class="empty-icon">📨</div><div class="empty-text">Chưa có công văn đến nào</div></td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
<div style="margin-top:16px;display:flex;justify-content:center;">{{ $documents->links() }}</div>
@endsection
