@extends('layouts.admin')
@section('title', 'Quản lý điểm')
@section('page-title', 'Quản lý điểm')
@section('breadcrumb')<a href="{{ route('dashboard') }}">Dashboard</a><span class="separator">/</span><span>Đào tạo</span><span class="separator">/</span><span>Điểm</span>@endsection
@section('content')
<div class="page-header"><h1 class="page-title">Quản lý điểm</h1><p class="page-subtitle">Chọn lớp-môn để nhập điểm</p></div>
<div class="card" style="padding:16px;margin-bottom:20px;">
    <form method="GET" class="d-flex gap-4 align-center flex-wrap">
        <select name="semester_id" class="form-select" style="max-width:220px;"><option value="">— Học kỳ —</option>@foreach($semesters as $s)<option value="{{ $s->id }}" {{ request('semester_id')==$s->id?'selected':'' }}>{{ $s->display_name }}</option>@endforeach</select>
        <button type="submit" class="btn btn-primary btn-sm"><i class="fa-solid fa-filter"></i></button>
    </form>
</div>
<div class="card p-0" style="overflow:hidden;">
    <table class="data-table">
        <thead><tr><th>Lớp</th><th>Môn học</th><th>HK</th><th>GV</th><th style="text-align:center;">Đã nhập</th><th style="text-align:right;">Thao tác</th></tr></thead>
        <tbody>
            @forelse($classSubjects as $cs)
            <tr>
                <td style="font-weight:600;">{{ $cs->studentClass?->display_name }}</td>
                <td>{{ $cs->subject?->name }}</td>
                <td style="font-size:13px;">{{ $cs->semester?->display_name }}</td>
                <td style="font-size:13px;">{{ $cs->teacher?->full_name ?? '—' }}</td>
                <td style="text-align:center;"><span class="status-badge {{ $cs->grades_count > 0 ? 'status-active' : '' }}">{{ $cs->grades_count }} SV</span></td>
                <td style="text-align:right;"><a href="{{ route('dao-tao.dt.grades.class-overview', $cs) }}" class="btn btn-sm btn-success"><i class="fa-solid fa-pencil"></i> Nhập điểm</a></td>
            </tr>
            @empty
            <tr><td colspan="6" class="empty-state"><div class="empty-icon">📝</div><div class="empty-text">Chưa có phân công nào</div></td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div style="margin-top:16px;display:flex;justify-content:center;">{{ $classSubjects->links() }}</div>
@endsection
