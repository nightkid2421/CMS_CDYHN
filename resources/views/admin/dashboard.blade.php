@extends('layouts.admin')

@section('title', 'Dashboard')

@section('page-title', 'Dashboard')

@section('breadcrumb')
    <span style="color:var(--text-muted);font-size:13px;"><i class="fa-regular fa-calendar"></i> Hôm nay: {{ now()->format('d/m/Y') }}</span>
@endsection

@section('content')
<div class="page-header">
    <h1 class="page-title">Xin chào, {{ $user->full_name }} 👋</h1>
    <p class="page-subtitle">Tổng quan hệ thống quản trị nội bộ — Trường Cao đẳng Y Hà Nội</p>
</div>

{{-- ============================================================ --}}
{{-- MODULE CARDS --}}
{{-- ============================================================ --}}
<div class="dashboard-grid" style="margin-bottom:24px;">
    @foreach($modules as $module)
    <div class="card stat-card" style="border-top:4px solid {{ $module->color ?? '#3498db' }};">
        <div class="stat-icon" style="background:{{ $module->color ?? '#3498db' }}15;">
            @switch($module->icon)
                @case('users') <i class="fa-solid fa-users" style="color:{{ $module->color ?? '#3498db' }};"></i> @break
                @case('book-open') <i class="fa-solid fa-book-open" style="color:{{ $module->color ?? '#3498db' }};"></i> @break
                @case('dollar-sign') <i class="fa-solid fa-dollar-sign" style="color:{{ $module->color ?? '#3498db' }};"></i> @break
                @case('user-plus') <i class="fa-solid fa-user-plus" style="color:{{ $module->color ?? '#3498db' }};"></i> @break
                @default <i class="fa-solid fa-folder" style="color:{{ $module->color ?? '#3498db' }};"></i>
            @endswitch
        </div>
        <div class="stat-value" style="font-size:18px;">{{ $module->name }}</div>
        <div class="stat-label">{{ $module->description }}</div>
        @if($module->groups->isNotEmpty())
        <div style="margin-top:8px;display:flex;flex-wrap:wrap;gap:6px;">
            @foreach($module->groups as $group)
                <span class="module-badge" style="background:{{ $module->color ?? '#3498db' }}12;color:{{ $module->color ?? '#3498db' }};">{{ $group->name }}</span>
            @endforeach
        </div>
        @endif
    </div>
    @endforeach
</div>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;">
    {{-- ============================================================ --}}
    {{-- PENDING ACTIONS --}}
    {{-- ============================================================ --}}
    <div class="card p-0">
        <div class="d-flex justify-between align-center" style="padding:18px 22px;border-bottom:var(--border);">
            <h3 style="font-size:15px;font-weight:700;margin:0;"><i class="fa-solid fa-bolt" style="color:var(--warning);"></i> Việc cần xử lý</h3>
            <span class="status-badge status-pending">{{ $pendingActions->count() }}</span>
        </div>
        <div style="max-height:380px;overflow-y:auto;">
            @forelse($pendingActions as $action)
            <div class="notif-item" style="padding:14px 22px;">
                <div class="notif-icon" style="background:rgba(243,156,18,0.12);">⚡</div>
                <div class="notif-content">
                    <div class="notif-title">{{ $action->notification->title }}</div>
                    <div class="notif-body">{{ Str::limit($action->notification->body, 80) }}</div>
                    <div class="notif-time">🕐 {{ $action->created_at->diffForHumans() }}</div>
                </div>
            </div>
            @empty
            <div class="empty-state">
                <div class="empty-icon">✅</div>
                <div class="empty-text">Không có việc cần xử lý</div>
            </div>
            @endforelse
        </div>
    </div>

    {{-- ============================================================ --}}
    {{-- RECENT NOTIFICATIONS --}}
    {{-- ============================================================ --}}
    <div class="card p-0">
        <div class="d-flex justify-between align-center" style="padding:18px 22px;border-bottom:var(--border);">
            <h3 style="font-size:15px;font-weight:700;margin:0;"><i class="fa-solid fa-bell" style="color:var(--primary);"></i> Thông báo gần đây</h3>
            <span class="status-badge" style="background:rgba(52,152,219,0.12);color:var(--primary);">{{ $unreadCount }} chưa đọc</span>
        </div>
        <div style="max-height:380px;overflow-y:auto;">
            @forelse($recentNotifications as $nr)
            @php
                $iconMap = ['action' => '⚡', 'update' => '🔄', 'warning' => '⚠️', 'info' => 'ℹ️'];
            @endphp
            <div class="notif-item" style="padding:14px 22px;">
                <div class="notif-icon">{{ $iconMap[$nr->notification->type] ?? 'ℹ️' }}</div>
                <div class="notif-content">
                    <div class="notif-title">{{ $nr->notification->title }}</div>
                    <div class="notif-time">🕐 {{ $nr->created_at->diffForHumans() }}</div>
                </div>
            </div>
            @empty
            <div class="empty-state">
                <div class="empty-icon">📭</div>
                <div class="empty-text">Chưa có thông báo nào</div>
            </div>
            @endforelse
        </div>
    </div>
</div>

{{-- ============================================================ --}}
{{-- RECENT ACTIVITY --}}
{{-- ============================================================ --}}
<div class="card mt-5">
    <h3 style="font-size:15px;font-weight:700;margin-bottom:16px;"><i class="fa-solid fa-clock-rotate-left" style="color:var(--primary);"></i> Hoạt động gần đây</h3>
    <div style="overflow-x:auto;">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Thời gian</th>
                    <th>Hành động</th>
                    <th>Mô tả</th>
                    <th>IP</th>
                </tr>
            </thead>
            <tbody>
                @forelse($recentActivity as $log)
                <tr>
                    <td style="white-space:nowrap;">{{ $log->created_at->format('d/m/Y H:i') }}</td>
                    <td><span class="status-badge status-active">{{ $log->action }}</span></td>
                    <td>{{ Str::limit($log->description, 60) }}</td>
                    <td style="font-family:var(--font-mono);font-size:12px;">{{ $log->ip_address }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="text-center" style="padding:24px;color:var(--text-muted);">Chưa có hoạt động nào</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
