@extends('layouts.admin')

@section('title', 'Dashboard')

@section('page-title', 'Dashboard')

@section('breadcrumb')
    <span style="color:var(--text-muted);font-size:13px;"><i class="fa-regular fa-calendar"></i> Hôm nay: {{ now()->format('d/m/Y') }}</span>
@endsection

@section('content')
<div style="display:flex;flex-direction:column;gap:24px;">

    {{-- ============================================================ --}}
    {{-- STAT CARDS (Admin) --}}
    {{-- ============================================================ --}}
    @if(!empty($stats))
    <div class="dashboard-grid">
        <div class="card stat-card card-accent-primary">
            <div class="stat-icon" style="background:rgba(52,152,219,0.12);">
                <i class="fa-solid fa-users" style="color:var(--primary);"></i>
            </div>
            <div class="stat-value">{{ $stats['total_users'] }}</div>
            <div class="stat-label">Tổng tài khoản</div>
        </div>
        <div class="card stat-card card-accent-success">
            <div class="stat-icon" style="background:rgba(46,204,113,0.12);">
                <i class="fa-solid fa-user-check" style="color:var(--success);"></i>
            </div>
            <div class="stat-value">{{ $stats['active_users'] }}</div>
            <div class="stat-label">Đang hoạt động</div>
        </div>
        <div class="card stat-card" style="border-top:4px solid #9b59b6;">
            <div class="stat-icon" style="background:rgba(155,89,182,0.12);">
                <i class="fa-solid fa-cubes" style="color:#9b59b6;"></i>
            </div>
            <div class="stat-value">{{ $stats['total_modules'] }}</div>
            <div class="stat-label">Module hoạt động</div>
        </div>
        <div class="card stat-card card-accent-warning">
            <div class="stat-icon" style="background:rgba(243,156,18,0.12);">
                <i class="fa-solid fa-right-to-bracket" style="color:var(--warning);"></i>
            </div>
            <div class="stat-value">{{ $stats['today_logins'] }}</div>
            <div class="stat-label">Đăng nhập hôm nay</div>
        </div>
    </div>
    @endif

    {{-- ============================================================ --}}
    {{-- MODULE CARDS --}}
    {{-- ============================================================ --}}
    @if($modules->isNotEmpty())
    <div>
        <h3 class="section-title">Module của bạn</h3>
        <div class="dashboard-grid">
            @foreach($modules as $module)
            @php
                switch ($module->code) {
                    case 'KT_TC':
                        $moduleUrl = route('ke-toan.index');
                        break;
                    case 'TUYEN_SINH':
                        $moduleUrl = route('tuyen-sinh.index');
                        break;
                    case 'DAO_TAO':
                        $moduleUrl = route('dao-tao.dt.programs.index');
                        break;
                    case 'HSSV':
                        $moduleUrl = route('tchc-hssv.hssv.students.index');
                        break;
                    case 'TCHC':
                        $moduleUrl = route('tchc-hssv.tchc.staff.index');
                        break;
                    default:
                        $moduleUrl = '/' . $module->route_prefix;
                }
            @endphp
            <a href="{{ $moduleUrl }}" class="card stat-card" style="text-decoration:none;color:inherit;border-top:4px solid {{ $module->color ?? '#3498db' }};">
                <div class="d-flex align-center gap-4">
                    <div class="stat-icon" style="background:{{ $module->color ?? '#3498db' }}15;">
                        @switch($module->icon)
                            @case('users') <i class="fa-solid fa-users" style="color:{{ $module->color ?? '#3498db' }};"></i> @break
                            @case('book-open') <i class="fa-solid fa-book-open" style="color:{{ $module->color ?? '#3498db' }};"></i> @break
                            @case('dollar-sign') <i class="fa-solid fa-dollar-sign" style="color:{{ $module->color ?? '#3498db' }};"></i> @break
                            @case('user-plus') <i class="fa-solid fa-user-plus" style="color:{{ $module->color ?? '#3498db' }};"></i> @break
                            @case('building') <i class="fa-solid fa-building" style="color:{{ $module->color ?? '#3498db' }};"></i> @break
                            @case('graduation-cap') <i class="fa-solid fa-graduation-cap" style="color:{{ $module->color ?? '#3498db' }};"></i> @break
                            @default <i class="fa-solid fa-folder" style="color:{{ $module->color ?? '#3498db' }};"></i>
                        @endswitch
                    </div>
                    <div>
                        <div style="font-size:16px;font-weight:700;color:var(--text-primary);">{{ $module->name }}</div>
                        <div class="stat-label">{{ $module->description }}</div>
                    </div>
                </div>
                @if($module->groups->isNotEmpty())
                <div style="margin-top:12px;display:flex;flex-wrap:wrap;gap:6px;">
                    @foreach($module->groups as $group)
                    <span class="module-badge">{{ $group->name }}</span>
                    @endforeach
                </div>
                @endif
            </a>
            @endforeach
        </div>
    </div>
    @endif

    <div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;">
        {{-- ============================================================ --}}
        {{-- PENDING ACTIONS --}}
        {{-- ============================================================ --}}
        <div class="card p-0">
            <div class="d-flex justify-between align-center" style="padding:16px 22px;border-bottom:var(--border);">
                <h3 style="font-size:15px;font-weight:700;margin:0;"><i class="fa-solid fa-bolt" style="color:var(--warning);"></i> Việc cần xử lý</h3>
                <span class="status-badge status-pending">{{ $pendingActions->count() }}</span>
            </div>
            <div style="max-height:400px;overflow-y:auto;">
                @forelse($pendingActions as $item)
                <a href="{{ $item->notification->link ?? '#' }}" class="notif-item" style="text-decoration:none;color:inherit;padding:12px 22px;">
                    <div class="notif-icon" style="background:rgba(243,156,18,0.12);">⚡</div>
                    <div class="notif-content">
                        <div class="notif-title">{{ $item->notification->title }}</div>
                        <div class="notif-body">{{ Str::limit($item->notification->body, 80) }}</div>
                        <div class="notif-time">🕐 {{ $item->notification->created_at->diffForHumans() }}</div>
                    </div>
                </a>
                @empty
                <div class="empty-state">
                    <div class="empty-icon">✅</div>
                    <div class="empty-text">Không có việc cần xử lý</div>
                </div>
                @endforelse
            </div>
        </div>

        {{-- ============================================================ --}}
        {{-- RECENT ACTIVITY --}}
        {{-- ============================================================ --}}
        <div class="card p-0">
            <div style="padding:16px 22px;border-bottom:var(--border);">
                <h3 style="font-size:15px;font-weight:700;margin:0;"><i class="fa-solid fa-clock-rotate-left" style="color:var(--primary);"></i> Hoạt động gần đây</h3>
            </div>
            <div style="max-height:400px;overflow-y:auto;">
                @forelse($recentActivity as $log)
                <div style="padding:12px 22px;border-bottom:1px solid var(--border-light);display:flex;align-items:center;gap:12px;">
                    <div style="width:8px;height:8px;border-radius:50%;flex-shrink:0;background:{{ in_array($log->action, ['create','login']) ? 'var(--success)' : (in_array($log->action, ['delete','lock']) ? 'var(--danger)' : 'var(--primary)') }};"></div>
                    <div style="flex:1;min-width:0;">
                        <div style="font-size:13px;color:var(--text-primary);white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">{{ $log->description ?? $log->action }}</div>
                        <div style="font-size:12px;color:var(--text-muted);">{{ $log->created_at->diffForHumans() }}</div>
                    </div>
                </div>
                @empty
                <div class="empty-state">
                    <div class="empty-icon">📝</div>
                    <div class="empty-text">Chưa có hoạt động nào</div>
                </div>
                @endforelse
            </div>
        </div>
    </div>

</div>
@endsection
