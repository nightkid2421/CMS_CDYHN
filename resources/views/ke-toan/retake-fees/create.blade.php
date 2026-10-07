@extends('layouts.admin')

@section('title', 'Lập phiếu thu Học lại, Thi lại — Kế toán')
@section('page-title', 'Kế toán — Lập phiếu thu Học lại / Thi lại')
@section('breadcrumb')
    <a href="{{ route('dashboard') }}" class="text-decoration-none text-muted">Dashboard</a> / 
    <a href="{{ route('ke-toan.retake-fees.index') }}" class="text-decoration-none text-muted">Thu học lại, thi lại</a> / 
    <span class="text-dark fw-semibold">Lập phiếu thu mới</span>
@endsection

@section('content')
<div class="container-fluid px-0">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h3 class="fw-bold mb-1 text-dark" style="font-size: 22px;">
                <i class="fa-solid fa-file-invoice-dollar text-primary me-2"></i>Lập Phiếu Thu Tiền Học Lại / Thi Lại
            </h3>
            <p class="text-muted mb-0" style="font-size: 13.5px;">
                Chọn sinh viên, môn học và số tín chỉ để tự động tính tiền và xuất Phiếu thu 2 liên A4
            </p>
        </div>
        <a href="{{ route('ke-toan.retake-fees.index') }}" class="btn btn-outline-secondary btn-sm px-3 bg-white">
            <i class="fa-solid fa-arrow-left me-1"></i> Quay lại danh sách
        </a>
    </div>

    <form method="POST" action="{{ route('ke-toan.retake-fees.store') }}" id="retakeForm">
        @csrf
        <div class="row g-3">
            {{-- Cột 1: Thông tin Sinh viên & Phân loại --}}
            <div class="col-md-5">
                <div class="card p-3 shadow-sm border bg-white h-100" style="border-radius: 10px;">
                    <h6 class="fw-bold text-dark border-bottom pb-2 mb-3">
                        <i class="fa-solid fa-user-graduate text-primary me-2"></i>1. Thông tin Sinh viên & Đợt thu
                    </h6>

                    {{-- Chọn Sinh viên --}}
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-dark">Sinh viên nộp tiền: <span class="text-danger">*</span></label>
                        <select name="student_id" id="studentSelect" class="form-select" required onchange="updateStudentInfo()">
                            <option value="">-- Chọn sinh viên --</option>
                            @foreach($students as $st)
                            <option value="{{ $st->id }}" 
                                    data-code="{{ $st->student_code }}" 
                                    data-phone="{{ $st->phone }}" 
                                    data-class="{{ $st->studentClass ? $st->studentClass->name : ($st->batch ? $st->batch->code . ' Chung' : 'Chưa phân lớp') }}"
                                    data-major="{{ $st->studentClass ? $st->studentClass->major_name : '—' }}"
                                    {{ (old('student_id') == $st->id || (isset($selectedStudent) && $selectedStudent->id == $st->id)) ? 'selected' : '' }}>
                                {{ $st->student_code }} — {{ $st->full_name }} ({{ $st->studentClass ? $st->studentClass->name : ($st->batch ? $st->batch->code : '') }})
                            </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Box hiển thị nhanh thông tin sinh viên --}}
                    <div id="studentInfoBox" class="alert alert-light border shadow-sm p-3 mb-3" style="border-radius: 8px; display: none;">
                        <div class="row g-2 small">
                            <div class="col-6"><span class="text-muted">MSSV:</span> <strong id="infoCode" class="text-primary">—</strong></div>
                            <div class="col-6"><span class="text-muted">SĐT:</span> <strong id="infoPhone">—</strong></div>
                            <div class="col-12"><span class="text-muted">Lớp:</span> <strong id="infoClass">—</strong></div>
                            <div class="col-12"><span class="text-muted">Khối ngành:</span> <span id="infoMajor" class="badge bg-primary-subtle text-primary border border-primary-subtle">—</span></div>
                        </div>
                    </div>

                    {{-- Loại thu tiền --}}
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-dark">Loại hình thu tiền: <span class="text-danger">*</span></label>
                        <div class="d-flex gap-2">
                            <div class="form-check form-check-inline flex-fill border rounded p-2 ps-4 bg-light">
                                <input class="form-check-input" type="radio" name="type" id="typeHocLai" value="hoc_lai" checked onchange="changeType()">
                                <label class="form-check-label fw-bold text-primary" for="typeHocLai">📚 Học lại</label>
                            </div>
                            <div class="form-check form-check-inline flex-fill border rounded p-2 ps-4 bg-light">
                                <input class="form-check-input" type="radio" name="type" id="typeThiLai" value="thi_lai" onchange="changeType()">
                                <label class="form-check-label fw-bold text-warning-emphasis" for="typeThiLai">📝 Thi lại</label>
                            </div>
                            <div class="form-check form-check-inline flex-fill border rounded p-2 ps-4 bg-light">
                                <input class="form-check-input" type="radio" name="type" id="typeCaiThien" value="cai_thien" onchange="changeType()">
                                <label class="form-check-label fw-bold text-info" for="typeCaiThien">📈 Cải thiện</label>
                            </div>
                        </div>
                    </div>

                    {{-- Học kỳ & Năm học --}}
                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label small fw-bold text-dark">Học kỳ:</label>
                            <select name="semester_number" class="form-select form-select-sm">
                                @for($i=1; $i<=6; $i++)
                                <option value="{{ $i }}" {{ old('semester_number', 1) == $i ? 'selected' : '' }}>Học kỳ {{ $i }}</option>
                                @endfor
                            </select>
                        </div>
                        <div class="col-6">
                            <label class="form-label small fw-bold text-dark">Năm học:</label>
                            <input type="text" name="academic_year" class="form-control form-control-sm" value="{{ old('academic_year', '2026 - 2027') }}">
                        </div>
                    </div>

                    {{-- Tên đợt thu --}}
                    <div class="mb-2">
                        <label class="form-label small fw-bold text-dark">Đợt thi / Đợt học lại:</label>
                        <input type="text" name="session_name" class="form-control form-control-sm" value="{{ old('session_name', 'Đợt 1 - Học kỳ I 2026-2027') }}" placeholder="Ví dụ: Đợt thi lại Tháng 08/2026">
                    </div>
                </div>
            </div>

            {{-- Cột 2: Thông tin Môn học & Tính tiền --}}
            <div class="col-md-7">
                <div class="card p-3 shadow-sm border bg-white h-100" style="border-radius: 10px;">
                    <h6 class="fw-bold text-dark border-bottom pb-2 mb-3">
                        <i class="fa-solid fa-calculator text-primary me-2"></i>2. Thông tin Môn học & Định mức tiền
                    </h6>

                    {{-- Môn học mẫu chọn nhanh --}}
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-dark">Gợi ý chọn nhanh môn học Y Dược:</label>
                        <select id="quickSubjectSelect" class="form-select form-select-sm bg-light" onchange="pickSubject(this)">
                            <option value="">-- Chọn môn học mẫu để tự điền --</option>
                            @foreach($defaultSubjects as $sub)
                            <option value="{{ $sub['code'] }}" 
                                    data-name="{{ $sub['name'] }}" 
                                    data-credits="{{ $sub['credits'] }}" 
                                    data-price-hl="{{ $sub['price_hl'] }}" 
                                    data-price-tl="{{ $sub['price_tl'] }}">
                                {{ $sub['name'] }} ({{ $sub['credits'] }} TC) — Học lại: {{ number_format($sub['price_hl']) }}đ | Thi lại: {{ number_format($sub['price_tl']) }}đ
                            </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="row g-2 mb-3">
                        <div class="col-md-8">
                            <label class="form-label small fw-bold text-dark">Tên môn học / Học phần: <span class="text-danger">*</span></label>
                            <input type="text" name="subject_name" id="subjectName" class="form-control" placeholder="Ví dụ: Giải phẫu - Sinh lý" value="{{ old('subject_name') }}" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold text-dark">Mã môn học:</label>
                            <input type="text" name="subject_code" id="subjectCode" class="form-control" placeholder="Ví dụ: GP-SL" value="{{ old('subject_code') }}">
                        </div>
                    </div>

                    <div class="row g-2 mb-3">
                        <div class="col-md-4">
                            <label class="form-label small fw-bold text-dark">Số tín chỉ: <span class="text-danger">*</span></label>
                            <input type="number" name="credits" id="creditsInput" class="form-control" value="{{ old('credits', 3) }}" min="1" max="10" required oninput="calcTotal()">
                        </div>
                        <div class="col-md-8">
                            <label class="form-label small fw-bold text-dark">Đơn giá / tín chỉ (hoặc đơn giá môn thi): <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <input type="number" name="unit_price" id="unitPriceInput" class="form-control" value="{{ old('unit_price', 350000) }}" step="10000" min="0" required oninput="calcTotal()">
                                <span class="input-group-text bg-light">đ / TC</span>
                            </div>
                        </div>
                    </div>

                    {{-- Khung Tổng tiền thành toán --}}
                    <div class="card p-3 border-0 bg-primary-subtle mb-3" style="border-radius: 8px;">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <span class="text-primary-emphasis fw-bold small text-uppercase">Tổng số tiền phải nộp:</span>
                                <div class="fs-3 fw-bold text-primary" id="displayTotal">1,050,000 đ</div>
                                <small class="text-muted" id="displayWords">Một triệu không trăm năm mươi nghìn đồng chẵn./.</small>
                            </div>
                            <input type="hidden" name="total_amount" id="totalAmountInput" value="1050000">
                        </div>
                    </div>

                    {{-- Phương thức & Trạng thái --}}
                    <div class="row g-2 mb-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-dark">Hình thức thanh toán: <span class="text-danger">*</span></label>
                            <select name="payment_method" class="form-select">
                                <option value="chuyen_khoan">📱 Chuyển khoản (VietQR MB Bank)</option>
                                <option value="tien_mat">💵 Nộp tiền mặt tại quầy</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-dark">Trạng thái thu tiền: <span class="text-danger">*</span></label>
                            <select name="payment_status" class="form-select">
                                <option value="da_thu">✓ Đã thu tiền ngay (Xuất phiếu)</option>
                                <option value="chua_thu">⏳ Tạo phiếu chờ sinh viên nộp</option>
                            </select>
                        </div>
                    </div>

                    {{-- Ghi chú --}}
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-dark">Ghi chú (nếu có):</label>
                        <input type="text" name="note" class="form-control form-control-sm" placeholder="Nhập ghi chú hoặc lý do học lại/thi lại...">
                    </div>

                    {{-- Nút Submit --}}
                    <div class="d-flex gap-2 justify-content-end mt-4">
                        <a href="{{ route('ke-toan.retake-fees.index') }}" class="btn btn-secondary px-3">Hủy bỏ</a>
                        <button type="submit" class="btn btn-primary fw-bold px-4 shadow-sm" style="background:#0284c7; border:none; height: 42px;">
                            <i class="fa-solid fa-print me-1.5"></i> Lưu & Xuất Phiếu Thu (2 liên A4)
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

<script>
    function updateStudentInfo() {
        const select = document.getElementById('studentSelect');
        const opt = select.options[select.selectedIndex];
        const box = document.getElementById('studentInfoBox');
        if (opt && opt.value) {
            document.getElementById('infoCode').textContent = opt.getAttribute('data-code');
            document.getElementById('infoPhone').textContent = opt.getAttribute('data-phone') || 'Chưa có';
            document.getElementById('infoClass').textContent = opt.getAttribute('data-class');
            document.getElementById('infoMajor').textContent = opt.getAttribute('data-major');
            box.style.display = 'block';
        } else {
            box.style.display = 'none';
        }
    }

    function changeType() {
        const isThiLai = document.getElementById('typeThiLai').checked;
        const unitPriceInput = document.getElementById('unitPriceInput');
        const creditsInput = document.getElementById('creditsInput');
        
        if (isThiLai) {
            creditsInput.value = 1;
            unitPriceInput.value = 200000;
        } else {
            creditsInput.value = 3;
            unitPriceInput.value = 350000;
        }
        calcTotal();
    }

    function pickSubject(select) {
        const opt = select.options[select.selectedIndex];
        if (!opt || !opt.value) return;

        document.getElementById('subjectCode').value = opt.value;
        document.getElementById('subjectName').value = opt.getAttribute('data-name');
        
        const isThiLai = document.getElementById('typeThiLai').checked;
        if (isThiLai) {
            document.getElementById('creditsInput').value = 1;
            document.getElementById('unitPriceInput').value = opt.getAttribute('data-price-tl') || 200000;
        } else {
            document.getElementById('creditsInput').value = opt.getAttribute('data-credits') || 3;
            document.getElementById('unitPriceInput').value = 350000;
        }
        calcTotal();
    }

    function calcTotal() {
        const credits = parseFloat(document.getElementById('creditsInput').value) || 0;
        const unitPrice = parseFloat(document.getElementById('unitPriceInput').value) || 0;
        const total = credits * unitPrice;

        document.getElementById('totalAmountInput').value = total;
        document.getElementById('displayTotal').textContent = total.toLocaleString('vi-VN') + ' đ';
    }

    document.addEventListener('DOMContentLoaded', function() {
        updateStudentInfo();
        calcTotal();
    });
</script>
@endsection
