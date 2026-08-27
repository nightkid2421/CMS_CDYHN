@extends('layouts.admin')
@section('title', $studentClass->display_name)
@section('page-title', 'Danh sách lớp')
@section('breadcrumb')
    <a href="{{ route('dashboard') }}">Dashboard</a><span class="separator">/</span>
    <a href="{{ route('tchc-hssv.hssv.classes.index') }}">Lớp học</a><span class="separator">/</span>
    <span>{{ $studentClass->display_name }}</span>
@endsection
@section('content')
<div class="page-header d-flex justify-between align-center">
    <div>
        <h1 class="page-title">{{ $studentClass->display_name }}</h1>
        <p class="page-subtitle">
            {{ $studentClass->code }}
            @if($studentClass->batch) · {{ $studentClass->batch->name }} @endif
            @if($studentClass->organization) · {{ $studentClass->organization->name }} @endif
            · <span class="status-badge {{ $studentClass->status_color }}">{{ $studentClass->status_label }}</span>
        </p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('tchc-hssv.hssv.classes.edit', $studentClass) }}" class="btn btn-primary"><i class="fa-solid fa-pen"></i> Sửa</a>
        <a href="{{ route('tchc-hssv.hssv.classes.index') }}" class="btn btn-secondary"><i class="fa-solid fa-arrow-left"></i> Quay lại</a>
    </div>
</div>

{{-- Thống kê --}}
<div class="d-flex gap-4 flex-wrap" style="margin-bottom:20px;">
    <div class="card" style="flex:1;min-width:130px;padding:16px;">
        <div style="font-size:12px;color:var(--text-muted);">Tổng SV</div>
        <div style="font-size:28px;font-weight:700;color:var(--primary);">{{ $students->count() }}</div>
    </div>
    @if($studentClass->capacity)
    <div class="card" style="flex:1;min-width:130px;padding:16px;">
        <div style="font-size:12px;color:var(--text-muted);">Sức chứa</div>
        <div style="font-size:28px;font-weight:700;">{{ $studentClass->capacity }}</div>
    </div>
    <div class="card" style="flex:1;min-width:130px;padding:16px;">
        <div style="font-size:12px;color:var(--text-muted);">Còn trống</div>
        <div style="font-size:28px;font-weight:700;color:{{ $studentClass->capacity - $students->where('status','dang_hoc')->count() <= 0 ? 'var(--danger)' : 'var(--success)' }};">{{ max(0, $studentClass->capacity - $students->where('status','dang_hoc')->count()) }}</div>
    </div>
    @endif
    @if($studentClass->homeroomTeacher)
    <div class="card" style="flex:2;min-width:200px;padding:16px;">
        <div style="font-size:12px;color:var(--text-muted);">GVCN</div>
        <div style="font-size:18px;font-weight:600;">{{ $studentClass->homeroomTeacher->full_name }}</div>
    </div>
    @endif
</div>

{{-- Nhóm con --}}
@if($studentClass->isMainClass() && $studentClass->groups->isNotEmpty())
<div class="card" style="padding:16px;margin-bottom:20px;">
    <h3 style="font-size:14px;font-weight:600;margin-bottom:10px;"><i class="fa-solid fa-layer-group" style="margin-right:6px;color:var(--primary);"></i> Nhóm trong lớp</h3>
    <div class="d-flex gap-3 flex-wrap">
        @foreach($studentClass->groups as $group)
        <a href="{{ route('tchc-hssv.hssv.classes.show', $group) }}" style="padding:10px 20px;background:var(--glass-bg-hover,#f0f0f0);border-radius:10px;text-decoration:none;color:var(--text-primary);font-weight:600;">
            Nhóm {{ $group->class_group }}
            <span style="color:var(--primary);margin-left:6px;">{{ $group->students->where('status','dang_hoc')->count() }} SV</span>
        </a>
        @endforeach
    </div>
</div>
@endif

{{-- Danh sách sinh viên --}}
<div class="card p-0" style="overflow:hidden;">
    <div style="padding:16px 16px 0;display:flex;justify-content:space-between;align-items:center;">
        <h3 style="font-size:15px;font-weight:600;"><i class="fa-solid fa-users" style="margin-right:8px;color:var(--success);"></i> Danh sách sinh viên ({{ $students->count() }})</h3>
    </div>
    <div style="overflow-x:auto;">
        <table class="data-table">
            <thead><tr><th>STT</th><th>MSSV</th><th>Họ tên</th><th>Giới tính</th><th>Ngày sinh</th>@if($studentClass->isMainClass() && $studentClass->groups->isNotEmpty())<th>Nhóm</th>@endif<th>SĐT</th><th>Trạng thái</th><th style="text-align:right;">Thao tác</th></tr></thead>
            <tbody>
                @forelse($students as $idx => $s)
                <tr>
                    <td style="color:var(--text-muted);">{{ $idx + 1 }}</td>
                    <td style="font-family:var(--font-mono);font-size:13px;font-weight:600;">{{ $s->student_code }}</td>
                    <td style="font-weight:600;">{{ $s->full_name }}</td>
                    <td>{{ $s->gender_label }}</td>
                    <td style="font-size:13px;">{{ $s->birth_date?->format('d/m/Y') ?? '—' }}</td>
                    @if($studentClass->isMainClass() && $studentClass->groups->isNotEmpty())
                    <td>
                        @if($s->studentClass && $s->studentClass->class_group)
                        <span style="padding:2px 8px;background:var(--glass-bg-hover,#e0e0e0);border-radius:4px;font-weight:600;">{{ $s->studentClass->class_group }}</span>
                        @else — @endif
                    </td>
                    @endif
                    <td style="font-size:13px;">{{ $s->phone ?? '—' }}</td>
                    <td><span class="status-badge {{ $s->status_color }}">{{ $s->status_label }}</span></td>
                    <td style="text-align:right;">
                        <div class="d-flex gap-2 justify-end">
                            <a href="{{ route('tchc-hssv.hssv.students.show', $s) }}" class="btn btn-sm btn-info" title="Xem"><i class="fa-solid fa-eye"></i></a>
                            <a href="{{ route('tchc-hssv.hssv.classes.transfer-form', $s) }}" class="btn btn-sm btn-warning" title="Chuyển lớp"><i class="fa-solid fa-right-left"></i></a>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="9" class="empty-state"><div class="empty-icon">🎓</div><div class="empty-text">Chưa có sinh viên trong lớp</div></td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
