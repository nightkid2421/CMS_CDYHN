@extends('layouts.admin')
@section('title', 'Tạo lớp học')
@section('page-title', 'Tạo lớp')
@section('breadcrumb')
    <a href="{{ route('dashboard') }}">Dashboard</a><span class="separator">/</span>
    <a href="{{ route('tchc-hssv.hssv.classes.index') }}">Lớp học</a><span class="separator">/</span><span>Tạo mới</span>
@endsection
@section('content')
<div class="page-header"><h1 class="page-title">Tạo lớp học mới</h1><p class="page-subtitle">Tạo lớp chính hoặc nhóm con (A, B, C...)</p></div>
<div class="card" style="max-width:640px;padding:24px;">
    <form method="POST" action="{{ route('tchc-hssv.hssv.classes.store') }}">@csrf
        <div class="d-flex gap-4">
            <div class="form-group" style="flex:1;"><label class="form-label">Mã lớp *</label><input type="text" name="code" class="form-input @error('code') is-invalid @enderror" value="{{ old('code') }}" placeholder="VD: DD_K24A" required>@error('code')<div class="form-error">{{ $message }}</div>@enderror</div>
            <div class="form-group" style="flex:2;"><label class="form-label">Tên lớp *</label><input type="text" name="name" class="form-input" value="{{ old('name') }}" placeholder="VD: Điều dưỡng K24" required></div>
        </div>
        <div class="d-flex gap-4">
            <div class="form-group" style="flex:1;"><label class="form-label">Khóa học *</label>
                <select name="batch_id" class="form-select" required>
                    <option value="">— Chọn —</option>
                    @foreach($batches as $b)<option value="{{ $b->id }}" {{ old('batch_id', request('batch_id')) == $b->id ? 'selected' : '' }}>{{ $b->name }}</option>@endforeach
                </select>
            </div>
            <div class="form-group" style="flex:1;"><label class="form-label">Thuộc Khoa</label>
                <select name="organization_id" class="form-select">
                    <option value="">— Chọn —</option>
                    @foreach($organizations as $org)<option value="{{ $org->id }}" {{ old('organization_id') == $org->id ? 'selected' : '' }}>{{ $org->name }}</option>@endforeach
                </select>
            </div>
        </div>
        <div class="d-flex gap-4">
            <div class="form-group" style="flex:1;"><label class="form-label">Nhóm (A/B/C)</label><input type="text" name="class_group" class="form-input" value="{{ old('class_group') }}" placeholder="Để trống nếu là lớp chính"><div style="font-size:11px;color:var(--text-muted);margin-top:2px;">Ví dụ: A, B, C — để trống = lớp chính</div></div>
            <div class="form-group" style="flex:1;"><label class="form-label">Lớp cha (nếu là nhóm)</label>
                <select name="parent_class_id" class="form-select">
                    <option value="">— Không (lớp độc lập) —</option>
                    @foreach($parentClasses as $pc)<option value="{{ $pc->id }}" {{ old('parent_class_id') == $pc->id ? 'selected' : '' }}>{{ $pc->display_name }}</option>@endforeach
                </select>
            </div>
        </div>
        <div class="d-flex gap-4">
            <div class="form-group" style="flex:1;"><label class="form-label">GVCN</label>
                <select name="homeroom_teacher_id" class="form-select">
                    <option value="">— Chọn —</option>
                    @foreach($teachers as $t)<option value="{{ $t->id }}" {{ old('homeroom_teacher_id') == $t->id ? 'selected' : '' }}>{{ $t->full_name }}</option>@endforeach
                </select>
            </div>
            <div class="form-group" style="flex:1;"><label class="form-label">Sĩ số tối đa</label><input type="number" name="capacity" class="form-input" value="{{ old('capacity') }}" min="1" max="200" placeholder="VD: 40"></div>
        </div>
        <div class="form-group"><label class="form-label">Chương trình ĐT</label><input type="text" name="training_program" class="form-input" value="{{ old('training_program') }}" placeholder="VD: Cao đẳng Điều dưỡng"></div>
        <div class="form-group"><label class="form-label">Ghi chú</label><textarea name="note" class="form-input" rows="2">{{ old('note') }}</textarea></div>
        <div class="d-flex gap-3" style="margin-top:20px;">
            <button type="submit" class="btn btn-primary"><i class="fa-solid fa-check"></i> Tạo lớp</button>
            <a href="{{ route('tchc-hssv.hssv.classes.index') }}" class="btn btn-secondary"><i class="fa-solid fa-arrow-left"></i> Quay lại</a>
        </div>
    </form>
</div>
@endsection
