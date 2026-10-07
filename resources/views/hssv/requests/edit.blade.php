@extends('layouts.admin')
@section('title', 'Chỉnh sửa Đơn / Yêu cầu')
@section('page-title', 'Sửa Đơn / Yêu cầu')

@section('breadcrumb')
    <a href="{{ route('dashboard') }}">Dashboard</a><span class="separator">/</span>
    <a href="{{ route('tchc-hssv.hssv.requests.index') }}">Đơn từ SV</a><span class="separator">/</span>
    <span>Chỉnh sửa #{{ $studentRequest->id }}</span>
@endsection

@section('content')
<div class="card p-4 mx-auto" style="max-width:750px;">
    <div class="d-flex justify-between align-center mb-4 pb-2 border-bottom">
        <div>
            <h2 style="font-size:18px;font-weight:700;margin:0;color:var(--primary);">
                <i class="fa-solid fa-pen-to-square me-2"></i>Xử lý & Cập nhật Yêu cầu Sinh viên
            </h2>
            <p class="text-muted small mb-0 mt-1">Sinh viên: <strong>{{ $studentRequest->student?->full_name }}</strong> ({{ $studentRequest->student?->student_code }})</p>
        </div>
        <a href="{{ route('tchc-hssv.hssv.requests.show', $studentRequest) }}" class="btn btn-sm btn-outline-secondary">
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

    <form method="POST" action="{{ route('tchc-hssv.hssv.requests.update', $studentRequest) }}">
        @csrf
        @method('PUT')

        <div class="row g-3 mb-3">
            <div class="col-md-6">
                <label class="form-label fw-bold">Trạng thái xử lý <span class="text-danger">*</span></label>
                <select name="status" class="form-select" required>
                    <option value="tiep_nhan" {{ old('status', $studentRequest->status) === 'tiep_nhan' ? 'selected' : '' }}>Tiếp nhận</option>
                    <option value="dang_xu_ly" {{ old('status', $studentRequest->status) === 'dang_xu_ly' ? 'selected' : '' }}>Đang xử lý</option>
                    <option value="hoan_thanh" {{ old('status', $studentRequest->status) === 'hoan_thanh' ? 'selected' : '' }}>Hoàn thành (Đã giải quyết)</option>
                    <option value="tu_choi" {{ old('status', $studentRequest->status) === 'tu_choi' ? 'selected' : '' }}>Từ chối</option>
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-bold">Cán bộ phụ trách xử lý</label>
                <select name="assigned_to" class="form-select">
                    <option value="">— Chưa phân công —</option>
                    @foreach(\App\Models\User::all() as $u)
                    <option value="{{ $u->id }}" {{ old('assigned_to', $studentRequest->assigned_to) == $u->id ? 'selected' : '' }}>
                        {{ $u->name }} ({{ $u->email }})
                    </option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="mb-4">
            <label class="form-label fw-bold">Kết quả xử lý / Nội dung phản hồi sinh viên</label>
            <textarea name="resolution" class="form-input" rows="4" placeholder="Nhập chi tiết hướng xử lý, số văn bản cấp hoặc lý do từ chối...">{{ old('resolution', $studentRequest->resolution) }}</textarea>
        </div>

        <div class="d-flex justify-end gap-2">
            <a href="{{ route('tchc-hssv.hssv.requests.show', $studentRequest) }}" class="btn btn-secondary">Hủy bỏ</a>
            <button type="submit" class="btn btn-primary fw-bold px-4">
                <i class="fa-solid fa-save me-1"></i> Lưu kết quả
            </button>
        </div>
    </form>
</div>
@endsection
