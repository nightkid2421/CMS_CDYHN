@extends('layouts.admin')

@section('title', 'Thu học phí: ' . ($student ? $student->full_name : 'Sinh viên'))
@section('page-title', 'Kế toán — Thu học phí sinh viên')
@section('breadcrumb')
    <a href="{{ route('dashboard') }}" class="text-decoration-none text-muted">Dashboard</a> / 
    <a href="{{ route('ke-toan.semester-fees.index') }}" class="text-decoration-none text-muted">Thu học phí theo kỳ</a> / 
    <span class="text-dark fw-semibold">Thu tiền</span>
@endsection

@section('content')
<div class="container-fluid px-0">
    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
        <div>
            <div class="d-flex align-items-center gap-2">
                <h4 class="fw-bold mb-0 text-dark">Thu Học Phí: {{ $debt->title ?: ("Học kỳ " . $debt->semester_number) }}</h4>
                <span class="badge bg-primary-subtle text-primary border border-primary-subtle fs-6">Học kỳ {{ $debt->semester_number }}</span>
            </div>
            <p class="text-muted small mb-0 mt-1">
                Sinh viên: <strong class="text-dark fs-6">{{ $student ? $student->full_name : '—' }}</strong> 
                (MSSV: <code class="fs-6">{{ $student ? $student->student_code : '—' }}</code>) — Lớp: <strong>{{ $debt->studentClass ? $debt->studentClass->name : '—' }}</strong>
            </p>
        </div>
        <a href="{{ route('ke-toan.semester-fees.index', ['class_id' => $debt->class_id, 'semester_number' => $debt->semester_number]) }}" class="btn btn-outline-secondary px-3 py-2 bg-white fw-semibold shadow-sm">
            <i class="fa-solid fa-arrow-left me-1"></i> Quay lại danh sách lớp
        </a>
    </div>

    <form method="POST" action="{{ route('ke-toan.semester-fees.store', $debt->id) }}">
        @csrf
        <div class="row g-4">
            {{-- Cột trái: Thông tin học phí & Số tiền thu --}}
            <div class="col-lg-7">
                <div class="card p-4 shadow-sm border bg-white mb-3" style="border-radius: 10px;">
                    <h6 class="fw-bold text-primary border-bottom pb-2 mb-3">
                        <i class="fa-solid fa-file-invoice-dollar me-2"></i>Thông tin Định mức Học phí & Công nợ
                    </h6>
                    <table class="table table-bordered align-middle mb-4" style="font-size: 13.5px;">
                        <tr>
                            <td class="text-muted" style="width: 45%;">Định mức học phí kỳ:</td>
                            <td class="fw-bold text-dark">{{ number_format($debt->original_amount) }} đ</td>
                        </tr>
                        <tr>
                            <td class="text-muted">Miễn giảm / Học bổng chính sách:</td>
                            <td class="text-success fw-bold">{{ number_format($debt->discount_amount) }} đ</td>
                        </tr>
                        <tr>
                            <td class="text-muted">Tổng số tiền phải nộp kỳ này:</td>
                            <td class="fw-bold text-dark">{{ number_format($debt->payable_amount) }} đ</td>
                        </tr>
                        <tr>
                            <td class="text-muted">Số tiền đã nộp các đợt trước:</td>
                            <td class="text-success fw-bold">{{ number_format($debt->paid_amount) }} đ</td>
                        </tr>
                        <tr style="background:#fef2f2;">
                            <td class="fw-bold text-danger">Số tiền còn nợ hiện tại:</td>
                            <td class="fw-bold fs-5 text-danger">{{ number_format($debt->remaining_amount) }} đ</td>
                        </tr>
                    </table>

                    <div class="mb-3">
                        <label class="form-label fw-bold text-dark">Số tiền thu thực tế lần này (VNĐ):</label>
                        <div class="input-group input-group-lg">
                            <input type="number" name="amount" id="amountInput" class="form-control fw-bold text-primary" value="{{ $debt->remaining_amount }}" min="10000" max="{{ $debt->remaining_amount }}" required oninput="updateQrAmount(this.value)">
                            <span class="input-group-text fw-bold">VNĐ</span>
                        </div>
                        <div class="d-flex gap-2 mt-2">
                            <button type="button" class="btn btn-sm btn-outline-primary" onclick="setAmount({{ $debt->remaining_amount }})">
                                Nộp đủ 100% ({{ number_format($debt->remaining_amount) }} đ)
                            </button>
                            @if($debt->remaining_amount > 2000000)
                            <button type="button" class="btn btn-sm btn-outline-secondary" onclick="setAmount({{ round($debt->remaining_amount / 2) }})">
                                Đóng đợt 1 (50%: {{ number_format(round($debt->remaining_amount / 2)) }} đ)
                            </button>
                            @endif
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold small text-dark">Nội dung ghi trên phiếu thu tiền:</label>
                        <input type="text" name="content" class="form-control" value="Thu học phí Học kỳ {{ $debt->semester_number }} - SV: {{ $student ? $student->full_name : '' }} (MSSV: {{ $student ? $student->student_code : '' }})" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold small text-muted">Ghi chú kế toán (nếu có):</label>
                        <input type="text" name="note" class="form-control form-control-sm" placeholder="Ghi chú thêm...">
                    </div>
                </div>
            </div>

            {{-- Cột phải: Hình thức nộp tiền & Mã VietQR MB Bank --}}
            <div class="col-lg-5">
                <div class="card p-4 shadow-sm border bg-white mb-3" style="border-radius: 10px;">
                    <h6 class="fw-bold text-dark border-bottom pb-2 mb-3">
                        <i class="fa-solid fa-credit-card text-primary me-2"></i>Hình thức thanh toán
                    </h6>
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Ngày & giờ thu tiền:</label>
                        <input type="datetime-local" name="payment_date" class="form-control" value="{{ now()->format('Y-m-d\TH:i') }}" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Phương thức nộp tiền:</label>
                        <div class="d-flex gap-3">
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="payment_method" id="pay_ck" value="chuyen_khoan" checked>
                                <label class="form-check-label fw-bold text-primary" for="pay_ck">
                                    <i class="fa-solid fa-qrcode me-1"></i> Chuyển khoản VietQR MB Bank
                                </label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="payment_method" id="pay_tm" value="tien_mat">
                                <label class="form-check-label fw-bold text-dark" for="pay_tm">
                                    <i class="fa-solid fa-money-bill-wave me-1"></i> Tiền mặt
                                </label>
                            </div>
                        </div>
                    </div>

                    <div class="p-3 rounded-3 border text-center mb-3 bg-light">
                        <div class="fw-bold text-dark mb-2" style="font-size: 13px;">QUÉT MÃ VIETQR THANH TOÁN MB BANK</div>
                        <img src="{{ $vietQrUrl }}" id="qrImg" alt="VietQR" class="img-fluid rounded shadow-sm border mb-2" style="max-height: 190px;">
                        <div class="small text-start mt-2 p-2 bg-white rounded border">
                            <div class="mb-1">• Ngân hàng: <strong>{{ $bankName }}</strong> (MB Bank)</div>
                            <div class="mb-1">• Số TK: <strong class="text-primary fs-6">{{ $bankAccount }}</strong></div>
                            <div class="mb-1">• Chủ TK: <strong>{{ $accountHolder }}</strong></div>
                            <div class="mb-1">• Số tiền: <strong class="text-success fs-6" id="qrAmountDisplay">{{ number_format($amount) }} đ</strong></div>
                            <div>• Cú pháp: <code>{{ $transferContent }}</code></div>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-warning w-100 py-2.5 fw-bold shadow" style="font-size: 14px;">
                        <i class="fa-solid fa-check-circle me-1.5"></i> XÁC NHẬN ĐÃ THU TIỀN & IN PHIẾU (2 LIÊN)
                    </button>
                </div>
            </div>
        </div>
    </form>
</div>

<script>
const baseBankAcc = '{{ $bankAccount }}';
const transferContent = '{{ $transferContent }}';
const accountHolder = '{{ $accountHolder }}';

function setAmount(val) {
    document.getElementById('amountInput').value = val;
    updateQrAmount(val);
}

function updateQrAmount(val) {
    const num = parseFloat(val) || 0;
    document.getElementById('qrAmountDisplay').innerText = num.toLocaleString('vi-VN') + ' đ';
    const qrUrl = `https://img.vietqr.io/image/MB-${baseBankAcc}-compact2.png?amount=${num}&addInfo=${encodeURIComponent(transferContent)}&accountName=${encodeURIComponent(accountHolder)}`;
    document.getElementById('qrImg').src = qrUrl;
}
</script>
@endsection
