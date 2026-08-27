@extends('layouts.admin')
@section('title', 'Quản lý vai trò')
@section('page-title', 'Vai trò & Quyền')

@section('breadcrumb')
    <a href="{{ route('dashboard') }}">Dashboard</a>
    <span class="separator">/</span>
    <span>Vai trò & Quyền</span>
@endsection

@section('content')
<div class="page-header d-flex justify-between align-center">
    <div>
        <h1 class="page-title">Vai trò & Quyền</h1>
        <p class="page-subtitle">Quản lý vai trò và phân quyền chi tiết (CORE-05)</p>
    </div>
    <a href="{{ route('admin.roles.create') }}" class="btn btn-primary"><i class="fa-solid fa-plus"></i> Tạo vai trò</a>
</div>

<div style="display:grid;grid-template-columns:repeat(auto-fill, minmax(320px, 1fr));gap:16px;">
    @foreach($roles as $role)
    <div class="card" style="padding:20px;">
        <div style="display:flex;justify-content:space-between;align-items:flex-start;">
            <div>
                <h3 style="font-size:16px;font-weight:700;margin:0;color:var(--text-primary);">
                    <i class="fa-solid fa-shield-halved" style="color:var(--primary);margin-right:6px;"></i>
                    {{ $role->name }}
                    @if($role->name === 'super_admin')
                    <span style="font-size:11px;background:rgba(243,156,18,0.15);color:var(--warning);padding:2px 8px;border-radius:4px;margin-left:6px;">Hệ thống</span>
                    @endif
                </h3>
                <div style="display:flex;gap:16px;margin-top:10px;font-size:13px;color:var(--text-muted);">
                    <span><i class="fa-solid fa-key"></i> {{ $role->permissions_count }} quyền</span>
                    <span><i class="fa-solid fa-users"></i> {{ $role->users_count }} người dùng</span>
                </div>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('admin.roles.edit', $role) }}" class="btn btn-sm btn-primary"><i class="fa-solid fa-pen"></i></a>
                @if($role->name !== 'super_admin')
                <form method="POST" action="{{ route('admin.roles.destroy', $role) }}" onsubmit="return confirm('Xóa vai trò {{ $role->name }}?')">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-danger" {{ $role->users_count > 0 ? 'disabled title=Đang có người dùng sử dụng' : '' }}><i class="fa-solid fa-trash"></i></button>
                </form>
                @endif
            </div>
        </div>
    </div>
    @endforeach
</div>
@endsection
