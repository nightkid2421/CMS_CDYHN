@extends('layouts.admin')
@section('title', 'Sửa lịch thi')
@section('content')
<div class="page-header"><h1 class="page-title">Sửa lịch thi</h1></div>
<div class="card" style="padding:24px;max-width:600px;">
    <form method="POST" action="{{ route('dao-tao.dt.exams.update', $exam) }}">@csrf @method('PUT')
        <div class="form-group">
            <label class="form-label">Phân công</label>
            <div class="form-input" style="background:var(--glass-bg);cursor:not-allowed;">{{ $exam->classSubject?->studentClass?->display_name }} — {{ $exam->classSubject?->subject?->name }}</div>
        </div>
        <div class="d-flex gap-4">
            <div class="form-group" style="flex:1;">
                <label class="form-label">Nhóm thi</label>
                <select name="student_class_id" class="form-select">
                    <option value="">Cả lớp</option>
                    @foreach($exam->classSubject?->studentClass?->groups ?? [] as $g)
                    <option value="{{ $g->id }}" {{ $exam->student_class_id == $g->id ? 'selected' : '' }}>{{ $g->display_name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group" style="flex:1;">
                <label class="form-label">Loại thi</label>
                <select name="exam_type" class="form-select" required>
                    @foreach(['giua_ky'=>'Giữa kỳ','cuoi_ky'=>'Cuối kỳ','phuc_khao'=>'Phúc khảo'] as $v=>$l)
                    <option value="{{ $v }}" {{ $exam->exam_type == $v ? 'selected' : '' }}>{{ $l }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="d-flex gap-4">
            <div class="form-group" style="flex:1;">
                <label class="form-label">Ngày thi</label>
                <input type="date" name="exam_date" class="form-input" value="{{ $exam->exam_date->format('Y-m-d') }}" required>
            </div>
            <div class="form-group" style="flex:1;">
                <label class="form-label">Ca thi</label>
                <select name="exam_slot" class="form-select" required>
                    @foreach(\App\Models\ExamSchedule::SLOTS as $k => $s)
                    <option value="{{ $k }}" {{ $exam->exam_slot == $k ? 'selected' : '' }}>{{ $s['label'] }} ({{ $s['time'] }})</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="form-group"><label class="form-label">Phòng</label><input type="text" name="room" class="form-input" value="{{ $exam->room }}"></div>
        <div class="form-group">
            <label class="form-label">Giám thị</label>
            <select name="supervisor_ids[]" class="form-select" multiple style="min-height:80px;">
                @foreach($teachers as $t)
                <option value="{{ $t->id }}" {{ in_array($t->id, $exam->supervisor_ids ?? []) ? 'selected' : '' }}>{{ $t->full_name }}</option>
                @endforeach
            </select>
        </div>
        <div class="form-group"><label class="form-label">Ghi chú</label><textarea name="note" class="form-input" rows="2">{{ $exam->note }}</textarea></div>
        <div class="d-flex gap-3"><button type="submit" class="btn btn-primary"><i class="fa-solid fa-check"></i> Cập nhật</button><a href="{{ route('dao-tao.dt.exams.index') }}" class="btn btn-secondary">Quay lại</a></div>
    </form>
</div>
@endsection
