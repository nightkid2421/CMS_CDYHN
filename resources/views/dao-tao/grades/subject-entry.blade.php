@extends('layouts.admin')
@section('title', 'Nhập điểm: ' . $subject->name)
@section('page-title', 'Nhập điểm')
@section('breadcrumb')
    <a href="{{ route('dashboard') }}">Dashboard</a><span class="separator">/</span>
    <a href="{{ route('dao-tao.dt.grades.index') }}">Điểm</a><span class="separator">/</span>
    <a href="{{ route('dao-tao.dt.grades.class-overview', $studentClass) }}">{{ $studentClass->display_name }}</a><span class="separator">/</span>
    <span>{{ $subject->code }}</span>
@endsection

@push('styles')
<style>
    .grade-table input[type="number"] {
        width: 58px;
        padding: 4px 6px;
        font-size: 13px;
        text-align: center;
        border: 1px solid var(--border);
        border-radius: 6px;
        background: var(--glass-bg);
        color: var(--text);
        transition: all 0.15s;
    }
    .grade-table input[type="number"]:focus {
        border-color: var(--primary);
        box-shadow: 0 0 0 2px rgba(var(--primary-rgb), 0.15);
        outline: none;
    }
    .grade-table input.score-fail { border-color: var(--danger); background: rgba(var(--danger-rgb), 0.05); }
    .grade-table input.score-pass { border-color: var(--success); background: rgba(var(--success-rgb), 0.03); }
    .grade-table tr:hover { background: var(--glass-bg-hover); }
    .coeff-badge { font-size: 9px; background: var(--primary); color: #fff; padding: 1px 5px; border-radius: 8px; margin-left: 2px; }
    .avg-cell { font-size: 17px; font-weight: 700; min-width: 55px; }
    .avg-pass { color: var(--success); }
    .avg-fail { color: var(--danger); }
</style>
@endpush

@section('content')
<div class="page-header d-flex justify-between align-center">
    <div>
        <h1 class="page-title">{{ $subject->name }}</h1>
        <p class="page-subtitle">
            {{ $subject->code }} · {{ $subject->credits }} TC ·
            Lớp: <strong>{{ $studentClass->display_name }}</strong> ·
            HK: {{ $classSubject->semester?->display_name ?? '—' }} ·
            GV: {{ $classSubject->teacher?->full_name ?? '—' }}
        </p>
    </div>
    <div class="d-flex gap-2">
        @if($classSubject->grade_locked)
        <span class="btn btn-sm btn-danger" style="pointer-events:none;"><i class="fa-solid fa-lock"></i> ĐÃ KHÓA</span>
        @endif
        <a href="{{ route('dao-tao.dt.grades.retake-entry', [$studentClass, $subject]) }}" class="btn btn-sm btn-warning" title="Nhập điểm thi lại"><i class="fa-solid fa-rotate"></i> Thi lại</a>
        <form method="POST" action="{{ route('dao-tao.dt.grades.toggle-lock', $classSubject) }}" style="display:inline;">@csrf
            <button type="submit" class="btn btn-sm {{ $classSubject->grade_locked ? 'btn-success' : 'btn-danger' }}" onclick="return confirm('{{ $classSubject->grade_locked ? 'Mở khóa điểm?' : 'Khóa điểm? Sẽ không nhập được nữa.' }}')">
                <i class="fa-solid {{ $classSubject->grade_locked ? 'fa-unlock' : 'fa-lock' }}"></i>
                {{ $classSubject->grade_locked ? 'Mở khóa' : 'Khóa điểm' }}
            </button>
        </form>
        <a href="{{ route('dao-tao.dt.grades.config', $subject) }}" class="btn btn-sm btn-secondary" title="Cấu hình hệ số"><i class="fa-solid fa-gears"></i> Hệ số</a>
        <a href="{{ route('dao-tao.dt.grades.class-overview', $studentClass) }}" class="btn btn-secondary"><i class="fa-solid fa-arrow-left"></i> Quay lại</a>
    </div>
</div>

{{-- Thông tin hệ số --}}
<div class="card" style="padding:12px 20px;margin-bottom:16px;font-size:13px;display:flex;gap:16px;flex-wrap:wrap;align-items:center;">
    <span style="font-weight:600;color:var(--text-muted);">Công thức:</span>
    <span style="font-weight:600;">TB = Σ(điểm × hệ số) / Σ(hệ số)</span>
    <span style="color:var(--text-muted);">|</span>
    @foreach($gradeConfigs as $cfg)
    <span>
        <strong>{{ $cfg->component_code }}</strong>
        <span style="font-size:11px;color:var(--text-muted);">({{ $cfg->component_name }})</span>
        <span class="coeff-badge">×{{ $cfg->coefficient }}</span>
    </span>
    @endforeach
    <span style="color:var(--text-muted);">|</span>
    <span><strong>Đạt:</strong> ≥ 5.0</span>
</div>

<form method="POST" action="{{ route('dao-tao.dt.grades.store-subject', [$studentClass, $subject]) }}" id="gradeForm">
@csrf
<div class="card p-0" style="overflow-x:auto;">
    <table class="data-table grade-table" style="min-width:700px;">
        <thead>
            <tr>
                <th style="width:35px;">#</th>
                <th style="width:95px;">MSSV</th>
                <th>Họ tên</th>
                @foreach($gradeConfigs as $cfg)
                <th style="text-align:center;width:70px;">
                    {{ $cfg->component_code }}
                    <div style="font-size:10px;font-weight:400;color:var(--text-muted);">HS {{ $cfg->coefficient }}</div>
                </th>
                @endforeach
                <th style="text-align:center;width:65px;">TB</th>
                <th style="text-align:center;width:55px;">XL</th>
                <th style="text-align:center;width:55px;">KQ</th>
            </tr>
        </thead>
        <tbody>
            @forelse($students as $i => $student)
            @php
                $g = $existingGrades[$student->id] ?? null;
                $scores = $g?->component_scores ?? [];
            @endphp
            <tr data-row="{{ $i }}">
                <td style="color:var(--text-muted);">{{ $i + 1 }}</td>
                <td style="font-family:var(--font-mono);font-size:12px;">{{ $student->student_code }}</td>
                <td style="font-weight:600;font-size:13px;">
                    {{ $student->full_name }}
                    <input type="hidden" name="grades[{{ $i }}][student_id]" value="{{ $student->id }}">
                </td>
                @foreach($gradeConfigs as $cfg)
                <td style="text-align:center;">
                    <input type="number"
                        name="grades[{{ $i }}][scores][{{ $cfg->component_code }}]"
                        value="{{ old("grades.{$i}.scores.{$cfg->component_code}", $scores[$cfg->component_code] ?? '') }}"
                        min="0" max="10" step="0.5"
                        data-row="{{ $i }}" data-code="{{ $cfg->component_code }}" data-coeff="{{ $cfg->coefficient }}"
                        class="score-input"
                        tabindex="{{ ($i * $gradeConfigs->count()) + $loop->iteration }}">
                </td>
                @endforeach
                <td style="text-align:center;" class="avg-cell" id="avg-{{ $i }}">
                    @if($g && $g->average_score !== null)
                    <span class="{{ $g->average_score >= 5 ? 'avg-pass' : 'avg-fail' }}">{{ number_format($g->average_score, 1) }}</span>
                    @else
                    <span style="color:var(--text-muted);">—</span>
                    @endif
                </td>
                <td style="text-align:center;font-weight:600;font-size:12px;" id="xl-{{ $i }}">
                    {{ $g?->grade_letter ?? '—' }}
                </td>
                <td style="text-align:center;" id="kq-{{ $i }}">
                    @if($g)
                    <span class="status-badge {{ $g->grade_status === 'dat' ? 'status-active' : ($g->grade_status === 'khong_dat' ? 'status-danger' : '') }}" style="font-size:10px;">
                        {{ $g->grade_status === 'dat' ? 'Đạt' : ($g->grade_status === 'khong_dat' ? 'Rớt' : '—') }}
                    </span>
                    @endif
                </td>
            </tr>
            @empty
            <tr><td colspan="{{ 6 + $gradeConfigs->count() }}" class="empty-state"><div class="empty-icon">👥</div><div class="empty-text">Lớp chưa có sinh viên</div></td></tr>
            @endforelse
        </tbody>
    </table>
</div>

@if($students->count() > 0)
<div class="d-flex gap-3 justify-between align-center" style="margin-top:20px;">
    <button type="submit" class="btn btn-primary" id="saveBtn">
        <i class="fa-solid fa-save"></i> Lưu điểm ({{ $students->count() }} SV)
    </button>
    <div style="font-size:12px;color:var(--text-muted);">
        💡 Dùng <kbd>Tab</kbd> để chuyển ô · Tự động tính TB khi nhập
    </div>
</div>
@endif
</form>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Cấu hình hệ số từ server
    const configs = @json($gradeConfigs->map(fn($c) => ['code' => $c->component_code, 'coeff' => $c->coefficient]));

    // Auto-calculate khi thay đổi điểm
    document.querySelectorAll('.score-input').forEach(input => {
        input.addEventListener('input', function() {
            const row = this.dataset.row;
            calculateRow(row);

            // Color coding
            const val = parseFloat(this.value);
            this.classList.remove('score-fail', 'score-pass');
            if (!isNaN(val)) {
                this.classList.add(val < 5 ? 'score-fail' : 'score-pass');
            }
        });
    });

    function calculateRow(row) {
        let totalWeight = 0, weightedSum = 0;

        configs.forEach(cfg => {
            const input = document.querySelector(`input[data-row="${row}"][data-code="${cfg.code}"]`);
            if (input && input.value !== '') {
                const val = parseFloat(input.value);
                if (!isNaN(val)) {
                    weightedSum += val * cfg.coeff;
                    totalWeight += cfg.coeff;
                }
            }
        });

        const avgEl = document.getElementById(`avg-${row}`);
        const xlEl = document.getElementById(`xl-${row}`);
        const kqEl = document.getElementById(`kq-${row}`);

        if (totalWeight > 0) {
            const avg = (weightedSum / totalWeight).toFixed(1);
            const avgNum = parseFloat(avg);
            const isPass = avgNum >= 5.0;

            avgEl.innerHTML = `<span class="${isPass ? 'avg-pass' : 'avg-fail'}">${avg}</span>`;

            // Xếp loại
            let xl = 'F';
            if (avgNum >= 9.0) xl = 'A+';
            else if (avgNum >= 8.5) xl = 'A';
            else if (avgNum >= 8.0) xl = 'B+';
            else if (avgNum >= 7.0) xl = 'B';
            else if (avgNum >= 6.5) xl = 'C+';
            else if (avgNum >= 5.5) xl = 'C';
            else if (avgNum >= 5.0) xl = 'D+';
            else if (avgNum >= 4.0) xl = 'D';
            xlEl.textContent = xl;

            // KQ
            kqEl.innerHTML = isPass
                ? '<span class="status-badge status-active" style="font-size:10px;">Đạt</span>'
                : '<span class="status-badge status-danger" style="font-size:10px;">Rớt</span>';
        } else {
            avgEl.innerHTML = '<span style="color:var(--text-muted);">—</span>';
            xlEl.textContent = '—';
            kqEl.innerHTML = '';
        }
    }
});
</script>
@endpush
