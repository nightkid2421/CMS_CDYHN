@extends('layouts.admin')
@section('title', 'Quản lý Khóa học')
@section('page-title', 'Khóa học')
@section('breadcrumb')
    <a href="{{ route('dashboard') }}">Dashboard</a><span class="separator">/</span>
    <span>TCHC-HSSV</span><span class="separator">/</span><span>Khóa học</span>
@endsection
@section('content')
<div class="page-header d-flex justify-between align-center">
    <div><h1 class="page-title">Quản lý Khóa học</h1><p class="page-subtitle">Các khóa tuyển sinh theo năm</p></div>
    <a href="{{ route('tchc-hssv.hssv.batches.create') }}" class="btn btn-primary"><i class="fa-solid fa-plus"></i> Thêm Khóa</a>
</div>

<div class="card" style="padding:16px;margin-bottom:20px;">
    <form method="GET" class="d-flex gap-4 align-center">
        <select name="status" class="form-select" style="max-width:180px;">
            <option value="">— Tất cả trạng thái —</option>
            @foreach(['dang_tuyen' => 'Đang tuyển', 'dang_hoc' => 'Đang học', 'da_tot_nghiep' => 'Đã tốt nghiệp', 'dong' => 'Đã đóng'] as $v => $l)
            <option value="{{ $v }}" {{ request('status') == $v ? 'selected' : '' }}>{{ $l }}</option>
            @endforeach
        </select>
        <button type="submit" class="btn btn-primary btn-sm"><i class="fa-solid fa-filter"></i> Lọc</button>
    </form>
</div>

<div class="card p-0" style="overflow:hidden;">
    <table class="data-table">
        <thead><tr><th>Mã</th><th>Tên khóa</th><th>Năm học</th><th>Thời gian ĐT</th><th>Số lớp</th><th>Số SV</th><th>Trạng thái</th><th style="text-align:right;">Thao tác</th></tr></thead>
        <tbody>
            @forelse($batches as $b)
            <tr>
                <td style="font-family:var(--font-mono);font-weight:600;">{{ $b->code }}</td>
                <td style="font-weight:600;"><a href="{{ route('tchc-hssv.hssv.batches.show', $b) }}" style="color:var(--primary);text-decoration:none;">{{ $b->name }}</a></td>
                <td>{{ $b->start_year }} — {{ $b->end_year ?? '?' }}</td>
                <td>{{ $b->duration_years }} năm</td>
                <td style="text-align:center;">{{ $b->classes_count }}</td>
                <td style="text-align:center;font-weight:600;">{{ $b->students_count }}</td>
                <td><span class="status-badge {{ $b->status_color }}">{{ $b->status_label }}</span></td>
                <td style="text-align:right;">
                    <div class="d-flex gap-2 justify-end">
                        <a href="{{ route('tchc-hssv.hssv.batches.show', $b) }}" class="btn btn-sm btn-info"><i class="fa-solid fa-eye"></i></a>
                        <a href="{{ route('tchc-hssv.hssv.batches.edit', $b) }}" class="btn btn-sm btn-primary"><i class="fa-solid fa-pen"></i></a>
                    </div>
                </td>
            </tr>
            @empty
            <tr><td colspan="8" class="empty-state"><div class="empty-icon">📅</div><div class="empty-text">Chưa có khóa học nào</div></td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div style="margin-top:16px;display:flex;justify-content:center;">{{ $batches->links() }}</div>
@endsection
