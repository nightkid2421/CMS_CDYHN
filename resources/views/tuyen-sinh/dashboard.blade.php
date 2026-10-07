@extends('layouts.admin')

@section('title', 'Dashboard Tuyển sinh & CRM Y Dược')

@section('content')
<div class="content-header d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <div>
        <h1 class="page-title text-dark fw-bold mb-1" style="font-size:22px;"><i class="fa-solid fa-user-graduate text-primary me-2"></i>Dashboard Tuyển sinh & CRM Y Dược</h1>
        <p class="text-muted mb-0 small">Hệ thống quản lý quy trình tuyển sinh khép kín — Trường Cao đẳng Y Hà Nội (CDYHN)</p>
    </div>
    <div class="d-flex gap-2 flex-wrap">
        <a href="{{ route('tuyen-sinh.google-sheets.index') }}" class="btn btn-outline-primary fw-semibold">
            <i class="fa-solid fa-file-excel me-1"></i> Google Sheet Sync
        </a>
        @if(!$isConsultant)
        <a href="{{ route('tuyen-sinh.distribution.index') }}" class="btn btn-warning fw-bold text-dark">
            <i class="fa-solid fa-users-gear me-1"></i> Chia Lead ({{ $stats['unassigned_leads'] }})
        </a>
        @endif
        <a href="{{ route('tuyen-sinh.candidates.create') }}" class="btn btn-primary fw-bold">
            <i class="fa-solid fa-user-plus me-1"></i> Thêm Lead mới
        </a>
    </div>
</div>

{{-- Banner cảnh báo Lead chưa chia nếu có --}}
@if(!$isConsultant && $stats['unassigned_leads'] > 0)
<div class="alert alert-warning d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2" style="border-radius:10px; border-left:5px solid #f59e0b; background: #fefce8;">
    <div class="d-flex align-items-center">
        <i class="fa-solid fa-triangle-exclamation fa-2x text-warning me-3"></i>
        <div>
            <h5 class="mb-1 fw-bold text-dark">Có {{ $stats['unassigned_leads'] }} Lead mới đang chờ phân bổ!</h5>
            <p class="mb-0 text-muted small">Các Lead được đồng bộ từ Google Sheet đang trong kho chờ. Hãy bấm chia Lead ngay để tư vấn viên chăm sóc kịp thời.</p>
        </div>
    </div>
    <div class="d-flex gap-2">
        <form action="{{ route('tuyen-sinh.distribution.auto') }}" method="POST" class="d-inline">
            @csrf
            <button type="submit" class="btn btn-warning fw-bold text-dark">
                <i class="fa-solid fa-bolt me-1"></i> Chia tự động 20 TVV
            </button>
        </form>
        <a href="{{ route('tuyen-sinh.distribution.index') }}" class="btn btn-outline-secondary fw-semibold">
            <i class="fa-solid fa-sliders me-1"></i> Chia thủ công
        </a>
    </div>
</div>
@endif

{{-- 1. Thẻ thống kê tổng quan (Stat Cards) --}}
<div class="row g-3 mb-4">
    <div class="col-md-3 col-sm-6">
        <div class="stat-card p-3 bg-white border rounded shadow-sm">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <span class="stat-label text-muted small fw-semibold">Tổng Lead quản lý</span>
                    <h3 class="stat-value text-primary mt-1 fw-bold">{{ number_format($stats['total_leads']) }}</h3>
                    <span class="badge bg-primary-subtle text-primary border border-primary-subtle small"><i class="fa-solid fa-plus me-1"></i>Hôm nay: {{ $stats['today_leads'] }}</span>
                </div>
                <div class="stat-icon bg-primary-light">
                    <i class="fa-solid fa-users text-primary fa-lg"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3 col-sm-6">
        <div class="stat-card p-3 bg-white border rounded shadow-sm">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <span class="stat-label text-muted small fw-semibold">Đang tư vấn / Chăm sóc</span>
                    <h3 class="stat-value text-info mt-1 fw-bold">{{ number_format($stats['contacting']) }}</h3>
                    <span class="badge bg-warning-subtle text-warning border border-warning-subtle small text-dark"><i class="fa-solid fa-calendar-check me-1"></i>Hẹn nộp: {{ $stats['appointments'] }}</span>
                </div>
                <div class="stat-icon bg-info-light">
                    <i class="fa-solid fa-phone-volume text-info fa-lg"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3 col-sm-6">
        <div class="stat-card p-3 bg-white border rounded shadow-sm">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <span class="stat-label text-muted small fw-semibold">Đã nộp Hồ sơ xét tuyển</span>
                    <h3 class="stat-value text-success mt-1 fw-bold">{{ number_format($stats['submitted_profiles']) }}</h3>
                    <span class="badge bg-success-subtle text-success border border-success-subtle small"><i class="fa-solid fa-check me-1"></i>Đã đạt điểm chuẩn</span>
                </div>
                <div class="stat-icon bg-success-light">
                    <i class="fa-solid fa-file-signature text-success fa-lg"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3 col-sm-6">
        <div class="stat-card p-3 bg-white border rounded shadow-sm">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <span class="stat-label text-muted small fw-semibold">Đã nhập học chính thức</span>
                    <h3 class="stat-value text-warning mt-1 fw-bold">{{ number_format($stats['admitted']) }}</h3>
                    <span class="badge bg-primary-subtle text-primary border border-primary-subtle small"><i class="fa-solid fa-coins me-1"></i>{{ number_format($stats['total_fees_collected'] / 1000000, 1) }} tr đ</span>
                </div>
                <div class="stat-icon bg-warning-light">
                    <i class="fa-solid fa-graduation-cap text-warning fa-lg"></i>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- 2. Phễu chuyển đổi Tuyển sinh & Bảng chỉ tiêu ngành --}}
<div class="row g-4 mb-4">
    {{-- Phễu chuyển đổi --}}
    <div class="col-lg-6">
        <div class="card p-4 h-100 shadow-sm">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="fw-bold mb-0"><i class="fa-solid fa-filter text-primary me-2"></i>Phễu Chuyển đổi Tuyển sinh</h5>
                <span class="badge badge-primary">Quy trình Y Dược</span>
            </div>
            
            <div class="funnel-container py-2">
                @php
                    $total = max(1, $funnel['total']);
                    $contactRate = round(($funnel['contacting'] / $total) * 100);
                    $profileRate = round(($funnel['profiles'] / $total) * 100);
                    $admitRate = round(($funnel['admitted'] / $total) * 100);
                @endphp

                <div class="funnel-step mb-3 p-3 bg-light rounded-3">
                    <div class="d-flex justify-content-between mb-1">
                        <span class="fw-bold"><i class="fa-solid fa-inbox text-muted me-2"></i>1. Tiếp nhận Lead (Google Sheet / Ads)</span>
                        <span class="fw-bold text-primary">{{ $funnel['total'] }} (100%)</span>
                    </div>
                    <div class="progress" style="height: 10px;">
                        <div class="progress-bar bg-primary" style="width: 100%"></div>
                    </div>
                </div>

                <div class="funnel-step mb-3 p-3 bg-light rounded-3">
                    <div class="d-flex justify-content-between mb-1">
                        <span class="fw-bold"><i class="fa-solid fa-headset text-info me-2"></i>2. Đang Telesale / Tư vấn chi tiết</span>
                        <span class="fw-bold text-info">{{ $funnel['contacting'] }} ({{ $contactRate }}%)</span>
                    </div>
                    <div class="progress" style="height: 10px;">
                        <div class="progress-bar bg-info" style="width: {{ $contactRate }}%"></div>
                    </div>
                </div>

                <div class="funnel-step mb-3 p-3 bg-light rounded-3">
                    <div class="d-flex justify-content-between mb-1">
                        <span class="fw-bold"><i class="fa-solid fa-file-circle-check text-success me-2"></i>3. Nộp hồ sơ & Đạt điểm chuẩn</span>
                        <span class="fw-bold text-success">{{ $funnel['profiles'] }} ({{ $profileRate }}%)</span>
                    </div>
                    <div class="progress" style="height: 10px;">
                        <div class="progress-bar bg-success" style="width: {{ $profileRate }}%"></div>
                    </div>
                </div>

                <div class="funnel-step p-3 bg-light rounded-3">
                    <div class="d-flex justify-content-between mb-1">
                        <span class="fw-bold"><i class="fa-solid fa-award text-warning me-2"></i>4. Đóng học phí & Cấp MSSV HSSV</span>
                        <span class="fw-bold text-warning">{{ $funnel['admitted'] }} ({{ $admitRate }}%)</span>
                    </div>
                    <div class="progress" style="height: 10px;">
                        <div class="progress-bar bg-warning" style="width: {{ $admitRate }}%"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Thống kê theo ngành đào tạo --}}
    <div class="col-lg-6">
        <div class="card p-4 h-100 shadow-sm">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="fw-bold mb-0"><i class="fa-solid fa-stethoscope text-primary me-2"></i>Số lượng Thí sinh theo Ngành</h5>
                <a href="{{ route('tuyen-sinh.reports.index') }}" class="btn btn-sm btn-outline-primary">Xem báo cáo chi tiết</a>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Ngành đào tạo</th>
                            <th class="text-center">Số hồ sơ</th>
                            <th>Tỷ trọng</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($majorStats as $ms)
                        @php $percent = $stats['total_leads'] > 0 ? round(($ms->count / $stats['total_leads']) * 100) : 0; @endphp
                        <tr>
                            <td class="fw-bold text-dark">
                                <i class="fa-solid fa-kit-medical text-primary me-2"></i>{{ $ms->major_name }}
                            </td>
                            <td class="text-center">
                                <span class="badge badge-primary px-3 py-1">{{ $ms->count }}</span>
                            </td>
                            <td style="width: 40%;">
                                <div class="d-flex align-items-center gap-2">
                                    <div class="progress flex-grow-1" style="height: 8px;">
                                        <div class="progress-bar bg-primary" style="width: {{ $percent }}%"></div>
                                    </div>
                                    <span class="small text-muted">{{ $percent }}%</span>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="3" class="text-center text-muted py-3">Chưa có dữ liệu ngành</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

{{-- 3. Lead cần gọi lại hôm nay & Bảng xếp hạng TVV --}}
<div class="row g-4">
    {{-- Lịch gọi lại hôm nay --}}
    <div class="col-lg-6">
        <div class="card p-4 shadow-sm h-100">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="fw-bold mb-0 text-danger"><i class="fa-solid fa-clock-rotate-left me-2"></i>Lead cần gọi lại hôm nay</h5>
                <span class="badge badge-danger">{{ $todayFollowups->count() }} lịch hẹn</span>
            </div>

            <div class="list-group list-group-flush">
                @forelse($todayFollowups as $lead)
                <div class="list-group-item d-flex justify-content-between align-items-center px-0 py-3">
                    <div>
                        <a href="{{ route('tuyen-sinh.candidates.show', $lead->id) }}" class="fw-bold text-dark text-decoration-none">
                            {{ $lead->full_name }}
                        </a>
                        <span class="badge badge-light ms-2 text-primary"><i class="fa-solid fa-phone me-1"></i>{{ $lead->phone }}</span>
                        <p class="small text-muted mb-0 mt-1">
                            Ngành: <strong>{{ $lead->major_name }}</strong> • Lịch hẹn: <span class="text-danger fw-bold">{{ $lead->next_followup_at?->format('H:i d/m/Y') }}</span>
                        </p>
                    </div>
                    <div>
                        <a href="{{ route('tuyen-sinh.candidates.show', $lead->id) }}" class="btn btn-sm btn-outline-primary">
                            <i class="fa-solid fa-phone me-1"></i> Gọi ngay
                        </a>
                    </div>
                </div>
                @empty
                <div class="text-center py-4 text-muted">
                    <i class="fa-solid fa-calendar-check fa-2x text-muted mb-2"></i>
                    <p class="mb-0">Hôm nay không có lịch hẹn gọi lại nào cần xử lý.</p>
                </div>
                @endforelse
            </div>
        </div>
    </div>

    {{-- Bảng xếp hạng Top TVV --}}
    <div class="col-lg-6">
        <div class="card p-4 shadow-sm h-100">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="fw-bold mb-0 text-warning"><i class="fa-solid fa-trophy me-2"></i>Top Tư vấn viên Xuất sắc</h5>
                <a href="{{ route('tuyen-sinh.reports.index') }}" class="btn btn-sm btn-outline-warning">Bảng KPI đầy đủ</a>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Hạng</th>
                            <th>Tư vấn viên</th>
                            <th class="text-center">Lead nhận</th>
                            <th class="text-center">Hồ sơ thu</th>
                            <th class="text-center">Nhập học</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($topConsultants as $index => $c)
                        <tr>
                            <td>
                                @if($index == 0) 🥇
                                @elseif($index == 1) 🥈
                                @elseif($index == 2) 🥉
                                @else #{{ $index + 1 }}
                                @endif
                            </td>
                            <td>
                                <span class="fw-bold text-dark">{{ $c->full_name ?: $c->username }}</span>
                                <span class="text-muted small d-block">{{ $c->username }}</span>
                            </td>
                            <td class="text-center">{{ $c->total_assigned }}</td>
                            <td class="text-center fw-bold text-success">{{ $c->total_profiles }}</td>
                            <td class="text-center fw-bold text-warning">{{ $c->total_admitted }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-3">Chưa có số liệu TVV</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
