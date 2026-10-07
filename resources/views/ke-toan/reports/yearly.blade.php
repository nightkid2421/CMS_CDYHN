@extends('layouts.admin')

@section('title', 'Báo cáo Quyết toán Tài chính Năm ' . $year)
@section('page-title', 'Kế toán — Báo cáo tài chính theo Năm')
@section('breadcrumb')
    <a href="{{ route('dashboard') }}" class="text-decoration-none text-muted">Dashboard</a> / 
    <a href="{{ route('ke-toan.reports.index') }}" class="text-decoration-none text-muted">Báo cáo tài chính</a> / 
    <span class="text-dark fw-semibold">Báo cáo theo năm</span>
@endsection

@section('content')
<div class="container-fluid px-0">
    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
        <div>
            <h3 class="fw-bold mb-1 text-dark" style="font-size: 22px;">
                <i class="fa-solid fa-file-invoice-dollar text-warning me-2" style="color:#d97706 !important;"></i>Báo Cáo Tổng Hợp Quyết Toán Doanh Thu Năm
            </h3>
            <p class="text-muted mb-0" style="font-size: 13.5px;">
                Năm tài chính / Năm học: <strong class="text-dark">{{ $year }}</strong> • Tổng hợp toàn bộ 12 tháng và tỷ lệ thu hồi công nợ các khóa
            </p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('ke-toan.reports.yearly.print', ['year' => $year]) }}" target="_blank" class="btn btn-outline-dark fw-bold px-3 shadow-sm bg-white">
                <i class="fa-solid fa-print text-primary me-1.5"></i> In Báo Cáo Năm (A4 Ngang)
            </a>
            <a href="{{ route('ke-toan.reports.index') }}" class="btn btn-outline-secondary btn-sm px-3 bg-white">
                <i class="fa-solid fa-arrow-left me-1"></i> Quay lại
            </a>
        </div>
    </div>

    {{-- Bộ chọn Năm --}}
    <div class="card p-3 shadow-sm border bg-white mb-3" style="border-radius: 10px;">
        <form method="GET" action="{{ route('ke-toan.reports.yearly') }}" class="row g-2 align-items-center">
            <div class="col-md-3">
                <label class="form-label small fw-bold text-dark mb-1">Chọn năm báo cáo:</label>
                <div class="input-group input-group-sm">
                    <select name="year" class="form-select" onchange="this.form.submit()">
                        @for($y = date('Y') + 1; $y >= 2024; $y--)
                        <option value="{{ $y }}" {{ $year == $y ? 'selected' : '' }}>Năm {{ $y }}</option>
                        @endfor
                    </select>
                    <button type="submit" class="btn btn-primary" style="background:#0284c7; border:none;">Xem</button>
                </div>
            </div>
            <div class="col-md-9 text-md-end">
                <div class="btn-group btn-group-sm" role="group">
                    <a href="{{ route('ke-toan.reports.yearly', ['year' => date('Y')]) }}" class="btn {{ $year == date('Y') ? 'btn-primary fw-bold' : 'btn-outline-secondary bg-white' }}">Năm hiện tại ({{ date('Y') }})</a>
                    <a href="{{ route('ke-toan.reports.yearly', ['year' => date('Y') - 1]) }}" class="btn {{ $year == (date('Y') - 1) ? 'btn-primary fw-bold' : 'btn-outline-secondary bg-white' }}">Năm trước ({{ date('Y') - 1 }})</a>
                </div>
            </div>
        </form>
    </div>

    {{-- 3 KPI Năm --}}
    <div class="row g-3 mb-3">
        <div class="col-md-4">
            <div class="card p-3 shadow-sm border bg-white" style="border-radius: 10px;">
                <div class="text-muted small fw-semibold text-uppercase">Tổng doanh thu thực tế năm</div>
                <div class="fs-3 fw-bold text-success mt-1">{{ number_format($totalAmount) }} đ</div>
                <div class="small text-muted">{{ $transactions->count() }} lượt giao dịch trong năm</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card p-3 shadow-sm border bg-white" style="border-radius: 10px;">
                <div class="text-muted small fw-semibold text-uppercase">Chuyển khoản VietQR MB Bank</div>
                <div class="fs-3 fw-bold text-primary mt-1">{{ number_format($bankAmount) }} đ</div>
                <div class="small text-muted">{{ $transactions->where('payment_method', 'chuyen_khoan')->count() }} giao dịch ngân hàng</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card p-3 shadow-sm border bg-white" style="border-radius: 10px;">
                <div class="text-muted small fw-semibold text-uppercase">Thu tiền mặt tại quầy</div>
                <div class="fs-3 fw-bold text-warning mt-1" style="color:#d97706 !important;">{{ number_format($cashAmount) }} đ</div>
                <div class="small text-muted">{{ $transactions->where('payment_method', 'tien_mat')->count() }} giao dịch tiền mặt</div>
            </div>
        </div>
    </div>

    {{-- Bảng chi tiết doanh thu 12 tháng trong năm --}}
    <div class="card shadow-sm border bg-white mb-4" style="border-radius: 10px; overflow: hidden;">
        <div class="card-header bg-white py-3 border-bottom">
            <h6 class="fw-bold text-dark mb-0"><i class="fa-solid fa-chart-column text-primary me-2"></i>Chi Tiết Doanh Thu 12 Tháng Trong Năm {{ $year }}</h6>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" style="font-size: 13.5px;">
                <thead class="table-light">
                    <tr>
                        <th>Tháng</th>
                        <th class="text-center">Số giao dịch</th>
                        <th class="text-end">Chuyển khoản (Bank)</th>
                        <th class="text-end">Tiền mặt tại quầy</th>
                        <th class="text-end">Tổng doanh thu</th>
                        <th class="text-end">Tỷ trọng</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($monthsBreakdown as $mb)
                    <tr class="{{ $mb['month'] == date('m') && $year == date('Y') ? 'table-primary-subtle' : '' }}">
                        <td class="fw-bold">
                            {{ $mb['month_name'] }}/{{ $year }}
                        </td>
                        <td class="text-center">{{ $mb['count'] }}</td>
                        <td class="text-end text-primary">{{ number_format($mb['bank']) }} đ</td>
                        <td class="text-end text-warning" style="color:#d97706 !important;">{{ number_format($mb['cash']) }} đ</td>
                        <td class="text-end fw-bold text-success fs-6">{{ number_format($mb['total']) }} đ</td>
                        <td class="text-end text-muted">
                            {{ $totalAmount > 0 ? round(($mb['total'] / $totalAmount) * 100, 1) : 0 }}%
                        </td>
                    </tr>
                    @endforeach
                </tbody>
                <tfoot class="table-light fw-bold">
                    <tr>
                        <td class="text-uppercase">Tổng cộng 12 tháng:</td>
                        <td class="text-center">{{ $transactions->count() }}</td>
                        <td class="text-end text-primary">{{ number_format($bankAmount) }} đ</td>
                        <td class="text-end text-warning" style="color:#d97706 !important;">{{ number_format($cashAmount) }} đ</td>
                        <td class="text-end text-success fs-5">{{ number_format($totalAmount) }} đ</td>
                        <td class="text-end">100%</td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>

    {{-- Tình hình công nợ học phí theo Khóa --}}
    <div class="card shadow-sm border bg-white" style="border-radius: 10px; overflow: hidden;">
        <div class="card-header bg-white py-3 border-bottom">
            <h6 class="fw-bold text-dark mb-0"><i class="fa-solid fa-scale-balanced text-primary me-2"></i>Tình Hình Thu Hồi Công Nợ Học Phí Các Khóa Đào Tạo</h6>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" style="font-size: 13.5px;">
                <thead class="table-light">
                    <tr>
                        <th>Khóa đào tạo</th>
                        <th class="text-end">Tổng phải thu (Định mức)</th>
                        <th class="text-end">Đã thu thực tế</th>
                        <th class="text-end">Còn phải thu (Nợ tồn)</th>
                        <th class="text-center">Tỷ lệ thu hồi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($batchStats as $bs)
                    <tr>
                        <td class="fw-bold">🎓 {{ $bs['batch']->name }} ({{ $bs['batch']->code }})</td>
                        <td class="text-end">{{ number_format($bs['due']) }} đ</td>
                        <td class="text-end fw-bold text-success">{{ number_format($bs['paid']) }} đ</td>
                        <td class="text-end fw-bold text-danger">{{ number_format($bs['remaining']) }} đ</td>
                        <td class="text-center">
                            <span class="badge {{ $bs['rate'] >= 80 ? 'bg-success' : ($bs['rate'] >= 50 ? 'bg-warning text-dark' : 'bg-danger') }} px-2.5 py-1 fw-bold">
                                {{ $bs['rate'] }}%
                            </span>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
