@extends('layouts.admin')
@section('title', 'Chấm Điểm Rèn Luyện Theo Lớp')
@section('page-title', 'Chấm điểm rèn luyện theo lớp')

@section('breadcrumb')
    <a href="{{ route('dashboard') }}">Dashboard</a><span class="separator">/</span>
    <a href="{{ route('tchc-hssv.hssv.dashboard') }}">HSSV</a><span class="separator">/</span>
    <a href="{{ route('tchc-hssv.hssv.conduct.index') }}">Điểm rèn luyện</a><span class="separator">/</span>
    <span>Chấm theo lớp</span>
@endsection

@section('content')
<div class="page-header d-flex justify-between align-center flex-wrap gap-2 mb-4">
    <div>
        <h1 class="page-title"><i class="fa-solid fa-table-cells text-primary me-2"></i>Chấm Điểm Rèn Luyện Theo Lớp (Excel Mode)</h1>
        <p class="page-subtitle">Nhập điểm rèn luyện nhanh toàn bộ sinh viên trong lớp, tự động xếp loại tức thì và lưu một chạm</p>
    </div>
    <div class="d-flex gap-2">
        @if($selectedClass)
        <a href="{{ route('tchc-hssv.hssv.conduct.print', ['classId' => $selectedClass->id, 'semester' => $selectedSemesterId ?? 1]) }}" target="_blank" class="btn btn-outline-secondary">
            <i class="fa-solid fa-print me-1"></i> In Bảng điểm A4
        </a>
        @endif
        <a href="{{ route('tchc-hssv.hssv.conduct.index') }}" class="btn btn-secondary">
            <i class="fa-solid fa-arrow-left me-1"></i> Danh sách tổng
        </a>
    </div>
</div>

{{-- BỘ CHỌN LỚP & HỌC KỲ --}}
<div class="card p-3 mb-4 bg-light border">
    <form method="GET" action="{{ route('tchc-hssv.hssv.conduct.class-entry') }}" class="d-flex gap-3 align-center flex-wrap">
        <div class="d-flex align-center gap-2 flex-grow-1" style="max-width:400px;">
            <label class="fw-bold mb-0 text-nowrap"><i class="fa-solid fa-chalkboard-user text-primary me-1"></i> Lớp học:</label>
            <select name="class_id" class="form-select" onchange="this.form.submit()">
                @foreach($classes as $c)
                <option value="{{ $c->id }}" {{ $selectedClassId == $c->id ? 'selected' : '' }}>
                    {{ $c->code }} ({{ $c->batch?->code }})
                </option>
                @endforeach
            </select>
        </div>

        <div class="d-flex align-center gap-2" style="max-width:300px;">
            <label class="fw-bold mb-0 text-nowrap"><i class="fa-solid fa-calendar text-info me-1"></i> Học kỳ:</label>
            <select name="semester_id" class="form-select" onchange="this.form.submit()">
                @forelse($semesters as $sem)
                <option value="{{ $sem->id }}" {{ $selectedSemesterId == $sem->id ? 'selected' : '' }}>
                    {{ $sem->display_name }}
                </option>
                @empty
                <option value="1">Học kỳ 1 (2026 - 2027)</option>
                <option value="2">Học kỳ 2 (2026 - 2027)</option>
                @endforelse
            </select>
        </div>

        <button type="submit" class="btn btn-primary"><i class="fa-solid fa-rotate me-1"></i> Tải danh sách</button>
    </form>
</div>

@if($selectedClass)
{{-- THÔNG TIN LỚP HỌC --}}
<div class="card p-3 mb-4 border-primary-subtle" style="background:#f8fafc;">
    <div class="d-flex justify-between align-center flex-wrap gap-2">
        <div>
            <span class="badge bg-primary text-white me-2" style="font-size:13px;">{{ $selectedClass->code }}</span>
            <strong style="font-size:16px;">{{ $selectedClass->name }}</strong>
            <span class="text-muted ms-2">| Khóa: {{ $selectedClass->batch?->name }} | Ngành: {{ $selectedClass->major_name }}</span>
            @if($selectedClass->homeroomTeacher)
                <span class="text-muted ms-2">| GVCN: <strong>{{ $selectedClass->homeroomTeacher->full_name }}</strong></span>
            @endif
        </div>
        <div class="d-flex align-center gap-2">
            <span class="badge bg-info text-dark" style="font-size:13px;">Sĩ số: {{ count($students) }} sinh viên</span>
            <button type="button" class="btn btn-sm btn-outline-success" onclick="fillQuickScore(80)">
                <i class="fa-solid fa-wand-magic-sparkles me-1"></i> Điền mẫu 80 (Tốt)
            </button>
            <button type="button" class="btn btn-sm btn-outline-primary" onclick="fillQuickScore(90)">
                <i class="fa-solid fa-wand-magic-sparkles me-1"></i> Điền mẫu 90 (XS)
            </button>
        </div>
    </div>
</div>

{{-- FORM NHẬP ĐIỂM HÀNG LOẠT --}}
<form method="POST" action="{{ route('tchc-hssv.hssv.conduct.bulk-store') }}" id="bulkScoreForm">
    @csrf
    <input type="hidden" name="class_id" value="{{ $selectedClass->id }}">
    <input type="hidden" name="semester_id" value="{{ $selectedSemesterId }}">

    <div class="card p-0 mb-4" style="overflow:hidden;">
        <div class="table-responsive">
            <table class="table table-bordered align-middle mb-0" id="scoreTable">
                <thead class="table-dark">
                    <tr>
                        <th style="width:50px;" class="text-center">STT</th>
                        <th style="width:130px;">MSSV</th>
                        <th>Họ và tên</th>
                        <th style="width:100px;">Ngày sinh</th>
                        <th style="width:80px;">Giới tính</th>
                        <th style="width:130px;" class="text-center">Điểm ĐRL (0-100)</th>
                        <th style="width:140px;" class="text-center">Xếp loại</th>
                        <th>Ghi chú / Nhận xét của GVCN/Khoa</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($students as $idx => $st)
                    @php
                        $existingScore = $st->conductScores->first();
                        $currentScore = $existingScore?->score ?? '';
                        $currentGrade = $existingScore?->grade ?? '';
                        $currentNote  = $existingScore?->note ?? '';
                    @endphp
                    <tr>
                        <td class="text-center text-muted fw-bold">{{ $idx + 1 }}</td>
                        <td class="font-monospace fw-bold text-primary">{{ $st->student_code }}</td>
                        <td>
                            <div class="fw-bold">{{ $st->full_name }}</div>
                            <small class="text-muted">{{ $st->phone }}</small>
                        </td>
                        <td style="font-size:13px;">{{ $st->birth_date?->format('d/m/Y') ?? '—' }}</td>
                        <td>{{ $st->gender_label }}</td>
                        <td>
                            <input type="number" 
                                   name="scores[{{ $st->id }}]" 
                                   class="form-control text-center fw-bold score-input" 
                                   style="font-size:16px;color:var(--primary);"
                                   min="0" max="100" 
                                   placeholder="0 - 100"
                                   value="{{ old('scores.'.$st->id, $currentScore) }}"
                                   data-student-id="{{ $st->id }}"
                                   oninput="updateGradeBadge(this)">
                        </td>
                        <td class="text-center">
                            <span class="badge grade-badge-{{ $st->id }} px-2 py-1" style="font-size:12px;">
                                @if($currentGrade)
                                    {{ \App\Models\ConductScore::calculateGrade((int)$currentScore) }}
                                @else
                                    — Chưa chấm —
                                @endif
                            </span>
                        </td>
                        <td>
                            <input type="text" 
                                   name="notes[{{ $st->id }}]" 
                                   class="form-control form-control-sm" 
                                   placeholder="Nhận xét ý thức chấp hành nội quy..."
                                   value="{{ old('notes.'.$st->id, $currentNote) }}">
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center text-muted py-5">
                            <i class="fa-solid fa-users-slash fa-2x mb-2 d-block"></i>
                            Không có sinh viên nào đang học trong lớp này
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if(count($students) > 0)
    <div class="card p-3 d-flex justify-between align-center flex-wrap gap-2 sticky-bottom bg-white shadow-lg border-primary">
        <div class="d-flex align-center gap-3">
            <span class="text-muted small"><i class="fa-solid fa-info-circle text-primary me-1"></i>Thang điểm: ≥90: Xuất sắc | 80-89: Tốt | 65-79: Khá | 50-64: TB | &lt;50: Yếu</span>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('tchc-hssv.hssv.conduct.index') }}" class="btn btn-secondary">Hủy bỏ</a>
            <button type="submit" class="btn btn-success btn-lg px-4 fw-bold">
                <i class="fa-solid fa-cloud-arrow-up me-2"></i>Lưu Điểm Rèn Luyện Toàn Lớp
            </button>
        </div>
    </div>
    @endif
</form>
@endif

<script>
function calculateGradeLabel(score) {
    if (score === '' || score === null || isNaN(score)) return { label: '— Chưa chấm —', class: 'bg-secondary-subtle text-secondary' };
    score = parseInt(score);
    if (score >= 90) return { label: 'Xuất sắc', class: 'bg-success text-white' };
    if (score >= 80) return { label: 'Tốt', class: 'bg-success-subtle text-success border border-success-subtle' };
    if (score >= 65) return { label: 'Khá', class: 'bg-info-subtle text-info border border-info-subtle' };
    if (score >= 50) return { label: 'Trung bình', class: 'bg-warning-subtle text-dark border border-warning-subtle' };
    if (score >= 35) return { label: 'Yếu', class: 'bg-danger-subtle text-danger border border-danger-subtle' };
    return { label: 'Kém', class: 'bg-danger text-white' };
}

function updateGradeBadge(input) {
    const studentId = input.getAttribute('data-student-id');
    const score = input.value.trim();
    const result = calculateGradeLabel(score);
    const badge = document.querySelector('.grade-badge-' + studentId);
    if (badge) {
        badge.className = 'badge grade-badge-' + studentId + ' px-2 py-1 ' + result.class;
        badge.innerText = result.label;
    }
}

function fillQuickScore(val) {
    if (!confirm('Bạn có chắc muốn điền điểm ' + val + ' cho tất cả sinh viên chưa có điểm?')) return;
    document.querySelectorAll('.score-input').forEach(input => {
        if (!input.value) {
            input.value = val;
            updateGradeBadge(input);
        }
    });
}

// Khởi chạy cập nhật màu sắc khi load
document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('.score-input').forEach(input => {
        if (input.value) {
            updateGradeBadge(input);
        }
    });
});
</script>
@endsection
