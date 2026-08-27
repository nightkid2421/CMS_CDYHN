@extends('layouts.admin')
@section('title', $user->full_name)
@section('page-title', 'Chi tiết tài khoản')

@section('breadcrumb')
    <a href="{{ route('dashboard') }}">Dashboard</a>
    <span class="separator">/</span>
    <a href="{{ route('admin.users.index') }}">Tài khoản</a>
    <span class="separator">/</span>
    <span>{{ $user->full_name }}</span>
@endsection

@section('content')
<div class="page-header d-flex justify-between align-center">
    <div>
        <h1 class="page-title">{{ $user->full_name }}</h1>
        <p class="page-subtitle">@{{ $user->username }} · {{ $user->email ?? 'Chưa có email' }}</p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-primary btn-sm"><i class="fa-solid fa-pen"></i> Sửa</a>
        <a href="{{ route('admin.users.modules', $user) }}" class="btn btn-info btn-sm"><i class="fa-solid fa-cubes"></i> Cấp module</a>
        <form method="POST" action="{{ route('admin.users.reset-password', $user) }}" style="display:inline;" onsubmit="return confirm('Reset mật khẩu cho {{ $user->full_name }}?')">
            @csrf
            <button type="submit" class="btn btn-warning btn-sm"><i class="fa-solid fa-rotate-right"></i> Reset MK</button>
        </form>
    </div>
</div>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;">
    {{-- Thông tin cơ bản --}}
    <div class="card">
        <h3 class="section-title" style="margin-top:0;"><i class="fa-solid fa-id-card"></i> Thông tin tài khoản</h3>
        <table style="width:100%;">
            <tr><td class="text-muted" style="padding:8px 0;width:140px;">Username</td><td style="font-weight:600;font-family:var(--font-mono);">{{ $user->username }}</td></tr>
            <tr><td class="text-muted" style="padding:8px 0;">Mã CB</td><td>{{ $user->staff_code ?? '—' }}</td></tr>
            <tr><td class="text-muted" style="padding:8px 0;">Email</td><td>{{ $user->email ?? '—' }}</td></tr>
            <tr><td class="text-muted" style="padding:8px 0;">Điện thoại</td><td>{{ $user->phone ?? '—' }}</td></tr>
            <tr><td class="text-muted" style="padding:8px 0;">Trạng thái</td><td>
                @if($user->status === 'active')<span class="status-badge status-active">● Hoạt động</span>
                @elseif($user->status === 'locked')<span class="status-badge status-locked">● Bị khóa</span>
                @else<span class="status-badge status-disabled">● Vô hiệu</span>@endif
            </td></tr>
            <tr><td class="text-muted" style="padding:8px 0;">Hiệu lực</td><td>{{ $user->valid_from?->format('d/m/Y') ?? '—' }} → {{ $user->valid_until?->format('d/m/Y') ?? 'Không giới hạn' }}</td></tr>
            <tr><td class="text-muted" style="padding:8px 0;">Đăng nhập cuối</td><td>{{ $user->last_login_at?->format('d/m/Y H:i') ?? 'Chưa đăng nhập' }}</td></tr>
            <tr><td class="text-muted" style="padding:8px 0;">IP cuối</td><td style="font-family:var(--font-mono);font-size:12px;">{{ $user->last_login_ip ?? '—' }}</td></tr>
        </table>
    </div>

    {{-- Vai trò & Module --}}
    <div>
        <div class="card" style="margin-bottom:20px;">
            <h3 class="section-title" style="margin-top:0;"><i class="fa-solid fa-shield-halved"></i> Vai trò</h3>
            @foreach($user->roles as $role)
            <span class="status-badge status-active" style="margin:2px;">{{ $role->name }}</span>
            @endforeach
            @if($user->roles->isEmpty())<span class="text-muted">Chưa gán vai trò</span>@endif
        </div>

        <div class="card">
            <h3 class="section-title" style="margin-top:0;"><i class="fa-solid fa-cubes"></i> Module được truy cập</h3>
            @foreach($user->modules as $module)
            <div style="margin-bottom:12px;padding:10px;border-radius:8px;background:{{ $module->color ?? '#3498db' }}08;border:1px solid {{ $module->color ?? '#3498db' }}15;">
                <span style="font-weight:600;color:{{ $module->color ?? '#3498db' }};">{{ $module->name }}</span>
                @php $groups = $user->moduleGroups->where('module_id', $module->id); @endphp
                @if($groups->isNotEmpty())
                <div style="margin-top:6px;">
                    @foreach($groups as $g)
                    <span class="module-badge" style="margin:1px;">{{ $g->name }}</span>
                    @endforeach
                </div>
                @endif
            </div>
            @endforeach
            @if($user->modules->isEmpty())<span class="text-muted">Chưa gán module</span>@endif
        </div>
    </div>
</div>

{{-- Activity Log --}}
<div class="card mt-5">
    <h3 class="section-title" style="margin-top:0;"><i class="fa-solid fa-clock-rotate-left"></i> Hoạt động gần đây</h3>
    <div style="overflow-x:auto;">
        <table class="data-table">
            <thead><tr><th>Thời gian</th><th>Hành động</th><th>Mô tả</th><th>IP</th></tr></thead>
            <tbody>
                @forelse($recentActivity as $log)
                <tr>
                    <td style="white-space:nowrap;">{{ $log->created_at->format('d/m/Y H:i') }}</td>
                    <td><span class="status-badge status-active">{{ $log->action }}</span></td>
                    <td>{{ Str::limit($log->description, 60) }}</td>
                    <td style="font-family:var(--font-mono);font-size:12px;">{{ $log->ip_address }}</td>
                </tr>
                @empty
                <tr><td colspan="4" class="text-center" style="padding:24px;color:var(--text-muted);">Chưa có hoạt động</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
