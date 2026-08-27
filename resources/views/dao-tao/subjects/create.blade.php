@extends('layouts.admin')
@section('title', 'Thêm môn học')
@section('page-title', 'Thêm MH')
@section('breadcrumb')<a href="{{ route('dashboard') }}">Dashboard</a><span class="separator">/</span><a href="{{ route('dao-tao.dt.subjects.index') }}">Môn học</a><span class="separator">/</span><span>Thêm</span>@endsection
@section('content')
<div class="page-header"><h1 class="page-title">Thêm môn học mới</h1></div>
<div class="card" style="max-width:640px;padding:24px;">
    <form method="POST" action="{{ route('dao-tao.dt.subjects.store') }}">@csrf
        <div class="d-flex gap-4">
            <div class="form-group" style="flex:1;"><label class="form-label">Mã MH *</label><input type="text" name="code" class="form-input @error('code') is-invalid @enderror" value="{{ old('code') }}" required placeholder="VD: DD101">@error('code')<div class="form-error">{{ $message }}</div>@enderror</div>
            <div class="form-group" style="flex:2;"><label class="form-label">Tên MH *</label><input type="text" name="name" class="form-input" value="{{ old('name') }}" required></div>
        </div>
        <div class="form-group">
            <label class="form-label">CTĐT (chọn nhiều)</label>
            <div style="border:1px solid var(--border-color);border-radius:8px;padding:8px 12px;max-height:150px;overflow-y:auto;background:var(--bg-primary);">
                @foreach($programs as $p)
                <label style="display:flex;align-items:center;gap:8px;padding:4px 0;cursor:pointer;">
                    <input type="checkbox" name="training_program_ids[]" value="{{ $p->id }}" {{ in_array($p->id, old('training_program_ids', [])) ? 'checked' : '' }}>
                    <span style="font-size:14px;">{{ $p->name }} <span style="color:var(--text-muted);font-size:12px;">({{ $p->code }})</span></span>
                </label>
                @endforeach
            </div>
            <small style="color:var(--text-muted);">1 môn có thể thuộc nhiều CTĐT</small>
        </div>
        <div class="d-flex gap-4">
            <div class="form-group" style="flex:1;"><label class="form-label">Loại *</label><select name="subject_type" class="form-select" required>@foreach(['bat_buoc'=>'Bắt buộc','tu_chon'=>'Tự chọn','thuc_tap'=>'Thực tập','lam_sang'=>'Lâm sàng'] as $v=>$l)<option value="{{ $v }}" {{ old('subject_type')==$v?'selected':'' }}>{{ $l }}</option>@endforeach</select></div>
            <div class="form-group" style="flex:1;"><label class="form-label">HK thứ *</label><input type="number" name="semester_order" class="form-input" value="{{ old('semester_order', 1) }}" required min="1" max="12"></div>
        </div>
        <div class="d-flex gap-4">
            <div class="form-group" style="flex:1;"><label class="form-label">Tín chỉ *</label><input type="number" name="credits" class="form-input" value="{{ old('credits', 2) }}" required min="1"></div>
            <div class="form-group" style="flex:1;"><label class="form-label">Tiết LT *</label><input type="number" name="theory_hours" class="form-input" value="{{ old('theory_hours', 30) }}" required min="0"></div>
            <div class="form-group" style="flex:1;"><label class="form-label">Tiết TH *</label><input type="number" name="practice_hours" class="form-input" value="{{ old('practice_hours', 15) }}" required min="0"></div>
        </div>
        <div class="form-group"><label class="form-label">MH tiên quyết</label>
            <select name="prerequisites[]" class="form-select" multiple style="height:120px;">@foreach($allSubjects as $s)<option value="{{ $s->id }}">{{ $s->code }} — {{ $s->name }}</option>@endforeach</select>
            <div style="font-size:11px;color:var(--text-muted);margin-top:4px;">Giữ Ctrl để chọn nhiều</div></div>
        <div class="form-group"><label class="form-label">Mô tả</label><textarea name="description" class="form-input" rows="2">{{ old('description') }}</textarea></div>
        <div class="d-flex gap-3" style="margin-top:20px;">
            <button type="submit" class="btn btn-primary"><i class="fa-solid fa-check"></i> Tạo MH</button>
            <a href="{{ route('dao-tao.dt.subjects.index') }}" class="btn btn-secondary"><i class="fa-solid fa-arrow-left"></i> Quay lại</a>
        </div>
    </form>
</div>
@endsection
