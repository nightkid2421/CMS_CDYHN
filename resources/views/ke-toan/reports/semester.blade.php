@extends('layouts.admin')

@section('title', 'Báo cáo Tài chính theo Học kỳ')
@section('page-title', 'Phòng Kế hoạch Tài chính — Báo cáo chi tiết theo Học kỳ')
@section('breadcrumb')
    <a href="{{ route('dashboard') }}" class="text-decoration-none text-muted">Dashboard</a> / 
    <a href="{{ route('ke-toan.index') }}" class="text-decoration-none text-muted">Phòng Kế hoạch Tài chính</a> / 
    <a href="{{ route('ke-toan.reports.index') }}" class="text-decoration-none text-muted">Báo cáo tài chính</a> / 
    <span class="text-dark fw-semibold">Báo cáo theo học kỳ</span>
@endsection

@section('content')
<div class="container-fluid px-0">
    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
        <div>
            <h3 class="fw-bold mb-1 text-dark" style="font-size: 22px;">
                <i class="fa-solid fa-chart-column text-primary me-2"></i>Báo Cáo Tài Chính Chi Tiết Theo Học Kỳ & Khóa
            </h3>
            <p class="text-muted small mb-0">
                Bóc tách chi tiết doanh thu và tỷ lệ thu hồi công nợ từng học kỳ (Kỳ 1 ➔ Kỳ 6) của từng khóa (K24, K25, K26)
            </p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('ke-toan.reports.semester.export', request()->all()) }}" class="btn btn-success btn-sm px-3 fw-bold shadow-sm" style="height: 36px; display:inline-flex; align-items:center;">
                <i class="fa-solid fa-file-excel me-1.5"></i> Xuất Excel (.xlsx)
            </a>
            <a href="{{ route('ke-toan.reports.index') }}" class="btn btn-outline-secondary btn-sm px-3 bg-white">
                <i class="fa-solid fa-arrow-left me-1"></i> Quay lại
            </a>
        </div>
    </div>

    {{-- 4 Thẻ KPI Tổng hợp --}}
    <div class="row g-3 mb-3">
        <div class="col-6 col-md-3">
            <div class="card p-3 shadow-sm border h-100 bg-white" style="border-radius: 8px;">
                <div class="text-muted small fw-semibold">TỔNG SINH VIÊN</div>
                <div class="fs-4 fw-bold text-primary mt-1">{{ number_format($summary['total_students']) }} SV</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card p-3 shadow-sm border h-100 bg-white" style="border-radius: 8px;">
                <div class="text-muted small fw-semibold">TỔNG PHẢI THU</div>
                <div class="fs-4 fw-bold text-dark mt-1">{{ number_format($summary['total_payable']) }} đ</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card p-3 shadow-sm border h-100 bg-white" style="border-radius: 8px;">
                <div class="text-muted small fw-semibold">THỰC THU (ĐÃ THU)</div>
                <div class="fs-4 fw-bold text-success mt-1">{{ number_format($summary['total_paid']) }} đ</div>
                <small class="text-success fw-bold">Đạt {{ $summary['rate'] }}% kế hoạch</small>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card p-3 shadow-sm border h-100 bg-white" style="border-radius: 8px;">
                <div class="text-muted small fw-semibold">CÔNG NỢ CÒN LẠI</div>
                <div class="fs-4 fw-bold text-danger mt-1">{{ number_format($summary['total_remaining']) }} đ</div>
            </div>
        </div>
    </div>

    {{-- Bộ lọc Khóa & Kỳ --}}
    <div class="card p-3 shadow-sm border bg-white mb-3" style="border-radius: 10px;">
        <form method="GET" action="{{ route('ke-toan.reports.semester') }}" class="row g-2 align-items-center">
            <div class="col-md-4">
                <select name="batch_id" class="form-select form-select-sm" onchange="this.form.submit()">
                    <option value="">-- Tất cả các Khóa học --</option>
                    @foreach($batches as $b)
                    <option value="{{ $b->id }}" {{ $selectedBatchId == $b->id ? 'selected' : '' }}>{{ $b->name }} ({{ $b->code }})</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4">
                <select name="semester_number" class="form-select form-select-sm" onchange="this.form.submit()">
                    <option value="">-- Tất cả các Học kỳ (Kỳ 1 -> 6) --</option>
                    @for($i=1; $i<=6; $i++)
                    <option value="{{ $i }}" {{ $selectedSemester == $i ? 'selected' : '' }}>Học kỳ {{ $i }}</option>
                    @endfor
                </select>
            </div>
            <div class="col-md-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary btn-sm px-3 fw-bold flex-grow-1" style="background:#0284c7; border:none;">
                    <i class="fa-solid fa-filter me-1"></i> Xem báo cáo
                </button>
                <a href="{{ route('ke-toan.reports.semester') }}" class="btn btn-outline-secondary btn-sm px-2">
                    <i class="fa-solid fa-rotate-left"></i>
                </a>
            </div>
        </form>
    </div>

    <div class="row g-3 mb-4">
        {{-- Bảng 1: Bóc tách theo từng Học kỳ --}}
        <div class="col-lg-7">
            <div class="card shadow-sm border bg-white h-100" style="border-radius: 10px;">
                <div class="card-header bg-white py-3 border-bottom">
                    <h6 class="card-title mb-0 fw-bold text-dark">
                        <i class="fa-solid fa-list-ol text-primary me-2"></i> Doanh thu bóc tách theo Học kỳ
                    </h6>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0 text-nowrap" style="font-size: 13px;">
                        <thead style="background:#f8fafc;">
                            <tr>
                                <th>Học kỳ</th>
                                <th class="text-center">Số SV</th>
                                <th class="text-end">Phải thu</th>
                                <th class="text-end">Đã thu</th>
                                <th class="text-end">Còn nợ</th>
                                <th class="text-center">Tỷ lệ</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($bySemester as $sem)
                            <tr>
                                <td><strong>{{ $sem['semester_name'] }}</strong></td>
                                <td class="text-center">{{ number_format($sem['count']) }}</td>
                                <td class="text-end fw-semibold">{{ number_format($sem['payable']) }} đ</td>
                                <td class="text-end text-success fw-bold">{{ number_format($sem['paid']) }} đ</td>
                                <td class="text-end text-danger fw-bold">{{ number_format($sem['remaining']) }} đ</td>
                                <td class="text-center">
                                    <div class="progress" style="height: 16px;">
                                        <div class="progress-bar bg-success font-monospace" style="width: {{ min(100, $sem['rate']) }}%; font-size: 10px;">
                                            {{ $sem['rate'] }}%
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- Bảng 2: Bóc tách theo từng Khóa --}}
        <div class="col-lg-5">
            <div class="card shadow-sm border bg-white h-100" style="border-radius: 10px;">
                <div class="card-header bg-white py-3 border-bottom">
                    <h6 class="card-title mb-0 fw-bold text-dark">
                        <i class="fa-solid fa-graduation-cap text-info me-2"></i> Tỷ lệ thu hồi theo Khóa học
                    </h6>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0 text-nowrap" style="font-size: 13px;">
                        <thead style="background:#f8fafc;">
                            <tr>
                                <th>Khóa học</th>
                                <th class="text-end">Đã thu</th>
                                <th class="text-end">Còn nợ</th>
                                <th class="text-center">Thu hồi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($byBatch as $bb)
                            <tr>
                                <td><strong>{{ $bb['batch']->name }}</strong> ({{ $bb['batch']->code }})</td>
                                <td class="text-end text-success fw-bold">{{ number_format($bb['paid']) }} đ</td>
                                <td class="text-end text-danger fw-bold">{{ number_format($bb['remaining']) }} đ</td>
                                <td class="text-center">
                                    <span class="badge {{ $bb['rate'] >= 80 ? 'bg-success' : ($bb['rate'] >= 50 ? 'bg-warning text-dark' : 'bg-danger') }}">
                                        {{ $bb['rate'] }}%
                                    </span>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    {{-- Bảng chi tiết sinh viên công nợ theo kỳ --}}
    <div class="card shadow-sm border bg-white mb-4" style="border-radius: 10px;">
        <div class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center">
            <h6 class="card-title mb-0 fw-bold text-dark">
                <i class="fa-solid fa-users text-primary me-2"></i> Danh sách sinh viên chi tiết (Hiển thị 50 bản ghi đầu tiên)
            </h6>
            <span class="badge bg-light text-dark border">Tổng {{ $allDebts->count() }} bản ghi</span>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 text-nowrap" style="font-size: 12.5px;">
                <thead style="background:#f8fafc;">
                    <tr>
                        <th class="text-center" style="width: 40px;">STT</th>
                        <th>MSSV</th>
                        <th>Họ và tên</th>
                        <th>Địa chỉ (2 cấp)</th>
                        <th>Lớp học</th>
                        <th>Học kỳ</th>
                        <th class="text-end">Phải nộp</th>
                        <th class="text-end">Đã nộp</th>
                        <th class="text-end">Còn nợ</th>
                        <th class="text-center">Trạng thái</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($allDebts->take(50) as $idx => $d)
                    @php $st = $d->student; @endphp
                    <tr>
                        <td class="text-center text-muted">{{ $idx + 1 }}</td>
                        <td><strong class="text-primary">{{ $st ? $st->student_code : '—' }}</strong></td>
                        <td><strong class="text-dark">{{ $st ? $st->full_name : '—' }}</strong></td>
                        <td>
                            <small class="text-secondary">
                                <i class="fa-solid fa-location-dot text-danger me-1"></i>{{ $st ? $st->formatted_address : '—' }}
                            </small>
                        </td>
                        <td><span class="badge bg-light text-dark border">{{ $d->studentClass ? $d->studentClass->name : '—' }}</span></td>
                        <td><span class="badge bg-primary-subtle text-primary border">Kỳ {{ $d->semester_number }}</span></td>
                        <td class="text-end">{{ number_format($d->payable_amount) }} đ</td>
                        <td class="text-end text-success fw-bold">{{ number_format($d->paid_amount) }} đ</td>
                        <td class="text-end text-danger fw-bold">{{ number_format($d->remaining_amount) }} đ</td>
                        <td class="text-center">
                            @if($d->status === 'da_hoan_thanh')
                                <span class="badge bg-success-subtle text-success border border-success-subtle">✓ Hoàn thành</span>
                            @elseif($d->status === 'qua_han')
                                <span class="badge bg-danger-subtle text-danger border border-danger-subtle">Quá hạn</span>
                            @else
                                <span class="badge bg-warning-subtle text-dark border border-warning-subtle">Còn nợ</span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
