@extends('layouts.admin')

@section('title', 'Xếp lịch HK — ' . $studentClass->name)
@section('page-title', 'Xếp lịch học kỳ')

@section('breadcrumb')
    <a href="{{ route('dao-tao.dt.class-subjects.index') }}" style="color:var(--primary);text-decoration:none;font-size:13px;">Phân công GD</a>
    <span style="color:var(--text-muted);font-size:13px;"> / {{ $studentClass->name }}</span>
@endsection

@section('content')
<div style="display:flex;flex-direction:column;gap:16px;">

    @if(session('success'))
    <div style="padding:12px 18px;border-radius:8px;background:#d1fae5;color:#065f46;border:1px solid #6ee7b7;font-size:13px;">
        <i class="fa-solid fa-check-circle"></i> {{ session('success') }}
    </div>
    @endif
    @if(session('error'))
    <div style="padding:12px 18px;border-radius:8px;background:#fee2e2;color:#991b1b;border:1px solid #fca5a5;font-size:13px;">
        <i class="fa-solid fa-exclamation-circle"></i> {{ session('error') }}
    </div>
    @endif

    {{-- Header --}}
    <div class="card" style="padding:16px 22px;">
        <div class="d-flex justify-between align-center">
            <div>
                <h2 style="margin:0;font-size:18px;font-weight:700;">Xếp môn học kỳ — {{ $studentClass->name }}</h2>
                <div style="color:var(--text-muted);font-size:13px;margin-top:4px;">
                    @if($trainingProgram)
                        CTĐT: {{ $trainingProgram->name }} ·
                    @else
                        <span style="color:#d97706;">⚠ Chưa gán CTĐT — hiện tất cả môn liên quan</span> ·
                    @endif
                    {{ $programSubjects->count() }} môn ·
                    {{ $semesters->count() }} học kỳ
                </div>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('dao-tao.dt.class-subjects.index') }}" class="btn btn-secondary" style="font-size:13px;">
                    <i class="fa-solid fa-arrow-left"></i> Quay lại
                </a>
            </div>
        </div>
    </div>

    {{-- Bảng xếp lịch --}}
    <form method="POST" action="/dao-tao/dao-tao/phan-cong/xep-lich/{{ $studentClass->id }}">
        @csrf
        <div class="card p-0" style="overflow-x:auto;">
            <table class="data-table" style="min-width:100%;border-collapse:collapse;font-size:13px;">
                <thead>
                    <tr style="background:#f8c944;color:#333;">
                        <th style="padding:10px 12px;min-width:40px;text-align:center;">#</th>
                        <th style="padding:10px 12px;min-width:80px;">Mã MH</th>
                        <th style="padding:10px 12px;min-width:200px;">Tên môn học</th>
                        <th style="padding:10px 12px;min-width:60px;text-align:center;">TC</th>
                        <th style="padding:10px 12px;min-width:70px;">Loại</th>
                        @if($trainingProgram)
                        <th style="padding:10px 12px;min-width:90px;">HK gợi ý</th>
                        @endif
                        <th style="padding:10px 12px;min-width:180px;">Xếp vào HK</th>
                        <th style="padding:10px 12px;min-width:80px;text-align:center;">Trạng thái</th>
                    </tr>
                </thead>
                <tbody>
                    @php $idx = 0; @endphp
                    @foreach($programSubjects as $subject)
                    @php
                        $idx++;
                        // Tìm xem đã được xếp HK nào chưa
                        $assignedSemester = null;
                        $hasGrades = false;
                        $csAssigns = $assignedBySubject[$subject->id] ?? collect();
                        if ($csAssigns->isNotEmpty()) {
                            $firstCS = $csAssigns->first();
                            $assignedSemester = $semesters->firstWhere('id', $firstCS->semester_id);
                            $hasGrades = $firstCS->grades()->exists();
                        }
                    @endphp
                    <tr style="{{ $assignedSemester ? 'background:#f0fdf4;' : '' }}">
                        <td style="padding:8px 12px;text-align:center;color:var(--text-muted);">{{ $idx }}</td>
                        <td style="padding:8px 12px;font-weight:600;">{{ $subject->code }}</td>
                        <td style="padding:8px 12px;" title="{{ $subject->name }}">
                            {{ $subject->name }}
                        </td>
                        <td style="padding:8px 12px;text-align:center;">{{ $subject->credits }}</td>
                        <td style="padding:8px 12px;">
                            <span style="font-size:11px;padding:2px 8px;border-radius:4px;background:{{ $subject->subject_type === 'bat_buoc' ? '#dbeafe' : '#fef3c7' }};color:{{ $subject->subject_type === 'bat_buoc' ? '#1e40af' : '#92400e' }};">
                                {{ $subject->subject_type_label ?? $subject->subject_type }}
                            </span>
                        </td>
                        @if($trainingProgram)
                        <td style="padding:8px 12px;font-size:12px;color:var(--text-muted);">
                            @if($subject->pivot && $subject->pivot->semester_order)
                                HK {{ $subject->pivot->semester_order }}
                            @else
                                —
                            @endif
                        </td>
                        @endif
                        <td style="padding:8px 12px;">
                            <select name="semester_select[{{ $subject->id }}]"
                                    class="semester-select"
                                    data-subject-id="{{ $subject->id }}"
                                    style="width:100%;padding:6px 10px;border:1px solid #d1d5db;border-radius:6px;font-size:12px;background:white;"
                                    {{ $hasGrades ? 'disabled' : '' }}>
                                <option value="">— Chưa xếp —</option>
                                @foreach($semesters as $sem)
                                <option value="{{ $sem->id }}" {{ $assignedSemester && $assignedSemester->id == $sem->id ? 'selected' : '' }}>
                                    {{ $sem->display_name }}
                                </option>
                                @endforeach
                            </select>
                        </td>
                        <td style="padding:8px 12px;text-align:center;">
                            @if($hasGrades)
                                <span style="font-size:11px;padding:2px 8px;border-radius:4px;background:#d1fae5;color:#065f46;">🔒 Có điểm</span>
                            @elseif($assignedSemester)
                                <span style="font-size:11px;padding:2px 8px;border-radius:4px;background:#dbeafe;color:#1e40af;">✓ Đã xếp</span>
                            @else
                                <span style="font-size:11px;color:var(--text-muted);">—</span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{-- Hidden fields for actual submission --}}
        <div id="hiddenAssignments"></div>

        <div style="display:flex;justify-content:space-between;align-items:center;margin-top:8px;">
            <div style="font-size:12px;color:var(--text-muted);">
                💡 Chọn HK cho từng môn → Lưu. Môn đã có điểm không thể thay đổi.
            </div>
            <button type="submit" class="btn btn-primary" onclick="return buildAssignments();">
                <i class="fa-solid fa-save"></i> Lưu xếp lịch
            </button>
        </div>
    </form>

</div>

<script>
function buildAssignments() {
    const container = document.getElementById('hiddenAssignments');
    container.innerHTML = '';
    let idx = 0;
    document.querySelectorAll('.semester-select').forEach(sel => {
        if (sel.value && !sel.disabled) {
            const subjectId = sel.dataset.subjectId;
            container.innerHTML += `<input type="hidden" name="assignments[${idx}][subject_id]" value="${subjectId}">`;
            container.innerHTML += `<input type="hidden" name="assignments[${idx}][semester_id]" value="${sel.value}">`;
            idx++;
        }
        // Cũng gửi các môn đã có điểm (disabled) để không bị xóa
        if (sel.value && sel.disabled) {
            const subjectId = sel.dataset.subjectId;
            container.innerHTML += `<input type="hidden" name="assignments[${idx}][subject_id]" value="${subjectId}">`;
            container.innerHTML += `<input type="hidden" name="assignments[${idx}][semester_id]" value="${sel.value}">`;
            idx++;
        }
    });
    return true;
}
</script>
@endsection
