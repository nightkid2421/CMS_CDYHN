@extends('layouts.admin')
@section('title', 'Thêm giờ học')
@section('content')
<div class="page-header d-flex justify-between align-center">
    <div><h1 class="page-title">Thêm vào TKB</h1></div>
    <a href="{{ route('dao-tao.dt.timetable.index') }}" class="btn btn-secondary"><i class="fa-solid fa-arrow-left"></i></a>
</div>

<div class="card" style="padding:24px;max-width:600px;">
    <form method="POST" action="{{ route('dao-tao.dt.timetable.store') }}">@csrf

        <div class="form-group">
            <label class="form-label">Phân công GD (Lớp - Môn - HK) <span class="required">*</span></label>
            <select name="class_subject_id" id="classSubjectSelect" class="form-select" required>
                <option value="">— Chọn —</option>
                @foreach($classSubjects as $cs)
                <option value="{{ $cs->id }}"
                    data-class-id="{{ $cs->student_class_id }}"
                    data-class-name="{{ $cs->studentClass?->display_name }}"
                    data-groups='@json($cs->studentClass?->groups?->map(fn($g) => ["id" => $g->id, "name" => $g->display_name]) ?? [])'
                    {{ ($preClassSubject?->id ?? '') == $cs->id ? 'selected' : '' }}>
                    {{ $cs->studentClass?->display_name ?? '?' }} — {{ $cs->subject?->name }} ({{ $cs->semester?->display_name ?? '' }})
                </option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label class="form-label">Áp dụng cho</label>
            <select name="student_class_id" id="subGroupSelect" class="form-select">
                <option value="">Cả lớp (tất cả nhóm)</option>
            </select>
            <small style="color:var(--text-muted);">Lý thuyết = cả lớp · Thực hành = chọn nhóm</small>
        </div>

        <div class="d-flex gap-4">
            <div class="form-group" style="flex:1;">
                <label class="form-label">Thứ <span class="required">*</span></label>
                <select name="day_of_week" class="form-select" required>
                    @foreach([2=>'Thứ 2',3=>'Thứ 3',4=>'Thứ 4',5=>'Thứ 5',6=>'Thứ 6',7=>'Thứ 7'] as $d=>$l)
                    <option value="{{ $d }}">{{ $l }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group" style="flex:1;">
                <label class="form-label">Buổi <span class="required">*</span></label>
                <select name="session" class="form-select" required>
                    <option value="sang">🌅 Sáng (7:30 - 11:15)</option>
                    <option value="chieu">🌇 Chiều (13:00 - 16:15)</option>
                </select>
            </div>
        </div>

        <div class="d-flex gap-4">
            <div class="form-group" style="flex:1;">
                <label class="form-label">Loại <span class="required">*</span></label>
                <select name="lesson_type" class="form-select" required>
                    <option value="ly_thuyet">📖 Lý thuyết</option>
                    <option value="thuc_hanh">🔧 Thực hành</option>
                </select>
            </div>
            <div class="form-group" style="flex:1;">
                <label class="form-label">Phòng</label>
                <input type="text" name="room" class="form-input" placeholder="VD: H201">
            </div>
        </div>

        <div class="d-flex gap-4">
            <div class="form-group" style="flex:1;">
                <label class="form-label">Giờ bắt đầu</label>
                <input type="time" name="time_start" class="form-input">
            </div>
            <div class="form-group" style="flex:1;">
                <label class="form-label">Giờ kết thúc</label>
                <input type="time" name="time_end" class="form-input">
            </div>
        </div>

        <div class="d-flex gap-4">
            <div class="form-group" style="flex:1;">
                <label class="form-label">Từ ngày</label>
                <input type="date" name="effective_date" class="form-input">
            </div>
            <div class="form-group" style="flex:1;">
                <label class="form-label">Đến ngày</label>
                <input type="date" name="end_date" class="form-input">
            </div>
        </div>

        <div class="form-group"><label class="form-label">Ghi chú</label><textarea name="note" class="form-input" rows="2"></textarea></div>

        <button type="submit" class="btn btn-primary"><i class="fa-solid fa-save"></i> Lưu</button>
    </form>
</div>
@endsection

@push('scripts')
<script>
document.getElementById('classSubjectSelect').addEventListener('change', function() {
    const opt = this.options[this.selectedIndex];
    const groups = JSON.parse(opt.dataset.groups || '[]');
    const sel = document.getElementById('subGroupSelect');
    sel.innerHTML = '<option value="">Cả lớp (tất cả nhóm)</option>';
    groups.forEach(g => {
        sel.innerHTML += `<option value="${g.id}">${g.name}</option>`;
    });
});
// Trigger on load
document.getElementById('classSubjectSelect').dispatchEvent(new Event('change'));
</script>
@endpush
