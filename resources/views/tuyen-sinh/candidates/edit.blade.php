@extends('layouts.admin')

@section('title', 'Cập nhật Lead Thí sinh: ' . $candidate->full_name)

@section('content')
<div class="content-header d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="page-title text-gradient"><i class="fa-solid fa-pen-to-square text-primary me-2"></i>Cập nhật thông tin Thí sinh</h1>
        <p class="text-muted mb-0">Mã hồ sơ: <strong>{{ $candidate->candidate_code }}</strong> — {{ $candidate->full_name }}</p>
    </div>
    <a href="{{ route('tuyen-sinh.candidates.show', $candidate->id) }}" class="btn btn-outline-secondary">
        <i class="fa-solid fa-arrow-left me-1"></i> Quay lại chi tiết
    </a>
</div>

<div class="card p-4 shadow-sm">
    <form action="{{ route('tuyen-sinh.candidates.update', $candidate->id) }}" method="POST">
        @csrf
        @method('PUT')

        <h5 class="fw-bold text-primary mb-3"><i class="fa-solid fa-id-card me-2"></i>1. Thông tin định danh thí sinh</h5>
        <div class="row g-3 mb-4">
            <div class="col-md-4">
                <label class="form-label fw-bold">Họ và tên thí sinh <span class="text-danger">*</span></label>
                <input type="text" name="full_name" class="form-control" value="{{ old('full_name', $candidate->full_name) }}" required>
            </div>
            <div class="col-md-2">
                <label class="form-label fw-bold">Giới tính</label>
                <select name="gender" class="form-select">
                    <option value="Nam" {{ old('gender', $candidate->gender) === 'Nam' ? 'selected' : '' }}>Nam</option>
                    <option value="Nữ" {{ old('gender', $candidate->gender) === 'Nữ' ? 'selected' : '' }}>Nữ</option>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label fw-bold">Ngày sinh</label>
                <input type="date" name="birth_date" class="form-control" value="{{ old('birth_date', $candidate->birth_date?->format('Y-m-d')) }}">
            </div>
            <div class="col-md-3">
                <label class="form-label fw-bold">Số CCCD / CMND</label>
                <input type="text" name="id_number" class="form-control" value="{{ old('id_number', $candidate->id_number) }}">
            </div>

            <div class="col-md-4">
                <label class="form-label fw-bold">Số điện thoại <span class="text-danger">*</span></label>
                <input type="tel" name="phone" class="form-control" value="{{ old('phone', $candidate->phone) }}" required>
            </div>
            <div class="col-md-4">
                <label class="form-label fw-bold">Email</label>
                <input type="email" name="email" class="form-control" value="{{ old('email', $candidate->email) }}">
            </div>
            <div class="col-md-4">
                <label class="form-label fw-bold">Tỉnh / Thành phố</label>
                <input type="text" name="province" class="form-control" value="{{ old('province', $candidate->province) }}">
            </div>

            <div class="col-md-6">
                <label class="form-label fw-bold">Địa chỉ thường trú</label>
                <input type="text" name="address" class="form-control" value="{{ old('address', $candidate->address) }}">
            </div>
            <div class="col-md-4">
                <label class="form-label fw-bold">Trường THPT đã học</label>
                <input type="text" name="high_school" class="form-control" value="{{ old('high_school', $candidate->high_school) }}">
            </div>
            <div class="col-md-2">
                <label class="form-label fw-bold">Năm tốt nghiệp</label>
                <input type="number" name="graduation_year" class="form-control" value="{{ old('graduation_year', $candidate->graduation_year) }}">
            </div>
        </div>

        <h5 class="fw-bold text-primary mb-3"><i class="fa-solid fa-graduation-cap me-2"></i>2. Nguyện vọng & Trạng thái CRM</h5>
        <div class="row g-3 mb-4">
            <div class="col-md-4">
                <label class="form-label fw-bold">Ngành đăng ký xét tuyển <span class="text-danger">*</span></label>
                <select name="major_name" class="form-select" required>
                    @foreach($majors as $m)
                    <option value="{{ $m }}" {{ old('major_name', $candidate->major_name) === $m ? 'selected' : '' }}>{{ $m }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label fw-bold">Cơ sở đào tạo</label>
                <select name="campus_name" class="form-select">
                    <option value="Cơ sở Hà Nội" {{ old('campus_name', $candidate->campus_name) === 'Cơ sở Hà Nội' ? 'selected' : '' }}>Cơ sở Hà Nội (225 Trường Chinh)</option>
                    <option value="Phân hiệu Bắc Ninh" {{ old('campus_name', $candidate->campus_name) === 'Phân hiệu Bắc Ninh' ? 'selected' : '' }}>Phân hiệu Bắc Ninh</option>
                    <option value="Cơ sở Nam Định" {{ old('campus_name', $candidate->campus_name) === 'Cơ sở Nam Định' ? 'selected' : '' }}>Cơ sở Nam Định</option>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label fw-bold">Kênh / Nguồn tiếp nhận</label>
                <select name="channel_source" class="form-select">
                    <option value="Google Sheet" {{ old('channel_source', $candidate->channel_source) === 'Google Sheet' ? 'selected' : '' }}>Google Sheet</option>
                    <option value="Trực tiếp tại trường" {{ old('channel_source', $candidate->channel_source) === 'Trực tiếp tại trường' ? 'selected' : '' }}>Trực tiếp tại trường</option>
                    <option value="Facebook Ads" {{ old('channel_source', $candidate->channel_source) === 'Facebook Ads' ? 'selected' : '' }}>Facebook Ads</option>
                    <option value="TikTok Ads" {{ old('channel_source', $candidate->channel_source) === 'TikTok Ads' ? 'selected' : '' }}>TikTok Ads</option>
                    <option value="Landing Page" {{ old('channel_source', $candidate->channel_source) === 'Landing Page' ? 'selected' : '' }}>Landing Page</option>
                    <option value="Sự kiện THPT" {{ old('channel_source', $candidate->channel_source) === 'Sự kiện THPT' ? 'selected' : '' }}>Sự kiện THPT</option>
                    <option value="CTV Tuyển sinh" {{ old('channel_source', $candidate->channel_source) === 'CTV Tuyển sinh' ? 'selected' : '' }}>CTV Tuyển sinh</option>
                </select>
            </div>

            @if(auth()->user()->isSuperAdmin() || auth()->user()->hasRole('admin_tuyen_sinh') || auth()->user()->username === 'tuyensinh.tp')
            <div class="col-md-6">
                <label class="form-label fw-bold">Tư vấn viên phụ trách</label>
                <select name="assigned_user_id" class="form-select">
                    <option value="">-- Chưa phân bổ --</option>
                    @foreach($consultants as $c)
                    <option value="{{ $c->id }}" {{ old('assigned_user_id', $candidate->assigned_user_id) == $c->id ? 'selected' : '' }}>
                        {{ $c->full_name ?: $c->username }} ({{ $c->username }})
                    </option>
                    @endforeach
                </select>
            </div>
            @endif

            <div class="col-md-6">
                <label class="form-label fw-bold">Trạng thái CRM</label>
                <select name="crm_status" class="form-select">
                    @foreach(\App\Models\AdmissionCandidate::getCrmStatusLabels() as $k => $l)
                    <option value="{{ $k }}" {{ old('crm_status', $candidate->crm_status) === $k ? 'selected' : '' }}>{{ $l }}</option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-12">
                <label class="form-label fw-bold">Ghi chú</label>
                <textarea name="notes" class="form-control" rows="2">{{ old('notes', $candidate->notes) }}</textarea>
            </div>
        </div>

        <div class="border-top pt-3 d-flex justify-content-end gap-2">
            <a href="{{ route('tuyen-sinh.candidates.show', $candidate->id) }}" class="btn btn-outline-secondary">Hủy bỏ</a>
            <button type="submit" class="btn btn-primary px-4 fw-bold">
                <i class="fa-solid fa-save me-1"></i> Cập nhật thông tin
            </button>
        </div>
    </form>
</div>
@endsection
