@extends('layouts.admin')
@section('title', 'Tạo năm học')
@section('page-title', 'Tạo năm học mới')

@section('breadcrumb')
    <a href="{{ route('dashboard') }}">Dashboard</a>
    <span class="separator">/</span>
    <a href="{{ route('admin.academic-years.index') }}">Năm học</a>
    <span class="separator">/</span>
    <span>Tạo mới</span>
@endsection

@section('content')
<div style="max-width:700px;">
    <form method="POST" action="{{ route('admin.academic-years.store') }}">
        @csrf

        <div class="card" style="margin-bottom:20px;">
            <h3 class="section-title" style="margin-top:0;"><i class="fa-solid fa-calendar-days"></i> Thông tin năm học</h3>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">
                <div class="form-group">
                    <label class="form-label" for="code">Mã năm học *</label>
                    <input type="text" name="code" id="code" class="form-input @error('code') is-error @enderror" value="{{ old('code') }}" placeholder="VD: 2026-2027" required>
                    @error('code') <span class="form-error">{{ $message }}</span> @enderror
                </div>
                <div class="form-group">
                    <label class="form-label" for="name">Tên năm học *</label>
                    <input type="text" name="name" id="name" class="form-input @error('name') is-error @enderror" value="{{ old('name') }}" placeholder="VD: Năm học 2026-2027" required>
                    @error('name') <span class="form-error">{{ $message }}</span> @enderror
                </div>
                <div class="form-group">
                    <label class="form-label" for="start_date">Ngày bắt đầu *</label>
                    <input type="date" name="start_date" id="start_date" class="form-input" value="{{ old('start_date') }}" required>
                </div>
                <div class="form-group">
                    <label class="form-label" for="end_date">Ngày kết thúc *</label>
                    <input type="date" name="end_date" id="end_date" class="form-input" value="{{ old('end_date') }}" required>
                </div>
            </div>
        </div>

        {{-- Semesters --}}
        <div class="card" style="margin-bottom:20px;">
            <h3 class="section-title" style="margin-top:0;"><i class="fa-solid fa-list-ol"></i> Học kỳ</h3>
            <div id="semesterList">
                <div class="semester-row" style="padding:14px;border-radius:8px;background:var(--bg-body);border:var(--border);margin-bottom:12px;">
                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;">
                        <div class="form-group" style="margin:0;"><label class="form-label">Mã HK</label><input type="text" name="semesters[0][code]" class="form-input" placeholder="VD: HK1-2026"></div>
                        <div class="form-group" style="margin:0;"><label class="form-label">Tên HK</label><input type="text" name="semesters[0][name]" class="form-input" placeholder="VD: Học kỳ 1"></div>
                        <div class="form-group" style="margin:0;"><label class="form-label">Bắt đầu</label><input type="date" name="semesters[0][start_date]" class="form-input"></div>
                        <div class="form-group" style="margin:0;"><label class="form-label">Kết thúc</label><input type="date" name="semesters[0][end_date]" class="form-input"></div>
                    </div>
                </div>
            </div>
            <button type="button" onclick="addSemester()" class="btn btn-outline-primary btn-sm"><i class="fa-solid fa-plus"></i> Thêm học kỳ</button>
        </div>

        <div class="d-flex gap-3">
            <button type="submit" class="btn btn-primary"><i class="fa-solid fa-check"></i> Tạo năm học</button>
            <a href="{{ route('admin.academic-years.index') }}" class="btn btn-secondary"><i class="fa-solid fa-arrow-left"></i> Quay lại</a>
        </div>
    </form>
</div>

@push('scripts')
<script>
let semIdx = 1;
function addSemester() {
    const html = `
    <div class="semester-row" style="padding:14px;border-radius:8px;background:var(--bg-body);border:var(--border);margin-bottom:12px;">
        <div style="display:flex;justify-content:flex-end;margin-bottom:8px;">
            <button type="button" onclick="this.closest('.semester-row').remove()" class="btn btn-sm btn-danger"><i class="fa-solid fa-xmark"></i></button>
        </div>
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;">
            <div class="form-group" style="margin:0;"><label class="form-label">Mã HK</label><input type="text" name="semesters[${semIdx}][code]" class="form-input"></div>
            <div class="form-group" style="margin:0;"><label class="form-label">Tên HK</label><input type="text" name="semesters[${semIdx}][name]" class="form-input"></div>
            <div class="form-group" style="margin:0;"><label class="form-label">Bắt đầu</label><input type="date" name="semesters[${semIdx}][start_date]" class="form-input"></div>
            <div class="form-group" style="margin:0;"><label class="form-label">Kết thúc</label><input type="date" name="semesters[${semIdx}][end_date]" class="form-input"></div>
        </div>
    </div>`;
    document.getElementById('semesterList').insertAdjacentHTML('beforeend', html);
    semIdx++;
}
</script>
@endpush
@endsection
