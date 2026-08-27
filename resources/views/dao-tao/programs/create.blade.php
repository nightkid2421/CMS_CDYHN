@extends('layouts.admin')
@section('title', 'Tạo CTĐT')
@section('page-title', 'Tạo CTĐT')
@section('breadcrumb')
    <a href="{{ route('dashboard') }}">Dashboard</a><span class="separator">/</span>
    <a href="{{ route('dao-tao.dt.programs.index') }}">CTĐT</a><span class="separator">/</span><span>Tạo mới</span>
@endsection
@section('content')
<div class="page-header"><h1 class="page-title">Tạo chương trình đào tạo mới</h1></div>
<div class="card" style="max-width:640px;padding:24px;">
    <form method="POST" action="{{ route('dao-tao.dt.programs.store') }}">@csrf
        <div class="d-flex gap-4">
            <div class="form-group" style="flex:1;"><label class="form-label">Mã CTĐT *</label><input type="text" name="code" class="form-input @error('code') is-invalid @enderror" value="{{ old('code') }}" required placeholder="VD: CD_DD">@error('code')<div class="form-error">{{ $message }}</div>@enderror</div>
            <div class="form-group" style="flex:2;"><label class="form-label">Tên CTĐT *</label><input type="text" name="name" class="form-input" value="{{ old('name') }}" required placeholder="VD: Cao đẳng Điều dưỡng"></div>
        </div>
        <div class="d-flex gap-4">
            <div class="form-group" style="flex:1;"><label class="form-label">Trình độ *</label>
                <select name="level" class="form-select" required>@foreach(['cao_dang'=>'Cao đẳng','trung_cap'=>'Trung cấp','so_cap'=>'Sơ cấp','chung_chi'=>'Chứng chỉ'] as $v=>$l)<option value="{{ $v }}" {{ old('level')==$v?'selected':'' }}>{{ $l }}</option>@endforeach</select></div>
            <div class="form-group" style="flex:1;"><label class="form-label">Thời gian (tháng) *</label><input type="number" name="duration_months" class="form-input" value="{{ old('duration_months', 36) }}" required min="1" max="60"></div>
            <div class="form-group" style="flex:1;"><label class="form-label">Tổng tín chỉ</label><input type="number" name="total_credits" class="form-input" value="{{ old('total_credits', 0) }}" min="0"></div>
        </div>
        <div class="form-group"><label class="form-label">Khoa phụ trách</label>
            <select name="organization_id" class="form-select"><option value="">— Chọn khoa —</option>@foreach($organizations as $o)<option value="{{ $o->id }}" {{ old('organization_id')==$o->id?'selected':'' }}>{{ $o->name }}</option>@endforeach</select></div>
        <div class="form-group"><label class="form-label">Mô tả</label><textarea name="description" class="form-input" rows="3">{{ old('description') }}</textarea></div>
        <div class="form-group"><label class="form-label">Mục tiêu đào tạo</label><textarea name="objectives" class="form-input" rows="3">{{ old('objectives') }}</textarea></div>
        <div class="d-flex gap-3" style="margin-top:20px;">
            <button type="submit" class="btn btn-primary"><i class="fa-solid fa-check"></i> Tạo CTĐT</button>
            <a href="{{ route('dao-tao.dt.programs.index') }}" class="btn btn-secondary"><i class="fa-solid fa-arrow-left"></i> Quay lại</a>
        </div>
    </form>
</div>
@endsection
