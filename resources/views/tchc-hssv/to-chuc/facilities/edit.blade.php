@extends('layouts.admin')
@section('title', 'Sửa: ' . $facility->name)
@section('content')
<div class="page-header d-flex justify-between align-center">
    <h1 class="page-title">Sửa: {{ $facility->name }}</h1>
    <a href="{{ route('tchc-hssv.tchc.facilities.show', $facility) }}" class="btn btn-secondary"><i class="fa-solid fa-arrow-left"></i></a>
</div>
<div class="card" style="padding:24px;max-width:700px;">
<form method="POST" action="{{ route('tchc-hssv.tchc.facilities.update', $facility) }}">@csrf @method('PUT')
    <div class="d-flex gap-4">
        <div class="form-group" style="flex:1;"><label class="form-label">Mã</label><input type="text" class="form-input" value="{{ $facility->code }}" disabled style="opacity:0.6;"></div>
        <div class="form-group" style="flex:2;"><label class="form-label">Tên <span class="required">*</span></label><input type="text" name="name" class="form-input" value="{{ $facility->name }}" required></div>
    </div>
    <div class="d-flex gap-4">
        <div class="form-group" style="flex:1;"><label class="form-label">Loại</label>
        <select name="category" class="form-select">@foreach(\App\Models\Facility::CATEGORIES as $k=>$v)<option value="{{ $k }}" {{ $facility->category==$k?'selected':'' }}>{{ $v }}</option>@endforeach</select></div>
        <div class="form-group" style="flex:1;"><label class="form-label">Trạng thái</label>
        <select name="status" class="form-select">@foreach(\App\Models\Facility::STATUSES as $k=>$v)<option value="{{ $k }}" {{ $facility->status==$k?'selected':'' }}>{{ $v }}</option>@endforeach</select></div>
    </div>
    <div class="d-flex gap-4">
        <div class="form-group" style="flex:2;"><label class="form-label">Vị trí</label><input type="text" name="location" class="form-input" value="{{ $facility->location }}"></div>
        <div class="form-group" style="flex:1;"><label class="form-label">Sức chứa</label><input type="number" name="capacity" class="form-input" value="{{ $facility->capacity }}"></div>
    </div>
    <div class="d-flex gap-4">
        <div class="form-group" style="flex:1;"><label class="form-label">Ngày mua</label><input type="date" name="purchase_date" class="form-input" value="{{ $facility->purchase_date?->format('Y-m-d') }}"></div>
        <div class="form-group" style="flex:1;"><label class="form-label">Giá (VNĐ)</label><input type="number" name="purchase_price" class="form-input" value="{{ $facility->purchase_price }}"></div>
        <div class="form-group" style="flex:1;"><label class="form-label">Tình trạng</label><input type="text" name="current_condition" class="form-input" value="{{ $facility->current_condition }}"></div>
    </div>
    <div class="form-group"><label class="form-label">Đơn vị quản lý</label>
    <select name="assigned_to_org_id" class="form-select"><option value="">— Không —</option>@foreach($organizations as $o)<option value="{{ $o->id }}" {{ $facility->assigned_to_org_id==$o->id?'selected':'' }}>{{ $o->name }}</option>@endforeach</select></div>
    <div class="form-group"><label class="form-label">Ghi chú</label><textarea name="note" class="form-input" rows="2">{{ $facility->note }}</textarea></div>
    <button type="submit" class="btn btn-primary"><i class="fa-solid fa-save"></i> Cập nhật</button>
</form>
</div>
@endsection
