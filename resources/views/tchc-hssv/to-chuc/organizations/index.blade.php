@extends('layouts.admin')
@section('title', 'Cơ cấu tổ chức')
@section('page-title', 'Cơ cấu tổ chức')

@section('breadcrumb')
    <a href="{{ route('dashboard') }}">Dashboard</a>
    <span class="separator">/</span>
    <span>TCHC-HSSV</span>
    <span class="separator">/</span>
    <span>Cơ cấu tổ chức</span>
@endsection

@section('content')
<div class="page-header d-flex justify-between align-center">
    <div>
        <h1 class="page-title">Cơ cấu tổ chức</h1>
        <p class="page-subtitle">Quản lý cơ cấu tổ chức trường — Khoa, Phòng, Bộ môn (TCHC-01)</p>
    </div>
    <a href="{{ route('tchc-hssv.tchc.organizations.create') }}" class="btn btn-primary">
        <i class="fa-solid fa-plus"></i> Thêm đơn vị
    </a>
</div>

{{-- Stats Cards --}}
<div class="d-flex gap-4 flex-wrap" style="margin-bottom:24px;">
    <div class="card" style="flex:1;min-width:200px;padding:20px;">
        <div style="font-size:13px;color:var(--text-muted);margin-bottom:4px;">Tổng đơn vị</div>
        <div style="font-size:28px;font-weight:700;color:var(--primary);">{{ $totalOrgs }}</div>
    </div>
    <div class="card" style="flex:1;min-width:200px;padding:20px;">
        <div style="font-size:13px;color:var(--text-muted);margin-bottom:4px;">Nhân sự đang làm</div>
        <div style="font-size:28px;font-weight:700;color:var(--success);">{{ $activeStaff }}</div>
    </div>
</div>

{{-- Organization Tree --}}
<div class="card" style="padding:24px;">
    <h3 style="margin-bottom:16px;font-size:16px;font-weight:600;color:var(--text-primary);">
        <i class="fa-solid fa-sitemap" style="margin-right:8px;color:var(--primary);"></i>
        Sơ đồ tổ chức
    </h3>

    @forelse($organizations as $org)
        @include('tchc-hssv.to-chuc.organizations._tree_node', ['org' => $org, 'level' => 0])
    @empty
        <div class="empty-state" style="padding:40px;text-align:center;">
            <div class="empty-icon">🏗️</div>
            <div class="empty-text">Chưa có đơn vị nào. Hãy thêm đơn vị đầu tiên!</div>
        </div>
    @endforelse
</div>
@endsection
