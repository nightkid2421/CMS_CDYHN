@extends('layouts.admin')
@section('title', 'Sửa TKB')
@section('content')
<div class="page-header"><h1 class="page-title">Sửa giờ học</h1></div>
<div class="card" style="padding:24px;max-width:600px;">
    <form method="POST" action="{{ route('dao-tao.dt.timetable.update', $timetable) }}">@csrf @method('PUT')
        <div class="form-group">
            <label class="form-label">Phân công</label>
            <div class="form-input" style="background:var(--glass-bg);cursor:not-allowed;">{{ $timetable->classSubject?->studentClass?->display_name }} — {{ $timetable->classSubject?->subject?->name }}</div>
        </div>
        <div class="form-group">
            <label class="form-label">Áp dụng cho</label>
            <select name="student_class_id" class="form-select">
                <option value="">Cả lớp</option>
                @foreach($subGroups as $g)<option value="{{ $g->id }}" {{ $timetable->student_class_id == $g->id ? 'selected' : '' }}>{{ $g->display_name }}</option>@endforeach
            </select>
        </div>
        <div class="d-flex gap-4">
            <div class="form-group" style="flex:1;">
                <label class="form-label">Thứ</label>
                <select name="day_of_week" class="form-select" required>
                    @foreach([2=>'Thứ 2',3=>'Thứ 3',4=>'Thứ 4',5=>'Thứ 5',6=>'Thứ 6',7=>'Thứ 7'] as $d=>$l)
                    <option value="{{ $d }}" {{ $timetable->day_of_week == $d ? 'selected' : '' }}>{{ $l }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group" style="flex:1;">
                <label class="form-label">Buổi</label>
                <select name="session" class="form-select" required>
                    <option value="sang" {{ $timetable->session == 'sang' ? 'selected' : '' }}>Sáng</option>
                    <option value="chieu" {{ $timetable->session == 'chieu' ? 'selected' : '' }}>Chiều</option>
                </select>
            </div>
        </div>
        <div class="d-flex gap-4">
            <div class="form-group" style="flex:1;">
                <label class="form-label">Loại</label>
                <select name="lesson_type" class="form-select" required>
                    <option value="ly_thuyet" {{ $timetable->lesson_type == 'ly_thuyet' ? 'selected' : '' }}>Lý thuyết</option>
                    <option value="thuc_hanh" {{ $timetable->lesson_type == 'thuc_hanh' ? 'selected' : '' }}>Thực hành</option>
                </select>
            </div>
            <div class="form-group" style="flex:1;">
                <label class="form-label">Phòng</label>
                <input type="text" name="room" class="form-input" value="{{ $timetable->room }}">
            </div>
        </div>
        <div class="d-flex gap-4">
            <div class="form-group" style="flex:1;"><label class="form-label">Giờ bắt đầu</label><input type="time" name="time_start" class="form-input" value="{{ $timetable->time_start }}"></div>
            <div class="form-group" style="flex:1;"><label class="form-label">Giờ kết thúc</label><input type="time" name="time_end" class="form-input" value="{{ $timetable->time_end }}"></div>
        </div>
        <div class="d-flex gap-4">
            <div class="form-group" style="flex:1;"><label class="form-label">Từ ngày</label><input type="date" name="effective_date" class="form-input" value="{{ $timetable->effective_date?->format('Y-m-d') }}"></div>
            <div class="form-group" style="flex:1;"><label class="form-label">Đến ngày</label><input type="date" name="end_date" class="form-input" value="{{ $timetable->end_date?->format('Y-m-d') }}"></div>
        </div>
        <div class="form-group"><label class="form-label">Ghi chú</label><textarea name="note" class="form-input" rows="2">{{ $timetable->note }}</textarea></div>
        <div class="d-flex gap-3"><button type="submit" class="btn btn-primary"><i class="fa-solid fa-check"></i> Cập nhật</button><a href="{{ route('dao-tao.dt.timetable.index') }}" class="btn btn-secondary">Quay lại</a></div>
    </form>
</div>
@endsection
