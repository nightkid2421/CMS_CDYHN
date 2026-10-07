@extends('layouts.admin')

@section('title', 'Thu học phí nhập học — ' . $candidate->full_name)
@section('page-title', 'Kế toán — Thu học phí nhập học')
@section('breadcrumb')
    <a href="{{ route('dashboard') }}" class="text-decoration-none text-muted">Dashboard</a> / 
    <a href="{{ route('ke-toan.enrollment-fees.index') }}" class="text-decoration-none text-muted">Thu học phí nhập học</a> / 
    <span class="text-dark fw-semibold">Thu tiền thí sinh</span>
@endsection

@section('content')
<div class="container-fluid px-0">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h4 class="fw-bold mb-1 text-dark">Thu Học Phí Nhập Học Đầu Khóa (Khóa học 2026 - 2029)</h4>
            <p class="text-muted small mb-0">
                Thí sinh: <strong class="text-dark fs-6">{{ $candidate->full_name }}</strong> 
                (Mã HS: <code>{{ $candidate->candidate_code ?: "TS{$candidate->id}" }}</code>) — 
                Ngành: <span class="badge bg-primary-subtle text-primary fw-bold">{{ $candidate->major_name ?: 'Dược' }}</span> 
                <span class="text-secondary">({{ $feeConfig['group_name'] }})</span>
            </p>
        </div>
        <div>
            <a href="{{ route('ke-toan.enrollment-fees.index') }}" class="btn btn-outline-secondary btn-sm px-3 bg-white" style="border-radius:6px; border-color:#cbd5e1;">
                <i class="fa-solid fa-arrow-left me-1"></i> Quay lại danh sách
            </a>
        </div>
    </div>

    <form method="POST" action="{{ route('ke-toan.enrollment-fees.store', $candidate->id) }}" id="feeForm">
        @csrf
        <div class="row g-4">
            {{-- Cột trái: Chi tiết khoản thu theo đúng Quyết định của trường --}}
            <div class="col-lg-7">
                <div class="card p-4 shadow-sm border bg-white mb-3" style="border-radius: 10px; border-color: #e2e8f0 !important;">
                    <div class="d-flex justify-content-between align-items-center mb-3 border-bottom pb-2">
                        <div>
                            <h6 class="fw-bold mb-0 text-primary">
                                <i class="fa-solid fa-list-ol me-2"></i>Quy định thu kinh phí Đợt 1 (Định mức {{ number_format($feeConfig['total_fee']) }} đ)
                            </h6>
                            <small class="text-muted">Áp dụng cho ngành {{ $candidate->major_name ?: 'Dược' }} (Khóa 2026-2029)</small>
                        </div>
                        <span class="badge bg-info-subtle text-primary border border-info-subtle">Kỳ I Năm thứ nhất</span>
                    </div>

                    <div class="table-responsive mb-3">
                        <table class="table table-bordered align-middle" style="font-size: 13px;">
                            <thead class="table-light">
                                <tr>
                                    <th style="width: 40px;" class="text-center">STT</th>
                                    <th>Nội dung thu tiền</th>
                                    <th style="width: 170px;" class="text-end">Số tiền (VNĐ)</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td class="text-center">01</td>
                                    <td>
                                        <strong>Học phí Kỳ 1</strong> ({{ number_format($feeConfig['monthly_rate']) }}đ x 05 tháng)
                                    </td>
                                    <td>
                                        <input type="number" name="tuition_fee" id="tuition_fee" class="form-control form-control-sm text-end fw-bold text-primary fee-item" value="{{ $feeConfig['tuition_fee'] }}" required>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="text-center">02</td>
                                    <td>Lệ phí nhập học, hồ sơ</td>
                                    <td><input type="number" name="admission_fee" id="admission_fee" class="form-control form-control-sm text-end fee-item" value="{{ $feeConfig['admission_fee'] }}" required></td>
                                </tr>
                                <tr>
                                    <td class="text-center">03</td>
                                    <td>Thẻ sinh viên (cấp 01 lần)</td>
                                    <td><input type="number" name="student_card_fee" id="student_card_fee" class="form-control form-control-sm text-end fee-item" value="{{ $feeConfig['student_card_fee'] }}" required></td>
                                </tr>
                                <tr>
                                    <td class="text-center">04</td>
                                    <td>Tài liệu học tập đợt 1</td>
                                    <td><input type="number" name="material_fee" id="material_fee" class="form-control form-control-sm text-end fee-item" value="{{ $feeConfig['material_fee'] }}" required></td>
                                </tr>
                                <tr>
                                    <td class="text-center">05</td>
                                    <td>Lệ phí Khám sức khỏe</td>
                                    <td><input type="number" name="health_check_fee" id="health_check_fee" class="form-control form-control-sm text-end fee-item" value="{{ $feeConfig['health_check_fee'] }}" required></td>
                                </tr>
                                <tr>
                                    <td class="text-center">06</td>
                                    <td>Trang phục thực hành (01 áo)</td>
                                    <td><input type="number" name="practice_uniform_fee" id="practice_uniform_fee" class="form-control form-control-sm text-end fee-item" value="{{ $feeConfig['practice_uniform_fee'] }}" required></td>
                                </tr>
                                <tr>
                                    <td class="text-center">07</td>
                                    <td>
                                        Đồng phục sinh viên:
                                        <div class="small text-muted">• Áo hè (150.000đ) + Áo đông (250.000đ)</div>
                                    </td>
                                    <td><input type="number" name="uniform_fee" id="uniform_fee" class="form-control form-control-sm text-end fee-item" value="{{ $feeConfig['uniform_fee'] }}" required></td>
                                </tr>
                                <tr>
                                    <td class="text-center">08</td>
                                    <td>Bảo hiểm y tế năm 2027 (15 tháng)</td>
                                    <td><input type="number" name="insurance_fee" id="insurance_fee" class="form-control form-control-sm text-end fee-item" value="{{ $feeConfig['insurance_fee'] }}" required></td>
                                </tr>
                                <tr class="table-light">
                                    <td colspan="2" class="text-end fw-bold text-dark">Tổng cộng định mức Đợt 1:</td>
                                    <td class="text-end fw-bold fs-6 text-dark" id="subtotal_display">{{ number_format($feeConfig['total_fee']) }} đ</td>
                                </tr>
                                <tr>
                                    <td colspan="2" class="text-end text-success fw-bold">
                                        <i class="fa-solid fa-gift me-1"></i>Miễn giảm / Học bổng (nếu có):
                                    </td>
                                    <td>
                                        <input type="number" name="discount_amount" id="discount_amount" class="form-control form-control-sm text-end text-success fw-bold" value="0" min="0">
                                    </td>
                                </tr>
                                <tr style="background: #f0fdf4;">
                                    <td colspan="2" class="text-end fw-bold text-success fs-5">TỔNG THỰC THU:</td>
                                    <td class="text-end">
                                        <input type="hidden" name="total_paid" id="total_paid" value="{{ $feeConfig['total_fee'] }}">
                                        <div class="fw-bold fs-5 text-success" id="total_paid_display">{{ number_format($feeConfig['total_fee']) }} đ</div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold text-dark small">Ghi chú phiếu thu:</label>
                        <textarea name="note" class="form-control form-control-sm" rows="2" placeholder="Ghi chú thêm về diện chính sách, quà tặng..."></textarea>
                    </div>
                </div>
            </div>

            {{-- Cột phải: Phương thức thanh toán & Mã VietQR MB Bank --}}
            <div class="col-lg-5">
                <div class="card p-4 shadow-sm border bg-white mb-3" style="border-radius: 10px; border-color: #e2e8f0 !important;">
                    <h6 class="fw-bold mb-3 border-bottom pb-2 text-dark">
                        <i class="fa-solid fa-credit-card text-primary me-2"></i>Hình thức thanh toán & Xác nhận
                    </h6>

                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Ngày thu tiền:</label>
                        <input type="datetime-local" name="payment_date" class="form-control form-control-sm" value="{{ now()->format('Y-m-d\TH:i') }}" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Phương thức thanh toán:</label>
                        <div class="d-flex gap-3">
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="payment_method" id="pay_chuyenkhoan" value="chuyen_khoan" checked>
                                <label class="form-check-label fw-bold text-primary" for="pay_chuyenkhoan">
                                    <i class="fa-solid fa-qrcode me-1"></i> Chuyển khoản VietQR (MB Bank)
                                </label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="payment_method" id="pay_tienmat" value="tien_mat">
                                <label class="form-check-label fw-bold text-dark" for="pay_tienmat">
                                    <i class="fa-solid fa-money-bill me-1"></i> Tiền mặt
                                </label>
                            </div>
                        </div>
                    </div>

                    {{-- Khung mã VietQR MB Bank --}}
                    <div id="vietqr_box" class="p-3 rounded border text-center mb-3" style="background: #f8fafc; border-color: #cbd5e1 !important;">
                        <div class="badge bg-primary text-white mb-2 px-3 py-1 fw-bold">MÃ VIETQR CHUYỂN KHOẢN MB BANK</div>
                        <div class="mb-2">
                            <img src="{{ $vietQrUrl }}" alt="VietQR MB Bank" class="img-fluid rounded shadow-sm border" style="max-height: 220px;">
                        </div>
                        <div class="small text-start bg-white p-2 rounded border">
                            <div>• Ngân hàng: <strong>{{ $bankName }}</strong></div>
                            <div>• Số tài khoản: <strong class="text-primary fs-6">{{ $bankAccount }}</strong></div>
                            <div>• Chủ tài khoản: <strong>{{ $accountHolder }}</strong></div>
                            <div>• Số tiền: <strong class="text-success" id="qr_amount_text">{{ number_format($amount) }} đ</strong></div>
                            <div>• Nội dung CK: <code class="text-danger fw-bold">{{ $transferContent }}</code></div>
                        </div>
                    </div>

                    <div class="alert alert-info py-2 px-3 small mb-3">
                        <i class="fa-solid fa-circle-info me-1"></i> Sau khi nhấn <strong>"Xác nhận Thu tiền"</strong>, hệ thống sẽ:
                        <ul class="mb-0 ps-3 mt-1">
                            <li>Tự động cấp <strong>Mã số sinh viên (MSSV)</strong> chính thức.</li>
                            <li>Tạo hồ sơ sinh viên chính thức trong CSDL <strong>HSSV</strong>.</li>
                            <li>Xuất và in <strong>Phiếu thu Mẫu 01-TT</strong> chuẩn Bộ Tài chính.</li>
                        </ul>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 py-2 fw-bold shadow-sm" style="background: #4f46e5; border:none; border-radius: 8px;">
                        <i class="fa-solid fa-check-circle me-1"></i> XÁC NHẬN THU HỌC PHÍ & CẤP MSSV
                    </button>
                </div>
            </div>
        </div>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    function calcTotal() {
        let subtotal = 0;
        document.querySelectorAll('.fee-item').forEach(inp => {
            subtotal += parseFloat(inp.value) || 0;
        });
        document.getElementById('subtotal_display').innerText = subtotal.toLocaleString('vi-VN') + ' đ';

        let discount = parseFloat(document.getElementById('discount_amount').value) || 0;
        let total = Math.max(0, subtotal - discount);

        document.getElementById('total_paid').value = total;
        document.getElementById('total_paid_display').innerText = total.toLocaleString('vi-VN') + ' đ';
        document.getElementById('qr_amount_text').innerText = total.toLocaleString('vi-VN') + ' đ';
    }

    document.querySelectorAll('.fee-item, #discount_amount').forEach(inp => {
        inp.addEventListener('input', calcTotal);
    });

    document.querySelectorAll('input[name="payment_method"]').forEach(radio => {
        radio.addEventListener('change', function() {
            if (this.value === 'tien_mat') {
                document.getElementById('vietqr_box').style.display = 'none';
            } else {
                document.getElementById('vietqr_box').style.display = 'block';
            }
        });
    });
});
</script>
@endsection
