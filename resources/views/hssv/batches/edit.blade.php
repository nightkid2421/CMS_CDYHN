@extends('layouts.admin')
@section('title', 'Sửa khóa: ' . $batch->name)
@section('page-title', 'Sửa Khóa')
@section('breadcrumb')
    <a href="{{ route('dashboard') }}">Dashboard</a><span class="separator">/</span>
    <a href="{{ route('tchc-hssv.hssv.batches.index') }}">Khóa học</a><span class="separator">/</span><span>{{ $batch->name }}</span>
@endsection
@section('content')
<div class="page-header"><h1 class="page-title">Sửa khóa: {{ $batch->name }}</h1></div>
<div class="card" style="max-width:560px;padding:24px;">
    <form method="POST" action="{{ route('tchc-hssv.hssv.batches.update', $batch) }}">@csrf @method('PUT')
        <div class="d-flex gap-4">
            <div class="form-group" style="flex:1;"><label class="form-label">Mã khóa</label><input type="text" class="form-input" value="{{ $batch->code }}" disabled style="opacity:0.6;"></div>
            <div class="form-group" style="flex:2;"><label class="form-label">Tên khóa *</label><input type="text" name="name" class="form-input" value="{{ old('name', $batch->name) }}" required></div>
        </div>
        <div class="d-flex gap-4">
            <div class="form-group" style="flex:1;"><label class="form-label">Năm bắt đầu *</label><input type="number" name="start_year" class="form-input" value="{{ old('start_year', $batch->start_year) }}" required></div>
            <div class="form-group" style="flex:1;"><label class="form-label">Năm kết thúc</label><input type="number" name="end_year" class="form-input" value="{{ old('end_year', $batch->end_year) }}"></div>
            <div class="form-group" style="flex:1;"><label class="form-label">Thời gian ĐT *</label><select name="duration_years" class="form-select" required>@for($y=1;$y<=7;$y++)<option value="{{ $y }}" {{ old('duration_years', $batch->duration_years)==$y?'selected':'' }}>{{ $y }} năm</option>@endfor</select></div>
        </div>
        <div class="form-group"><label class="form-label">Trạng thái *</label>
            <select name="status" class="form-select" required>
                @foreach(['dang_tuyen'=>'🟡 Đang tuyển sinh','dang_hoc'=>'🟢 Đang học','da_tot_nghiep'=>'✅ Đã tốt nghiệp','dong'=>'⛔ Đã đóng'] as $v=>$l)
                <option value="{{ $v }}" {{ old('status',$batch->status)==$v?'selected':'' }}>{{ $l }}</option>
                @endforeach
            </select>
        </div>
        <div class="form-group"><label class="form-label">Ghi chú</label><textarea name="note" class="form-input" rows="2">{{ old('note', $batch->note) }}</textarea></div>
        <div class="d-flex gap-3" style="margin-top:20px;">
            <button type="submit" class="btn btn-primary"><i class="fa-solid fa-check"></i> Cập nhật</button>
            <a href="{{ route('tchc-hssv.hssv.batches.show', $batch) }}" class="btn btn-secondary"><i class="fa-solid fa-arrow-left"></i> Quay lại</a>
        </div>
    </form>
</div>
@endsection
