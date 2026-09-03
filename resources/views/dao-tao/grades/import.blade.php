@extends('layouts.admin')

@section('title', 'Import điểm — ' . $studentClass->name)
@section('page-title', 'Import điểm từ Excel')

@section('breadcrumb')
    <a href="{{ route('dao-tao.dt.grades.index') }}" style="color:var(--primary);text-decoration:none;font-size:13px;">Điểm</a>
    <span style="color:var(--text-muted);font-size:13px;"> / </span>
    <a href="/dao-tao/dao-tao/diem/lop/{{ $studentClass->id }}" style="color:var(--primary);text-decoration:none;font-size:13px;">{{ $studentClass->name }}</a>
    <span style="color:var(--text-muted);font-size:13px;"> / Import</span>
@endsection

@section('content')
<div style="display:flex;flex-direction:column;gap:16px;max-width:700px;">

    @if(session('success'))
    <div style="padding:12px 18px;border-radius:8px;background:#d1fae5;color:#065f46;border:1px solid #6ee7b7;font-size:13px;">
        <i class="fa-solid fa-check-circle"></i> {{ session('success') }}
    </div>
    @endif
    @if(session('error'))
    <div style="padding:12px 18px;border-radius:8px;background:#fee2e2;color:#991b1b;border:1px solid #fca5a5;font-size:13px;">
        <i class="fa-solid fa-exclamation-circle"></i> {{ session('error') }}
    </div>
    @endif

    {{-- Header --}}
    <div class="card" style="padding:16px 22px;">
        <h2 style="margin:0;font-size:18px;font-weight:700;">
            <i class="fa-solid fa-file-excel" style="color:#059669;"></i> Import điểm — {{ $studentClass->name }}
        </h2>
        <p style="color:var(--text-muted);font-size:13px;margin:8px 0 0;">
            Tải template → điền điểm vào file → upload lại
        </p>
    </div>

    {{-- Bước 1: Chọn môn + Tải template --}}
    <div class="card" style="padding:20px 22px;">
        <h3 style="margin:0 0 12px;font-size:15px;font-weight:600;">
            📥 Bước 1: Tải template
        </h3>
        <form method="GET" action="/dao-tao/dao-tao/diem/lop/{{ $studentClass->id }}/import/template" style="display:flex;gap:12px;align-items:end;">
            <div class="form-group" style="flex:1;margin:0;">
                <label class="form-label">Chọn môn</label>
                <select name="subject_id" class="form-select" required id="subject-select">
                    <option value="">— Chọn môn —</option>
                    @foreach($classSubjects as $cs)
                    <option value="{{ $cs->subject_id }}">
                        {{ $cs->subject->code ?? '' }} — {{ $cs->subject->name ?? '' }}
                    </option>
                    @endforeach
                </select>
            </div>
            <button type="submit" class="btn btn-secondary" style="white-space:nowrap;">
                <i class="fa-solid fa-download"></i> Tải template CSV
            </button>
        </form>
        <p style="color:var(--text-muted);font-size:11px;margin:8px 0 0;">
            Template có sẵn: STT, MSSV, Họ tên + các cột điểm. Mở bằng Excel → điền điểm → Save as CSV.
        </p>
    </div>

    {{-- Bước 2: Upload file --}}
    <div class="card" style="padding:20px 22px;">
        <h3 style="margin:0 0 12px;font-size:15px;font-weight:600;">
            📤 Bước 2: Upload file đã điền
        </h3>
        <form method="POST" action="/dao-tao/dao-tao/diem/lop/{{ $studentClass->id }}/import" enctype="multipart/form-data">
            @csrf
            <div class="form-group" style="margin-bottom:12px;">
                <label class="form-label">Chọn môn</label>
                <select name="subject_id" class="form-select" required>
                    <option value="">— Chọn môn —</option>
                    @foreach($classSubjects as $cs)
                    <option value="{{ $cs->subject_id }}">
                        {{ $cs->subject->code ?? '' }} — {{ $cs->subject->name ?? '' }}
                    </option>
                    @endforeach
                </select>
            </div>
            <div class="form-group" style="margin-bottom:16px;">
                <label class="form-label">File điểm (CSV)</label>
                <input type="file" name="file" class="form-input" accept=".csv,.txt,.xlsx,.xls" required>
            </div>
            <button type="submit" class="btn btn-primary">
                <i class="fa-solid fa-upload"></i> Import điểm
            </button>
        </form>
    </div>

    {{-- Hướng dẫn --}}
    <div class="card" style="padding:16px 22px;background:var(--bg-secondary);">
        <h4 style="margin:0 0 8px;font-size:13px;font-weight:600;">📌 Hướng dẫn</h4>
        <ul style="margin:0;padding:0 0 0 18px;font-size:12px;color:var(--text-muted);line-height:1.8;">
            <li>Tải template CSV → mở bằng Excel</li>
            <li>Điền điểm vào các cột (CC, GK, CK, TH...)</li>
            <li>Dùng số thập phân kiểu <b>7.5</b> hoặc <b>7,5</b></li>
            <li>Save as CSV (UTF-8) → upload lại</li>
            <li>Hệ thống tự tính TB và xếp loại</li>
            <li>Nếu môn đã bị khóa điểm → không thể import</li>
        </ul>
    </div>

    <a href="/dao-tao/dao-tao/diem/lop/{{ $studentClass->id }}" class="btn btn-secondary" style="align-self:flex-start;">
        <i class="fa-solid fa-arrow-left"></i> Quay lại lớp
    </a>

</div>
@endsection
