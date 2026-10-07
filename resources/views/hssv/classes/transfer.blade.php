@extends('layouts.admin')
@section('title', 'Chuyển lớp: ' . $student->full_name)
@section('page-title', 'Chuyển lớp/khóa')
@section('breadcrumb')
    <a href="{{ route('dashboard') }}">Dashboard</a><span class="separator">/</span>
    <a href="{{ route('tchc-hssv.hssv.students.index') }}">Sinh viên</a><span class="separator">/</span>
    <a href="{{ route('tchc-hssv.hssv.students.show', $student) }}">{{ $student->full_name }}</a><span class="separator">/</span>
    <span>Chuyển lớp</span>
@endsection
@section('content')
<div class="page-header"><h1 class="page-title">Chuyển lớp / Chuyển khóa</h1>
    <p class="page-subtitle">{{ $student->full_name }} · {{ $student->student_code }}</p></div>

<div class="d-flex gap-4 flex-wrap">
    {{-- Thông tin hiện tại --}}
    <div class="card" style="flex:1;min-width:280px;padding:24px;">
        <h3 style="font-size:15px;font-weight:600;margin-bottom:16px;"><i class="fa-solid fa-location-dot" style="margin-right:8px;color:var(--primary);"></i> Hiện tại</h3>
        <table style="width:100%;font-size:14px;">
            <tr><td style="padding:6px 0;color:var(--text-muted);width:100px;">MSSV</td><td style="font-weight:600;font-family:var(--font-mono);">{{ $student->student_code }}</td></tr>
            <tr><td style="padding:6px 0;color:var(--text-muted);">Họ tên</td><td style="font-weight:600;">{{ $student->full_name }}</td></tr>
            <tr><td style="padding:6px 0;color:var(--text-muted);">Lớp</td><td style="font-weight:600;color:var(--primary);">{{ $student->studentClass?->display_name ?? '— Chưa xếp lớp —' }}</td></tr>
            <tr><td style="padding:6px 0;color:var(--text-muted);">Khóa</td><td>{{ $student->batch?->name ?? '— Chưa gán khóa —' }}</td></tr>
            <tr><td style="padding:6px 0;color:var(--text-muted);">Trạng thái</td><td><span class="status-badge {{ $student->status_color }}">{{ $student->status_label }}</span></td></tr>
        </table>

        @if($student->classHistory && $student->classHistory->isNotEmpty())
        <h4 style="font-size:14px;font-weight:600;margin-top:20px;margin-bottom:8px;">Lịch sử chuyển lớp</h4>
        @foreach($student->classHistory as $h)
        <div style="padding:6px 0;font-size:13px;border-bottom:1px solid var(--border);">
            <span style="font-weight:600;">{{ $h->transfer_type_label }}</span>
            @if($h->fromClass) {{ $h->fromClass->display_name }} @endif
            → @if($h->toClass) {{ $h->toClass->display_name }} @endif
            <span style="color:var(--text-muted);">{{ $h->effective_date?->format('d/m/Y') }}</span>
        </div>
        @endforeach
        @endif
    </div>

    {{-- Form chuyển --}}
    <div class="card" style="flex:2;min-width:400px;padding:24px;">
        <h3 style="font-size:15px;font-weight:600;margin-bottom:16px;"><i class="fa-solid fa-right-left" style="margin-right:8px;color:#FF9500;"></i> Chuyển đến</h3>
        <form method="POST" action="{{ route('tchc-hssv.hssv.classes.transfer', $student) }}">
            @csrf
            <div class="form-group">
                <label class="form-label">Loại chuyển *</label>
                <select name="transfer_type" id="transfer_type" class="form-select" required>
                    <option value="chuyen_lop">🔄 Chuyển lớp</option>
                    <option value="chuyen_nhom">🔀 Chuyển nhóm (A→B, B→C...)</option>
                    <option value="chuyen_khoa">📅 Chuyển khóa</option>
                </select>
            </div>
            <div class="form-group">
                <label class="form-label">Lớp mới</label>
                <select name="to_class_id" class="form-select">
                    <option value="">— Giữ nguyên —</option>
                    @foreach($classes as $c)
                    <option value="{{ $c->id }}">{{ $c->display_name }} ({{ $c->batch?->code ?? '?' }})</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <label class="form-label">Khóa mới <span style="font-size:12px;color:var(--text-muted);">(chỉ khi chuyển khóa)</span></label>
                <select name="to_batch_id" class="form-select">
                    <option value="">— Giữ nguyên —</option>
                    @foreach($batches as $b)
                    <option value="{{ $b->id }}">{{ $b->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="d-flex gap-4">
                <div class="form-group" style="flex:1;">
                    <label class="form-label">Số QĐ</label>
                    <input type="text" name="decision_number" class="form-input" placeholder="VD: QĐ-123/2024">
                </div>
                <div class="form-group" style="flex:1;">
                    <label class="form-label">Ngày hiệu lực</label>
                    <input type="date" name="effective_date" class="form-input" value="{{ date('Y-m-d') }}">
                </div>
            </div>
            <div class="form-group">
                <label class="form-label">Lý do</label>
                <textarea name="reason" class="form-input" rows="2" placeholder="Lý do chuyển..."></textarea>
            </div>
            <div class="d-flex gap-3" style="margin-top:20px;">
                <button type="submit" class="btn btn-primary"><i class="fa-solid fa-check"></i> Xác nhận chuyển</button>
                <a href="{{ route('tchc-hssv.hssv.students.show', $student) }}" class="btn btn-secondary"><i class="fa-solid fa-arrow-left"></i> Hủy</a>
            </div>
        </form>
    </div>
</div>
@endsection
