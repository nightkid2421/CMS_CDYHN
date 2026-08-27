@extends('layouts.admin')
@section('title', 'CV đi #' . ($documentOutgoing->document_number ?? $documentOutgoing->id))
@section('page-title', 'Chi tiết CV đi')
@section('breadcrumb')
    <a href="{{ route('dashboard') }}">Dashboard</a><span class="separator">/</span>
    <a href="{{ route('tchc-hssv.congvan.outgoing.index') }}">Công văn đi</a><span class="separator">/</span><span>#{{ $documentOutgoing->document_number }}</span>
@endsection
@section('content')
<div class="page-header d-flex justify-between align-center">
    <div>
        <h1 class="page-title">Công văn đi #{{ $documentOutgoing->document_number }}</h1>
        <p class="page-subtitle"><span class="status-badge {{ $documentOutgoing->status === 'da_gui' ? 'status-active' : ($documentOutgoing->status === 'cho_duyet' ? 'status-warning' : '') }}">{{ $documentOutgoing->status_label }}</span></p>
    </div>
    <div class="d-flex gap-2">
        @if($documentOutgoing->status === 'du_thao' || $documentOutgoing->status === 'cho_duyet')
        <a href="{{ route('tchc-hssv.congvan.outgoing.edit', $documentOutgoing) }}" class="btn btn-primary"><i class="fa-solid fa-pen"></i> Sửa</a>
        @endif
        @if($documentOutgoing->status === 'cho_duyet')
        <form method="POST" action="{{ route('tchc-hssv.congvan.outgoing.approve', $documentOutgoing) }}" style="display:inline;">@csrf
            <button type="submit" class="btn btn-success" onclick="return confirm('Duyệt công văn này?')"><i class="fa-solid fa-check-double"></i> Duyệt</button>
        </form>
        @endif
        <a href="{{ route('tchc-hssv.congvan.outgoing.index') }}" class="btn btn-secondary"><i class="fa-solid fa-arrow-left"></i> Quay lại</a>
    </div>
</div>
<div class="d-flex gap-4 flex-wrap">
    <div class="card" style="flex:2;min-width:400px;padding:24px;">
        <h3 style="font-size:15px;font-weight:600;margin-bottom:16px;"><i class="fa-solid fa-file-export" style="margin-right:8px;color:var(--primary);"></i> Thông tin công văn</h3>
        <table style="width:100%;font-size:14px;">
            <tr><td style="padding:8px 0;color:var(--text-muted);width:140px;">Số CV</td><td style="font-weight:700;font-family:var(--font-mono);font-size:16px;">{{ $documentOutgoing->document_number }}</td></tr>
            <tr><td style="padding:8px 0;color:var(--text-muted);">Ngày ban hành</td><td>{{ $documentOutgoing->issued_date?->format('d/m/Y') }}</td></tr>
            <tr><td style="padding:8px 0;color:var(--text-muted);">Nơi nhận</td><td style="font-weight:600;">{{ $documentOutgoing->recipient }}</td></tr>
            <tr><td style="padding:8px 0;color:var(--text-muted);">Trích yếu</td><td>{{ $documentOutgoing->subject }}</td></tr>
            <tr><td style="padding:8px 0;color:var(--text-muted);">Độ khẩn</td><td>@if($documentOutgoing->urgency !== 'thuong')<span class="status-badge status-danger">{{ $documentOutgoing->urgency_label }}</span>@else Thường @endif</td></tr>
            <tr><td style="padding:8px 0;color:var(--text-muted);">Phân loại</td><td>{{ $documentOutgoing->category === 'chuyen_mon_dt' ? 'Chuyên môn ĐT' : 'Chung' }}</td></tr>
            <tr><td style="padding:8px 0;color:var(--text-muted);">Đơn vị soạn</td><td>{{ $documentOutgoing->department?->name ?? '—' }}</td></tr>
            <tr><td style="padding:8px 0;color:var(--text-muted);">Người soạn</td><td>{{ $documentOutgoing->drafter?->name ?? '—' }}</td></tr>
            <tr><td style="padding:8px 0;color:var(--text-muted);">Người duyệt</td><td>{{ $documentOutgoing->approver?->name ?? '—' }}</td></tr>
        </table>
    </div>
    <div style="flex:1;min-width:280px;">
        <div class="card" style="padding:24px;margin-bottom:20px;">
            <h3 style="font-size:15px;font-weight:600;margin-bottom:12px;"><i class="fa-solid fa-paperclip" style="margin-right:8px;color:#FF9500;"></i> Tệp đính kèm</h3>
            @forelse($documentOutgoing->attachments as $att)
            <div style="padding:6px 0;font-size:13px;border-bottom:1px solid var(--border);"><a href="{{ asset('storage/' . $att->stored_path) }}" target="_blank" style="color:var(--primary);">{{ $att->original_name }}</a> <span style="color:var(--text-muted);">({{ number_format($att->file_size/1024,1) }} KB)</span></div>
            @empty
            <div style="text-align:center;color:var(--text-muted);font-size:13px;">Không có tệp đính kèm</div>
            @endforelse
        </div>
        <div class="card" style="padding:24px;">
            <h3 style="font-size:15px;font-weight:600;margin-bottom:12px;"><i class="fa-solid fa-clock" style="margin-right:8px;color:var(--text-muted);"></i> Lịch sử</h3>
            <div style="font-size:13px;color:var(--text-muted);">Tạo: {{ $documentOutgoing->created_at?->format('d/m/Y H:i') }}<br>Bởi: {{ $documentOutgoing->creator?->name ?? '—' }}</div>
        </div>
    </div>
</div>
@endsection
