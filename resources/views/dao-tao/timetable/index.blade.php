@extends('layouts.admin')
@section('title', 'Thời khóa biểu')
@push('styles')
<style>
    .tkb-grid { display:grid; grid-template-columns:80px repeat(6,1fr); gap:1px; background:var(--border); border-radius:12px; overflow:hidden; }
    .tkb-cell { background:var(--card-bg); padding:8px; min-height:80px; font-size:12px; }
    .tkb-header { background:var(--glass-bg); font-weight:700; text-align:center; padding:10px 8px; font-size:13px; }
    .tkb-session { background:var(--glass-bg); font-weight:600; text-align:center; writing-mode:vertical-rl; font-size:13px; display:flex; align-items:center; justify-content:center; }
    .tkb-entry { background:var(--glass-bg); border-radius:8px; padding:6px 8px; margin-bottom:4px; border-left:3px solid var(--primary); position:relative; }
    .tkb-entry.thuc-hanh { border-left-color:var(--warning); }
    .tkb-subject { font-weight:700; font-size:12px; color:var(--text); }
    .tkb-meta { font-size:10px; color:var(--text-muted); margin-top:2px; }
    .tkb-class-tag { font-size:9px; background:var(--primary); color:#fff; padding:1px 5px; border-radius:6px; }
    .tkb-class-tag.all { background:var(--success); }
    .tkb-entry .tkb-del { position:absolute; top:2px; right:4px; font-size:10px; color:var(--danger); cursor:pointer; opacity:0; }
    .tkb-entry:hover .tkb-del { opacity:1; }
</style>
@endpush
@section('content')
<div class="page-header d-flex justify-between align-center">
    <div><h1 class="page-title">Thời khóa biểu</h1><p class="page-subtitle">Chọn lớp và học kỳ để xem</p></div>
    <a href="{{ route('dao-tao.dt.timetable.create') }}" class="btn btn-primary"><i class="fa-solid fa-plus"></i> Thêm giờ học</a>
</div>

<div class="card" style="padding:16px;margin-bottom:20px;">
    <form method="GET" class="d-flex gap-4 align-center flex-wrap">
        <select name="class_id" class="form-select" style="max-width:250px;" onchange="this.form.submit()">
            <option value="">— Chọn lớp —</option>
            @foreach($classes as $c)
                @if($c->isMainClass())
                <option value="{{ $c->id }}" {{ $selectedClassId == $c->id ? 'selected' : '' }}>{{ $c->display_name }}</option>
                @endif
            @endforeach
        </select>
        <select name="semester_id" class="form-select" style="max-width:200px;" onchange="this.form.submit()">
            <option value="">— Tất cả HK —</option>
            @foreach($semesters as $s)<option value="{{ $s->id }}" {{ $selectedSemesterId == $s->id ? 'selected' : '' }}>{{ $s->display_name }}</option>@endforeach
        </select>
    </form>
</div>

@if($selectedClassId && !empty($timetableData))
@php $days = [2=>'Thứ 2',3=>'Thứ 3',4=>'Thứ 4',5=>'Thứ 5',6=>'Thứ 6',7=>'Thứ 7']; @endphp
<div class="card p-0" style="overflow-x:auto;">
    <div class="tkb-grid">
        {{-- Header --}}
        <div class="tkb-header"></div>
        @foreach($days as $d => $label)
        <div class="tkb-header">{{ $label }}</div>
        @endforeach

        {{-- Sáng --}}
        <div class="tkb-session"><span>🌅 Sáng<br>7:30 - 11:15</span></div>
        @foreach($days as $d => $label)
        <div class="tkb-cell">
            @foreach(($timetableData[$d]['sang'] ?? collect()) as $e)
            <div class="tkb-entry {{ $e->lesson_type === 'thuc_hanh' ? 'thuc-hanh' : '' }}">
                <div class="tkb-subject">{{ $e->classSubject?->subject?->code ?? '?' }}</div>
                <div class="tkb-meta">
                    {{ $e->lesson_type_label }}
                    @if($e->room)· {{ $e->room }}@endif
                    @if($e->time_start)· {{ $e->time_start }}-{{ $e->time_end }}@endif
                </div>
                <span class="tkb-class-tag {{ !$e->student_class_id ? 'all' : '' }}">{{ $e->class_display }}</span>
                <form method="POST" action="{{ route('dao-tao.dt.timetable.destroy', $e) }}" class="tkb-del" onsubmit="return confirm('Xóa?')">@csrf @method('DELETE')<button type="submit" style="background:none;border:none;color:var(--danger);cursor:pointer;font-size:10px;">✕</button></form>
            </div>
            @endforeach
        </div>
        @endforeach

        {{-- Chiều --}}
        <div class="tkb-session"><span>🌇 Chiều<br>13:00 - 16:15</span></div>
        @foreach($days as $d => $label)
        <div class="tkb-cell">
            @foreach(($timetableData[$d]['chieu'] ?? collect()) as $e)
            <div class="tkb-entry {{ $e->lesson_type === 'thuc_hanh' ? 'thuc-hanh' : '' }}">
                <div class="tkb-subject">{{ $e->classSubject?->subject?->code ?? '?' }}</div>
                <div class="tkb-meta">
                    {{ $e->lesson_type_label }}
                    @if($e->room)· {{ $e->room }}@endif
                </div>
                <span class="tkb-class-tag {{ !$e->student_class_id ? 'all' : '' }}">{{ $e->class_display }}</span>
                <form method="POST" action="{{ route('dao-tao.dt.timetable.destroy', $e) }}" class="tkb-del" onsubmit="return confirm('Xóa?')">@csrf @method('DELETE')<button type="submit" style="background:none;border:none;color:var(--danger);cursor:pointer;font-size:10px;">✕</button></form>
            </div>
            @endforeach
        </div>
        @endforeach
    </div>
</div>

<div style="margin-top:12px;font-size:12px;color:var(--text-muted);display:flex;gap:16px;">
    <span><span style="display:inline-block;width:12px;height:12px;border-left:3px solid var(--primary);margin-right:4px;"></span> Lý thuyết</span>
    <span><span style="display:inline-block;width:12px;height:12px;border-left:3px solid var(--warning);margin-right:4px;"></span> Thực hành</span>
    <span><span class="tkb-class-tag all" style="vertical-align:middle;">Cả lớp</span> = A+B chung</span>
    <span><span class="tkb-class-tag" style="vertical-align:middle;">Nhóm</span> = riêng nhóm</span>
</div>
@elseif($selectedClassId)
<div class="card" style="padding:40px;text-align:center;color:var(--text-muted);">
    <div style="font-size:48px;margin-bottom:12px;">📅</div>
    <p>Chưa có thời khóa biểu. <a href="{{ route('dao-tao.dt.timetable.create') }}">Thêm giờ học →</a></p>
</div>
@else
<div class="card" style="padding:40px;text-align:center;color:var(--text-muted);">
    <div style="font-size:48px;margin-bottom:12px;">👆</div>
    <p>Chọn lớp ở trên để xem thời khóa biểu.</p>
</div>
@endif
@endsection
