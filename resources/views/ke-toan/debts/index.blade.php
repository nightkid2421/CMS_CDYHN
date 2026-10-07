@extends('layouts.admin')

@section('title', 'Quản lý Công nợ sinh viên')
@section('page-title', 'Phòng Kế hoạch Tài chính — Quản lý Công nợ sinh viên')
@section('breadcrumb')
    <a href="{{ route('dashboard') }}" class="text-decoration-none text-muted">Dashboard</a> / <a href="{{ route('ke-toan.index') }}" class="text-decoration-none text-muted">Phòng Kế hoạch Tài chính</a> / <span class="text-dark fw-semibold">Quản lý Công nợ sinh viên</span>
@endsection

@section('content')
<div class="container-fluid px-0">
    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
        <div>
            <h3 class="fw-bold mb-1 text-dark" style="font-size: 22px;">Quản Lý & Theo Dõi Công Nợ Sinh Viên</h3>
            <p class="text-muted small mb-0">Theo dõi nợ học phí theo kỳ, biến động học vụ (chuyển lớp, bảo lưu, thôi học), kiểm soát tuổi nợ</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('ke-toan.debts.generate') }}" class="btn btn-primary btn-sm px-3 fw-bold" style="background:#0284c7; border:none; height: 36px;">
                <i class="fa-solid fa-plus-circle me-1"></i> Phát sinh lệ phí kỳ mới
            </a>
            <a href="{{ route('ke-toan.notifications.index') }}" class="btn btn-warning text-dark btn-sm px-3 fw-bold" style="height: 36px;">
                <i class="fa-solid fa-bell me-1"></i> Gửi nhắc nợ
            </a>
        </div>
    </div>

    {{-- 4 Thẻ KPI --}}
    <div class="row g-3 mb-3">
        <div class="col-6 col-md-3">
            <div class="card p-3 shadow-sm border h-100 bg-white" style="border-radius: 8px;">
                <div class="text-muted small fw-semibold">SINH VIÊN ĐANG NỢ</div>
                <div class="fs-4 fw-bold text-primary mt-1">{{ number_format($stats['total_students_in_debt']) }} SV</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card p-3 shadow-sm border h-100 bg-white" style="border-radius: 8px;">
                <div class="text-muted small fw-semibold">TỔNG TIỀN ĐANG NỢ</div>
                <div class="fs-4 fw-bold text-danger mt-1">{{ number_format($stats['total_debt_amount']) }} đ</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card p-3 shadow-sm border h-100 bg-white" style="border-radius: 8px;">
                <div class="text-muted small fw-semibold">ĐÃ HOÀN THÀNH</div>
                <div class="fs-4 fw-bold text-success mt-1">{{ number_format($stats['completed_count']) }} khoản</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card p-3 shadow-sm border h-100 bg-white" style="border-radius: 8px;">
                <div class="text-muted small fw-semibold">KHOẢN NỢ QUÁ HẠN</div>
                <div class="fs-4 fw-bold text-warning mt-1" style="color:#d97706 !important;">{{ number_format($stats['overdue_count']) }} khoản</div>
            </div>
        </div>
    </div>

    {{-- Bộ lọc nâng cao --}}
    <div class="card p-3 shadow-sm border bg-white mb-3" style="border-radius: 10px;">
        <form method="GET" action="{{ route('ke-toan.debts.index') }}" class="row g-2 align-items-center">
            <div class="col-md-3">
                <input type="text" name="search" class="form-control form-control-sm" placeholder="Tìm MSSV, tên SV, CCCD..." value="{{ request('search') }}">
            </div>
            <div class="col-md-2">
                <select name="class_id" class="form-select form-select-sm">
                    <option value="">-- Lớp học --</option>
                    @foreach($classes as $cl)
                    <option value="{{ $cl->id }}" {{ request('class_id') == $cl->id ? 'selected' : '' }}>{{ $cl->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <select name="semester_number" class="form-select form-select-sm">
                    <option value="">-- Học kỳ --</option>
                    @for($i=1; $i<=6; $i++)
                    <option value="{{ $i }}" {{ request('semester_number') == $i ? 'selected' : '' }}>Học kỳ {{ $i }}</option>
                    @endfor
                </select>
            </div>
            <div class="col-md-2">
                <select name="status" class="form-select form-select-sm">
                    <option value="">-- Trạng thái nợ --</option>
                    <option value="chua_nop" {{ request('status') === 'chua_nop' ? 'selected' : '' }}>Chưa nộp</option>
                    <option value="con_no" {{ request('status') === 'con_no' ? 'selected' : '' }}>Còn nợ</option>
                    <option value="da_hoan_thanh" {{ request('status') === 'da_hoan_thanh' ? 'selected' : '' }}>Đã hoàn thành</option>
                    <option value="qua_han" {{ request('status') === 'qua_han' ? 'selected' : '' }}>Quá hạn</option>
                </select>
            </div>
            <div class="col-md-3 d-flex gap-2">
                <select name="debt_age" class="form-select form-select-sm">
                    <option value="">-- Tuổi nợ --</option>
                    <option value="7_days" {{ request('debt_age') === '7_days' ? 'selected' : '' }}>Quá hạn > 7 ngày</option>
                    <option value="14_days" {{ request('debt_age') === '14_days' ? 'selected' : '' }}>Quá hạn > 14 ngày</option>
                    <option value="30_days" {{ request('debt_age') === '30_days' ? 'selected' : '' }}>Quá hạn > 1 tháng</option>
                </select>
                <select name="student_status" class="form-select form-select-sm">
                    <option value="">-- Biến động học vụ --</option>
                    <option value="dang_hoc" {{ request('student_status') === 'dang_hoc' ? 'selected' : '' }}>Đang học</option>
                    <option value="bao_luu" {{ request('student_status') === 'bao_luu' ? 'selected' : '' }}>Bảo lưu</option>
                    <option value="thoi_hoc" {{ request('student_status') === 'thoi_hoc' ? 'selected' : '' }}>Thôi học</option>
                </select>
                <button type="submit" class="btn btn-primary btn-sm px-3 fw-bold" style="background:#0284c7; border:none;">
                    <i class="fa-solid fa-filter"></i>
                </button>
                <a href="{{ route('ke-toan.debts.index') }}" class="btn btn-outline-secondary btn-sm px-2">
                    <i class="fa-solid fa-rotate-left"></i>
                </a>
            </div>
        </form>
    </div>

    {{-- Bảng công nợ --}}
    <div class="card shadow-sm border bg-white mb-4" style="border-radius: 10px;">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 text-nowrap" style="font-size: 13px;">
                <thead style="background: #f8fafc; border-bottom: 2px solid #e2e8f0;">
                    <tr>
                        <th class="text-center" style="width: 45px;">STT</th>
                        <th>MSSV</th>
                        <th>Họ và tên & Biến động học vụ</th>
                        <th>Địa chỉ (2 cấp)</th>
                        <th>Lớp học</th>
                        <th>Khoản nợ / Kỳ</th>
                        <th class="text-end">Phải nộp</th>
                        <th class="text-end">Đã nộp</th>
                        <th class="text-end">Còn nợ</th>
                        <th class="text-center">Hạn nộp</th>
                        <th class="text-center">Trạng thái</th>
                        <th class="text-center">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($debts as $d)
                    @php 
                        $st = $d->student; 
                        $classHistory = $st ? $st->classHistory->where('transfer_type', 'chuyen_lop')->first() : null;
                        $reserveDecision = $st ? $st->decisions->where('decision_type_name', 'Bảo lưu')->first() : null;
                    @endphp
                    <tr>
                        <td class="text-center text-muted">{{ $loop->iteration }}</td>
                        <td><strong class="text-primary">{{ $st ? $st->student_code : '—' }}</strong></td>
                        <td>
                            <strong class="text-dark">{{ $st ? $st->full_name : '—' }}</strong>
                            {{-- Hiển thị Biến động học vụ: Chuyển lớp, bảo lưu, thôi học --}}
                            <div class="mt-1 d-flex flex-wrap gap-1">
                                @if($st && $st->status === 'bao_luu')
                                    <span class="badge bg-warning text-dark border py-1" title="Sinh viên bảo lưu">
                                        <i class="fa-solid fa-pause me-1"></i> Bảo lưu{{ $reserveDecision ? " (QĐ: {$reserveDecision->decision_number})" : '' }}
                                    </span>
                                @elseif($st && $st->status === 'thoi_hoc')
                                    <span class="badge bg-danger text-white border py-1">
                                        <i class="fa-solid fa-ban me-1"></i> Thôi học
                                    </span>
                                @endif

                                @if($classHistory && $classHistory->fromClass)
                                    <span class="badge bg-info-subtle text-info border py-1" title="Chuyển từ lớp cũ sang">
                                        <i class="fa-solid fa-arrow-right-arrow-left me-1"></i> Từ: {{ $classHistory->fromClass->name }}
                                    </span>
                                @endif
                            </div>
                        </td>
                        <td>
                            <span class="small text-secondary">
                                <i class="fa-solid fa-location-dot text-danger me-1"></i>{{ $st ? $st->formatted_address : '—' }}
                            </span>
                        </td>
                        <td><span class="badge bg-light text-dark border">{{ $d->studentClass ? $d->studentClass->name : '—' }}</span></td>
                        <td>
                            <span class="badge bg-primary-subtle text-primary border">Kỳ {{ $d->semester_number }}</span>
                            <span class="ms-1">{{ $d->title }}</span>
                        </td>
                        <td class="text-end fw-bold">{{ number_format($d->payable_amount) }} đ</td>
                        <td class="text-end text-success fw-bold">{{ number_format($d->paid_amount) }} đ</td>
                        <td class="text-end text-danger fw-bold fs-6">{{ number_format($d->remaining_amount) }} đ</td>
                        <td class="text-center text-muted">{{ $d->due_date ? $d->due_date->format('d/m/Y') : '—' }}</td>
                        <td class="text-center">
                            @if($d->status === 'da_hoan_thanh')
                                <span class="badge bg-success-subtle text-success border border-success-subtle">✓ Hoàn thành</span>
                            @elseif($d->status === 'qua_han')
                                <span class="badge bg-danger-subtle text-danger border border-danger-subtle">Quá hạn</span>
                            @else
                                <span class="badge bg-warning-subtle text-dark border border-warning-subtle">Còn nợ</span>
                            @endif
                        </td>
                        <td class="text-center">
                            @if($d->remaining_amount > 0)
                            <a href="{{ route('ke-toan.semester-fees.collect', $d->id) }}" class="btn btn-sm btn-primary py-1 px-2 fw-bold" style="background:#0284c7; border:none; font-size: 12px;">
                                <i class="fa-solid fa-hand-holding-dollar me-1"></i> Thu tiền
                            </a>
                            @else
                            <span class="badge bg-light text-muted border">Đã tất toán</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="12" class="text-center py-4 text-muted">Chưa có bản ghi công nợ nào thỏa mãn điều kiện lọc.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($debts->hasPages())
        <div class="card-footer bg-white py-2 border-top d-flex justify-content-end">
            {{ $debts->links('pagination::bootstrap-5') }}
        </div>
        @endif
    </div>
</div>
@endsection
