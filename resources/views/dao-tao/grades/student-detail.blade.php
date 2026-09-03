@extends('layouts.admin')

@section('title', $student->full_name . ' — Bảng điểm')
@section('page-title', 'Chi tiết điểm sinh viên')

@section('breadcrumb')
    <a href="{{ route('dao-tao.dt.grades.index') }}" style="color:var(--primary);text-decoration:none;font-size:13px;">Điểm</a>
    <span style="color:var(--text-muted);font-size:13px;"> / </span>
    <a href="/dao-tao/dao-tao/diem/lop/{{ $studentClass->id }}" style="color:var(--primary);text-decoration:none;font-size:13px;">{{ $studentClass->name }}</a>
    <span style="color:var(--text-muted);font-size:13px;"> / {{ $student->full_name }}</span>
@endsection

@section('content')
<style>
.stat-card { padding:16px 20px;border-radius:10px;text-align:center;flex:1;min-width:120px; }
.stat-value { font-size:24px;font-weight:800;margin-bottom:4px; }
.stat-label { font-size:11px;color:var(--text-muted);text-transform:uppercase;letter-spacing:0.5px; }
.sem-section { margin-bottom:0; }
.sem-header { padding:12px 18px;background:linear-gradient(135deg,#667eea,#764ba2);color:white;font-weight:700;font-size:14px;display:flex;justify-content:space-between;align-items:center;border-radius:8px 8px 0 0; }
.sem-gpa { font-size:20px;font-weight:800; }
.sem-table { width:100%;border-collapse:collapse;font-size:13px; }
.sem-table thead tr { background:var(--bg-secondary); }
.sem-table th { padding:8px 12px;text-align:left;font-weight:600;font-size:12px;color:var(--text-muted);text-transform:uppercase; }
.sem-table td { padding:10px 12px;border-bottom:1px solid var(--border); }
.sem-table tr:hover { background:rgba(59,130,246,0.03); }
.score-dat { color:#059669;font-weight:700; }
.score-kd { color:#dc2626;font-weight:700; }
.status-dat { background:#d1fae5;color:#065f46;padding:2px 8px;border-radius:4px;font-size:11px; }
.status-kd { background:#fee2e2;color:#991b1b;padding:2px 8px;border-radius:4px;font-size:11px; }
.status-vt { background:#fef3c7;color:#92400e;padding:2px 8px;border-radius:4px;font-size:11px; }
.status-none { color:var(--text-muted);font-size:11px; }
</style>

<div style="display:flex;flex-direction:column;gap:16px;">

    {{-- Header --}}
    <div class="card" style="padding:16px 22px;">
        <div class="d-flex justify-between align-center">
            <div>
                <h2 style="margin:0;font-size:20px;font-weight:700;">{{ $student->full_name }}</h2>
                <div style="color:var(--text-muted);font-size:13px;margin-top:4px;">
                    MSSV: <b>{{ $student->student_code }}</b> ·
                    Lớp: <b>{{ $studentClass->name }}</b> ·
                    {{ $studentClass->batch->name ?? '' }}
                    @if($student->date_of_birth)
                    · Ngày sinh: {{ \Carbon\Carbon::parse($student->date_of_birth)->format('d/m/Y') }}
                    @endif
                </div>
            </div>
            <div class="d-flex gap-2">
                <a href="/dao-tao/dao-tao/diem/lop/{{ $studentClass->id }}" class="btn btn-secondary" style="font-size:13px;">
                    <i class="fa-solid fa-arrow-left"></i> Quay lại lớp
                </a>
            </div>
        </div>
    </div>

    {{-- Summary cards --}}
    <div style="display:flex;gap:12px;flex-wrap:wrap;">
        <div class="stat-card" style="background:linear-gradient(135deg,#dbeafe,#eff6ff);">
            <div class="stat-value" style="color:#1e40af;">{{ $overallGPA !== null ? number_format($overallGPA, 2) : '—' }}</div>
            <div class="stat-label">Tổng TB tích lũy</div>
        </div>
        <div class="stat-card" style="background:linear-gradient(135deg,#d1fae5,#ecfdf5);">
            <div class="stat-value" style="color:#065f46;">{{ $overallCredits }}</div>
            <div class="stat-label">Tín chỉ tích lũy</div>
        </div>
        <div class="stat-card" style="background:linear-gradient(135deg,#fef3c7,#fffbeb);">
            <div class="stat-value" style="color:#92400e;">{{ $semesters->count() }}</div>
            <div class="stat-label">Học kỳ</div>
        </div>
        <div class="stat-card" style="background:linear-gradient(135deg,{{ $totalDebt > 0 ? '#fee2e2,#fef2f2' : '#f0fdf4,#ecfdf5' }});">
            <div class="stat-value" style="color:{{ $totalDebt > 0 ? '#dc2626' : '#059669' }};">{{ $totalDebt }}</div>
            <div class="stat-label">Nợ môn</div>
        </div>
        <div class="stat-card" style="background:linear-gradient(135deg,#ede9fe,#f5f3ff);">
            @php
                $cls = match(true) {
                    $overallGPA === null => '—',
                    $overallGPA >= 8.0 => 'Giỏi',
                    $overallGPA >= 7.0 => 'Khá',
                    $overallGPA >= 6.0 => 'TB-Khá',
                    $overallGPA >= 5.0 => 'TB',
                    default => 'Yếu',
                };
            @endphp
            <div class="stat-value" style="color:#5b21b6;font-size:18px;">{{ $cls }}</div>
            <div class="stat-label">Xếp loại</div>
        </div>
    </div>

    {{-- Điểm theo từng HK --}}
    @forelse($semesters as $sem)
    @php
        $semCS = $grouped->get($sem->id, collect());
        $stats = $semesterStats[$sem->id] ?? ['gpa' => null, 'credits' => 0, 'debt' => 0, 'classification' => '—'];
    @endphp
    <div class="card p-0 sem-section">
        <div class="sem-header">
            <div>
                <span>{{ $sem->display_name }}</span>
                <span style="font-weight:400;font-size:12px;opacity:0.8;margin-left:8px;">
                    {{ $semCS->count() }} môn · {{ $stats['credits'] }} TC
                    @if($stats['debt'] > 0) · <span style="color:#fca5a5;">{{ $stats['debt'] }} nợ</span> @endif
                </span>
            </div>
            <div>
                <span class="sem-gpa">{{ $stats['gpa'] !== null ? number_format($stats['gpa'], 1) : '—' }}</span>
                <span style="font-size:11px;opacity:0.7;margin-left:4px;">{{ $stats['classification'] }}</span>
            </div>
        </div>

        <table class="sem-table">
            <thead>
                <tr>
                    <th style="width:40px;text-align:center;">#</th>
                    <th style="width:80px;">Mã MH</th>
                    <th>Tên môn học</th>
                    <th style="width:50px;text-align:center;">TC</th>
                    <th style="width:60px;text-align:center;">CC</th>
                    <th style="width:60px;text-align:center;">GK</th>
                    <th style="width:60px;text-align:center;">CK</th>
                    <th style="width:60px;text-align:center;">TH</th>
                    <th style="width:70px;text-align:center;">TB</th>
                    <th style="width:90px;text-align:center;">Trạng thái</th>
                </tr>
            </thead>
            <tbody>
                @foreach($semCS as $idx => $cs)
                @php
                    $grade = $grades->get($cs->id);
                    $scores = $grade?->component_scores ?? [];
                @endphp
                <tr>
                    <td style="text-align:center;color:var(--text-muted);">{{ $idx + 1 }}</td>
                    <td style="font-weight:600;">{{ $cs->subject->code ?? '' }}</td>
                    <td>{{ $cs->subject->name ?? '' }}</td>
                    <td style="text-align:center;">{{ $cs->subject->credits ?? '' }}</td>
                    <td style="text-align:center;color:var(--text-muted);">{{ isset($scores['CC']) ? number_format($scores['CC'], 1) : '—' }}</td>
                    <td style="text-align:center;color:var(--text-muted);">{{ isset($scores['GK']) ? number_format($scores['GK'], 1) : '—' }}</td>
                    <td style="text-align:center;color:var(--text-muted);">{{ isset($scores['CK']) ? number_format($scores['CK'], 1) : '—' }}</td>
                    <td style="text-align:center;color:var(--text-muted);">{{ isset($scores['TH']) ? number_format($scores['TH'], 1) : '—' }}</td>
                    <td style="text-align:center;font-size:14px;">
                        @if($grade && $grade->average_score !== null)
                        <span class="{{ $grade->average_score >= 5 ? 'score-dat' : 'score-kd' }}">
                            {{ number_format($grade->average_score, 1) }}
                        </span>
                        @else
                        <span style="color:var(--text-muted);">—</span>
                        @endif
                    </td>
                    <td style="text-align:center;">
                        @if($grade)
                        @php
                            $statusCls = match($grade->grade_status) {
                                'dat', 'thi_lai_dat' => 'status-dat',
                                'khong_dat' => 'status-kd',
                                'vang_thi', 'khong_du_dk' => 'status-vt',
                                default => 'status-none',
                            };
                            $statusText = match($grade->grade_status) {
                                'dat' => 'Đạt',
                                'khong_dat' => 'Không đạt',
                                'vang_thi' => 'Vắng thi',
                                'khong_du_dk' => 'Không đủ ĐK',
                                'thi_lai_dat' => 'TL Đạt',
                                default => '—',
                            };
                        @endphp
                        <span class="{{ $statusCls }}">{{ $statusText }}</span>
                        @else
                        <span class="status-none">—</span>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @empty
    <div class="card" style="padding:40px;text-align:center;color:var(--text-muted);">
        Chưa có dữ liệu điểm
    </div>
    @endforelse

</div>
@endsection
