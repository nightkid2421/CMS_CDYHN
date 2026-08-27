@extends('layouts.admin')
@section('title', 'Tiếp nhận công văn đến')
@section('page-title', 'Tiếp nhận CV')
@section('breadcrumb')
    <a href="{{ route('dashboard') }}">Dashboard</a><span class="separator">/</span>
    <a href="{{ route('tchc-hssv.congvan.incoming.index') }}">Công văn đến</a><span class="separator">/</span><span>Tiếp nhận</span>
@endsection
@section('content')
<div class="page-header"><h1 class="page-title">Tiếp nhận công văn đến</h1></div>
<div class="card" style="max-width:640px;padding:24px;">
    <form method="POST" action="{{ route('tchc-hssv.congvan.incoming.store') }}">
        @csrf
        <div class="d-flex gap-4">
            <div class="form-group" style="flex:1;"><label class="form-label">Số CV gốc</label><input type="text" name="reference_number" class="form-input" value="{{ old('reference_number') }}"></div>
            <div class="form-group" style="flex:1;"><label class="form-label">Ngày ban hành</label><input type="date" name="issued_date" class="form-input" value="{{ old('issued_date') }}"></div>
            <div class="form-group" style="flex:1;"><label class="form-label">Ngày nhận *</label><input type="date" name="received_date" class="form-input" value="{{ old('received_date', date('Y-m-d')) }}" required></div>
        </div>
        <div class="form-group"><label class="form-label">Cơ quan gửi *</label><input type="text" name="sender" class="form-input @error('sender') is-invalid @enderror" value="{{ old('sender') }}" required>@error('sender')<div class="form-error">{{ $message }}</div>@enderror</div>
        <div class="form-group"><label class="form-label">Trích yếu *</label><textarea name="subject" class="form-input @error('subject') is-invalid @enderror" rows="3" required>{{ old('subject') }}</textarea>@error('subject')<div class="form-error">{{ $message }}</div>@enderror</div>
        <div class="d-flex gap-4">
            <div class="form-group" style="flex:1;"><label class="form-label">Độ khẩn *</label>
                <select name="urgency" class="form-select" required>
                    <option value="thuong" {{ old('urgency','thuong')=='thuong'?'selected':'' }}>Thường</option>
                    <option value="khan" {{ old('urgency')=='khan'?'selected':'' }}>Khẩn</option>
                    <option value="thuong_khan" {{ old('urgency')=='thuong_khan'?'selected':'' }}>Thượng khẩn</option>
                    <option value="hoa_toc" {{ old('urgency')=='hoa_toc'?'selected':'' }}>Hỏa tốc</option>
                </select>
            </div>
            <div class="form-group" style="flex:1;"><label class="form-label">Phân loại</label>
                <select name="category" class="form-select">
                    <option value="chung" {{ old('category','chung')=='chung'?'selected':'' }}>Chung</option>
                    <option value="chuyen_mon_dt" {{ old('category')=='chuyen_mon_dt'?'selected':'' }}>Chuyên môn ĐT</option>
                </select>
            </div>
        </div>
        <div class="form-group"><label class="form-label">Chuyển cho đơn vị</label>
            <select name="assigned_department_id" class="form-select">
                <option value="">— Chọn —</option>
                @foreach($departments as $dept)<option value="{{ $dept->id }}" {{ old('assigned_department_id')==$dept->id?'selected':'' }}>{{ $dept->name }}</option>@endforeach
            </select>
        </div>
        <div class="form-group"><label class="form-label">Ghi chú</label><textarea name="note" class="form-input" rows="2">{{ old('note') }}</textarea></div>
        <div class="d-flex gap-3" style="margin-top:20px;">
            <button type="submit" class="btn btn-primary"><i class="fa-solid fa-check"></i> Tiếp nhận</button>
            <a href="{{ route('tchc-hssv.congvan.incoming.index') }}" class="btn btn-secondary"><i class="fa-solid fa-arrow-left"></i> Quay lại</a>
        </div>
    </form>
</div>
@endsection
