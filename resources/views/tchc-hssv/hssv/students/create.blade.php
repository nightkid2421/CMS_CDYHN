@extends('layouts.admin')
@section('title', 'Thêm sinh viên')
@section('page-title', 'Thêm sinh viên')
@section('breadcrumb')
    <a href="{{ route('dashboard') }}">Dashboard</a><span class="separator">/</span>
    <a href="{{ route('tchc-hssv.hssv.students.index') }}">Sinh viên</a><span class="separator">/</span><span>Thêm mới</span>
@endsection
@section('content')
<div class="page-header"><h1 class="page-title">Thêm hồ sơ sinh viên mới</h1></div>
<form method="POST" action="{{ route('tchc-hssv.hssv.students.store') }}" enctype="multipart/form-data">
    @csrf
    <div class="card" style="padding:24px;margin-bottom:20px;">
        <h3 style="font-size:15px;font-weight:600;margin-bottom:16px;"><i class="fa-solid fa-id-card" style="margin-right:8px;color:var(--primary);"></i> Thông tin cơ bản</h3>
        <div class="d-flex gap-4">
            <div class="form-group" style="flex:1;"><label class="form-label">MSSV *</label><input type="text" name="student_code" class="form-input @error('student_code') is-invalid @enderror" value="{{ old('student_code') }}" required>@error('student_code')<div class="form-error">{{ $message }}</div>@enderror</div>
            <div class="form-group" style="flex:1;"><label class="form-label">Họ *</label><input type="text" name="last_name" class="form-input @error('last_name') is-invalid @enderror" value="{{ old('last_name') }}" required>@error('last_name')<div class="form-error">{{ $message }}</div>@enderror</div>
            <div class="form-group" style="flex:1;"><label class="form-label">Tên *</label><input type="text" name="first_name" class="form-input @error('first_name') is-invalid @enderror" value="{{ old('first_name') }}" required>@error('first_name')<div class="form-error">{{ $message }}</div>@enderror</div>
        </div>
        <div class="d-flex gap-4">
            <div class="form-group" style="flex:1;"><label class="form-label">Giới tính</label><select name="gender" class="form-select"><option value="">—</option><option value="male" {{ old('gender')=='male'?'selected':'' }}>Nam</option><option value="female" {{ old('gender')=='female'?'selected':'' }}>Nữ</option></select></div>
            <div class="form-group" style="flex:1;"><label class="form-label">Ngày sinh</label><input type="date" name="birth_date" class="form-input" value="{{ old('birth_date') }}"></div>
            <div class="form-group" style="flex:1;"><label class="form-label">Nơi sinh</label><input type="text" name="birth_place" class="form-input" value="{{ old('birth_place') }}"></div>
        </div>
        <div class="d-flex gap-4">
            <div class="form-group" style="flex:1;"><label class="form-label">CCCD</label><input type="text" name="id_number" class="form-input" value="{{ old('id_number') }}"></div>
            <div class="form-group" style="flex:1;"><label class="form-label">Dân tộc</label><select name="ethnicity" class="form-select"><option value="">—</option>@foreach($ethnicities as $e)<option value="{{ $e->name }}" {{ old('ethnicity')==$e->name?'selected':'' }}>{{ $e->name }}</option>@endforeach</select></div>
            <div class="form-group" style="flex:1;"><label class="form-label">Tôn giáo</label><select name="religion" class="form-select"><option value="">—</option>@foreach($religions as $r)<option value="{{ $r->name }}" {{ old('religion')==$r->name?'selected':'' }}>{{ $r->name }}</option>@endforeach</select></div>
        </div>
    </div>

    <div class="card" style="padding:24px;margin-bottom:20px;">
        <h3 style="font-size:15px;font-weight:600;margin-bottom:16px;"><i class="fa-solid fa-users-rectangle" style="margin-right:8px;color:var(--primary);"></i> Khóa & Lớp</h3>
        <div class="d-flex gap-4">
            <div class="form-group" style="flex:1;"><label class="form-label">Khóa học</label>
                <select name="batch_id" class="form-select">
                    <option value="">— Chọn khóa —</option>
                    @foreach($batches as $b)<option value="{{ $b->id }}" {{ old('batch_id') == $b->id ? 'selected' : '' }}>{{ $b->name }}</option>@endforeach
                </select>
            </div>
            <div class="form-group" style="flex:1;"><label class="form-label">Lớp</label>
                <select name="class_id" class="form-select">
                    <option value="">— Chọn lớp —</option>
                    @foreach($classes as $c)<option value="{{ $c->id }}" {{ old('class_id') == $c->id ? 'selected' : '' }}>{{ $c->display_name }} ({{ $c->batch?->code ?? '?' }})</option>@endforeach
                </select>
            </div>
        </div>
    </div>

    <div class="card" style="padding:24px;margin-bottom:20px;">
        <h3 style="font-size:15px;font-weight:600;margin-bottom:16px;"><i class="fa-solid fa-phone" style="margin-right:8px;color:var(--primary);"></i> Liên hệ</h3>
        <div class="d-flex gap-4">
            <div class="form-group" style="flex:1;"><label class="form-label">SĐT</label><input type="text" name="phone" class="form-input" value="{{ old('phone') }}"></div>
            <div class="form-group" style="flex:1;"><label class="form-label">Email</label><input type="email" name="email" class="form-input" value="{{ old('email') }}"></div>
            <div class="form-group" style="flex:1;"><label class="form-label">Ngày nhập học</label><input type="date" name="enrollment_date" class="form-input" value="{{ old('enrollment_date') }}"></div>
        </div>
        <div class="form-group"><label class="form-label">Địa chỉ</label><input type="text" name="address" class="form-input" value="{{ old('address') }}"></div>
        <div class="form-group"><label class="form-label">Hộ khẩu</label><input type="text" name="permanent_address" class="form-input" value="{{ old('permanent_address') }}"></div>
    </div>

    <div class="card" style="padding:24px;margin-bottom:20px;">
        <h3 style="font-size:15px;font-weight:600;margin-bottom:16px;"><i class="fa-solid fa-camera" style="margin-right:8px;color:var(--primary);"></i> Ảnh</h3>
        <div class="form-group"><input type="file" name="photo" class="form-input" accept="image/*"><div style="font-size:12px;color:var(--text-muted);margin-top:4px;">JPG, PNG. Tối đa 2MB.</div></div>
    </div>

    <div class="d-flex gap-3">
        <button type="submit" class="btn btn-primary"><i class="fa-solid fa-check"></i> Tạo hồ sơ</button>
        <a href="{{ route('tchc-hssv.hssv.students.index') }}" class="btn btn-secondary"><i class="fa-solid fa-arrow-left"></i> Quay lại</a>
    </div>
</form>
@endsection
