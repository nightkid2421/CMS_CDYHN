@extends('layouts.admin')
@section('title', 'Chỉnh sửa Quyết định Kỷ luật')
@section('page-title', 'Sửa quyết định kỷ luật')

@section('breadcrumb')
    <a href="{{ route('dashboard') }}">Dashboard</a><span class="separator">/</span>
    <a href="{{ route('tchc-hssv.hssv.dashboard') }}">HSSV</a><span class="separator">/</span>
    <a href="{{ route('tchc-hssv.hssv.discipline.index') }}">Kỷ luật</a><span class="separator">/</span>
    <span>Chỉnh sửa</span>
@endsection

@section('content')
<div class="card p-4 mx-auto" style="max-width:800px;">
    <div class="d-flex justify-between align-center mb-4 pb-2 border-bottom">
        <div>
            <h2 style="font-size:18px;font-weight:700;margin:0;color:#dc2626;">
                <i class="fa-solid fa-pen-to-square me-2"></i>Cập nhật Quyết định Kỷ luật
            </h2>
            <p class="text-muted small mb-0 mt-1">
                Sinh viên: <strong>{{ $disciplineRecord->student?->full_name }}</strong> ({{ $disciplineRecord->student?->student_code }})
            </p>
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

    <form method="POST" action="{{ route('tchc-hssv.hssv.discipline.update', $disciplineRecord) }}">
        @csrf
        @method('PUT')

        <div class="row g-3 mb-3">
            <div class="col-md-6">
                <label class="form-label fw-bold">Mức độ kỷ luật <span class="text-danger">*</span></label>
                <select name="type" class="form-select" required>
                    @foreach(\App\Models\DisciplineRecord::TYPES as $k => $label)
                    <option value="{{ $k }}" {{ old('type', $disciplineRecord->type) == $k ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-bold">Số quyết định</label>
                <input type="text" name="decision_number" class="form-input" value="{{ old('decision_number', $disciplineRecord->decision_number) }}">
            </div>
        </div>

        <div class="row g-3 mb-3">
            <div class="col-md-4">
                <label class="form-label fw-bold">Ngày ban hành QĐ</label>
                <input type="date" name="decision_date" class="form-input" value="{{ old('decision_date', $disciplineRecord->decision_date?->format('Y-m-d')) }}">
            </div>
            <div class="col-md-4">
                <label class="form-label fw-bold">Hiệu lực từ ngày</label>
                <input type="date" name="effective_from" class="form-input" value="{{ old('effective_from', $disciplineRecord->effective_from?->format('Y-m-d')) }}">
            </div>
            <div class="col-md-4">
                <label class="form-label fw-bold">Hiệu lực đến ngày</label>
                <input type="date" name="effective_to" class="form-input" value="{{ old('effective_to', $disciplineRecord->effective_to?->format('Y-m-d')) }}">
            </div>
        </div>

        <div class="row g-3 mb-3">
            <div class="col-md-8">
                <label class="form-label fw-bold">Lý do / Hành vi vi phạm <span class="text-danger">*</span></label>
                <input type="text" name="reason" class="form-input" value="{{ old('reason', $disciplineRecord->reason) }}" required>
            </div>
            <div class="col-md-4">
                <label class="form-label fw-bold">Trạng thái hiệu lực <span class="text-danger">*</span></label>
                <select name="status" class="form-select" required>
                    <option value="hieu_luc" {{ old('status', $disciplineRecord->status) == 'hieu_luc' ? 'selected' : '' }}>Hiệu lực</option>
                    <option value="het_hieu_luc" {{ old('status', $disciplineRecord->status) == 'het_hieu_luc' ? 'selected' : '' }}>Hết hiệu lực</option>
                    <option value="huy" {{ old('status', $disciplineRecord->status) == 'huy' ? 'selected' : '' }}>Hủy quyết định</option>
                </select>
            </div>
        </div>

        <div class="mb-4">
            <label class="form-label fw-bold">Nội dung chi tiết quyết định</label>
            <textarea name="content" class="form-input" rows="4">{{ old('content', $disciplineRecord->content) }}</textarea>
        </div>

        <div class="d-flex justify-end gap-2">
            <a href="{{ route('tchc-hssv.hssv.discipline.index') }}" class="btn btn-secondary">Hủy bỏ</a>
            <button type="submit" class="btn btn-primary">
                <i class="fa-solid fa-save me-1"></i> Cập nhật Quyết định
            </button>
        </div>
    </form>
</div>
@endsection
