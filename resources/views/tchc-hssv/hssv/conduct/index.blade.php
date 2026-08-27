@extends('layouts.admin')
@section('title', 'Điểm rèn luyện')
@section('page-title', 'Điểm rèn luyện')
@section('breadcrumb')
    <a href="{{ route('dashboard') }}">Dashboard</a><span class="separator">/</span><span>HSSV</span><span class="separator">/</span><span>Điểm rèn luyện</span>
@endsection
@section('content')
<div class="page-header d-flex justify-between align-center">
    <div><h1 class="page-title">Điểm rèn luyện</h1><p class="page-subtitle">Đánh giá hạnh kiểm theo học kỳ (HSSV-06)</p></div>
    <a href="{{ route('tchc-hssv.hssv.conduct.create') }}" class="btn btn-primary"><i class="fa-solid fa-plus"></i> Nhập điểm</a>
</div>
<div class="card" style="padding:16px;margin-bottom:20px;">
    <form method="GET" class="d-flex gap-4 align-center flex-wrap">
        <select name="semester" class="form-select" style="max-width:180px;"><option value="">— Học kỳ —</option>
            <option value="HK1" {{ request('semester')=='HK1'?'selected':'' }}>Học kỳ 1</option>
            <option value="HK2" {{ request('semester')=='HK2'?'selected':'' }}>Học kỳ 2</option>
        </select>
        <input type="text" name="search" class="form-input" style="max-width:200px;" placeholder="🔍 Tìm SV..." value="{{ request('search') }}">
        <button type="submit" class="btn btn-primary btn-sm"><i class="fa-solid fa-filter"></i> Lọc</button>
    </form>
</div>
<div class="card p-0" style="overflow:hidden;">
    <table class="data-table">
        <thead><tr><th>MSSV</th><th>Họ tên</th><th>Lớp</th><th>Học kỳ</th><th>Năm học</th><th style="text-align:center;">Điểm</th><th>Xếp loại</th><th style="text-align:right;">Thao tác</th></tr></thead>
        <tbody>
            @forelse($scores as $sc)
            <tr>
                <td style="font-family:var(--font-mono);font-size:13px;">{{ $sc->student?->student_code }}</td>
                <td style="font-weight:600;">{{ $sc->student?->full_name }}</td>
                <td style="font-size:13px;">{{ $sc->student?->studentClass?->display_name ?? '—' }}</td>
                <td>{{ $sc->semester }}</td>
                <td>{{ $sc->academic_year }}</td>
                <td style="text-align:center;font-weight:700;font-size:16px;color:{{ $sc->score >= 80 ? 'var(--success)' : ($sc->score >= 50 ? 'var(--primary)' : 'var(--danger)') }};">{{ $sc->score }}</td>
                <td><span class="status-badge {{ $sc->score >= 80 ? 'status-active' : ($sc->score >= 65 ? 'status-info' : ($sc->score >= 50 ? 'status-warning' : 'status-danger')) }}">{{ $sc->grade_label }}</span></td>
                <td style="text-align:right;"><a href="{{ route('tchc-hssv.hssv.conduct.edit', $sc) }}" class="btn btn-sm btn-primary"><i class="fa-solid fa-pen"></i></a></td>
            </tr>
            @empty
            <tr><td colspan="8" class="empty-state"><div class="empty-icon">📊</div><div class="empty-text">Chưa có dữ liệu điểm rèn luyện</div></td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div style="margin-top:16px;display:flex;justify-content:center;">{{ $scores->links() }}</div>
@endsection
