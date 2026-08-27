@extends('layouts.admin')
@section('title', 'Thêm giấy tờ CB')
@section('page-title', 'Thêm giấy tờ')
@section('breadcrumb')
    <a href="{{ route('dashboard') }}">Dashboard</a><span class="separator">/</span>
    <a href="{{ route('tchc-hssv.tchc.staff-docs.index') }}">Giấy tờ CB</a><span class="separator">/</span><span>Thêm mới</span>
@endsection
@section('content')
<div class="page-header"><h1 class="page-title">Thêm giấy tờ cán bộ</h1></div>
<div class="card" style="max-width:600px;padding:24px;">
    <form method="POST" action="{{ route('tchc-hssv.tchc.staff-docs.store') }}">@csrf
        <div class="form-group"><label class="form-label">Cán bộ *</label>
            <select name="staff_id" class="form-select" required><option value="">— Chọn —</option>@foreach($staffList as $s)<option value="{{ $s->id }}" {{ old('staff_id')==$s->id?'selected':'' }}>{{ $s->staff_code }} — {{ $s->full_name }}</option>@endforeach</select></div>
        <div class="d-flex gap-4">
            <div class="form-group" style="flex:1;"><label class="form-label">Loại *</label>
                <select name="document_type" class="form-select" required>
                    <option value="bang_cap" {{ old('document_type')=='bang_cap'?'selected':'' }}>Bằng cấp</option>
                    <option value="chung_chi" {{ old('document_type')=='chung_chi'?'selected':'' }}>Chứng chỉ</option>
                    <option value="quyet_dinh" {{ old('document_type')=='quyet_dinh'?'selected':'' }}>Quyết định</option>
                    <option value="cccd" {{ old('document_type')=='cccd'?'selected':'' }}>CCCD/CMND</option>
                    <option value="khac" {{ old('document_type')=='khac'?'selected':'' }}>Khác</option>
                </select></div>
            <div class="form-group" style="flex:1;"><label class="form-label">Tên giấy tờ *</label><input type="text" name="name" class="form-input" value="{{ old('name') }}" required placeholder="VD: Bằng ĐH Y"></div>
        </div>
        <div class="d-flex gap-4">
            <div class="form-group" style="flex:1;"><label class="form-label">Số hiệu</label><input type="text" name="number" class="form-input" value="{{ old('number') }}"></div>
            <div class="form-group" style="flex:1;"><label class="form-label">Ngày cấp</label><input type="date" name="issued_date" class="form-input" value="{{ old('issued_date') }}"></div>
        </div>
        <div class="form-group"><label class="form-label">Nơi cấp</label><input type="text" name="issued_by" class="form-input" value="{{ old('issued_by') }}"></div>
        <div class="form-group"><label class="form-label">Ghi chú</label><textarea name="note" class="form-input" rows="2">{{ old('note') }}</textarea></div>
        <div class="d-flex gap-3" style="margin-top:20px;">
            <button type="submit" class="btn btn-primary"><i class="fa-solid fa-check"></i> Lưu</button>
            <a href="{{ route('tchc-hssv.tchc.staff-docs.index') }}" class="btn btn-secondary"><i class="fa-solid fa-arrow-left"></i> Quay lại</a>
        </div>
    </form>
</div>
@endsection
