@extends('layouts.admin')
@section('title', 'Thêm Khen thưởng Sinh viên')
@section('page-title', 'Tạo khen thưởng / học bổng')

@section('breadcrumb')
    <a href="{{ route('dashboard') }}">Dashboard</a><span class="separator">/</span>
    <a href="{{ route('tchc-hssv.hssv.dashboard') }}">HSSV</a><span class="separator">/</span>
    <a href="{{ route('tchc-hssv.hssv.rewards.index') }}">Khen thưởng</a><span class="separator">/</span>
    <span>Thêm mới</span>
@endsection

@section('content')
<div class="card p-4 mx-auto" style="max-width:800px;">
    <div class="d-flex justify-between align-center mb-4 pb-2 border-bottom">
        <div>
            <h2 style="font-size:18px;font-weight:700;margin:0;color:#059669;">
                <i class="fa-solid fa-award me-2"></i>Tạo Quyết định Khen thưởng / Trao Học bổng
            </h2>
            <p class="text-muted small mb-0 mt-1">Ghi nhận thành tích học tập, rèn luyện & hoạt động phong trào</p>
        </div>
        <a href="{{ route('tchc-hssv.hssv.rewards.index') }}" class="btn btn-sm btn-outline-secondary">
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

    <form method="POST" action="{{ route('tchc-hssv.hssv.rewards.store') }}">
        @csrf

        <div class="mb-3">
            <label class="form-label fw-bold">Chọn Sinh viên được khen thưởng <span class="text-danger">*</span></label>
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
                <label class="form-label fw-bold">Hình thức khen thưởng <span class="text-danger">*</span></label>
                <select name="type" class="form-select" required>
                    @foreach(\App\Models\Reward::TYPES as $k => $label)
                    <option value="{{ $k }}" {{ old('type') == $k ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-bold">Số quyết định</label>
                <input type="text" name="decision_number" class="form-input" placeholder="VD: 88/QĐ-KT-CĐYHN" value="{{ old('decision_number') }}">
            </div>
        </div>

        <div class="row g-3 mb-3">
            <div class="col-md-4">
                <label class="form-label fw-bold">Năm học</label>
                <input type="text" name="academic_year" class="form-input" placeholder="VD: 2026 - 2027" value="{{ old('academic_year', '2026 - 2027') }}">
            </div>
            <div class="col-md-4">
                <label class="form-label fw-bold">Học kỳ</label>
                <select name="semester" class="form-select">
                    <option value="HK1" {{ old('semester') == 'HK1' ? 'selected' : '' }}>Học kỳ 1</option>
                    <option value="HK2" {{ old('semester') == 'HK2' ? 'selected' : '' }}>Học kỳ 2</option>
                    <option value="Cả năm" {{ old('semester') == 'Cả năm' ? 'selected' : '' }}>Cả năm học</option>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label fw-bold">Ngày quyết định</label>
                <input type="date" name="decision_date" class="form-input" value="{{ old('decision_date', date('Y-m-d')) }}">
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label fw-bold">Giá trị tiền thưởng / Học bổng (VNĐ)</label>
            <input type="number" name="amount" class="form-input" placeholder="VD: 3000000" min="0" step="50000" value="{{ old('amount') }}">
            <small class="text-muted">Để trống nếu khen thưởng bằng giấy khen/bằng khen không có tiền mặt.</small>
        </div>

        <div class="mb-4">
            <label class="form-label fw-bold">Nội dung khen thưởng / Lý do</label>
            <textarea name="content" class="form-input" rows="4" placeholder="VD: Đạt danh hiệu sinh viên xuất sắc học kỳ 1 năm học 2026 - 2027...">{{ old('content') }}</textarea>
        </div>

        <div class="d-flex justify-end gap-2">
            <a href="{{ route('tchc-hssv.hssv.rewards.index') }}" class="btn btn-secondary">Hủy bỏ</a>
            <button type="submit" class="btn btn-success">
                <i class="fa-solid fa-check me-1"></i> Lưu Quyết định Khen thưởng
            </button>
        </div>
    </form>
</div>
@endsection
