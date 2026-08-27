@extends('layouts.admin')
@section('title', 'Thêm Khóa học')
@section('page-title', 'Thêm Khóa')
@section('breadcrumb')
    <a href="{{ route('dashboard') }}">Dashboard</a><span class="separator">/</span>
    <a href="{{ route('tchc-hssv.hssv.batches.index') }}">Khóa học</a><span class="separator">/</span><span>Thêm mới</span>
@endsection
@section('content')
<div class="page-header"><h1 class="page-title">Thêm Khóa học mới</h1></div>
<div class="card" style="max-width:560px;padding:24px;">
    <form method="POST" action="{{ route('tchc-hssv.hssv.batches.store') }}">@csrf
        <div class="d-flex gap-4">
            <div class="form-group" style="flex:1;"><label class="form-label">Mã khóa *</label><input type="text" name="code" class="form-input @error('code') is-invalid @enderror" value="{{ old('code', 'K' . $currentYear) }}" required placeholder="VD: K2024">@error('code')<div class="form-error">{{ $message }}</div>@enderror</div>
            <div class="form-group" style="flex:2;"><label class="form-label">Tên khóa *</label><input type="text" name="name" class="form-input" value="{{ old('name', 'Khóa ' . $currentYear . '-' . ($currentYear + 3)) }}" required></div>
        </div>
        <div class="d-flex gap-4">
            <div class="form-group" style="flex:1;"><label class="form-label">Năm bắt đầu *</label><input type="number" name="start_year" class="form-input" value="{{ old('start_year', $currentYear) }}" min="2000" max="2100" required></div>
            <div class="form-group" style="flex:1;"><label class="form-label">Năm kết thúc</label><input type="number" name="end_year" class="form-input" value="{{ old('end_year', $currentYear + 3) }}" min="2000" max="2100"></div>
            <div class="form-group" style="flex:1;"><label class="form-label">Thời gian ĐT *</label>
                <select name="duration_years" class="form-select" required>
                    @for($y = 1; $y <= 7; $y++)<option value="{{ $y }}" {{ old('duration_years', 3) == $y ? 'selected' : '' }}>{{ $y }} năm</option>@endfor
                </select>
            </div>
        </div>
        <div class="form-group"><label class="form-label">Trạng thái</label>
            <select name="status" class="form-select">
                <option value="dang_tuyen" {{ old('status','dang_tuyen')=='dang_tuyen'?'selected':'' }}>🟡 Đang tuyển sinh</option>
                <option value="dang_hoc" {{ old('status')=='dang_hoc'?'selected':'' }}>🟢 Đang học</option>
            </select>
        </div>
        <div class="form-group"><label class="form-label">Ghi chú</label><textarea name="note" class="form-input" rows="2">{{ old('note') }}</textarea></div>
        <div class="d-flex gap-3" style="margin-top:20px;">
            <button type="submit" class="btn btn-primary"><i class="fa-solid fa-check"></i> Tạo khóa</button>
            <a href="{{ route('tchc-hssv.hssv.batches.index') }}" class="btn btn-secondary"><i class="fa-solid fa-arrow-left"></i> Quay lại</a>
        </div>
    </form>
</div>
@endsection
