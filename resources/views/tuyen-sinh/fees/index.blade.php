@extends('layouts.admin')

@section('title', 'Thu học phí Nhập học (Mẫu 01-TT)')

@section('content')
<div class="content-header d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <div>
        <h1 class="page-title text-gradient"><i class="fa-solid fa-receipt text-warning me-2"></i>Thu học phí Nhập học (Mẫu 01-TT)</h1>
        <p class="text-muted mb-0">Liên thông Kế toán — Ghi nhận các khoản kinh phí đầu khóa, in Phiếu thu và tự động sinh MSSV</p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('tuyen-sinh.candidates.index') }}" class="btn btn-outline-primary fw-semibold">
            <i class="fa-solid fa-users me-1"></i> Danh sách Lead
        </a>
    </div>
</div>

{{-- Danh sách thí sinh chờ đóng học phí --}}
@if($pendingCandidates->isNotEmpty())
<div class="card p-4 shadow-sm mb-4 border-warning" style="background:#fffbeb; border-radius: 10px;">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="fw-bold mb-0 text-dark">
            <i class="fa-solid fa-user-clock text-warning me-2"></i>Thí sinh trúng tuyển chờ thu tiền nhập học ({{ $pendingCandidates->count() }})
        </h5>
    </div>

    <div class="row g-3">
        @foreach($pendingCandidates as $pc)
        <div class="col-md-4 col-sm-6">
            <div class="p-3 bg-white rounded-3 border shadow-sm h-100 d-flex flex-column justify-content-between">
                <div>
                    <div class="d-flex justify-content-between align-items-start mb-1">
                        <strong class="text-dark fs-6">{{ $pc->full_name }}</strong>
                        <span class="badge bg-primary-subtle text-primary border border-primary-subtle">{{ $pc->major_name }}</span>
                    </div>
                    <p class="small text-muted mb-2">
                        Mã HS: <code>{{ $pc->candidate_code }}</code> • SĐT: {{ $pc->phone }}
                    </p>
                </div>
                <a href="{{ route('tuyen-sinh.fees.show', $pc->id) }}" class="btn btn-warning w-100 fw-bold shadow-sm py-2" style="font-size: 13px;">
                    <i class="fa-solid fa-cash-register me-1"></i> Thu tiền & Cấp MSSV
                </a>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endif

{{-- Bảng lịch sử Phiếu thu nhập học --}}
<div class="card p-4 shadow-sm border-0" style="border-radius: 10px;">
    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
        <h5 class="fw-bold mb-0 text-primary"><i class="fa-solid fa-clock-rotate-left me-2"></i>Sổ Phiếu thu tiền Nhập học (Mẫu 01-TT)</h5>
        
        <form method="GET" action="{{ route('tuyen-sinh.fees.index') }}" class="d-flex gap-2">
            <input type="text" name="search" class="form-control form-control-sm" placeholder="Tìm số phiếu, MSSV, Họ tên..." value="{{ request('search') }}" style="min-width: 220px;">
            <button type="submit" class="btn btn-sm btn-primary px-3 fw-bold">Tìm kiếm</button>
        </form>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0" style="font-size: 13.5px;">
            <thead class="table-light" style="border-bottom: 2px solid #cbd5e1;">
                <tr>
                    <th class="py-3 text-center" style="width: 50px;">STT</th>
                    <th class="py-3" style="min-width: 140px;">Số Phiếu thu</th>
                    <th class="py-3" style="min-width: 200px;">Sinh viên / Thí sinh</th>
                    <th class="py-3 text-center" style="min-width: 140px;">Mã SV (HSSV)</th>
                    <th class="py-3" style="min-width: 140px;">Ngành học</th>
                    <th class="py-3 text-end" style="min-width: 130px;">Số tiền thu</th>
                    <th class="py-3 text-center" style="min-width: 120px;">Hình thức</th>
                    <th class="py-3" style="min-width: 130px;">Ngày thu</th>
                    <th class="py-3 text-center" style="min-width: 200px;">Thao tác In Phiếu</th>
                </tr>
            </thead>
            <tbody>
                @forelse($fees as $f)
                <tr>
                    <td class="text-center text-muted fw-semibold">{{ $loop->iteration + ($fees->currentPage()-1)*$fees->perPage() }}</td>
                    <td>
                        <a href="{{ route('tuyen-sinh.fees.receipt', $f->id) }}" class="fw-bold text-primary text-decoration-none" target="_blank">
                            {{ $f->receipt_number }}
                        </a>
                        @if($f->tuition_receipt_number)
                        <div class="small text-muted" style="font-size: 11px;">HP: {{ $f->tuition_receipt_number }}</div>
                        @endif
                    </td>
                    <td>
                        <div class="fw-bold text-dark">{{ $f->candidate ? $f->candidate->full_name : '—' }}</div>
                        <small class="text-muted d-block">{{ $f->candidate ? $f->candidate->phone : '' }}</small>
                    </td>
                    <td class="text-center">
                        @if($f->student)
                        <span class="badge bg-success text-white px-2.5 py-1 fw-bold fs-6">
                            <i class="fa-solid fa-graduation-cap me-1"></i>{{ $f->student->student_code }}
                        </span>
                        @else
                        <span class="text-muted small">—</span>
                        @endif
                    </td>
                    <td>
                        <span class="badge bg-light text-dark border px-2 py-1">{{ $f->candidate ? $f->candidate->major_name : '—' }}</span>
                    </td>
                    <td class="text-end">
                        <span class="fw-bold text-success" style="font-size: 15px;">{{ number_format($f->total_paid) }} đ</span>
                    </td>
                    <td class="text-center">
                        @if($f->payment_method === 'chuyen_khoan')
                        <span class="badge bg-info-subtle text-info border border-info-subtle px-2 py-1">Chuyển khoản</span>
                        @else
                        <span class="badge bg-light text-dark border px-2 py-1">Tiền mặt</span>
                        @endif
                    </td>
                    <td>
                        <div class="text-dark">{{ $f->payment_date ? $f->payment_date->format('d/m/Y') : '—' }}</div>
                        <small class="text-muted" style="font-size: 11px;">{{ $f->collector ? ($f->collector->full_name ?: $f->collector->username) : 'Kế toán' }}</small>
                    </td>
                    <td class="text-center">
                        <div class="d-flex gap-1.5 justify-content-center">
                            @if($f->tuition_paid)
                            <a href="{{ route('ke-toan.enrollment-fees.receipt-tuition', $f->id) }}" class="btn btn-sm btn-outline-primary fw-bold px-2 py-1 shadow-sm" target="_blank" title="In Phiếu Học Phí (2 liên)">
                                <i class="fa-solid fa-print me-1"></i> Phiếu HP (2L)
                            </a>
                            @endif
                            @if($f->other_fee_paid)
                            <a href="{{ route('ke-toan.enrollment-fees.receipt-other-fees', $f->id) }}" class="btn btn-sm btn-outline-success fw-bold px-2 py-1 shadow-sm" target="_blank" title="In Phiếu Lệ Phí (2 liên)">
                                <i class="fa-solid fa-print me-1"></i> Phiếu LP (2L)
                            </a>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="9" class="text-center text-muted py-5">
                        <i class="fa-solid fa-receipt fa-3x text-muted mb-3 opacity-50 d-block"></i>
                        <h6 class="fw-bold">Chưa có phiếu thu nhập học nào</h6>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($fees->hasPages())
    <div class="mt-4 d-flex justify-content-between align-items-center flex-wrap gap-2 border-top pt-3">
        <span class="text-muted small">Hiển thị {{ $fees->firstItem() }} - {{ $fees->lastItem() }} / {{ $fees->total() }} phiếu thu</span>
        {{ $fees->links('pagination::bootstrap-5') }}
    </div>
    @endif
</div>
@endsection
