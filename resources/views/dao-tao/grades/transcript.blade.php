@extends('layouts.admin')
@section('title', 'Bảng điểm: ' . $student->full_name)
@section('breadcrumb')
    <a href="{{ route('dashboard') }}">Dashboard</a><span class="separator">/</span>
    <a href="{{ route('dao-tao.dt.grades.index') }}">Điểm</a><span class="separator">/</span>
    <span>{{ $student->full_name }}</span>
@endsection
@section('content')
<div class="page-header d-flex justify-between align-center">
    <div>
        <h1 class="page-title">Bảng điểm: {{ $student->full_name }}</h1>
        <p class="page-subtitle">MSSV: {{ $student->student_code }} · Lớp: {{ $student->class?->display_name ?? '—' }} · Khóa: {{ $student->class?->batch?->name ?? '—' }}</p>
    </div>
    <a href="javascript:history.back()" class="btn btn-secondary"><i class="fa-solid fa-arrow-left"></i></a>
</div>

{{-- Thống kê tổng --}}
<div class="stats-row" style="display:grid;grid-template-columns:repeat(auto-fit,minmax(150px,1fr));gap:12px;margin-bottom:20px;">
    <div class="card" style="padding:16px;text-align:center;">
        <div style="font-size:28px;font-weight:700;color:{{ $gpa >= 8 ? 'var(--success)' : ($gpa >= 5 ? 'var(--primary)' : 'var(--danger)') }};">{{ number_format($gpa, 2) }}</div>
        <div style="font-size:12px;color:var(--text-muted);">GPA tích lũy</div>
    </div>
    <div class="card" style="padding:16px;text-align:center;">
        <div style="font-size:28px;font-weight:700;color:var(--primary);">{{ $totalCredits }}</div>
        <div style="font-size:12px;color:var(--text-muted);">Tín chỉ</div>
    </div>
    <div class="card" style="padding:16px;text-align:center;">
        <div style="font-size:18px;font-weight:700;color:var(--info);">{{ $classification }}</div>
        <div style="font-size:12px;color:var(--text-muted);">Xếp loại</div>
    </div>
    <div class="card" style="padding:16px;text-align:center;">
        <div style="font-size:28px;font-weight:700;color:{{ $failedGrades->count() > 0 ? 'var(--danger)' : 'var(--success)' }};">{{ $failedGrades->count() }}</div>
        <div style="font-size:12px;color:var(--text-muted);">Nợ môn</div>
    </div>
</div>

{{-- Bảng điểm theo HK --}}
@forelse($gradesBySemester as $semName => $grades)
<div class="card" style="margin-bottom:16px;overflow:hidden;">
    <div style="padding:12px 20px;border-bottom:1px solid var(--border);background:var(--glass-bg);font-weight:600;">
        <i class="fa-solid fa-calendar" style="margin-right:8px;color:var(--primary);"></i> {{ $semName }}
    </div>
    <table class="data-table" style="margin:0;">
        <thead>
            <tr>
                <th style="width:80px;">Mã MH</th>
                <th>Tên môn</th>
                <th style="text-align:center;width:45px;">TC</th>
                <th style="text-align:center;width:55px;">CC</th>
                <th style="text-align:center;width:55px;">GK</th>
                <th style="text-align:center;width:55px;">TH</th>
                <th style="text-align:center;width:55px;">CK</th>
                <th style="text-align:center;width:60px;">TB</th>
                <th style="text-align:center;width:45px;">XL</th>
                <th style="text-align:center;width:55px;">KQ</th>
            </tr>
        </thead>
        <tbody>
            @foreach($grades as $g)
            @php $subj = $g->classSubject?->subject; $scores = $g->component_scores ?? []; @endphp
            <tr>
                <td style="font-family:var(--font-mono);font-size:12px;">{{ $subj?->code ?? '—' }}</td>
                <td style="font-weight:500;">{{ $subj?->name ?? '—' }}</td>
                <td style="text-align:center;">{{ $subj?->credits ?? 0 }}</td>
                <td style="text-align:center;">{{ $scores['CC'] ?? $g->attendance_score ?? '—' }}</td>
                <td style="text-align:center;">{{ $scores['GK'] ?? $g->midterm_score ?? '—' }}</td>
                <td style="text-align:center;">{{ $scores['TH'] ?? $g->practice_score ?? '—' }}</td>
                <td style="text-align:center;">{{ $scores['CK'] ?? $g->final_score ?? '—' }}</td>
                <td style="text-align:center;font-weight:700;font-size:15px;color:{{ ($g->average_score ?? 0) >= 5 ? 'var(--success)' : 'var(--danger)' }};">
                    {{ $g->average_score !== null ? number_format($g->average_score, 1) : '—' }}
                </td>
                <td style="text-align:center;font-weight:600;">{{ $g->grade_letter ?? '—' }}</td>
                <td style="text-align:center;">
                    @if($g->grade_status === 'dat')<span class="status-badge status-active" style="font-size:10px;">Đạt</span>
                    @elseif($g->grade_status === 'khong_dat')<span class="status-badge status-danger" style="font-size:10px;">Rớt</span>
                    @elseif($g->grade_status === 'mien')<span class="status-badge status-info" style="font-size:10px;">Miễn</span>
                    @else <span style="color:var(--text-muted);">—</span>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@empty
<div class="card" style="padding:40px;text-align:center;color:var(--text-muted);">
    <div style="font-size:48px;margin-bottom:12px;">📝</div>
    <p>Chưa có dữ liệu điểm.</p>
</div>
@endforelse

{{-- Nợ môn chi tiết --}}
@if($failedGrades->count() > 0)
<div class="card" style="padding:16px;border-left:4px solid var(--danger);">
    <h4 style="font-size:14px;font-weight:600;color:var(--danger);margin-bottom:8px;">⚠️ Danh sách nợ môn ({{ $failedGrades->count() }})</h4>
    <ul style="margin:0;padding-left:20px;line-height:2;">
        @foreach($failedGrades as $fg)
        @php $subj = $fg->classSubject?->subject; @endphp
        <li>
            <strong>{{ $subj?->code }}</strong> — {{ $subj?->name ?? '—' }}
            (TB: <span style="color:var(--danger);font-weight:700;">{{ number_format($fg->average_score, 1) }}</span>)
        </li>
        @endforeach
    </ul>
</div>
@endif
@endsection
