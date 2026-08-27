@extends('layouts.admin')
@section('title', 'Sửa phân công')
@section('content')
<div class="page-header"><h1 class="page-title">Sửa phân công: {{ $classSubject->subject->name }}</h1></div>
<div class="card" style="max-width:560px;padding:24px;">
    <form method="POST" action="{{ route('dao-tao.dt.class-subjects.update', $classSubject) }}">@csrf @method('PUT')
        <div style="padding:12px;background:var(--glass-bg-hover);border-radius:8px;margin-bottom:16px;font-size:13px;">
            <strong>Lớp:</strong> {{ $classSubject->studentClass->display_name }} · <strong>Môn:</strong> {{ $classSubject->subject->name }} · <strong>HK:</strong> {{ $classSubject->semester->display_name }}
        </div>
        <div class="d-flex gap-4">
            <div class="form-group" style="flex:2;"><label class="form-label">Giảng viên</label><select name="teacher_id" class="form-select"><option value="">—</option>@foreach($teachers as $t)<option value="{{ $t->id }}" {{ old('teacher_id',$classSubject->teacher_id)==$t->id?'selected':'' }}>{{ $t->full_name }}</option>@endforeach</select></div>
            <div class="form-group" style="flex:1;"><label class="form-label">Phòng</label><input type="text" name="room" class="form-input" value="{{ old('room', $classSubject->room) }}"></div>
        </div>
        <div class="d-flex gap-4">
            <div class="form-group" style="flex:1;"><label class="form-label">Sĩ số max</label><input type="number" name="max_students" class="form-input" value="{{ old('max_students', $classSubject->max_students) }}" min="1"></div>
            <div class="form-group" style="flex:1;"><label class="form-label">Trạng thái</label><select name="status" class="form-select">@foreach(['active'=>'Đang dạy','completed'=>'Hoàn thành','cancelled'=>'Đã hủy'] as $v=>$l)<option value="{{ $v }}" {{ old('status',$classSubject->status)==$v?'selected':'' }}>{{ $l }}</option>@endforeach</select></div>
        </div>
        <div class="form-group"><label class="form-label">Ghi chú</label><textarea name="note" class="form-input" rows="2">{{ old('note', $classSubject->note) }}</textarea></div>
        <div class="d-flex gap-3" style="margin-top:20px;"><button type="submit" class="btn btn-primary"><i class="fa-solid fa-check"></i> Cập nhật</button><a href="{{ route('dao-tao.dt.class-subjects.index') }}" class="btn btn-secondary"><i class="fa-solid fa-arrow-left"></i></a></div>
    </form>
</div>
@endsection
