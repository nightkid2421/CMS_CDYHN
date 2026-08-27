@extends('layouts.admin')
@section('title', 'CV đến: ' . Str::limit($documentIncoming->subject, 40))
@section('page-title', 'Chi tiết CV đến')
@section('breadcrumb')
    <a href="{{ route('dashboard') }}">Dashboard</a><span class="separator">/</span>
    <a href="{{ route('tchc-hssv.congvan.incoming.index') }}">Công văn đến</a><span class="separator">/</span><span>Chi tiết</span>
@endsection
@section('content')
<div class="page-header d-flex justify-between align-center">
    <div>
        <h1 class="page-title">{{ Str::limit($documentIncoming->subject, 60) }}</h1>
        <p class="page-subtitle">{{ $documentIncoming->reference_number ?? 'Không số' }} · <span class="status-badge {{ $documentIncoming->status === 'da_xu_ly' ? 'status-active' : ($documentIncoming->status === 'dang_xu_ly' ? 'status-warning' : 'status-danger') }}">{{ $documentIncoming->status_label }}</span></p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('tchc-hssv.congvan.incoming.edit', $documentIncoming) }}" class="btn btn-primary"><i class="fa-solid fa-pen"></i> Sửa</a>
        <a href="{{ route('tchc-hssv.congvan.incoming.index') }}" class="btn btn-secondary"><i class="fa-solid fa-arrow-left"></i> Quay lại</a>
    </div>
</div>
<div class="d-flex gap-4 flex-wrap">
    <div class="card" style="flex:2;min-width:400px;padding:24px;">
        <h3 style="font-size:15px;font-weight:600;margin-bottom:16px;"><i class="fa-solid fa-file-import" style="margin-right:8px;color:var(--primary);"></i> Thông tin</h3>
        <table style="width:100%;font-size:14px;">
            <tr><td style="padding:8px 0;color:var(--text-muted);width:140px;">Số CV gốc</td><td style="font-weight:600;font-family:var(--font-mono);">{{ $documentIncoming->reference_number ?? '—' }}</td></tr>
            <tr><td style="padding:8px 0;color:var(--text-muted);">Ngày ban hành</td><td>{{ $documentIncoming->issued_date?->format('d/m/Y') ?? '—' }}</td></tr>
            <tr><td style="padding:8px 0;color:var(--text-muted);">Ngày nhận</td><td style="font-weight:600;">{{ $documentIncoming->received_date->format('d/m/Y') }}</td></tr>
            <tr><td style="padding:8px 0;color:var(--text-muted);">Cơ quan gửi</td><td style="font-weight:600;">{{ $documentIncoming->sender }}</td></tr>
            <tr><td style="padding:8px 0;color:var(--text-muted);">Trích yếu</td><td>{{ $documentIncoming->subject }}</td></tr>
            <tr><td style="padding:8px 0;color:var(--text-muted);">Độ khẩn</td><td>@if($documentIncoming->urgency !== 'thuong')<span class="status-badge status-danger">{{ $documentIncoming->urgency_label }}</span>@else Thường @endif</td></tr>
            <tr><td style="padding:8px 0;color:var(--text-muted);">Phân loại</td><td>{{ $documentIncoming->category === 'chuyen_mon_dt' ? 'Chuyên môn ĐT' : 'Chung' }}</td></tr>
            <tr><td style="padding:8px 0;color:var(--text-muted);">Chuyển cho</td><td>{{ $documentIncoming->department?->name ?? '—' }}</td></tr>
            <tr><td style="padding:8px 0;color:var(--text-muted);">Người xử lý</td><td>{{ $documentIncoming->assignee?->name ?? '—' }}</td></tr>
            @if($documentIncoming->note)<tr><td style="padding:8px 0;color:var(--text-muted);">Ghi chú</td><td>{{ $documentIncoming->note }}</td></tr>@endif
        </table>
    </div>
    <div style="flex:1;min-width:280px;">
        <div class="card" style="padding:24px;margin-bottom:20px;">
            <h3 style="font-size:15px;font-weight:600;margin-bottom:12px;"><i class="fa-solid fa-paperclip" style="margin-right:8px;color:#FF9500;"></i> Tệp đính kèm</h3>
            @forelse($documentIncoming->attachments as $att)
            <div style="padding:6px 0;font-size:13px;border-bottom:1px solid var(--border);"><a href="{{ asset('storage/' . $att->stored_path) }}" target="_blank" style="color:var(--primary);">{{ $att->original_name }}</a></div>
            @empty
            <div style="text-align:center;color:var(--text-muted);font-size:13px;">Không có</div>
            @endforelse
        </div>
        <div class="card" style="padding:24px;">
            <h3 style="font-size:15px;font-weight:600;margin-bottom:12px;"><i class="fa-solid fa-clock" style="margin-right:8px;color:var(--text-muted);"></i> Thời gian</h3>
            <div style="font-size:13px;color:var(--text-muted);">Nhập: {{ $documentIncoming->created_at?->format('d/m/Y H:i') }}<br>Bởi: {{ $documentIncoming->creator?->name ?? '—' }}</div>
        </div>
    </div>
</div>
@endsection
