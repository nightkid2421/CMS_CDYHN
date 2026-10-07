@extends('layouts.admin')

@section('title', 'Thu học phí Kỳ I qua Bank — ' . $candidate->full_name)
@section('page-title', 'Kế toán — Thu học phí qua Bank')
@section('breadcrumb')
    <a href="{{ route('dashboard') }}" class="text-decoration-none text-muted">Dashboard</a> / 
    <a href="{{ route('ke-toan.enrollment-fees.index') }}" class="text-decoration-none text-muted">Thu học phí nhập học</a> / 
    <span class="text-dark fw-semibold">Thu học phí qua Bank</span>
@endsection

@section('content')
<div class="container-fluid px-0">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h4 class="fw-bold mb-1 text-dark">Thu Học Phí Kỳ I (Thu Qua Ngân Hàng MB Bank)</h4>
            <p class="text-muted small mb-0">
                Thí sinh: <strong class="text-dark fs-6">{{ $candidate->full_name }}</strong> 
                (Mã HS: <code>{{ $candidate->candidate_code ?: "TS{$candidate->id}" }}</code>) — 
                Ngành: <span class="badge bg-primary-subtle text-primary fw-bold">{{ $candidate->major_name ?: 'Dược' }}</span>
            </p>
        </div>
        <div>
            <a href="{{ route('ke-toan.enrollment-fees.index') }}" class="btn btn-outline-secondary btn-sm px-3 bg-white" style="border-radius:6px; border-color:#cbd5e1;">
                <i class="fa-solid fa-arrow-left me-1"></i> Quay lại danh sách
            </a>
        </div>
    </div>

    <form method="POST" action="{{ route('ke-toan.enrollment-fees.store-tuition', $candidate->id) }}" id="tuitionForm">
        @csrf
        <div class="row g-4">
            {{-- Cột trái: Chi tiết khoản học phí --}}
            <div class="col-lg-6">
                <div class="card p-4 shadow-sm border bg-white mb-3" style="border-radius: 10px; border-color: #e2e8f0 !important;">
                    <div class="d-flex justify-content-between align-items-center mb-3 border-bottom pb-2">
                        <h6 class="fw-bold mb-0 text-primary">
                            <i class="fa-solid fa-building-columns me-2"></i>Định mức Học phí Kỳ I (Khóa 2026 - 2029)
                        </h6>
                        <span class="badge bg-indigo-subtle text-indigo" style="background:#e0e7ff; color:#4f46e5;">Kỳ I (05 tháng)</span>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold text-dark small">Ngành đào tạo & Nhóm mức thu:</label>
                        <input type="text" class="form-control form-control-sm bg-light" value="{{ $candidate->major_name ?: 'Dược' }} ({{ $feeConfig['group_name'] }})" readonly>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold text-dark small">1. Học phí Kỳ I định mức (05 tháng):</label>
                        <div class="input-group input-group-sm">
                            <input type="number" name="tuition_fee" id="tuition_fee" class="form-control text-end fw-bold text-primary fs-6" value="{{ $feeConfig['tuition_fee'] }}" required>
                            <span class="input-group-text">VNĐ</span>
                        </div>
                        <small class="text-muted">Đơn giá: {{ number_format($feeConfig['monthly_rate']) }} đ/tháng x 05 tháng</small>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold text-success small">
                            <i class="fa-solid fa-gift me-1"></i>2. Miễn giảm / Học bổng (nếu có):
                        </label>
                        <div class="input-group input-group-sm">
                            <input type="number" name="discount_amount" id="discount_amount" class="form-control text-end text-success fw-bold" value="0" min="0">
                            <span class="input-group-text">VNĐ</span>
                        </div>
                    </div>

                    <div class="p-3 rounded mb-3" style="background: #f0fdf4; border: 1px solid #bbf7d0;">
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="fw-bold text-success fs-6">TỔNG HỌC PHÍ THỰC THU (BANK):</span>
                            <span class="fw-bold text-success fs-5" id="total_paid_display">{{ number_format($feeConfig['tuition_fee']) }} đ</span>
                        </div>
                        <input type="hidden" name="total_paid" id="total_paid" value="{{ $feeConfig['tuition_fee'] }}">
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold small text-dark">Ngày giao dịch / Báo có Bank:</label>
                        <input type="datetime-local" name="payment_date" class="form-control form-control-sm" value="{{ now()->format('Y-m-d\TH:i') }}" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold small text-dark">Mã giao dịch Ngân hàng (FT / Ref No nếu có):</label>
                        <input type="text" name="bank_transaction_id" class="form-control form-control-sm" placeholder="VD: FT26233488921...">
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold small text-dark">Ghi chú:</label>
                        <textarea name="note" class="form-control form-control-sm" rows="2" placeholder="Ghi chú xác thực sao kê..."></textarea>
                    </div>
                </div>
            </div>

            {{-- Cột phải: Mã VietQR MB Bank --}}
            <div class="col-lg-6">
                <div class="card p-4 shadow-sm border bg-white mb-3" style="border-radius: 10px; border-color: #e2e8f0 !important;">
                    <h6 class="fw-bold mb-3 border-bottom pb-2 text-dark">
                        <i class="fa-solid fa-qrcode text-indigo me-2" style="color:#4f46e5;"></i>Mã VietQR MB Bank Chuyển Khoản Học Phí
                    </h6>

                    <div class="p-3 rounded border text-center mb-3" style="background: #f8fafc; border-color: #cbd5e1 !important;">
                        <div class="badge text-white mb-2 px-3 py-1 fw-bold" style="background:#4f46e5;">QUÉT MÃ VIETQR QUA APP NGÂN HÀNG</div>
                        <div class="mb-2">
                            <img src="{{ $vietQrUrl }}" alt="VietQR MB Bank" class="img-fluid rounded shadow-sm border" style="max-height: 230px;">
                        </div>
                        <div class="small text-start bg-white p-2 rounded border">
                            <div>• Ngân hàng: <strong>{{ $bankName }}</strong></div>
                            <div>• Số tài khoản: <strong class="text-primary fs-6">{{ $bankAccount }}</strong></div>
                            <div>• Chủ tài khoản: <strong>{{ $accountHolder }}</strong></div>
                            <div>• Số tiền học phí: <strong class="text-success" id="qr_amount_text">{{ number_format($amount) }} đ</strong></div>
                            <div>• Nội dung CK: <code class="text-danger fw-bold">{{ $transferContent }}</code></div>
                        </div>
                    </div>

                    <div class="alert alert-info py-2 px-3 small mb-3">
                        <i class="fa-solid fa-circle-info me-1"></i> Sau khi nhấn <strong>"Xác nhận Thu Học Phí Bank"</strong>:
                        <ul class="mb-0 ps-3 mt-1">
                            <li>Tự động cấp <strong>Mã số sinh viên (MSSV)</strong> chính thức.</li>
                            <li>Kích hoạt hồ sơ sinh viên trong <strong>CSDL HSSV</strong>.</li>
                            <li>In <strong>Phiếu thu Học phí (Mẫu 01-TT/HP)</strong>.</li>
                        </ul>
                    </div>

                    <button type="submit" class="btn text-white w-100 py-2 fw-bold shadow-sm" style="background: #4f46e5; border:none; border-radius: 8px;">
                        <i class="fa-solid fa-check-circle me-1"></i> XÁC NHẬN THU HỌC PHÍ BANK & CẤP MSSV
                    </button>
                </div>
            </div>
        </div>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    function calcTotal() {
        let tuition = parseFloat(document.getElementById('tuition_fee').value) || 0;
        let discount = parseFloat(document.getElementById('discount_amount').value) || 0;
        let total = Math.max(0, tuition - discount);

        document.getElementById('total_paid').value = total;
        document.getElementById('total_paid_display').innerText = total.toLocaleString('vi-VN') + ' đ';
        document.getElementById('qr_amount_text').innerText = total.toLocaleString('vi-VN') + ' đ';
    }

    document.getElementById('tuition_fee').addEventListener('input', calcTotal);
    document.getElementById('discount_amount').addEventListener('input', calcTotal);
});
</script>
@endsection
