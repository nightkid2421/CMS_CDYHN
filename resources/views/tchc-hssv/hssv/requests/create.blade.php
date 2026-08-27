@extends('layouts.admin')
@section('title', 'Tạo đơn từ')
@section('page-title', 'Tạo đơn')
@section('breadcrumb')
    <a href="{{ route('dashboard') }}">Dashboard</a><span class="separator">/</span>
    <a href="{{ route('tchc-hssv.hssv.requests.index') }}">Đơn từ SV</a><span class="separator">/</span><span>Tạo mới</span>
@endsection
@section('content')
<div class="page-header"><h1 class="page-title">Tạo đơn từ mới</h1></div>
<div class="card" style="max-width:600px;padding:24px;">
    <form method="POST" action="{{ route('tchc-hssv.hssv.requests.store') }}">@csrf
        <div class="form-group"><label class="form-label">Sinh viên *</label>
            <select name="student_id" class="form-select" required><option value="">— Chọn —</option>@foreach($students as $s)<option value="{{ $s->id }}" {{ old('student_id')==$s->id?'selected':'' }}>{{ $s->student_code }} — {{ $s->full_name }}</option>@endforeach</select></div>
        <div class="d-flex gap-4">
            <div class="form-group" style="flex:1;"><label class="form-label">Loại đơn *</label>
                <select name="request_type" class="form-select" required><option value="">—</option>
                    <option value="xin_phep" {{ old('request_type')=='xin_phep'?'selected':'' }}>Đơn xin phép</option>
                    <option value="bao_luu" {{ old('request_type')=='bao_luu'?'selected':'' }}>Đơn bảo lưu</option>
                    <option value="xin_nghi" {{ old('request_type')=='xin_nghi'?'selected':'' }}>Đơn xin nghỉ</option>
                    <option value="khieu_nai" {{ old('request_type')=='khieu_nai'?'selected':'' }}>Đơn khiếu nại</option>
                    <option value="khac" {{ old('request_type')=='khac'?'selected':'' }}>Khác</option>
                </select></div>
            <div class="form-group" style="flex:1;"><label class="form-label">Ngày nộp *</label><input type="date" name="submitted_date" class="form-input" value="{{ old('submitted_date', date('Y-m-d')) }}" required></div>
        </div>
        <div class="form-group"><label class="form-label">Nội dung *</label><textarea name="content" class="form-input" rows="4" required>{{ old('content') }}</textarea></div>
        <div class="d-flex gap-3" style="margin-top:20px;">
            <button type="submit" class="btn btn-primary"><i class="fa-solid fa-check"></i> Tạo đơn</button>
            <a href="{{ route('tchc-hssv.hssv.requests.index') }}" class="btn btn-secondary"><i class="fa-solid fa-arrow-left"></i> Quay lại</a>
        </div>
    </form>
</div>
@endsection
