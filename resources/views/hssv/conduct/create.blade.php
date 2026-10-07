@extends('layouts.admin')
@section('title', 'Nhập điểm rèn luyện')
@section('page-title', 'Nhập điểm RL')
@section('breadcrumb')
    <a href="{{ route('dashboard') }}">Dashboard</a><span class="separator">/</span>
    <a href="{{ route('tchc-hssv.hssv.conduct.index') }}">Điểm rèn luyện</a><span class="separator">/</span><span>Nhập mới</span>
@endsection
@section('content')
<div class="page-header"><h1 class="page-title">Nhập điểm rèn luyện</h1></div>
<div class="card" style="max-width:560px;padding:24px;">
    <form method="POST" action="{{ route('tchc-hssv.hssv.conduct.store') }}">@csrf
        <div class="form-group"><label class="form-label">Sinh viên *</label>
            <select name="student_id" class="form-select" required><option value="">— Chọn —</option>@foreach($students as $s)<option value="{{ $s->id }}" {{ old('student_id')==$s->id?'selected':'' }}>{{ $s->student_code }} — {{ $s->full_name }}</option>@endforeach</select></div>
        <div class="d-flex gap-4">
            <div class="form-group" style="flex:1;"><label class="form-label">Học kỳ *</label>
                <select name="semester" class="form-select" required><option value="HK1" {{ old('semester')=='HK1'?'selected':'' }}>Học kỳ 1</option><option value="HK2" {{ old('semester')=='HK2'?'selected':'' }}>Học kỳ 2</option></select></div>
            <div class="form-group" style="flex:1;"><label class="form-label">Năm học *</label><input type="text" name="academic_year" class="form-input" value="{{ old('academic_year', date('Y').'-'.(date('Y')+1)) }}" required placeholder="VD: 2024-2025"></div>
        </div>
        <div class="d-flex gap-4">
            <div class="form-group" style="flex:1;"><label class="form-label">Điểm (0-100) *</label><input type="number" name="score" class="form-input" value="{{ old('score') }}" min="0" max="100" required></div>
            <div class="form-group" style="flex:1;"><label class="form-label">Xếp loại</label>
                <select name="grade" class="form-select"><option value="">— Tự động —</option>
                    @foreach(['xuat_sac'=>'Xuất sắc','gioi'=>'Giỏi','kha'=>'Khá','trung_binh'=>'Trung bình','yeu'=>'Yếu','kem'=>'Kém'] as $v=>$l)<option value="{{ $v }}" {{ old('grade')==$v?'selected':'' }}>{{ $l }}</option>@endforeach
                </select></div>
        </div>
        <div class="form-group"><label class="form-label">Ghi chú</label><textarea name="note" class="form-input" rows="2">{{ old('note') }}</textarea></div>
        <div class="d-flex gap-3" style="margin-top:20px;">
            <button type="submit" class="btn btn-primary"><i class="fa-solid fa-check"></i> Lưu điểm</button>
            <a href="{{ route('tchc-hssv.hssv.conduct.index') }}" class="btn btn-secondary"><i class="fa-solid fa-arrow-left"></i> Quay lại</a>
        </div>
    </form>
</div>
@endsection
