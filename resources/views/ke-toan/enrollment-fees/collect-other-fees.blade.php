@extends('layouts.admin')

@section('title', 'Thu các khoản Lệ phí đầu khóa — ' . $candidate->full_name)
@section('page-title', 'Kế toán — Thu Lệ phí đầu khóa')
@section('breadcrumb')
    <a href="{{ route('dashboard') }}" class="text-decoration-none text-muted">Dashboard</a> / 
    <a href="{{ route('ke-toan.enrollment-fees.index') }}" class="text-decoration-none text-muted">Thu học phí nhập học</a> / 
    <span class="text-dark fw-semibold">Thu Lệ phí riêng</span>
@endsection

@section('content')
<div class="container-fluid px-0">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h4 class="fw-bold mb-1 text-dark">Thu 8 Khoản Lệ Phí Đầu Khóa (Thu Riêng)</h4>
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

    <form method="POST" action="{{ route('ke-toan.enrollment-fees.store-other-fees', $candidate->id) }}" id="otherFeeForm">
        @csrf
        <div class="row g-4">
            {{-- Cột trái: Bảng kê 8 khoản lệ phí chuẩn --}}
            <div class="col-lg-7">
                <div class="card p-4 shadow-sm border bg-white mb-3" style="border-radius: 10px; border-color: #e2e8f0 !important;">
                    <div class="d-flex justify-content-between align-items-center mb-3 border-bottom pb-2">
                        <h6 class="fw-bold mb-0 text-primary">
                            <i class="fa-solid fa-receipt me-2"></i>Bảng kê 8 Khoản Lệ phí Đầu khóa (Định mức 2.850.000 đ)
                        </h6>
                        <span class="badge bg-success-subtle text-success border border-success-subtle">Thu trực tiếp</span>
                    </div>

                    <div class="table-responsive mb-3">
                        <table class="table table-bordered align-middle" style="font-size: 13px;">
                            <thead class="table-light">
                                <tr>
                                    <th style="width: 40px;" class="text-center">STT</th>
                                    <th>Nội dung khoản lệ phí</th>
                                    <th style="width: 170px;" class="text-end">Số tiền (VNĐ)</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td class="text-center">01</td>
                                    <td>Lệ phí nhập học, hồ sơ</td>
                                    <td><input type="number" name="admission_fee" id="admission_fee" class="form-control form-control-sm text-end fee-item" value="150000" required></td>
                                </tr>
                                <tr>
                                    <td class="text-center">02</td>
                                    <td>Thẻ sinh viên (cấp 01 lần)</td>
                                    <td><input type="number" name="student_card_fee" id="student_card_fee" class="form-control form-control-sm text-end fee-item" value="50000" required></td>
                                </tr>
                                <tr>
                                    <td class="text-center">03</td>
                                    <td>Tài liệu học tập đợt 1</td>
                                    <td><input type="number" name="material_fee" id="material_fee" class="form-control form-control-sm text-end fee-item" value="1000000" required></td>
                                </tr>
                                <tr>
                                    <td class="text-center">04</td>
                                    <td>Lệ phí Khám sức khỏe</td>
                                    <td><input type="number" name="health_check_fee" id="health_check_fee" class="form-control form-control-sm text-end fee-item" value="200000" required></td>
                                </tr>
                                <tr>
                                    <td class="text-center">05</td>
                                    <td>Trang phục thực hành (01 áo)</td>
                                    <td><input type="number" name="practice_uniform_fee" id="practice_uniform_fee" class="form-control form-control-sm text-end fee-item" value="200000" required></td>
                                </tr>
                                <tr>
                                    <td class="text-center">06</td>
                                    <td>
                                        Đồng phục sinh viên:
                                        <div class="small text-muted">• Áo hè (150.000đ) + Áo đông (250.000đ)</div>
                                    </td>
                                    <td><input type="number" name="uniform_fee" id="uniform_fee" class="form-control form-control-sm text-end fee-item" value="400000" required></td>
                                </tr>
                                <tr>
                                    <td class="text-center">07</td>
                                    <td>Bảo hiểm y tế năm 2027 (15 tháng)</td>
                                    <td><input type="number" name="insurance_fee" id="insurance_fee" class="form-control form-control-sm text-end fee-item" value="850000" required></td>
                                </tr>
                                <tr class="table-light">
                                    <td colspan="2" class="text-end fw-bold text-dark">Tổng cộng định mức 8 khoản:</td>
                                    <td class="text-end fw-bold fs-6 text-dark" id="subtotal_display">2.850.000 đ</td>
                                </tr>
                                <tr>
                                    <td colspan="2" class="text-end text-success fw-bold">
                                        <i class="fa-solid fa-gift me-1"></i>Miễn giảm lệ phí (nếu có):
                                    </td>
                                    <td>
                                        <input type="number" name="discount_amount" id="discount_amount" class="form-control form-control-sm text-end text-success fw-bold" value="0" min="0">
                                    </td>
                                </tr>
                                <tr style="background: #f0fdf4;">
                                    <td colspan="2" class="text-end fw-bold text-success fs-5">TỔNG LỆ PHÍ THỰC THU:</td>
                                    <td class="text-end">
                                        <input type="hidden" name="total_paid" id="total_paid" value="2850000">
                                        <div class="fw-bold fs-5 text-success" id="total_paid_display">2.850.000 đ</div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold text-dark small">Ghi chú:</label>
                        <textarea name="note" class="form-control form-control-sm" rows="2" placeholder="Ghi chú thêm diện chính sách..."></textarea>
                    </div>
                </div>
            </div>

            {{-- Cột phải: Hình thức thu & Xác nhận --}}
            <div class="col-lg-5">
                <div class="card p-4 shadow-sm border bg-white mb-3" style="border-radius: 10px; border-color: #e2e8f0 !important;">
                    <h6 class="fw-bold mb-3 border-bottom pb-2 text-dark">
                        <i class="fa-solid fa-hand-holding-dollar text-primary me-2"></i>Phương thức thu lệ phí
                    </h6>

                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Ngày thu tiền:</label>
                        <input type="datetime-local" name="payment_date" class="form-control form-control-sm" value="{{ now()->format('Y-m-d\TH:i') }}" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Hình thức thanh toán:</label>
                        <div class="d-flex gap-3">
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="payment_method" id="pay_tienmat" value="tien_mat" checked>
                                <label class="form-check-label fw-bold text-dark" for="pay_tienmat">
                                    <i class="fa-solid fa-money-bill me-1"></i> Tiền mặt tại bàn
                                </label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="payment_method" id="pay_chuyenkhoan" value="chuyen_khoan">
                                <label class="form-check-label fw-bold text-primary" for="pay_chuyenkhoan">
                                    <i class="fa-solid fa-qrcode me-1"></i> Chuyển khoản riêng
                                </label>
                            </div>
                        </div>
                    </div>

                    <div class="alert alert-info py-2 px-3 small mb-4">
                        <i class="fa-solid fa-circle-info me-1"></i> Sau khi bấm <strong>"Xác nhận Thu Lệ phí"</strong>, hệ thống sẽ tự động xuất và in <strong>Biên lai Phiếu thu Lệ phí (Mẫu 01-TT/LP)</strong>.
                    </div>

                    <button type="submit" class="btn text-white w-100 py-2 fw-bold shadow-sm" style="background: #0284c7; border:none; border-radius: 8px;">
                        <i class="fa-solid fa-check-circle me-1"></i> XÁC NHẬN THU 2.850.000 Đ & IN PHIẾU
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
    }

    document.querySelectorAll('.fee-item, #discount_amount').forEach(inp => {
        inp.addEventListener('input', calcTotal);
    });
});
</script>
@endsection
