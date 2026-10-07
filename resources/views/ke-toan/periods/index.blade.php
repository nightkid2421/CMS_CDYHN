@extends('layouts.admin')

@section('title', 'Kỳ kế toán & Khóa sổ')
@section('page-title', 'Phòng Kế hoạch Tài chính — Kỳ kế toán & Khóa sổ')
@section('breadcrumb')
    <a href="{{ route('dashboard') }}" class="text-decoration-none text-muted">Dashboard</a> / <a href="{{ route('ke-toan.index') }}" class="text-decoration-none text-muted">Phòng Kế hoạch Tài chính</a> / <span class="text-dark fw-semibold">Kỳ kế toán & Khóa sổ</span>
@endsection

@section('content')
<div class="container-fluid px-0">
    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
        <div>
            <h3 class="fw-bold mb-1 text-dark" style="font-size: 22px;">
                <i class="fa-solid fa-lock text-primary me-2"></i>Quản Lý Kỳ Kế Toán & Khóa Sổ Chứng Từ
            </h3>
            <p class="text-muted small mb-0">
                Kiểm soát kỳ kế toán đóng/mở. Khi đã khóa sổ, toàn bộ chứng từ trong kỳ sẽ bị đóng băng không thể sửa hoặc hủy.
            </p>
        </div>
        <div class="d-flex gap-2">
            <button type="button" class="btn btn-primary btn-sm px-3 fw-bold shadow-sm" style="background:#0284c7; border:none; height: 36px;" data-bs-toggle="modal" data-bs-target="#createPeriodModal">
                <i class="fa-solid fa-plus me-1.5"></i> + Tạo kỳ kế toán mới
            </button>
        </div>
    </div>

    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="fa-solid fa-circle-check me-2"></i> {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    @if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="fa-solid fa-triangle-exclamation me-2"></i> {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    <div class="card shadow-sm border bg-white mb-4" style="border-radius: 10px;">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 text-nowrap" style="font-size: 13px;">
                <thead style="background: #f8fafc; border-bottom: 2px solid #e2e8f0;">
                    <tr>
                        <th class="text-center" style="width: 45px;">STT</th>
                        <th>Mã kỳ</th>
                        <th>Tên kỳ kế toán</th>
                        <th>Loại kỳ</th>
                        <th>Từ ngày</th>
                        <th>Đến ngày</th>
                        <th class="text-center">Trạng thái</th>
                        <th>Thông tin khóa / Mở</th>
                        <th class="text-center">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($periods as $p)
                    <tr>
                        <td class="text-center text-muted">{{ $loop->iteration }}</td>
                        <td><strong class="text-primary">{{ $p->code }}</strong></td>
                        <td><strong class="text-dark">{{ $p->name }}</strong></td>
                        <td>
                            <span class="badge bg-light text-dark border">
                                {{ match($p->period_type) { 'month' => 'Tháng', 'quarter' => 'Quý', 'semester' => 'Học kỳ', 'year' => 'Năm', default => $p->period_type } }}
                            </span>
                        </td>
                        <td>{{ $p->start_date ? $p->start_date->format('d/m/Y') : '—' }}</td>
                        <td>{{ $p->end_date ? $p->end_date->format('d/m/Y') : '—' }}</td>
                        <td class="text-center">
                            @if($p->status === 'open')
                                <span class="badge bg-success-subtle text-success border border-success-subtle">
                                    <i class="fa-solid fa-lock-open me-1"></i> Đang mở
                                </span>
                            @else
                                <span class="badge bg-danger-subtle text-danger border border-danger-subtle">
                                    <i class="fa-solid fa-lock me-1"></i> Đã khóa sổ
                                </span>
                            @endif
                        </td>
                        <td>
                            @if($p->status === 'closed')
                                <small class="text-danger d-block">
                                    Khóa bởi: {{ $p->closedUser ? $p->closedUser->full_name : 'KTT' }} ({{ $p->closed_at ? $p->closed_at->format('d/m/Y H:i') : '' }})
                                </small>
                            @elseif($p->reopened_at)
                                <small class="text-warning d-block">
                                    Mở lại lúc: {{ $p->reopened_at->format('d/m/Y H:i') }} ({{ $p->reopen_reason }})
                                </small>
                            @else
                                <small class="text-muted">—</small>
                            @endif
                        </td>
                        <td class="text-center">
                            @if(auth()->user() && auth()->user()->isChiefAccountant())
                                @if($p->status === 'open')
                                    <form method="POST" action="{{ route('ke-toan.periods.toggle-lock', $p->id) }}" class="d-inline" onsubmit="return confirm('Bạn có chắc muốn KHÓA SỔ kỳ kế toán này? Sau khi khóa, không ai có thể sửa hoặc hủy phiếu thu.')">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-outline-danger py-1 px-2" style="font-size: 12px;">
                                            <i class="fa-solid fa-lock me-1"></i> Khóa sổ
                                        </button>
                                    </form>
                                @else
                                    <button type="button" class="btn btn-sm btn-outline-warning py-1 px-2" style="font-size: 12px;" data-bs-toggle="modal" data-bs-target="#reopenModal{{ $p->id }}">
                                        <i class="fa-solid fa-lock-open me-1"></i> Mở lại sổ
                                    </button>

                                    {{-- Modal mở lại sổ --}}
                                    <div class="modal fade" id="reopenModal{{ $p->id }}" tabindex="-1" aria-hidden="true">
                                        <div class="modal-dialog">
                                            <div class="modal-content text-start">
                                                <form method="POST" action="{{ route('ke-toan.periods.toggle-lock', $p->id) }}">
                                                    @csrf
                                                    <div class="modal-header">
                                                        <h6 class="modal-title fw-bold text-warning"><i class="fa-solid fa-triangle-exclamation me-1"></i> Mở Lại Kỳ Kế Toán Đã Khóa</h6>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <p>Bạn đang yêu cầu mở lại kỳ kế toán <strong>{{ $p->name }}</strong>.</p>
                                                        <div class="mb-3">
                                                            <label class="form-label fw-bold small">Lý do mở lại sổ: <span class="text-danger">*</span></label>
                                                            <textarea name="reopen_reason" class="form-control form-control-sm" rows="3" placeholder="Nhập chi tiết lý do mở lại sổ..." required minlength="5"></textarea>
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Đóng</button>
                                                        <button type="submit" class="btn btn-warning btn-sm fw-bold">Xác nhận Mở lại</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                            @else
                                <span class="text-muted small">Chỉ xem</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" class="text-center py-4 text-muted">Chưa có kỳ kế toán nào được thiết lập.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($periods->hasPages())
        <div class="card-footer bg-white py-2 border-top d-flex justify-content-end">
            {{ $periods->links('pagination::bootstrap-5') }}
        </div>
        @endif
    </div>
</div>

{{-- Modal Tạo kỳ mới --}}
<div class="modal fade" id="createPeriodModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('ke-toan.periods.store') }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h6 class="modal-title fw-bold text-dark">
                        <i class="fa-solid fa-calendar-plus text-primary me-2"></i> Tạo Kỳ Kế Toán Mới
                    </h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-bold small">Mã kỳ kế toán: <span class="text-danger">*</span></label>
                            <input type="text" name="code" class="form-control form-control-sm" placeholder="VD: 2026-09" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold small">Loại kỳ: <span class="text-danger">*</span></label>
                            <select name="period_type" class="form-select form-select-sm" required>
                                <option value="month">Theo Tháng</option>
                                <option value="quarter">Theo Quý</option>
                                <option value="semester">Theo Học kỳ</option>
                                <option value="year">Theo Năm</option>
                            </select>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold small">Tên kỳ kế toán: <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control form-control-sm" placeholder="VD: Kỳ kế toán Tháng 09/2026" required>
                    </div>
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-bold small">Từ ngày: <span class="text-danger">*</span></label>
                            <input type="date" name="start_date" class="form-control form-control-sm" value="{{ date('Y-m-01') }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold small">Đến ngày: <span class="text-danger">*</span></label>
                            <input type="date" name="end_date" class="form-control form-control-sm" value="{{ date('Y-m-t') }}" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold small">Ghi chú</label>
                        <textarea name="notes" class="form-control form-control-sm" rows="2" placeholder="Ghi chú về kỳ kế toán..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Đóng</button>
                    <button type="submit" class="btn btn-primary btn-sm fw-bold" style="background:#0284c7; border:none;">
                        <i class="fa-solid fa-save me-1"></i> Tạo kỳ kế toán
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
