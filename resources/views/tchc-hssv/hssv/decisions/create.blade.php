@extends('layouts.admin')
@section('title', 'Tạo Quyết định')
@section('page-title', 'Tạo QĐ')
@section('breadcrumb')
    <a href="{{ route('dashboard') }}">Dashboard</a><span class="separator">/</span>
    <a href="{{ route('tchc-hssv.hssv.decisions.index') }}">Quyết định</a><span class="separator">/</span><span>Tạo mới</span>
@endsection
@section('content')
<div class="page-header"><h1 class="page-title">Tạo quyết định mới</h1></div>
<div class="card" style="max-width:600px;padding:24px;">
    <form method="POST" action="{{ route('tchc-hssv.hssv.decisions.store') }}">@csrf
        <div class="form-group"><label class="form-label">Sinh viên *</label>
            <select name="student_id" class="form-select" required><option value="">— Chọn sinh viên —</option>@foreach($students as $s)<option value="{{ $s->id }}" {{ old('student_id')==$s->id?'selected':'' }}>{{ $s->student_code }} — {{ $s->full_name }}</option>@endforeach</select></div>
        <div class="d-flex gap-4">
            <div class="form-group" style="flex:1;"><label class="form-label">Loại QĐ *</label>
                <select name="decision_type" class="form-select" required>
                    <option value="">— Chọn —</option>
                    <option value="bao_luu" {{ old('decision_type')=='bao_luu'?'selected':'' }}>Bảo lưu</option>
                    <option value="thoi_hoc" {{ old('decision_type')=='thoi_hoc'?'selected':'' }}>Thôi học</option>
                    <option value="dinh_chi" {{ old('decision_type')=='dinh_chi'?'selected':'' }}>Đình chỉ</option>
                    <option value="chuyen_truong" {{ old('decision_type')=='chuyen_truong'?'selected':'' }}>Chuyển trường</option>
                    <option value="khen_thuong" {{ old('decision_type')=='khen_thuong'?'selected':'' }}>Khen thưởng</option>
                    <option value="ky_luat" {{ old('decision_type')=='ky_luat'?'selected':'' }}>Kỷ luật</option>
                </select></div>
            <div class="form-group" style="flex:1;"><label class="form-label">Số QĐ</label><input type="text" name="decision_number" class="form-input" value="{{ old('decision_number') }}" placeholder="VD: QĐ-001/2024"></div>
        </div>
        <div class="d-flex gap-4">
            <div class="form-group" style="flex:1;"><label class="form-label">Ngày QĐ *</label><input type="date" name="decision_date" class="form-input" value="{{ old('decision_date', date('Y-m-d')) }}" required></div>
            <div class="form-group" style="flex:1;"><label class="form-label">Hiệu lực từ</label><input type="date" name="effective_from" class="form-input" value="{{ old('effective_from') }}"></div>
            <div class="form-group" style="flex:1;"><label class="form-label">Đến ngày</label><input type="date" name="effective_to" class="form-input" value="{{ old('effective_to') }}"></div>
        </div>
        <div class="form-group"><label class="form-label">Nội dung / Lý do *</label><textarea name="content" class="form-input" rows="4" required>{{ old('content') }}</textarea></div>
        <div class="d-flex gap-3" style="margin-top:20px;">
            <button type="submit" class="btn btn-primary"><i class="fa-solid fa-check"></i> Tạo QĐ</button>
            <a href="{{ route('tchc-hssv.hssv.decisions.index') }}" class="btn btn-secondary"><i class="fa-solid fa-arrow-left"></i> Quay lại</a>
        </div>
    </form>
</div>
@endsection
