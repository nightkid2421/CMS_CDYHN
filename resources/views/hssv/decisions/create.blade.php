@extends('layouts.admin')
@section('title', 'Tạo Quyết định Sinh viên')
@section('page-title', 'Tạo QĐ')

@section('breadcrumb')
    <a href="{{ route('dashboard') }}">Dashboard</a><span class="separator">/</span>
    <a href="{{ route('tchc-hssv.hssv.decisions.index') }}">Quyết định</a><span class="separator">/</span>
    <span>Tạo mới</span>
@endsection

@section('content')
<div class="card p-4 mx-auto" style="max-width:750px;">
    <div class="d-flex justify-between align-center mb-4 pb-2 border-bottom">
        <div>
            <h2 style="font-size:18px;font-weight:700;margin:0;color:var(--primary);">
                <i class="fa-solid fa-file-contract me-2"></i>Tạo Quyết định Hành chính Sinh viên
            </h2>
            <p class="text-muted small mb-0 mt-1">Ban hành quyết định Bảo lưu, Thôi học, Đình chỉ, Trở lại học...</p>
        </div>
        <a href="{{ route('tchc-hssv.hssv.decisions.index') }}" class="btn btn-sm btn-outline-secondary">
            <i class="fa-solid fa-arrow-left me-1"></i> Quay lại
        </a>
    </div>

    @if ($errors->any())
    <div class="alert alert-danger mb-4">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <form method="POST" action="{{ route('tchc-hssv.hssv.decisions.store') }}">
        @csrf

        <div class="mb-3">
            <label class="form-label fw-bold">Sinh viên nhận quyết định <span class="text-danger">*</span></label>
            <select name="student_id" class="form-select select2" required>
                <option value="">— Chọn sinh viên —</option>
                @foreach($students as $s)
                <option value="{{ $s->id }}" {{ (old('student_id', $selectedStudent?->id) == $s->id) ? 'selected' : '' }}>
                    {{ $s->student_code }} — {{ $s->full_name }} ({{ $s->studentClass?->display_name ?? 'K26 Chưa phân lớp' }} - {{ $s->batch?->name }})
                </option>
                @endforeach
            </select>
        </div>

        <div class="row g-3 mb-3">
            <div class="col-md-6">
                <label class="form-label fw-bold">Loại quyết định <span class="text-danger">*</span></label>
                <select name="decision_type_name" class="form-select" required>
                    <option value="">— Chọn loại quyết định —</option>
                    <option value="bao_luu" {{ old('decision_type_name', old('decision_type')) == 'bao_luu' ? 'selected' : '' }}>Bảo lưu kết quả học tập</option>
                    <option value="tro_lai_hoc" {{ old('decision_type_name', old('decision_type')) == 'tro_lai_hoc' ? 'selected' : '' }}>Trở lại học sau bảo lưu</option>
                    <option value="thoi_hoc" {{ old('decision_type_name', old('decision_type')) == 'thoi_hoc' ? 'selected' : '' }}>Buộc thôi học / Nghỉ học</option>
                    <option value="dinh_chi" {{ old('decision_type_name', old('decision_type')) == 'dinh_chi' ? 'selected' : '' }}>Đình chỉ học tập</option>
                    <option value="chuyen_truong" {{ old('decision_type_name', old('decision_type')) == 'chuyen_truong' ? 'selected' : '' }}>Chuyển trường</option>
                    <option value="tot_nghiep" {{ old('decision_type_name', old('decision_type')) == 'tot_nghiep' ? 'selected' : '' }}>Công nhận tốt nghiệp</option>
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-bold">Số quyết định</label>
                <input type="text" name="decision_number" class="form-input" placeholder="VD: 156/QĐ-CĐYHN" value="{{ old('decision_number') }}">
            </div>
        </div>

        <div class="row g-3 mb-3">
            <div class="col-md-4">
                <label class="form-label fw-bold">Ngày ban hành QĐ <span class="text-danger">*</span></label>
                <input type="date" name="decision_date" class="form-input" value="{{ old('decision_date', date('Y-m-d')) }}" required>
            </div>
            <div class="col-md-4">
                <label class="form-label fw-bold">Hiệu lực từ ngày</label>
                <input type="date" name="effective_from" class="form-input" value="{{ old('effective_from', date('Y-m-d')) }}">
            </div>
            <div class="col-md-4">
                <label class="form-label fw-bold">Hiệu lực đến ngày</label>
                <input type="date" name="effective_to" class="form-input" value="{{ old('effective_to') }}">
            </div>
        </div>

        <div class="mb-4">
            <label class="form-label fw-bold">Nội dung / Lý do ban hành <span class="text-danger">*</span></label>
            <textarea name="content" class="form-input" rows="4" placeholder="VD: Căn cứ đơn xin bảo lưu học tập của sinh viên vì lý do việc gia đình..." required>{{ old('content') }}</textarea>
        </div>

        <div class="d-flex justify-end gap-2">
            <a href="{{ route('tchc-hssv.hssv.decisions.index') }}" class="btn btn-secondary">Hủy bỏ</a>
            <button type="submit" class="btn btn-primary fw-bold px-4">
                <i class="fa-solid fa-check me-1"></i> Lưu Quyết định
            </button>
        </div>
    </form>
</div>
@endsection
