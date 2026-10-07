@extends('layouts.admin')

@section('title', 'Chỉnh sửa phiếu thu — ' . $receipt->receipt_number)

@section('content')
<div class="container-fluid py-3">
    {{-- Breadcrumb & Title --}}
    <div class="d-flex align-items-center justify-content-between mb-3">
        <div>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-1">
                    <li class="breadcrumb-item"><a href="{{ route('ke-toan.index') }}">Phòng Kế hoạch Tài chính</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('ke-toan.receipts.index') }}">Sổ phiếu thu</a></li>
                    <li class="breadcrumb-item active">Chỉnh sửa phiếu thu</li>
                </ol>
            </nav>
            <h4 class="fw-bold mb-0 text-dark">
                <i class="fa-solid fa-file-pen text-primary me-2"></i> Chỉnh sửa Phiếu thu: {{ $receipt->receipt_number }}
            </h4>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('ke-toan.receipts.print', $receipt->id) }}" target="_blank" class="btn btn-outline-primary btn-sm">
                <i class="fa-solid fa-print me-1"></i> Xem mẫu in
            </a>
            <a href="{{ route('ke-toan.receipts.index') }}" class="btn btn-outline-secondary btn-sm">
                <i class="fa-solid fa-arrow-left me-1"></i> Quay lại
            </a>
        </div>
    </div>

    @if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="fa-solid fa-triangle-exclamation me-2"></i> {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    <div class="row">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white py-3 border-bottom">
                    <h6 class="card-title mb-0 fw-bold text-dark">
                        <i class="fa-solid fa-pen-to-square text-primary me-2"></i> Thông tin phiếu thu cần điều chỉnh
                    </h6>
                </div>
                <div class="card-body p-4">
                    <div class="alert alert-warning d-flex align-items-center mb-4">
                        <i class="fa-solid fa-shield-halved fs-4 me-3 text-warning"></i>
                        <div>
                            <strong>Quyền kiểm soát Kế toán trưởng:</strong> Thao tác chỉnh sửa chứng từ sẽ được ghi nhận vào hệ thống <code>AuditLog</code> (lưu vết người sửa, thời gian, giá trị cũ và mới, lý do thay đổi).
                        </div>
                    </div>

                    <form action="{{ route('ke-toan.receipts.update', $receipt->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Mã số sinh viên</label>
                                <input type="text" class="form-control bg-light" value="{{ $receipt->student ? $receipt->student->student_code : 'N/A' }}" readonly>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Lớp học</label>
                                <input type="text" class="form-control bg-light" value="{{ $receipt->studentClass ? $receipt->studentClass->name : 'N/A' }}" readonly>
                            </div>
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Họ và tên người nộp <span class="text-danger">*</span></label>
                                <input type="text" name="payer_name" class="form-control @error('payer_name') is-invalid @enderror" value="{{ old('payer_name', $receipt->payer_name) }}" required>
                                @error('payer_name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Số điện thoại liên hệ</label>
                                <input type="text" name="payer_phone" class="form-control @error('payer_phone') is-invalid @enderror" value="{{ old('payer_phone', $receipt->payer_phone) }}">
                                @error('payer_phone')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Số tiền thu (VNĐ) <span class="text-danger">*</span></label>
                                <input type="number" name="amount" class="form-control @error('amount') is-invalid @enderror" value="{{ old('amount', (int)$receipt->amount) }}" required min="1000" step="1000">
                                @error('amount')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="text-muted">Nếu có gắn với công nợ sinh viên, hệ thống sẽ tự động bù trừ số dư công nợ.</small>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Hình thức thu tiền <span class="text-danger">*</span></label>
                                <select name="payment_method" class="form-select @error('payment_method') is-invalid @enderror" required>
                                    <option value="chuyen_khoan" {{ old('payment_method', $receipt->payment_method) === 'chuyen_khoan' ? 'selected' : '' }}>Chuyển khoản VietQR</option>
                                    <option value="tien_mat" {{ old('payment_method', $receipt->payment_method) === 'tien_mat' ? 'selected' : '' }}>Tiền mặt tại quỹ</option>
                                </select>
                                @error('payment_method')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Ngày giờ thu tiền <span class="text-danger">*</span></label>
                                <input type="datetime-local" name="collected_at" class="form-control @error('collected_at') is-invalid @enderror" value="{{ old('collected_at', $receipt->collected_at ? $receipt->collected_at->format('Y-m-d\TH:i') : now()->format('Y-m-d\TH:i')) }}" required>
                                @error('collected_at')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Người lập phiếu ban đầu</label>
                                <input type="text" class="form-control bg-light" value="{{ $receipt->collector ? ($receipt->collector->full_name ?: $receipt->collector->username) : 'Kế toán viên' }}" readonly>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Nội dung thu tiền <span class="text-danger">*</span></label>
                            <textarea name="content" rows="2" class="form-control @error('content') is-invalid @enderror" required>{{ old('content', $receipt->content) }}</textarea>
                            @error('content')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-bold text-danger">
                                <i class="fa-solid fa-asterisk text-danger me-1"></i> Lý do chỉnh sửa phiếu thu (Bắt buộc)
                            </label>
                            <textarea name="edit_reason" rows="3" class="form-control border-danger @error('edit_reason') is-invalid @enderror" placeholder="Nhập chi tiết lý do (VD: Kế toán viên nhập nhầm số tiền hoặc họ tên người nộp...)" required>{{ old('edit_reason') }}</textarea>
                            @error('edit_reason')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex justify-content-end gap-2 pt-3 border-top">
                            <a href="{{ route('ke-toan.receipts.index') }}" class="btn btn-secondary">Hủy bỏ</a>
                            <button type="submit" class="btn btn-primary px-4 fw-bold">
                                <i class="fa-solid fa-save me-1"></i> Lưu thay đổi & Ghi nhận Audit Log
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            {{-- Thẻ thông tin bổ sung sinh viên (Địa chỉ 2 cấp, lớp, lịch sử) --}}
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white py-3 border-bottom">
                    <h6 class="card-title mb-0 fw-bold text-dark">
                        <i class="fa-solid fa-user-graduate text-info me-2"></i> Hồ sơ sinh viên
                    </h6>
                </div>
                <div class="card-body">
                    @if($receipt->student)
                        @php $st = $receipt->student; @endphp
                        <ul class="list-unstyled mb-0 lh-lg">
                            <li><strong>Họ tên:</strong> {{ $st->full_name }}</li>
                            <li><strong>MSSV:</strong> {{ $st->student_code }}</li>
                            <li><strong>Ngày sinh:</strong> {{ $st->birth_date ? $st->birth_date->format('d/m/Y') : '—' }}</li>
                            <li><strong>Ngành:</strong> {{ $st->studentClass ? $st->studentClass->major_name : '—' }}</li>
                            <li><strong>Khóa:</strong> {{ $st->batch ? $st->batch->name : 'K26' }}</li>
                            <li>
                                <strong>Địa chỉ (2 cấp):</strong><br>
                                <span class="badge bg-light text-dark border p-2 mt-1 text-wrap d-block text-start">
                                    <i class="fa-solid fa-location-dot text-danger me-1"></i> {{ $st->formatted_address }}
                                </span>
                            </li>
                            <li class="mt-2">
                                <strong>Trạng thái:</strong>
                                <span class="badge {{ $st->status_color }}">{{ $st->status_label }}</span>
                            </li>
                        </ul>
                    @else
                        <p class="text-muted mb-0">Không có hồ sơ sinh viên gắn liền (Khoản thu ngoài hoặc Thí sinh tuyển sinh).</p>
                    @endif
                </div>
            </div>

            {{-- Lịch sử ghi chú / chỉnh sửa --}}
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3 border-bottom">
                    <h6 class="card-title mb-0 fw-bold text-dark">
                        <i class="fa-solid fa-clock-rotate-left text-warning me-2"></i> Lịch sử phiếu thu
                    </h6>
                </div>
                <div class="card-body">
                    <div class="small text-muted mb-2">
                        <strong>Tạo lúc:</strong> {{ $receipt->created_at ? $receipt->created_at->format('H:i d/m/Y') : '—' }}
                    </div>
                    @if($receipt->notes)
                        <div class="small">
                            <strong>Ghi chú hệ thống:</strong>
                            <pre class="bg-light p-2 rounded mt-1 text-muted text-wrap" style="font-family: inherit;">{{ $receipt->notes }}</pre>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
