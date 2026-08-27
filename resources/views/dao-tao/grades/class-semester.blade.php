@extends('layouts.admin')
@section('title', 'Bảng điểm HK — ' . $studentClass->display_name)
@push('styles')
<style>
    .grade-table { font-size:12px; border-collapse:collapse; width:100%; }
    .grade-table th, .grade-table td { border:1px solid var(--border); padding:4px 6px; text-align:center; white-space:nowrap; }
    .grade-table th { background:var(--glass-bg); font-weight:600; position:sticky; top:0; z-index:2; }
    .grade-table .col-name { text-align:left; min-width:160px; position:sticky; left:0; background:var(--bg-primary); z-index:1; }
    .grade-table .col-stt { width:35px; position:sticky; left:0; background:var(--bg-primary); z-index:1; }
    .grade-table th.col-name, .grade-table th.col-stt { z-index:3; background:var(--glass-bg); }
    .grade-table .score-cell { min-width:50px; }
    .grade-table .avg-cell { font-weight:700; background:var(--glass-bg-hover, #f0f4ff); }
    .grade-table .gpa-cell { font-weight:700; font-size:13px; }
    .grade-fail { color:var(--danger); }
    .grade-pass { color:var(--success); }
    .grade-table tbody tr:hover { background:rgba(0,122,255,0.04); }
    .subject-header { font-size:10px; line-height:1.2; max-width:60px; word-wrap:break-word; white-space:normal; }
</style>
@endpush
@section('content')
<div class="page-header d-flex justify-between align-center">
    <div>
        <h1 class="page-title">Bảng điểm: {{ $studentClass->display_name }}</h1>
        <p class="page-subtitle">{{ $currentSemester->display_name ?? $currentSemester->name }} · {{ $studentClass->batch?->name ?? '' }}</p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('dao-tao.dt.grades.export-semester', [$studentClass, 'semester_id' => $currentSemester->id]) }}" class="btn btn-success"><i class="fa-solid fa-file-csv"></i> Export CSV</a>
        <a href="{{ route('dao-tao.dt.grades.class-overview', $studentClass) }}" class="btn btn-secondary"><i class="fa-solid fa-arrow-left"></i> Tổng quan</a>
    </div>
</div>

{{-- Chọn HK --}}
<div class="card" style="padding:14px;margin-bottom:16px;">
    <form class="d-flex gap-3 align-center">
        <label style="font-weight:600;font-size:13px;">Học kỳ:</label>
        <select name="semester_id" class="form-select" onchange="this.form.submit()" style="width:300px;">
            @foreach($semesters as $s)
            <option value="{{ $s->id }}" {{ $s->id == $currentSemester->id ? 'selected' : '' }}>
                {{ $s->display_name ?? $s->name }}
            </option>
            @endforeach
        </select>
        <span style="font-size:12px;color:var(--text-muted);">{{ $classSubjects->count() }} môn · {{ $students->count() }} SV</span>
    </form>
</div>

@if($classSubjects->isEmpty())
<div class="card" style="padding:40px;text-align:center;color:var(--text-muted);">
    <div style="font-size:48px;margin-bottom:12px;">📊</div>
    <p>Học kỳ này chưa có môn nào được phân công cho lớp.</p>
</div>
@else
{{-- Bảng điểm Excel-style --}}
<div class="card p-0" style="overflow:auto;max-height:75vh;">
    <table class="grade-table">
        <thead>
            <tr>
                <th class="col-stt" rowspan="2">STT</th>
                <th class="col-name" rowspan="2">Họ tên</th>
                <th rowspan="2" style="min-width:70px;">MSSV</th>
                @foreach($classSubjects as $cs)
                <th class="score-cell" title="{{ $cs->subject->name }} ({{ $cs->subject->credits ?? 1 }} TC)">
                    <div class="subject-header">{{ $cs->subject->code ?? Str::limit($cs->subject->name, 10) }}</div>
                    <div style="font-size:9px;color:var(--text-muted);font-weight:400;">{{ $cs->subject->credits ?? 1 }}TC</div>
                </th>
                @endforeach
                <th class="gpa-cell" rowspan="2" style="min-width:60px;">TB HK</th>
                <th rowspan="2" style="min-width:50px;">Xếp loại</th>
                <th rowspan="2" style="min-width:50px;">TC</th>
            </tr>
        </thead>
        <tbody>
            @foreach($students as $i => $student)
            @php
                $sGPA = $semesterGPA[$student->id] ?? ['gpa' => null, 'classification' => '—', 'total_credits' => 0];
            @endphp
            <tr>
                <td class="col-stt">{{ $i + 1 }}</td>
                <td class="col-name">
                    <a href="{{ route('dao-tao.dt.grades.transcript', $student) }}" style="color:var(--text-primary);text-decoration:none;font-weight:600;" title="Xem bảng điểm cá nhân">
                        {{ $student->full_name }}
                    </a>
                </td>
                <td style="font-family:var(--font-mono);font-size:11px;">{{ $student->student_code }}</td>
                @foreach($classSubjects as $cs)
                @php
                    $grade = $gradeMatrix[$student->id][$cs->id] ?? null;
                    $avg = $grade?->average_score;
                    $isFail = $avg !== null && $avg < 5;
                @endphp
                <td class="score-cell avg-cell {{ $isFail ? 'grade-fail' : ($avg !== null ? 'grade-pass' : '') }}">
                    {{ $avg !== null ? number_format($avg, 1) : '—' }}
                </td>
                @endforeach
                <td class="gpa-cell" style="color:{{ ($sGPA['gpa'] ?? 0) >= 5 ? 'var(--primary)' : 'var(--danger)' }};">
                    {{ $sGPA['gpa'] !== null ? number_format($sGPA['gpa'], 2) : '—' }}
                </td>
                <td style="font-size:11px;">
                    @php
                        $clColor = match($sGPA['classification']) {
                            'Giỏi' => '#34C759', 'Khá' => '#007AFF', 'TB-Khá' => '#FF9500', 'TB' => '#8E8E93', 'Yếu' => '#FF3B30', default => '#8E8E93'
                        };
                    @endphp
                    <span style="color:{{ $clColor }};font-weight:600;">{{ $sGPA['classification'] }}</span>
                </td>
                <td>{{ $sGPA['total_credits'] ?: '—' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

{{-- GV phân công --}}
<div class="card" style="padding:16px;margin-top:16px;">
    <h3 style="font-size:14px;font-weight:600;margin-bottom:10px;"><i class="fa-solid fa-chalkboard-user" style="color:var(--primary);margin-right:6px;"></i> Giảng viên phụ trách</h3>
    <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(250px,1fr));gap:8px;">
        @foreach($classSubjects as $cs)
        <div style="padding:8px 12px;background:var(--glass-bg);border-radius:8px;font-size:13px;">
            <strong>{{ $cs->subject->name }}</strong><br>
            <span style="color:var(--text-muted);">{{ $cs->teacher?->full_name ?? 'Chưa phân công' }}</span>
        </div>
        @endforeach
    </div>
</div>
@endif
@endsection
