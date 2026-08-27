@extends('layouts.admin')
@section('title', 'VB: ' . $diploma->diploma_number)
@section('page-title', 'Chi tiết VB')
@section('breadcrumb')<a href="{{ route('dashboard') }}">Dashboard</a><span class="separator">/</span><a href="{{ route('dao-tao.tn.diplomas.index') }}">Văn bằng</a><span class="separator">/</span><span>{{ $diploma->diploma_number }}</span>@endsection
@section('content')
<div class="page-header d-flex justify-between align-center">
    <div><h1 class="page-title">Văn bằng: {{ $diploma->diploma_number }}</h1></div>
    <div class="d-flex gap-2">
        @if($diploma->status !== 'da_nhan')
        <button type="button" class="btn btn-success" onclick="document.getElementById('receiveModal').style.display='flex'"><i class="fa-solid fa-hand-holding"></i> Ghi nhận nhận bằng</button>
        @endif
        <a href="{{ route('dao-tao.tn.diplomas.edit', $diploma) }}" class="btn btn-primary"><i class="fa-solid fa-pen"></i> Sửa</a>
    </div>
</div>
<div class="d-flex gap-4 flex-wrap">
    <div class="card" style="flex:2;padding:24px;">
        <h3 style="font-size:15px;font-weight:600;margin-bottom:16px;"><i class="fa-solid fa-certificate" style="color:var(--primary);margin-right:8px;"></i> Thông tin văn bằng</h3>
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;">
            <div><span style="font-size:12px;color:var(--text-muted);">Số hiệu</span><div style="font-weight:600;font-family:var(--font-mono);">{{ $diploma->diploma_number }}</div></div>
            <div><span style="font-size:12px;color:var(--text-muted);">Số vào sổ</span><div>{{ $diploma->diploma_book_number ?? '—' }}</div></div>
            <div><span style="font-size:12px;color:var(--text-muted);">Ngày cấp</span><div>{{ $diploma->issued_date->format('d/m/Y') }}</div></div>
            <div><span style="font-size:12px;color:var(--text-muted);">Trạng thái</span><div><span class="status-badge {{ $diploma->status === 'da_nhan' ? 'status-active' : 'status-warning' }}">{{ $diploma->status_label }}</span></div></div>
            <div><span style="font-size:12px;color:var(--text-muted);">CTĐT</span><div>{{ $diploma->training_program_name }}</div></div>
            <div><span style="font-size:12px;color:var(--text-muted);">Xếp loại</span><div><span class="status-badge status-info">{{ $diploma->classification_label }}</span></div></div>
            <div><span style="font-size:12px;color:var(--text-muted);">Người ký</span><div>{{ $diploma->signer_name ?? '—' }} ({{ $diploma->signer_title ?? '—' }})</div></div>
            <div><span style="font-size:12px;color:var(--text-muted);">Người nhận</span><div>{{ $diploma->received_by ?? '—' }} {{ $diploma->received_date ? '('.$diploma->received_date->format('d/m/Y').')' : '' }}</div></div>
        </div>
    </div>
    <div class="card" style="flex:1;padding:24px;">
        <h3 style="font-size:15px;font-weight:600;margin-bottom:16px;"><i class="fa-solid fa-user-graduate" style="color:var(--primary);margin-right:8px;"></i> Sinh viên</h3>
        <div style="font-size:20px;font-weight:700;">{{ $diploma->student?->full_name }}</div>
        <div style="font-family:var(--font-mono);font-size:13px;color:var(--text-muted);margin-bottom:8px;">{{ $diploma->student?->student_code }}</div>
        @if($diploma->graduationResult)
        <div style="margin-top:8px;font-size:13px;"><strong>GPA:</strong> <span style="font-size:18px;font-weight:700;color:var(--primary);">{{ number_format($diploma->graduationResult->gpa, 2) }}</span></div>
        @endif
    </div>
</div>
<!-- Receive Modal -->
<div id="receiveModal" style="display:none;position:fixed;inset:0;z-index:999;background:rgba(0,0,0,0.5);align-items:center;justify-content:center;">
    <div class="card" style="padding:24px;max-width:400px;width:100%;">
        <h3 style="margin-bottom:16px;">Ghi nhận nhận bằng</h3>
        <form method="POST" action="{{ route('dao-tao.tn.diplomas.receive', $diploma) }}">@csrf
            <div class="form-group"><label class="form-label">Người nhận *</label><input type="text" name="received_by" class="form-input" required placeholder="Tên SV hoặc người ủy quyền"></div>
            <div class="form-group"><label class="form-label">Ngày nhận *</label><input type="date" name="received_date" class="form-input" value="{{ date('Y-m-d') }}" required></div>
            <div class="d-flex gap-2"><button type="submit" class="btn btn-success">Xác nhận</button><button type="button" class="btn btn-secondary" onclick="document.getElementById('receiveModal').style.display='none'">Hủy</button></div>
        </form>
    </div>
</div>
@endsection
