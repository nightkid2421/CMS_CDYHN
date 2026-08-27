@extends('layouts.admin')
@section('title', 'Điểm thi lại — ' . $subject->name)
@section('content')
<div class="page-header d-flex justify-between align-center">
    <div>
        <h1 class="page-title">Nhập điểm thi lại (Lần 2)</h1>
        <p class="page-subtitle">{{ $studentClass->display_name }} · {{ $subject->name }} ({{ $subject->credits ?? 1 }} TC) · {{ $classSubject->semester?->display_name ?? '' }}</p>
    </div>
    <a href="{{ route('dao-tao.dt.grades.subject-entry', [$studentClass, $subject]) }}" class="btn btn-secondary"><i class="fa-solid fa-arrow-left"></i> Điểm lần 1</a>
</div>

@if($students->isEmpty())
<div class="card" style="padding:40px;text-align:center;color:var(--text-muted);">
    <div style="font-size:48px;margin-bottom:12px;">✅</div>
    <p>Không có sinh viên nào rớt lần 1. Không cần nhập điểm thi lại.</p>
</div>
@else
<div class="card" style="padding:20px;">
    <div style="margin-bottom:12px;padding:10px 14px;background:var(--warning-bg, #fff3cd);border-radius:8px;font-size:13px;">
        <i class="fa-solid fa-triangle-exclamation" style="color:#FF9500;margin-right:6px;"></i>
        <strong>Điểm thi lại</strong> — Chỉ hiện SV đã rớt lần 1. Khi đạt lần 2, trạng thái lần 1 tự chuyển thành "Thi lại đạt".
    </div>

    <form method="POST" action="{{ route('dao-tao.dt.grades.store-retake', [$studentClass, $subject]) }}">@csrf
        <div style="overflow-x:auto;">
            <table class="data-table" style="font-size:13px;">
                <thead>
                    <tr>
                        <th style="width:35px;">STT</th>
                        <th style="min-width:70px;">MSSV</th>
                        <th style="min-width:150px;">Họ tên</th>
                        <th style="width:60px;color:var(--danger);">TB L1</th>
                        @foreach($gradeConfigs as $cfg)
                        <th style="width:60px;" title="{{ $cfg->component_name }}">
                            {{ $cfg->component_code }}<br>
                            <span style="font-size:10px;color:var(--text-muted);font-weight:400;">HS {{ $cfg->coefficient }}</span>
                        </th>
                        @endforeach
                        <th style="width:60px;">TB L2</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($students as $i => $student)
                    @php
                        $first = $firstAttemptGrades[$student->id] ?? null;
                        $existing = $existingGrades[$student->id] ?? null;
                        $scores = $existing?->component_scores ?? [];
                    @endphp
                    <tr>
                        <td>{{ $i + 1 }}</td>
                        <td style="font-family:var(--font-mono);font-size:11px;">{{ $student->student_code }}</td>
                        <td style="font-weight:600;">
                            {{ $student->full_name }}
                            <input type="hidden" name="grades[{{ $i }}][student_id]" value="{{ $student->id }}">
                        </td>
                        <td style="text-align:center;font-weight:700;color:var(--danger);">
                            {{ $first ? number_format($first->average_score, 1) : '—' }}
                        </td>
                        @foreach($gradeConfigs as $cfg)
                        <td>
                            <input type="number" name="grades[{{ $i }}][scores][{{ $cfg->component_code }}]"
                                value="{{ $scores[$cfg->component_code] ?? '' }}"
                                step="0.5" min="0" max="10" class="form-input"
                                style="width:55px;text-align:center;padding:4px;font-size:12px;">
                        </td>
                        @endforeach
                        <td style="text-align:center;font-weight:700;color:var(--success);">
                            {{ $existing ? number_format($existing->average_score, 1) : '—' }}
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="d-flex gap-2" style="margin-top:16px;">
            <button type="submit" class="btn btn-primary"><i class="fa-solid fa-save"></i> Lưu điểm thi lại</button>
        </div>
    </form>
</div>
@endif
@endsection
