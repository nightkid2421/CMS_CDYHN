@extends('layouts.admin')
@section('title', 'Thêm cán bộ')
@section('page-title', 'Thêm cán bộ')

@section('breadcrumb')
    <a href="{{ route('dashboard') }}">Dashboard</a>
    <span class="separator">/</span>
    <a href="{{ route('tchc-hssv.tchc.staff.index') }}">Hồ sơ cán bộ</a>
    <span class="separator">/</span>
    <span>Thêm mới</span>
@endsection

@section('content')
<div class="page-header">
    <h1 class="page-title">Thêm hồ sơ cán bộ mới</h1>
    <p class="page-subtitle">Nhập thông tin hồ sơ cán bộ / giảng viên / nhân viên (TCHC-02)</p>
</div>

<form method="POST" action="{{ route('tchc-hssv.tchc.staff.store') }}" enctype="multipart/form-data">
    @csrf

    {{-- 1. Thông tin cơ bản --}}
    <div class="card" style="padding:24px;margin-bottom:20px;">
        <h3 style="font-size:15px;font-weight:600;margin-bottom:16px;color:var(--text-primary);">
            <i class="fa-solid fa-id-card" style="margin-right:8px;color:var(--primary);"></i>
            Thông tin cơ bản
        </h3>

        <div class="d-flex gap-4">
            <div class="form-group" style="flex:1;">
                <label class="form-label" for="staff_code">Mã cán bộ <span style="color:var(--danger);">*</span></label>
                <input type="text" name="staff_code" id="staff_code" class="form-input @error('staff_code') is-invalid @enderror"
                       value="{{ old('staff_code') }}" required>
                @error('staff_code') <div class="form-error">{{ $message }}</div> @enderror
            </div>
            <div class="form-group" style="flex:1;">
                <label class="form-label" for="staff_type">Loại nhân sự <span style="color:var(--danger);">*</span></label>
                <select name="staff_type" id="staff_type" class="form-select" required>
                    <option value="co_huu" {{ old('staff_type') == 'co_huu' ? 'selected' : '' }}>GV cơ hữu</option>
                    <option value="thinh_giang" {{ old('staff_type') == 'thinh_giang' ? 'selected' : '' }}>GV thỉnh giảng</option>
                    <option value="nhan_vien" {{ old('staff_type') == 'nhan_vien' ? 'selected' : '' }}>CB nhân viên</option>
                </select>
            </div>
        </div>

        <div class="d-flex gap-4">
            <div class="form-group" style="flex:1;">
                <label class="form-label" for="last_name">Họ <span style="color:var(--danger);">*</span></label>
                <input type="text" name="last_name" id="last_name" class="form-input @error('last_name') is-invalid @enderror"
                       value="{{ old('last_name') }}" placeholder="VD: Nguyễn Văn" required>
                @error('last_name') <div class="form-error">{{ $message }}</div> @enderror
            </div>
            <div class="form-group" style="flex:1;">
                <label class="form-label" for="first_name">Tên <span style="color:var(--danger);">*</span></label>
                <input type="text" name="first_name" id="first_name" class="form-input @error('first_name') is-invalid @enderror"
                       value="{{ old('first_name') }}" placeholder="VD: An" required>
                @error('first_name') <div class="form-error">{{ $message }}</div> @enderror
            </div>
        </div>

        <div class="d-flex gap-4">
            <div class="form-group" style="flex:1;">
                <label class="form-label" for="gender">Giới tính</label>
                <select name="gender" id="gender" class="form-select">
                    <option value="">— Chọn —</option>
                    <option value="male" {{ old('gender') == 'male' ? 'selected' : '' }}>Nam</option>
                    <option value="female" {{ old('gender') == 'female' ? 'selected' : '' }}>Nữ</option>
                    <option value="other" {{ old('gender') == 'other' ? 'selected' : '' }}>Khác</option>
                </select>
            </div>
            <div class="form-group" style="flex:1;">
                <label class="form-label" for="birth_date">Ngày sinh</label>
                <input type="date" name="birth_date" id="birth_date" class="form-input" value="{{ old('birth_date') }}">
            </div>
            <div class="form-group" style="flex:1;">
                <label class="form-label" for="birth_place">Nơi sinh</label>
                <input type="text" name="birth_place" id="birth_place" class="form-input" value="{{ old('birth_place') }}">
            </div>
        </div>

        <div class="d-flex gap-4">
            <div class="form-group" style="flex:1;">
                <label class="form-label" for="id_number">Số CCCD/CMND</label>
                <input type="text" name="id_number" id="id_number" class="form-input" value="{{ old('id_number') }}">
            </div>
            <div class="form-group" style="flex:1;">
                <label class="form-label" for="id_issue_date">Ngày cấp</label>
                <input type="date" name="id_issue_date" id="id_issue_date" class="form-input" value="{{ old('id_issue_date') }}">
            </div>
            <div class="form-group" style="flex:1;">
                <label class="form-label" for="id_issue_place">Nơi cấp</label>
                <input type="text" name="id_issue_place" id="id_issue_place" class="form-input" value="{{ old('id_issue_place') }}">
            </div>
        </div>
    </div>

    {{-- 2. Liên hệ --}}
    <div class="card" style="padding:24px;margin-bottom:20px;">
        <h3 style="font-size:15px;font-weight:600;margin-bottom:16px;color:var(--text-primary);">
            <i class="fa-solid fa-phone" style="margin-right:8px;color:var(--primary);"></i>
            Liên hệ
        </h3>
        <div class="d-flex gap-4">
            <div class="form-group" style="flex:1;">
                <label class="form-label" for="phone">Số điện thoại</label>
                <input type="text" name="phone" id="phone" class="form-input" value="{{ old('phone') }}">
            </div>
            <div class="form-group" style="flex:1;">
                <label class="form-label" for="email">Email</label>
                <input type="email" name="email" id="email" class="form-input" value="{{ old('email') }}">
            </div>
        </div>
        <div class="form-group">
            <label class="form-label" for="address">Địa chỉ hiện tại</label>
            <input type="text" name="address" id="address" class="form-input" value="{{ old('address') }}">
        </div>
        <div class="form-group">
            <label class="form-label" for="permanent_address">Hộ khẩu thường trú</label>
            <input type="text" name="permanent_address" id="permanent_address" class="form-input" value="{{ old('permanent_address') }}">
        </div>
    </div>

    {{-- 3. Vị trí & Trình độ --}}
    <div class="card" style="padding:24px;margin-bottom:20px;">
        <h3 style="font-size:15px;font-weight:600;margin-bottom:16px;color:var(--text-primary);">
            <i class="fa-solid fa-graduation-cap" style="margin-right:8px;color:var(--primary);"></i>
            Vị trí & Trình độ
        </h3>
        <div class="d-flex gap-4">
            <div class="form-group" style="flex:1;">
                <label class="form-label" for="organization_id">Đơn vị</label>
                <select name="organization_id" id="organization_id" class="form-select">
                    <option value="">— Chọn —</option>
                    @foreach($organizations as $org)
                    <option value="{{ $org->id }}" {{ old('organization_id') == $org->id ? 'selected' : '' }}>
                        {{ $org->name }}
                    </option>
                    @endforeach
                </select>
            </div>
            <div class="form-group" style="flex:1;">
                <label class="form-label" for="position_id">Chức vụ</label>
                <select name="position_id" id="position_id" class="form-select">
                    <option value="">— Chọn —</option>
                    @foreach($positions as $pos)
                    <option value="{{ $pos->id }}" {{ old('position_id') == $pos->id ? 'selected' : '' }}>
                        {{ $pos->name }}
                    </option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="d-flex gap-4">
            <div class="form-group" style="flex:1;">
                <label class="form-label" for="education_level">Trình độ</label>
                <input type="text" name="education_level" id="education_level" class="form-input"
                       value="{{ old('education_level') }}" placeholder="VD: Tiến sĩ, Thạc sĩ, BS CK2...">
            </div>
            <div class="form-group" style="flex:1;">
                <label class="form-label" for="academic_rank">Học hàm</label>
                <input type="text" name="academic_rank" id="academic_rank" class="form-input"
                       value="{{ old('academic_rank') }}" placeholder="VD: Phó Giáo sư">
            </div>
        </div>
        <div class="d-flex gap-4">
            <div class="form-group" style="flex:1;">
                <label class="form-label" for="specialization">Chuyên ngành</label>
                <input type="text" name="specialization" id="specialization" class="form-input" value="{{ old('specialization') }}">
            </div>
            <div class="form-group" style="flex:1;">
                <label class="form-label" for="joined_date">Ngày vào trường</label>
                <input type="date" name="joined_date" id="joined_date" class="form-input" value="{{ old('joined_date') }}">
            </div>
        </div>
    </div>

    {{-- 4. Ảnh --}}
    <div class="card" style="padding:24px;margin-bottom:20px;">
        <h3 style="font-size:15px;font-weight:600;margin-bottom:16px;color:var(--text-primary);">
            <i class="fa-solid fa-camera" style="margin-right:8px;color:var(--primary);"></i>
            Ảnh đại diện
        </h3>
        <div class="form-group">
            <input type="file" name="photo" id="photo" class="form-input" accept="image/*">
            <div style="font-size:12px;color:var(--text-muted);margin-top:4px;">Chấp nhận: JPG, PNG, GIF. Tối đa 2MB.</div>
        </div>
    </div>

    {{-- Actions --}}
    <div class="d-flex gap-3">
        <button type="submit" class="btn btn-primary"><i class="fa-solid fa-check"></i> Tạo hồ sơ</button>
        <a href="{{ route('tchc-hssv.tchc.staff.index') }}" class="btn btn-secondary">
            <i class="fa-solid fa-arrow-left"></i> Quay lại
        </a>
    </div>
</form>
@endsection
