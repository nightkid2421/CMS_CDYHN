@extends('layouts.admin')

@section('title', 'Báo cáo Thu tiền ' . $week)
@section('page-title', 'Kế toán — Báo cáo tài chính theo Tuần')
@section('breadcrumb')
    <a href="{{ route('dashboard') }}" class="text-decoration-none text-muted">Dashboard</a> / 
    <a href="{{ route('ke-toan.reports.index') }}" class="text-decoration-none text-muted">Báo cáo tài chính</a> / 
    <span class="text-dark fw-semibold">Báo cáo theo tuần</span>
@endsection

@section('content')
<div class="container-fluid px-0">
    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
        <div>
            <h3 class="fw-bold mb-1 text-dark" style="font-size: 22px;">
                <i class="fa-solid fa-chart-simple text-purple me-2" style="color:#6d28d9;"></i>Báo Cáo Tiến Độ Thu Tiền Theo Tuần
            </h3>
            <p class="text-muted mb-0" style="font-size: 13.5px;">
                Tuần: <strong class="text-dark">{{ $week }}</strong> (Từ {{ $startDate->format('d/m/Y') }} đến {{ $endDate->format('d/m/Y') }})
            </p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('ke-toan.reports.weekly.print', ['week' => $week]) }}" target="_blank" class="btn btn-outline-dark fw-bold px-3 shadow-sm bg-white">
                <i class="fa-solid fa-print text-primary me-1.5"></i> In Báo Cáo Tuần (A4)
            </a>
            <a href="{{ route('ke-toan.reports.index') }}" class="btn btn-outline-secondary btn-sm px-3 bg-white">
                <i class="fa-solid fa-arrow-left me-1"></i> Quay lại
            </a>
        </div>
    </div>

    {{-- Bộ chọn Tuần --}}
    <div class="card p-3 shadow-sm border bg-white mb-3" style="border-radius: 10px;">
        <form method="GET" action="{{ route('ke-toan.reports.weekly') }}" class="row g-2 align-items-center">
            <div class="col-md-4">
                <label class="form-label small fw-bold text-dark mb-1">Chọn tuần trong năm:</label>
                <div class="input-group input-group-sm">
                    <input type="week" name="week" class="form-control" value="{{ $week }}" onchange="this.form.submit()">
                    <button type="submit" class="btn btn-primary" style="background:#0284c7; border:none;">Xem báo cáo</button>
                </div>
            </div>
            <div class="col-md-8 text-md-end">
                <div class="btn-group btn-group-sm" role="group">
                    <a href="{{ route('ke-toan.reports.weekly', ['week' => now()->format('Y-\WW')]) }}" class="btn {{ $week === now()->format('Y-\WW') ? 'btn-primary fw-bold' : 'btn-outline-secondary bg-white' }}">Tuần này</a>
                    <a href="{{ route('ke-toan.reports.weekly', ['week' => now()->subWeek()->format('Y-\WW')]) }}" class="btn {{ $week === now()->subWeek()->format('Y-\WW') ? 'btn-primary fw-bold' : 'btn-outline-secondary bg-white' }}">Tuần trước</a>
                </div>
            </div>
        </form>
    </div>

    {{-- 3 KPI Tuần --}}
    <div class="row g-3 mb-3">
        <div class="col-md-4">
            <div class="card p-3 shadow-sm border bg-white" style="border-radius: 10px;">
                <div class="text-muted small fw-semibold text-uppercase">Tổng thực thu trong tuần</div>
                <div class="fs-3 fw-bold text-success mt-1">{{ number_format($totalAmount) }} đ</div>
                <div class="small text-muted">{{ $transactions->count() }} lượt giao dịch</div>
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

    {{-- Bảng diễn biến dòng tiền 7 ngày trong tuần --}}
    <div class="card shadow-sm border bg-white mb-4" style="border-radius: 10px; overflow: hidden;">
        <div class="card-header bg-white py-3 border-bottom">
            <h6 class="fw-bold text-dark mb-0"><i class="fa-solid fa-chart-line text-primary me-2"></i>Diễn Biến Dòng Tiền Từng Ngày (Thứ Hai ➔ Chủ Nhật)</h6>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" style="font-size: 13.5px;">
                <thead class="table-light">
                    <tr>
                        <th>Thứ / Ngày</th>
                        <th class="text-center">Số giao dịch</th>
                        <th class="text-end">Chuyển khoản (VietQR MB Bank)</th>
                        <th class="text-end">Tiền mặt tại quầy</th>
                        <th class="text-end">Tổng thực thu trong ngày</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($dailyBreakdown as $db)
                    <tr class="{{ $db['date'] === now()->format('Y-m-d') ? 'table-primary-subtle' : '' }}">
                        <td>
                            <strong class="text-dark">{{ $db['day_name'] }}</strong>
                            <div class="small text-muted">{{ date('d/m/Y', strtotime($db['date'])) }}</div>
                        </td>
                        <td class="text-center fw-bold">{{ $db['count'] }}</td>
                        <td class="text-end text-primary fw-semibold">{{ number_format($db['bank']) }} đ</td>
                        <td class="text-end text-warning fw-semibold" style="color:#d97706 !important;">{{ number_format($db['cash']) }} đ</td>
                        <td class="text-end fw-bold text-success fs-6">{{ number_format($db['total']) }} đ</td>
                    </tr>
                    @endforeach
                </tbody>
                <tfoot class="table-light fw-bold">
                    <tr>
                        <td class="text-uppercase">Tổng cộng tuần:</td>
                        <td class="text-center">{{ $transactions->count() }}</td>
                        <td class="text-end text-primary">{{ number_format($bankAmount) }} đ</td>
                        <td class="text-end text-warning" style="color:#d97706 !important;">{{ number_format($cashAmount) }} đ</td>
                        <td class="text-end text-success fs-5">{{ number_format($totalAmount) }} đ</td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>
@endsection
