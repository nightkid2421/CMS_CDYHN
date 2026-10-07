@extends('layouts.admin')

@section('title', 'Thu học phí theo Khóa - Ngành - Lớp')
@section('page-title', 'Kế toán — Thu học phí theo Khóa - Ngành - Lớp')
@section('breadcrumb')
    <a href="{{ route('dashboard') }}" class="text-decoration-none text-muted">Dashboard</a> / <span class="text-muted">Kế toán - Tài chính</span> / <span class="text-dark fw-semibold">Thu học phí theo Khóa - Lớp</span>
@endsection

@section('content')
<div class="container-fluid px-0">
    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
        <div>
            <h3 class="fw-bold mb-1 text-dark" style="font-size: 23px;">
                <i class="fa-solid fa-graduation-cap text-indigo me-2" style="color:#4f46e5;"></i>Thu Học Phí Sinh Viên: Khóa ➔ Ngành ➔ Lớp
            </h3>
            <p class="text-muted mb-0" style="font-size: 13.5px;">
                Quản lý thu học phí theo phân cấp logic: Khóa học ➔ Danh sách K26 chung (chưa phân lớp) & Lớp chuyên ngành
            </p>
        </div>
        <div class="d-flex gap-2 flex-wrap">
            @if(is_numeric($classFilter) && $classFilter > 0)
            <a href="{{ route('ke-toan.semester-fees.print-class-report', ['class_id' => $classFilter, 'semester_number' => request('semester_number', 1)]) }}" 
               class="btn btn-outline-dark fw-bold px-3 shadow-sm bg-white" 
               target="_blank" 
               style="height: 38px; display: inline-flex; align-items: center;">
                <i class="fa-solid fa-print text-primary me-1.5"></i> In Bảng Kê Lớp (A4)
            </a>
            @endif
            <a href="{{ route('ke-toan.debts.generate') }}" 
               class="btn btn-primary fw-bold px-3 shadow-sm" 
               style="background:#0284c7; border:none; height: 38px; display: inline-flex; align-items: center;">
                <i class="fa-solid fa-plus-circle me-1.5"></i> Phát sinh học phí kỳ mới
            </a>
        </div>
    </div>

    {{-- 1. THANH CHỌN KHÓA HỌC (BATCH TABS) --}}
    <div class="card p-2 shadow-sm border bg-white mb-3" style="border-radius: 10px;">
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
            <div class="d-flex align-items-center gap-2">
                <span class="text-muted fw-bold small text-uppercase me-2"><i class="fa-solid fa-layer-group text-primary me-1"></i>Chọn Khóa đào tạo:</span>
                <div class="btn-group btn-group-sm flex-wrap" role="group">
                    @foreach($batches as $b)
                    <a href="{{ route('ke-toan.semester-fees.index', array_merge(request()->except(['page']), ['batch_id' => $b->id, 'class_filter' => 'all'])) }}" 
                       class="btn {{ ($selectedBatch && $selectedBatch->id == $b->id) ? 'btn-primary fw-bold shadow-sm' : 'btn-outline-secondary bg-white' }}"
                       style="{{ ($selectedBatch && $selectedBatch->id == $b->id) ? 'background:#4f46e5; border-color:#4f46e5;' : '' }}">
                        <i class="fa-solid fa-bookmark me-1"></i>{{ $b->name }}
                        <span class="badge bg-white text-dark ms-1.5">{{ $b->students_count ?? $b->students()->count() }} SV</span>
                    </a>
                    @endforeach
                </div>
            </div>
            @if($unassignedStudentsCount > 0)
            <div>
                <a href="{{ route('ke-toan.semester-fees.index', array_merge(request()->except(['page']), ['batch_id' => $selectedBatch?->id, 'class_filter' => 'unassigned'])) }}" 
                   class="btn btn-sm btn-outline-warning text-dark fw-bold px-3 py-1.5 shadow-sm {{ $classFilter === 'unassigned' ? 'active bg-warning-subtle' : 'bg-white' }}" 
                   style="border-color: #f59e0b;">
                    <i class="fa-solid fa-user-clock text-warning me-1.5"></i>
                    {{ $selectedBatch ? $selectedBatch->code : 'K26' }} Chung: <strong>{{ $unassignedStudentsCount }} SV chưa phân lớp</strong>
                </a>
            </div>
            @endif
        </div>
    </div>

    {{-- 2. BỘ LỌC PHÂN CẤP (KHÓA -> NGÀNH -> LỚP -> HỌC KỲ) --}}
    <div class="card p-3 shadow-sm border bg-white mb-3" style="border-radius: 10px;">
        <form method="GET" action="{{ route('ke-toan.semester-fees.index') }}" class="row g-2 align-items-center">
            <input type="hidden" name="batch_id" value="{{ $selectedBatch?->id }}">

            {{-- Phân cấp Lớp / Danh sách K26 chung --}}
            <div class="col-md-4">
                <label class="form-label small fw-bold text-dark mb-1">Khóa ➔ Ngành ➔ Lớp học:</label>
                <select name="class_filter" class="form-select form-select-sm" onchange="this.form.submit()" style="font-weight: 500;">
                    <option value="all" {{ $classFilter === 'all' ? 'selected' : '' }}>
                        🌐 Toàn bộ {{ $selectedBatch ? $selectedBatch->name : 'Khóa' }} (Tất cả các ngành & lớp)
                    </option>
                    
                    <option value="unassigned" {{ $classFilter === 'unassigned' ? 'selected' : '' }} style="color: #b45309; font-weight: bold; background: #fef3c7;">
                        📋 [{{ $selectedBatch ? $selectedBatch->code : 'K26' }} CHUNG] Sinh viên chưa phân lớp ({{ $unassignedStudentsCount }} SV)
                    </option>

                    {{-- Nhóm theo Ngành đào tạo --}}
                    @foreach($classesByMajor as $majorName => $majorClasses)
                    <optgroup label="🎓 Khối ngành: {{ $majorName }}">
                        @foreach($majorClasses as $cl)
                        <option value="{{ $cl->id }}" {{ (string)$classFilter === (string)$cl->id ? 'selected' : '' }}>
                            &nbsp;&nbsp;↳ Lớp: {{ $cl->name }} ({{ $cl->code }}) — {{ $cl->students_count }} SV
                        </option>
                        @endforeach
                    </optgroup>
                    @endforeach
                </select>
            </div>

            {{-- Học kỳ (Kỳ 1 -> Kỳ 6) --}}
            <div class="col-md-2">
                <label class="form-label small fw-bold text-dark mb-1">Học kỳ:</label>
                <select name="semester_number" class="form-select form-select-sm" onchange="this.form.submit()">
                    <option value="">-- Tất cả Học kỳ --</option>
                    @for($i=1; $i<=6; $i++)
                    <option value="{{ $i }}" {{ request('semester_number') == $i ? 'selected' : '' }}>Học kỳ {{ $i }}</option>
                    @endfor
                </select>
            </div>

            {{-- Trạng thái nộp tiền --}}
            <div class="col-md-2">
                <label class="form-label small fw-bold text-dark mb-1">Trạng thái:</label>
                <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
                    <option value="">-- Tất cả trạng thái --</option>
                    <option value="chua_nop" {{ request('status') === 'chua_nop' ? 'selected' : '' }}>Chưa nộp</option>
                    <option value="con_no" {{ request('status') === 'con_no' ? 'selected' : '' }}>Còn nợ</option>
                    <option value="da_hoan_thanh" {{ request('status') === 'da_hoan_thanh' ? 'selected' : '' }}>✓ Đã hoàn thành</option>
                    <option value="qua_han" {{ request('status') === 'qua_han' ? 'selected' : '' }}>Quá hạn</option>
                </select>
            </div>

            {{-- Tìm kiếm nhanh --}}
            <div class="col-md-3">
                <label class="form-label small fw-bold text-dark mb-1">Tìm kiếm sinh viên:</label>
                <div class="input-group input-group-sm">
                    <span class="input-group-text bg-light"><i class="fa-solid fa-magnifying-glass text-muted"></i></span>
                    <input type="text" name="search" class="form-control" placeholder="Tìm MSSV, họ tên, SĐT..." value="{{ request('search') }}">
                </div>
            </div>

            <div class="col-md-1 d-flex align-items-end" style="margin-top: 24px;">
                <button type="submit" class="btn btn-primary btn-sm w-100 fw-bold" style="background:#0284c7; border:none;" title="Lọc dữ liệu">
                    <i class="fa-solid fa-filter"></i>
                </button>
            </div>
        </form>
    </div>

    {{-- BREADCRUMB PHÂN CẤP HIỆN TẠI & TIẾN ĐỘ --}}
    <div class="alert alert-light border shadow-sm d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3" style="border-radius: 10px; background: #f8fafc;">
        <div class="d-flex align-items-center gap-2 flex-wrap">
            <span class="text-muted small fw-bold text-uppercase">Đang xem:</span>
            <span class="badge bg-indigo text-white px-2.5 py-1" style="background:#4f46e5;">
                <i class="fa-solid fa-layer-group me-1"></i>{{ $selectedBatch ? $selectedBatch->name : 'Khóa K26' }}
            </span>
            <i class="fa-solid fa-chevron-right text-muted small"></i>
            
            @if($classFilter === 'unassigned')
                <span class="badge bg-warning text-dark px-2.5 py-1 fw-bold fs-6">
                    <i class="fa-solid fa-users text-dark me-1"></i>[K26 CHUNG] Danh sách SV chưa phân lớp (Chờ xếp lớp)
                </span>
            @elseif($selectedClass)
                <span class="badge bg-info-subtle text-info border border-info-subtle px-2.5 py-1 fw-bold">
                    Ngành: {{ $selectedClass->major_name }}
                </span>
                <i class="fa-solid fa-chevron-right text-muted small"></i>
                <span class="badge bg-primary text-white px-2.5 py-1 fw-bold fs-6">
                    <i class="fa-solid fa-chalkboard-user me-1"></i>Lớp: {{ $selectedClass->name }} ({{ $selectedClass->code }})
                </span>
            @else
                <span class="badge bg-secondary-subtle text-dark px-2.5 py-1">
                    Toàn bộ các Lớp & Ngành
                </span>
            @endif

            @if(request('semester_number'))
            <i class="fa-solid fa-chevron-right text-muted small"></i>
            <span class="badge bg-light text-dark border px-2 py-1">
                Học kỳ {{ request('semester_number') }}
            </span>
            @endif
        </div>

        @if($classProgress && $selectedClass)
        <div class="small text-muted">
            Tiến độ lớp: <strong class="text-success">{{ $classProgress['completed_students'] }}</strong> / {{ $classProgress['total_students'] }} SV hoàn thành (<strong>{{ $classProgress['percent'] }}%</strong>)
        </div>
        @endif
    </div>

    {{-- 4 Thẻ KPI Kế toán --}}
    <div class="row g-3 mb-3">
        <div class="col-6 col-md-3">
            <div class="card p-3 shadow-sm border h-100 bg-white" style="border-radius: 10px;">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-muted small fw-semibold text-uppercase">Tổng phải thu</div>
                        <div class="fs-4 fw-bold text-dark mt-1">{{ number_format($stats['total_payable']) }} đ</div>
                    </div>
                    <div class="rounded-3 p-3 bg-primary-subtle text-primary">
                        <i class="fa-solid fa-calculator fa-xl"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card p-3 shadow-sm border h-100 bg-white" style="border-radius: 10px;">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-muted small fw-semibold text-uppercase">Đã thu thực tế</div>
                        <div class="fs-4 fw-bold text-success mt-1">{{ number_format($stats['total_paid']) }} đ</div>
                    </div>
                    <div class="rounded-3 p-3 bg-success-subtle text-success">
                        <i class="fa-solid fa-money-bill-trend-up fa-xl"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card p-3 shadow-sm border h-100 bg-white" style="border-radius: 10px;">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-muted small fw-semibold text-uppercase">Còn nợ học phí</div>
                        <div class="fs-4 fw-bold text-danger mt-1">{{ number_format($stats['total_remaining']) }} đ</div>
                    </div>
                    <div class="rounded-3 p-3 bg-danger-subtle text-danger">
                        <i class="fa-solid fa-hand-holding-dollar fa-xl"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card p-3 shadow-sm border h-100 bg-white" style="border-radius: 10px;">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-muted small fw-semibold text-uppercase">Khoản nợ quá hạn</div>
                        <div class="fs-4 fw-bold text-warning mt-1" style="color:#d97706 !important;">{{ number_format($stats['overdue_count']) }} khoản</div>
                    </div>
                    <div class="rounded-3 p-3 bg-warning-subtle text-warning">
                        <i class="fa-solid fa-triangle-exclamation fa-xl"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- BẢNG DANH SÁCH CÔNG NỢ & THU TIỀN --}}
    <div class="card shadow-sm border bg-white mb-4" style="border-radius: 10px; overflow: hidden;">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" style="font-size: 13.5px;">
                <thead style="background: #f8fafc; border-bottom: 2px solid #cbd5e1;">
                    <tr>
                        <th class="text-center py-3" style="width: 50px;">STT</th>
                        <th class="py-3" style="min-width: 130px;">MSSV</th>
                        <th class="py-3" style="min-width: 190px;">Họ và tên Sinh viên</th>
                        <th class="py-3" style="min-width: 170px;">Khóa ➔ Ngành ➔ Lớp</th>
                        <th class="py-3 text-center" style="min-width: 100px;">Học kỳ</th>
                        <th class="text-end py-3" style="min-width: 120px;">Phải nộp</th>
                        <th class="text-end py-3" style="min-width: 120px;">Đã nộp</th>
                        <th class="text-end py-3" style="min-width: 120px;">Còn nợ</th>
                        <th class="text-center py-3" style="min-width: 105px;">Hạn nộp</th>
                        <th class="text-center py-3" style="min-width: 130px;">Trạng thái</th>
                        <th class="text-center py-3" style="min-width: 270px; background: #f1f5f9;">
                            <span class="fw-bold text-dark"><i class="fa-solid fa-bolt text-warning me-1"></i>THAO TÁC KẾ TOÁN</span>
                        </th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @forelse($debts as $d)
                    @php
                        $st = $d->student;
                        $latestReceipt = $d->receipts->sortByDesc('id')->first();
                        $studentClass = $st ? $st->studentClass : null;
                    @endphp
                    <tr>
                        {{-- 1. STT --}}
                        <td class="text-center text-muted fw-semibold py-3">
                            {{ $loop->iteration + ($debts->currentPage()-1)*$debts->perPage() }}
                        </td>

                        {{-- 2. MSSV --}}
                        <td class="py-3">
                            <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-2 py-1 fw-bold fs-6">
                                {{ $st ? $st->student_code : '—' }}
                            </span>
                        </td>

                        {{-- 3. Họ tên & SĐT --}}
                        <td class="py-3">
                            <div class="fw-bold text-dark" style="font-size: 14.5px;">{{ $st ? $st->full_name : '—' }}</div>
                            <small class="text-muted"><i class="fa-solid fa-phone me-1 small"></i>{{ $st ? $st->phone : '—' }}</small>
                        </td>

                        {{-- 4. Phân cấp Khóa -> Ngành -> Lớp --}}
                        <td class="py-3">
                            @if($studentClass)
                                <div class="fw-bold text-primary" style="font-size: 13px;">{{ $studentClass->name }}</div>
                                <div class="small text-muted mt-0.5">
                                    <span class="badge bg-light text-secondary border">{{ $studentClass->major_name }}</span> • 
                                    <span>{{ $studentClass->code }}</span>
                                </div>
                            @else
                                <span class="badge bg-warning-subtle text-dark border border-warning-subtle px-2 py-1 fw-bold">
                                    <i class="fa-solid fa-clock text-warning me-1"></i>K26 Chung (Chưa phân lớp)
                                </span>
                            @endif
                        </td>

                        {{-- 5. Học kỳ --}}
                        <td class="text-center py-3">
                            <span class="badge bg-indigo-subtle text-indigo border border-indigo-subtle px-2 py-1 fw-bold" style="background:#e0e7ff; color:#4f46e5;">
                                Kỳ {{ $d->semester_number }}
                            </span>
                        </td>

                        {{-- 6. Phải nộp --}}
                        <td class="text-end py-3 fw-bold text-dark">
                            {{ number_format($d->payable_amount) }} đ
                        </td>

                        {{-- 7. Đã nộp --}}
                        <td class="text-end py-3 text-success fw-bold">
                            {{ number_format($d->paid_amount) }} đ
                        </td>

                        {{-- 8. Còn nợ --}}
                        <td class="text-end py-3 fw-bold {{ $d->remaining_amount > 0 ? 'text-danger' : 'text-muted' }}" style="font-size: 14.5px;">
                            {{ number_format($d->remaining_amount) }} đ
                        </td>

                        {{-- 9. Hạn nộp --}}
                        <td class="text-center py-3 text-muted">
                            {{ $d->due_date ? $d->due_date->format('d/m/Y') : '—' }}
                        </td>

                        {{-- 10. Trạng thái --}}
                        <td class="text-center py-3">
                            @if($d->status === 'da_hoan_thanh')
                                <span class="badge bg-success-subtle text-success border border-success-subtle px-2.5 py-1.5 fw-bold">
                                    <i class="fa-solid fa-circle-check me-1"></i>Đã hoàn thành
                                </span>
                            @elseif($d->status === 'con_no')
                                <span class="badge bg-warning-subtle text-dark border border-warning-subtle px-2.5 py-1.5 fw-bold">
                                    <i class="fa-regular fa-clock me-1"></i>Còn nợ
                                </span>
                            @elseif($d->status === 'qua_han')
                                <span class="badge bg-danger-subtle text-danger border border-danger-subtle px-2.5 py-1.5 fw-bold">
                                    <i class="fa-solid fa-triangle-exclamation me-1"></i>Quá hạn
                                </span>
                            @else
                                <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle px-2.5 py-1.5 fw-bold">
                                    Chưa nộp
                                </span>
                            @endif
                        </td>

                        {{-- 11. THAO TÁC KẾ TOÁN --}}
                        <td class="text-center py-3" style="background: #f8fafc;">
                            <div class="d-flex gap-1.5 justify-content-center flex-wrap">
                                {{-- Nút Thu học phí --}}
                                @if($d->remaining_amount > 0)
                                <a href="{{ route('ke-toan.semester-fees.collect', $d->id) }}" 
                                   class="btn btn-sm text-white fw-bold px-2.5 py-1.5 shadow-sm" 
                                   style="background: #4f46e5; border-radius: 6px; font-size: 12px;" 
                                   title="Thu tiền học phí (VietQR MB Bank / Tiền mặt)">
                                    <i class="fa-solid fa-credit-card me-1"></i> Thu Học Phí
                                </a>
                                @endif

                                {{-- Nút In Phiếu thu khi đã đóng tiền --}}
                                @if($latestReceipt)
                                <a href="{{ route('ke-toan.receipts.print', $latestReceipt->id) }}" 
                                   class="btn btn-sm btn-outline-primary fw-bold px-2.5 py-1.5 bg-white shadow-sm" 
                                   style="border-radius: 6px; font-size: 12px;" 
                                   target="_blank" 
                                   title="In Phiếu thu Mẫu 01-TT (2 liên A4)">
                                    <i class="fa-solid fa-print text-primary me-1"></i> In Phiếu (2L)
                                </a>
                                @endif

                                {{-- Nút Phân lớp nhanh nếu chưa có lớp --}}
                                @if(!$studentClass && $st)
                                <button type="button" class="btn btn-sm btn-warning fw-bold px-2 py-1.5 shadow-sm text-dark" 
                                        data-bs-toggle="modal" data-bs-target="#assignModal{{ $st->id }}" 
                                        style="font-size: 11.5px;" title="Xếp sinh viên này vào một Lớp chính quy">
                                    <i class="fa-solid fa-chalkboard-user me-1"></i> Phân lớp
                                </button>
                                @endif

                                {{-- Nút Chi tiết --}}
                                <a href="{{ route('ke-toan.semester-fees.show', $d->id) }}" 
                                   class="btn btn-sm btn-outline-secondary fw-semibold px-2 py-1.5 bg-white shadow-sm" 
                                   style="border-radius: 6px; font-size: 12px;" 
                                   title="Xem chi tiết khoản công nợ">
                                    <i class="fa-solid fa-eye"></i>
                                </a>
                            </div>

                            {{-- Modal Phân Lớp Nhanh --}}
                            @if(!$studentClass && $st)
                            <div class="modal fade text-start" id="assignModal{{ $st->id }}" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <form method="POST" action="{{ route('ke-toan.semester-fees.assign-class', $st->id) }}">
                                            @csrf
                                            <div class="modal-header">
                                                <h6 class="modal-title fw-bold text-dark">
                                                    <i class="fa-solid fa-chalkboard-user text-primary me-2"></i>Phân Lớp Sinh Viên: {{ $st->full_name }}
                                                </h6>
                                                <button type="button" class="btn-close" data-bs-target="#assignModal{{ $st->id }}" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">
                                                <p class="small text-muted mb-3">
                                                    Sinh viên: <strong>{{ $st->full_name }}</strong> (MSSV: <code>{{ $st->student_code }}</code>) hiện đang thuộc danh sách K26 chung. Hãy chọn Lớp chính quy để phân lớp:
                                                </p>
                                                <div class="mb-3">
                                                    <label class="form-label fw-bold small">Chọn Lớp học chính quy theo ngành:</label>
                                                    <select name="class_id" class="form-select" required>
                                                        <option value="">-- Chọn Lớp học --</option>
                                                        @foreach($classesByMajor as $mName => $mClasses)
                                                        <optgroup label="🎓 Khối ngành {{ $mName }}">
                                                            @foreach($mClasses as $cOpt)
                                                            <option value="{{ $cOpt->id }}">{{ $cOpt->name }} ({{ $cOpt->code }}) — {{ $cOpt->students_count }} SV</option>
                                                            @endforeach
                                                        </optgroup>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Hủy</button>
                                                <button type="submit" class="btn btn-primary btn-sm fw-bold">
                                                    <i class="fa-solid fa-check me-1"></i> Xác nhận phân vào Lớp này
                                                </button>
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
                            <i class="fa-solid fa-inbox fa-3x text-muted mb-3 d-block opacity-50"></i>
                            <h6 class="fw-bold">Chưa có dữ liệu sinh viên nào phù hợp với bộ lọc này</h6>
                            <p class="small text-muted mb-0">Thử chọn Khóa học khác, chọn danh sách <strong>"K26 Chung (Chưa phân lớp)"</strong> hoặc bấm <strong>"Phát sinh học phí kỳ mới"</strong></p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($debts->hasPages())
        <div class="card-footer bg-white py-3 border-top d-flex justify-content-between align-items-center flex-wrap gap-2">
            <span class="text-muted small">
                Hiển thị <strong>{{ $debts->firstItem() }}</strong> - <strong>{{ $debts->lastItem() }}</strong> trong tổng số <strong>{{ $debts->total() }}</strong> khoản công nợ
            </span>
            <div>
                {{ $debts->links('pagination::bootstrap-5') }}
            </div>
        </div>
        @endif
    </div>
</div>
@endsection
