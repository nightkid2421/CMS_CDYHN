@extends('layouts.admin')

@section('title', 'Báo cáo Doanh thu Tháng ' . date('m/Y', strtotime($month . '-01')))
@section('page-title', 'Kế toán — Báo cáo tài chính theo Tháng')
@section('breadcrumb')
    <a href="{{ route('dashboard') }}" class="text-decoration-none text-muted">Dashboard</a> / 
    <a href="{{ route('ke-toan.reports.index') }}" class="text-decoration-none text-muted">Báo cáo tài chính</a> / 
    <span class="text-dark fw-semibold">Báo cáo theo tháng</span>
@endsection

@section('content')
<div class="container-fluid px-0">
    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
        <div>
            <h3 class="fw-bold mb-1 text-dark" style="font-size: 22px;">
                <i class="fa-solid fa-calendar-days text-success me-2"></i>Báo Cáo Tổng Hợp Doanh Thu & Dòng Tiền Tháng
            </h3>
            <p class="text-muted mb-0" style="font-size: 13.5px;">
                Tháng: <strong class="text-dark">{{ date('m/Y', strtotime($month . '-01')) }}</strong> • Phân bổ theo 3 Khóa (K24, K25, K26) và 5 Khối ngành
            </p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('ke-toan.reports.monthly.print', ['month' => $month]) }}" target="_blank" class="btn btn-outline-dark fw-bold px-3 shadow-sm bg-white">
                <i class="fa-solid fa-print text-primary me-1.5"></i> In Báo Cáo Tháng (A4 Ngang)
            </a>
            <a href="{{ route('ke-toan.reports.index') }}" class="btn btn-outline-secondary btn-sm px-3 bg-white">
                <i class="fa-solid fa-arrow-left me-1"></i> Quay lại
            </a>
        </div>
    </div>

    {{-- Bộ chọn Tháng --}}
    <div class="card p-3 shadow-sm border bg-white mb-3" style="border-radius: 10px;">
        <form method="GET" action="{{ route('ke-toan.reports.monthly') }}" class="row g-2 align-items-center">
            <div class="col-md-4">
                <label class="form-label small fw-bold text-dark mb-1">Chọn tháng báo cáo:</label>
                <div class="input-group input-group-sm">
                    <input type="month" name="month" class="form-control" value="{{ $month }}" onchange="this.form.submit()">
                    <button type="submit" class="btn btn-primary" style="background:#0284c7; border:none;">Xem báo cáo</button>
                </div>
            </div>
            <div class="col-md-8 text-md-end">
                <div class="btn-group btn-group-sm" role="group">
                    <a href="{{ route('ke-toan.reports.monthly', ['month' => now()->format('Y-m')]) }}" class="btn {{ $month === now()->format('Y-m') ? 'btn-primary fw-bold' : 'btn-outline-secondary bg-white' }}">Tháng này</a>
                    <a href="{{ route('ke-toan.reports.monthly', ['month' => now()->subMonth()->format('Y-m')]) }}" class="btn {{ $month === now()->subMonth()->format('Y-m') ? 'btn-primary fw-bold' : 'btn-outline-secondary bg-white' }}">Tháng trước</a>
                </div>
            </div>
        </form>
    </div>

    {{-- 3 KPI Tháng --}}
    <div class="row g-3 mb-3">
        <div class="col-md-4">
            <div class="card p-3 shadow-sm border bg-white" style="border-radius: 10px;">
                <div class="text-muted small fw-semibold text-uppercase">Tổng doanh thu thực tế tháng</div>
                <div class="fs-3 fw-bold text-success mt-1">{{ number_format($totalAmount) }} đ</div>
                <div class="small text-muted">{{ $transactions->count() }} lượt giao dịch thu tiền</div>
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

    {{-- Phân tích theo 3 Khóa & Khối ngành --}}
    <div class="row g-3 mb-4">
        {{-- Khóa K24, K25, K26 --}}
        <div class="col-md-6">
            <div class="card p-3 shadow-sm border bg-white h-100" style="border-radius: 10px;">
                <h6 class="fw-bold text-dark border-bottom pb-2 mb-3">
                    <i class="fa-solid fa-layer-group text-primary me-2"></i>Doanh Thu Theo 3 Khóa Đào Tạo
                </h6>
                <div class="list-group list-group-flush mb-0">
                    <div class="list-group-item px-0 py-2.5 d-flex justify-content-between align-items-center">
                        <div>
                            <span class="badge bg-primary-subtle text-primary fw-bold me-2">Khóa K26</span>
                            <span>Sinh viên năm 1 (2026 - 2029)</span>
                        </div>
                        <strong class="text-dark">{{ number_format($byBatch['k26']) }} đ</strong>
                    </div>
                    <div class="list-group-item px-0 py-2.5 d-flex justify-content-between align-items-center">
                        <div>
                            <span class="badge bg-info-subtle text-info fw-bold me-2">Khóa K25</span>
                            <span>Sinh viên năm 2 (2025 - 2028)</span>
                        </div>
                        <strong class="text-dark">{{ number_format($byBatch['k25']) }} đ</strong>
                    </div>
                    <div class="list-group-item px-0 py-2.5 d-flex justify-content-between align-items-center">
                        <div>
                            <span class="badge bg-secondary-subtle text-secondary fw-bold me-2">Khóa K24</span>
                            <span>Sinh viên năm 3 (2024 - 2027)</span>
                        </div>
                        <strong class="text-dark">{{ number_format($byBatch['k24']) }} đ</strong>
                    </div>
                </div>
            </div>
        </div>

        {{-- Theo Khối ngành --}}
        <div class="col-md-6">
            <div class="card p-3 shadow-sm border bg-white h-100" style="border-radius: 10px;">
                <h6 class="fw-bold text-dark border-bottom pb-2 mb-3">
                    <i class="fa-solid fa-graduation-cap text-primary me-2"></i>Doanh Thu Theo 5 Khối Ngành Y Dược
                </h6>
                <div class="list-group list-group-flush mb-0">
                    @forelse($byMajor as $mName => $mAmount)
                    <div class="list-group-item px-0 py-2 d-flex justify-content-between align-items-center">
                        <span>🎓 {{ $mName ?: 'Chưa phân ngành' }}</span>
                        <strong class="text-dark">{{ number_format($mAmount) }} đ</strong>
                    </div>
                    @empty
                    <div class="text-muted small py-3 text-center">Chưa có dữ liệu phân bổ ngành</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    {{-- Bảng kê doanh thu từng tuần trong tháng --}}
    <div class="card shadow-sm border bg-white" style="border-radius: 10px; overflow: hidden;">
        <div class="card-header bg-white py-3 border-bottom">
            <h6 class="fw-bold text-dark mb-0"><i class="fa-solid fa-chart-bar text-primary me-2"></i>Tiến Độ Thu Tiền Từng Tuần Trong Tháng</h6>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" style="font-size: 13.5px;">
                <thead class="table-light">
                    <tr>
                        <th>Giai đoạn / Tuần</th>
                        <th class="text-center">Số giao dịch</th>
                        <th class="text-end">Doanh thu thu được</th>
                        <th class="text-end">Tỷ trọng</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($weeksInMonth as $w)
                    <tr>
                        <td class="fw-bold">{{ $w['label'] }}</td>
                        <td class="text-center">{{ $w['count'] }}</td>
                        <td class="text-end fw-bold text-success fs-6">{{ number_format($w['total']) }} đ</td>
                        <td class="text-end text-muted">
                            {{ $totalAmount > 0 ? round(($w['total'] / $totalAmount) * 100, 1) : 0 }}%
                        </td>
                    </tr>
                    @endforeach
                </tbody>
                <tfoot class="table-light fw-bold">
                    <tr>
                        <td class="text-uppercase">Tổng cộng tháng:</td>
                        <td class="text-center">{{ $transactions->count() }}</td>
                        <td class="text-end text-success fs-5">{{ number_format($totalAmount) }} đ</td>
                        <td class="text-end">100%</td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>
@endsection
