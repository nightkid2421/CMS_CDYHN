@extends('layouts.admin')

@section('title', 'Thu học lại, thi lại — Kế toán')
@section('page-title', 'Kế toán — Thu học lại, thi lại, cải thiện điểm')
@section('breadcrumb')
    <a href="{{ route('dashboard') }}" class="text-decoration-none text-muted">Dashboard</a> / <a href="{{ route('ke-toan.index') }}" class="text-decoration-none text-muted">Phòng Kế hoạch Tài chính</a> / <span class="text-dark fw-semibold">Thu học lại, thi lại</span>
@endsection

@section('content')
<div class="container-fluid px-0">
    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
        <div>
            <h3 class="fw-bold mb-1 text-dark" style="font-size: 23px;">
                <i class="fa-solid fa-rotate-right text-primary me-2"></i>Thu Tiền Học Lại & Thi Lại (Từ Phòng Đào Tạo Chuyển Sang)
            </h3>
            <p class="text-muted mb-0" style="font-size: 13.5px;">
                Danh sách sinh viên do Phòng Đào tạo đánh dấu nợ môn chuyển sang • Thu qua VietQR MB Bank & Tiền mặt • Xuất Phiếu thu 2 liên A4
            </p>
        </div>
        <div class="d-flex gap-2 flex-wrap">
            <a href="{{ route('dao-tao.retakes.index') }}" 
               class="btn btn-outline-primary fw-bold px-3 shadow-sm bg-white" 
               style="height: 38px; display: inline-flex; align-items: center;"
               title="Xem danh sách xét điểm bên Phòng Đào tạo">
                <i class="fa-solid fa-graduation-cap me-1.5"></i> Sang Phòng Đào Tạo
            </a>
            <a href="{{ route('ke-toan.retake-fees.print-report', request()->all()) }}" 
               class="btn btn-outline-dark fw-bold px-3 shadow-sm bg-white" 
               target="_blank" 
               style="height: 38px; display: inline-flex; align-items: center;">
                <i class="fa-solid fa-print text-primary me-1.5"></i> In Bảng Kê Đợt Thu (A4)
            </a>
            <a href="{{ route('ke-toan.retake-fees.create') }}" 
               class="btn btn-primary fw-bold px-3 shadow-sm" 
               style="background:#0284c7; border:none; height: 38px; display: inline-flex; align-items: center;">
                <i class="fa-solid fa-plus me-1.5"></i> + Bổ sung phiếu thu
            </a>
        </div>
    </div>

    {{-- Banner Chỉ Dẫn Liên Thông --}}
    <div class="alert alert-info border-info-subtle shadow-sm p-3 mb-3 d-flex align-items-center justify-content-between flex-wrap gap-2" style="border-radius: 10px; background: #f0fdfa;">
        <div class="d-flex align-items-center gap-2">
            <div class="rounded-circle p-2 bg-info text-white d-flex align-items-center justify-content-center" style="width: 36px; height: 36px;">
                <i class="fa-solid fa-link"></i>
            </div>
            <div>
                <strong class="text-dark">Quy trình Liên thông Đào tạo ➔ Kế toán:</strong>
                <span class="text-muted d-block small">Khi Phòng Đào tạo rà soát điểm và đánh dấu sinh viên cần <strong>Thi lại</strong> hoặc <strong>Học lại</strong> môn học nào, hệ thống sẽ tự động chuyển danh sách và công nợ sang đây để Kế toán tiến hành thu tiền.</span>
            </div>
        </div>
        <div>
            <span class="badge bg-warning text-dark px-3 py-1.5 fw-bold fs-6">
                <i class="fa-solid fa-clock-rotate-left me-1"></i>Đang chờ thu: {{ $stats['count_pending'] }} khoản
            </span>
        </div>
    </div>

    {{-- 4 Thẻ KPI --}}
    <div class="row g-3 mb-3">
        <div class="col-6 col-md-3">
            <div class="card p-3 shadow-sm border h-100 bg-white" style="border-radius: 10px;">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-muted small fw-semibold text-uppercase">Thu tiền học lại</div>
                        <div class="fs-4 fw-bold text-primary mt-1">{{ number_format($stats['total_hoc_lai']) }} đ</div>
                    </div>
                    <div class="rounded-3 p-3 bg-primary-subtle text-primary">
                        <i class="fa-solid fa-book-open-reader fa-xl"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card p-3 shadow-sm border h-100 bg-white" style="border-radius: 10px;">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-muted small fw-semibold text-uppercase">Thu tiền thi lại</div>
                        <div class="fs-4 fw-bold text-warning mt-1" style="color: #d97706 !important;">{{ number_format($stats['total_thi_lai']) }} đ</div>
                    </div>
                    <div class="rounded-3 p-3 bg-warning-subtle text-warning">
                        <i class="fa-solid fa-file-signature fa-xl"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card p-3 shadow-sm border h-100 bg-white" style="border-radius: 10px;">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-muted small fw-semibold text-uppercase">Tổng thực thu</div>
                        <div class="fs-4 fw-bold text-success mt-1">{{ number_format($stats['total_collected']) }} đ</div>
                    </div>
                    <div class="rounded-3 p-3 bg-success-subtle text-success">
                        <i class="fa-solid fa-money-bill-wave fa-xl"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card p-3 shadow-sm border h-100 bg-white" style="border-radius: 10px;">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-muted small fw-semibold text-uppercase">Tiến độ thu tiền</div>
                        <div class="fs-4 fw-bold text-dark mt-1">
                            <span class="text-success">{{ $stats['count_collected'] }}</span> / <span class="text-muted fs-6">{{ $stats['count_collected'] + $stats['count_pending'] }} lượt</span>
                        </div>
                    </div>
                    <div class="rounded-3 p-3 bg-info-subtle text-info">
                        <i class="fa-solid fa-receipt fa-xl"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Bộ lọc tìm kiếm & Phân loại --}}
    <div class="card p-3 shadow-sm border bg-white mb-3" style="border-radius: 10px;">
        <form method="GET" action="{{ route('ke-toan.retake-fees.index') }}" class="row g-2 align-items-center">
            {{-- 1. Loại thu --}}
            <div class="col-md-2">
                <label class="form-label small fw-bold text-dark mb-1">Loại hình:</label>
                <select name="type" class="form-select form-select-sm" onchange="this.form.submit()">
                    <option value="all">-- Tất cả loại --</option>
                    <option value="thi_lai" {{ request('type') === 'thi_lai' ? 'selected' : '' }}>📝 Thi lại môn học</option>
                    <option value="hoc_lai" {{ request('type') === 'hoc_lai' ? 'selected' : '' }}>📚 Học lại môn học</option>
                    <option value="cai_thien" {{ request('type') === 'cai_thien' ? 'selected' : '' }}>📈 Học cải thiện điểm</option>
                </select>
            </div>

            {{-- 2. Khóa học --}}
            <div class="col-md-2">
                <label class="form-label small fw-bold text-dark mb-1">Khóa đào tạo:</label>
                <select name="batch_id" class="form-select form-select-sm" onchange="this.form.submit()">
                    <option value="all">-- Tất cả Khóa --</option>
                    @foreach($batches as $b)
                    <option value="{{ $b->id }}" {{ request('batch_id') == $b->id ? 'selected' : '' }}>{{ $b->name }}</option>
                    @endforeach
                </select>
            </div>

            {{-- 3. Lớp học --}}
            <div class="col-md-3">
                <label class="form-label small fw-bold text-dark mb-1">Lớp học theo ngành:</label>
                <select name="class_id" class="form-select form-select-sm" onchange="this.form.submit()">
                    <option value="all">-- Tất cả các Lớp --</option>
                    @foreach($classesByMajor as $mName => $mClasses)
                    <optgroup label="🎓 Khối ngành {{ $mName }}">
                        @foreach($mClasses as $cl)
                        <option value="{{ $cl->id }}" {{ request('class_id') == $cl->id ? 'selected' : '' }}>{{ $cl->name }} ({{ $cl->code }})</option>
                        @endforeach
                    </optgroup>
                    @endforeach
                </select>
            </div>

            {{-- 4. Trạng thái thu --}}
            <div class="col-md-2">
                <label class="form-label small fw-bold text-dark mb-1">Trạng thái thu:</label>
                <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
                    <option value="all">-- Tất cả trạng thái --</option>
                    <option value="chua_thu" {{ request('status') === 'chua_thu' ? 'selected' : '' }}>⏳ Chờ thu tiền (Mới chuyển)</option>
                    <option value="da_thu" {{ request('status') === 'da_thu' ? 'selected' : '' }}>✓ Đã thu tiền</option>
                    <option value="da_huy" {{ request('status') === 'da_huy' ? 'selected' : '' }}>Đã hủy</option>
                </select>
            </div>

            {{-- 5. Tìm kiếm nhanh --}}
            <div class="col-md-3">
                <label class="form-label small fw-bold text-dark mb-1">Tìm kiếm:</label>
                <div class="input-group input-group-sm">
                    <input type="text" name="search" class="form-control" placeholder="MSSV, tên, mã phiếu, môn..." value="{{ request('search') }}">
                    <button type="submit" class="btn btn-primary" style="background:#0284c7; border:none;"><i class="fa-solid fa-filter"></i></button>
                    @if(request()->hasAny(['type','batch_id','class_id','status','search']))
                    <a href="{{ route('ke-toan.retake-fees.index') }}" class="btn btn-outline-secondary" title="Xóa lọc"><i class="fa-solid fa-rotate-left"></i></a>
                    @endif
                </div>
            </div>
        </form>
    </div>

    {{-- BẢNG DANH SÁCH THU TIỀN HỌC LẠI / THI LẠI --}}
    <div class="card shadow-sm border bg-white mb-4" style="border-radius: 10px; overflow: hidden;">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" style="font-size: 13.5px;">
                <thead style="background: #f8fafc; border-bottom: 2px solid #cbd5e1;">
                    <tr>
                        <th class="text-center py-3" style="width: 50px;">STT</th>
                        <th class="py-3" style="min-width: 140px;">Mã phiếu thu</th>
                        <th class="py-3" style="min-width: 190px;">Sinh viên / MSSV</th>
                        <th class="py-3" style="min-width: 160px;">Khóa ➔ Lớp học</th>
                        <th class="text-center py-3" style="min-width: 120px;">Loại thu</th>
                        <th class="py-3" style="min-width: 200px;">Môn học chỉ định</th>
                        <th class="text-center py-3" style="min-width: 80px;">Số TC</th>
                        <th class="text-end py-3" style="min-width: 120px;">Số tiền</th>
                        <th class="text-center py-3" style="min-width: 110px;">Phương thức</th>
                        <th class="text-center py-3" style="min-width: 140px;">Trạng thái</th>
                        <th class="text-center py-3" style="min-width: 210px; background: #f1f5f9;">
                            <span class="fw-bold text-dark"><i class="fa-solid fa-cash-register text-primary me-1"></i>THAO TÁC KẾ TOÁN</span>
                        </th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @forelse($fees as $f)
                    @php
                        $st = $f->student;
                        $cl = $f->studentClass ?: ($st ? $st->studentClass : null);
                        $bt = $f->batch ?: ($st ? $st->batch : null);
                    @endphp
                    <tr>
                        {{-- 1. STT --}}
                        <td class="text-center text-muted fw-semibold py-3">
                            {{ $loop->iteration + ($fees->currentPage()-1)*$fees->perPage() }}
                        </td>

                        {{-- 2. Mã phiếu --}}
                        <td class="py-3">
                            <a href="{{ route('ke-toan.retake-fees.print', $f->id) }}" class="fw-bold text-primary text-decoration-none" target="_blank" title="Xem phiếu thu">
                                {{ $f->receipt_number }}
                            </a>
                            <div class="small text-muted" style="font-size: 11px;">
                                @if($f->payment_date)
                                    Đã thu: {{ $f->payment_date->format('d/m/Y H:i') }}
                                @else
                                    Nhận: {{ $f->created_at->format('d/m/Y H:i') }}
                                @endif
                            </div>
                        </td>

                        {{-- 3. Sinh viên --}}
                        <td class="py-3">
                            <div class="fw-bold text-dark" style="font-size: 14.5px;">{{ $st ? $st->full_name : '—' }}</div>
                            <div class="d-flex align-items-center gap-1.5 mt-0.5">
                                <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-1.5 py-0.5 fw-bold" style="font-size: 11px;">
                                    {{ $st ? $st->student_code : '—' }}
                                </span>
                                <small class="text-muted"><i class="fa-solid fa-phone me-1 small"></i>{{ $st ? $st->phone : '' }}</small>
                            </div>
                        </td>

                        {{-- 4. Khóa & Lớp --}}
                        <td class="py-3">
                            @if($cl)
                                <div class="fw-semibold text-dark">{{ $cl->name }}</div>
                                <div class="small text-muted mt-0.5"><span class="badge bg-light text-secondary border">{{ $bt ? $bt->code : 'K26' }}</span> • {{ $cl->major_name }}</div>
                            @else
                                <span class="badge bg-warning-subtle text-dark border border-warning-subtle px-2 py-1 fw-bold">
                                    {{ $bt ? $bt->code : 'K26' }} Chung
                                </span>
                            @endif
                        </td>

                        {{-- 5. Loại thu --}}
                        <td class="text-center py-3">
                            <span class="badge {{ $f->type_badge_color }} px-2.5 py-1.5 fw-bold" style="font-size: 12px;">
                                @if($f->type === 'thi_lai')
                                <i class="fa-solid fa-file-signature me-1"></i>Thi lại
                                @elseif($f->type === 'hoc_lai')
                                <i class="fa-solid fa-book-open-reader me-1"></i>Học lại
                                @else
                                <i class="fa-solid fa-arrow-trend-up me-1"></i>Cải thiện
                                @endif
                            </span>
                        </td>

                        {{-- 6. Tên môn học --}}
                        <td class="py-3">
                            <div class="fw-bold text-dark" style="font-size: 13.5px;">{{ $f->subject_name }}</div>
                            <div class="small text-muted">
                                @if($f->subject_code)<code>{{ $f->subject_code }}</code> • @endif
                                <span>{{ $f->session_name ?: 'Đợt 1' }}</span>
                            </div>
                        </td>

                        {{-- 7. Số tín chỉ --}}
                        <td class="text-center py-3 fw-bold text-dark">
                            {{ $f->credits }} TC
                        </td>

                        {{-- 8. Số tiền --}}
                        <td class="text-end py-3 fw-bold text-success" style="font-size: 14.5px;">
                            {{ number_format($f->total_amount) }} đ
                        </td>

                        {{-- 9. Phương thức --}}
                        <td class="text-center py-3">
                            @if($f->payment_method === 'chuyen_khoan')
                            <span class="badge bg-info-subtle text-info border border-info-subtle px-2 py-1">
                                <i class="fa-solid fa-qrcode me-1"></i>VietQR Bank
                            </span>
                            @else
                            <span class="badge bg-light text-dark border px-2 py-1">
                                <i class="fa-solid fa-money-bill-1 me-1"></i>Tiền mặt
                            </span>
                            @endif
                        </td>

                        {{-- 10. Trạng thái --}}
                        <td class="text-center py-3">
                            @if($f->status === 'da_thu')
                                <span class="badge bg-success-subtle text-success border border-success-subtle px-2.5 py-1.5 fw-bold">
                                    <i class="fa-solid fa-circle-check me-1"></i>Đã thu tiền
                                </span>
                            @elseif($f->status === 'chua_thu')
                                <span class="badge bg-warning-subtle text-dark border border-warning-subtle px-2.5 py-1.5 fw-bold">
                                    <i class="fa-regular fa-clock me-1 text-warning-emphasis"></i>Chờ thu tiền
                                </span>
                            @else
                                <span class="badge bg-danger-subtle text-danger border border-danger-subtle px-2.5 py-1.5 fw-bold">
                                    Đã hủy
                                </span>
                            @endif
                        </td>

                        {{-- 11. THAO TÁC KẾ TOÁN --}}
                        <td class="text-center py-3" style="background: #f8fafc;">
                            <div class="d-flex gap-1.5 justify-content-center flex-wrap">
                                {{-- Nút Thu tiền nếu chưa thu --}}
                                @if($f->status === 'chua_thu')
                                <a href="{{ route('ke-toan.retake-fees.collect', $f->id) }}" 
                                   class="btn btn-sm text-white fw-bold px-3 py-1.5 shadow-sm" 
                                   style="background: #4f46e5; border-radius: 6px; font-size: 12.5px;" 
                                   title="Thu tiền nhanh (VietQR MB Bank / Tiền mặt)">
                                    <i class="fa-solid fa-credit-card me-1.5"></i> Thu Tiền
                                </a>
                                @endif

                                {{-- Nút In Phiếu Thu (2 liên A4) --}}
                                @if($f->status === 'da_thu')
                                <a href="{{ route('ke-toan.retake-fees.print', $f->id) }}" 
                                   class="btn btn-sm btn-outline-primary fw-bold px-2.5 py-1.5 bg-white shadow-sm" 
                                   style="border-radius: 6px; font-size: 12px;" 
                                   target="_blank" 
                                   title="In Phiếu thu tiền Mẫu 01-TT (2 liên A4)">
                                    <i class="fa-solid fa-print text-primary me-1"></i> In Phiếu (2L)
                                </a>
                                @endif

                                {{-- Nút Hủy nếu cần --}}
                                @if($f->status !== 'da_huy')
                                <button type="button" class="btn btn-sm btn-outline-danger px-2 py-1.5 bg-white shadow-sm" 
                                        data-bs-toggle="modal" data-bs-target="#cancelModal{{ $f->id }}" 
                                        style="border-radius: 6px; font-size: 12px;" title="Hủy phiếu thu">
                                    <i class="fa-solid fa-trash-can"></i>
                                </button>
                                @endif
                            </div>

                            {{-- Modal Hủy Phiếu --}}
                            @if($f->status !== 'da_huy')
                            <div class="modal fade text-start" id="cancelModal{{ $f->id }}" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <form method="POST" action="{{ route('ke-toan.retake-fees.cancel', $f->id) }}">
                                            @csrf
                                            <div class="modal-header">
                                                <h6 class="modal-title fw-bold text-danger">
                                                    <i class="fa-solid fa-triangle-exclamation me-1.5"></i>Xác nhận hủy phiếu thu: {{ $f->receipt_number }}
                                                </h6>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">
                                                <p class="small text-muted mb-2">
                                                    Bạn có chắc chắn muốn hủy phiếu thu tiền {{ $f->type_label }} của sinh viên <strong>{{ $st ? $st->full_name : '' }}</strong> số tiền <strong>{{ number_format($f->total_amount) }} đ</strong>?
                                                </p>
                                                <div class="mb-3">
                                                    <label class="form-label small fw-bold">Lý do hủy phiếu:</label>
                                                    <textarea name="cancel_reason" class="form-control form-control-sm" rows="2" placeholder="Nhập lý do hủy phiếu..." required></textarea>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Đóng</button>
                                                <button type="submit" class="btn btn-danger btn-sm fw-bold">Xác nhận hủy</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="11" class="text-center py-5 text-muted">
                            <i class="fa-solid fa-receipt fa-3x text-muted mb-3 d-block opacity-50"></i>
                            <h6 class="fw-bold">Chưa có bản ghi thu học lại, thi lại nào từ Phòng Đào tạo chuyển sang</h6>
                            <p class="small text-muted mb-0">Khi Phòng Đào tạo đánh dấu sinh viên cần thi lại/học lại môn học, danh sách sẽ tự động xuất hiện tại đây.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($fees->hasPages())
        <div class="card-footer bg-white py-3 border-top d-flex justify-content-between align-items-center flex-wrap gap-2">
            <span class="text-muted small">
                Hiển thị <strong>{{ $fees->firstItem() }}</strong> - <strong>{{ $fees->lastItem() }}</strong> / <strong>{{ $fees->total() }}</strong> lượt thu
            </span>
            <div>
                {{ $fees->links('pagination::bootstrap-5') }}
            </div>
        </div>
        @endif
    </div>
</div>
@endsection
