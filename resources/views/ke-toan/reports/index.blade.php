@extends('layouts.admin')

@section('title', 'Trung tâm Báo cáo Tài chính — Kế toán')
@section('page-title', 'Kế toán — Báo cáo tài chính tổng hợp')
@section('breadcrumb')
    <a href="{{ route('dashboard') }}" class="text-decoration-none text-muted">Dashboard</a> / <a href="{{ route('ke-toan.index') }}" class="text-decoration-none text-muted">Phòng Kế hoạch Tài chính</a> / <span class="text-dark fw-semibold">Báo cáo tài chính</span>
@endsection

@section('content')
<div class="container-fluid px-0">
    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
        <div>
            <h3 class="fw-bold mb-1 text-dark" style="font-size: 22px;">
                <i class="fa-solid fa-chart-pie text-primary me-2"></i>Trung Tâm Báo Cáo Tài Chính & Doanh Thu
            </h3>
            <p class="text-muted mb-0" style="font-size: 13.5px;">
                Tổng hợp toàn diện doanh thu học phí, lệ phí nhập học, học lại thi lại, thu dịch vụ theo Học kỳ, Ngày, Tuần, Tháng và Năm
            </p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('ke-toan.reports.semester') }}" class="btn btn-primary fw-bold shadow-sm px-3" style="background:#0284c7; border:none; height:38px; display:inline-flex; align-items:center;">
                <i class="fa-solid fa-chart-column me-1.5"></i> Báo Cáo Theo Học Kỳ & Khóa (.xlsx)
            </a>
        </div>
    </div>

    {{-- 4 KHỐI ĐIỀU HƯỚNG BÁO CÁO CHÍNH --}}
    <div class="row g-3 mb-4">
        {{-- 1. Báo cáo Ngày --}}
        <div class="col-md-3">
            <div class="card p-3 shadow-sm border h-100 bg-white hover-shadow" style="border-radius: 12px; border-left: 4px solid #3b82f6 !important;">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <div>
                        <span class="badge bg-primary-subtle text-primary fw-bold px-2 py-1 mb-1" style="font-size: 11px;">📅 HÀNG NGÀY</span>
                        <h6 class="fw-bold text-dark mb-0">Báo Cáo Theo Ngày</h6>
                    </div>
                    <div class="rounded-circle p-2.5 bg-primary-subtle text-primary">
                        <i class="fa-regular fa-calendar-check fa-lg"></i>
                    </div>
                </div>
                <div class="my-2">
                    <div class="fs-4 fw-bold text-primary">{{ number_format($summary['today']['total']) }} đ</div>
                    <div class="small text-muted">Hôm nay • {{ $summary['today']['count'] }} giao dịch</div>
                </div>
                <div class="d-flex justify-content-between small text-muted border-top pt-2 mt-auto">
                    <span>🏦 Bank: <strong>{{ number_format($summary['today']['bank']) }}đ</strong></span>
                    <span>💵 Mặt: <strong>{{ number_format($summary['today']['cash']) }}đ</strong></span>
                </div>
                <a href="{{ route('ke-toan.reports.daily') }}" class="btn btn-outline-primary btn-sm w-100 fw-bold mt-3" style="border-radius: 6px;">
                    Xem chi tiết ngày <i class="fa-solid fa-arrow-right ms-1"></i>
                </a>
            </div>
        </div>

        {{-- 2. Báo cáo Tuần --}}
        <div class="col-md-3">
            <div class="card p-3 shadow-sm border h-100 bg-white hover-shadow" style="border-radius: 12px; border-left: 4px solid #8b5cf6 !important;">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <div>
                        <span class="badge bg-purple-subtle text-purple fw-bold px-2 py-1 mb-1" style="font-size: 11px; background:#ede9fe; color:#6d28d9;">📆 THEO TUẦN</span>
                        <h6 class="fw-bold text-dark mb-0">Báo Cáo Theo Tuần</h6>
                    </div>
                    <div class="rounded-circle p-2.5" style="background:#ede9fe; color:#6d28d9;">
                        <i class="fa-solid fa-chart-simple fa-lg"></i>
                    </div>
                </div>
                <div class="my-2">
                    <div class="fs-4 fw-bold" style="color:#6d28d9;">{{ number_format($summary['week']['total']) }} đ</div>
                    <div class="small text-muted">Tuần này • {{ $summary['week']['count'] }} giao dịch</div>
                </div>
                <div class="d-flex justify-content-between small text-muted border-top pt-2 mt-auto">
                    <span>🏦 Bank: <strong>{{ number_format($summary['week']['bank']) }}đ</strong></span>
                    <span>💵 Mặt: <strong>{{ number_format($summary['week']['cash']) }}đ</strong></span>
                </div>
                <a href="{{ route('ke-toan.reports.weekly') }}" class="btn btn-outline-secondary btn-sm w-100 fw-bold mt-3" style="border-radius: 6px; color:#6d28d9; border-color:#6d28d9;">
                    Xem tiến độ tuần <i class="fa-solid fa-arrow-right ms-1"></i>
                </a>
            </div>
        </div>

        {{-- 3. Báo cáo Tháng --}}
        <div class="col-md-3">
            <div class="card p-3 shadow-sm border h-100 bg-white hover-shadow" style="border-radius: 12px; border-left: 4px solid #10b981 !important;">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <div>
                        <span class="badge bg-success-subtle text-success fw-bold px-2 py-1 mb-1" style="font-size: 11px;">🗓️ THEO THÁNG</span>
                        <h6 class="fw-bold text-dark mb-0">Báo Cáo Theo Tháng</h6>
                    </div>
                    <div class="rounded-circle p-2.5 bg-success-subtle text-success">
                        <i class="fa-solid fa-calendar-days fa-lg"></i>
                    </div>
                </div>
                <div class="my-2">
                    <div class="fs-4 fw-bold text-success">{{ number_format($summary['month']['total']) }} đ</div>
                    <div class="small text-muted">Tháng {{ date('m/Y') }} • {{ $summary['month']['count'] }} giao dịch</div>
                </div>
                <div class="d-flex justify-content-between small text-muted border-top pt-2 mt-auto">
                    <span>🏦 Bank: <strong>{{ number_format($summary['month']['bank']) }}đ</strong></span>
                    <span>💵 Mặt: <strong>{{ number_format($summary['month']['cash']) }}đ</strong></span>
                </div>
                <a href="{{ route('ke-toan.reports.monthly') }}" class="btn btn-outline-success btn-sm w-100 fw-bold mt-3" style="border-radius: 6px;">
                    Xem doanh thu tháng <i class="fa-solid fa-arrow-right ms-1"></i>
                </a>
            </div>
        </div>

        {{-- 4. Báo cáo Năm --}}
        <div class="col-md-3">
            <div class="card p-3 shadow-sm border h-100 bg-white hover-shadow" style="border-radius: 12px; border-left: 4px solid #f59e0b !important;">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <div>
                        <span class="badge bg-warning-subtle text-warning fw-bold px-2 py-1 mb-1" style="font-size: 11px;">📈 TOÀN NĂM</span>
                        <h6 class="fw-bold text-dark mb-0">Quyết Toán Theo Năm</h6>
                    </div>
                    <div class="rounded-circle p-2.5 bg-warning-subtle text-warning">
                        <i class="fa-solid fa-file-invoice-dollar fa-lg"></i>
                    </div>
                </div>
                <div class="my-2">
                    <div class="fs-4 fw-bold text-warning" style="color:#d97706 !important;">{{ number_format($summary['year']['total']) }} đ</div>
                    <div class="small text-muted">Năm {{ date('Y') }} • {{ $summary['year']['count'] }} giao dịch</div>
                </div>
                <div class="d-flex justify-content-between small text-muted border-top pt-2 mt-auto">
                    <span>🏦 Bank: <strong>{{ number_format($summary['year']['bank']) }}đ</strong></span>
                    <span>💵 Mặt: <strong>{{ number_format($summary['year']['cash']) }}đ</strong></span>
                </div>
                <a href="{{ route('ke-toan.reports.yearly') }}" class="btn btn-outline-warning btn-sm w-100 fw-bold mt-3" style="border-radius: 6px; color:#d97706; border-color:#d97706;">
                    Xem quyết toán năm <i class="fa-solid fa-arrow-right ms-1"></i>
                </a>
            </div>
        </div>
    </div>

    {{-- PHÂN TÍCH CƠ CẤU NGUỒN THU & GIAO DỊCH GẦN NHẤT --}}
    <div class="row g-3">
        {{-- Cột 1: Cơ cấu nguồn thu trong tháng --}}
        <div class="col-md-5">
            <div class="card p-3 shadow-sm border bg-white h-100" style="border-radius: 10px;">
                <h6 class="fw-bold text-dark border-bottom pb-2 mb-3">
                    <i class="fa-solid fa-chart-donut text-primary me-2"></i>Cơ Cấu Nguồn Thu (Tháng {{ date('m/Y') }})
                </h6>

                <div class="list-group list-group-flush mb-3">
                    <div class="list-group-item px-0 py-2.5 d-flex justify-content-between align-items-center">
                        <div>
                            <i class="fa-solid fa-graduation-cap text-primary me-2"></i>
                            <span class="fw-semibold">Học phí chính quy theo Lớp/Kỳ</span>
                        </div>
                        <strong class="text-dark">{{ number_format($sources['hoc_phi_chinh_quy']) }} đ</strong>
                    </div>
                    <div class="list-group-item px-0 py-2.5 d-flex justify-content-between align-items-center">
                        <div>
                            <i class="fa-solid fa-building-columns text-info me-2"></i>
                            <span class="fw-semibold">Học phí Kỳ I Nhập học (Bank)</span>
                        </div>
                        <strong class="text-dark">{{ number_format($sources['hoc_phi_nhap_hoc']) }} đ</strong>
                    </div>
                    <div class="list-group-item px-0 py-2.5 d-flex justify-content-between align-items-center">
                        <div>
                            <i class="fa-solid fa-money-check-dollar text-success me-2"></i>
                            <span class="fw-semibold">8 Khoản Lệ phí đầu khóa (2.850k)</span>
                        </div>
                        <strong class="text-dark">{{ number_format($sources['le_phi_dau_khoa']) }} đ</strong>
                    </div>
                    <div class="list-group-item px-0 py-2.5 d-flex justify-content-between align-items-center">
                        <div>
                            <i class="fa-solid fa-rotate-right text-warning me-2"></i>
                            <span class="fw-semibold">Lệ phí Học lại, Thi lại (Đào tạo)</span>
                        </div>
                        <strong class="text-dark">{{ number_format($sources['hoc_lai_thi_lai']) }} đ</strong>
                    </div>
                </div>

                <div class="alert alert-light border text-center p-2 mt-auto mb-0" style="border-radius: 8px;">
                    <div class="small text-muted">Tổng doanh thu thực tế tháng {{ date('m/Y') }}:</div>
                    <div class="fs-4 fw-bold text-success">{{ number_format(array_sum($sources)) }} VNĐ</div>
                </div>
            </div>
        </div>

        {{-- Cột 2: Danh sách giao dịch thu tiền gần nhất --}}
        <div class="col-md-7">
            <div class="card p-3 shadow-sm border bg-white h-100" style="border-radius: 10px;">
                <div class="d-flex justify-content-between align-items-center border-bottom pb-2 mb-3">
                    <h6 class="fw-bold text-dark mb-0">
                        <i class="fa-solid fa-clock-rotate-left text-primary me-2"></i>Giao Dịch Thu Tiền Gần Nhất
                    </h6>
                    <a href="{{ route('ke-toan.reports.daily') }}" class="small text-primary text-decoration-none fw-bold">
                        Xem tất cả <i class="fa-solid fa-angle-right"></i>
                    </a>
                </div>

                <div class="table-responsive">
                    <table class="table table-hover table-sm align-middle mb-0" style="font-size: 13px;">
                        <thead class="table-light">
                            <tr>
                                <th>Thời gian</th>
                                <th>Mã phiếu</th>
                                <th>Người nộp / Lớp</th>
                                <th>Khoản thu</th>
                                <th class="text-end">Số tiền</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentTransactions as $t)
                            <tr>
                                <td class="text-muted">{{ Carbon\Carbon::parse($t->payment_date)->format('d/m H:i') }}</td>
                                <td class="fw-bold" style="font-family: monospace;">{{ $t->receipt_number }}</td>
                                <td>
                                    <div class="fw-semibold">{{ $t->payer_name }}</div>
                                    <small class="text-muted">{{ $t->class_name }}</small>
                                </td>
                                <td>
                                    <span class="badge bg-light text-dark border">{{ $t->type_label }}</span>
                                </td>
                                <td class="text-end fw-bold text-success">
                                    {{ number_format($t->amount) }} đ
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center py-4 text-muted">Chưa có giao dịch thu tiền nào</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
