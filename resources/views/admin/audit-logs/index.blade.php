@extends('layouts.admin')
@section('title', 'Nhật ký hoạt động')
@section('page-title', 'Nhật ký hoạt động')

@section('breadcrumb')
    <a href="{{ route('dashboard') }}">Dashboard</a>
    <span class="separator">/</span>
    <span>Nhật ký hoạt động</span>
@endsection

@section('content')
<div class="page-header d-flex justify-between align-center">
    <div>
        <h1 class="page-title">Nhật ký hoạt động</h1>
        <p class="page-subtitle">Theo dõi mọi thay đổi trên hệ thống (CORE-08)</p>
    </div>
    <a href="{{ route('admin.audit-logs.export', request()->query()) }}" class="btn btn-outline-primary btn-sm">
        <i class="fa-solid fa-file-arrow-down"></i> Xuất CSV
    </a>
</div>

{{-- Filters --}}
<div class="card" style="padding:16px;margin-bottom:20px;">
    <form method="GET" class="d-flex gap-4 align-center flex-wrap">
        <select name="action" class="form-select" style="max-width:160px;">
            <option value="">— Hành động —</option>
            @foreach($actions as $action)
            <option value="{{ $action }}" {{ request('action') == $action ? 'selected' : '' }}>{{ $action }}</option>
            @endforeach
        </select>
        <select name="module" class="form-select" style="max-width:160px;">
            <option value="">— Module —</option>
            @foreach($modules as $module)
            <option value="{{ $module }}" {{ request('module') == $module ? 'selected' : '' }}>{{ $module }}</option>
            @endforeach
        </select>
        <input type="date" name="from" class="form-input" style="max-width:160px;" value="{{ request('from') }}" placeholder="Từ ngày">
        <input type="date" name="to" class="form-input" style="max-width:160px;" value="{{ request('to') }}" placeholder="Đến ngày">
        <button type="submit" class="btn btn-primary btn-sm"><i class="fa-solid fa-filter"></i> Lọc</button>
        @if(request()->hasAny(['action','module','from','to']))
        <a href="{{ route('admin.audit-logs.index') }}" class="btn btn-secondary btn-sm"><i class="fa-solid fa-xmark"></i> Xóa bộ lọc</a>
        @endif
    </form>
</div>

{{-- Log Table --}}
<div class="card p-0" style="overflow:hidden;">
    <div style="overflow-x:auto;">
        <table class="data-table">
            <thead>
                <tr>
                    <th style="width:160px;">Thời gian</th>
                    <th>Người dùng</th>
                    <th>Hành động</th>
                    <th>Module</th>
                    <th>Mô tả</th>
                    <th>IP</th>
                    <th style="text-align:right;">Chi tiết</th>
                </tr>
            </thead>
            <tbody>
                @forelse($logs as $log)
                <tr>
                    <td style="font-size:12px;font-family:var(--font-mono);">{{ $log->created_at->format('d/m/Y H:i:s') }}</td>
                    <td style="font-weight:600;">{{ $log->user_name ?? $log->user?->full_name ?? 'Hệ thống' }}</td>
                    <td>
                        @php
                            $isGreen = in_array($log->action, ['create','login']);
                            $isRed = in_array($log->action, ['delete','lock','login_failed','failed_login']);
                        @endphp
                        <span class="status-badge {{ $isGreen ? 'status-active' : ($isRed ? 'status-locked' : 'status-pending') }}">
                            {{ $log->action }}
                        </span>
                    </td>
                    <td><span class="module-badge">{{ $log->module ?? '—' }}</span></td>
                    <td style="max-width:300px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;" title="{{ $log->description }}">{{ $log->description ?? '—' }}</td>
                    <td style="font-size:12px;font-family:var(--font-mono);">{{ $log->ip_address ?? '—' }}</td>
                    <td style="text-align:right;">
                        @if($log->old_values || $log->new_values)
                        <a href="{{ route('admin.audit-logs.show', $log) }}" class="btn btn-sm btn-info"><i class="fa-solid fa-eye"></i></a>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="empty-state">
                        <div class="empty-icon">📝</div>
                        <div class="empty-text">Không có nhật ký nào</div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div style="margin-top:16px;display:flex;justify-content:center;">
    {{ $logs->links() }}
</div>
@endsection
