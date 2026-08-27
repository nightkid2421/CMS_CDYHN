@extends('layouts.admin')
@section('title', 'Chương trình đào tạo')
@section('page-title', 'CTĐT')
@section('breadcrumb')
    <a href="{{ route('dashboard') }}">Dashboard</a><span class="separator">/</span><span>Đào tạo</span><span class="separator">/</span><span>Chương trình ĐT</span>
@endsection
@section('content')
<div class="page-header d-flex justify-between align-center">
    <div><h1 class="page-title">Chương trình đào tạo</h1><p class="page-subtitle">Quản lý CTĐT theo trình độ</p></div>
    <a href="{{ route('dao-tao.dt.programs.create') }}" class="btn btn-primary"><i class="fa-solid fa-plus"></i> Thêm CTĐT</a>
</div>
<div class="card" style="padding:16px;margin-bottom:20px;">
    <form method="GET" class="d-flex gap-4 align-center flex-wrap">
        <input type="text" name="search" class="form-input" style="max-width:240px;" placeholder="🔍 Tìm mã, tên CTĐT..." value="{{ request('search') }}">
        <select name="level" class="form-select" style="max-width:160px;"><option value="">— Trình độ —</option>
            @foreach(['cao_dang'=>'Cao đẳng','trung_cap'=>'Trung cấp','so_cap'=>'Sơ cấp','chung_chi'=>'Chứng chỉ'] as $v=>$l)<option value="{{ $v }}" {{ request('level')==$v?'selected':'' }}>{{ $l }}</option>@endforeach
        </select>
        <button type="submit" class="btn btn-primary btn-sm"><i class="fa-solid fa-filter"></i> Lọc</button>
    </form>
</div>
<div class="card p-0" style="overflow:hidden;">
    <table class="data-table">
        <thead><tr><th>Mã</th><th>Tên CTĐT</th><th>Trình độ</th><th>Thời gian</th><th style="text-align:center;">Tín chỉ</th><th style="text-align:center;">Môn học</th><th>Khoa</th><th>TT</th><th style="text-align:right;">Thao tác</th></tr></thead>
        <tbody>
            @forelse($programs as $p)
            <tr>
                <td style="font-family:var(--font-mono);font-size:13px;font-weight:600;">{{ $p->code }}</td>
                <td style="font-weight:600;">{{ $p->name }}</td>
                <td><span class="status-badge {{ $p->level === 'cao_dang' ? 'status-info' : ($p->level === 'trung_cap' ? 'status-warning' : '') }}">{{ $p->level_label }}</span></td>
                <td style="font-size:13px;">{{ $p->duration_label }}</td>
                <td style="text-align:center;font-weight:700;color:var(--primary);">{{ $p->total_credits }}</td>
                <td style="text-align:center;">{{ $p->subjects_count }}</td>
                <td style="font-size:13px;">{{ $p->organization?->name ?? '—' }}</td>
                <td><span class="status-badge {{ $p->status === 'active' ? 'status-active' : ($p->status === 'draft' ? 'status-warning' : 'status-disabled') }}">{{ $p->status === 'active' ? 'Hoạt động' : ($p->status === 'draft' ? 'Nháp' : 'Lưu trữ') }}</span></td>
                <td style="text-align:right;">
                    <div class="d-flex gap-2 justify-end">
                        <a href="{{ route('dao-tao.dt.programs.show', $p) }}" class="btn btn-sm btn-info"><i class="fa-solid fa-eye"></i></a>
                        <a href="{{ route('dao-tao.dt.programs.edit', $p) }}" class="btn btn-sm btn-primary"><i class="fa-solid fa-pen"></i></a>
                    </div>
                </td>
            </tr>
            @empty
            <tr><td colspan="9" class="empty-state"><div class="empty-icon">📚</div><div class="empty-text">Chưa có chương trình đào tạo nào</div></td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div style="margin-top:16px;display:flex;justify-content:center;">{{ $programs->links() }}</div>
@endsection
