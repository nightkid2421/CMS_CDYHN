@extends('layouts.admin')

@section('title', 'Danh sách đăng ký dự tuyển (Tầng 1)')
@section('page-title', 'Tuyển sinh — Danh sách dự tuyển')
@section('breadcrumb')
    <a href="{{ route('dashboard') }}" class="text-decoration-none text-muted">Dashboard</a> / <a href="{{ route('tuyen-sinh.dashboard') }}" class="text-decoration-none text-muted">Tuyển sinh</a> / <span class="text-dark">Danh sách dự tuyển</span>
@endsection

@section('content')
<div class="registration-page">

    {{-- 1. TIÊU ĐỀ TRANG VÀ NHÓM NÚT HÀNH ĐỘNG ĐẦU TRANG --}}
    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
        <div>
            <h3 class="fw-bold mb-1 text-dark" style="font-size: 22px;">Danh sách đăng ký dự tuyển (Tầng 1)</h3>
            <p class="text-muted small mb-0">Quản lý & tự động đồng bộ thí sinh dự tuyển từ Google Sheet / Website</p>
        </div>
        <div class="d-flex align-items-center gap-2">
            {{-- Nút Đồng bộ Sheet (Xanh lá) --}}
            <form action="{{ route('tuyen-sinh.google-sheets.sync-now') }}" method="POST" class="d-inline">
                @csrf
                <button type="submit" class="btn btn-success fw-bold btn-sm px-3 shadow-sm d-flex align-items-center gap-2" style="background:#10b981; border:none; border-radius:6px; height: 36px;" onclick="this.innerHTML='<i class=\'fa-solid fa-spinner fa-spin\'></i> Đang đồng bộ...';">
                    <i class="fa-solid fa-bolt"></i>
                    <span>Đồng bộ Sheet</span>
                </button>
            </form>

            {{-- Nút Xuất CSV/Excel (Trắng viền) --}}
            <a href="javascript:void(0)" onclick="exportTableToExcel()" class="btn btn-outline-secondary btn-sm px-3 bg-white d-flex align-items-center gap-2" style="border-radius:6px; height: 36px; border-color:#cbd5e1; color:#475569;">
                <i class="fa-solid fa-file-excel text-success"></i>
                <span>Xuất CSV/Excel</span>
            </a>

            {{-- Nút Thêm đăng ký (Xanh dương) --}}
            <a href="{{ route('tuyen-sinh.candidates.create') }}" class="btn btn-primary fw-bold btn-sm px-3 shadow-sm d-flex align-items-center gap-2" style="background:#0284c7; border:none; border-radius:6px; height: 36px;">
                <i class="fa-solid fa-plus"></i>
                <span>Thêm đăng ký</span>
            </a>
        </div>
    </div>

    {{-- 2. 4 THẺ THỐNG KÊ KPI TRÊN ĐÚNG 1 HÀNG DUY NHẤT --}}
    <div class="kpi-grid mb-3" style="display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 14px;">
        <div class="kpi-card" style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 8px; padding: 14px 18px; box-shadow: 0 1px 3px rgba(0,0,0,0.04);">
            <div class="kpi-title" style="font-size: 13px; color: #64748b; font-weight: 500; margin-bottom: 4px;">Tổng tiếp nhận</div>
            <div class="kpi-value" style="font-size: 24px; font-weight: 700; color: #0284c7; line-height: 1.2;">{{ number_format($stats['total']) }}</div>
        </div>
        <div class="kpi-card" style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 8px; padding: 14px 18px; box-shadow: 0 1px 3px rgba(0,0,0,0.04);">
            <div class="kpi-title" style="font-size: 13px; color: #64748b; font-weight: 500; margin-bottom: 4px;">Mới tiếp nhận</div>
            <div class="kpi-value" style="font-size: 24px; font-weight: 700; color: #0284c7; line-height: 1.2;">{{ number_format($stats['new']) }}</div>
        </div>
        <div class="kpi-card" style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 8px; padding: 14px 18px; box-shadow: 0 1px 3px rgba(0,0,0,0.04);">
            <div class="kpi-title" style="font-size: 13px; color: #64748b; font-weight: 500; margin-bottom: 4px;">Đã liên hệ tư vấn</div>
            <div class="kpi-value" style="font-size: 24px; font-weight: 700; color: #0284c7; line-height: 1.2;">{{ number_format($stats['contacted']) }}</div>
        </div>
        <div class="kpi-card" style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 8px; padding: 14px 18px; box-shadow: 0 1px 3px rgba(0,0,0,0.04);">
            <div class="kpi-title" style="font-size: 13px; color: #64748b; font-weight: 500; margin-bottom: 4px;">Đã nộp hồ sơ</div>
            <div class="kpi-value" style="font-size: 24px; font-weight: 700; color: #10b981; line-height: 1.2;">{{ number_format($stats['submitted']) }}</div>
        </div>
    </div>

    {{-- 3. THANH TÌM KIẾM & BỘ LỌC TRÊN 1 HÀNG DUY NHẤT --}}
    <div class="card p-2 px-3 shadow-sm border bg-white mb-3" style="border-radius: 10px; border-color: #e2e8f0 !important;">
        <form method="GET" action="{{ route('tuyen-sinh.candidates.index') }}" class="d-flex align-items-center justify-content-between flex-wrap gap-2">
            <div class="d-flex align-items-center gap-2 flex-grow-1 flex-wrap">
                {{-- Ô tìm kiếm --}}
                <div class="input-group input-group-sm" style="max-width: 250px;">
                    <span class="input-group-text bg-white border-end-0 text-muted" style="border-color: #cbd5e1;"><i class="fa-solid fa-magnifying-glass"></i></span>
                    <input type="text" name="search" class="form-control border-start-0 ps-1" placeholder="Tìm tên, SĐT, CCCD, mã..." value="{{ request('search') }}" style="border-color: #cbd5e1; font-size: 13px;">
                </div>

                {{-- Trạng thái --}}
                <div style="min-width: 140px;">
                    <select name="crm_status" class="form-select form-select-sm" style="border-color: #cbd5e1; font-size: 13px;">
                        <option value="">-- Trạng thái --</option>
                        @foreach(\App\Models\AdmissionCandidate::getCrmStatusLabels() as $key => $lbl)
                        <option value="{{ $key }}" {{ request('crm_status') === $key ? 'selected' : '' }}>{{ $lbl }}</option>
                        @endforeach
                    </select>
                </div>

                {{-- Ngành đào tạo --}}
                <div style="min-width: 140px;">
                    <select name="major_name" class="form-select form-select-sm" style="border-color: #cbd5e1; font-size: 13px;">
                        <option value="">-- Ngành đào tạo --</option>
                        @foreach($majors as $m)
                        <option value="{{ $m }}" {{ request('major_name') === $m ? 'selected' : '' }}>{{ $m }}</option>
                        @endforeach
                    </select>
                </div>

                {{-- Cơ sở --}}
                <div style="min-width: 130px;">
                    <select name="campus_name" class="form-select form-select-sm" style="border-color: #cbd5e1; font-size: 13px;">
                        <option value="">-- Cơ sở --</option>
                        <option value="Cơ sở Hà Nội" {{ request('campus_name') === 'Cơ sở Hà Nội' ? 'selected' : '' }}>Cơ sở Hà Nội</option>
                        <option value="Phân hiệu Bắc Ninh" {{ request('campus_name') === 'Phân hiệu Bắc Ninh' ? 'selected' : '' }}>Phân hiệu Bắc Ninh</option>
                        <option value="Cơ sở Nam Định" {{ request('campus_name') === 'Cơ sở Nam Định' ? 'selected' : '' }}>Cơ sở Nam Định</option>
                    </select>
                </div>

                {{-- Lệ phí xét tuyển (30k) --}}
                <div style="min-width: 135px;">
                    <select name="fee_status" class="form-select form-select-sm" style="border-color: #cbd5e1; font-size: 13px;">
                        <option value="">-- Lệ phí (30k) --</option>
                        <option value="paid" {{ request('fee_status') === 'paid' ? 'selected' : '' }}>✓ Đã nộp 30k</option>
                        <option value="unpaid" {{ request('fee_status') === 'unpaid' ? 'selected' : '' }}>⏳ Chưa nộp</option>
                    </select>
                </div>

                {{-- Nút Lọc & Reset --}}
                <button type="submit" class="btn btn-primary btn-sm px-3 fw-bold" style="background:#0284c7; border:none; border-radius: 6px;">
                    <i class="fa-solid fa-filter me-1"></i> Lọc
                </button>
                <a href="{{ route('tuyen-sinh.candidates.index') }}" class="btn btn-outline-secondary btn-sm px-2" title="Xóa bộ lọc" style="border-radius: 6px;">
                    <i class="fa-solid fa-rotate-left"></i>
                </a>
            </div>

            {{-- Thông tin đồng bộ gần nhất hoặc tên TVV --}}
            @if($isManager)
            <div class="small text-muted text-nowrap">
                <i class="fa-solid fa-clock-rotate-left me-1"></i> Đồng bộ gần nhất: <strong>{{ $sheetSetting->last_synced_at ? $sheetSetting->last_synced_at->format('H:i d/m/Y') : '10:58 18/08/2026' }}</strong>
                <span class="text-secondary">(Đã đồng bộ {{ number_format($sheetSetting->last_synced_row) }} dòng)</span>
                @if($sheetSetting->status === 'active')
                    <span class="text-success fw-bold">(Có kết nối)</span>
                @else
                    <span class="text-danger fw-bold">(Có lỗi)</span>
                @endif
            </div>
            @else
            <div class="small text-muted text-nowrap">
                <i class="fa-solid fa-headset text-primary me-1"></i> Đang phụ trách: <strong class="text-primary">{{ auth()->user()->username }}</strong>
                <span class="text-secondary">({{ number_format($stats['total']) }} Lead)</span>
            </div>
            @endif
        </form>
    </div>

    {{-- 4. THANH THAO TÁC HÀNG LOẠT (ALERT STRIP VÀNG NHẠT) --}}
    <div class="d-flex justify-content-between align-items-center mb-3 p-2 px-3 rounded border flex-wrap gap-2" style="background: #fefce8; border-color: #fef08a !important;">
        <div class="d-flex align-items-center gap-2 small text-dark fw-bold">
            <i class="fa-solid fa-users text-warning"></i>
            <span>Đã chọn: <span id="selectedCount" class="text-primary fs-6">0</span> thí sinh</span>
        </div>
        <div class="d-flex align-items-center gap-2 flex-wrap">
            @if($isManager)
            {{-- Nút Chia Lead cho 20 TVV --}}
            <button type="button" class="btn btn-sm btn-outline-warning text-dark fw-bold bg-white" data-bs-toggle="modal" data-bs-target="#leadDistModal" style="border-radius: 6px; border-color:#f59e0b;">
                <i class="fa-solid fa-users-gear text-warning me-1"></i> Chia Lead ({{ $unassignedCount }})
            </button>
            @endif

            <button type="button" class="btn btn-sm btn-outline-warning text-dark fw-bold bg-white" style="border-radius: 6px; border-color:#f59e0b;" onclick="batchCollectAppFee()">
                <i class="fa-solid fa-money-bill-wave text-warning me-1"></i> Thu LPXT 30k hàng loạt
            </button>

            <button type="button" class="btn btn-sm btn-outline-primary fw-bold bg-white" style="border-radius: 6px; border-color:#38bdf8;" onclick="batchMarkSubmitted()">
                <i class="fa-solid fa-file-circle-check text-primary me-1"></i> Xác nhận nộp hồ sơ hàng loạt
            </button>
            <button type="button" class="btn btn-sm btn-warning text-dark fw-bold" style="background:#f59e0b; border:none; border-radius: 6px;" onclick="batchIssueNotice()">
                <i class="fa-solid fa-certificate text-dark me-1"></i> Cấp Giấy báo trúng tuyển hàng loạt
            </button>
        </div>
    </div>

    {{-- 5. BẢNG DỮ LIỆU CHÍNH (CHUẨN XÁC 13 TRƯỜNG THEO GOOGLE SHEET) --}}
    <div class="card shadow-sm border bg-white mb-3" style="border-radius: 10px; border-color: #e2e8f0 !important; overflow: hidden;">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 text-nowrap" id="candidateTable" style="font-size: 13px;">
                <thead style="background: #f8fafc; border-bottom: 2px solid #e2e8f0; color: #475569; font-size: 12.5px; font-weight: 600;">
                    <tr>
                        <th style="width: 36px;" class="text-center">
                            <input type="checkbox" class="form-check-input" id="checkAll" onclick="toggleSelectAll(this)">
                        </th>
                        <th class="text-center" style="width: 50px;">STT</th>
                        <th>Họ và tên</th>
                        <th>Ngày sinh</th>
                        <th>Điện thoại</th>
                        <th>Email</th>
                        <th style="max-width: 220px;">Địa chỉ</th>
                        <th>Ngành học</th>
                        <th>Hình thức</th>
                        <th>Tư vấn viên</th>
                        <th class="text-center">Tổ hợp</th>
                        <th class="text-center">Điểm 1</th>
                        <th class="text-center">Điểm 2</th>
                        <th class="text-center">Điểm 3</th>
                        <th class="text-center">Tổng điểm</th>
                        <th class="text-end pe-3" style="width: 70px;">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($candidates as $index => $c)
                    @php
                        $score = $c->score;
                        $stt = ($candidates->currentPage() - 1) * $candidates->perPage() + $index + 1;
                    @endphp
                    <tr>
                        {{-- Checkbox chọn dòng --}}
                        <td class="text-center">
                            <input type="checkbox" class="form-check-input row-checkbox" value="{{ $c->id }}" onchange="updateSelectedCount()">
                        </td>

                        {{-- 1. STT --}}
                        <td class="text-center text-muted fw-bold">{{ $stt }}</td>

                        {{-- 2. lastName (Họ và tên) --}}
                        <td>
                            <a href="{{ route('tuyen-sinh.candidates.show', $c->id) }}" class="fw-bold text-dark text-decoration-none hover-primary">
                                {{ $c->full_name }}
                            </a>
                            @if($c->re_register_count > 0)
                            <span class="badge bg-danger-subtle text-danger border px-1 py-0 ms-1" style="font-size: 10px;" title="Đăng ký lại {{ $c->re_register_count }} lần">
                                <i class="fa-solid fa-rotate"></i> {{ $c->re_register_count }}
                            </span>
                            @endif
                        </td>

                        {{-- 3. date (Ngày sinh) --}}
                        <td>
                            <span class="text-dark">{{ $c->birth_date ? $c->birth_date->format('d/m/Y') : '—' }}</span>
                        </td>

                        {{-- 4. phone (Điện thoại) --}}
                        <td>
                            <a href="tel:{{ $c->phone }}" class="text-dark text-decoration-none fw-bold">
                                {{ $c->phone ?: '—' }}
                            </a>
                        </td>

                        {{-- 5. email (Email) --}}
                        <td>
                            @if($c->email)
                                <span class="text-muted small" title="{{ $c->email }}">{{ Str::limit($c->email, 20) }}</span>
                            @else
                                <span class="text-muted">—</span>
                            @endif
                        </td>

                        {{-- 6. address (Địa chỉ) --}}
                        <td>
                            <span class="text-dark small" title="{{ $c->address ?: '—' }}">
                                {{ Str::limit($c->address ?: '—', 28) }}
                            </span>
                        </td>

                        {{-- 7. nganh (Ngành học) --}}
                        <td>
                            @if($c->major_name)
                                <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-2 py-1 fw-bold" style="font-size: 12px;">
                                    {{ $c->major_name }}
                                </span>
                            @else
                                <span class="text-muted">—</span>
                            @endif
                        </td>

                        {{-- 8. xettuyen (Hình thức) --}}
                        <td>
                            <span class="text-muted small">{{ $c->training_system ?: 'Xét học bạ' }}</span>
                        </td>

                        {{-- Tư vấn viên phụ trách --}}
                        <td>
                            @if($c->assignedUser)
                                <span class="badge bg-info-subtle text-primary border border-info-subtle px-2 py-1 fw-bold" title="{{ $c->assignedUser->full_name ?: $c->assignedUser->username }}">
                                    <i class="fa-solid fa-headset me-1"></i>{{ $c->assignedUser->username }}
                                </span>
                            @else
                                <span class="badge bg-light text-muted border border-secondary-subtle px-2 py-1">
                                    Chưa chia
                                </span>
                            @endif
                        </td>

                        {{-- 9. chontohop (Tổ hợp) --}}
                        <td class="text-center">
                            @if($score && $score->combination_code)
                                <span class="badge bg-info-subtle text-info border border-info-subtle px-2 py-0 fw-bold">
                                    {{ $score->combination_code }}
                                </span>
                            @else
                                <span class="text-muted">—</span>
                            @endif
                        </td>

                        {{-- 10. diemmon1 (Điểm 1) --}}
                        <td class="text-center">
                            @if($score && $score->subject_1_score > 0)
                                <span class="fw-bold text-dark">{{ $score->subject_1_score }}</span>
                            @else
                                <span class="text-muted">—</span>
                            @endif
                        </td>

                        {{-- 11. diemmon2 (Điểm 2) --}}
                        <td class="text-center">
                            @if($score && $score->subject_2_score > 0)
                                <span class="fw-bold text-dark">{{ $score->subject_2_score }}</span>
                            @else
                                <span class="text-muted">—</span>
                            @endif
                        </td>

                        {{-- 12. diemmon3 (Điểm 3) --}}
                        <td class="text-center">
                            @if($score && $score->subject_3_score > 0)
                                <span class="fw-bold text-dark">{{ $score->subject_3_score }}</span>
                            @else
                                <span class="text-muted">—</span>
                            @endif
                        </td>

                        {{-- 13. tongdiem (Tổng điểm) --}}
                        <td class="text-center">
                            @if($score && $score->final_score > 0)
                                <span class="fw-bold text-primary fs-6">{{ $score->final_score }}</span>
                            @else
                                <span class="text-muted">—</span>
                            @endif
                        </td>

                        {{-- Thao tác --}}
                        <td class="text-end pe-3">
                            <div class="btn-group btn-group-sm">
                                {{-- Nút Thu Lệ phí xét tuyển 30.000đ --}}
                                @if(!$c->application_fee_paid)
                                <button type="button" class="btn btn-sm btn-outline-warning text-dark py-0 px-2 fw-semibold" title="Thu Lệ phí xét tuyển 30.000đ" onclick="openCollectAppFeeModal({{ $c->id }}, '{{ addslashes($c->full_name) }}', '{{ $c->candidate_code }}', '{{ addslashes($c->major_name) }}', '{{ $c->birth_date ? $c->birth_date->format('dmY') : '' }}', '{{ $c->phone }}')">
                                    <i class="fa-solid fa-money-bill-wave text-warning me-1"></i>30k
                                </button>
                                @else
                                <a href="{{ route('tuyen-sinh.candidates.app-fee-receipt', $c->id) }}" target="_blank" class="btn btn-sm btn-outline-success py-0 px-2 fw-semibold" title="Đã nộp LPXT 30.000đ (Bấm xem biên lai)">
                                    <i class="fa-solid fa-receipt me-1"></i>BL 30k
                                </a>
                                @endif

                                {{-- Nút In giấy báo trúng tuyển --}}
                                <a href="{{ route('tuyen-sinh.candidates.print-notice', $c->id) }}" target="_blank" class="btn btn-sm btn-outline-primary py-0 px-2 fw-semibold" title="In Giấy báo trúng tuyển A4">
                                    <i class="fa-solid fa-print me-1"></i>In Giấy báo
                                </a>

                                {{-- Nút Xác nhận nộp hồ sơ từng thí sinh --}}
                                <button type="button" class="btn btn-sm btn-outline-success py-0 px-2 fw-semibold" title="Xác nhận nộp hồ sơ & Chuyển sang Hồ sơ tuyển sinh" onclick="singleMarkSubmitted({{ $c->id }}, '{{ addslashes($c->full_name) }}')">
                                    <i class="fa-solid fa-file-circle-check me-1"></i>Nộp HS
                                </button>

                                <a href="{{ route('tuyen-sinh.candidates.show', $c->id) }}" class="btn btn-sm btn-outline-secondary py-0 px-2" title="Xem chi tiết & Telesale">
                                    <i class="fa-regular fa-eye"></i>
                                </a>
                                <a href="{{ route('tuyen-sinh.candidates.edit', $c->id) }}" class="btn btn-sm btn-outline-secondary py-0 px-2" title="Chỉnh sửa">
                                    <i class="fa-solid fa-pen-to-square"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="16" class="text-center py-5 text-muted">
                            <i class="fa-solid fa-inbox fa-2x text-muted mb-2"></i>
                            <p class="mb-0">Không có thí sinh nào phù hợp với điều kiện tìm kiếm.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Phân trang chân bảng --}}
        <div class="p-3 bg-light border-top d-flex justify-content-between align-items-center flex-wrap gap-2">
            <span class="text-muted small">
                Hiển thị <strong>{{ $candidates->firstItem() ?? 0 }} - {{ $candidates->lastItem() ?? 0 }}</strong> trên tổng số <strong>{{ $candidates->total() }}</strong> đăng ký
            </span>
            {{ $candidates->links('pagination::bootstrap-5') }}
        </div>
    </div>

</div>

{{-- MODAL CHIA LEAD CHO 20 TƯ VẤN VIÊN --}}
@if($isManager)
<div class="modal fade" id="leadDistModal" tabindex="-1" aria-labelledby="leadDistModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content" style="border-radius: 12px; overflow: hidden;">
            <div class="modal-header text-white" style="background: #1e3a8a;">
                <h5 class="modal-title fw-bold" id="leadDistModalLabel"><i class="fa-solid fa-users-gear me-2"></i>Điều phối & Chia Lead (20 TVV)</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                {{-- Nút chia tự động --}}
                <div class="d-flex justify-content-between align-items-center p-3 mb-3 rounded border" style="background: #fefce8;">
                    <div>
                        <strong class="text-dark">Cách 1: Bấm chia tự động Round-Robin</strong>
                        <p class="small text-muted mb-0">Hệ thống sẽ chia đều xoay vòng {{ $unassignedCount }} Lead cho 20 TVV.</p>
                    </div>
                    <form action="{{ route('tuyen-sinh.distribution.auto') }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-warning fw-bold" {{ $unassignedCount == 0 ? 'disabled' : '' }}>
                            <i class="fa-solid fa-bolt me-1"></i> Chia tự động ngay
                        </button>
                    </form>
                </div>

                {{-- Bảng chia thủ công --}}
                <h6 class="fw-bold text-primary mb-2">Cách 2: Điền số lượng muốn chia cho từng TVV</h6>
                <form action="{{ route('tuyen-sinh.distribution.manual') }}" method="POST">
                    @csrf
                    <div class="table-responsive mb-3" style="max-height: 300px; overflow-y: auto;">
                        <table class="table table-sm table-hover align-middle mb-0">
                            <thead class="table-light sticky-top">
                                <tr>
                                    <th>STT</th>
                                    <th>Tư vấn viên</th>
                                    <th>Tài khoản</th>
                                    <th class="text-center">Lead hiện có</th>
                                    <th class="text-center">Hồ sơ thu</th>
                                    <th style="width: 150px;" class="text-center">Số lượng chia</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($consultants as $idx => $c)
                                <tr>
                                    <td>{{ $idx + 1 }}</td>
                                    <td><strong>{{ $c->full_name ?: $c->username }}</strong></td>
                                    <td><code>{{ $c->username }}</code></td>
                                    <td class="text-center"><span class="badge bg-light text-dark border">{{ $c->total_leads }}</span></td>
                                    <td class="text-center"><span class="badge bg-success-subtle text-success">{{ $c->profile_leads }}</span></td>
                                    <td>
                                        <input type="number" name="distribution[{{ $c->id }}]" class="form-control form-control-sm text-center fw-bold" placeholder="0" min="0" max="{{ $unassignedCount }}">
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="text-end">
                        <button type="submit" class="btn btn-primary fw-bold" {{ $unassignedCount == 0 ? 'disabled' : '' }}>
                            <i class="fa-solid fa-check me-1"></i> Xác nhận phân bổ
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endif

<script>
function toggleSelectAll(master) {
    document.querySelectorAll('.row-checkbox').forEach(cb => cb.checked = master.checked);
    updateSelectedCount();
}

function updateSelectedCount() {
    const checked = document.querySelectorAll('.row-checkbox:checked').length;
    document.getElementById('selectedCount').innerText = checked;
}

function getSelectedIds() {
    const ids = [];
    document.querySelectorAll('.row-checkbox:checked').forEach(cb => ids.push(cb.value));
    return ids;
}

function singleMarkSubmitted(id, name) {
    if (!confirm(`Xác nhận thí sinh "${name}" đã nộp hồ sơ và chuyển sang danh sách Hồ sơ tuyển sinh (Tầng 2)?`)) {
        return;
    }
    const form = document.createElement('form');
    form.method = 'POST';
    form.action = `/tuyen-sinh/candidates/${id}/mark-submitted`;
    
    const csrf = document.createElement('input');
    csrf.type = 'hidden';
    csrf.name = '_token';
    csrf.value = "{{ csrf_token() }}";
    form.appendChild(csrf);

    document.body.appendChild(form);
    form.submit();
}

function batchMarkSubmitted() {
    const ids = getSelectedIds();
    if (ids.length === 0) {
        alert('Vui lòng tích chọn ít nhất 1 thí sinh để xác nhận nộp hồ sơ hàng loạt!');
        return;
    }
    if (!confirm(`Bạn có chắc chắn muốn xác nhận nộp hồ sơ cho ${ids.length} thí sinh đã chọn và chuyển sang danh sách Hồ sơ tuyển sinh (Tầng 2)?`)) {
        return;
    }
    
    const form = document.createElement('form');
    form.method = 'POST';
    form.action = "{{ route('tuyen-sinh.candidates.batch-mark-submitted') }}";
    
    const csrf = document.createElement('input');
    csrf.type = 'hidden';
    csrf.name = '_token';
    csrf.value = "{{ csrf_token() }}";
    form.appendChild(csrf);

    ids.forEach(id => {
        const inp = document.createElement('input');
        inp.type = 'hidden';
        inp.name = 'candidate_ids[]';
        inp.value = id;
        form.appendChild(inp);
    });

    document.body.appendChild(form);
    form.submit();
}

function batchIssueNotice() {
    const ids = getSelectedIds();
    if (ids.length === 0) {
        alert('Vui lòng tích chọn ít nhất 1 thí sinh để cấp giấy báo trúng tuyển hàng loạt!');
        return;
    }
    
    // Gửi form cấp giấy báo hàng loạt
    const form = document.createElement('form');
    form.method = 'POST';
    form.action = "{{ route('tuyen-sinh.notices.batch-issue') }}";
    
    const csrf = document.createElement('input');
    csrf.type = 'hidden';
    csrf.name = '_token';
    csrf.value = "{{ csrf_token() }}";
    form.appendChild(csrf);

    ids.forEach(id => {
        const inp = document.createElement('input');
        inp.type = 'hidden';
        inp.name = 'candidate_ids[]';
        inp.value = id;
        form.appendChild(inp);
    });

    document.body.appendChild(form);
    form.submit();
}

function batchCollectAppFee() {
    const ids = getSelectedIds();
    if (ids.length === 0) {
        alert('Vui lòng tích chọn ít nhất 1 thí sinh để thu Lệ phí xét tuyển 30.000đ hàng loạt!');
        return;
    }
    if (!confirm(`Xác nhận đã thu Lệ phí xét tuyển 30.000đ cho ${ids.length} thí sinh đã chọn?`)) {
        return;
    }
    
    const form = document.createElement('form');
    form.method = 'POST';
    form.action = "{{ route('tuyen-sinh.candidates.batch-collect-app-fee') }}";
    
    const csrf = document.createElement('input');
    csrf.type = 'hidden';
    csrf.name = '_token';
    csrf.value = "{{ csrf_token() }}";
    form.appendChild(csrf);

    ids.forEach(id => {
        const inp = document.createElement('input');
        inp.type = 'hidden';
        inp.name = 'candidate_ids[]';
        inp.value = id;
        form.appendChild(inp);
    });

    document.body.appendChild(form);
    form.submit();
}

function removeVietnameseTones(str) {
    str = str.replace(/à|á|ạ|ả|ã|â|ầ|ấ|ậ|ẩ|ẫ|ă|ằ|ắ|ặ|ẳ|ẵ/g, "a");
    str = str.replace(/è|é|ẹ|ẻ|ẽ|ê|ề|ế|ệ|ể|ễ/g, "e");
    str = str.replace(/ì|í|ị|ỉ|ĩ/g, "i");
    str = str.replace(/ò|ó|ọ|ỏ|õ|ô|ồ|ố|ộ|ổ|ỗ|ơ|ờ|ớ|ợ|ở|ỡ/g, "o");
    str = str.replace(/ù|ú|ụ|ủ|ũ|ư|ừ|ứ|ự|ử|ữ/g, "u");
    str = str.replace(/ỳ|ý|ỵ|ỷ|ỹ/g, "y");
    str = str.replace(/đ/g, "d");
    str = str.replace(/À|Á|Ạ|Ả|Ã|Â|Ầ|Ấ|Ậ|Ẩ|Ẫ|Ă|Ằ|Ắ|Ặ|Ẳ|Ẵ/g, "A");
    str = str.replace(/È|É|Ẹ|Ẻ|Ẽ|Ê|Ề|Ế|Ệ|Ể|Ễ/g, "E");
    str = str.replace(/Ì|Í|Ị|Ỉ|Ĩ/g, "I");
    str = str.replace(/Ò|Ó|Ọ|Ỏ|Õ|Ô|Ồ|Ố|Ộ|Ổ|Ỗ|Ơ|Ờ|Ớ|Ợ|Ở|Ỡ/g, "O");
    str = str.replace(/Ù|Ú|Ụ|Ủ|Ũ|Ư|Ừ|Ứ|Ự|Ử|Ữ/g, "U");
    str = str.replace(/Ỳ|Ý|Ỵ|Ỷ|Ỹ/g, "Y");
    str = str.replace(/Đ/g, "D");
    return str;
}

function openCollectAppFeeModal(id, name, code, major, dob, phone) {
    document.getElementById('modalFeeCandName').innerText = name;
    document.getElementById('modalFeeCandCode').innerText = code;
    document.getElementById('modalFeeCandMajor').innerText = major;
    document.getElementById('collectAppFeeForm').action = "/tuyen-sinh/candidates/" + id + "/collect-application-fee";

    // Tính toán nội dung chuyển khoản động
    const nameNoSign = removeVietnameseTones(name).toUpperCase().trim();
    const cleanPhone = phone ? phone.replace(/[^\d]/g, '') : '';
    const phoneWithPlus = cleanPhone ? '+' + cleanPhone : '';
    let transferDesc = nameNoSign + ' ' + (dob ? dob : cleanPhone) + (phoneWithPlus && dob ? ' ' + phoneWithPlus : '') + ' NOP LPXT';
    transferDesc = transferDesc.trim();

    document.getElementById('indexQrTransferContent').innerText = transferDesc;
    
    // Tạo link VietQR động
    const qrUrl = "https://img.vietqr.io/image/MB-8381668888-compact2.png?amount=30000&addInfo=" + encodeURIComponent(transferDesc) + "&accountName=TRUONG%20CAO%20DANG%20Y%20HA%20NOI";
    document.getElementById('indexQrImg').src = qrUrl;

    const modal = new bootstrap.Modal(document.getElementById('indexCollectAppFeeModal'));
    modal.show();
}

function copyIndexTransferContent() {
    const text = document.getElementById('indexQrTransferContent').innerText.trim();
    navigator.clipboard.writeText(text);
    alert('Đã sao chép nội dung chuyển khoản: ' + text);
}

function exportTableToExcel() {
    window.location.href = "{{ route('tuyen-sinh.candidates.index') }}?export=excel&" + window.location.search.substring(1);
}
</script>

{{-- MODAL THU LỆ PHÍ XÉT TUYỂN (30.000đ) TỪ DANH SÁCH --}}
<div class="modal fade" id="indexCollectAppFeeModal" tabindex="-1" aria-labelledby="indexCollectAppFeeModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 12px; overflow: hidden;">
            <div class="modal-header bg-warning text-dark py-3">
                <h5 class="modal-title fw-bold" id="indexCollectAppFeeModalLabel">
                    <i class="fa-solid fa-money-bill-wave me-2"></i>Thu Lệ phí xét tuyển (30.000đ) & Quét mã VietQR
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="collectAppFeeForm" method="POST">
                @csrf
                <div class="modal-body p-4">
                    <div class="row g-4">
                        {{-- Cột trái: Thông tin thí sinh & Xác nhận --}}
                        <div class="col-lg-6">
                            <div class="p-3 mb-3 rounded border" style="background: #f8fafc;">
                                <div class="d-flex justify-content-between mb-1">
                                    <span class="text-muted">Thí sinh:</span>
                                    <strong id="modalFeeCandName" class="text-dark">—</strong>
                                </div>
                                <div class="d-flex justify-content-between mb-1">
                                    <span class="text-muted">Mã hồ sơ:</span>
                                    <span id="modalFeeCandCode" class="fw-bold text-primary">—</span>
                                </div>
                                <div class="d-flex justify-content-between mb-1">
                                    <span class="text-muted">Ngành đăng ký:</span>
                                    <span id="modalFeeCandMajor">—</span>
                                </div>
                                <div class="d-flex justify-content-between border-top pt-2 mt-2">
                                    <span class="fw-bold text-dark">Số tiền thu:</span>
                                    <strong class="fs-5 text-danger fw-bold">30.000 VNĐ</strong>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold">Hình thức thu tiền <span class="text-danger">*</span></label>
                                <div class="d-flex gap-3">
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="payment_method" id="idx_pm_bank" value="chuyen_khoan" checked>
                                        <label class="form-check-label fw-semibold" for="idx_pm_bank">
                                            <i class="fa-solid fa-building-columns text-primary me-1"></i> Chuyển khoản MB
                                        </label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="payment_method" id="idx_pm_cash" value="tien_mat">
                                        <label class="form-check-label fw-semibold" for="idx_pm_cash">
                                            <i class="fa-solid fa-money-bill-wave text-success me-1"></i> Tiền mặt
                                        </label>
                                    </div>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold">Ghi chú phiếu thu</label>
                                <input type="text" name="note" class="form-control" value="Thu lệ phí xét tuyển học bạ 30.000đ" placeholder="Nội dung ghi chú...">
                            </div>

                            <div class="alert alert-info py-2 px-3 small mb-0">
                                <i class="fa-solid fa-circle-info me-1"></i> Sau khi lưu, hệ thống tự động sinh Số biên lai và có thể in Phiếu thu kèm mã QR cho thí sinh.
                            </div>
                        </div>

                        {{-- Cột phải: Thẻ chuyển khoản MB Bank chuẩn ảnh mẫu --}}
                        <div class="col-lg-6">
                            <div class="p-3 rounded-3" style="background: #f0f7ff; border: 1.5px solid #bfdbfe;">
                                <div class="d-flex align-items-center gap-2 mb-3 pb-2 border-bottom" style="border-color: #dbeafe !important;">
                                    <span class="fs-5">📱</span>
                                    <h6 class="mb-0 fw-bold" style="color: #1e40af;">THÔNG TIN CHUYỂN KHOẢN</h6>
                                </div>

                                <div class="mb-3" style="font-size: 13.5px;">
                                    <div class="d-flex justify-content-between py-1 border-bottom" style="border-color: #e0f2fe !important;">
                                        <span class="text-muted">Ngân hàng</span>
                                        <strong class="text-dark">MB Bank</strong>
                                    </div>
                                    <div class="d-flex justify-content-between py-1 border-bottom align-items-center" style="border-color: #e0f2fe !important;">
                                        <span class="text-muted">Số TK</span>
                                        <div class="d-flex align-items-center gap-1">
                                            <strong class="text-dark fs-6" style="letter-spacing: 0.5px;">8381668888</strong>
                                            <button type="button" class="btn btn-sm btn-link p-0 text-primary text-decoration-none" onclick="navigator.clipboard.writeText('8381668888'); alert('Đã sao chép Số TK: 8381668888');">
                                                <i class="fa-regular fa-copy"></i>
                                            </button>
                                        </div>
                                    </div>
                                    <div class="d-flex justify-content-between py-1 border-bottom" style="border-color: #e0f2fe !important;">
                                        <span class="text-muted">Chủ TK</span>
                                        <strong class="text-dark text-end">TRUONG CAO DANG Y HA NOI</strong>
                                    </div>
                                    <div class="d-flex justify-content-between py-1 border-bottom align-items-center" style="border-color: #e0f2fe !important;">
                                        <span class="text-muted">Số tiền</span>
                                        <strong class="text-danger fs-6 fw-bold">30.000 VNĐ</strong>
                                    </div>
                                    <div class="d-flex justify-content-between py-1 align-items-start gap-2">
                                        <span class="text-muted text-nowrap">Nội dung CK</span>
                                        <div class="text-end">
                                            <strong class="text-dark d-inline-block text-break" id="indexQrTransferContent" style="font-size: 12px; font-family: monospace; background: #e0f2fe; padding: 2px 6px; border-radius: 4px;">
                                                —
                                            </strong>
                                            <button type="button" class="btn btn-sm btn-link p-0 text-primary text-decoration-none ms-1" onclick="copyIndexTransferContent()" title="Sao chép nội dung chuyển khoản">
                                                <i class="fa-regular fa-copy"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>

                                <div class="text-center pt-1">
                                    <div class="small text-muted fw-bold mb-2">
                                        <span>📷 Quét mã QR để thanh toán</span>
                                    </div>
                                    <div class="d-inline-block bg-white p-2 rounded-3 shadow-sm border" style="border-color: #cbd5e1 !important;">
                                        <img id="indexQrImg" 
                                             src="https://img.vietqr.io/image/MB-8381668888-compact2.png?amount=30000&addInfo=NOP%20LPXT&accountName=TRUONG%20CAO%20DANG%20Y%20HA%20NOI" 
                                             alt="Mã VietQR MB Bank" 
                                             class="img-fluid rounded" 
                                             style="max-width: 200px; height: auto;" />
                                    </div>
                                    <div class="mt-2 text-danger fw-bold" style="font-size: 12px;">
                                        ⚠️ Vui lòng nhập đúng nội dung chuyển khoản
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light py-2">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Hủy bỏ</button>
                    <button type="submit" class="btn btn-warning fw-bold text-dark px-4">
                        <i class="fa-solid fa-check me-1"></i> Xác nhận đã thu 30.000đ
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
