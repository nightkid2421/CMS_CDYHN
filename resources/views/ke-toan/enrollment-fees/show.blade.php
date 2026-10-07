@extends('layouts.admin')

@section('title', 'Hồ sơ tài chính thí sinh — ' . $candidate->full_name)
@section('page-title', 'Kế toán — Hồ sơ tài chính thí sinh')
@section('breadcrumb')
    <a href="{{ route('dashboard') }}" class="text-decoration-none text-muted">Dashboard</a> / 
    <a href="{{ route('ke-toan.enrollment-fees.index') }}" class="text-decoration-none text-muted">Thu học phí nhập học</a> / 
    <span class="text-dark fw-semibold">Chi tiết thí sinh</span>
@endsection

@section('content')
<div class="container-fluid px-0">
    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
        <div>
            <div class="d-flex align-items-center gap-2">
                <h4 class="fw-bold mb-0 text-dark">{{ $candidate->full_name }}</h4>
                <span class="badge bg-primary-subtle text-primary border border-primary-subtle fs-6">{{ $feeConfig['major_name'] }}</span>
                @if($fee && $fee->student)
                <span class="badge bg-success text-white px-2.5 py-1 fw-bold fs-6">
                    <i class="fa-solid fa-graduation-cap me-1"></i>MSSV: {{ $fee->student->student_code }}
                </span>
                @endif
            </div>
            <p class="text-muted small mb-0 mt-1">Mã hồ sơ: <code>{{ $candidate->candidate_code ?: "TS{$candidate->id}" }}</code> • Số CCCD: <strong>{{ $candidate->id_number ?: 'Chưa cập nhật' }}</strong> • Định mức trọn gói: <strong>{{ number_format($feeConfig['total_fee']) }} đ</strong></p>
        </div>
        <div class="d-flex gap-2 flex-wrap">
            <a href="{{ route('ke-toan.enrollment-fees.index') }}" class="btn btn-outline-secondary px-3 py-2 bg-white fw-semibold shadow-sm">
                <i class="fa-solid fa-arrow-left me-1"></i> Quay lại danh sách
            </a>
        </div>
    </div>

    {{-- Khối nút thao tác nhanh (To, rõ ràng: Học phí & Lệ phí riêng biệt) --}}
    <div class="card p-3 shadow-sm border bg-white mb-4" style="border-radius: 10px;">
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
            <div class="d-flex align-items-center gap-2">
                <i class="fa-solid fa-bolt text-warning fa-xl"></i>
                <div>
                    <strong class="text-dark">Các thao tác Kế toán sẵn có cho thí sinh này:</strong>
                    <div class="small text-muted">Bấm trực tiếp để thực hiện nghiệp vụ thu tiền hoặc in phiếu 2 liên</div>
                </div>
            </div>
            <div class="d-flex gap-2 flex-wrap">
                {{-- Thao tác 1: Học phí --}}
                @if(!$fee || !$fee->tuition_paid)
                <a href="{{ route('ke-toan.enrollment-fees.collect-tuition', $candidate->id) }}" class="btn btn-indigo text-white fw-bold px-3 py-2 shadow-sm" style="background:#4f46e5;">
                    <i class="fa-solid fa-building-columns me-1"></i> Thu Học Phí Bank ({{ number_format($feeConfig['tuition_fee']) }} đ)
                </a>
                @else
                <a href="{{ route('ke-toan.enrollment-fees.receipt-tuition', $fee->id) }}" class="btn btn-outline-primary fw-bold px-3 py-2 bg-white shadow-sm" target="_blank">
                    <i class="fa-solid fa-print me-1"></i> In Phiếu Thu Học Phí (2 liên)
                </a>
                @endif

                {{-- Thao tác 2: Lệ phí --}}
                @if(!$fee || !$fee->other_fee_paid)
                <a href="{{ route('ke-toan.enrollment-fees.collect-other-fees', $candidate->id) }}" class="btn btn-info text-white fw-bold px-3 py-2 shadow-sm" style="background:#0284c7;">
                    <i class="fa-solid fa-receipt me-1"></i> Thu Lệ Phí (2.850.000 đ)
                </a>
                @else
                <a href="{{ route('ke-toan.enrollment-fees.receipt-other-fees', $fee->id) }}" class="btn btn-outline-success fw-bold px-3 py-2 bg-white shadow-sm" target="_blank">
                    <i class="fa-solid fa-print me-1"></i> In Phiếu Thu Lệ Phí (2 liên)
                </a>
                @endif
            </div>
        </div>
    </div>

    <div class="row g-4">
        {{-- Cột 1: Thông tin Thí sinh --}}
        <div class="col-lg-6">
            <div class="card p-4 shadow-sm border bg-white h-100" style="border-radius: 10px;">
                <h6 class="fw-bold text-dark border-bottom pb-2 mb-3">
                    <i class="fa-solid fa-user me-2 text-primary"></i>Thông tin Thí sinh & Hồ sơ tuyển sinh
                </h6>
                <table class="table table-sm table-borderless mb-0" style="font-size: 13.5px;">
                    <tr><td class="text-muted" style="width: 38%;">Họ và tên:</td><td class="fw-bold text-dark fs-6">{{ $candidate->full_name }}</td></tr>
                    <tr><td class="text-muted">Ngày sinh:</td><td>{{ $candidate->birth_date ? \Carbon\Carbon::parse($candidate->birth_date)->format('d/m/Y') : '—' }}</td></tr>
                    <tr><td class="text-muted">Giới tính:</td><td>{{ $candidate->gender === 'nam' ? 'Nam' : 'Nữ' }}</td></tr>
                    <tr><td class="text-muted">Số CCCD:</td><td class="fw-bold text-dark">{{ $candidate->id_number ?: 'Chưa cập nhật' }}</td></tr>
                    <tr><td class="text-muted">Điện thoại liên hệ:</td><td><a href="tel:{{ $candidate->phone }}" class="text-dark fw-bold text-decoration-none">{{ $candidate->phone }}</a></td></tr>
                    <tr><td class="text-muted">Email:</td><td>{{ $candidate->email ?: '—' }}</td></tr>
                    <tr><td class="text-muted">Địa chỉ thường trú:</td><td>{{ $candidate->address ?: $candidate->province }}</td></tr>
                    <tr><td class="text-muted">Ngành đăng ký:</td><td><strong class="text-primary">{{ $feeConfig['major_name'] }}</strong></td></tr>
                    <tr><td class="text-muted">Cán bộ TVV phụ trách:</td><td><span class="badge bg-light text-dark border">{{ $candidate->assignedUser ? $candidate->assignedUser->username : 'Chưa chia' }}</span></td></tr>
                </table>
            </div>
        </div>

        {{-- Cột 2: Tình hình Tài chính & Hồ sơ HSSV --}}
        <div class="col-lg-6">
            <div class="card p-4 shadow-sm border bg-white h-100" style="border-radius: 10px;">
                <h6 class="fw-bold text-dark border-bottom pb-2 mb-3">
                    <i class="fa-solid fa-file-invoice-dollar me-2 text-success"></i>Tình hình Tài chính & Hồ sơ HSSV
                </h6>

                {{-- Thẻ trạng thái tổng quát --}}
                <div class="p-3 rounded-3 mb-3 border {{ ($fee && $fee->tuition_paid && $fee->other_fee_paid) ? 'bg-success-subtle border-success-subtle' : (($fee && ($fee->tuition_paid || $fee->other_fee_paid)) ? 'bg-info-subtle border-info-subtle' : 'bg-warning-subtle border-warning-subtle') }}">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="fw-bold fs-6 {{ ($fee && $fee->tuition_paid && $fee->other_fee_paid) ? 'text-success' : 'text-dark' }}">
                                @if($fee && $fee->tuition_paid && $fee->other_fee_paid)
                                    <i class="fa-solid fa-circle-check me-1 text-success"></i> ĐÃ HOÀN TẤT 100% KINH PHÍ NHẬP HỌC
                                @elseif($fee && ($fee->tuition_paid || $fee->other_fee_paid))
                                    <i class="fa-solid fa-triangle-exclamation me-1 text-primary"></i> ĐÃ NỘP 1 PHẦN KINH PHÍ (ĐÃ CẤP MSSV)
                                @else
                                    <i class="fa-regular fa-clock me-1 text-warning"></i> CHƯA NỘP KINH PHÍ ĐẦU KHÓA
                                @endif
                            </div>
                            <div class="small mt-1">
                                Tổng đã nộp: <strong class="fs-5 text-success">{{ $fee ? number_format($fee->total_paid) : '0' }} đ</strong> / Định mức: {{ number_format($feeConfig['total_fee']) }} đ
                            </div>
                        </div>
                    </div>
                </div>

                <table class="table table-sm table-borderless mb-0" style="font-size: 13.5px;">
                    <tr>
                        <td class="text-muted" style="width: 42%;">Học phí Kỳ I (Bank):</td>
                        <td>
                            @if($fee && $fee->tuition_paid)
                                <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1 fw-bold">✓ Đã nộp ({{ number_format($fee->tuition_fee) }} đ)</span>
                            @else
                                <span class="badge bg-warning-subtle text-dark border border-warning-subtle px-2 py-1">⏳ Chưa nộp ({{ number_format($feeConfig['tuition_fee']) }} đ)</span>
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <td class="text-muted">8 Khoản Lệ phí (2.850k):</td>
                        <td>
                            @if($fee && $fee->other_fee_paid)
                                <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1 fw-bold">✓ Đã thu (2.850.000 đ)</span>
                            @else
                                <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle px-2 py-1">⏳ Chưa thu (2.850.000 đ)</span>
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <td class="text-muted">Mã số sinh viên (HSSV):</td>
                        <td>
                            @if($fee && $fee->student)
                                <strong class="text-primary fs-6">{{ $fee->student->student_code }}</strong> 
                                <span class="badge bg-success ms-1">Đang học / Chờ xếp lớp</span>
                            @else
                                <span class="text-muted">Sẽ tự động cấp ngay khi thu 1 trong 2 khoản</span>
                            @endif
                        </td>
                    </tr>
                    @if($fee)
                    <tr>
                        <td class="text-muted">Mã số Phiếu thu:</td>
                        <td><strong class="text-dark">{{ $fee->receipt_number ?: '—' }}</strong></td>
                    </tr>
                    <tr>
                        <td class="text-muted">Thời gian thu tiền:</td>
                        <td>{{ $fee->payment_date ? $fee->payment_date->format('H:i d/m/Y') : '—' }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted">Người lập phiếu:</td>
                        <td>{{ $fee->collector ? ($fee->collector->full_name ?: $fee->collector->username) : 'Kế toán viên' }}</td>
                    </tr>
                    @endif
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
