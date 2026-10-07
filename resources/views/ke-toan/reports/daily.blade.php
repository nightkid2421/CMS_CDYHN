@extends('layouts.admin')

@section('title', 'Báo cáo Thu tiền Ngày ' . date('d/m/Y', strtotime($selectedDate)))
@section('page-title', 'Kế toán — Báo cáo tài chính theo Ngày')
@section('breadcrumb')
    <a href="{{ route('dashboard') }}" class="text-decoration-none text-muted">Dashboard</a> / 
    <a href="{{ route('ke-toan.reports.index') }}" class="text-decoration-none text-muted">Báo cáo tài chính</a> / 
    <span class="text-dark fw-semibold">Báo cáo theo ngày</span>
@endsection

@section('content')
<div class="container-fluid px-0">
    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
        <div>
            <h3 class="fw-bold mb-1 text-dark" style="font-size: 22px;">
                <i class="fa-regular fa-calendar-check text-primary me-2"></i>Báo Cáo Nhật Ký Thu Tiền Trong Ngày
            </h3>
            <p class="text-muted mb-0" style="font-size: 13.5px;">
                Ngày: <strong class="text-dark">{{ date('d/m/Y', strtotime($selectedDate)) }}</strong> • Thống kê chi tiết từng giao dịch và phân bổ nguồn tiền
            </p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('ke-toan.reports.daily.print', ['date' => $selectedDate]) }}" target="_blank" class="btn btn-outline-dark fw-bold px-3 shadow-sm bg-white">
                <i class="fa-solid fa-print text-primary me-1.5"></i> In Báo Cáo Ngày (A4)
            </a>
            <a href="{{ route('ke-toan.reports.index') }}" class="btn btn-outline-secondary btn-sm px-3 bg-white">
                <i class="fa-solid fa-arrow-left me-1"></i> Quay lại
            </a>
        </div>
    </div>

    {{-- Bộ chọn ngày --}}
    <div class="card p-3 shadow-sm border bg-white mb-3" style="border-radius: 10px;">
        <form method="GET" action="{{ route('ke-toan.reports.daily') }}" class="row g-2 align-items-center">
            <div class="col-md-4">
                <label class="form-label small fw-bold text-dark mb-1">Chọn ngày báo cáo:</label>
                <div class="input-group input-group-sm">
                    <input type="date" name="date" class="form-control" value="{{ $selectedDate }}" onchange="this.form.submit()">
                    <button type="submit" class="btn btn-primary" style="background:#0284c7; border:none;">Xem báo cáo</button>
                </div>
            </div>
            <div class="col-md-8 text-md-end">
                <div class="btn-group btn-group-sm" role="group">
                    <a href="{{ route('ke-toan.reports.daily', ['date' => now()->format('Y-m-d')]) }}" class="btn {{ $selectedDate === now()->format('Y-m-d') ? 'btn-primary fw-bold' : 'btn-outline-secondary bg-white' }}">Hôm nay</a>
                    <a href="{{ route('ke-toan.reports.daily', ['date' => now()->subDay()->format('Y-m-d')]) }}" class="btn {{ $selectedDate === now()->subDay()->format('Y-m-d') ? 'btn-primary fw-bold' : 'btn-outline-secondary bg-white' }}">Hôm qua</a>
                </div>
            </div>
        </form>
    </div>

    {{-- 3 KPI Ngày --}}
    <div class="row g-3 mb-3">
        <div class="col-md-4">
            <div class="card p-3 shadow-sm border bg-white" style="border-radius: 10px;">
                <div class="text-muted small fw-semibold text-uppercase">Tổng thực thu trong ngày</div>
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

    {{-- Bảng chi tiết từng giao dịch --}}
    <div class="card shadow-sm border bg-white" style="border-radius: 10px; overflow: hidden;">
        <div class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center">
            <h6 class="fw-bold text-dark mb-0"><i class="fa-solid fa-list-check text-primary me-2"></i>Bảng Kê Chi Tiết Giao Dịch Trong Ngày</h6>
            <span class="badge bg-light text-dark border">{{ $transactions->count() }} giao dịch</span>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" style="font-size: 13.5px;">
                <thead class="table-light">
                    <tr>
                        <th class="text-center" style="width: 50px;">STT</th>
                        <th>Giờ thu</th>
                        <th>Mã phiếu</th>
                        <th>Người nộp / Sinh viên</th>
                        <th>Khóa / Lớp</th>
                        <th>Khoản thu</th>
                        <th>Hình thức</th>
                        <th class="text-end">Số tiền</th>
                        <th>Người thu</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($transactions as $t)
                    <tr>
                        <td class="text-center text-muted">{{ $loop->iteration }}</td>
                        <td>{{ Carbon\Carbon::parse($t->payment_date)->format('H:i:s') }}</td>
                        <td class="fw-bold text-primary" style="font-family: monospace;">{{ $t->receipt_number }}</td>
                        <td>
                            <div class="fw-bold text-dark">{{ $t->payer_name }}</div>
                            <small class="text-muted">{{ $t->student_code }}</small>
                        </td>
                        <td>
                            <div>{{ $t->class_name }}</div>
                            <small class="text-muted">{{ $t->batch_name }}</small>
                        </td>
                        <td>
                            <span class="badge bg-light text-dark border">{{ $t->type_label }}</span>
                            @if($t->note)<div class="small text-muted mt-0.5">{{ $t->note }}</div>@endif
                        </td>
                        <td>
                            @if($t->payment_method === 'chuyen_khoan')
                                <span class="badge bg-info-subtle text-info border border-info-subtle">VietQR MB Bank</span>
                            @else
                                <span class="badge bg-light text-dark border">Tiền mặt</span>
                            @endif
                        </td>
                        <td class="text-end fw-bold text-success fs-6">
                            {{ number_format($t->amount) }} đ
                        </td>
                        <td class="text-muted small">{{ $t->collector_name }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" class="text-center py-5 text-muted">
                            <i class="fa-regular fa-calendar-xmark fa-3x mb-3 d-block opacity-50"></i>
                            <h6>Không có giao dịch thu tiền nào trong ngày {{ date('d/m/Y', strtotime($selectedDate)) }}</h6>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
                @if($transactions->isNotEmpty())
                <tfoot class="table-light fw-bold">
                    <tr>
                        <td colspan="7" class="text-end text-uppercase">Tổng cộng thực thu trong ngày:</td>
                        <td class="text-end text-success fs-6">{{ number_format($totalAmount) }} đ</td>
                        <td></td>
                    </tr>
                </tfoot>
                @endif
            </table>
        </div>
    </div>
</div>
@endsection
