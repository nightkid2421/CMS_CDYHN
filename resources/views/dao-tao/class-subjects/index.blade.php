@extends('layouts.admin')
@section('title', 'Phân công giảng dạy')
@section('page-title', 'Phân công GD')
@section('breadcrumb')<a href="{{ route('dashboard') }}">Dashboard</a><span class="separator">/</span><span>Đào tạo</span><span class="separator">/</span><span>Phân công</span>@endsection
@section('content')
<div class="page-header d-flex justify-between align-center">
    <div><h1 class="page-title">Phân công giảng dạy</h1><p class="page-subtitle">Gán GV – Lớp – Môn – HK</p></div>
    <a href="{{ route('dao-tao.dt.class-subjects.create') }}" class="btn btn-primary"><i class="fa-solid fa-plus"></i> Phân công mới</a>
</div>
<div class="card" style="padding:16px;margin-bottom:20px;">
    <form method="GET" class="d-flex gap-4 align-center flex-wrap">
        <select name="semester_id" class="form-select" style="max-width:200px;"><option value="">— Học kỳ —</option>@foreach($semesters as $s)<option value="{{ $s->id }}" {{ request('semester_id')==$s->id?'selected':'' }}>{{ $s->display_name }}</option>@endforeach</select>
        <select name="class_id" class="form-select" style="max-width:200px;"><option value="">— Lớp —</option>@foreach($classes as $c)<option value="{{ $c->id }}" {{ request('class_id')==$c->id?'selected':'' }}>{{ $c->display_name }}</option>@endforeach</select>
        <button type="submit" class="btn btn-primary btn-sm"><i class="fa-solid fa-filter"></i></button>
    </form>
</div>
<div class="card p-0" style="overflow:hidden;">
    <table class="data-table">
        <thead><tr><th>Lớp</th><th>Môn học</th><th>Học kỳ</th><th>Giảng viên</th><th>Phòng</th><th>TT</th><th style="text-align:right;">Thao tác</th></tr></thead>
        <tbody>
            @forelse($classSubjects as $cs)
            <tr>
                <td style="font-weight:600;">{{ $cs->studentClass?->display_name }}</td>
                <td>{{ $cs->subject?->name }} <span style="color:var(--text-muted);font-size:12px;">({{ $cs->subject?->code }})</span></td>
                <td style="font-size:13px;">{{ $cs->semester?->display_name }}</td>
                <td style="font-size:13px;">{{ $cs->teacher?->full_name ?? '—' }}</td>
                <td style="font-size:13px;">{{ $cs->room ?? '—' }}</td>
                <td><span class="status-badge {{ $cs->status === 'active' ? 'status-active' : ($cs->status === 'completed' ? 'status-info' : 'status-danger') }}">{{ $cs->status_label }}</span></td>
                <td style="text-align:right;">
                    <div class="d-flex gap-2 justify-end">
                        <a href="{{ route('dao-tao.dt.grades.class-overview', $cs) }}" class="btn btn-sm btn-success" title="Nhập điểm"><i class="fa-solid fa-pencil"></i></a>
                        <a href="{{ route('dao-tao.dt.class-subjects.edit', $cs) }}" class="btn btn-sm btn-primary"><i class="fa-solid fa-pen"></i></a>
                    </div>
                </td>
            </tr>
            @empty
            <tr><td colspan="7" class="empty-state"><div class="empty-icon">👨‍🏫</div><div class="empty-text">Chưa có phân công nào</div></td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div style="margin-top:16px;display:flex;justify-content:center;">{{ $classSubjects->links() }}</div>
@endsection
