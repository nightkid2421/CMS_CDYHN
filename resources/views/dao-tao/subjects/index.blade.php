@extends('layouts.admin')
@section('title', 'Danh sách môn học')
@section('page-title', 'Môn học')
@section('breadcrumb')<a href="{{ route('dashboard') }}">Dashboard</a><span class="separator">/</span><span>Đào tạo</span><span class="separator">/</span><span>Môn học</span>@endsection
@section('content')
<div class="page-header d-flex justify-between align-center">
    <div><h1 class="page-title">Danh sách môn học</h1><p class="page-subtitle">Quản lý môn học theo CTĐT</p></div>
    <a href="{{ route('dao-tao.dt.subjects.create') }}" class="btn btn-primary"><i class="fa-solid fa-plus"></i> Thêm MH</a>
</div>
<div class="card" style="padding:16px;margin-bottom:20px;">
    <form method="GET" class="d-flex gap-4 align-center flex-wrap">
        <input type="text" name="search" class="form-input" style="max-width:200px;" placeholder="🔍 Tìm..." value="{{ request('search') }}">
        <select name="program_id" class="form-select" style="max-width:200px;"><option value="">— CTĐT —</option>@foreach($programs as $p)<option value="{{ $p->id }}" {{ request('program_id')==$p->id?'selected':'' }}>{{ $p->name }}</option>@endforeach</select>
        <select name="type" class="form-select" style="max-width:140px;"><option value="">— Loại —</option>@foreach(['bat_buoc'=>'Bắt buộc','tu_chon'=>'Tự chọn','thuc_tap'=>'Thực tập','lam_sang'=>'Lâm sàng'] as $v=>$l)<option value="{{ $v }}" {{ request('type')==$v?'selected':'' }}>{{ $l }}</option>@endforeach</select>
        <button type="submit" class="btn btn-primary btn-sm"><i class="fa-solid fa-filter"></i></button>
    </form>
</div>
<div class="card p-0" style="overflow:hidden;">
    <table class="data-table">
        <thead><tr><th>Mã</th><th>Tên môn học</th><th>CTĐT</th><th>HK</th><th>Loại</th><th style="text-align:center;">TC</th><th style="text-align:center;">LT/TH</th><th style="text-align:right;">Thao tác</th></tr></thead>
        <tbody>
            @forelse($subjects as $s)
            <tr>
                <td style="font-family:var(--font-mono);font-size:13px;">{{ $s->code }}</td>
                <td style="font-weight:600;">{{ $s->name }}</td>
                <td style="font-size:12px;">@foreach($s->trainingPrograms as $tp)<span class="status-badge status-info" style="margin:1px;">{{ $tp->code }}</span>@endforeach @if($s->trainingPrograms->isEmpty())—@endif</td>
                <td style="text-align:center;">{{ $s->semester_order }}</td>
                <td><span class="status-badge {{ $s->subject_type === 'bat_buoc' ? 'status-active' : 'status-info' }}">{{ $s->subject_type_label }}</span></td>
                <td style="text-align:center;font-weight:700;">{{ $s->credits }}</td>
                <td style="text-align:center;font-size:13px;">{{ $s->theory_hours }}/{{ $s->practice_hours }}</td>
                <td style="text-align:right;"><a href="{{ route('dao-tao.dt.subjects.edit', $s) }}" class="btn btn-sm btn-primary"><i class="fa-solid fa-pen"></i></a></td>
            </tr>
            @empty
            <tr><td colspan="8" class="empty-state"><div class="empty-icon">📖</div><div class="empty-text">Chưa có môn học</div></td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div style="margin-top:16px;display:flex;justify-content:center;">{{ $subjects->links() }}</div>
@endsection
