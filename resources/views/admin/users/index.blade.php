@extends('layouts.admin')
@section('title', 'Quản lý tài khoản')
@section('page-title', 'Quản lý tài khoản')

@section('breadcrumb')
    <a href="{{ route('dashboard') }}">Dashboard</a>
    <span class="separator">/</span>
    <span>Quản lý tài khoản</span>
@endsection

@section('content')
<div class="page-header d-flex justify-between align-center">
    <div>
        <h1 class="page-title">Quản lý tài khoản</h1>
        <p class="page-subtitle">Tạo, sửa, khóa/mở, reset mật khẩu, cấp quyền module (CORE-04)</p>
    </div>
    @can('users.create')
    <a href="{{ route('admin.users.create') }}" class="btn btn-primary"><i class="fa-solid fa-plus"></i> Tạo tài khoản</a>
    @endcan
</div>

{{-- Filters --}}
<div class="card" style="padding:16px;margin-bottom:20px;">
    <form method="GET" class="d-flex gap-4 align-center flex-wrap">
        <input type="text" name="search" class="form-input" style="max-width:280px;"
               placeholder="🔍 Tìm theo tên, username, email, mã CB..."
               value="{{ request('search') }}">
        <select name="status" class="form-select" style="max-width:160px;">
            <option value="">— Trạng thái —</option>
            <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Hoạt động</option>
            <option value="locked" {{ request('status') == 'locked' ? 'selected' : '' }}>Bị khóa</option>
            <option value="disabled" {{ request('status') == 'disabled' ? 'selected' : '' }}>Vô hiệu</option>
        </select>
        <select name="role" class="form-select" style="max-width:180px;">
            <option value="">— Vai trò —</option>
            @foreach($roles as $role)
            <option value="{{ $role->name }}" {{ request('role') == $role->name ? 'selected' : '' }}>{{ $role->name }}</option>
            @endforeach
        </select>
        <button type="submit" class="btn btn-primary btn-sm"><i class="fa-solid fa-filter"></i> Lọc</button>
        @if(request()->hasAny(['search','status','role']))
        <a href="{{ route('admin.users.index') }}" class="btn btn-secondary btn-sm"><i class="fa-solid fa-xmark"></i> Xóa bộ lọc</a>
        @endif
    </form>
</div>

{{-- User Table --}}
<div class="card p-0" style="overflow:hidden;">
    <div style="overflow-x:auto;">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Họ tên</th>
                    <th>Tên đăng nhập</th>
                    <th>Email</th>
                    <th>Mã CB</th>
                    <th>Vai trò</th>
                    <th>Module</th>
                    <th>Trạng thái</th>
                    <th>Đăng nhập gần nhất</th>
                    <th style="text-align:right;">Thao tác</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $user)
                <tr>
                    <td style="font-weight:600;">{{ $user->full_name }}</td>
                    <td style="font-family:var(--font-mono);font-size:13px;">{{ $user->username }}</td>
                    <td>{{ $user->email ?? '—' }}</td>
                    <td>{{ $user->staff_code ?? '—' }}</td>
                    <td>
                        @foreach($user->roles as $role)
                        <span class="status-badge status-active" style="margin:1px;">{{ $role->name }}</span>
                        @endforeach
                    </td>
                    <td>
                        @foreach($user->modules as $mod)
                        <span class="module-badge" style="margin:1px;">{{ $mod->name }}</span>
                        @endforeach
                        @if($user->modules->isEmpty()) <span class="text-muted">—</span> @endif
                    </td>
                    <td>
                        @if($user->status === 'active')
                            <span class="status-badge status-active">● Hoạt động</span>
                        @elseif($user->status === 'locked')
                            <span class="status-badge status-locked">● Bị khóa</span>
                        @else
                            <span class="status-badge status-disabled">● Vô hiệu</span>
                        @endif
                    </td>
                    <td style="font-size:12px;">{{ $user->last_login_at ? $user->last_login_at->format('d/m/Y H:i') : 'Chưa đăng nhập' }}</td>
                    <td style="text-align:right;">
                        <div class="d-flex gap-2 justify-end">
                            <a href="{{ route('admin.users.show', $user) }}" class="btn btn-sm btn-info" title="Xem"><i class="fa-solid fa-eye"></i></a>
                            @can('users.edit')
                            <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-sm btn-primary" title="Sửa"><i class="fa-solid fa-pen"></i></a>
                            @endcan
                            @can('users.lock')
                                @if($user->id !== auth()->id())
                                <form method="POST" action="{{ route('admin.users.toggle-status', $user) }}" style="display:inline;" onsubmit="return confirm('{{ $user->status === 'active' ? 'Khóa' : 'Mở khóa' }} tài khoản {{ $user->full_name }}?')">
                                    @csrf
                                    <button type="submit" class="btn btn-sm {{ $user->status === 'active' ? 'btn-danger' : 'btn-success' }}" title="{{ $user->status === 'active' ? 'Khóa' : 'Mở khóa' }}">
                                        <i class="fa-solid {{ $user->status === 'active' ? 'fa-lock' : 'fa-lock-open' }}"></i>
                                    </button>
                                </form>
                                @endif
                            @endcan
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="9" class="empty-state">
                        <div class="empty-icon">📭</div>
                        <div class="empty-text">Không tìm thấy tài khoản nào</div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- Pagination --}}
<div style="margin-top:16px;display:flex;justify-content:center;">
    {{ $users->links() }}
</div>
@endsection
