@extends('layouts.admin')

@section('title', 'Thu tiền Học lại / Thi lại — ' . $student->full_name)
@section('page-title', 'Kế toán — Thu tiền Học lại / Thi lại')
@section('breadcrumb')
    <a href="{{ route('dashboard') }}" class="text-decoration-none text-muted">Dashboard</a> / 
    <a href="{{ route('ke-toan.retake-fees.index') }}" class="text-decoration-none text-muted">Thu học lại, thi lại</a> / 
    <span class="text-dark fw-semibold">Xác nhận thu tiền</span>
@endsection

@section('content')
<div class="container-fluid px-0">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h3 class="fw-bold mb-1 text-dark" style="font-size: 22px;">
                <i class="fa-solid fa-qrcode text-primary me-2"></i>Xác Nhận Thu Tiền {{ $fee->type_label }}: {{ $student->full_name }}
            </h3>
            <p class="text-muted mb-0" style="font-size: 13.5px;">
                Quét mã VietQR chuyển khoản MB Bank hoặc ghi nhận nộp tiền mặt tại quầy kế toán
            </p>
        </div>
        <a href="{{ route('ke-toan.retake-fees.index') }}" class="btn btn-outline-secondary btn-sm px-3 bg-white">
            <i class="fa-solid fa-arrow-left me-1"></i> Quay lại
        </a>
    </div>

    <div class="row g-3">
        {{-- Cột 1: Mã VietQR MB Bank --}}
        <div class="col-md-5">
            <div class="card p-3 shadow-sm border bg-white text-center" style="border-radius: 10px;">
                <div class="badge bg-primary text-white py-1.5 px-3 mb-2 fw-bold" style="font-size: 13px;">
                    <i class="fa-solid fa-building-columns me-1.5"></i>TÀI KHOẢN NGÂN HÀNG MB BANK
                </div>
                
                <div class="p-2 border rounded bg-light d-inline-block mx-auto mb-2 shadow-sm">
                    <img src="{{ $vietQrUrl }}" alt="VietQR MB Bank" class="img-fluid" style="max-height: 280px; width: auto; border-radius: 6px;">
                </div>

                <div class="alert alert-light border text-start p-2.5 small mb-0" style="border-radius: 8px;">
                    <div class="d-flex justify-content-between py-1 border-bottom">
                        <span class="text-muted">Ngân hàng:</span> <strong>{{ $bankName }} (Quân Đội)</strong>
                    </div>
                    <div class="d-flex justify-content-between py-1 border-bottom">
                        <span class="text-muted">Số tài khoản:</span> <strong class="text-primary fs-6">{{ $bankAccount }}</strong>
                    </div>
                    <div class="d-flex justify-content-between py-1 border-bottom">
                        <span class="text-muted">Chủ tài khoản:</span> <strong>{{ $accountHolder }}</strong>
                    </div>
                    <div class="d-flex justify-content-between py-1 border-bottom">
                        <span class="text-muted">Số tiền nộp:</span> <strong class="text-success fs-6">{{ number_format($amount) }} đ</strong>
                    </div>
                    <div class="d-flex justify-content-between py-1">
                        <span class="text-muted">Cú pháp CK:</span> <strong class="text-danger">{{ $transferContent }}</strong>
                    </div>
                </div>
            </div>
        </div>

        {{-- Cột 2: Thông tin chi tiết & Form xác nhận thu --}}
        <div class="col-md-7">
            <div class="card p-3 shadow-sm border bg-white" style="border-radius: 10px;">
                <h6 class="fw-bold text-dark border-bottom pb-2 mb-3">
                    <i class="fa-solid fa-file-invoice text-primary me-2"></i>Thông tin Khoản thu & Xác nhận Kế toán
                </h6>

                <div class="table-responsive mb-3">
                    <table class="table table-bordered table-sm small align-middle mb-0">
                        <tbody>
                            <tr>
                                <th class="bg-light text-muted" style="width: 140px;">Mã phiếu thu:</th>
                                <td class="fw-bold text-primary">{{ $fee->receipt_number }}</td>
                            </tr>
                            <tr>
                                <th class="bg-light text-muted">Sinh viên:</th>
                                <td><strong>{{ $student->full_name }}</strong> (MSSV: <code>{{ $student->student_code }}</code>)</td>
                            </tr>
                            <tr>
                                <th class="bg-light text-muted">Lớp / Khóa:</th>
                                <td>{{ $student->studentClass ? $student->studentClass->name : 'K26 Chung' }}</td>
                            </tr>
                            <tr>
                                <th class="bg-light text-muted">Loại hình thu:</th>
                                <td><span class="badge {{ $fee->type_badge_color }} px-2 py-1">{{ $fee->type_label }}</span></td>
                            </tr>
                            <tr>
                                <th class="bg-light text-muted">Môn học / Học phần:</th>
                                <td><strong class="text-dark">{{ $fee->subject_name }}</strong> @if($fee->subject_code)(Mã: <code>{{ $fee->subject_code }}</code>)@endif</td>
                            </tr>
                            <tr>
                                <th class="bg-light text-muted">Định mức thu:</th>
                                <td>{{ $fee->credits }} Tín chỉ × {{ number_format($fee->unit_price) }} đ/TC = <strong class="text-success fs-6">{{ number_format($fee->total_amount) }} đ</strong></td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                {{-- Form Xác nhận nhận tiền --}}
                <form method="POST" action="{{ route('ke-toan.retake-fees.process-payment', $fee->id) }}">
                    @csrf
                    <div class="row g-2 mb-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-dark">Phương thức thực tế nhận: <span class="text-danger">*</span></label>
                            <select name="payment_method" class="form-select">
                                <option value="chuyen_khoan" {{ $fee->payment_method === 'chuyen_khoan' ? 'selected' : '' }}>📱 Chuyển khoản VietQR MB Bank</option>
                                <option value="tien_mat" {{ $fee->payment_method === 'tien_mat' ? 'selected' : '' }}>💵 Thu tiền mặt tại quầy</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-dark">Ngày thu tiền: <span class="text-danger">*</span></label>
                            <input type="datetime-local" name="payment_date" class="form-control" value="{{ now()->format('Y-m-d\TH:i') }}" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-bold text-dark">Ghi chú xác nhận:</label>
                        <input type="text" name="note" class="form-control form-control-sm" placeholder="Nhập ghi chú hoặc mã giao dịch ngân hàng..." value="{{ $fee->note }}">
                    </div>

                    <div class="d-flex gap-2 justify-content-end mt-4">
                        <a href="{{ route('ke-toan.retake-fees.index') }}" class="btn btn-secondary px-3">Để sau</a>
                        <button type="submit" class="btn btn-success fw-bold px-4 shadow-sm" style="height: 42px;">
                            <i class="fa-solid fa-circle-check me-1.5"></i> Xác nhận Đã Thu Tiền & In Phiếu (2 liên)
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
