@extends('layouts.admin')
@section('title', 'Chi tiết nhật ký')
@section('page-title', 'Chi tiết nhật ký')

@section('breadcrumb')
    <a href="{{ route('dashboard') }}">Dashboard</a>
    <span class="separator">/</span>
    <a href="{{ route('admin.audit-logs.index') }}">Nhật ký</a>
    <span class="separator">/</span>
    <span>Chi tiết #{{ $log->id }}</span>
@endsection

@section('content')
<div style="max-width:800px;">
    <div class="card" style="margin-bottom:20px;">
        <h3 class="section-title" style="margin-top:0;"><i class="fa-solid fa-info-circle"></i> Thông tin</h3>
        <div style="display:grid;grid-template-columns:150px 1fr;gap:12px;font-size:14px;">
            <span class="text-muted fw-600">Thời gian</span>
            <span style="font-family:var(--font-mono);">{{ $log->created_at->format('d/m/Y H:i:s') }}</span>

            <span class="text-muted fw-600">Người dùng</span>
            <span style="font-weight:600;">{{ $log->user_name ?? $log->user?->full_name ?? 'Hệ thống' }}</span>

            <span class="text-muted fw-600">Hành động</span>
            <span><span class="status-badge status-active">{{ $log->action }}</span></span>

            <span class="text-muted fw-600">Module</span>
            <span><span class="module-badge">{{ $log->module ?? '—' }}</span></span>

            <span class="text-muted fw-600">Đối tượng</span>
            <span>{{ $log->entity_type ?? '—' }} #{{ $log->entity_id ?? '—' }}</span>

            <span class="text-muted fw-600">Mô tả</span>
            <span>{{ $log->description ?? '—' }}</span>

            <span class="text-muted fw-600">IP</span>
            <span style="font-family:var(--font-mono);">{{ $log->ip_address ?? '—' }}</span>

            <span class="text-muted fw-600">URL</span>
            <span style="font-size:12px;word-break:break-all;">{{ $log->url ?? '—' }}</span>
        </div>
    </div>

    @if($log->old_values || $log->new_values)
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">
        @if($log->old_values)
        <div class="card">
            <h3 style="font-size:14px;font-weight:700;margin:0 0 12px;color:var(--danger);"><i class="fa-solid fa-arrow-left"></i> Giá trị trước</h3>
            <pre style="font-family:var(--font-mono);font-size:12px;background:var(--bg-body);padding:12px;border-radius:8px;overflow-x:auto;white-space:pre-wrap;border:var(--border);">{{ json_encode($log->old_values, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
        </div>
        @endif
        @if($log->new_values)
        <div class="card">
            <h3 style="font-size:14px;font-weight:700;margin:0 0 12px;color:var(--success);"><i class="fa-solid fa-arrow-right"></i> Giá trị sau</h3>
            <pre style="font-family:var(--font-mono);font-size:12px;background:var(--bg-body);padding:12px;border-radius:8px;overflow-x:auto;white-space:pre-wrap;border:var(--border);">{{ json_encode($log->new_values, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
        </div>
        @endif
    </div>
    @endif

    <div style="margin-top:20px;">
        <a href="{{ route('admin.audit-logs.index') }}" class="btn btn-secondary"><i class="fa-solid fa-arrow-left"></i> Quay lại</a>
    </div>
</div>
@endsection
