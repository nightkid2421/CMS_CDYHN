@extends('layouts.admin')
@section('title', 'Tạo hợp đồng')
@section('page-title', 'Tạo HĐ')
@section('breadcrumb')
    <a href="{{ route('dashboard') }}">Dashboard</a><span class="separator">/</span>
    <a href="{{ route('tchc-hssv.tchc.contracts.index') }}">Hợp đồng</a><span class="separator">/</span><span>Tạo mới</span>
@endsection
@section('content')
<div class="page-header"><h1 class="page-title">Tạo hợp đồng mới</h1></div>
<div class="card" style="max-width:600px;padding:24px;">
    <form method="POST" action="{{ route('tchc-hssv.tchc.contracts.store') }}">@csrf
        <div class="d-flex gap-4">
            <div class="form-group" style="flex:1;"><label class="form-label">Số HĐ *</label><input type="text" name="contract_number" class="form-input @error('contract_number') is-invalid @enderror" value="{{ old('contract_number') }}" required>@error('contract_number')<div class="form-error">{{ $message }}</div>@enderror</div>
            <div class="form-group" style="flex:1;"><label class="form-label">Cán bộ *</label>
                <select name="staff_id" class="form-select" required><option value="">— Chọn —</option>@foreach($staffList as $s)<option value="{{ $s->id }}" {{ old('staff_id')==$s->id?'selected':'' }}>{{ $s->full_name }}</option>@endforeach</select></div>
        </div>
        <div class="d-flex gap-4">
            <div class="form-group" style="flex:1;"><label class="form-label">Loại HĐ *</label>
                <select name="contract_type" class="form-select" required>
                    <option value="thu_viec" {{ old('contract_type')=='thu_viec'?'selected':'' }}>Thử việc</option>
                    <option value="co_thoi_han" {{ old('contract_type')=='co_thoi_han'?'selected':'' }}>Có thời hạn</option>
                    <option value="khong_thoi_han" {{ old('contract_type')=='khong_thoi_han'?'selected':'' }}>Không thời hạn</option>
                    <option value="phu_luc" {{ old('contract_type')=='phu_luc'?'selected':'' }}>Phụ lục HĐ</option>
                </select></div>
            <div class="form-group" style="flex:1;"><label class="form-label">Ngày ký *</label><input type="date" name="signed_date" class="form-input" value="{{ old('signed_date', date('Y-m-d')) }}" required></div>
        </div>
        <div class="d-flex gap-4">
            <div class="form-group" style="flex:1;"><label class="form-label">Từ ngày *</label><input type="date" name="start_date" class="form-input" value="{{ old('start_date', date('Y-m-d')) }}" required></div>
            <div class="form-group" style="flex:1;"><label class="form-label">Đến ngày</label><input type="date" name="end_date" class="form-input" value="{{ old('end_date') }}"><div style="font-size:11px;color:var(--text-muted);">Bỏ trống = vô hạn</div></div>
        </div>
        <div class="form-group"><label class="form-label">Ghi chú</label><textarea name="note" class="form-input" rows="2">{{ old('note') }}</textarea></div>
        <div class="d-flex gap-3" style="margin-top:20px;">
            <button type="submit" class="btn btn-primary"><i class="fa-solid fa-check"></i> Tạo HĐ</button>
            <a href="{{ route('tchc-hssv.tchc.contracts.index') }}" class="btn btn-secondary"><i class="fa-solid fa-arrow-left"></i> Quay lại</a>
        </div>
    </form>
</div>
@endsection
