@extends('layouts.admin')

@section('title', 'Đối soát ngân hàng VietQR')
@section('page-title', 'Phòng Kế hoạch Tài chính — Đối soát ngân hàng')
@section('breadcrumb')
    <a href="{{ route('dashboard') }}" class="text-decoration-none text-muted">Dashboard</a> / <a href="{{ route('ke-toan.index') }}" class="text-decoration-none text-muted">Phòng Kế hoạch Tài chính</a> / <span class="text-dark fw-semibold">Đối soát ngân hàng</span>
@endsection

@section('content')
<div class="container-fluid px-0">
    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
        <div>
            <h3 class="fw-bold mb-1 text-dark" style="font-size: 22px;">
                <i class="fa-solid fa-building-columns text-primary me-2"></i>Đối Soát Sao Kê Ngân Hàng MB Bank (VietQR)
            </h3>
            <p class="text-muted small mb-0">
                Tự động nhận diện và gạch nợ học phí theo cú pháp chuẩn: <code>Hocphi_mã SV_tên SV_ngày sinh_Ngành</code>
            </p>
        </div>
        <div class="d-flex gap-2">
            <button type="button" class="btn btn-primary btn-sm px-3 fw-bold shadow-sm" style="background:#0284c7; border:none; height: 36px;" data-bs-toggle="modal" data-bs-target="#importModal">
                <i class="fa-solid fa-file-import me-1.5"></i> Import file sao kê MB Bank (.xlsx)
            </button>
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
                <div class="text-muted small fw-semibold">TỔNG GIAO DỊCH</div>
                <div class="fs-4 fw-bold text-primary mt-1">{{ number_format($stats['total_count']) }} GD</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card p-3 shadow-sm border h-100 bg-white" style="border-radius: 8px;">
                <div class="text-muted small fw-semibold">TỔNG TIỀN SAO KÊ</div>
                <div class="fs-4 fw-bold text-dark mt-1">{{ number_format($stats['total_amount']) }} đ</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card p-3 shadow-sm border h-100 bg-white" style="border-radius: 8px;">
                <div class="text-muted small fw-semibold">ĐÃ KHỚP TỰ ĐỘNG</div>
                <div class="fs-4 fw-bold text-success mt-1">{{ number_format($stats['matched_count']) }} GD</div>
                <small class="text-muted">{{ number_format($stats['matched_amount']) }} đ đã gạch nợ</small>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card p-3 shadow-sm border h-100 bg-white" style="border-radius: 8px;">
                <div class="text-muted small fw-semibold">CHỜ XỬ LÝ / LỆCH CÚ PHÁP</div>
                <div class="fs-4 fw-bold text-warning mt-1" style="color:#d97706 !important;">{{ number_format($stats['pending_count']) }} GD</div>
                <small class="text-muted">{{ number_format($stats['pending_amount']) }} đ cần khớp tay</small>
            </div>
        </div>
    </div>

    {{-- Bộ lọc --}}
    <div class="card p-3 shadow-sm border bg-white mb-3" style="border-radius: 10px;">
        <form method="GET" action="{{ route('ke-toan.reconciliation.index') }}" class="row g-2 align-items-center">
            <div class="col-md-4">
                <input type="text" name="search" class="form-control form-control-sm" placeholder="Tìm mã GD, nội dung chuyển khoản, MSSV, họ tên..." value="{{ request('search') }}">
            </div>
            <div class="col-md-3">
                <select name="status" class="form-select form-select-sm">
                    <option value="">-- Trạng thái đối soát --</option>
                    <option value="matched" {{ request('status') === 'matched' ? 'selected' : '' }}>✓ Đã khớp & gạch nợ</option>
                    <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Chờ khớp thủ công</option>
                </select>
            </div>
            <div class="col-md-3">
                <select name="matched_type" class="form-select form-select-sm">
                    <option value="">-- Loại học phí --</option>
                    <option value="hoc_phi" {{ request('matched_type') === 'hoc_phi' ? 'selected' : '' }}>Học phí kỳ chính khóa</option>
                    <option value="unmatched" {{ request('matched_type') === 'unmatched' ? 'selected' : '' }}>Chưa xác định</option>
                </select>
            </div>
            <div class="col-md-2 d-flex gap-2">
                <button type="submit" class="btn btn-primary btn-sm px-3 fw-bold flex-grow-1" style="background:#0284c7; border:none;">
                    <i class="fa-solid fa-filter me-1"></i> Lọc
                </button>
                <a href="{{ route('ke-toan.reconciliation.index') }}" class="btn btn-outline-secondary btn-sm px-2">
                    <i class="fa-solid fa-rotate-left"></i>
                </a>
            </div>
        </form>
    </div>

    {{-- Bảng đối soát --}}
    <div class="card shadow-sm border bg-white mb-4" style="border-radius: 10px;">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 text-nowrap" style="font-size: 13px;">
                <thead style="background: #f8fafc; border-bottom: 2px solid #e2e8f0;">
                    <tr>
                        <th class="text-center" style="width: 45px;">STT</th>
                        <th>Mã GD / Thời gian</th>
                        <th class="text-end">Số tiền GD</th>
                        <th>Nội dung chuyển khoản (Gốc)</th>
                        <th>Sinh viên nhận diện</th>
                        <th>Số phiếu thu</th>
                        <th class="text-center">Trạng thái</th>
                        <th class="text-center">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($transactions as $tx)
                    @php $st = $tx->student; @endphp
                    <tr>
                        <td class="text-center text-muted">{{ $loop->iteration }}</td>
                        <td>
                            <strong class="text-primary">{{ $tx->transaction_code }}</strong>
                            <small class="text-muted d-block">{{ $tx->transaction_date ? $tx->transaction_date->format('H:i d/m/Y') : '—' }}</small>
                        </td>
                        <td class="text-end fw-bold text-success fs-6">{{ number_format($tx->amount) }} đ</td>
                        <td>
                            <span class="d-inline-block text-truncate" style="max-width: 320px;" title="{{ $tx->description }}">
                                {{ $tx->description }}
                            </span>
                        </td>
                        <td>
                            @if($st)
                                <div class="fw-bold text-dark">{{ $st->full_name }}</div>
                                <small class="text-muted">MSSV: {{ $st->student_code }} - Lớp: {{ $st->studentClass?->name }}</small>
                            @else
                                <span class="badge bg-warning-subtle text-dark border">Chưa nhận diện được</span>
                            @endif
                        </td>
                        <td>
                            @if($tx->receipt)
                                <a href="{{ route('ke-toan.receipts.print', $tx->receipt->id) }}" target="_blank" class="fw-bold text-info">
                                    {{ $tx->receipt->receipt_number }}
                                </a>
                            @else
                                <span class="text-muted">—</span>
                            @endif
                        </td>
                        <td class="text-center">
                            @if($tx->status === 'matched')
                                <span class="badge bg-success-subtle text-success border border-success-subtle">✓ Đã khớp</span>
                            @else
                                <span class="badge bg-warning-subtle text-dark border border-warning-subtle">Chờ khớp</span>
                            @endif
                        </td>
                        <td class="text-center">
                            @if($tx->status === 'pending')
                            <button type="button" class="btn btn-sm btn-outline-primary py-1 px-2 fw-bold" style="font-size: 12px;" data-bs-toggle="modal" data-bs-target="#matchModal{{ $tx->id }}">
                                <i class="fa-solid fa-link me-1"></i> Khớp tay
                            </button>

                            {{-- Modal khớp tay --}}
                            <div class="modal fade" id="matchModal{{ $tx->id }}" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog">
                                    <div class="modal-content text-start">
                                        <form method="POST" action="{{ route('ke-toan.reconciliation.manual-match', $tx->id) }}">
                                            @csrf
                                            <div class="modal-header">
                                                <h6 class="modal-title fw-bold text-primary">Khớp Thủ Công Giao Dịch MB Bank</h6>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">
                                                <div class="alert alert-light border small">
                                                    <strong>Nội dung GD:</strong> {{ $tx->description }}<br>
                                                    <strong>Số tiền:</strong> <span class="text-success fw-bold">{{ number_format($tx->amount) }} đ</span>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label fw-bold small">Chọn ID Sinh viên: <span class="text-danger">*</span></label>
                                                    <input type="number" name="student_id" class="form-control form-control-sm" placeholder="Nhập ID sinh viên..." required>
                                                    <small class="text-muted">Nhập ID của sinh viên để gán GD và gạch nợ học phí tự động.</small>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Đóng</button>
                                                <button type="submit" class="btn btn-primary btn-sm fw-bold">Xác nhận Khớp & Gạch Nợ</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                            @else
                            <span class="badge bg-light text-muted border">Hoàn tất</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center py-4 text-muted">Chưa có giao dịch sao kê ngân hàng nào.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($transactions->hasPages())
        <div class="card-footer bg-white py-2 border-top d-flex justify-content-end">
            {{ $transactions->links('pagination::bootstrap-5') }}
        </div>
        @endif
    </div>
</div>

{{-- Modal Import Sao Kê --}}
<div class="modal fade" id="importModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('ke-toan.reconciliation.import') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-header">
                    <h6 class="modal-title fw-bold text-dark">
                        <i class="fa-solid fa-file-excel text-success me-2"></i> Import File Sao Kê MB Bank
                    </h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="alert alert-info small">
                        <strong>Quy tắc đối soát tự động:</strong>
                        <ul class="mb-0 ps-3 mt-1">
                            <li>File sao kê ngân hàng xuất ra từ App/Web MB Bank (.xlsx, .xls, .csv).</li>
                            <li>Hệ thống tìm cú pháp: <code>Hocphi_mã SV_tên SV_ngày sinh_Ngành</code>.</li>
                            <li>Tự động khớp đúng sinh viên và gạch nợ học phí tương ứng.</li>
                        </ul>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold small">Chọn file Excel sao kê ngân hàng: <span class="text-danger">*</span></label>
                        <input type="file" name="statement_file" class="form-control" accept=".xlsx,.xls,.csv" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Đóng</button>
                    <button type="submit" class="btn btn-primary btn-sm fw-bold" style="background:#0284c7; border:none;">
                        <i class="fa-solid fa-upload me-1"></i> Bắt đầu đối soát
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
