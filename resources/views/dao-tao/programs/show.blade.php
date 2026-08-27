@extends('layouts.admin')
@section('title', $trainingProgram->name)
@section('page-title', 'Chi tiết CTĐT')
@section('breadcrumb')
    <a href="{{ route('dashboard') }}">Dashboard</a><span class="separator">/</span>
    <a href="{{ route('dao-tao.dt.programs.index') }}">CTĐT</a><span class="separator">/</span><span>{{ $trainingProgram->code }}</span>
@endsection
@section('content')
<div class="page-header d-flex justify-between align-center">
    <div>
        <h1 class="page-title">{{ $trainingProgram->name }}</h1>
        <p class="page-subtitle">{{ $trainingProgram->code }} · <span class="status-badge status-info">{{ $trainingProgram->level_label }}</span> · {{ $trainingProgram->duration_label }}</p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('dao-tao.dt.programs.edit', $trainingProgram) }}" class="btn btn-primary"><i class="fa-solid fa-pen"></i> Sửa</a>
        <a href="{{ route('dao-tao.dt.subjects.create') }}?program_id={{ $trainingProgram->id }}" class="btn btn-success"><i class="fa-solid fa-plus"></i> Thêm môn</a>
    </div>
</div>

<div class="d-flex gap-4 flex-wrap" style="margin-bottom:20px;">
    <div class="card" style="flex:1;min-width:120px;padding:16px;text-align:center;"><div style="font-size:12px;color:var(--text-muted);">Tổng tín chỉ</div><div style="font-size:28px;font-weight:700;color:var(--primary);">{{ $trainingProgram->total_credits }}</div></div>
    <div class="card" style="flex:1;min-width:120px;padding:16px;text-align:center;"><div style="font-size:12px;color:var(--text-muted);">Số môn</div><div style="font-size:28px;font-weight:700;">{{ $trainingProgram->subjects->count() }}</div></div>
    <div class="card" style="flex:1;min-width:120px;padding:16px;text-align:center;"><div style="font-size:12px;color:var(--text-muted);">Khoa</div><div style="font-size:14px;font-weight:600;">{{ $trainingProgram->organization?->name ?? '—' }}</div></div>
</div>

@if($trainingProgram->description)
<div class="card" style="padding:24px;margin-bottom:20px;">
    <h3 style="font-size:15px;font-weight:600;margin-bottom:8px;"><i class="fa-solid fa-info-circle" style="margin-right:8px;color:var(--primary);"></i> Mô tả</h3>
    <p style="font-size:14px;color:var(--text-secondary);">{{ $trainingProgram->description }}</p>
</div>
@endif

@foreach($subjectsBySemester as $semOrder => $subjects)
<div class="card" style="padding:0;margin-bottom:16px;overflow:hidden;">
    <div style="padding:12px 20px;background:var(--glass-bg-hover);border-bottom:1px solid var(--border);">
        <h3 style="font-size:14px;font-weight:600;margin:0;"><i class="fa-solid fa-calendar" style="margin-right:8px;color:var(--primary);"></i> Học kỳ {{ $semOrder }}</h3>
    </div>
    <table class="data-table" style="margin:0;">
        <thead><tr><th>Mã MH</th><th>Tên môn học</th><th>Loại</th><th style="text-align:center;">TC</th><th style="text-align:center;">LT</th><th style="text-align:center;">TH</th></tr></thead>
        <tbody>
            @foreach($subjects as $sub)
            <tr>
                <td style="font-family:var(--font-mono);font-size:13px;">{{ $sub->code }}</td>
                <td style="font-weight:600;">{{ $sub->name }}</td>
                <td><span class="status-badge {{ $sub->subject_type === 'bat_buoc' ? 'status-active' : ($sub->subject_type === 'tu_chon' ? 'status-info' : 'status-warning') }}">{{ $sub->subject_type_label }}</span></td>
                <td style="text-align:center;font-weight:700;">{{ $sub->credits }}</td>
                <td style="text-align:center;">{{ $sub->theory_hours }}</td>
                <td style="text-align:center;">{{ $sub->practice_hours }}</td>
            </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr style="font-weight:600;background:var(--glass-bg-hover);">
                <td colspan="3" style="text-align:right;">Tổng HK {{ $semOrder }}:</td>
                <td style="text-align:center;">{{ $subjects->sum('credits') }}</td>
                <td style="text-align:center;">{{ $subjects->sum('theory_hours') }}</td>
                <td style="text-align:center;">{{ $subjects->sum('practice_hours') }}</td>
            </tr>
        </tfoot>
    </table>
</div>
@endforeach

@if($subjectsBySemester->isEmpty())
<div class="card" style="padding:40px;text-align:center;"><div style="font-size:48px;margin-bottom:12px;">📭</div><div style="color:var(--text-muted);">Chưa có môn học nào. <a href="{{ route('dao-tao.dt.subjects.create') }}?program_id={{ $trainingProgram->id }}">Thêm môn học đầu tiên →</a></div></div>
@endif
@endsection
