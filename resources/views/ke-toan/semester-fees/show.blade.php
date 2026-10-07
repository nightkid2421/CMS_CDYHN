@extends('layouts.admin')

@section('title', 'Chi tiết Học phí: ' . ($student ? $student->full_name : 'Sinh viên'))
@section('page-title', 'Kế toán — Chi tiết Học phí Sinh viên')
@section('breadcrumb')
    <a href="{{ route('dashboard') }}" class="text-decoration-none text-muted">Dashboard</a> / 
    <a href="{{ route('ke-toan.semester-fees.index') }}" class="text-decoration-none text-muted">Thu học phí theo kỳ</a> / 
    <span class="text-dark fw-semibold">Chi tiết khoản thu</span>
@endsection

@section('content')
<div class="container-fluid px-0">
    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
        <div>
            <div class="d-flex align-items-center gap-2">
                <h4 class="fw-bold mb-0 text-dark">{{ $student ? $student->full_name : 'Sinh viên' }}</h4>
                <span class="badge bg-primary-subtle text-primary border border-primary-subtle fs-6">Học kỳ {{ $debt->semester_number }}</span>
                @if($student)
                <span class="badge bg-success text-white px-2.5 py-1 fw-bold fs-6">
                    <i class="fa-solid fa-graduation-cap me-1"></i>MSSV: {{ $student->student_code }}
                </span>
                @endif
            </div>
            <p class="text-muted small mb-0 mt-1">
                Lớp: <strong>{{ $student && $student->studentClass ? $student->studentClass->name : '—' }}</strong> • 
                SĐT: <strong>{{ $student ? $student->phone : '—' }}</strong> • 
                CCCD: <strong>{{ $student ? ($student->id_number ?: 'Chưa cập nhật') : '—' }}</strong>
            </p>
        </div>
        <div class="d-flex gap-2 flex-wrap">
            @if($debt->remaining_amount > 0)
            <a href="{{ route('ke-toan.semester-fees.collect', $debt->id) }}" class="btn btn-primary fw-bold px-3 py-2 shadow-sm" style="background:#4f46e5; border:none;">
                <i class="fa-solid fa-credit-card me-1.5"></i> Thu Học Phí Ngay (Còn nợ: {{ number_format($debt->remaining_amount) }} đ)
            </a>
            @endif
            <a href="{{ route('ke-toan.semester-fees.index', ['class_id' => $debt->class_id, 'semester_number' => $debt->semester_number]) }}" class="btn btn-outline-secondary px-3 py-2 bg-white fw-semibold shadow-sm">
                <i class="fa-solid fa-arrow-left me-1"></i> Quay lại danh sách lớp
            </a>
        </div>
    </div>

    <div class="row g-4 mb-4">
        {{-- Thẻ tổng quan công nợ --}}
        <div class="col-md-4">
            <div class="card p-3 shadow-sm border bg-white h-100" style="border-radius: 10px;">
                <div class="text-muted small fw-semibold text-uppercase">Mức học phí phải nộp</div>
                <div class="fs-4 fw-bold text-dark mt-1">{{ number_format($debt->payable_amount) }} đ</div>
                <div class="small text-muted mt-1">Định mức: {{ number_format($debt->original_amount) }} đ (Miễn giảm: {{ number_format($debt->discount_amount) }} đ)</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card p-3 shadow-sm border bg-white h-100" style="border-radius: 10px;">
                <div class="text-muted small fw-semibold text-uppercase">Đã nộp tích luỹ</div>
                <div class="fs-4 fw-bold text-success mt-1">{{ number_format($debt->paid_amount) }} đ</div>
                <div class="small text-muted mt-1">Trạng thái: 
                    @if($debt->status === 'da_hoan_thanh')
                        <span class="badge bg-success-subtle text-success">Đã hoàn thành 100%</span>
                    @else
                        <span class="badge bg-warning-subtle text-dark">Còn nợ học phí</span>
                    @endif
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card p-3 shadow-sm border bg-white h-100" style="border-radius: 10px;">
                <div class="text-muted small fw-semibold text-uppercase">Số tiền còn nợ</div>
                <div class="fs-4 fw-bold {{ $debt->remaining_amount > 0 ? 'text-danger' : 'text-muted' }} mt-1">
                    {{ number_format($debt->remaining_amount) }} đ
                </div>
                <div class="small text-muted mt-1">Hạn nộp: <strong>{{ $debt->due_date ? $debt->due_date->format('d/m/Y') : '—' }}</strong></div>
            </div>
        </div>
    </div>

    {{-- Lịch sử các lần đóng tiền --}}
    <div class="card shadow-sm border bg-white mb-4" style="border-radius: 10px; overflow: hidden;">
        <div class="card-header bg-light py-3 border-bottom d-flex justify-content-between align-items-center">
            <h6 class="fw-bold mb-0 text-dark">
                <i class="fa-solid fa-clock-rotate-left text-primary me-2"></i>Lịch sử các lần đóng tiền & Phiếu thu Mẫu 01-TT ({{ $debt->receipts->count() }} đợt)
            </h6>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" style="font-size: 13.5px;">
                <thead style="background: #f8fafc; border-bottom: 2px solid #e2e8f0;">
                    <tr>
                        <th class="text-center py-3" style="width: 50px;">STT</th>
                        <th class="py-3">Số Phiếu thu</th>
                        <th class="py-3">Thời gian nộp</th>
                        <th class="py-3">Nội dung thu</th>
                        <th class="py-3 text-end">Số tiền thu</th>
                        <th class="py-3 text-center">Hình thức</th>
                        <th class="py-3">Người lập phiếu</th>
                        <th class="py-3 text-center" style="width: 170px;">Thao tác in</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($debt->receipts as $r)
                    <tr>
                        <td class="text-center text-muted fw-semibold py-3">{{ $loop->iteration }}</td>
                        <td class="py-3">
                            <strong class="text-primary">{{ $r->receipt_number }}</strong>
                        </td>
                        <td class="py-3 text-muted">
                            {{ $r->collected_at ? $r->collected_at->format('H:i d/m/Y') : '—' }}
                        </td>
                        <td class="py-3">{{ $r->content }}</td>
                        <td class="py-3 text-end fw-bold text-success" style="font-size: 14.5px;">
                            {{ number_format($r->amount) }} đ
                        </td>
                        <td class="py-3 text-center">
                            @if($r->payment_method === 'chuyen_khoan')
                                <span class="badge bg-info-subtle text-info border border-info-subtle px-2 py-1">Chuyển khoản MB</span>
                            @else
                                <span class="badge bg-light text-dark border px-2 py-1">Tiền mặt</span>
                            @endif
                        </td>
                        <td class="py-3">
                            <small>{{ $r->collector ? ($r->collector->full_name ?: $r->collector->username) : 'Kế toán viên' }}</small>
                        </td>
                        <td class="py-3 text-center">
                            <a href="{{ route('ke-toan.receipts.print', $r->id) }}" class="btn btn-sm btn-outline-primary fw-bold px-3 py-1.5 shadow-sm" target="_blank" title="In Phiếu thu Mẫu 01-TT 2 liên A4">
                                <i class="fa-solid fa-print me-1"></i> In Phiếu (2L)
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center py-4 text-muted">Chưa có giao dịch thu tiền nào được ghi nhận.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
