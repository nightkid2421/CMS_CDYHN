@extends('layouts.admin')
@section('title', 'Tra cứu văn bằng')
@section('page-title', 'Tra cứu VB')
@section('breadcrumb')<a href="{{ route('dashboard') }}">Dashboard</a><span class="separator">/</span><a href="{{ route('dao-tao.tn.diplomas.index') }}">Văn bằng</a><span class="separator">/</span><span>Tra cứu</span>@endsection
@section('content')
<div class="page-header"><h1 class="page-title">Tra cứu văn bằng</h1><p class="page-subtitle">Nhập số hiệu văn bằng để tra cứu</p></div>
<div class="card" style="max-width:500px;padding:24px;">
    <form method="GET" class="d-flex gap-4 align-center">
        <input type="text" name="q" class="form-input" placeholder="Nhập số hiệu VB..." value="{{ request('q') }}" required style="flex:1;">
        <button type="submit" class="btn btn-primary"><i class="fa-solid fa-search"></i> Tra cứu</button>
    </form>
</div>
@if(request('q'))
    @if($diploma)
    <div class="card" style="padding:24px;margin-top:20px;">
        <div style="text-align:center;margin-bottom:16px;"><i class="fa-solid fa-circle-check" style="font-size:48px;color:var(--success);"></i><div style="font-size:18px;font-weight:600;margin-top:8px;color:var(--success);">VĂN BẰNG HỢP LỆ</div></div>
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;">
            <div><span style="font-size:12px;color:var(--text-muted);">Số hiệu</span><div style="font-weight:700;">{{ $diploma->diploma_number }}</div></div>
            <div><span style="font-size:12px;color:var(--text-muted);">Sinh viên</span><div style="font-weight:600;">{{ $diploma->student?->full_name }}</div></div>
            <div><span style="font-size:12px;color:var(--text-muted);">CTĐT</span><div>{{ $diploma->training_program_name }}</div></div>
            <div><span style="font-size:12px;color:var(--text-muted);">Xếp loại</span><div>{{ $diploma->classification_label }}</div></div>
            <div><span style="font-size:12px;color:var(--text-muted);">Ngày cấp</span><div>{{ $diploma->issued_date->format('d/m/Y') }}</div></div>
            <div><span style="font-size:12px;color:var(--text-muted);">Trạng thái</span><div><span class="status-badge {{ $diploma->status === 'huy' ? 'status-danger' : 'status-active' }}">{{ $diploma->status_label }}</span></div></div>
        </div>
    </div>
    @else
    <div class="card" style="padding:40px;margin-top:20px;text-align:center;">
        <i class="fa-solid fa-circle-xmark" style="font-size:48px;color:var(--danger);"></i>
        <div style="font-size:16px;font-weight:600;margin-top:8px;color:var(--danger);">Không tìm thấy văn bằng</div>
        <div style="font-size:13px;color:var(--text-muted);margin-top:4px;">Số hiệu "{{ request('q') }}" không có trong hệ thống.</div>
    </div>
    @endif
@endif
@endsection
