@extends('layouts.admin')
@section('title', $organization->name)
@section('page-title', 'Chi tiết đơn vị')

@section('breadcrumb')
    <a href="{{ route('dashboard') }}">Dashboard</a>
    <span class="separator">/</span>
    <a href="{{ route('tchc-hssv.tchc.organizations.index') }}">Cơ cấu tổ chức</a>
    <span class="separator">/</span>
    <span>{{ $organization->name }}</span>
@endsection

@section('content')
<div class="page-header d-flex justify-between align-center">
    <div>
        <h1 class="page-title">{{ $organization->name }}</h1>
        <p class="page-subtitle">{{ $organization->code }} · {{ $organization->type_label }} · {{ $organization->status === 'active' ? '✅ Hoạt động' : '⛔ Ngừng' }}</p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('tchc-hssv.tchc.organizations.edit', $organization) }}" class="btn btn-primary"><i class="fa-solid fa-pen"></i> Sửa</a>
        <a href="{{ route('tchc-hssv.tchc.organizations.index') }}" class="btn btn-secondary"><i class="fa-solid fa-arrow-left"></i> Quay lại</a>
    </div>
</div>

<div class="d-flex gap-4 flex-wrap">
    {{-- Thông tin --}}
    <div class="card" style="flex:1;min-width:300px;padding:24px;">
        <h3 style="font-size:15px;font-weight:600;margin-bottom:16px;color:var(--text-primary);">
            <i class="fa-solid fa-building" style="margin-right:8px;color:var(--primary);"></i> Thông tin đơn vị
        </h3>
        <table style="width:100%;font-size:14px;">
            <tr><td style="padding:6px 0;color:var(--text-muted);width:130px;">Mã</td><td style="font-weight:600;font-family:var(--font-mono);">{{ $organization->code }}</td></tr>
            <tr><td style="padding:6px 0;color:var(--text-muted);">Tên</td><td style="font-weight:600;">{{ $organization->name }}</td></tr>
            <tr><td style="padding:6px 0;color:var(--text-muted);">Loại</td><td>{{ $organization->type_label }}</td></tr>
            <tr><td style="padding:6px 0;color:var(--text-muted);">Đơn vị cha</td><td>{{ $organization->parent?->name ?? '— Gốc —' }}</td></tr>
            <tr><td style="padding:6px 0;color:var(--text-muted);">Người đứng đầu</td><td>{{ $organization->head?->full_name ?? '— Chưa chỉ định —' }}</td></tr>
            <tr><td style="padding:6px 0;color:var(--text-muted);">SĐT</td><td>{{ $organization->phone ?? '—' }}</td></tr>
            <tr><td style="padding:6px 0;color:var(--text-muted);">Email</td><td>{{ $organization->email ?? '—' }}</td></tr>
        </table>

        @if($organization->children->isNotEmpty())
        <h4 style="font-size:14px;font-weight:600;margin-top:20px;margin-bottom:8px;">Đơn vị con ({{ $organization->children->count() }})</h4>
        @foreach($organization->children as $child)
        <a href="{{ route('tchc-hssv.tchc.organizations.show', $child) }}" style="display:block;padding:8px 12px;background:var(--glass-bg-hover,#f8f9fa);border-radius:6px;margin-bottom:4px;text-decoration:none;color:var(--text-primary);">
            {{ $child->name }} <span style="font-size:12px;color:var(--text-muted);">{{ $child->type_label }}</span>
        </a>
        @endforeach
        @endif
    </div>

    {{-- Danh sách nhân sự --}}
    <div class="card" style="flex:2;min-width:400px;padding:24px;">
        <div class="d-flex justify-between align-center" style="margin-bottom:16px;">
            <h3 style="font-size:15px;font-weight:600;color:var(--text-primary);">
                <i class="fa-solid fa-users" style="margin-right:8px;color:var(--success);"></i>
                Nhân sự ({{ $organization->staff->count() }})
            </h3>
            <a href="{{ route('tchc-hssv.tchc.staff.create', ['organization_id' => $organization->id]) }}" class="btn btn-sm btn-primary">
                <i class="fa-solid fa-plus"></i> Thêm cán bộ
            </a>
        </div>

        @if($organization->staff->isNotEmpty())
        <table class="data-table">
            <thead>
                <tr><th>Mã CB</th><th>Họ tên</th><th>Chức vụ</th><th>Loại</th><th></th></tr>
            </thead>
            <tbody>
                @foreach($organization->staff as $s)
                <tr>
                    <td style="font-family:var(--font-mono);font-size:13px;">{{ $s->staff_code }}</td>
                    <td style="font-weight:600;">{{ $s->full_name }}</td>
                    <td>{{ $s->position?->name ?? '—' }}</td>
                    <td><span class="status-badge status-active">{{ $s->staff_type_label }}</span></td>
                    <td style="text-align:right;">
                        <a href="{{ route('tchc-hssv.tchc.staff.show', $s) }}" class="btn btn-sm btn-info"><i class="fa-solid fa-eye"></i></a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @else
        <div style="text-align:center;color:var(--text-muted);padding:24px;">Chưa có nhân sự trong đơn vị này</div>
        @endif
    </div>
</div>
@endsection
