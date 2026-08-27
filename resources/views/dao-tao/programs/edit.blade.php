@extends('layouts.admin')
@section('title', 'Sửa CTĐT: ' . $trainingProgram->name)
@section('page-title', 'Sửa CTĐT')
@section('breadcrumb')
    <a href="{{ route('dashboard') }}">Dashboard</a><span class="separator">/</span>
    <a href="{{ route('dao-tao.dt.programs.index') }}">CTĐT</a><span class="separator">/</span><span>Sửa</span>
@endsection
@section('content')
<div class="page-header"><h1 class="page-title">Sửa: {{ $trainingProgram->name }}</h1></div>
<div class="card" style="max-width:640px;padding:24px;">
    <form method="POST" action="{{ route('dao-tao.dt.programs.update', $trainingProgram) }}">@csrf @method('PUT')
        <div class="d-flex gap-4">
            <div class="form-group" style="flex:1;"><label class="form-label">Mã CTĐT</label><input type="text" class="form-input" value="{{ $trainingProgram->code }}" disabled style="opacity:0.6;"></div>
            <div class="form-group" style="flex:2;"><label class="form-label">Tên CTĐT *</label><input type="text" name="name" class="form-input" value="{{ old('name', $trainingProgram->name) }}" required></div>
        </div>
        <div class="d-flex gap-4">
            <div class="form-group" style="flex:1;"><label class="form-label">Trình độ *</label>
                <select name="level" class="form-select" required>@foreach(['cao_dang'=>'Cao đẳng','trung_cap'=>'Trung cấp','so_cap'=>'Sơ cấp','chung_chi'=>'Chứng chỉ'] as $v=>$l)<option value="{{ $v }}" {{ old('level',$trainingProgram->level)==$v?'selected':'' }}>{{ $l }}</option>@endforeach</select></div>
            <div class="form-group" style="flex:1;"><label class="form-label">Thời gian (tháng)</label><input type="number" name="duration_months" class="form-input" value="{{ old('duration_months', $trainingProgram->duration_months) }}" required></div>
            <div class="form-group" style="flex:1;"><label class="form-label">Tổng tín chỉ</label><input type="number" name="total_credits" class="form-input" value="{{ old('total_credits', $trainingProgram->total_credits) }}"></div>
        </div>
        <div class="d-flex gap-4">
            <div class="form-group" style="flex:1;"><label class="form-label">Khoa</label>
                <select name="organization_id" class="form-select"><option value="">—</option>@foreach($organizations as $o)<option value="{{ $o->id }}" {{ old('organization_id',$trainingProgram->organization_id)==$o->id?'selected':'' }}>{{ $o->name }}</option>@endforeach</select></div>
            <div class="form-group" style="flex:1;"><label class="form-label">Trạng thái *</label>
                <select name="status" class="form-select" required>@foreach(['active'=>'Hoạt động','draft'=>'Nháp','archived'=>'Lưu trữ'] as $v=>$l)<option value="{{ $v }}" {{ old('status',$trainingProgram->status)==$v?'selected':'' }}>{{ $l }}</option>@endforeach</select></div>
        </div>
        <div class="form-group"><label class="form-label">Mô tả</label><textarea name="description" class="form-input" rows="3">{{ old('description', $trainingProgram->description) }}</textarea></div>
        <div class="form-group"><label class="form-label">Mục tiêu</label><textarea name="objectives" class="form-input" rows="3">{{ old('objectives', $trainingProgram->objectives) }}</textarea></div>
        <div class="d-flex gap-3" style="margin-top:20px;">
            <button type="submit" class="btn btn-primary"><i class="fa-solid fa-check"></i> Cập nhật</button>
            <a href="{{ route('dao-tao.dt.programs.show', $trainingProgram) }}" class="btn btn-secondary"><i class="fa-solid fa-arrow-left"></i> Quay lại</a>
        </div>
    </form>
</div>
@endsection
