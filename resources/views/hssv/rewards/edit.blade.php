@extends('layouts.admin')
@section('title', 'Chỉnh sửa Khen thưởng')
@section('page-title', 'Sửa khen thưởng / học bổng')

@section('breadcrumb')
    <a href="{{ route('dashboard') }}">Dashboard</a><span class="separator">/</span>
    <a href="{{ route('tchc-hssv.hssv.dashboard') }}">HSSV</a><span class="separator">/</span>
    <a href="{{ route('tchc-hssv.hssv.rewards.index') }}">Khen thưởng</a><span class="separator">/</span>
    <span>Chỉnh sửa</span>
@endsection

@section('content')
<div class="card p-4 mx-auto" style="max-width:800px;">
    <div class="d-flex justify-between align-center mb-4 pb-2 border-bottom">
        <div>
            <h2 style="font-size:18px;font-weight:700;margin:0;color:#059669;">
                <i class="fa-solid fa-pen-to-square me-2"></i>Cập nhật Quyết định Khen thưởng
            </h2>
            <p class="text-muted small mb-0 mt-1">
                Sinh viên: <strong>{{ $reward->student?->full_name }}</strong> ({{ $reward->student?->student_code }})
            </p>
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

    <form method="POST" action="{{ route('tchc-hssv.hssv.rewards.update', $reward) }}">
        @csrf
        @method('PUT')

        <div class="row g-3 mb-3">
            <div class="col-md-6">
                <label class="form-label fw-bold">Hình thức khen thưởng <span class="text-danger">*</span></label>
                <select name="type" class="form-select" required>
                    @foreach(\App\Models\Reward::TYPES as $k => $label)
                    <option value="{{ $k }}" {{ old('type', $reward->type) == $k ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-bold">Số quyết định</label>
                <input type="text" name="decision_number" class="form-input" value="{{ old('decision_number', $reward->decision_number) }}">
            </div>
        </div>

        <div class="row g-3 mb-3">
            <div class="col-md-4">
                <label class="form-label fw-bold">Năm học</label>
                <input type="text" name="academic_year" class="form-input" value="{{ old('academic_year', $reward->academic_year) }}">
            </div>
            <div class="col-md-4">
                <label class="form-label fw-bold">Học kỳ</label>
                <select name="semester" class="form-select">
                    <option value="HK1" {{ old('semester', $reward->semester) == 'HK1' ? 'selected' : '' }}>Học kỳ 1</option>
                    <option value="HK2" {{ old('semester', $reward->semester) == 'HK2' ? 'selected' : '' }}>Học kỳ 2</option>
                    <option value="Cả năm" {{ old('semester', $reward->semester) == 'Cả năm' ? 'selected' : '' }}>Cả năm học</option>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label fw-bold">Ngày quyết định</label>
                <input type="date" name="decision_date" class="form-input" value="{{ old('decision_date', $reward->decision_date?->format('Y-m-d')) }}">
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label fw-bold">Giá trị tiền thưởng / Học bổng (VNĐ)</label>
            <input type="number" name="amount" class="form-input" min="0" step="50000" value="{{ old('amount', $reward->amount) }}">
        </div>

        <div class="mb-4">
            <label class="form-label fw-bold">Nội dung khen thưởng / Lý do</label>
            <textarea name="content" class="form-input" rows="4">{{ old('content', $reward->content) }}</textarea>
        </div>

        <div class="d-flex justify-end gap-2">
            <a href="{{ route('tchc-hssv.hssv.rewards.index') }}" class="btn btn-secondary">Hủy bỏ</a>
            <button type="submit" class="btn btn-primary">
                <i class="fa-solid fa-save me-1"></i> Cập nhật Khen thưởng
            </button>
        </div>
    </form>
</div>
@endsection
