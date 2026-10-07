@extends('layouts.admin')

@section('title', 'Danh sách Nộp Lệ phí xét tuyển (30.000đ)')

@section('content')
<div class="container-fluid px-0">
    {{-- Breadcrumb --}}
    <div class="d-flex align-items-center gap-2 mb-3 text-muted small">
        <a href="{{ route('dashboard') }}" class="text-decoration-none text-muted">Dashboard</a> / 
        <a href="{{ route('tuyen-sinh.dashboard') }}" class="text-decoration-none text-muted">Tuyển sinh</a> / 
        <span class="text-dark fw-semibold">Danh sách nộp lệ phí</span>
    </div>

    {{-- 1. TIÊU ĐỀ & NÚT HÀNH ĐỘNG NHANH --}}
    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
        <div>
            <h3 class="fw-bold mb-1 text-dark" style="font-size: 22px;">Danh sách Nộp Lệ phí xét tuyển (30.000đ)</h3>
            <p class="text-muted mb-0 small">Danh sách các thí sinh đã được Tư vấn viên xác nhận nộp lệ phí xét tuyển học bạ & cấp biên lai điện tử</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('tuyen-sinh.candidates.index') }}" class="btn btn-outline-secondary btn-sm px-3 bg-white" style="border-radius:6px; height: 36px; border-color:#cbd5e1;">
                <i class="fa-solid fa-list-check me-1"></i> Danh sách dự tuyển
            </a>
            <a href="{{ route('tuyen-sinh.profiles.index') }}" class="btn btn-primary fw-bold btn-sm px-3" style="background:#0284c7; border:none; border-radius:6px; height: 36px;">
                <i class="fa-solid fa-folder-open me-1"></i> Hồ sơ tuyển sinh
            </a>
        </div>
    </div>

    {{-- 2. 4 THẺ THỐNG KÊ NHANH (KPI TIỀN LỆ PHÍ & TIẾN ĐỘ) --}}
    <div class="row g-3 mb-3">
        <div class="col-6 col-md-3">
            <div class="card p-3 shadow-sm border h-100 bg-white" style="border-radius: 8px; border-color: #e2e8f0 !important;">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-muted small fw-semibold">TỔNG THU LỆ PHÍ</div>
                        <div class="fs-4 fw-bold text-success mt-1">{{ number_format($stats['total_amount']) }} đ</div>
                    </div>
                    <div class="rounded-circle p-2 bg-success-subtle text-success">
                        <i class="fa-solid fa-money-bill-wave fa-lg"></i>
                    </div>
                </div>
                <div class="small text-muted mt-2">Đã thu từ <strong>{{ number_format($stats['paid_count']) }}</strong> thí sinh</div>
            </div>
        </div>

        <div class="col-6 col-md-3">
            <div class="card p-3 shadow-sm border h-100 bg-white" style="border-radius: 8px; border-color: #e2e8f0 !important;">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-muted small fw-semibold">HÔM NAY ĐÃ THU</div>
                        <div class="fs-4 fw-bold text-primary mt-1">{{ number_format($stats['today_amount']) }} đ</div>
                    </div>
                    <div class="rounded-circle p-2 bg-primary-subtle text-primary">
                        <i class="fa-solid fa-calendar-day fa-lg"></i>
                    </div>
                </div>
                <div class="small text-muted mt-2">Trong ngày: <strong>{{ number_format($stats['today_count']) }}</strong> thí sinh</div>
            </div>
        </div>

        <div class="col-6 col-md-3">
            <div class="card p-3 shadow-sm border h-100 bg-white" style="border-radius: 8px; border-color: #e2e8f0 !important;">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-muted small fw-semibold">CHUYỂN KHOẢN MB</div>
                        <div class="fs-4 fw-bold text-info mt-1">{{ number_format($stats['bank_count']) }}</div>
                    </div>
                    <div class="rounded-circle p-2 bg-info-subtle text-primary">
                        <i class="fa-solid fa-building-columns fa-lg"></i>
                    </div>
                </div>
                <div class="small text-muted mt-2">Tài khoản: <strong>8381668888</strong></div>
            </div>
        </div>

        <div class="col-6 col-md-3">
            <div class="card p-3 shadow-sm border h-100 bg-white" style="border-radius: 8px; border-color: #e2e8f0 !important;">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-muted small fw-semibold">THU TIỀN MẶT</div>
                        <div class="fs-4 fw-bold text-warning mt-1">{{ number_format($stats['cash_count']) }}</div>
                    </div>
                    <div class="rounded-circle p-2 bg-warning-subtle text-warning">
                        <i class="fa-solid fa-hand-holding-dollar fa-lg"></i>
                    </div>
                </div>
                <div class="small text-muted mt-2">Thu trực tiếp tại trường</div>
            </div>
        </div>
    </div>

    {{-- 3. THANH TÌM KIẾM & BỘ LỌC --}}
    <div class="card shadow-sm border bg-white mb-3 p-3" style="border-radius: 8px; border-color: #e2e8f0 !important;">
        <form method="GET" action="{{ route('tuyen-sinh.application-fees.index') }}" class="d-flex align-items-center gap-2 flex-wrap justify-content-between">
            <div class="d-flex align-items-center gap-2 flex-wrap flex-grow-1">
                {{-- Ô tìm kiếm --}}
                <div class="input-group input-group-sm" style="max-width: 260px;">
                    <span class="input-group-text bg-light text-muted border-end-0" style="border-color: #cbd5e1;"><i class="fa-solid fa-search"></i></span>
                    <input type="text" name="search" class="form-control border-start-0" placeholder="Tên, SĐT, Mã HS, Số BL..." value="{{ request('search') }}" style="border-color: #cbd5e1; font-size: 13px;">
                </div>

                {{-- Lọc Hình thức thanh toán --}}
                <div style="min-width: 140px;">
                    <select name="payment_method" class="form-select form-select-sm" style="border-color: #cbd5e1; font-size: 13px;">
                        <option value="">-- Tất cả hình thức --</option>
                        <option value="chuyen_khoan" {{ request('payment_method') === 'chuyen_khoan' ? 'selected' : '' }}>Chuyển khoản MB</option>
                        <option value="tien_mat" {{ request('payment_method') === 'tien_mat' ? 'selected' : '' }}>Tiền mặt</option>
                    </select>
                </div>

                {{-- Lọc theo Tư vấn viên --}}
                @if($isManager)
                <div style="min-width: 130px;">
                    <select name="assigned_user_id" class="form-select form-select-sm" style="border-color: #cbd5e1; font-size: 13px;">
                        <option value="">-- Tư vấn viên --</option>
                        @foreach($consultants as $con)
                        <option value="{{ $con->id }}" {{ request('assigned_user_id') == $con->id ? 'selected' : '' }}>{{ $con->username }}</option>
                        @endforeach
                    </select>
                </div>
                @endif

                {{-- Lọc theo Ngành --}}
                <div style="min-width: 140px;">
                    <select name="major_name" class="form-select form-select-sm" style="border-color: #cbd5e1; font-size: 13px;">
                        <option value="">-- Ngành học --</option>
                        @foreach($majors as $m)
                        <option value="{{ $m }}" {{ request('major_name') === $m ? 'selected' : '' }}>{{ $m }}</option>
                        @endforeach
                    </select>
                </div>

                <button type="submit" class="btn btn-primary btn-sm px-3 fw-bold" style="background:#0284c7; border:none; border-radius: 6px;">
                    <i class="fa-solid fa-filter me-1"></i> Lọc
                </button>
                <a href="{{ route('tuyen-sinh.application-fees.index') }}" class="btn btn-outline-secondary btn-sm px-2" title="Xóa bộ lọc" style="border-radius: 6px;">
                    <i class="fa-solid fa-rotate-left"></i>
                </a>
            </div>
        </form>
    </div>

    {{-- 4. BẢNG DANH SÁCH THÍ SINH ĐÃ NỘP LỆ PHÍ --}}
    <div class="card shadow-sm border bg-white mb-3" style="border-radius: 10px; border-color: #e2e8f0 !important; overflow: hidden;">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 text-nowrap" style="font-size: 13px;">
                <thead style="background: #f8fafc; border-bottom: 2px solid #e2e8f0; color: #475569; font-size: 12.5px; font-weight: 600;">
                    <tr>
                        <th class="text-center" style="width: 50px;">STT</th>
                        <th>Số Biên lai</th>
                        <th>Mã hồ sơ</th>
                        <th>Họ và tên thí sinh</th>
                        <th>Điện thoại</th>
                        <th>Ngành xét tuyển</th>
                        <th>Tư vấn viên</th>
                        <th class="text-center">Số tiền</th>
                        <th>Hình thức</th>
                        <th>Thời gian thu</th>
                        <th class="text-center">Trạng thái</th>
                        <th class="text-end pe-3">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($candidates as $index => $c)
                    @php
                        $stt = ($candidates->currentPage() - 1) * $candidates->perPage() + $index + 1;
                    @endphp
                    <tr>
                        <td class="text-center text-muted fw-semibold">{{ $stt }}</td>
                        <td>
                            @if($c->application_fee_receipt_no)
                                <a href="{{ route('tuyen-sinh.candidates.app-fee-receipt', $c->id) }}" target="_blank" class="fw-bold text-decoration-none" style="color: #0284c7;">
                                    <i class="fa-solid fa-receipt me-1"></i>{{ $c->application_fee_receipt_no }}
                                </a>
                            @else
                                <span class="text-muted">—</span>
                            @endif
                        </td>
                        <td>
                            <strong class="text-dark">{{ $c->candidate_code }}</strong>
                        </td>
                        <td>
                            <a href="{{ route('tuyen-sinh.candidates.show', $c->id) }}" class="fw-bold text-dark text-decoration-none">
                                {{ $c->full_name }}
                            </a>
                            <small class="text-muted d-block">{{ $c->high_school ?: $c->province }}</small>
                        </td>
                        <td>
                            <a href="tel:{{ $c->phone }}" class="text-dark text-decoration-none fw-bold">
                                {{ $c->phone }}
                            </a>
                        </td>
                        <td>
                            <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-2 py-1 fw-bold">{{ $c->major_name }}</span>
                        </td>
                        <td>
                            @if($c->assignedUser)
                                <span class="badge bg-info-subtle text-primary border border-info-subtle px-2 py-1 fw-bold" title="{{ $c->assignedUser->full_name ?: $c->assignedUser->username }}">
                                    <i class="fa-solid fa-headset me-1"></i>{{ $c->assignedUser->username }}
                                </span>
                            @else
                                <span class="badge bg-light text-muted border border-secondary-subtle px-2 py-1">
                                    Chưa chia
                                </span>
                            @endif
                        </td>
                        <td class="text-center">
                            <strong class="text-danger fw-bold">30.000 VNĐ</strong>
                        </td>
                        <td>
                            @if($c->application_fee_method === 'chuyen_khoan')
                                <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-2 py-1">
                                    <i class="fa-solid fa-building-columns me-1"></i>Chuyển khoản MB
                                </span>
                            @else
                                <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1">
                                    <i class="fa-solid fa-money-bill me-1"></i>Tiền mặt
                                </span>
                            @endif
                        </td>
                        <td>
                            @if($c->application_fee_paid_at)
                                <small class="text-dark fw-semibold">{{ $c->application_fee_paid_at->format('H:i d/m/Y') }}</small>
                            @else
                                <span class="text-muted small">—</span>
                            @endif
                        </td>
                        <td class="text-center">
                            <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1 fw-bold">
                                <i class="fa-solid fa-check me-1"></i>Đã thu 30k
                            </span>
                        </td>
                        <td class="text-end pe-3">
                            <div class="btn-group btn-group-sm">
                                <a href="{{ route('tuyen-sinh.candidates.app-fee-receipt', $c->id) }}" target="_blank" class="btn btn-sm btn-outline-success fw-bold py-0 px-2" title="In Biên lai Lệ phí xét tuyển (Mẫu 02-LPXT)">
                                    <i class="fa-solid fa-print me-1"></i> In BL 30k
                                </a>
                                <a href="{{ route('tuyen-sinh.candidates.show', $c->id) }}" class="btn btn-sm btn-outline-secondary py-0 px-2" title="Xem chi tiết hồ sơ">
                                    <i class="fa-regular fa-eye"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="12" class="text-center text-muted py-5">
                            <i class="fa-solid fa-receipt fa-2x text-muted mb-2"></i>
                            <p class="mb-0">Chưa có thí sinh nào được xác nhận nộp lệ phí xét tuyển theo điều kiện lọc.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Phân trang --}}
        <div class="p-3 bg-light border-top d-flex justify-content-between align-items-center flex-wrap gap-2">
            <span class="text-muted small">
                Hiển thị <strong>{{ $candidates->firstItem() ?: 0 }}</strong> - <strong>{{ $candidates->lastItem() ?: 0 }}</strong> / <strong>{{ number_format($candidates->total()) }}</strong> hồ sơ đã nộp lệ phí
            </span>
            <div>
                {{ $candidates->links('pagination::bootstrap-5') }}
            </div>
        </div>
    </div>
</div>
@endsection
