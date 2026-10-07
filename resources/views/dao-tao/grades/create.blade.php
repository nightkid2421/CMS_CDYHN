@extends('layouts.admin')
@section('title', 'Nhập điểm: ' . $classSubject->subject->name)
@section('page-title', 'Nhập điểm')
@section('breadcrumb')<a href="{{ route('dashboard') }}">Dashboard</a><span class="separator">/</span><a href="{{ route('dao-tao.dt.grades.index') }}">Điểm</a><span class="separator">/</span><span>Nhập điểm</span>@endsection
@section('content')
<div class="page-header">
    <h1 class="page-title">Nhập điểm: {{ $classSubject->subject->name }}</h1>
    <p class="page-subtitle">{{ $classSubject->studentClass->display_name }} · {{ $classSubject->semester->display_name }} · GV: {{ $classSubject->teacher?->full_name ?? '—' }}</p>
</div>

<div class="card" style="padding:12px 20px;margin-bottom:16px;font-size:13px;color:var(--text-muted);display:flex;gap:20px;flex-wrap:wrap;">
    <span><strong>Công thức:</strong> CC × 10% + GK × 20% + CK × 50% + TH × 20%</span>
    <span><strong>Thang:</strong> 0 – 10</span>
    <span><strong>Đạt:</strong> ≥ 5.0</span>
</div>

<form method="POST" action="{{ route('dao-tao.dt.grades.store-config', $classSubject) }}">@csrf
<div class="card p-0" style="overflow:hidden;">
    <table class="data-table">
        <thead>
            <tr>
                <th style="width:40px;">#</th>
                <th>MSSV</th>
                <th>Họ tên</th>
                <th style="text-align:center;width:80px;">CC</th>
                <th style="text-align:center;width:80px;">GK</th>
                <th style="text-align:center;width:80px;">CK</th>
                <th style="text-align:center;width:80px;">TH</th>
                <th style="text-align:center;width:80px;">TB</th>
                <th style="text-align:center;width:60px;">XL</th>
            </tr>
        </thead>
        <tbody>
            @forelse($students as $i => $student)
            @php $g = $grades[$student->id] ?? null; @endphp
            <tr>
                <td>{{ $i + 1 }}</td>
                <td style="font-family:var(--font-mono);font-size:13px;">{{ $student->student_code }}</td>
                <td style="font-weight:600;">{{ $student->full_name }}
                    <input type="hidden" name="grades[{{ $i }}][student_id]" value="{{ $student->id }}">
                </td>
                <td><input type="number" name="grades[{{ $i }}][attendance_score]" class="form-input" style="text-align:center;padding:4px;font-size:13px;" min="0" max="10" step="0.5" value="{{ old("grades.{$i}.attendance_score", $g?->attendance_score) }}"></td>
                <td><input type="number" name="grades[{{ $i }}][midterm_score]" class="form-input" style="text-align:center;padding:4px;font-size:13px;" min="0" max="10" step="0.5" value="{{ old("grades.{$i}.midterm_score", $g?->midterm_score) }}"></td>
                <td><input type="number" name="grades[{{ $i }}][final_score]" class="form-input" style="text-align:center;padding:4px;font-size:13px;" min="0" max="10" step="0.5" value="{{ old("grades.{$i}.final_score", $g?->final_score) }}"></td>
                <td><input type="number" name="grades[{{ $i }}][practice_score]" class="form-input" style="text-align:center;padding:4px;font-size:13px;" min="0" max="10" step="0.5" value="{{ old("grades.{$i}.practice_score", $g?->practice_score) }}"></td>
                <td style="text-align:center;font-weight:700;font-size:16px;color:{{ ($g?->average_score ?? 0) >= 5 ? 'var(--success)' : 'var(--danger)' }};">{{ $g?->average_score ?? '—' }}</td>
                <td style="text-align:center;font-weight:600;">{{ $g?->grade_letter ?? '—' }}</td>
            </tr>
            @empty
            <tr><td colspan="9" class="empty-state"><div class="empty-icon">👥</div><div class="empty-text">Lớp chưa có sinh viên nào</div></td></tr>
            @endforelse
        </tbody>
    </table>
</div>

@if($students->count() > 0)
<div class="d-flex gap-3" style="margin-top:20px;">
    <button type="submit" class="btn btn-primary"><i class="fa-solid fa-save"></i> Lưu điểm ({{ $students->count() }} SV)</button>
    <a href="{{ route('dao-tao.dt.grades.index') }}" class="btn btn-secondary"><i class="fa-solid fa-arrow-left"></i> Quay lại</a>
</div>
@endif
</form>
@endsection
