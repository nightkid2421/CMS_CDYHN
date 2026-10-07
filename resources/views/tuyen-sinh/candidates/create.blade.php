@extends('layouts.admin')

@section('title', 'Thêm mới Lead Thí sinh')

@section('content')
<div class="content-header d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="page-title text-gradient"><i class="fa-solid fa-user-plus text-primary me-2"></i>Thêm mới Lead Thí sinh Dự tuyển</h1>
        <p class="text-muted mb-0">Tiếp nhận thông tin đăng ký dự tuyển từ các kênh trực tiếp hoặc đối tác</p>
    </div>
    <a href="{{ route('tuyen-sinh.candidates.index') }}" class="btn btn-outline-secondary">
        <i class="fa-solid fa-arrow-left me-1"></i> Quay lại danh sách
    </a>
</div>

<div class="card p-4 shadow-sm">
    <form action="{{ route('tuyen-sinh.candidates.store') }}" method="POST">
        @csrf
        <h5 class="fw-bold text-primary mb-3"><i class="fa-solid fa-id-card me-2"></i>1. Thông tin định danh thí sinh</h5>
        <div class="row g-3 mb-4">
            <div class="col-md-4">
                <label class="form-label fw-bold">Họ và tên thí sinh <span class="text-danger">*</span></label>
                <input type="text" name="full_name" class="form-control" placeholder="Nguyễn Văn A" value="{{ old('full_name') }}" required>
            </div>
            <div class="col-md-2">
                <label class="form-label fw-bold">Giới tính</label>
                <select name="gender" class="form-select">
                    <option value="Nam" {{ old('gender') === 'Nam' ? 'selected' : '' }}>Nam</option>
                    <option value="Nữ" {{ old('gender') === 'Nữ' ? 'selected' : '' }}>Nữ</option>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label fw-bold">Ngày sinh</label>
                <input type="date" name="birth_date" class="form-control" value="{{ old('birth_date') }}">
            </div>
            <div class="col-md-3">
                <label class="form-label fw-bold">Số CCCD / CMND</label>
                <input type="text" name="id_number" class="form-control" placeholder="12 chữ số" value="{{ old('id_number') }}">
            </div>

            <div class="col-md-4">
                <label class="form-label fw-bold">Số điện thoại <span class="text-danger">*</span></label>
                <input type="tel" name="phone" class="form-control" placeholder="09xxxxxxxx" value="{{ old('phone') }}" required>
            </div>
            <div class="col-md-4">
                <label class="form-label fw-bold">Email</label>
                <input type="email" name="email" class="form-control" placeholder="example@gmail.com" value="{{ old('email') }}">
            </div>
            <div class="col-md-4">
                <label class="form-label fw-bold">Tỉnh / Thành phố</label>
                <input type="text" name="province" class="form-control" placeholder="Hà Nội, Bắc Ninh, Nam Định..." value="{{ old('province') }}">
            </div>

            <div class="col-md-6">
                <label class="form-label fw-bold">Địa chỉ thường trú</label>
                <input type="text" name="address" class="form-control" placeholder="Số nhà, thôn xóm, xã/phường..." value="{{ old('address') }}">
            </div>
            <div class="col-md-4">
                <label class="form-label fw-bold">Trường THPT đã học</label>
                <input type="text" name="high_school" class="form-control" placeholder="THPT Kim Liên..." value="{{ old('high_school') }}">
            </div>
            <div class="col-md-2">
                <label class="form-label fw-bold">Năm tốt nghiệp</label>
                <input type="number" name="graduation_year" class="form-control" value="{{ old('graduation_year', date('Y')) }}">
            </div>
        </div>

        <h5 class="fw-bold text-primary mb-3"><i class="fa-solid fa-graduation-cap me-2"></i>2. Nguyện vọng & Phân công chăm sóc</h5>
        <div class="row g-3 mb-4">
            <div class="col-md-4">
                <label class="form-label fw-bold">Ngành đăng ký xét tuyển <span class="text-danger">*</span></label>
                <select name="major_name" class="form-select" required>
                    @foreach($majors as $m)
                    <option value="{{ $m }}" {{ old('major_name') === $m ? 'selected' : '' }}>{{ $m }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label fw-bold">Cơ sở đào tạo</label>
                <select name="campus_name" class="form-select">
                    <option value="Cơ sở Hà Nội" {{ old('campus_name') === 'Cơ sở Hà Nội' ? 'selected' : '' }}>Cơ sở Hà Nội (225 Trường Chinh)</option>
                    <option value="Phân hiệu Bắc Ninh" {{ old('campus_name') === 'Phân hiệu Bắc Ninh' ? 'selected' : '' }}>Phân hiệu Bắc Ninh</option>
                    <option value="Cơ sở Nam Định" {{ old('campus_name') === 'Cơ sở Nam Định' ? 'selected' : '' }}>Cơ sở Nam Định</option>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label fw-bold">Kênh / Nguồn tiếp nhận</label>
                <select name="channel_source" class="form-select">
                    <option value="Trực tiếp tại trường">Trực tiếp tại trường</option>
                    <option value="Facebook Ads">Facebook Ads</option>
                    <option value="TikTok Ads">TikTok Ads</option>
                    <option value="Landing Page">Landing Page</option>
                    <option value="Sự kiện THPT">Sự kiện THPT</option>
                    <option value="CTV Tuyển sinh">CTV Tuyển sinh</option>
                    <option value="Google Sheet">Google Sheet</option>
                </select>
            </div>

            @if(auth()->user()->isSuperAdmin() || auth()->user()->hasRole('admin_tuyen_sinh') || auth()->user()->username === 'tuyensinh.tp')
            <div class="col-md-6">
                <label class="form-label fw-bold">Chỉ định Tư vấn viên phụ trách</label>
                <select name="assigned_user_id" class="form-select">
                    <option value="">-- Để trong kho chờ phân bổ --</option>
                    @foreach($consultants as $c)
                    <option value="{{ $c->id }}" {{ old('assigned_user_id') == $c->id ? 'selected' : '' }}>
                        {{ $c->full_name ?: $c->username }} ({{ $c->username }})
                    </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-bold">Trạng thái ban đầu</label>
                <select name="crm_status" class="form-select">
                    @foreach(\App\Models\AdmissionCandidate::getCrmStatusLabels() as $k => $l)
                    <option value="{{ $k }}" {{ old('crm_status') === $k ? 'selected' : '' }}>{{ $l }}</option>
                    @endforeach
                </select>
            </div>
            @endif

            <div class="col-md-12">
                <label class="form-label fw-bold">Ghi chú thêm</label>
                <textarea name="notes" class="form-control" rows="2" placeholder="Ghi chú về hoàn cảnh, nguyện vọng hoặc lời nhắn của thí sinh...">{{ old('notes') }}</textarea>
            </div>
        </div>

        <div class="border-top pt-3 d-flex justify-content-end gap-2">
            <a href="{{ route('tuyen-sinh.candidates.index') }}" class="btn btn-outline-secondary">Hủy bỏ</a>
            <button type="submit" class="btn btn-primary px-4 fw-bold">
                <i class="fa-solid fa-save me-1"></i> Lưu thông tin thí sinh
            </button>
        </div>
    </form>
</div>
@endsection
