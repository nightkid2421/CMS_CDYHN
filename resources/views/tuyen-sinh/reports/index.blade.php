@extends('layouts.admin')

@section('title', $isManager ? 'Báo cáo Tuyển sinh Tổng hợp (Toàn trường)' : 'Báo cáo Hiệu suất Tuyển sinh Cá nhân')

@section('content')
<div class="container-fluid px-0">
    {{-- Breadcrumb --}}
    <div class="d-flex align-items-center gap-2 mb-3 text-muted small">
        <a href="{{ route('dashboard') }}" class="text-decoration-none text-muted">Dashboard</a> / 
        <a href="{{ route('tuyen-sinh.dashboard') }}" class="text-decoration-none text-muted">Tuyển sinh</a> / 
        <span class="text-dark fw-semibold">Báo cáo tuyển sinh</span>
    </div>

    @if($isManager)
        {{-- ========================================================================= --}}
        {{-- GIAO DIỆN 1: BÁO CÁO TỔNG HỢP TOÀN TRƯỜNG CHO TRƯỞNG PHÒNG / SUPER ADMIN   --}}
        {{-- ========================================================================= --}}
        <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
            <div>
                <h3 class="fw-bold mb-1 text-dark" style="font-size: 22px;">Báo cáo Tuyển sinh Tổng hợp (Toàn trường)</h3>
                <p class="text-muted small mb-0">Thống kê toàn diện chỉ số tuyển sinh 2026, xếp hạng hiệu suất 20 Tư vấn viên & doanh thu tài chính</p>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('tuyen-sinh.candidates.index') }}" class="btn btn-outline-secondary btn-sm px-3 bg-white" style="border-radius:6px; height: 36px; border-color:#cbd5e1;">
                    <i class="fa-solid fa-list-check me-1"></i> Danh sách dự tuyển
                </a>
                <a href="{{ route('tuyen-sinh.application-fees.index') }}" class="btn btn-warning fw-bold text-dark btn-sm px-3" style="border-radius:6px; height: 36px;">
                    <i class="fa-solid fa-receipt me-1"></i> Danh sách nộp lệ phí
                </a>
            </div>
        </div>

        {{-- 4 Thẻ KPI Tổng thể toàn trường --}}
        <div class="row g-3 mb-4">
            <div class="col-6 col-md-3">
                <div class="card p-3 shadow-sm border h-100 bg-white" style="border-radius: 8px; border-color: #e2e8f0 !important;">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-muted small fw-semibold">TỔNG LEAD TOÀN TRƯỜNG</div>
                            <div class="fs-4 fw-bold text-primary mt-1">{{ number_format($totalStats['total_leads']) }}</div>
                        </div>
                        <div class="rounded-circle p-2 bg-primary-subtle text-primary">
                            <i class="fa-solid fa-users fa-lg"></i>
                        </div>
                    </div>
                    <div class="small text-muted mt-2">Chưa gọi: <strong>{{ number_format($totalStats['new_leads']) }}</strong> • Đang tư vấn: <strong>{{ number_format($totalStats['contacting_leads']) }}</strong></div>
                </div>
            </div>

            <div class="col-6 col-md-3">
                <div class="card p-3 shadow-sm border h-100 bg-white" style="border-radius: 8px; border-color: #e2e8f0 !important;">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-muted small fw-semibold">HỒ SƠ ĐÃ THU (TẦNG 2)</div>
                            <div class="fs-4 fw-bold text-success mt-1">{{ number_format($totalStats['profiles_count']) }}</div>
                        </div>
                        <div class="rounded-circle p-2 bg-success-subtle text-success">
                            <i class="fa-solid fa-file-circle-check fa-lg"></i>
                        </div>
                    </div>
                    <div class="small text-muted mt-2">Đã trúng tuyển: <strong class="text-success">{{ number_format($totalStats['admitted_count']) }}</strong> thí sinh</div>
                </div>
            </div>

            <div class="col-6 col-md-3">
                <div class="card p-3 shadow-sm border h-100 bg-white" style="border-radius: 8px; border-color: #e2e8f0 !important;">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-muted small fw-semibold">TỔNG THU LPXT (30K)</div>
                            <div class="fs-4 fw-bold text-warning mt-1" style="color:#d97706 !important;">{{ number_format($totalStats['total_app_fees']) }} đ</div>
                        </div>
                        <div class="rounded-circle p-2 bg-warning-subtle text-warning">
                            <i class="fa-solid fa-money-bill-wave fa-lg"></i>
                        </div>
                    </div>
                    <div class="small text-muted mt-2">Đã thu từ <strong>{{ number_format($totalStats['total_app_fee_count']) }}</strong> thí sinh</div>
                </div>
            </div>

            <div class="col-6 col-md-3">
                <div class="card p-3 shadow-sm border h-100 bg-white" style="border-radius: 8px; border-color: #e2e8f0 !important;">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-muted small fw-semibold">TỔNG CUỘC GỌI TELESALE</div>
                            <div class="fs-4 fw-bold text-info mt-1">{{ number_format($totalStats['total_calls']) }}</div>
                        </div>
                        <div class="rounded-circle p-2 bg-info-subtle text-primary">
                            <i class="fa-solid fa-phone-volume fa-lg"></i>
                        </div>
                    </div>
                    <div class="small text-muted mt-2">Toàn bộ 20 Tư vấn viên thực hiện</div>
                </div>
            </div>
        </div>

        {{-- Bảng xếp hạng KPI 20 Tư vấn viên toàn trường --}}
        <div class="card p-4 shadow-sm border bg-white mb-4" style="border-radius: 10px; border-color: #e2e8f0 !important;">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="fw-bold mb-0 text-dark">
                    <i class="fa-solid fa-trophy text-warning me-2"></i>Bảng xếp hạng Hiệu suất KPI 20 Tư vấn viên
                </h5>
                <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-2 py-1">
                    <i class="fa-solid fa-clock-rotate-left me-1"></i>Thời gian thực
                </span>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 text-nowrap" style="font-size: 13px;">
                    <thead style="background: #f8fafc; border-bottom: 2px solid #e2e8f0; color: #475569; font-weight: 600;">
                        <tr>
                            <th style="width: 55px;" class="text-center">Hạng</th>
                            <th>Mã TVV</th>
                            <th>Họ và tên</th>
                            <th class="text-center">Lead được giao</th>
                            <th class="text-center">Cuộc gọi</th>
                            <th class="text-center">Hồ sơ thu</th>
                            <th class="text-center">Lệ phí (30k)</th>
                            <th class="text-center">Trúng tuyển</th>
                            <th class="text-center">Tỷ lệ chốt</th>
                            <th class="text-end pe-3">Học phí thu (KT)</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($consultants as $index => $c)
                        <tr>
                            <td class="text-center fs-5">
                                @if($index == 0) 🥇
                                @elseif($index == 1) 🥈
                                @elseif($index == 2) 🥉
                                @else <span class="badge bg-light text-dark border">#{{ $index + 1 }}</span>
                                @endif
                            </td>
                            <td>
                                <span class="badge bg-info-subtle text-primary border border-info-subtle px-2 py-1 fw-bold">
                                    <i class="fa-solid fa-headset me-1"></i>{{ $c->username }}
                                </span>
                            </td>
                            <td>
                                <strong class="text-dark">{{ $c->full_name ?: $c->username }}</strong>
                            </td>
                            <td class="text-center">
                                <span class="badge bg-light text-dark border px-2 py-1 fw-bold">{{ number_format($c->total_assigned) }}</span>
                            </td>
                            <td class="text-center">
                                <span class="badge bg-light text-dark border px-2 py-1">{{ number_format($c->calls_count) }}</span>
                            </td>
                            <td class="text-center fw-bold text-success">
                                {{ number_format($c->profiles_count) }}
                            </td>
                            <td class="text-center fw-bold text-warning" style="color: #d97706 !important;">
                                {{ number_format($c->app_fee_amount) }} đ
                            </td>
                            <td class="text-center fw-bold text-primary">
                                {{ number_format($c->admitted_count) }}
                            </td>
                            <td class="text-center">
                                <span class="badge {{ $c->conversion_rate >= 50 ? 'bg-success' : 'bg-primary' }} text-white px-2 py-1">
                                    {{ $c->conversion_rate }}%
                                </span>
                            </td>
                            <td class="text-end pe-3 fw-bold text-primary">
                                {{ number_format($c->revenue) }} đ
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="10" class="text-center text-muted py-4">Chưa có dữ liệu tư vấn viên.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- 2 Bảng thống kê Kênh & Ngành/Tỉnh thành --}}
        <div class="row g-4 mb-4">
            <div class="col-lg-6">
                <div class="card p-4 shadow-sm border bg-white h-100" style="border-radius: 10px; border-color: #e2e8f0 !important;">
                    <h5 class="fw-bold mb-3 text-dark"><i class="fa-solid fa-bullhorn text-info me-2"></i>Hiệu quả theo Kênh Marketing / Nguồn Lead (Toàn trường)</h5>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0" style="font-size: 13px;">
                            <thead class="table-light">
                                <tr>
                                    <th>Nguồn Lead</th>
                                    <th class="text-center">Số Lead</th>
                                    <th class="text-center">Hồ sơ thu</th>
                                    <th>Tỷ lệ chuyển đổi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($channelStats as $ch)
                                @php
                                    $rate = $ch->count > 0 ? round(($ch->profiles / $ch->count) * 100) : 0;
                                @endphp
                                <tr>
                                    <td class="fw-bold text-dark">{{ $ch->channel_source }}</td>
                                    <td class="text-center"><span class="badge bg-light text-dark border">{{ number_format($ch->count) }}</span></td>
                                    <td class="text-center fw-bold text-success">{{ number_format($ch->profiles) }}</td>
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            <div class="progress flex-grow-1" style="height: 8px;">
                                                <div class="progress-bar bg-info" style="width: {{ $rate }}%"></div>
                                            </div>
                                            <span class="small text-muted">{{ $rate }}%</span>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="4" class="text-center text-muted py-3">Chưa có dữ liệu kênh</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="card p-4 shadow-sm border bg-white h-100" style="border-radius: 10px; border-color: #e2e8f0 !important;">
                    <h5 class="fw-bold mb-3 text-dark"><i class="fa-solid fa-graduation-cap text-primary me-2"></i>Cơ cấu theo Ngành xét tuyển (Toàn trường)</h5>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0" style="font-size: 13px;">
                            <thead class="table-light">
                                <tr>
                                    <th>Ngành đào tạo</th>
                                    <th class="text-center">Đăng ký</th>
                                    <th class="text-center">Hồ sơ</th>
                                    <th class="text-center">Trúng tuyển</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($majorStats as $ms)
                                <tr>
                                    <td class="fw-bold text-dark">{{ $ms->major_name }}</td>
                                    <td class="text-center"><span class="badge bg-primary-subtle text-primary border border-primary-subtle">{{ number_format($ms->count) }}</span></td>
                                    <td class="text-center fw-bold text-success">{{ number_format($ms->profiles) }}</td>
                                    <td class="text-center fw-bold text-primary">{{ number_format($ms->admitted) }}</td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="4" class="text-center text-muted py-3">Chưa có dữ liệu ngành</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

    @else
        {{-- ========================================================================= --}}
        {{-- GIAO DIỆN 2: BÁO CÁO HIỆU SUẤT CÁ NHÂN CHO TỪNG TƯ VẤN VIÊN (TV01 -> TV20) --}}
        {{-- ========================================================================= --}}
        <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
            <div>
                <h3 class="fw-bold mb-1 text-dark" style="font-size: 22px;">Báo cáo Hiệu suất Tuyển sinh Cá nhân</h3>
                <p class="text-muted small mb-0">
                    Tư vấn viên: <strong class="text-primary fs-6">{{ auth()->user()->full_name ?: auth()->user()->username }}</strong> 
                    (Mã TVV: <code class="fw-bold text-dark">{{ auth()->user()->username }}</code>) • 
                    <span class="text-success fw-semibold"><i class="fa-solid fa-lock me-1"></i>Số liệu cá nhân độc lập</span>
                </p>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('tuyen-sinh.candidates.index') }}" class="btn btn-outline-secondary btn-sm px-3 bg-white" style="border-radius:6px; height: 36px; border-color:#cbd5e1;">
                    <i class="fa-solid fa-list-check me-1"></i> Lead của tôi ({{ number_format($myStats['total_assigned']) }})
                </a>
                <a href="{{ route('tuyen-sinh.application-fees.index') }}" class="btn btn-warning fw-bold text-dark btn-sm px-3" style="border-radius:6px; height: 36px;">
                    <i class="fa-solid fa-receipt me-1"></i> Lệ phí đã thu ({{ number_format($myStats['app_fee_count']) }})
                </a>
            </div>
        </div>

        {{-- 4 Thẻ KPI Cá nhân của TVV --}}
        <div class="row g-3 mb-4">
            <div class="col-6 col-md-3">
                <div class="card p-3 shadow-sm border h-100 bg-white" style="border-radius: 8px; border-color: #e2e8f0 !important;">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-muted small fw-semibold">LEAD ĐƯỢC PHÂN BỔ</div>
                            <div class="fs-4 fw-bold text-primary mt-1">{{ number_format($myStats['total_assigned']) }}</div>
                        </div>
                        <div class="rounded-circle p-2 bg-primary-subtle text-primary">
                            <i class="fa-solid fa-user-tag fa-lg"></i>
                        </div>
                    </div>
                    <div class="small text-muted mt-2">Chưa gọi: <strong>{{ number_format($myStats['new_count']) }}</strong> • Đang tư vấn: <strong>{{ number_format($myStats['contacting_count']) }}</strong></div>
                </div>
            </div>

            <div class="col-6 col-md-3">
                <div class="card p-3 shadow-sm border h-100 bg-white" style="border-radius: 8px; border-color: #e2e8f0 !important;">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-muted small fw-semibold">CUỘC GỌI ĐÃ THỰC HIỆN</div>
                            <div class="fs-4 fw-bold text-info mt-1">{{ number_format($myStats['calls_count']) }}</div>
                        </div>
                        <div class="rounded-circle p-2 bg-info-subtle text-primary">
                            <i class="fa-solid fa-phone-volume fa-lg"></i>
                        </div>
                    </div>
                    <div class="small text-muted mt-2">Hẹn nộp hồ sơ: <strong class="text-primary">{{ number_format($myStats['appointments_count']) }}</strong></div>
                </div>
            </div>

            <div class="col-6 col-md-3">
                <div class="card p-3 shadow-sm border h-100 bg-white" style="border-radius: 8px; border-color: #e2e8f0 !important;">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-muted small fw-semibold">HỒ SƠ THU ĐƯỢC (TẦNG 2)</div>
                            <div class="fs-4 fw-bold text-success mt-1">{{ number_format($myStats['profiles_count']) }}</div>
                        </div>
                        <div class="rounded-circle p-2 bg-success-subtle text-success">
                            <i class="fa-solid fa-file-circle-check fa-lg"></i>
                        </div>
                    </div>
                    <div class="small text-muted mt-2">Tỷ lệ chốt cá nhân: <strong class="text-success">{{ $myStats['conversion_rate'] }}%</strong></div>
                </div>
            </div>

            <div class="col-6 col-md-3">
                <div class="card p-3 shadow-sm border h-100 bg-white" style="border-radius: 8px; border-color: #e2e8f0 !important;">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-muted small fw-semibold">LỆ PHÍ XT (30K) ĐÃ THU</div>
                            <div class="fs-4 fw-bold text-warning mt-1" style="color:#d97706 !important;">{{ number_format($myStats['app_fee_amount']) }} đ</div>
                        </div>
                        <div class="rounded-circle p-2 bg-warning-subtle text-warning">
                            <i class="fa-solid fa-receipt fa-lg"></i>
                        </div>
                    </div>
                    <div class="small text-muted mt-2">Đã thu từ <strong>{{ number_format($myStats['app_fee_count']) }}</strong> thí sinh</div>
                </div>
            </div>
        </div>

        {{-- Phễu Chuyển đổi cá nhân chi tiết --}}
        <div class="card p-4 shadow-sm border bg-white mb-4" style="border-radius: 10px; border-color: #e2e8f0 !important;">
            <h5 class="fw-bold mb-3 text-dark">
                <i class="fa-solid fa-filter-circle-dollar text-primary me-2"></i>Tiến độ Chăm sóc & Phễu Chuyển đổi Lead của bạn
            </h5>
            
            <div class="row g-3 text-center">
                <div class="col">
                    <div class="p-3 rounded border bg-light">
                        <span class="badge bg-secondary mb-1">Mới tiếp nhận</span>
                        <div class="fs-4 fw-bold text-dark">{{ number_format($myStats['new_count']) }}</div>
                        <small class="text-muted">Chưa gọi điện</small>
                    </div>
                </div>
                <div class="col">
                    <div class="p-3 rounded border" style="background: #eff6ff;">
                        <span class="badge bg-primary mb-1">Đang tư vấn</span>
                        <div class="fs-4 fw-bold text-primary">{{ number_format($myStats['contacting_count']) }}</div>
                        <small class="text-muted">Đang theo sát</small>
                    </div>
                </div>
                <div class="col">
                    <div class="p-3 rounded border" style="background: #faf5ff;">
                        <span class="badge mb-1" style="background:#8b5cf6;">Hẹn nộp hồ sơ</span>
                        <div class="fs-4 fw-bold" style="color:#7c3aed;">{{ number_format($myStats['appointments_count']) }}</div>
                        <small class="text-muted">Chờ nhận hồ sơ</small>
                    </div>
                </div>
                <div class="col">
                    <div class="p-3 rounded border" style="background: #f0fdf4;">
                        <span class="badge bg-success mb-1">Đã nộp hồ sơ</span>
                        <div class="fs-4 fw-bold text-success">{{ number_format($myStats['profiles_count']) }}</div>
                        <small class="text-muted">Đã chuyển Tầng 2</small>
                    </div>
                </div>
                <div class="col">
                    <div class="p-3 rounded border" style="background: #ecfdf5;">
                        <span class="badge mb-1" style="background:#059669;">Đã trúng tuyển</span>
                        <div class="fs-4 fw-bold" style="color:#059669;">{{ number_format($myStats['admitted_count']) }}</div>
                        <small class="text-muted">Điểm >= 15đ</small>
                    </div>
                </div>
                <div class="col">
                    <div class="p-3 rounded border" style="background: #fef2f2;">
                        <span class="badge bg-danger mb-1">Từ chối / Sai số</span>
                        <div class="fs-4 fw-bold text-danger">{{ number_format($myStats['rejected_count']) }}</div>
                        <small class="text-muted">Không có nhu cầu</small>
                    </div>
                </div>
            </div>
        </div>

        {{-- 2 Bảng Kênh & Ngành học trong tệp của TVV --}}
        <div class="row g-4 mb-4">
            <div class="col-lg-6">
                <div class="card p-4 shadow-sm border bg-white h-100" style="border-radius: 10px; border-color: #e2e8f0 !important;">
                    <h5 class="fw-bold mb-3 text-dark"><i class="fa-solid fa-bullhorn text-info me-2"></i>Hiệu quả Nguồn Lead trong tệp của bạn</h5>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0" style="font-size: 13px;">
                            <thead class="table-light">
                                <tr>
                                    <th>Nguồn Lead</th>
                                    <th class="text-center">Số Lead</th>
                                    <th class="text-center">Hồ sơ đã chốt</th>
                                    <th>Tỷ lệ %</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($channelStats as $ch)
                                @php
                                    $rate = $ch->count > 0 ? round(($ch->profiles / $ch->count) * 100) : 0;
                                @endphp
                                <tr>
                                    <td class="fw-bold text-dark">{{ $ch->channel_source }}</td>
                                    <td class="text-center"><span class="badge bg-light text-dark border">{{ number_format($ch->count) }}</span></td>
                                    <td class="text-center fw-bold text-success">{{ number_format($ch->profiles) }}</td>
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            <div class="progress flex-grow-1" style="height: 8px;">
                                                <div class="progress-bar bg-info" style="width: {{ $rate }}%"></div>
                                            </div>
                                            <span class="small text-muted">{{ $rate }}%</span>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="4" class="text-center text-muted py-3">Chưa có dữ liệu kênh</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="card p-4 shadow-sm border bg-white h-100" style="border-radius: 10px; border-color: #e2e8f0 !important;">
                    <h5 class="fw-bold mb-3 text-dark"><i class="fa-solid fa-graduation-cap text-primary me-2"></i>Cơ cấu Ngành xét tuyển trong tệp của bạn</h5>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0" style="font-size: 13px;">
                            <thead class="table-light">
                                <tr>
                                    <th>Ngành đào tạo</th>
                                    <th class="text-center">Số Lead</th>
                                    <th class="text-center">Hồ sơ thu</th>
                                    <th class="text-center">Trúng tuyển</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($majorStats as $ms)
                                <tr>
                                    <td class="fw-bold text-dark">{{ $ms->major_name }}</td>
                                    <td class="text-center"><span class="badge bg-primary-subtle text-primary border border-primary-subtle">{{ number_format($ms->count) }}</span></td>
                                    <td class="text-center fw-bold text-success">{{ number_format($ms->profiles) }}</td>
                                    <td class="text-center fw-bold text-primary">{{ number_format($ms->admitted) }}</td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="4" class="text-center text-muted py-3">Chưa có dữ liệu ngành</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        {{-- Lịch sử tương tác gần nhất của TVV --}}
        @if(isset($recentInteractions) && $recentInteractions->isNotEmpty())
        <div class="card p-4 shadow-sm border bg-white mb-3" style="border-radius: 10px; border-color: #e2e8f0 !important;">
            <h5 class="fw-bold mb-3 text-dark"><i class="fa-solid fa-clock-rotate-left text-muted me-2"></i>Nhật ký Tương tác Telesale gần đây của bạn</h5>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" style="font-size: 13px;">
                    <thead class="table-light">
                        <tr>
                            <th style="width: 140px;">Thời gian</th>
                            <th>Thí sinh</th>
                            <th>Số điện thoại</th>
                            <th>Hình thức</th>
                            <th>Nội dung ghi chú</th>
                            <th class="text-end">Xem chi tiết</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($recentInteractions as $act)
                        <tr>
                            <td class="text-muted small">{{ $act->created_at->format('H:i d/m/Y') }}</td>
                            <td>
                                @if($act->candidate)
                                <strong class="text-dark">{{ $act->candidate->full_name }}</strong>
                                @else
                                <span class="text-muted">—</span>
                                @endif
                            </td>
                            <td>
                                @if($act->candidate)
                                <a href="tel:{{ $act->candidate->phone }}" class="text-dark text-decoration-none fw-semibold">
                                    {{ $act->candidate->phone }}
                                </a>
                                @endif
                            </td>
                            <td>
                                @if($act->interaction_type === 'call')
                                <span class="badge bg-primary-subtle text-primary border border-primary-subtle"><i class="fa-solid fa-phone me-1"></i>Cuộc gọi</span>
                                @elseif($act->interaction_type === 'document_submitted')
                                <span class="badge bg-success-subtle text-success border border-success-subtle"><i class="fa-solid fa-file-check me-1"></i>Nộp hồ sơ</span>
                                @elseif($act->interaction_type === 'fee_collected')
                                <span class="badge bg-warning-subtle text-dark border border-warning-subtle"><i class="fa-solid fa-money-bill me-1"></i>Thu LPXT 30k</span>
                                @else
                                <span class="badge bg-light text-dark border"><i class="fa-regular fa-comment-dots me-1"></i>Ghi chú</span>
                                @endif
                            </td>
                            <td class="text-dark">{{ $act->content }}</td>
                            <td class="text-end">
                                @if($act->candidate)
                                <a href="{{ route('tuyen-sinh.candidates.show', $act->candidate->id) }}" class="btn btn-sm btn-outline-primary py-0 px-2">
                                    <i class="fa-regular fa-eye me-1"></i>Chi tiết
                                </a>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        @endif
    @endif
</div>
@endsection
