@extends('layouts.admin')
@section('title', 'Báo cáo Công văn')
@section('page-title', 'Báo cáo CV')
@section('breadcrumb')
    <a href="{{ route('dashboard') }}">Dashboard</a><span class="separator">/</span><span>Công văn</span><span class="separator">/</span><span>Báo cáo</span>
@endsection
@section('content')
<div class="page-header"><h1 class="page-title">Báo cáo Công văn</h1><p class="page-subtitle">Thống kê công văn đến và đi (CV-03, CV-04)</p></div>
<div class="d-flex gap-4 flex-wrap" style="margin-bottom:24px;">
    <div class="card" style="flex:1;min-width:160px;padding:20px;text-align:center;">
        <div style="font-size:12px;color:var(--text-muted);">CV đến</div>
        <div style="font-size:32px;font-weight:700;color:var(--primary);">{{ $stats['incoming_total'] ?? 0 }}</div>
    </div>
    <div class="card" style="flex:1;min-width:160px;padding:20px;text-align:center;">
        <div style="font-size:12px;color:var(--text-muted);">CV đi</div>
        <div style="font-size:32px;font-weight:700;color:var(--success);">{{ $stats['outgoing_total'] ?? 0 }}</div>
    </div>
    <div class="card" style="flex:1;min-width:160px;padding:20px;text-align:center;">
        <div style="font-size:12px;color:var(--text-muted);">CV đến chưa xử lý</div>
        <div style="font-size:32px;font-weight:700;color:var(--danger);">{{ $stats['incoming_pending'] ?? 0 }}</div>
    </div>
    <div class="card" style="flex:1;min-width:160px;padding:20px;text-align:center;">
        <div style="font-size:12px;color:var(--text-muted);">CV đi chờ duyệt</div>
        <div style="font-size:32px;font-weight:700;color:#FF9500;">{{ $stats['outgoing_pending'] ?? 0 }}</div>
    </div>
</div>

<div class="d-flex gap-4 flex-wrap">
    <div class="card" style="flex:1;min-width:300px;padding:24px;">
        <h3 style="font-size:15px;font-weight:600;margin-bottom:16px;"><i class="fa-solid fa-file-import" style="margin-right:8px;color:var(--primary);"></i> CV đến theo tháng</h3>
        @forelse($incomingByMonth ?? [] as $item)
        <div class="d-flex justify-between" style="padding:8px 0;border-bottom:1px solid var(--border);font-size:14px;">
            <span>Tháng {{ $item->month }}/{{ $item->year }}</span><span style="font-weight:700;color:var(--primary);">{{ $item->total }}</span>
        </div>
        @empty
        <div style="color:var(--text-muted);font-size:13px;">Chưa có dữ liệu</div>
        @endforelse
    </div>
    <div class="card" style="flex:1;min-width:300px;padding:24px;">
        <h3 style="font-size:15px;font-weight:600;margin-bottom:16px;"><i class="fa-solid fa-file-export" style="margin-right:8px;color:#FF9500;"></i> CV đi theo tháng</h3>
        @forelse($outgoingByMonth ?? [] as $item)
        <div class="d-flex justify-between" style="padding:8px 0;border-bottom:1px solid var(--border);font-size:14px;">
            <span>Tháng {{ $item->month }}/{{ $item->year }}</span><span style="font-weight:700;color:var(--success);">{{ $item->total }}</span>
        </div>
        @empty
        <div style="color:var(--text-muted);font-size:13px;">Chưa có dữ liệu</div>
        @endforelse
    </div>
</div>

<div class="card" style="margin-top:20px;padding:24px;">
    <h3 style="font-size:15px;font-weight:600;margin-bottom:16px;"><i class="fa-solid fa-download" style="margin-right:8px;color:var(--success);"></i> Xuất báo cáo</h3>
    <div class="d-flex gap-3">
        <a href="{{ route('tchc-hssv.congvan.reports.export', ['type' => 'incoming']) }}" class="btn btn-success"><i class="fa-solid fa-file-excel"></i> Sổ CV đến</a>
        <a href="{{ route('tchc-hssv.congvan.reports.export', ['type' => 'outgoing']) }}" class="btn btn-primary"><i class="fa-solid fa-file-excel"></i> Sổ CV đi</a>
    </div>
</div>
@endsection
