@extends('layouts.admin')
@section('title', 'Lịch thi')
@section('content')
<div class="page-header d-flex justify-between align-center">
    <div><h1 class="page-title">Lịch thi</h1><p class="page-subtitle">Ca 1: 7:30-9:15 · Ca 2: 9:30-11:15 · Ca 3: 13:00-14:15 · Ca 4: 14:30-16:15</p></div>
    <a href="{{ route('dao-tao.dt.exams.create') }}" class="btn btn-primary"><i class="fa-solid fa-plus"></i> Xếp lịch thi</a>
</div>

<div class="card" style="padding:16px;margin-bottom:20px;">
    <form method="GET" class="d-flex gap-4 align-center flex-wrap">
        <select name="semester_id" class="form-select" style="max-width:200px;" onchange="this.form.submit()">
            <option value="">— Tất cả HK —</option>
            @foreach($semesters as $s)<option value="{{ $s->id }}" {{ request('semester_id')==$s->id?'selected':'' }}>{{ $s->display_name }}</option>@endforeach
        </select>
        <select name="exam_type" class="form-select" style="max-width:150px;" onchange="this.form.submit()">
            <option value="">— Loại thi —</option>
            <option value="giua_ky" {{ request('exam_type')=='giua_ky'?'selected':'' }}>Giữa kỳ</option>
            <option value="cuoi_ky" {{ request('exam_type')=='cuoi_ky'?'selected':'' }}>Cuối kỳ</option>
            <option value="phuc_khao" {{ request('exam_type')=='phuc_khao'?'selected':'' }}>Phúc khảo</option>
        </select>
        <select name="class_id" class="form-select" style="max-width:250px;" onchange="this.form.submit()">
            <option value="">— Tất cả lớp —</option>
            @foreach($classes as $c)<option value="{{ $c->id }}" {{ request('class_id')==$c->id?'selected':'' }}>{{ $c->display_name }}</option>@endforeach
        </select>
        <input type="date" name="exam_date" class="form-input" style="max-width:160px;" value="{{ request('exam_date') }}" onchange="this.form.submit()">
    </form>
</div>

<div class="card p-0" style="overflow:hidden;">
    <table class="data-table">
        <thead>
            <tr>
                <th>Ngày thi</th>
                <th>Ca</th>
                <th>Giờ</th>
                <th>Môn</th>
                <th>Lớp</th>
                <th>Nhóm thi</th>
                <th>Loại</th>
                <th>Phòng</th>
                <th style="text-align:right;">Thao tác</th>
            </tr>
        </thead>
        <tbody>
            @forelse($exams as $e)
            @php $slot = \App\Models\ExamSchedule::SLOTS[$e->exam_slot] ?? []; @endphp
            <tr>
                <td style="font-weight:600;">{{ $e->exam_date->format('d/m/Y') }}<div style="font-size:11px;color:var(--text-muted);">{{ ['CN','T2','T3','T4','T5','T6','T7'][$e->exam_date->dayOfWeek] }}</div></td>
                <td>
                    <span class="status-badge {{ str_contains($slot['session'] ?? '', 'sang') ? 'status-info' : 'status-warning' }}" style="font-size:11px;">
                        {{ $e->slot_label }}
                    </span>
                </td>
                <td style="font-family:var(--font-mono);font-size:13px;">{{ $e->slot_time }}</td>
                <td style="font-weight:600;">{{ $e->classSubject?->subject?->name ?? '—' }}<div style="font-size:11px;color:var(--text-muted);">{{ $e->classSubject?->subject?->code }}</div></td>
                <td>{{ $e->classSubject?->studentClass?->display_name ?? '—' }}</td>
                <td>
                    @if($e->student_class_id)
                    <span class="status-badge" style="font-size:11px;">{{ $e->studentClass?->display_name ?? 'Nhóm' }}</span>
                    @else
                    <span class="status-badge status-active" style="font-size:11px;">Cả lớp</span>
                    @endif
                </td>
                <td><span class="status-badge {{ $e->exam_type === 'cuoi_ky' ? 'status-danger' : ($e->exam_type === 'giua_ky' ? 'status-warning' : '') }}" style="font-size:11px;">{{ $e->exam_type_label }}</span></td>
                <td>{{ $e->room ?? '—' }}</td>
                <td style="text-align:right;">
                    <a href="{{ route('dao-tao.dt.exams.edit', $e) }}" class="btn btn-sm btn-info"><i class="fa-solid fa-edit"></i></a>
                    <form method="POST" action="{{ route('dao-tao.dt.exams.destroy', $e) }}" style="display:inline;" onsubmit="return confirm('Xóa?')">@csrf @method('DELETE')<button class="btn btn-sm btn-danger"><i class="fa-solid fa-trash"></i></button></form>
                </td>
            </tr>
            @empty
            <tr><td colspan="9" class="empty-state"><div class="empty-icon">📝</div><div class="empty-text">Chưa có lịch thi</div></td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div style="margin-top:16px;display:flex;justify-content:center;">{{ $exams->links() }}</div>
@endsection
