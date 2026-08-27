@extends('layouts.admin')
@section('title', 'Phân công mới')
@section('page-title', 'Phân công mới')
@section('breadcrumb')<a href="{{ route('dashboard') }}">Dashboard</a><span class="separator">/</span><a href="{{ route('dao-tao.dt.class-subjects.index') }}">Phân công</a><span class="separator">/</span><span>Tạo</span>@endsection
@section('content')
<div class="page-header"><h1 class="page-title">Phân công giảng dạy mới</h1></div>
<div class="card" style="max-width:600px;padding:24px;">
    <form method="POST" action="{{ route('dao-tao.dt.class-subjects.store') }}">@csrf
        <div class="d-flex gap-4">
            <div class="form-group" style="flex:1;"><label class="form-label">Lớp *</label><select name="student_class_id" class="form-select" required><option value="">—</option>@foreach($classes as $c)<option value="{{ $c->id }}" {{ old('student_class_id')==$c->id?'selected':'' }}>{{ $c->display_name }}</option>@endforeach</select></div>
            <div class="form-group" style="flex:1;"><label class="form-label">Học kỳ *</label><select name="semester_id" class="form-select" required><option value="">—</option>@foreach($semesters as $s)<option value="{{ $s->id }}" {{ old('semester_id')==$s->id?'selected':'' }}>{{ $s->display_name }}</option>@endforeach</select></div>
        </div>
        <div class="form-group"><label class="form-label">Môn học *</label><select name="subject_id" class="form-select" required><option value="">—</option>@foreach($subjects as $s)<option value="{{ $s->id }}" {{ old('subject_id')==$s->id?'selected':'' }}>{{ $s->code }} — {{ $s->name }} ({{ $s->credits }} TC)</option>@endforeach</select></div>
        <div class="d-flex gap-4">
            <div class="form-group" style="flex:2;"><label class="form-label">Giảng viên</label><select name="teacher_id" class="form-select"><option value="">—</option>@foreach($teachers as $t)<option value="{{ $t->id }}" {{ old('teacher_id')==$t->id?'selected':'' }}>{{ $t->full_name }}</option>@endforeach</select></div>
            <div class="form-group" style="flex:1;"><label class="form-label">Phòng</label><input type="text" name="room" class="form-input" value="{{ old('room') }}" placeholder="VD: A201"></div>
        </div>
        <div class="form-group"><label class="form-label">Sĩ số tối đa</label><input type="number" name="max_students" class="form-input" value="{{ old('max_students') }}" min="1" style="max-width:120px;"></div>
        <div class="d-flex gap-3" style="margin-top:20px;">
            <button type="submit" class="btn btn-primary"><i class="fa-solid fa-check"></i> Phân công</button>
            <a href="{{ route('dao-tao.dt.class-subjects.index') }}" class="btn btn-secondary"><i class="fa-solid fa-arrow-left"></i> Quay lại</a>
        </div>
    </form>
</div>
@endsection
