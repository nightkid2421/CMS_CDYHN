@extends('layouts.admin')
@section('title', 'Sửa hồ sơ: ' . $student->full_name)
@section('page-title', 'Sửa hồ sơ SV')
@section('breadcrumb')
    <a href="{{ route('dashboard') }}">Dashboard</a><span class="separator">/</span>
    <a href="{{ route('tchc-hssv.hssv.students.index') }}">Sinh viên</a><span class="separator">/</span>
    <a href="{{ route('tchc-hssv.hssv.students.show', $student) }}">{{ $student->full_name }}</a><span class="separator">/</span><span>Sửa</span>
@endsection
@section('content')
<div class="page-header"><h1 class="page-title">Sửa hồ sơ: {{ $student->full_name }}</h1></div>
<form method="POST" action="{{ route('tchc-hssv.hssv.students.update', $student) }}" enctype="multipart/form-data">
    @csrf @method('PUT')
    <div class="card" style="padding:24px;margin-bottom:20px;">
        <h3 style="font-size:15px;font-weight:600;margin-bottom:16px;"><i class="fa-solid fa-id-card" style="margin-right:8px;color:var(--primary);"></i> Thông tin cơ bản</h3>
        <div class="d-flex gap-4">
            <div class="form-group" style="flex:1;"><label class="form-label">MSSV</label><input type="text" class="form-input" value="{{ $student->student_code }}" disabled style="opacity:0.6;"></div>
            <div class="form-group" style="flex:1;"><label class="form-label">Họ *</label><input type="text" name="last_name" class="form-input" value="{{ old('last_name', $student->last_name) }}" required></div>
            <div class="form-group" style="flex:1;"><label class="form-label">Tên *</label><input type="text" name="first_name" class="form-input" value="{{ old('first_name', $student->first_name) }}" required></div>
        </div>
        <div class="d-flex gap-4">
            <div class="form-group" style="flex:1;"><label class="form-label">Giới tính</label><select name="gender" class="form-select"><option value="">—</option><option value="male" {{ old('gender',$student->gender)=='male'?'selected':'' }}>Nam</option><option value="female" {{ old('gender',$student->gender)=='female'?'selected':'' }}>Nữ</option></select></div>
            <div class="form-group" style="flex:1;"><label class="form-label">Ngày sinh</label><input type="date" name="birth_date" class="form-input" value="{{ old('birth_date', $student->birth_date?->format('Y-m-d')) }}"></div>
            <div class="form-group" style="flex:1;"><label class="form-label">Nơi sinh</label><input type="text" name="birth_place" class="form-input" value="{{ old('birth_place', $student->birth_place) }}"></div>
        </div>
        <div class="d-flex gap-4">
            <div class="form-group" style="flex:1;"><label class="form-label">CCCD</label><input type="text" name="id_number" class="form-input" value="{{ old('id_number', $student->id_number) }}"></div>
            <div class="form-group" style="flex:1;"><label class="form-label">Dân tộc</label><select name="ethnicity" class="form-select"><option value="">—</option>@foreach($ethnicities as $e)<option value="{{ $e->name }}" {{ old('ethnicity',$student->ethnicity)==$e->name?'selected':'' }}>{{ $e->name }}</option>@endforeach</select></div>
            <div class="form-group" style="flex:1;"><label class="form-label">Tôn giáo</label><select name="religion" class="form-select"><option value="">—</option>@foreach($religions as $r)<option value="{{ $r->name }}" {{ old('religion',$student->religion)==$r->name?'selected':'' }}>{{ $r->name }}</option>@endforeach</select></div>
        </div>
    </div>

    <div class="card" style="padding:24px;margin-bottom:20px;">
        <h3 style="font-size:15px;font-weight:600;margin-bottom:16px;"><i class="fa-solid fa-phone" style="margin-right:8px;color:var(--primary);"></i> Liên hệ & Trạng thái</h3>
        <div class="d-flex gap-4">
            <div class="form-group" style="flex:1;"><label class="form-label">SĐT</label><input type="text" name="phone" class="form-input" value="{{ old('phone', $student->phone) }}"></div>
            <div class="form-group" style="flex:1;"><label class="form-label">Email</label><input type="email" name="email" class="form-input" value="{{ old('email', $student->email) }}"></div>
            <div class="form-group" style="flex:1;"><label class="form-label">Trạng thái *</label>
                <select name="status" class="form-select" required>
                    @foreach(['dang_hoc'=>'🟢 Đang học','bao_luu'=>'🟡 Bảo lưu','thoi_hoc'=>'🔴 Thôi học','dinh_chi'=>'⛔ Đình chỉ','tot_nghiep'=>'✅ Tốt nghiệp','chuyen_truong'=>'🔄 Chuyển trường'] as $v=>$l)
                    <option value="{{ $v }}" {{ old('status',$student->status)==$v?'selected':'' }}>{{ $l }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="form-group"><label class="form-label">Địa chỉ</label><input type="text" name="address" class="form-input" value="{{ old('address', $student->address) }}"></div>
        <div class="form-group"><label class="form-label">Hộ khẩu</label><input type="text" name="permanent_address" class="form-input" value="{{ old('permanent_address', $student->permanent_address) }}"></div>
    </div>

    <div class="card" style="padding:24px;margin-bottom:20px;">
        <h3 style="font-size:15px;font-weight:600;margin-bottom:16px;"><i class="fa-solid fa-camera" style="margin-right:8px;color:var(--primary);"></i> Ảnh đại diện</h3>
        <div class="form-group">
            @if($student->photo)<div style="margin-bottom:8px;"><img src="{{ asset('storage/' . $student->photo) }}" alt="" style="width:80px;height:80px;border-radius:8px;object-fit:cover;"></div>@endif
            <input type="file" name="photo" class="form-input" accept="image/*"><div style="font-size:12px;color:var(--text-muted);margin-top:4px;">Để trống nếu không thay đổi.</div>
        </div>
    </div>

    <div class="d-flex gap-3">
        <button type="submit" class="btn btn-primary"><i class="fa-solid fa-check"></i> Cập nhật</button>
        <a href="{{ route('tchc-hssv.hssv.students.show', $student) }}" class="btn btn-secondary"><i class="fa-solid fa-arrow-left"></i> Quay lại</a>
    </div>
</form>
@endsection
