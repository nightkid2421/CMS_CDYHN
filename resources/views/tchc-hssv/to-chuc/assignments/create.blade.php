@extends('layouts.admin')
@section('title', 'Tạo bổ nhiệm')
@section('page-title', 'Tạo bổ nhiệm')
@section('breadcrumb')
    <a href="{{ route('dashboard') }}">Dashboard</a><span class="separator">/</span>
    <a href="{{ route('tchc-hssv.tchc.assignments.index') }}">Bổ nhiệm</a><span class="separator">/</span><span>Tạo mới</span>
@endsection
@section('content')
<div class="page-header"><h1 class="page-title">Tạo bổ nhiệm / điều chuyển</h1></div>
<div class="card" style="max-width:600px;padding:24px;">
    <form method="POST" action="{{ route('tchc-hssv.tchc.assignments.store') }}">@csrf
        <div class="form-group"><label class="form-label">Cán bộ *</label>
            <select name="staff_id" class="form-select" required><option value="">— Chọn —</option>@foreach($staffList as $s)<option value="{{ $s->id }}" {{ old('staff_id')==$s->id?'selected':'' }}>{{ $s->staff_code }} — {{ $s->full_name }}</option>@endforeach</select></div>
        <div class="d-flex gap-4">
            <div class="form-group" style="flex:1;"><label class="form-label">Loại *</label>
                <select name="assignment_type" class="form-select" required>
                    <option value="bo_nhiem" {{ old('assignment_type')=='bo_nhiem'?'selected':'' }}>Bổ nhiệm</option>
                    <option value="dieu_chuyen" {{ old('assignment_type')=='dieu_chuyen'?'selected':'' }}>Điều chuyển</option>
                    <option value="bien_che" {{ old('assignment_type')=='bien_che'?'selected':'' }}>Biên chế</option>
                    <option value="mien_nhiem" {{ old('assignment_type')=='mien_nhiem'?'selected':'' }}>Miễn nhiệm</option>
                </select></div>
            <div class="form-group" style="flex:1;"><label class="form-label">Số QĐ</label><input type="text" name="decision_number" class="form-input" value="{{ old('decision_number') }}"></div>
        </div>
        <div class="d-flex gap-4">
            <div class="form-group" style="flex:1;"><label class="form-label">Từ đơn vị</label>
                <select name="from_organization_id" class="form-select"><option value="">—</option>@foreach($organizations as $o)<option value="{{ $o->id }}" {{ old('from_organization_id')==$o->id?'selected':'' }}>{{ $o->name }}</option>@endforeach</select></div>
            <div class="form-group" style="flex:1;"><label class="form-label">Đến đơn vị</label>
                <select name="to_organization_id" class="form-select"><option value="">—</option>@foreach($organizations as $o)<option value="{{ $o->id }}" {{ old('to_organization_id')==$o->id?'selected':'' }}>{{ $o->name }}</option>@endforeach</select></div>
        </div>
        <div class="d-flex gap-4">
            <div class="form-group" style="flex:1;"><label class="form-label">Chức vụ mới</label>
                <select name="new_position_id" class="form-select"><option value="">—</option>@foreach($positions as $p)<option value="{{ $p->id }}" {{ old('new_position_id')==$p->id?'selected':'' }}>{{ $p->name }}</option>@endforeach</select></div>
            <div class="form-group" style="flex:1;"><label class="form-label">Ngày QĐ *</label><input type="date" name="decision_date" class="form-input" value="{{ old('decision_date', date('Y-m-d')) }}" required></div>
        </div>
        <div class="form-group"><label class="form-label">Ghi chú</label><textarea name="note" class="form-input" rows="2">{{ old('note') }}</textarea></div>
        <div class="d-flex gap-3" style="margin-top:20px;">
            <button type="submit" class="btn btn-primary"><i class="fa-solid fa-check"></i> Lưu</button>
            <a href="{{ route('tchc-hssv.tchc.assignments.index') }}" class="btn btn-secondary"><i class="fa-solid fa-arrow-left"></i> Quay lại</a>
        </div>
    </form>
</div>
@endsection
