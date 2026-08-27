@extends('layouts.admin')
@section('title', 'Sửa CV đi #' . $documentOutgoing->document_number)
@section('page-title', 'Sửa CV đi')
@section('breadcrumb')
    <a href="{{ route('dashboard') }}">Dashboard</a><span class="separator">/</span>
    <a href="{{ route('tchc-hssv.congvan.outgoing.index') }}">Công văn đi</a><span class="separator">/</span><span>Sửa #{{ $documentOutgoing->document_number }}</span>
@endsection
@section('content')
<div class="page-header"><h1 class="page-title">Sửa CV đi #{{ $documentOutgoing->document_number }}</h1></div>
<div class="card" style="max-width:640px;padding:24px;">
    <form method="POST" action="{{ route('tchc-hssv.congvan.outgoing.update', $documentOutgoing) }}">@csrf @method('PUT')
        <div class="d-flex gap-4">
            <div class="form-group" style="flex:1;"><label class="form-label">Số CV</label><input type="text" class="form-input" value="{{ $documentOutgoing->document_number }}" disabled style="opacity:0.6;"></div>
            <div class="form-group" style="flex:1;"><label class="form-label">Ngày ban hành *</label><input type="date" name="issued_date" class="form-input" value="{{ old('issued_date', $documentOutgoing->issued_date?->format('Y-m-d')) }}" required></div>
        </div>
        <div class="form-group"><label class="form-label">Nơi nhận *</label><input type="text" name="recipient" class="form-input" value="{{ old('recipient', $documentOutgoing->recipient) }}" required></div>
        <div class="form-group"><label class="form-label">Trích yếu *</label><textarea name="subject" class="form-input" rows="3" required>{{ old('subject', $documentOutgoing->subject) }}</textarea></div>
        <div class="d-flex gap-4">
            <div class="form-group" style="flex:1;"><label class="form-label">Độ khẩn</label>
                <select name="urgency" class="form-select">@foreach(['thuong'=>'Thường','khan'=>'Khẩn','thuong_khan'=>'Thượng khẩn','hoa_toc'=>'Hỏa tốc'] as $v=>$l)<option value="{{ $v }}" {{ old('urgency',$documentOutgoing->urgency)==$v?'selected':'' }}>{{ $l }}</option>@endforeach</select>
            </div>
            <div class="form-group" style="flex:1;"><label class="form-label">Phân loại</label>
                <select name="category" class="form-select"><option value="chung" {{ old('category',$documentOutgoing->category)=='chung'?'selected':'' }}>Chung</option><option value="chuyen_mon_dt" {{ old('category',$documentOutgoing->category)=='chuyen_mon_dt'?'selected':'' }}>Chuyên môn ĐT</option></select>
            </div>
        </div>
        <div class="d-flex gap-4">
            <div class="form-group" style="flex:1;"><label class="form-label">Đơn vị soạn</label>
                <select name="department_id" class="form-select"><option value="">—</option>@foreach($departments as $d)<option value="{{ $d->id }}" {{ old('department_id',$documentOutgoing->department_id)==$d->id?'selected':'' }}>{{ $d->name }}</option>@endforeach</select>
            </div>
            <div class="form-group" style="flex:1;"><label class="form-label">Trạng thái *</label>
                <select name="status" class="form-select" required>@foreach(['du_thao'=>'Dự thảo','cho_duyet'=>'Chờ duyệt','da_gui'=>'Đã gửi','huy'=>'Đã hủy'] as $v=>$l)<option value="{{ $v }}" {{ old('status',$documentOutgoing->status)==$v?'selected':'' }}>{{ $l }}</option>@endforeach</select>
            </div>
        </div>
        <div class="d-flex gap-3" style="margin-top:20px;">
            <button type="submit" class="btn btn-primary"><i class="fa-solid fa-check"></i> Cập nhật</button>
            <a href="{{ route('tchc-hssv.congvan.outgoing.show', $documentOutgoing) }}" class="btn btn-secondary"><i class="fa-solid fa-arrow-left"></i> Quay lại</a>
        </div>
    </form>
</div>
@endsection
