@extends('layouts.admin')
@section('title', 'Sửa CV đến')
@section('page-title', 'Sửa CV đến')
@section('breadcrumb')
    <a href="{{ route('dashboard') }}">Dashboard</a><span class="separator">/</span>
    <a href="{{ route('tchc-hssv.congvan.incoming.index') }}">Công văn đến</a><span class="separator">/</span><span>Sửa</span>
@endsection
@section('content')
<div class="page-header"><h1 class="page-title">Sửa công văn đến</h1></div>
<div class="card" style="max-width:640px;padding:24px;">
    <form method="POST" action="{{ route('tchc-hssv.congvan.incoming.update', $documentIncoming) }}">@csrf @method('PUT')
        <div class="d-flex gap-4">
            <div class="form-group" style="flex:1;"><label class="form-label">Số CV gốc</label><input type="text" name="reference_number" class="form-input" value="{{ old('reference_number', $documentIncoming->reference_number) }}"></div>
            <div class="form-group" style="flex:1;"><label class="form-label">Ngày ban hành</label><input type="date" name="issued_date" class="form-input" value="{{ old('issued_date', $documentIncoming->issued_date?->format('Y-m-d')) }}"></div>
            <div class="form-group" style="flex:1;"><label class="form-label">Ngày nhận *</label><input type="date" name="received_date" class="form-input" value="{{ old('received_date', $documentIncoming->received_date->format('Y-m-d')) }}" required></div>
        </div>
        <div class="form-group"><label class="form-label">Cơ quan gửi *</label><input type="text" name="sender" class="form-input" value="{{ old('sender', $documentIncoming->sender) }}" required></div>
        <div class="form-group"><label class="form-label">Trích yếu *</label><textarea name="subject" class="form-input" rows="3" required>{{ old('subject', $documentIncoming->subject) }}</textarea></div>
        <div class="d-flex gap-4">
            <div class="form-group" style="flex:1;"><label class="form-label">Độ khẩn</label>
                <select name="urgency" class="form-select">@foreach(['thuong'=>'Thường','khan'=>'Khẩn','thuong_khan'=>'Thượng khẩn','hoa_toc'=>'Hỏa tốc'] as $v=>$l)<option value="{{ $v }}" {{ old('urgency',$documentIncoming->urgency)==$v?'selected':'' }}>{{ $l }}</option>@endforeach</select></div>
            <div class="form-group" style="flex:1;"><label class="form-label">Phân loại</label>
                <select name="category" class="form-select"><option value="chung" {{ old('category',$documentIncoming->category)=='chung'?'selected':'' }}>Chung</option><option value="chuyen_mon_dt" {{ old('category',$documentIncoming->category)=='chuyen_mon_dt'?'selected':'' }}>Chuyên môn ĐT</option></select></div>
        </div>
        <div class="d-flex gap-4">
            <div class="form-group" style="flex:1;"><label class="form-label">Chuyển cho đơn vị</label>
                <select name="assigned_department_id" class="form-select"><option value="">—</option>@foreach($departments as $d)<option value="{{ $d->id }}" {{ old('assigned_department_id',$documentIncoming->assigned_department_id)==$d->id?'selected':'' }}>{{ $d->name }}</option>@endforeach</select></div>
            <div class="form-group" style="flex:1;"><label class="form-label">Trạng thái *</label>
                <select name="status" class="form-select" required>@foreach(['chua_xu_ly'=>'Chưa xử lý','dang_xu_ly'=>'Đang xử lý','da_xu_ly'=>'Đã xử lý'] as $v=>$l)<option value="{{ $v }}" {{ old('status',$documentIncoming->status)==$v?'selected':'' }}>{{ $l }}</option>@endforeach</select></div>
        </div>
        <div class="form-group"><label class="form-label">Ghi chú</label><textarea name="note" class="form-input" rows="2">{{ old('note', $documentIncoming->note) }}</textarea></div>
        <div class="d-flex gap-3" style="margin-top:20px;">
            <button type="submit" class="btn btn-primary"><i class="fa-solid fa-check"></i> Cập nhật</button>
            <a href="{{ route('tchc-hssv.congvan.incoming.show', $documentIncoming) }}" class="btn btn-secondary"><i class="fa-solid fa-arrow-left"></i> Quay lại</a>
        </div>
    </form>
</div>
@endsection
