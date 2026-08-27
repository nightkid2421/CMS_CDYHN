@extends('layouts.admin')
@section('title', 'Sửa năm học')
@section('page-title', 'Sửa năm học')

@section('breadcrumb')
    <a href="{{ route('dashboard') }}">Dashboard</a>
    <span class="separator">/</span>
    <a href="{{ route('admin.academic-years.index') }}">Năm học</a>
    <span class="separator">/</span>
    <span>Sửa: {{ $academicYear->name }}</span>
@endsection

@section('content')
<div style="max-width:700px;">
    <form method="POST" action="{{ route('admin.academic-years.update', $academicYear->id) }}">
        @csrf
        @method('PUT')

        <div class="card" style="margin-bottom:20px;">
            <h3 class="section-title" style="margin-top:0;"><i class="fa-solid fa-calendar-days"></i> Thông tin năm học</h3>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">
                <div class="form-group">
                    <label class="form-label">Mã năm học</label>
                    <input type="text" class="form-input" value="{{ $academicYear->code }}" disabled style="opacity:0.6;">
                    <span class="form-hint">Không thể thay đổi</span>
                </div>
                <div class="form-group">
                    <label class="form-label" for="name">Tên năm học *</label>
                    <input type="text" name="name" id="name" class="form-input" value="{{ old('name', $academicYear->name) }}" required>
                </div>
                <div class="form-group">
                    <label class="form-label" for="start_date">Ngày bắt đầu *</label>
                    <input type="date" name="start_date" id="start_date" class="form-input" value="{{ old('start_date', $academicYear->start_date) }}" required>
                </div>
                <div class="form-group">
                    <label class="form-label" for="end_date">Ngày kết thúc *</label>
                    <input type="date" name="end_date" id="end_date" class="form-input" value="{{ old('end_date', $academicYear->end_date) }}" required>
                </div>
            </div>
        </div>

        {{-- Semesters (read-only display) --}}
        @if($semesters->isNotEmpty())
        <div class="card" style="margin-bottom:20px;">
            <h3 class="section-title" style="margin-top:0;"><i class="fa-solid fa-list-ol"></i> Học kỳ hiện tại</h3>
            @foreach($semesters as $sem)
            <div style="padding:12px;border-radius:8px;background:var(--bg-body);border:var(--border);margin-bottom:8px;">
                <div style="font-weight:600;">{{ $sem->name }} ({{ $sem->code }})</div>
                <div style="font-size:12px;color:var(--text-muted);margin-top:4px;">
                    {{ \Carbon\Carbon::parse($sem->start_date)->format('d/m/Y') }} → {{ \Carbon\Carbon::parse($sem->end_date)->format('d/m/Y') }}
                    @if($sem->is_current) <span class="status-badge status-active" style="font-size:10px;">Hiện hành</span> @endif
                </div>
            </div>
            @endforeach
        </div>
        @endif

        <div class="d-flex gap-3">
            <button type="submit" class="btn btn-primary"><i class="fa-solid fa-save"></i> Lưu thay đổi</button>
            <a href="{{ route('admin.academic-years.index') }}" class="btn btn-secondary"><i class="fa-solid fa-arrow-left"></i> Quay lại</a>
        </div>
    </form>
</div>
@endsection
