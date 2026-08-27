@extends('layouts.admin')
@section('title', 'Sửa học kỳ')
@section('page-title', 'Sửa HK')
@section('breadcrumb')<a href="{{ route('dashboard') }}">Dashboard</a><span class="separator">/</span><a href="{{ route('dao-tao.dt.semesters.index') }}">Học kỳ</a><span class="separator">/</span><span>Sửa</span>@endsection
@section('content')
<div class="page-header"><h1 class="page-title">Sửa học kỳ: {{ $semester->name }}</h1></div>
<div class="card" style="padding:24px;max-width:600px;">
    <form method="POST" action="{{ route('dao-tao.dt.semesters.update', $semester) }}">@csrf @method('PUT')
        <div class="d-flex gap-4">
            <div class="form-group" style="flex:1;"><label class="form-label">Mã HK</label><div class="form-input" style="background:var(--glass-bg);opacity:0.7;">{{ $semester->code }}</div></div>
            <div class="form-group" style="flex:1;"><label class="form-label">Tên HK <span class="required">*</span></label><input type="text" name="name" class="form-input" value="{{ old('name', $semester->name) }}" required></div>
        </div>
        <div class="form-group">
            <label class="form-label">Năm học <span class="required">*</span></label>
            <div class="d-flex gap-2 align-center">
                <input type="text" name="academic_year_code" class="form-input @error('academic_year_code') is-invalid @enderror"
                    placeholder="VD: 2025-2026" value="{{ old('academic_year_code', $currentYearCode ?? '') }}"
                    pattern="\d{4}-\d{4}" required style="max-width:180px;">
                @if($academicYears->count() > 0)
                <span style="color:var(--text-muted);font-size:12px;">hoặc chọn:</span>
                <select class="form-select" style="max-width:200px;" onchange="if(this.value) document.querySelector('[name=academic_year_code]').value=this.value">
                    <option value="">— Chọn —</option>
                    @foreach($academicYears as $y)<option value="{{ $y->code }}" {{ ($currentYearCode ?? '') == $y->code ? 'selected' : '' }}>{{ $y->code }}</option>@endforeach
                </select>
                @endif
            </div>
            @error('academic_year_code')<div class="form-error">{{ $message }}</div>@enderror
            <small style="color:var(--text-muted);">Nhập YYYY-YYYY. Hệ thống tự tạo năm học nếu chưa có.</small>
        </div>
        <div class="d-flex gap-4">
            <div class="form-group" style="flex:1;"><label class="form-label">Từ ngày</label><input type="date" name="start_date" class="form-input" value="{{ old('start_date', $semester->start_date?->format('Y-m-d')) }}" required></div>
            <div class="form-group" style="flex:1;"><label class="form-label">Đến ngày</label><input type="date" name="end_date" class="form-input" value="{{ old('end_date', $semester->end_date?->format('Y-m-d')) }}" required></div>
        </div>
        <div class="form-group">
            <label class="form-label">Trạng thái</label>
            <select name="status" class="form-select" required>
                <option value="active" {{ old('status', $semester->status) == 'active' ? 'selected' : '' }}>Đang hoạt động</option>
                <option value="closed" {{ old('status', $semester->status) == 'closed' ? 'selected' : '' }}>Đã kết thúc</option>
            </select>
        </div>
        <div class="d-flex gap-3" style="margin-top:16px;">
            <button type="submit" class="btn btn-primary"><i class="fa-solid fa-check"></i> Cập nhật</button>
            <a href="{{ route('dao-tao.dt.semesters.index') }}" class="btn btn-secondary"><i class="fa-solid fa-arrow-left"></i> Quay lại</a>
        </div>
    </form>
</div>
@endsection
