@extends('layouts.admin')
@section('title', 'Sửa lớp: ' . $studentClass->display_name)
@section('page-title', 'Sửa Lớp')
@section('breadcrumb')
    <a href="{{ route('dashboard') }}">Dashboard</a><span class="separator">/</span>
    <a href="{{ route('tchc-hssv.hssv.classes.index') }}">Lớp học</a><span class="separator">/</span><span>{{ $studentClass->display_name }}</span>
@endsection
@section('content')
<div class="page-header"><h1 class="page-title">Sửa lớp: {{ $studentClass->display_name }}</h1></div>
<div class="card" style="max-width:640px;padding:24px;">
    <form method="POST" action="{{ route('tchc-hssv.hssv.classes.update', $studentClass) }}">@csrf @method('PUT')
        <div class="d-flex gap-4">
            <div class="form-group" style="flex:1;"><label class="form-label">Mã lớp</label><input type="text" class="form-input" value="{{ $studentClass->code }}" disabled style="opacity:0.6;"></div>
            <div class="form-group" style="flex:2;"><label class="form-label">Tên lớp *</label><input type="text" name="name" class="form-input" value="{{ old('name', $studentClass->name) }}" required></div>
        </div>
        <div class="d-flex gap-4">
            <div class="form-group" style="flex:1;"><label class="form-label">Khóa học *</label>
                <select name="batch_id" class="form-select" required>
                    @foreach($batches as $b)<option value="{{ $b->id }}" {{ old('batch_id',$studentClass->batch_id)==$b->id?'selected':'' }}>{{ $b->name }}</option>@endforeach
                </select>
            </div>
            <div class="form-group" style="flex:1;"><label class="form-label">Thuộc Khoa</label>
                <select name="organization_id" class="form-select"><option value="">—</option>
                    @foreach($organizations as $org)<option value="{{ $org->id }}" {{ old('organization_id',$studentClass->organization_id)==$org->id?'selected':'' }}>{{ $org->name }}</option>@endforeach
                </select>
            </div>
        </div>
        <div class="d-flex gap-4">
            <div class="form-group" style="flex:1;"><label class="form-label">Nhóm</label><input type="text" name="class_group" class="form-input" value="{{ old('class_group', $studentClass->class_group) }}" placeholder="A, B, C..."></div>
            <div class="form-group" style="flex:1;"><label class="form-label">Lớp cha</label>
                <select name="parent_class_id" class="form-select"><option value="">— Không —</option>
                    @foreach($parentClasses as $pc)<option value="{{ $pc->id }}" {{ old('parent_class_id',$studentClass->parent_class_id)==$pc->id?'selected':'' }}>{{ $pc->display_name }}</option>@endforeach
                </select>
            </div>
        </div>
        <div class="d-flex gap-4">
            <div class="form-group" style="flex:1;"><label class="form-label">GVCN</label>
                <select name="homeroom_teacher_id" class="form-select"><option value="">—</option>
                    @foreach($teachers as $t)<option value="{{ $t->id }}" {{ old('homeroom_teacher_id',$studentClass->homeroom_teacher_id)==$t->id?'selected':'' }}>{{ $t->full_name }}</option>@endforeach
                </select>
            </div>
            <div class="form-group" style="flex:1;"><label class="form-label">Sĩ số tối đa</label><input type="number" name="capacity" class="form-input" value="{{ old('capacity', $studentClass->capacity) }}" min="1" max="200"></div>
        </div>
        <div class="form-group"><label class="form-label">Chương trình ĐT</label><input type="text" name="training_program" class="form-input" value="{{ old('training_program', $studentClass->training_program) }}"></div>
        <div class="form-group"><label class="form-label">Trạng thái *</label>
            <select name="status" class="form-select" required>
                <option value="active" {{ old('status',$studentClass->status)=='active'?'selected':'' }}>🟢 Đang hoạt động</option>
                <option value="graduated" {{ old('status',$studentClass->status)=='graduated'?'selected':'' }}>✅ Đã tốt nghiệp</option>
                <option value="closed" {{ old('status',$studentClass->status)=='closed'?'selected':'' }}>⛔ Đã đóng</option>
            </select>
        </div>
        <div class="form-group"><label class="form-label">Ghi chú</label><textarea name="note" class="form-input" rows="2">{{ old('note', $studentClass->note) }}</textarea></div>
        <div class="d-flex gap-3" style="margin-top:20px;">
            <button type="submit" class="btn btn-primary"><i class="fa-solid fa-check"></i> Cập nhật</button>
            <a href="{{ route('tchc-hssv.hssv.classes.show', $studentClass) }}" class="btn btn-secondary"><i class="fa-solid fa-arrow-left"></i> Quay lại</a>
        </div>
    </form>
</div>
@endsection
