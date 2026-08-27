@extends('layouts.admin')
@section('title', 'Soạn công văn đi')
@section('page-title', 'Soạn CV đi')
@section('breadcrumb')
    <a href="{{ route('dashboard') }}">Dashboard</a><span class="separator">/</span>
    <a href="{{ route('tchc-hssv.congvan.outgoing.index') }}">Công văn đi</a><span class="separator">/</span><span>Soạn mới</span>
@endsection
@section('content')
<div class="page-header"><h1 class="page-title">Soạn công văn đi mới</h1></div>
<div class="card" style="max-width:640px;padding:24px;">
    <form method="POST" action="{{ route('tchc-hssv.congvan.outgoing.store') }}">@csrf
        <div class="d-flex gap-4">
            <div class="form-group" style="flex:1;"><label class="form-label">Ngày ban hành *</label><input type="date" name="issued_date" class="form-input" value="{{ old('issued_date', date('Y-m-d')) }}" required></div>
            <div class="form-group" style="flex:1;"><label class="form-label">Độ khẩn *</label>
                <select name="urgency" class="form-select" required>
                    <option value="thuong" {{ old('urgency','thuong')=='thuong'?'selected':'' }}>Thường</option>
                    <option value="khan" {{ old('urgency')=='khan'?'selected':'' }}>Khẩn</option>
                    <option value="thuong_khan" {{ old('urgency')=='thuong_khan'?'selected':'' }}>Thượng khẩn</option>
                    <option value="hoa_toc" {{ old('urgency')=='hoa_toc'?'selected':'' }}>Hỏa tốc</option>
                </select>
            </div>
        </div>
        <div class="form-group"><label class="form-label">Nơi nhận *</label><input type="text" name="recipient" class="form-input @error('recipient') is-invalid @enderror" value="{{ old('recipient') }}" required placeholder="VD: Sở Y tế Hà Nội">@error('recipient')<div class="form-error">{{ $message }}</div>@enderror</div>
        <div class="form-group"><label class="form-label">Trích yếu *</label><textarea name="subject" class="form-input @error('subject') is-invalid @enderror" rows="3" required placeholder="Nội dung chính...">{{ old('subject') }}</textarea>@error('subject')<div class="form-error">{{ $message }}</div>@enderror</div>
        <div class="d-flex gap-4">
            <div class="form-group" style="flex:1;"><label class="form-label">Phân loại</label>
                <select name="category" class="form-select"><option value="chung" {{ old('category','chung')=='chung'?'selected':'' }}>Chung</option><option value="chuyen_mon_dt" {{ old('category')=='chuyen_mon_dt'?'selected':'' }}>Chuyên môn ĐT</option></select>
            </div>
            <div class="form-group" style="flex:1;"><label class="form-label">Đơn vị soạn</label>
                <select name="department_id" class="form-select"><option value="">— Chọn —</option>@foreach($departments as $dept)<option value="{{ $dept->id }}" {{ old('department_id')==$dept->id?'selected':'' }}>{{ $dept->name }}</option>@endforeach</select>
            </div>
        </div>
        <div class="d-flex gap-3" style="margin-top:20px;">
            <button type="submit" class="btn btn-primary"><i class="fa-solid fa-check"></i> Tạo & Soạn thảo</button>
            <a href="{{ route('tchc-hssv.congvan.outgoing.index') }}" class="btn btn-secondary"><i class="fa-solid fa-arrow-left"></i> Quay lại</a>
        </div>
    </form>
</div>
<div style="margin-top:12px;padding:12px;background:var(--glass-bg-hover,#f8f9fa);border-radius:8px;font-size:13px;color:var(--text-muted);max-width:640px;">
    <i class="fa-solid fa-circle-info" style="color:var(--primary);margin-right:4px;"></i> Số công văn sẽ được <strong>tự động sinh</strong> theo thứ tự.
</div>
@endsection
