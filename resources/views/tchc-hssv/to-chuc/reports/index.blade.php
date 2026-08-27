@extends('layouts.admin')
@section('title', 'Báo cáo nhân sự')
@section('page-title', 'Báo cáo TCHC')
@section('breadcrumb')
    <a href="{{ route('dashboard') }}">Dashboard</a><span class="separator">/</span><span>TCHC</span><span class="separator">/</span><span>Báo cáo</span>
@endsection
@section('content')
<div class="page-header"><h1 class="page-title">Báo cáo nhân sự</h1><p class="page-subtitle">Thống kê tổng hợp cán bộ viên chức (TCHC-10)</p></div>
<div class="d-flex gap-4 flex-wrap" style="margin-bottom:24px;">
    <div class="card" style="flex:1;min-width:160px;padding:20px;text-align:center;">
        <div style="font-size:12px;color:var(--text-muted);">Tổng CB/VC</div>
        <div style="font-size:32px;font-weight:700;color:var(--primary);">{{ $stats['total'] ?? 0 }}</div>
    </div>
    <div class="card" style="flex:1;min-width:160px;padding:20px;text-align:center;">
        <div style="font-size:12px;color:var(--text-muted);">Đang làm việc</div>
        <div style="font-size:32px;font-weight:700;color:var(--success);">{{ $stats['dang_lam'] ?? 0 }}</div>
    </div>
    <div class="card" style="flex:1;min-width:160px;padding:20px;text-align:center;">
        <div style="font-size:12px;color:var(--text-muted);">HĐ sắp hết hạn</div>
        <div style="font-size:32px;font-weight:700;color:#FF9500;">{{ $stats['contracts_expiring'] ?? 0 }}</div>
    </div>
    <div class="card" style="flex:1;min-width:160px;padding:20px;text-align:center;">
        <div style="font-size:12px;color:var(--text-muted);">Cơ hữu / Thỉnh giảng</div>
        <div style="font-size:18px;font-weight:600;">{{ $stats['co_huu'] ?? 0 }} / {{ $stats['thinh_giang'] ?? 0 }}</div>
    </div>
</div>

<div class="d-flex gap-4 flex-wrap">
    <div class="card" style="flex:1;min-width:300px;padding:24px;">
        <h3 style="font-size:15px;font-weight:600;margin-bottom:16px;"><i class="fa-solid fa-building" style="margin-right:8px;color:var(--primary);"></i> Theo đơn vị</h3>
        @forelse($byOrganization ?? [] as $org)
        <div class="d-flex justify-between" style="padding:8px 0;border-bottom:1px solid var(--border);font-size:14px;">
            <span>{{ $org->name }}</span><span style="font-weight:700;color:var(--primary);">{{ $org->staff_count }}</span>
        </div>
        @empty
        <div style="color:var(--text-muted);font-size:13px;">Chưa có dữ liệu</div>
        @endforelse
    </div>
    <div class="card" style="flex:1;min-width:300px;padding:24px;">
        <h3 style="font-size:15px;font-weight:600;margin-bottom:16px;"><i class="fa-solid fa-chart-bar" style="margin-right:8px;color:#FF9500;"></i> Theo trình độ</h3>
        @forelse($byEducation ?? [] as $edu)
        <div class="d-flex justify-between" style="padding:8px 0;border-bottom:1px solid var(--border);font-size:14px;">
            <span>{{ $edu->education_level ?? 'Chưa cập nhật' }}</span><span style="font-weight:700;">{{ $edu->total }}</span>
        </div>
        @empty
        <div style="color:var(--text-muted);font-size:13px;">Chưa có dữ liệu</div>
        @endforelse
    </div>
</div>

<div class="card" style="margin-top:20px;padding:24px;">
    <h3 style="font-size:15px;font-weight:600;margin-bottom:16px;"><i class="fa-solid fa-file-export" style="margin-right:8px;color:var(--success);"></i> Xuất báo cáo</h3>
    <div class="d-flex gap-3">
        <a href="{{ route('tchc-hssv.tchc.reports.export', ['type' => 'staff_list']) }}" class="btn btn-success"><i class="fa-solid fa-file-excel"></i> Danh sách CB/VC</a>
        <a href="{{ route('tchc-hssv.tchc.reports.export', ['type' => 'contract_expiring']) }}" class="btn btn-warning"><i class="fa-solid fa-file-excel"></i> HĐ sắp hết hạn</a>
    </div>
</div>
@endsection
