@extends('layouts.admin')
@section('title', 'Sửa bộ tiêu chí')
@push('styles')
<style>.criteria-row{display:grid;grid-template-columns:1fr 80px 120px 40px;gap:8px;align-items:end;padding:12px;background:var(--glass-bg);border-radius:10px;margin-bottom:8px;}</style>
@endpush
@section('content')
<div class="page-header d-flex justify-between align-center">
    <h1 class="page-title">Sửa: {{ $set->name }}</h1>
    <a href="{{ route('tchc-hssv.tchc.evaluations.criteria') }}" class="btn btn-secondary"><i class="fa-solid fa-arrow-left"></i></a>
</div>
<div class="card" style="padding:24px;max-width:800px;">
    <form method="POST" action="{{ route('tchc-hssv.tchc.evaluations.criteria.update', $set) }}">@csrf @method('PUT')
        <div class="d-flex gap-4">
            <div class="form-group" style="flex:2;"><label class="form-label">Tên</label><input type="text" name="name" class="form-input" value="{{ $set->name }}" required></div>
            <div class="form-group" style="flex:1;"><label class="form-label">Năm</label><input type="number" name="year" class="form-input" value="{{ $set->year }}" required></div>
            <div class="form-group" style="flex:1;"><label class="form-label">Tháng</label><input type="number" name="month" class="form-input" value="{{ $set->month }}" min="1" max="12"></div>
        </div>
        <div class="form-group"><label class="form-label"><input type="checkbox" name="is_active" value="1" {{ $set->is_active ? 'checked' : '' }}> Đang hoạt động</label></div>
        <hr style="border-color:var(--border);margin:16px 0;">
        <div class="d-flex justify-between align-center" style="margin-bottom:12px;">
            <h3 style="font-size:15px;font-weight:700;"><i class="fa-solid fa-list-check" style="color:var(--primary);margin-right:8px;"></i> Tiêu chí</h3>
            <div><span style="font-size:13px;color:var(--text-muted);">Tổng: <strong id="totalScore">0</strong>đ</span>
            <button type="button" class="btn btn-sm btn-primary" onclick="addRow()" style="margin-left:8px;"><i class="fa-solid fa-plus"></i></button></div>
        </div>
        <div id="criteriaList">
            @foreach($set->criteria as $i => $c)
            <div class="criteria-row">
                <div><input type="hidden" name="criteria[{{ $i }}][id]" value="{{ $c->id }}">
                <input type="text" name="criteria[{{ $i }}][title]" class="form-input" value="{{ $c->title }}" required>
                <input type="text" name="criteria[{{ $i }}][description]" class="form-input" value="{{ $c->description }}" style="margin-top:4px;font-size:12px;" placeholder="Mô tả..."></div>
                <div><input type="number" name="criteria[{{ $i }}][max_score]" class="form-input score-input" value="{{ $c->max_score }}" min="1" max="100" required onchange="calcTotal()"></div>
                <div><input type="text" name="criteria[{{ $i }}][category]" class="form-input" value="{{ $c->category }}"></div>
                <div><button type="button" class="btn btn-sm btn-danger" onclick="this.closest('.criteria-row').remove();calcTotal();"><i class="fa-solid fa-trash"></i></button></div>
            </div>
            @endforeach
        </div>
        <button type="submit" class="btn btn-primary" style="margin-top:16px;"><i class="fa-solid fa-save"></i> Cập nhật</button>
    </form>
</div>
@endsection
@push('scripts')
<script>
let idx = {{ $set->criteria->count() }};
function addRow(){const h=`<div class="criteria-row"><div><input type="text" name="criteria[${idx}][title]" class="form-input" required><input type="text" name="criteria[${idx}][description]" class="form-input" placeholder="Mô tả..." style="margin-top:4px;font-size:12px;"></div><div><input type="number" name="criteria[${idx}][max_score]" class="form-input score-input" value="10" min="1" max="100" required onchange="calcTotal()"></div><div><input type="text" name="criteria[${idx}][category]" class="form-input"></div><div><button type="button" class="btn btn-sm btn-danger" onclick="this.closest('.criteria-row').remove();calcTotal();"><i class="fa-solid fa-trash"></i></button></div></div>`;document.getElementById('criteriaList').insertAdjacentHTML('beforeend',h);idx++;calcTotal();}
function calcTotal(){let t=0;document.querySelectorAll('.score-input').forEach(i=>t+=parseInt(i.value)||0);document.getElementById('totalScore').textContent=t;}
calcTotal();
</script>
@endpush
