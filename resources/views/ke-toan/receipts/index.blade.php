@extends('layouts.admin')

@section('title', 'Sổ Phiếu thu tiền')
@section('page-title', 'Kế toán — Sổ Phiếu thu tiền')
@section('breadcrumb')
    <a href="{{ route('dashboard') }}" class="text-decoration-none text-muted">Dashboard</a> / <span class="text-muted">Kế toán - Tài chính</span> / <span class="text-dark fw-semibold">Sổ Phiếu thu tiền</span>
@endsection

@section('content')
<div class="container-fluid px-0">
    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
        <div>
            <h3 class="fw-bold mb-1 text-dark" style="font-size: 22px;">Sổ Phiếu Thu Tiền Toàn Trường</h3>
            <p class="text-muted small mb-0">Quản lý toàn bộ biên lai, phiếu thu học phí và các khoản thu tài chính</p>
        </div>
    </div>

    {{-- 4 Thẻ KPI --}}
    <div class="row g-3 mb-3">
        <div class="col-6 col-md-3">
            <div class="card p-3 shadow-sm border h-100 bg-white" style="border-radius: 8px;">
                <div class="text-muted small fw-semibold">TỔNG PHIẾU THU ĐÃ LẬP</div>
                <div class="fs-4 fw-bold text-primary mt-1">{{ number_format($stats['total_receipts']) }}</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card p-3 shadow-sm border h-100 bg-white" style="border-radius: 8px;">
                <div class="text-muted small fw-semibold">TỔNG TIỀN ĐÃ THU</div>
                <div class="fs-4 fw-bold text-success mt-1">{{ number_format($stats['total_amount']) }} đ</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card p-3 shadow-sm border h-100 bg-white" style="border-radius: 8px;">
                <div class="text-muted small fw-semibold">THU CHUYỂN KHOẢN (MB)</div>
                <div class="fs-4 fw-bold text-indigo mt-1" style="color:#4f46e5 !important;">{{ number_format($stats['bank_amount']) }} đ</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card p-3 shadow-sm border h-100 bg-white" style="border-radius: 8px;">
                <div class="text-muted small fw-semibold">THU TIỀN MẶT</div>
                <div class="fs-4 fw-bold text-dark mt-1">{{ number_format($stats['cash_amount']) }} đ</div>
            </div>
        </div>
    </div>

    {{-- Bộ lọc --}}
    <div class="card p-3 shadow-sm border bg-white mb-3" style="border-radius: 10px;">
        <form method="GET" action="{{ route('ke-toan.receipts.index') }}" class="row g-2 align-items-center">
            <div class="col-md-3">
                <input type="text" name="search" class="form-control form-control-sm" placeholder="Tìm số phiếu, người nộp, SĐT..." value="{{ request('search') }}">
            </div>
            <div class="col-md-2">
                <select name="payment_method" class="form-select form-select-sm">
                    <option value="">-- Hình thức thu --</option>
                    <option value="chuyen_khoan" {{ request('payment_method') === 'chuyen_khoan' ? 'selected' : '' }}>Chuyển khoản</option>
                    <option value="tien_mat" {{ request('payment_method') === 'tien_mat' ? 'selected' : '' }}>Tiền mặt</option>
                </select>
            </div>
            <div class="col-md-2">
                <input type="date" name="from_date" class="form-control form-control-sm" value="{{ request('from_date') }}" title="Từ ngày">
            </div>
            <div class="col-md-2">
                <input type="date" name="to_date" class="form-control form-control-sm" value="{{ request('to_date') }}" title="Đến ngày">
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-primary btn-sm px-3 fw-bold flex-grow-1" style="background:#0284c7; border:none;">
                    <i class="fa-solid fa-filter me-1"></i> Lọc
                </button>
                <a href="{{ route('ke-toan.receipts.index') }}" class="btn btn-outline-secondary btn-sm px-2">
                    <i class="fa-solid fa-rotate-left"></i>
                </a>
            </div>
        </form>
    </div>

    {{-- Bảng phiếu thu --}}
    <div class="card shadow-sm border bg-white mb-4" style="border-radius: 10px;">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 text-nowrap" style="font-size: 13px;">
                <thead style="background: #f8fafc; border-bottom: 2px solid #e2e8f0;">
                    <tr>
                        <th class="text-center" style="width: 45px;">STT</th>
                        <th>Số phiếu thu</th>
                        <th>Thời gian</th>
                        <th>Người nộp tiền</th>
                        <th>Nội dung thu</th>
                        <th class="text-end">Số tiền thu</th>
                        <th class="text-center">Hình thức</th>
                        <th>Người lập phiếu</th>
                        <th class="text-center">Trạng thái</th>
                        <th class="text-center" style="width: 140px;">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($receipts as $r)
                    <tr>
                        <td class="text-center text-muted">{{ $loop->iteration }}</td>
                        <td><strong class="text-primary">{{ $r->receipt_number }}</strong></td>
                        <td class="text-muted">{{ $r->collected_at ? $r->collected_at->format('H:i d/m/Y') : '—' }}</td>
                        <td>
                            <div class="fw-bold text-dark">{{ $r->payer_name }}</div>
                            @if($r->student)
                            <small class="text-muted d-block">MSSV: {{ $r->student->student_code }}</small>
                            <small class="text-secondary" style="font-size: 11px;"><i class="fa-solid fa-location-dot text-danger me-1"></i>{{ $r->student->formatted_address }}</small>
                            @endif
                        </td>
                        <td>{{ \Illuminate\Support\Str::limit($r->content, 35) }}</td>
                        <td class="text-end fw-bold text-success fs-6">{{ number_format($r->amount) }} đ</td>
                        <td class="text-center">
                            <span class="badge bg-light text-dark border">
                                {{ $r->payment_method === 'chuyen_khoan' ? 'Chuyển khoản' : 'Tiền mặt' }}
                            </span>
                        </td>
                        <td><small>{{ $r->collector ? ($r->collector->full_name ?: $r->collector->username) : 'Kế toán' }}</small></td>
                        <td class="text-center">
                            @if($r->status === 'da_thu')
                                <span class="badge bg-success-subtle text-success border border-success-subtle">✓ Đã thu</span>
                            @else
                                <span class="badge bg-danger-subtle text-danger border border-danger-subtle">Đã hủy</span>
                            @endif
                        </td>
                        <td class="text-center">
                            <div class="d-flex align-items-center justify-content-center gap-1">
                                <a href="{{ route('ke-toan.receipts.print', $r->id) }}" class="btn btn-sm btn-outline-primary px-2 py-1" style="font-size: 12px;" target="_blank" title="In phiếu thu">
                                    <i class="fa-solid fa-print me-1"></i> In
                                </a>
                                @if(auth()->user() && auth()->user()->isChiefAccountant() && $r->status === 'da_thu')
                                <a href="{{ route('ke-toan.receipts.edit', $r->id) }}" class="btn btn-sm btn-outline-warning px-2 py-1" style="font-size: 12px;" title="Kế toán trưởng chỉnh sửa">
                                    <i class="fa-solid fa-pen"></i>
                                </a>
                                <button type="button" class="btn btn-sm btn-outline-danger px-2 py-1" style="font-size: 12px;" data-bs-toggle="modal" data-bs-target="#cancelModal{{ $r->id }}" title="Kế toán trưởng hủy phiếu">
                                    <i class="fa-solid fa-ban"></i>
                                </button>
                                @endif
                            </div>

                            {{-- Modal hủy phiếu (Chỉ Kế toán trưởng) --}}
                            @if(auth()->user() && auth()->user()->isChiefAccountant() && $r->status === 'da_thu')
                            <div class="modal fade" id="cancelModal{{ $r->id }}" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog">
                                    <div class="modal-content text-start">
                                        <form method="POST" action="{{ route('ke-toan.receipts.cancel', $r->id) }}">
                                            @csrf
                                            <div class="modal-header">
                                                <h6 class="modal-title fw-bold text-danger"><i class="fa-solid fa-triangle-exclamation me-1"></i> Xác nhận Hủy Phiếu Thu (Quyền KTT)</h6>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">
                                                <p>Bạn có chắc chắn muốn hủy phiếu thu <strong>{{ $r->receipt_number }}</strong> số tiền <strong>{{ number_format($r->amount) }} đ</strong> của <strong>{{ $r->payer_name }}</strong>?</p>
                                                <div class="alert alert-warning py-2 small">
                                                    Hành động này sẽ hoàn trả công nợ sinh viên và ghi nhật ký <code>AuditLog</code>.
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label fw-bold small">Lý do hủy phiếu thu: <span class="text-danger">*</span></label>
                                                    <textarea name="cancel_reason" class="form-control form-control-sm" rows="3" placeholder="Nhập lý do hủy phiếu..." required minlength="5"></textarea>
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
                        <td colspan="10" class="text-center py-4 text-muted">Chưa có phiếu thu nào.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($receipts->hasPages())
        <div class="card-footer bg-white py-2 border-top d-flex justify-content-end">
            {{ $receipts->links('pagination::bootstrap-5') }}
        </div>
        @endif
    </div>
</div>
@endsection
