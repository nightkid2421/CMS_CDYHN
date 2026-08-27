@extends('layouts.admin')
@section('title', 'Xếp lịch thi')
@push('styles')
<style>
    .slot-grid { display:grid; gap:12px; }
    .slot-row { display:grid; grid-template-columns:1fr 160px 120px 120px; gap:12px; align-items:end; padding:12px; background:var(--glass-bg); border-radius:10px; }
    .slot-label { font-weight:700; font-size:14px; }
    .slot-time { font-size:12px; color:var(--text-muted); }
</style>
@endpush
@section('content')
<div class="page-header d-flex justify-between align-center">
    <div><h1 class="page-title">Xếp lịch thi</h1><p class="page-subtitle">Chọn môn → gán lớp/nhóm vào từng ca</p></div>
    <a href="{{ route('dao-tao.dt.exams.index') }}" class="btn btn-secondary"><i class="fa-solid fa-arrow-left"></i></a>
</div>

<div class="card" style="padding:24px;max-width:800px;">
    <form method="POST" action="{{ route('dao-tao.dt.exams.store') }}">@csrf

        <div class="d-flex gap-4">
            <div class="form-group" style="flex:2;">
                <label class="form-label">Phân công GD (Lớp - Môn - HK) <span class="required">*</span></label>
                <select name="class_subject_id" id="csSelect" class="form-select" required>
                    <option value="">— Chọn —</option>
                    @foreach($classSubjects as $cs)
                    <option value="{{ $cs->id }}"
                        data-groups='@json($cs->studentClass?->groups?->map(fn($g) => ["id" => $g->id, "name" => $g->display_name]) ?? [])'
                        {{ $preselected == $cs->id ? 'selected' : '' }}>
                        {{ $cs->studentClass?->display_name }} — {{ $cs->subject?->name }} ({{ $cs->semester?->display_name ?? '' }})
                    </option>
                    @endforeach
                </select>
            </div>
            <div class="form-group" style="flex:1;">
                <label class="form-label">Loại thi <span class="required">*</span></label>
                <select name="exam_type" class="form-select" required>
                    <option value="giua_ky">Giữa kỳ</option>
                    <option value="cuoi_ky" selected>Cuối kỳ</option>
                    <option value="phuc_khao">Phúc khảo</option>
                </select>
            </div>
        </div>

        <hr style="border-color:var(--border);margin:20px 0;">
        <h3 style="font-size:15px;font-weight:700;margin-bottom:16px;"><i class="fa-solid fa-clock" style="color:var(--primary);margin-right:8px;"></i> Phân ca thi — chọn lớp/nhóm cho mỗi ca</h3>

        <div class="slot-grid" id="slotGrid">
            @foreach(['ca1' => ['Ca 1 (Sáng)', '7:30 - 9:15'], 'ca2' => ['Ca 2 (Sáng)', '9:30 - 11:15'], 'ca3' => ['Ca 3 (Chiều)', '13:00 - 14:15'], 'ca4' => ['Ca 4 (Chiều)', '14:30 - 16:15']] as $slot => $info)
            <div class="slot-row">
                <div>
                    <div class="slot-label">{{ $info[0] }}</div>
                    <div class="slot-time">🕐 {{ $info[1] }}</div>
                </div>
                <div>
                    <label class="form-label" style="font-size:12px;">Lớp/Nhóm</label>
                    <select name="entries[{{ $slot }}][student_class_id]" class="form-select slot-class-select" data-slot="{{ $slot }}">
                        <option value="">— Bỏ qua —</option>
                        <option value="all">Cả lớp</option>
                    </select>
                </div>
                <div>
                    <label class="form-label" style="font-size:12px;">Phòng</label>
                    <input type="text" name="entries[{{ $slot }}][room]" class="form-input" placeholder="H201">
                </div>
                <div>
                    <label class="form-label" style="font-size:12px;">Ngày thi</label>
                    <input type="date" name="entries[{{ $slot }}][exam_date]" class="form-input slot-date">
                    <input type="hidden" name="entries[{{ $slot }}][exam_slot]" value="{{ $slot }}">
                </div>
            </div>
            @endforeach
        </div>

        <div class="form-group" style="margin-top:20px;">
            <label class="form-label">Giám thị</label>
            <select name="supervisor_ids[]" class="form-select" multiple style="min-height:80px;">
                @foreach($teachers as $t)
                <option value="{{ $t->id }}">{{ $t->full_name }}</option>
                @endforeach
            </select>
            <small style="color:var(--text-muted);">Giữ Ctrl để chọn nhiều</small>
        </div>

        <div class="form-group"><label class="form-label">Ghi chú</label><textarea name="note" class="form-input" rows="2"></textarea></div>

        <button type="submit" class="btn btn-primary"><i class="fa-solid fa-save"></i> Lưu lịch thi</button>
    </form>
</div>
@endsection

@push('scripts')
<script>
// Dynamic: khi chọn phân công, load nhóm con vào dropdown ca thi
document.getElementById('csSelect').addEventListener('change', function() {
    const opt = this.options[this.selectedIndex];
    const groups = JSON.parse(opt.dataset.groups || '[]');

    document.querySelectorAll('.slot-class-select').forEach(sel => {
        sel.innerHTML = '<option value="">— Bỏ qua —</option><option value="all">Cả lớp</option>';
        groups.forEach(g => {
            sel.innerHTML += `<option value="${g.id}">${g.name}</option>`;
        });
    });
});
document.getElementById('csSelect').dispatchEvent(new Event('change'));

// Auto-fill date: nếu nhập ngày ở Ca 1, copy sang các ca khác
document.querySelector('.slot-date').addEventListener('change', function() {
    const val = this.value;
    document.querySelectorAll('.slot-date').forEach(input => {
        if (!input.value) input.value = val;
    });
});

// Before submit: remove entries with "bỏ qua"
document.querySelector('form').addEventListener('submit', function(e) {
    document.querySelectorAll('.slot-class-select').forEach(sel => {
        if (sel.value === '') {
            // Disable inputs for this slot so they aren't submitted
            const row = sel.closest('.slot-row');
            row.querySelectorAll('input, select').forEach(el => el.disabled = true);
        } else if (sel.value === 'all') {
            sel.value = ''; // null = cả lớp
        }
    });
});
</script>
@endpush
