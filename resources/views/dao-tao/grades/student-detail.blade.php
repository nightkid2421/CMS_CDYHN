@extends('layouts.admin')
@section('title', 'Điểm — ' . $student->full_name)
@section('page-title', 'Chi tiết điểm')
@section('content')
<div style="display:flex;flex-direction:column;gap:16px;">
    <div class="card" style="padding:16px 22px;">
        <div class="d-flex justify-between align-center">
            <div>
                <h2 style="margin:0;font-size:18px;font-weight:700;">{{ $student->full_name }}</h2>
                <div style="color:var(--text-muted);font-size:13px;margin-top:4px;">
                    {{ $student->student_code }} · {{ $studentClass->name }} ·
                    {{ $student->date_of_birth ? \Carbon\Carbon::parse($student->date_of_birth)->format('d/m/Y') : '' }}
                </div>
            </div>
            <a href="{{ route('dao-tao.dt.grades.class-overview', $studentClass) }}" class="btn btn-secondary" style="font-size:13px;">
                <i class="fa-solid fa-arrow-left"></i> Quay lại lớp
            </a>
        </div>
    </div>

    <div class="card p-0">
        <table class="data-table">
            <thead>
                <tr>
                    <th style="width:40px;text-align:center;">#</th>
                    <th>Môn học</th>
                    <th>Học kỳ</th>
                    <th style="text-align:center;">Chuyên cần</th>
                    <th style="text-align:center;">Giữa kỳ</th>
                    <th style="text-align:center;">Cuối kỳ</th>
                    <th style="text-align:center;">Thực hành</th>
                    <th style="text-align:center;font-weight:700;">TB</th>
                    <th>Trạng thái</th>
                </tr>
            </thead>
            <tbody>
                @foreach($classSubjects as $i => $cs)
                @php $grade = $grades[$cs->id] ?? null; @endphp
                <tr style="{{ $grade && in_array($grade->grade_status, ['khong_dat','vang_thi','khong_du_dk']) ? 'background:rgba(231,76,60,0.04);' : '' }}">
                    <td style="text-align:center;">{{ $i + 1 }}</td>
                    <td style="font-weight:600;">{{ $cs->subject->name ?? '' }}</td>
                    <td style="font-size:12px;color:var(--text-muted);">{{ $cs->semester->name ?? '' }}</td>
                    <td style="text-align:center;">{{ $grade?->attendance_score !== null ? number_format($grade->attendance_score, 1) : '—' }}</td>
                    <td style="text-align:center;">{{ $grade?->midterm_score !== null ? number_format($grade->midterm_score, 1) : '—' }}</td>
                    <td style="text-align:center;">{{ $grade?->final_score !== null ? number_format($grade->final_score, 1) : '—' }}</td>
                    <td style="text-align:center;">{{ $grade?->practice_score !== null ? number_format($grade->practice_score, 1) : '—' }}</td>
                    <td style="text-align:center;font-weight:700;font-size:15px;{{ $grade?->average_score !== null ? ($grade->average_score >= 5 ? 'color:#27ae60;' : 'color:#e74c3c;') : '' }}">
                        {{ $grade?->average_score !== null ? number_format($grade->average_score, 1) : '—' }}
                    </td>
                    <td>
                        @if($grade)
                            @php $label = match($grade->grade_status) { 'dat' => 'Đạt', 'khong_dat' => 'Không đạt', 'vang_thi' => 'Vắng thi', 'khong_du_dk' => 'Không đủ ĐK', 'mien' => 'Miễn', default => $grade->grade_status }; @endphp
                            <span class="status-badge {{ in_array($grade->grade_status, ['dat','mien']) ? 'status-active' : 'status-inactive' }}">{{ $label }}</span>
                        @else
                            <span style="color:var(--text-muted);font-size:12px;">Chưa có điểm</span>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
