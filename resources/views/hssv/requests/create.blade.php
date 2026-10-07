@extends('layouts.admin')
@section('title', 'Tiếp nhận Đơn / Yêu cầu Sinh viên')
@section('page-title', 'Tạo Đơn / Yêu cầu')

@section('breadcrumb')
    <a href="{{ route('dashboard') }}">Dashboard</a><span class="separator">/</span>
    <a href="{{ route('tchc-hssv.hssv.requests.index') }}">Đơn từ SV</a><span class="separator">/</span>
    <span>Tạo mới</span>
@endsection

@section('content')
<div class="card p-4 mx-auto" style="max-width:700px;">
    <div class="d-flex justify-between align-center mb-4 pb-2 border-bottom">
        <div>
            <h2 style="font-size:18px;font-weight:700;margin:0;color:var(--primary);">
                <i class="fa-solid fa-envelope-open-text me-2"></i>Tiếp nhận Đơn / Yêu cầu Sinh viên
            </h2>
            <p class="text-muted small mb-0 mt-1">Ghi nhận đề xuất cấp giấy xác nhận, bảng điểm, khiếu nại...</p>
        </div>
        <a href="{{ route('tchc-hssv.hssv.requests.index') }}" class="btn btn-sm btn-outline-secondary">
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

    <form method="POST" action="{{ route('tchc-hssv.hssv.requests.store') }}">
        @csrf

        <div class="mb-3">
            <label class="form-label fw-bold">Sinh viên gửi yêu cầu <span class="text-danger">*</span></label>
            <select name="student_id" class="form-select select2" required>
                <option value="">— Chọn sinh viên —</option>
                @foreach($students as $s)
                <option value="{{ $s->id }}" {{ old('student_id') == $s->id ? 'selected' : '' }}>
                    {{ $s->student_code }} — {{ $s->full_name }} ({{ $s->studentClass?->display_name ?? 'K26 Chưa phân lớp' }} - {{ $s->batch?->name }})
                </option>
                @endforeach
            </select>
        </div>

        <div class="row g-3 mb-3">
            <div class="col-md-6">
                <label class="form-label fw-bold">Loại đơn / Yêu cầu <span class="text-danger">*</span></label>
                <select name="request_type" class="form-select" required>
                    <option value="Giấy xác nhận SV" {{ old('request_type') == 'Giấy xác nhận SV' ? 'selected' : '' }}>Xin giấy xác nhận SV</option>
                    <option value="Giấy xác nhận vay vốn" {{ old('request_type') == 'Giấy xác nhận vay vốn' ? 'selected' : '' }}>Giấy xác nhận vay vốn HSSV</option>
                    <option value="Cấp lại thẻ SV" {{ old('request_type') == 'Cấp lại thẻ SV' ? 'selected' : '' }}>Cấp lại thẻ sinh viên</option>
                    <option value="Đơn xin bảo lưu" {{ old('request_type') == 'Đơn xin bảo lưu' ? 'selected' : '' }}>Đơn xin bảo lưu</option>
                    <option value="Đơn xin nghỉ học có phép" {{ old('request_type') == 'Đơn xin nghỉ học có phép' ? 'selected' : '' }}>Đơn xin nghỉ học có phép</option>
                    <option value="Đơn khiếu nại / Kiến nghị" {{ old('request_type') == 'Đơn khiếu nại / Kiến nghị' ? 'selected' : '' }}>Khiếu nại / Kiến nghị</option>
                    <option value="Khác" {{ old('request_type') == 'Khác' ? 'selected' : '' }}>Khác</option>
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-bold">Hạn xử lý (Deadline)</label>
                <input type="date" name="deadline" class="form-input" value="{{ old('deadline') }}">
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label fw-bold">Tiêu đề yêu cầu <span class="text-danger">*</span></label>
            <input type="text" name="subject" class="form-input" placeholder="VD: Xin cấp giấy xác nhận SV tạm hoãn NVQS..." value="{{ old('subject') }}" required>
        </div>

        <div class="mb-4">
            <label class="form-label fw-bold">Nội dung chi tiết</label>
            <textarea name="content" class="form-input" rows="4" placeholder="Mô tả chi tiết nội dung sinh viên yêu cầu...">{{ old('content') }}</textarea>
        </div>

        <div class="d-flex justify-end gap-2">
            <a href="{{ route('tchc-hssv.hssv.requests.index') }}" class="btn btn-secondary">Hủy bỏ</a>
            <button type="submit" class="btn btn-primary px-4 fw-bold">
                <i class="fa-solid fa-check me-1"></i> Tiếp nhận Yêu cầu
            </button>
        </div>
    </form>
</div>
@endsection
