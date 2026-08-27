@extends('layouts.admin')
@section('title', 'Tạo bộ tiêu chí')
@push('styles')
<style>
    .criteria-row { display:grid; grid-template-columns:1fr 80px 120px 40px; gap:8px; align-items:end; padding:12px; background:var(--glass-bg); border-radius:10px; margin-bottom:8px; }
    .criteria-row .form-input, .criteria-row .form-select { margin:0; }
</style>
@endpush
@section('content')
<div class="page-header"><h1 class="page-title">Tạo bộ tiêu chí đánh giá</h1></div>
<div class="card" style="padding:24px;max-width:800px;">
    <form method="POST" action="{{ route('tchc-hssv.tchc.evaluations.criteria.store') }}" id="criteriaForm">@csrf
        <div class="d-flex gap-4">
            <div class="form-group" style="flex:2;"><label class="form-label">Tên bộ tiêu chí <span class="required">*</span></label><input type="text" name="name" class="form-input" placeholder="VD: Đánh giá CB hàng tháng 2025" required></div>
            <div class="form-group" style="flex:1;"><label class="form-label">Năm <span class="required">*</span></label><input type="number" name="year" class="form-input" value="{{ date('Y') }}" required></div>
            <div class="form-group" style="flex:1;"><label class="form-label">Tháng</label><input type="number" name="month" class="form-input" min="1" max="12" placeholder="Để trống = cả năm"></div>
        </div>

        <hr style="border-color:var(--border);margin:20px 0;">
        <div class="d-flex justify-between align-center" style="margin-bottom:12px;">
            <h3 style="font-size:15px;font-weight:700;"><i class="fa-solid fa-list-check" style="color:var(--primary);margin-right:8px;"></i> Tiêu chí đánh giá</h3>
            <div>
                <span style="font-size:13px;color:var(--text-muted);">Tổng: <strong id="totalScore">0</strong> điểm</span>
                <button type="button" class="btn btn-sm btn-primary" onclick="addRow()" style="margin-left:12px;"><i class="fa-solid fa-plus"></i> Thêm</button>
            </div>
        </div>

        <div id="criteriaList">
            {{-- Pre-fill 4 mẫu --}}
            @foreach([
                ['Chấp hành nội quy, kỷ luật lao động', 20, 'Ý thức'],
                ['Hoàn thành nhiệm vụ được giao', 35, 'Công việc'],
                ['Phối hợp, tinh thần đồng đội', 25, 'Phối hợp'],
                ['Sáng tạo, cải tiến trong công việc', 20, 'Phát triển'],
            ] as $i => $c)
            <div class="criteria-row" data-index="{{ $i }}">
                <div>
                    <label class="form-label" style="font-size:12px;">Tiêu chí {{ $i+1 }}</label>
                    <input type="text" name="criteria[{{ $i }}][title]" class="form-input" value="{{ $c[0] }}" required>
                    <input type="hidden" name="criteria[{{ $i }}][category]" value="{{ $c[2] }}">
                    <input type="text" name="criteria[{{ $i }}][description]" class="form-input" placeholder="Mô tả chi tiết..." style="margin-top:4px;font-size:12px;">
                </div>
                <div>
                    <label class="form-label" style="font-size:12px;">Điểm tối đa</label>
                    <input type="number" name="criteria[{{ $i }}][max_score]" class="form-input score-input" value="{{ $c[1] }}" min="1" max="100" required onchange="calcTotal()">
                </div>
                <div>
                    <label class="form-label" style="font-size:12px;">Nhóm</label>
                    <input type="text" name="criteria[{{ $i }}][category]" class="form-input" value="{{ $c[2] }}" placeholder="VD: Ý thức">
                </div>
                <div><button type="button" class="btn btn-sm btn-danger" onclick="this.closest('.criteria-row').remove();calcTotal();" style="margin-bottom:4px;"><i class="fa-solid fa-trash"></i></button></div>
            </div>
            @endforeach
        </div>

        <button type="submit" class="btn btn-primary" style="margin-top:16px;"><i class="fa-solid fa-save"></i> Lưu bộ tiêu chí</button>
    </form>
</div>
@endsection
@push('scripts')
<script>
let idx = 4;
function addRow() {
    const html = `<div class="criteria-row" data-index="${idx}">
        <div><label class="form-label" style="font-size:12px;">Tiêu chí ${idx+1}</label>
        <input type="text" name="criteria[${idx}][title]" class="form-input" required>
        <input type="text" name="criteria[${idx}][description]" class="form-input" placeholder="Mô tả..." style="margin-top:4px;font-size:12px;"></div>
        <div><label class="form-label" style="font-size:12px;">Điểm tối đa</label>
        <input type="number" name="criteria[${idx}][max_score]" class="form-input score-input" value="10" min="1" max="100" required onchange="calcTotal()"></div>
        <div><label class="form-label" style="font-size:12px;">Nhóm</label>
        <input type="text" name="criteria[${idx}][category]" class="form-input"></div>
        <div><button type="button" class="btn btn-sm btn-danger" onclick="this.closest('.criteria-row').remove();calcTotal();" style="margin-bottom:4px;"><i class="fa-solid fa-trash"></i></button></div>
    </div>`;
    document.getElementById('criteriaList').insertAdjacentHTML('beforeend', html);
    idx++;
    calcTotal();
}
function calcTotal() {
    let total = 0;
    document.querySelectorAll('.score-input').forEach(i => total += parseInt(i.value) || 0);
    document.getElementById('totalScore').textContent = total;
}
calcTotal();
</script>
@endpush
