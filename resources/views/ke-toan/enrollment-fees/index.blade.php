@extends('layouts.admin')

@section('title', 'Thu học phí nhập học — Kế toán')
@section('page-title', 'Kế toán — Thu học phí nhập học')
@section('breadcrumb')
    <a href="{{ route('dashboard') }}" class="text-decoration-none text-muted">Dashboard</a> / <span class="text-muted">Kế toán - Tài chính</span> / <span class="text-dark fw-semibold">Thu học phí nhập học</span>
@endsection

@section('content')
<div class="container-fluid px-0">
    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
        <div>
            <h3 class="fw-bold mb-1 text-dark" style="font-size: 23px;">
                <i class="fa-solid fa-cash-register text-primary me-2"></i>Thu Học Phí & Lệ Phí Nhập Học Đầu Khóa 2026
            </h3>
            <p class="text-muted mb-0" style="font-size: 13.5px;">
                Học phí Kỳ I thu qua Ngân hàng (VietQR MB Bank) • 8 Khoản Lệ phí thu tại bàn Kế toán • Đóng 1 trong 2 khoản tự động cấp MSSV & chuyển HSSV
            </p>
        </div>
    </div>

    {{-- 4 Thẻ KPI --}}
    <div class="row g-3 mb-4">
        <div class="col-6 col-md-3">
            <div class="card p-3 shadow-sm border h-100 bg-white" style="border-radius: 10px; border-color: #e2e8f0 !important;">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-muted small fw-semibold text-uppercase">Tổng thí sinh dự tuyển</div>
                        <div class="fs-4 fw-bold text-dark mt-1">{{ number_format($stats['total_candidates']) }}</div>
                    </div>
                    <div class="rounded-3 p-3 bg-primary-subtle text-primary">
                        <i class="fa-solid fa-users-viewfinder fa-xl"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card p-3 shadow-sm border h-100 bg-white" style="border-radius: 10px; border-color: #e2e8f0 !important;">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-muted small fw-semibold text-uppercase">Đã nộp học phí (Bank)</div>
                        <div class="fs-4 fw-bold text-indigo mt-1" style="color: #4f46e5 !important;">{{ number_format($stats['tuition_paid_count']) }}</div>
                    </div>
                    <div class="rounded-3 p-3 text-indigo" style="background: #e0e7ff; color: #4f46e5;">
                        <i class="fa-solid fa-building-columns fa-xl"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card p-3 shadow-sm border h-100 bg-white" style="border-radius: 10px; border-color: #e2e8f0 !important;">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-muted small fw-semibold text-uppercase">Đã thu lệ phí</div>
                        <div class="fs-4 fw-bold text-primary mt-1">{{ number_format($stats['other_fee_paid_count']) }}</div>
                    </div>
                    <div class="rounded-3 p-3 bg-info-subtle text-info">
                        <i class="fa-solid fa-receipt fa-xl"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card p-3 shadow-sm border h-100 bg-white" style="border-radius: 10px; border-color: #e2e8f0 !important;">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-muted small fw-semibold text-uppercase">Tổng thực thu đầu khóa</div>
                        <div class="fs-4 fw-bold text-success mt-1">{{ number_format($stats['total_collected']) }} đ</div>
                    </div>
                    <div class="rounded-3 p-3 bg-success-subtle text-success">
                        <i class="fa-solid fa-money-bill-wave fa-xl"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Bộ lọc tìm kiếm --}}
    <div class="card p-3 shadow-sm border bg-white mb-3" style="border-radius: 10px; border-color: #e2e8f0 !important;">
        <form method="GET" action="{{ route('ke-toan.enrollment-fees.index') }}" class="row g-2 align-items-center">
            <div class="col-md-3">
                <div class="input-group input-group-sm">
                    <span class="input-group-text bg-light"><i class="fa-solid fa-magnifying-glass text-muted"></i></span>
                    <input type="text" name="search" class="form-control" placeholder="Tìm tên, SĐT, Mã HS, CCCD, MSSV..." value="{{ request('search') }}">
                </div>
            </div>
            <div class="col-md-2">
                <select name="major_name" class="form-select form-select-sm">
                    <option value="">-- Tất cả 5 ngành --</option>
                    @foreach($majors as $m)
                    <option value="{{ $m }}" {{ request('major_name') === $m ? 'selected' : '' }}>{{ $m }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <select name="tuition_status" class="form-select form-select-sm">
                    <option value="">-- Học phí Bank --</option>
                    <option value="paid" {{ request('tuition_status') === 'paid' ? 'selected' : '' }}>✓ Đã nộp Bank</option>
                    <option value="unpaid" {{ request('tuition_status') === 'unpaid' ? 'selected' : '' }}>Chưa nộp Bank</option>
                </select>
            </div>
            <div class="col-md-2">
                <select name="other_fee_status" class="form-select form-select-sm">
                    <option value="">-- Lệ phí đầu khóa --</option>
                    <option value="paid" {{ request('other_fee_status') === 'paid' ? 'selected' : '' }}>✓ Đã thu lệ phí</option>
                    <option value="unpaid" {{ request('other_fee_status') === 'unpaid' ? 'selected' : '' }}>Chưa thu lệ phí</option>
                </select>
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-primary btn-sm px-3 fw-bold flex-grow-1" style="background:#0284c7; border:none;">
                    <i class="fa-solid fa-filter me-1"></i> Lọc dữ liệu
                </button>
                <a href="{{ route('ke-toan.enrollment-fees.index') }}" class="btn btn-outline-secondary btn-sm px-2.5 bg-white" title="Đặt lại bộ lọc">
                    <i class="fa-solid fa-rotate-left"></i>
                </a>
            </div>
        </form>
    </div>

    {{-- Bảng danh sách thí sinh --}}
    <div class="card shadow-sm border bg-white mb-4" style="border-radius: 10px; border-color: #e2e8f0 !important; overflow: hidden;">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" style="font-size: 13.5px;">
                <thead style="background: #f8fafc; border-bottom: 2px solid #cbd5e1;">
                    <tr>
                        <th class="text-center py-3" style="width: 50px;">STT</th>
                        <th class="py-3" style="min-width: 210px;">Thí sinh / Sinh viên</th>
                        <th class="py-3" style="min-width: 140px;">SĐT / CCCD</th>
                        <th class="py-3" style="min-width: 140px;">Ngành đào tạo</th>
                        <th class="text-center py-3" style="min-width: 110px;">Tư vấn viên</th>
                        <th class="text-center py-3" style="min-width: 150px;">Học phí Kỳ I (Bank)</th>
                        <th class="text-center py-3" style="min-width: 150px;">Lệ phí đầu khóa</th>
                        <th class="text-end py-3" style="min-width: 130px;">Tổng đã nộp</th>
                        <th class="text-center py-3" style="min-width: 290px; background: #f1f5f9;">
                            <span class="fw-bold text-dark"><i class="fa-solid fa-cash-register text-primary me-1"></i>THAO TÁC KẾ TOÁN</span>
                        </th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @forelse($candidates as $c)
                    @php
                        $fee = $c->admissionFee;
                        $hasTuition = $fee && $fee->tuition_paid;
                        $hasOtherFees = $fee && $fee->other_fee_paid;
                        $hasAnyFee = $fee && ($hasTuition || $hasOtherFees);
                        $isFullyPaid = $hasTuition && $hasOtherFees;
                        $student = $fee ? $fee->student : null;
                        $feeConfig = \App\Models\AdmissionFee::getFeeConfigByMajor($c->major_name);
                    @endphp
                    <tr>
                        {{-- 1. STT --}}
                        <td class="text-center text-muted fw-semibold py-3">
                            {{ $loop->iteration + ($candidates->currentPage()-1)*$candidates->perPage() }}
                        </td>

                        {{-- 2. Thí sinh / Sinh viên --}}
                        <td class="py-3">
                            <div class="fw-bold text-dark" style="font-size: 14.5px;">{{ $c->full_name }}</div>
                            <div class="d-flex align-items-center gap-1 mt-1 flex-wrap">
                                <small class="text-muted">Mã HS: <code>{{ $c->candidate_code ?: "TS{$c->id}" }}</code></small>
                                @if($student)
                                <span class="badge bg-success text-white px-2 py-0.5 fw-bold" style="font-size: 11px;">
                                    <i class="fa-solid fa-graduation-cap me-1"></i>MSSV: {{ $student->student_code }}
                                </span>
                                @endif
                            </div>
                        </td>

                        {{-- 3. SĐT / CCCD --}}
                        <td class="py-3">
                            <div class="fw-semibold text-dark">
                                <i class="fa-solid fa-phone text-muted me-1 small"></i>{{ $c->phone }}
                            </div>
                            <div class="small text-muted mt-0.5" style="font-size: 11.5px;">
                                CCCD: {{ $c->id_number ?: 'Chưa cập nhật' }}
                            </div>
                        </td>

                        {{-- 4. Ngành học --}}
                        <td class="py-3">
                            <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-2 py-1 fw-bold" style="font-size: 12px;">
                                {{ $c->major_name ?: 'Dược' }}
                            </span>
                            <div class="small text-muted mt-1" style="font-size: 11px;">
                                Định mức: <strong>{{ number_format($feeConfig['total_fee']) }} đ</strong>
                            </div>
                        </td>

                        {{-- 5. Tư vấn viên --}}
                        <td class="text-center py-3">
                            @if($c->assignedUser)
                            <span class="badge bg-light text-dark border px-2 py-1" style="font-size: 11.5px;">
                                <i class="fa-solid fa-user-tie text-secondary me-1"></i>{{ $c->assignedUser->username }}
                            </span>
                            @else
                            <span class="badge bg-light text-muted border px-2 py-1" style="font-size: 11px;">Chưa chia</span>
                            @endif
                        </td>

                        {{-- 6. Trạng thái Học phí Kỳ I (Bank MB) - Gọn gàng không hiện tiền --}}
                        <td class="text-center py-3">
                            @if($hasTuition)
                                <span class="badge bg-success-subtle text-success border border-success-subtle px-2.5 py-1.5 fw-bold d-inline-block" style="font-size: 12px;">
                                    <i class="fa-solid fa-circle-check me-1"></i>ĐÃ NỘP BANK
                                    @if($fee->tuition_paid_at)
                                    <span class="d-block small text-muted fw-normal mt-0.5" style="font-size: 11px;">{{ $fee->tuition_paid_at->format('d/m/Y') }}</span>
                                    @endif
                                </span>
                            @else
                                <span class="badge bg-warning-subtle text-dark border border-warning-subtle px-2.5 py-1.5 fw-bold d-inline-block" style="font-size: 12px;">
                                    <i class="fa-regular fa-clock me-1 text-warning-emphasis"></i>CHƯA NỘP BANK
                                </span>
                            @endif
                        </td>

                        {{-- 7. Trạng thái 8 khoản Lệ phí - Gọn gàng không hiện tiền --}}
                        <td class="text-center py-3">
                            @if($hasOtherFees)
                                <span class="badge bg-success-subtle text-success border border-success-subtle px-2.5 py-1.5 fw-bold d-inline-block" style="font-size: 12px;">
                                    <i class="fa-solid fa-circle-check me-1"></i>ĐÃ THU LỆ PHÍ
                                    @if($fee->other_fee_paid_at)
                                    <span class="d-block small text-muted fw-normal mt-0.5" style="font-size: 11px;">{{ $fee->other_fee_paid_at->format('d/m/Y') }}</span>
                                    @endif
                                </span>
                            @else
                                <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle px-2.5 py-1.5 fw-bold d-inline-block" style="font-size: 12px;">
                                    <i class="fa-regular fa-clock me-1"></i>CHƯA THU
                                </span>
                            @endif
                        </td>

                        {{-- 8. Tổng thực thu đã nộp --}}
                        <td class="text-end py-3">
                            <div class="fw-bold text-success" style="font-size: 15px;">
                                {{ $fee ? number_format($fee->total_paid) . ' đ' : '0 đ' }}
                            </div>
                            @if($isFullyPaid)
                            <span class="badge bg-success text-white px-2 py-0.5" style="font-size: 10.5px;">Đủ 100%</span>
                            @elseif($hasTuition || $hasOtherFees)
                            <span class="badge bg-warning text-dark px-2 py-0.5" style="font-size: 10.5px;">Nộp 1 phần</span>
                            @else
                            <span class="badge bg-light text-muted border px-2 py-0.5" style="font-size: 10.5px;">Chưa nộp</span>
                            @endif
                        </td>

                        {{-- 9. KHỐI THAO TÁC KẾ TOÁN (TÁCH BIỆT THU/IN HỌC PHÍ VÀ LỆ PHÍ) --}}
                        <td class="text-center py-3" style="background: #f8fafc;">
                            <div class="d-flex flex-column gap-2">
                                {{-- Hàng 1: Nút Thu/In Học Phí & Nút Thu/In Lệ Phí --}}
                                <div class="d-flex gap-2 justify-content-center">
                                    {{-- Cụm Học phí Bank --}}
                                    @if(!$hasTuition)
                                    <a href="{{ route('ke-toan.enrollment-fees.collect-tuition', $c->id) }}" 
                                       class="btn btn-sm text-white fw-bold px-3 py-2 shadow-sm flex-fill" 
                                       style="background: #4f46e5; border-radius: 6px; font-size: 12.5px;" 
                                       title="Xác nhận thí sinh chuyển khoản Học phí Kỳ 1 qua MB Bank">
                                        <i class="fa-solid fa-building-columns me-1.5"></i> Thu Học Phí Bank
                                    </a>
                                    @else
                                    <a href="{{ route('ke-toan.enrollment-fees.receipt-tuition', $fee->id) }}" 
                                       class="btn btn-sm btn-outline-primary fw-bold px-2.5 py-2 flex-fill bg-white shadow-sm" 
                                       style="border-radius: 6px; font-size: 12px;" 
                                       target="_blank" 
                                       title="In Phiếu thu Học phí Kỳ 1 (2 liên A4)">
                                        <i class="fa-solid fa-print text-primary me-1.5"></i> In Phiếu Học Phí (2 liên)
                                    </a>
                                    @endif

                                    {{-- Cụm Lệ phí đầu khóa --}}
                                    @if(!$hasOtherFees)
                                    <a href="{{ route('ke-toan.enrollment-fees.collect-other-fees', $c->id) }}" 
                                       class="btn btn-sm text-white fw-bold px-3 py-2 shadow-sm flex-fill" 
                                       style="background: #0284c7; border-radius: 6px; font-size: 12.5px;" 
                                       title="Thu 8 khoản Lệ phí đầu khóa tại bàn Kế toán">
                                        <i class="fa-solid fa-receipt me-1.5"></i> Thu Lệ Phí
                                    </a>
                                    @else
                                    <a href="{{ route('ke-toan.enrollment-fees.receipt-other-fees', $fee->id) }}" 
                                       class="btn btn-sm btn-outline-success fw-bold px-2.5 py-2 flex-fill bg-white shadow-sm" 
                                       style="border-radius: 6px; font-size: 12px;" 
                                       target="_blank" 
                                       title="In Phiếu thu 8 khoản Lệ phí đầu khóa (2 liên A4)">
                                        <i class="fa-solid fa-print text-success me-1.5"></i> In Phiếu Lệ Phí (2 liên)
                                    </a>
                                    @endif
                                </div>

                                {{-- Hàng 2: NÚT HỒ SƠ TÀI CHÍNH (RỘNG RÃI, RÕ RÀNG) --}}
                                <div>
                                    <a href="{{ route('ke-toan.enrollment-fees.show', $c->id) }}" 
                                       class="btn btn-sm btn-outline-secondary fw-semibold px-3 py-1.5 bg-white shadow-sm w-100" 
                                       style="border-radius: 6px; font-size: 12px;" 
                                       title="Xem toàn bộ lịch sử thu chi & hồ sơ tài chính thí sinh">
                                        <i class="fa-solid fa-eye me-1.5"></i> Xem hồ sơ tài chính & chi tiết
                                    </a>
                                </div>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" class="text-center py-5 text-muted">
                            <i class="fa-solid fa-inbox fa-3x text-muted mb-3 d-block opacity-50"></i>
                            <h6 class="fw-bold">Không tìm thấy thí sinh nào phù hợp</h6>
                            <p class="small text-muted mb-0">Thử thay đổi từ khóa tìm kiếm hoặc bỏ chọn các bộ lọc trạng thái</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($candidates->hasPages())
        <div class="card-footer bg-white py-3 border-top d-flex justify-content-between align-items-center flex-wrap gap-2">
            <span class="text-muted small">
                Hiển thị <strong>{{ $candidates->firstItem() }}</strong> - <strong>{{ $candidates->lastItem() }}</strong> trong tổng số <strong>{{ $candidates->total() }}</strong> thí sinh
            </span>
            <div>
                {{ $candidates->links('pagination::bootstrap-5') }}
            </div>
        </div>
        @endif
    </div>
</div>
@endsection
