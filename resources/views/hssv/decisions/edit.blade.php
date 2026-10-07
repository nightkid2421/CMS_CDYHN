@extends('layouts.admin')
@section('title', 'Chỉnh sửa Quyết định')
@section('page-title', 'Sửa QĐ')

@section('breadcrumb')
    <a href="{{ route('dashboard') }}">Dashboard</a><span class="separator">/</span>
    <a href="{{ route('tchc-hssv.hssv.decisions.index') }}">Quyết định</a><span class="separator">/</span>
    <span>Chỉnh sửa</span>
@endsection

@section('content')
<div class="card p-4 mx-auto" style="max-width:750px;">
    <div class="d-flex justify-between align-center mb-4 pb-2 border-bottom">
        <div>
            <h2 style="font-size:18px;font-weight:700;margin:0;color:var(--primary);">
                <i class="fa-solid fa-pen-to-square me-2"></i>Cập nhật Quyết định Sinh viên
            </h2>
            <p class="text-muted small mb-0 mt-1">Sinh viên: <strong>{{ $decision->student?->full_name }}</strong> ({{ $decision->student?->student_code }})</p>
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

    <form method="POST" action="{{ route('tchc-hssv.hssv.decisions.update', $decision) }}">
        @csrf
        @method('PUT')

        <div class="row g-3 mb-3">
            <div class="col-md-6">
                <label class="form-label fw-bold">Loại quyết định <span class="text-danger">*</span></label>
                <select name="decision_type_name" class="form-select" required>
                    <option value="bao_luu" {{ old('decision_type_name', $decision->decision_type_name) == 'bao_luu' ? 'selected' : '' }}>Bảo lưu kết quả học tập</option>
                    <option value="tro_lai_hoc" {{ old('decision_type_name', $decision->decision_type_name) == 'tro_lai_hoc' ? 'selected' : '' }}>Trở lại học sau bảo lưu</option>
                    <option value="thoi_hoc" {{ old('decision_type_name', $decision->decision_type_name) == 'thoi_hoc' ? 'selected' : '' }}>Buộc thôi học / Nghỉ học</option>
                    <option value="dinh_chi" {{ old('decision_type_name', $decision->decision_type_name) == 'dinh_chi' ? 'selected' : '' }}>Đình chỉ học tập</option>
                    <option value="chuyen_truong" {{ old('decision_type_name', $decision->decision_type_name) == 'chuyen_truong' ? 'selected' : '' }}>Chuyển trường</option>
                    <option value="tot_nghiep" {{ old('decision_type_name', $decision->decision_type_name) == 'tot_nghiep' ? 'selected' : '' }}>Công nhận tốt nghiệp</option>
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-bold">Số quyết định</label>
                <input type="text" name="decision_number" class="form-input" value="{{ old('decision_number', $decision->decision_number) }}">
            </div>
        </div>

        <div class="row g-3 mb-3">
            <div class="col-md-4">
                <label class="form-label fw-bold">Ngày ban hành QĐ <span class="text-danger">*</span></label>
                <input type="date" name="decision_date" class="form-input" value="{{ old('decision_date', $decision->decision_date?->format('Y-m-d')) }}" required>
            </div>
            <div class="col-md-4">
                <label class="form-label fw-bold">Hiệu lực từ ngày</label>
                <input type="date" name="effective_from" class="form-input" value="{{ old('effective_from', $decision->effective_from?->format('Y-m-d')) }}">
            </div>
            <div class="col-md-4">
                <label class="form-label fw-bold">Hiệu lực đến ngày</label>
                <input type="date" name="effective_to" class="form-input" value="{{ old('effective_to', $decision->effective_to?->format('Y-m-d')) }}">
            </div>
        </div>

        <div class="row g-3 mb-3">
            <div class="col-md-8">
                <label class="form-label fw-bold">Nội dung / Lý do ban hành <span class="text-danger">*</span></label>
                <textarea name="content" class="form-input" rows="3" required>{{ old('content', $decision->content) }}</textarea>
            </div>
            <div class="col-md-4">
                <label class="form-label fw-bold">Trạng thái <span class="text-danger">*</span></label>
                <select name="status" class="form-select" required>
                    <option value="da_duyet" {{ old('status', $decision->status) == 'da_duyet' ? 'selected' : '' }}>Đã duyệt (Hiệu lực)</option>
                    <option value="cho_duyet" {{ old('status', $decision->status) == 'cho_duyet' ? 'selected' : '' }}>Chờ duyệt</option>
                    <option value="du_thao" {{ old('status', $decision->status) == 'du_thao' ? 'selected' : '' }}>Dự thảo</option>
                    <option value="huy" {{ old('status', $decision->status) == 'huy' ? 'selected' : '' }}>Đã hủy</option>
                </select>
            </div>
        </div>

        <div class="d-flex justify-end gap-2">
            <a href="{{ route('tchc-hssv.hssv.decisions.index') }}" class="btn btn-secondary">Hủy bỏ</a>
            <button type="submit" class="btn btn-primary fw-bold px-4">
                <i class="fa-solid fa-save me-1"></i> Cập nhật Quyết định
            </button>
        </div>
    </form>
</div>
@endsection
