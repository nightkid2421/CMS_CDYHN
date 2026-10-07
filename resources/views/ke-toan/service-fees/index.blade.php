@extends('layouts.admin')

@section('title', 'Thu dịch vụ HSSV & Đào tạo')
@section('page-title', 'Phòng Kế hoạch Tài chính — Thu dịch vụ phát sinh')
@section('breadcrumb')
    <a href="{{ route('dashboard') }}" class="text-decoration-none text-muted">Dashboard</a> / <a href="{{ route('ke-toan.index') }}" class="text-decoration-none text-muted">Phòng Kế hoạch Tài chính</a> / <span class="text-dark fw-semibold">Thu dịch vụ HSSV & Đào tạo</span>
@endsection

@section('content')
<div class="container-fluid px-0">
    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
        <div>
            <h3 class="fw-bold mb-1 text-dark" style="font-size: 22px;">
                <i class="fa-solid fa-tags text-primary me-2"></i>Thu Dịch Vụ Phát Sinh (HSSV & Đào Tạo)
            </h3>
            <p class="text-muted small mb-0">
                Tiếp nhận yêu cầu từ Phòng HSSV (Làm lại thẻ SV, Mua áo đồng phục) và Phòng Đào tạo (Cấp lại văn bằng, chứng chỉ, bảng điểm)
            </p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('ke-toan.service-fees.create') }}" class="btn btn-primary btn-sm px-3 fw-bold shadow-sm" style="background:#0284c7; border:none; height: 36px; display:inline-flex; align-items:center;">
                <i class="fa-solid fa-plus me-1.5"></i> + Lập phiếu thu dịch vụ
            </a>
        </div>
    </div>

    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="fa-solid fa-circle-check me-2"></i> {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    {{-- 4 Thẻ KPI --}}
    <div class="row g-3 mb-3">
        <div class="col-6 col-md-3">
            <div class="card p-3 shadow-sm border h-100 bg-white" style="border-radius: 8px;">
                <div class="text-muted small fw-semibold">LƯỢT THU DỊCH VỤ</div>
                <div class="fs-4 fw-bold text-primary mt-1">{{ number_format($stats['total_count']) }} lượt</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card p-3 shadow-sm border h-100 bg-white" style="border-radius: 8px;">
                <div class="text-muted small fw-semibold">TỔNG DOANH THU</div>
                <div class="fs-4 fw-bold text-success mt-1">{{ number_format($stats['total_amount']) }} đ</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card p-3 shadow-sm border h-100 bg-white" style="border-radius: 8px;">
                <div class="text-muted small fw-semibold">THU TỪ PHÒNG HSSV</div>
                <div class="fs-4 fw-bold text-info mt-1">{{ number_format($stats['hssv_amount']) }} đ</div>
                <small class="text-muted">Thẻ SV, áo đồng phục, balo...</small>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card p-3 shadow-sm border h-100 bg-white" style="border-radius: 8px;">
                <div class="text-muted small fw-semibold">THU TỪ PHÒNG ĐÀO TẠO</div>
                <div class="fs-4 fw-bold text-warning mt-1" style="color:#d97706 !important;">{{ number_format($stats['daotao_amount']) }} đ</div>
                <small class="text-muted">Bằng tốt nghiệp, bảng điểm, chứng chỉ...</small>
            </div>
        </div>
    </div>

    {{-- Bộ lọc --}}
    <div class="card p-3 shadow-sm border bg-white mb-3" style="border-radius: 10px;">
        <form method="GET" action="{{ route('ke-toan.service-fees.index') }}" class="row g-2 align-items-center">
            <div class="col-md-3">
                <input type="text" name="search" class="form-control form-control-sm" placeholder="Tìm số phiếu, MSSV, tên SV..." value="{{ request('search') }}">
            </div>
            <div class="col-md-3">
                <select name="source_department" class="form-select form-select-sm">
                    <option value="">-- Đơn vị gửi yêu cầu --</option>
                    <option value="HSSV" {{ request('source_department') === 'HSSV' ? 'selected' : '' }}>Phòng HSSV (Thẻ SV, Đồng phục)</option>
                    <option value="DAO_TAO" {{ request('source_department') === 'DAO_TAO' ? 'selected' : '' }}>Phòng Đào tạo (Bằng, Chứng chỉ)</option>
                </select>
            </div>
            <div class="col-md-2">
                <select name="service_type" class="form-select form-select-sm">
                    <option value="">-- Loại dịch vụ --</option>
                    <option value="the_sinh_vien" {{ request('service_type') === 'the_sinh_vien' ? 'selected' : '' }}>Làm lại thẻ SV</option>
                    <option value="dong_phuc" {{ request('service_type') === 'dong_phuc' ? 'selected' : '' }}>Áo đồng phục bổ sung</option>
                    <option value="van_bang" {{ request('service_type') === 'van_bang' ? 'selected' : '' }}>Cấp lại văn bằng</option>
                    <option value="chung_chi" {{ request('service_type') === 'chung_chi' ? 'selected' : '' }}>Cấp lại chứng chỉ</option>
                    <option value="bang_diem" {{ request('service_type') === 'bang_diem' ? 'selected' : '' }}>Cấp lại bảng điểm</option>
                    <option value="khac" {{ request('service_type') === 'khac' ? 'selected' : '' }}>Khác</option>
                </select>
            </div>
            <div class="col-md-2">
                <select name="status" class="form-select form-select-sm">
                    <option value="">-- Trạng thái --</option>
                    <option value="da_thu" {{ request('status') === 'da_thu' ? 'selected' : '' }}>Đã thu tiền</option>
                    <option value="da_huy" {{ request('status') === 'da_huy' ? 'selected' : '' }}>Đã hủy</option>
                </select>
            </div>
            <div class="col-md-2 d-flex gap-2">
                <button type="submit" class="btn btn-primary btn-sm px-3 fw-bold flex-grow-1" style="background:#0284c7; border:none;">
                    <i class="fa-solid fa-filter me-1"></i> Lọc
                </button>
                <a href="{{ route('ke-toan.service-fees.index') }}" class="btn btn-outline-secondary btn-sm px-2">
                    <i class="fa-solid fa-rotate-left"></i>
                </a>
            </div>
        </form>
    </div>

    {{-- Bảng dịch vụ --}}
    <div class="card shadow-sm border bg-white mb-4" style="border-radius: 10px;">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 text-nowrap" style="font-size: 13px;">
                <thead style="background: #f8fafc; border-bottom: 2px solid #e2e8f0;">
                    <tr>
                        <th class="text-center" style="width: 45px;">STT</th>
                        <th>Số phiếu</th>
                        <th>Sinh viên & Địa chỉ (2 cấp)</th>
                        <th>Lớp học</th>
                        <th>Khoản dịch vụ</th>
                        <th class="text-center">Số lượng</th>
                        <th class="text-end">Đơn giá</th>
                        <th class="text-end">Thành tiền</th>
                        <th class="text-center">Đơn vị gửi</th>
                        <th class="text-center">Hình thức</th>
                        <th class="text-center">Trạng thái</th>
                        <th class="text-center">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($fees as $f)
                    @php $st = $f->student; @endphp
                    <tr>
                        <td class="text-center text-muted">{{ $loop->iteration }}</td>
                        <td><strong class="text-primary">{{ $f->receipt_number }}</strong></td>
                        <td>
                            <strong class="text-dark">{{ $st ? $st->full_name : '—' }}</strong>
                            <small class="text-muted d-block">MSSV: {{ $st ? $st->student_code : '—' }}</small>
                            <small class="text-secondary" style="font-size: 11px;">
                                <i class="fa-solid fa-location-dot text-danger me-1"></i>{{ $st ? $st->formatted_address : '—' }}
                            </small>
                        </td>
                        <td><span class="badge bg-light text-dark border">{{ $f->studentClass ? $f->studentClass->name : ($st && $st->studentClass ? $st->studentClass->name : '—') }}</span></td>
                        <td>
                            <div class="fw-bold text-dark">{{ $f->service_name }}</div>
                            <small class="text-muted">{{ $f->collected_at ? $f->collected_at->format('H:i d/m/Y') : '' }}</small>
                        </td>
                        <td class="text-center fw-bold">{{ $f->quantity }}</td>
                        <td class="text-end">{{ number_format($f->amount) }} đ</td>
                        <td class="text-end fw-bold text-success fs-6">{{ number_format($f->total_amount) }} đ</td>
                        <td class="text-center">
                            @if($f->source_department === 'HSSV')
                                <span class="badge bg-info-subtle text-info border">Phòng HSSV</span>
                            @else
                                <span class="badge bg-warning-subtle text-dark border">Phòng Đào tạo</span>
                            @endif
                        </td>
                        <td class="text-center">
                            <span class="badge bg-light text-dark border">
                                {{ $f->payment_method === 'chuyen_khoan' ? 'Chuyển khoản' : 'Tiền mặt' }}
                            </span>
                        </td>
                        <td class="text-center">
                            @if($f->status === 'da_thu')
                                <span class="badge bg-success-subtle text-success border border-success-subtle">✓ Đã thu</span>
                            @else
                                <span class="badge bg-danger-subtle text-danger border border-danger-subtle">Đã hủy</span>
                            @endif
                        </td>
                        <td class="text-center">
                            <div class="d-flex align-items-center justify-content-center gap-1">
                                <a href="{{ route('ke-toan.service-fees.print', $f->id) }}" target="_blank" class="btn btn-sm btn-outline-primary px-2 py-1" style="font-size: 12px;" title="In phiếu">
                                    <i class="fa-solid fa-print me-1"></i> In
                                </a>
                                @if(auth()->user() && auth()->user()->isChiefAccountant() && $f->status === 'da_thu')
                                <button type="button" class="btn btn-sm btn-outline-danger px-2 py-1" style="font-size: 12px;" data-bs-toggle="modal" data-bs-target="#cancelModal{{ $f->id }}" title="Hủy phiếu">
                                    <i class="fa-solid fa-ban"></i>
                                </button>
                                @endif
                            </div>

                            @if(auth()->user() && auth()->user()->isChiefAccountant() && $f->status === 'da_thu')
                            <div class="modal fade" id="cancelModal{{ $f->id }}" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog">
                                    <div class="modal-content text-start">
                                        <form method="POST" action="{{ route('ke-toan.service-fees.cancel', $f->id) }}">
                                            @csrf
                                            <div class="modal-header">
                                                <h6 class="modal-title fw-bold text-danger"><i class="fa-solid fa-triangle-exclamation me-1"></i> Xác nhận Hủy Phiếu Dịch Vụ</h6>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">
                                                <p>Bạn có chắc muốn hủy phiếu thu <strong>{{ $f->receipt_number }}</strong> số tiền <strong>{{ number_format($f->total_amount) }} đ</strong>?</p>
                                                <div class="mb-3">
                                                    <label class="form-label fw-bold small">Lý do hủy: <span class="text-danger">*</span></label>
                                                    <textarea name="cancel_reason" class="form-control form-control-sm" rows="3" placeholder="Nhập lý do hủy..." required minlength="5"></textarea>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Đóng</button>
                                                <button type="submit" class="btn btn-danger btn-sm fw-bold">Xác nhận Hủy</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="12" class="text-center py-4 text-muted">Chưa có khoản thu dịch vụ nào.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($fees->hasPages())
        <div class="card-footer bg-white py-2 border-top d-flex justify-content-end">
            {{ $fees->links('pagination::bootstrap-5') }}
        </div>
        @endif
    </div>
</div>
@endsection
