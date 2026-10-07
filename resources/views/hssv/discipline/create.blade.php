@extends('layouts.admin')
@section('title', 'Thêm Quyết định Kỷ luật')
@section('page-title', 'Tạo quyết định kỷ luật')

@section('breadcrumb')
    <a href="{{ route('dashboard') }}">Dashboard</a><span class="separator">/</span>
    <a href="{{ route('tchc-hssv.hssv.dashboard') }}">HSSV</a><span class="separator">/</span>
    <a href="{{ route('tchc-hssv.hssv.discipline.index') }}">Kỷ luật</a><span class="separator">/</span>
    <span>Thêm mới</span>
@endsection

@section('content')
<div class="card p-4 mx-auto" style="max-width:800px;">
    <div class="d-flex justify-between align-center mb-4 pb-2 border-bottom">
        <div>
            <h2 style="font-size:18px;font-weight:700;margin:0;color:#dc2626;">
                <i class="fa-solid fa-gavel me-2"></i>Tạo Quyết định Kỷ luật Sinh viên
            </h2>
            <p class="text-muted small mb-0 mt-1">Căn cứ Quy chế Công tác Học sinh - Sinh viên</p>
        </div>
        <a href="{{ route('tchc-hssv.hssv.discipline.index') }}" class="btn btn-sm btn-outline-secondary">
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

    <form method="POST" action="{{ route('tchc-hssv.hssv.discipline.store') }}">
        @csrf

        <div class="mb-3">
            <label class="form-label fw-bold">Chọn Sinh viên bị xử lý <span class="text-danger">*</span></label>
            <select name="student_id" class="form-select select2" required>
                <option value="">— Chọn sinh viên —</option>
                @foreach($students as $st)
                <option value="{{ $st->id }}" {{ (old('student_id', $selectedStudent?->id) == $st->id) ? 'selected' : '' }}>
                    {{ $st->student_code }} — {{ $st->full_name }} ({{ $st->studentClass?->display_name ?? 'K26 Chưa phân lớp' }} - {{ $st->batch?->name }})
                </option>
                @endforeach
            </select>
        </div>

        <div class="row g-3 mb-3">
            <div class="col-md-6">
                <label class="form-label fw-bold">Mức độ kỷ luật <span class="text-danger">*</span></label>
                <select name="type" class="form-select" required>
                    <option value="canh_bao" {{ old('type') == 'canh_bao' ? 'selected' : '' }}>Cảnh báo học vụ</option>
                    <option value="khien_trach" {{ old('type') == 'khien_trach' ? 'selected' : '' }}>Khiển trách</option>
                    <option value="canh_cao" {{ old('type') == 'canh_cao' ? 'selected' : '' }}>Cảnh cáo</option>
                    <option value="dinh_chi" {{ old('type') == 'dinh_chi' ? 'selected' : '' }}>Đình chỉ học tập</option>
                    <option value="xoa_ten" {{ old('type') == 'xoa_ten' ? 'selected' : '' }}>Buộc thôi học / Xóa tên</option>
                </select>
                <small class="text-muted d-block mt-1">Chọn "Đình chỉ" hoặc "Xóa tên" sẽ tự động cập nhật trạng thái hồ sơ của sinh viên.</small>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-bold">Số quyết định</label>
                <input type="text" name="decision_number" class="form-input" placeholder="VD: 125/QĐ-CĐYHN" value="{{ old('decision_number') }}">
            </div>
        </div>

        <div class="row g-3 mb-3">
            <div class="col-md-4">
                <label class="form-label fw-bold">Ngày ban hành QĐ</label>
                <input type="date" name="decision_date" class="form-input" value="{{ old('decision_date', date('Y-m-d')) }}">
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

        <div class="mb-3">
            <label class="form-label fw-bold">Lý do / Hành vi vi phạm <span class="text-danger">*</span></label>
            <input type="text" name="reason" class="form-input" placeholder="VD: Nghỉ học không phép quá số tiết quy định, gian lận thi cử..." value="{{ old('reason') }}" required>
        </div>

        <div class="mb-4">
            <label class="form-label fw-bold">Nội dung chi tiết quyết định</label>
            <textarea name="content" class="form-input" rows="4" placeholder="Trích yếu nội dung quyết định và các điều khoản thi hành...">{{ old('content') }}</textarea>
        </div>

        <div class="d-flex justify-end gap-2">
            <a href="{{ route('tchc-hssv.hssv.discipline.index') }}" class="btn btn-secondary">Hủy bỏ</a>
            <button type="submit" class="btn btn-danger">
                <i class="fa-solid fa-check me-1"></i> Lưu Quyết định Kỷ luật
            </button>
        </div>
    </form>
</div>
@endsection
