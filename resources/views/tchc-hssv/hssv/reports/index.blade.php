@extends('layouts.admin')
@section('title', 'Báo cáo HSSV')
@section('page-title', 'Báo cáo HSSV')
@section('breadcrumb')
    <a href="{{ route('dashboard') }}">Dashboard</a><span class="separator">/</span><span>HSSV</span><span class="separator">/</span><span>Báo cáo</span>
@endsection
@section('content')
<div class="page-header"><h1 class="page-title">Báo cáo sinh viên</h1><p class="page-subtitle">Thống kê tổng hợp HSSV (HSSV-13)</p></div>
<div class="d-flex gap-4 flex-wrap" style="margin-bottom:24px;">
    <div class="card" style="flex:1;min-width:160px;padding:20px;text-align:center;">
        <div style="font-size:12px;color:var(--text-muted);">Tổng SV</div>
        <div style="font-size:32px;font-weight:700;color:var(--primary);">{{ $stats['total'] ?? 0 }}</div>
    </div>
    <div class="card" style="flex:1;min-width:160px;padding:20px;text-align:center;">
        <div style="font-size:12px;color:var(--text-muted);">Đang học</div>
        <div style="font-size:32px;font-weight:700;color:var(--success);">{{ $stats['dang_hoc'] ?? 0 }}</div>
    </div>
    <div class="card" style="flex:1;min-width:160px;padding:20px;text-align:center;">
        <div style="font-size:12px;color:var(--text-muted);">Tốt nghiệp</div>
        <div style="font-size:32px;font-weight:700;color:#007AFF;">{{ $stats['tot_nghiep'] ?? 0 }}</div>
    </div>
    <div class="card" style="flex:1;min-width:160px;padding:20px;text-align:center;">
        <div style="font-size:12px;color:var(--text-muted);">Bảo lưu / Thôi học</div>
        <div style="font-size:18px;font-weight:600;color:#FF9500;">{{ $stats['bao_luu'] ?? 0 }} / {{ $stats['thoi_hoc'] ?? 0 }}</div>
    </div>
</div>

<div class="d-flex gap-4 flex-wrap">
    <div class="card" style="flex:1;min-width:300px;padding:24px;">
        <h3 style="font-size:15px;font-weight:600;margin-bottom:16px;"><i class="fa-solid fa-calendar-days" style="margin-right:8px;color:var(--primary);"></i> Theo khóa</h3>
        @forelse($byBatch ?? [] as $batch)
        <div class="d-flex justify-between" style="padding:8px 0;border-bottom:1px solid var(--border);font-size:14px;">
            <span>{{ $batch->name }}</span><span style="font-weight:700;color:var(--primary);">{{ $batch->students_count }}</span>
        </div>
        @empty
        <div style="color:var(--text-muted);font-size:13px;">Chưa có dữ liệu</div>
        @endforelse
    </div>
    <div class="card" style="flex:1;min-width:300px;padding:24px;">
        <h3 style="font-size:15px;font-weight:600;margin-bottom:16px;"><i class="fa-solid fa-users-rectangle" style="margin-right:8px;color:#FF9500;"></i> Theo lớp</h3>
        @forelse($byClass ?? [] as $class)
        <div class="d-flex justify-between" style="padding:8px 0;border-bottom:1px solid var(--border);font-size:14px;">
            <span>{{ $class->display_name }}</span>
            <span style="font-weight:700;">{{ $class->student_count }}@if($class->capacity) <span style="color:var(--text-muted);font-weight:400;">/ {{ $class->capacity }}</span>@endif</span>
        </div>
        @empty
        <div style="color:var(--text-muted);font-size:13px;">Chưa có dữ liệu</div>
        @endforelse
    </div>
</div>

<div class="card" style="margin-top:20px;padding:24px;">
    <h3 style="font-size:15px;font-weight:600;margin-bottom:16px;"><i class="fa-solid fa-file-export" style="margin-right:8px;color:var(--success);"></i> Xuất báo cáo</h3>
    <div class="d-flex gap-3">
        <a href="{{ route('tchc-hssv.hssv.reports.export', ['type' => 'student_list']) }}" class="btn btn-success"><i class="fa-solid fa-file-excel"></i> Danh sách SV</a>
        <a href="{{ route('tchc-hssv.hssv.reports.export', ['type' => 'by_class']) }}" class="btn btn-primary"><i class="fa-solid fa-file-excel"></i> DS theo lớp</a>
    </div>
</div>
@endsection
