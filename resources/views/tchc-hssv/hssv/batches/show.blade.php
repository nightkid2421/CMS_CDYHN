@extends('layouts.admin')
@section('title', $batch->name)
@section('page-title', 'Chi tiết Khóa')
@section('breadcrumb')
    <a href="{{ route('dashboard') }}">Dashboard</a><span class="separator">/</span>
    <a href="{{ route('tchc-hssv.hssv.batches.index') }}">Khóa học</a><span class="separator">/</span><span>{{ $batch->name }}</span>
@endsection
@section('content')
<div class="page-header d-flex justify-between align-center">
    <div>
        <h1 class="page-title">{{ $batch->name }}</h1>
        <p class="page-subtitle">{{ $batch->code }} · {{ $batch->start_year }}–{{ $batch->end_year }} · <span class="status-badge {{ $batch->status_color }}">{{ $batch->status_label }}</span></p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('tchc-hssv.hssv.classes.create', ['batch_id' => $batch->id]) }}" class="btn btn-primary"><i class="fa-solid fa-plus"></i> Thêm lớp</a>
        <a href="{{ route('tchc-hssv.hssv.batches.edit', $batch) }}" class="btn btn-secondary"><i class="fa-solid fa-pen"></i> Sửa khóa</a>
    </div>
</div>

{{-- Thống kê --}}
<div class="d-flex gap-4 flex-wrap" style="margin-bottom:24px;">
    <div class="card" style="flex:1;min-width:140px;padding:16px;"><div style="font-size:12px;color:var(--text-muted);">Tổng lớp</div><div style="font-size:28px;font-weight:700;color:var(--primary);">{{ $batch->classes->count() }}</div></div>
    <div class="card" style="flex:1;min-width:140px;padding:16px;"><div style="font-size:12px;color:var(--text-muted);">Tổng SV</div><div style="font-size:28px;font-weight:700;color:var(--success);">{{ $batch->students()->count() }}</div></div>
    <div class="card" style="flex:1;min-width:140px;padding:16px;"><div style="font-size:12px;color:var(--text-muted);">Đang học</div><div style="font-size:28px;font-weight:700;color:#007AFF;">{{ $batch->students()->where('status','dang_hoc')->count() }}</div></div>
    <div class="card" style="flex:1;min-width:140px;padding:16px;"><div style="font-size:12px;color:var(--text-muted);">Thời gian ĐT</div><div style="font-size:28px;font-weight:700;">{{ $batch->duration_years }} năm</div></div>
</div>

{{-- Danh sách lớp --}}
<h2 style="font-size:18px;font-weight:600;margin-bottom:16px;"><i class="fa-solid fa-users-rectangle" style="margin-right:8px;color:var(--primary);"></i> Danh sách lớp trong khóa</h2>

@forelse($batch->classes as $class)
<div class="card" style="padding:20px;margin-bottom:16px;">
    <div class="d-flex justify-between align-center" style="margin-bottom:12px;">
        <div>
            <a href="{{ route('tchc-hssv.hssv.classes.show', $class) }}" style="font-size:16px;font-weight:700;color:var(--text-primary);text-decoration:none;">
                {{ $class->name }}
            </a>
            <span style="font-size:13px;color:var(--text-muted);margin-left:8px;">{{ $class->code }}</span>
            @if($class->organization) <span style="font-size:12px;color:var(--text-muted);margin-left:8px;">· {{ $class->organization->name }}</span> @endif
        </div>
        <div class="d-flex gap-2 align-center">
            <span style="font-size:14px;font-weight:600;color:var(--primary);">{{ $class->students_count }} SV</span>
            @if($class->capacity) <span style="font-size:12px;color:var(--text-muted);">/ {{ $class->capacity }}</span> @endif
            <a href="{{ route('tchc-hssv.hssv.classes.show', $class) }}" class="btn btn-sm btn-info"><i class="fa-solid fa-eye"></i></a>
            <a href="{{ route('tchc-hssv.hssv.classes.edit', $class) }}" class="btn btn-sm btn-primary"><i class="fa-solid fa-pen"></i></a>
        </div>
    </div>

    @if($class->homeroomTeacher)
    <div style="font-size:13px;color:var(--text-muted);margin-bottom:8px;"><i class="fa-solid fa-chalkboard-teacher" style="margin-right:4px;"></i> GVCN: <strong>{{ $class->homeroomTeacher->full_name }}</strong></div>
    @endif

    {{-- Nhóm con (A, B, C...) --}}
    @if($class->groups->isNotEmpty())
    <div style="margin-top:8px;padding-top:8px;border-top:1px solid var(--border);">
        <div style="font-size:12px;color:var(--text-muted);margin-bottom:6px;">Nhóm:</div>
        <div class="d-flex gap-3 flex-wrap">
            @foreach($class->groups as $group)
            <a href="{{ route('tchc-hssv.hssv.classes.show', $group) }}" style="padding:8px 16px;background:var(--glass-bg-hover,#f0f0f0);border-radius:8px;text-decoration:none;color:var(--text-primary);font-weight:600;font-size:14px;">
                Nhóm {{ $group->class_group }} <span style="color:var(--primary);margin-left:4px;">{{ $group->students_count }} SV</span>
            </a>
            @endforeach
        </div>
    </div>
    @endif
</div>
@empty
<div class="card" style="padding:40px;text-align:center;"><div style="font-size:48px;margin-bottom:8px;">📚</div><div style="color:var(--text-muted);">Chưa có lớp nào trong khóa này</div><a href="{{ route('tchc-hssv.hssv.classes.create', ['batch_id' => $batch->id]) }}" class="btn btn-primary" style="margin-top:16px;"><i class="fa-solid fa-plus"></i> Tạo lớp đầu tiên</a></div>
@endforelse
@endsection
