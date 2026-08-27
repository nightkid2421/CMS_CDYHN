@extends('layouts.admin')
@section('title', 'Thêm CSVC')
@section('content')
<div class="page-header d-flex justify-between align-center">
    <h1 class="page-title">Thêm cơ sở vật chất</h1>
    <a href="{{ route('tchc-hssv.tchc.facilities.index') }}" class="btn btn-secondary"><i class="fa-solid fa-arrow-left"></i></a>
</div>
<div class="card" style="padding:24px;max-width:700px;">
<form method="POST" action="{{ route('tchc-hssv.tchc.facilities.store') }}">@csrf
    <div class="d-flex gap-4">
        <div class="form-group" style="flex:1;"><label class="form-label">Mã <span class="required">*</span></label><input type="text" name="code" class="form-input" value="{{ old('code') }}" required placeholder="VD: PH-101"></div>
        <div class="form-group" style="flex:2;"><label class="form-label">Tên <span class="required">*</span></label><input type="text" name="name" class="form-input" value="{{ old('name') }}" required placeholder="VD: Phòng học 101"></div>
    </div>
    <div class="d-flex gap-4">
        <div class="form-group" style="flex:1;"><label class="form-label">Loại <span class="required">*</span></label>
        <select name="category" class="form-select" required>@foreach(\App\Models\Facility::CATEGORIES as $k=>$v)<option value="{{ $k }}">{{ $v }}</option>@endforeach</select></div>
        <div class="form-group" style="flex:1;"><label class="form-label">Trạng thái</label>
        <select name="status" class="form-select">@foreach(\App\Models\Facility::STATUSES as $k=>$v)<option value="{{ $k }}">{{ $v }}</option>@endforeach</select></div>
    </div>
    <div class="d-flex gap-4">
        <div class="form-group" style="flex:2;"><label class="form-label">Vị trí</label><input type="text" name="location" class="form-input" placeholder="VD: Tầng 1 - Tòa A"></div>
        <div class="form-group" style="flex:1;"><label class="form-label">Sức chứa</label><input type="number" name="capacity" class="form-input" min="0" placeholder="Người"></div>
    </div>
    <div class="d-flex gap-4">
        <div class="form-group" style="flex:1;"><label class="form-label">Ngày mua</label><input type="date" name="purchase_date" class="form-input"></div>
        <div class="form-group" style="flex:1;"><label class="form-label">Giá (VNĐ)</label><input type="number" name="purchase_price" class="form-input" min="0"></div>
        <div class="form-group" style="flex:1;"><label class="form-label">Tình trạng</label><input type="text" name="current_condition" class="form-input" placeholder="Mới/Tốt/Cũ"></div>
    </div>
    <div class="form-group"><label class="form-label">Đơn vị quản lý</label>
    <select name="assigned_to_org_id" class="form-select"><option value="">— Không —</option>@foreach($organizations as $o)<option value="{{ $o->id }}">{{ $o->name }}</option>@endforeach</select></div>
    <div class="form-group"><label class="form-label">Ghi chú</label><textarea name="note" class="form-input" rows="2"></textarea></div>
    <button type="submit" class="btn btn-primary"><i class="fa-solid fa-save"></i> Lưu</button>
</form>
</div>
@endsection
