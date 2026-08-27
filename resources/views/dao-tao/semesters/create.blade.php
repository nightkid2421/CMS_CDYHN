@extends('layouts.admin')
@section('title', 'Thêm học kỳ')
@section('page-title', 'Thêm HK')
@section('breadcrumb')<a href="{{ route('dashboard') }}">Dashboard</a><span class="separator">/</span><a href="{{ route('dao-tao.dt.semesters.index') }}">Học kỳ</a><span class="separator">/</span><span>Thêm</span>@endsection
@section('content')
<div class="page-header"><h1 class="page-title">Thêm học kỳ</h1></div>
<div class="card" style="padding:24px;max-width:600px;">
    <form method="POST" action="{{ route('dao-tao.dt.semesters.store') }}">@csrf
        <div class="d-flex gap-4">
            <div class="form-group" style="flex:1;"><label class="form-label">Mã HK <span class="required">*</span></label><input type="text" name="code" class="form-input @error('code') is-invalid @enderror" placeholder="VD: HK1-2025" value="{{ old('code') }}" required>@error('code')<div class="form-error">{{ $message }}</div>@enderror</div>
            <div class="form-group" style="flex:1;"><label class="form-label">Tên HK <span class="required">*</span></label><input type="text" name="name" class="form-input" placeholder="VD: Học kỳ 1" value="{{ old('name') }}" required></div>
        </div>
        <div class="form-group">
            <label class="form-label">Năm học <span class="required">*</span></label>
            <div class="d-flex gap-2 align-center">
                <input type="text" name="academic_year_code" class="form-input @error('academic_year_code') is-invalid @enderror"
                    placeholder="VD: 2025-2026" value="{{ old('academic_year_code', $suggestedYear ?? '') }}"
                    pattern="\d{4}-\d{4}" required style="max-width:180px;">
                @if($academicYears->count() > 0)
                <span style="color:var(--text-muted);font-size:12px;">hoặc chọn:</span>
                <select id="yearSelect" class="form-select" style="max-width:200px;" onchange="if(this.value) document.querySelector('[name=academic_year_code]').value=this.value">
                    <option value="">— Chọn —</option>
                    @foreach($academicYears as $y)<option value="{{ $y->code }}">{{ $y->code }}</option>@endforeach
                </select>
                @endif
            </div>
            @error('academic_year_code')<div class="form-error">{{ $message }}</div>@enderror
            <small style="color:var(--text-muted);">Nhập theo format YYYY-YYYY. Hệ thống tự tạo năm học nếu chưa có.</small>
        </div>
        <div class="d-flex gap-4">
            <div class="form-group" style="flex:1;"><label class="form-label">Từ ngày <span class="required">*</span></label><input type="date" name="start_date" class="form-input" value="{{ old('start_date') }}" required></div>
            <div class="form-group" style="flex:1;"><label class="form-label">Đến ngày <span class="required">*</span></label><input type="date" name="end_date" class="form-input" value="{{ old('end_date') }}" required></div>
        </div>
        <div class="d-flex gap-3" style="margin-top:16px;">
            <button type="submit" class="btn btn-primary"><i class="fa-solid fa-save"></i> Tạo</button>
            <a href="{{ route('dao-tao.dt.semesters.index') }}" class="btn btn-secondary"><i class="fa-solid fa-arrow-left"></i> Quay lại</a>
        </div>
    </form>
</div>
@endsection
