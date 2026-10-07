@extends('layouts.admin')

@section('title', 'Phát sinh học phí sinh viên hàng loạt')
@section('page-title', 'Kế toán — Phát sinh học phí hàng loạt')
@section('breadcrumb')
    <a href="{{ route('dashboard') }}" class="text-decoration-none text-muted">Dashboard</a> / 
    <a href="{{ route('ke-toan.semester-fees.index') }}" class="text-decoration-none text-muted">Thu học phí theo kỳ</a> / 
    <span class="text-dark fw-semibold">Phát sinh học phí hàng loạt</span>
@endsection

@section('content')
<div class="container-fluid px-0">
    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
        <div>
            <h3 class="fw-bold mb-1 text-dark" style="font-size: 22px;">
                <i class="fa-solid fa-bolt text-warning me-2"></i>Phát Sinh Học Phí Sinh Viên Hàng Loạt Theo Khóa / Ngành / Lớp
            </h3>
            <p class="text-muted mb-0" style="font-size: 13.5px;">
                Tạo khoản phải thu học phí theo kỳ hàng loạt cho toàn bộ sinh viên đang theo học. Bỏ qua sinh viên đã có công nợ để tránh trùng lặp.
            </p>
        </div>
        <a href="{{ route('ke-toan.semester-fees.index') }}" class="btn btn-outline-secondary px-3 py-2 bg-white fw-semibold shadow-sm">
            <i class="fa-solid fa-arrow-left me-1"></i> Quay lại danh sách
        </a>
    </div>

    @if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center mb-3" role="alert">
        <i class="fa-solid fa-triangle-exclamation fs-5 me-2"></i>
        <div>{{ session('error') }}</div>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    @endif

    <div class="row justify-content-center">
        <div class="col-lg-10 col-xl-9">
            <div class="card p-4 shadow-sm border-0 bg-white mb-4" style="border-radius: 12px;">
                <form method="POST" action="{{ route('ke-toan.debts.generate.store') }}" id="generateFeeForm" onsubmit="return confirmSubmit(event)">
                    @csrf
                    
                    {{-- 1. CHỌN PHẠM VI PHÁT SINH --}}
                    <div class="mb-4">
                        <label class="form-label fw-bold text-dark fs-6 d-flex align-items-center justify-content-between">
                            <span><i class="fa-solid fa-layer-group text-primary me-2"></i>1. Chọn phạm vi phát sinh học phí: <span class="text-danger">*</span></span>
                            <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-2.5 py-1">Nhanh chóng & Tiết kiệm thời gian</span>
                        </label>
                        
                        {{-- Radio Scope Selector Tabs --}}
                        <div class="row g-2 mb-3">
                            <div class="col-md-4">
                                <label class="scope-card border rounded p-3 d-flex align-items-start gap-2 h-100 cursor-pointer transition shadow-xs" id="scopeCardBatch" for="scope_batch" style="cursor: pointer; border-color: #cbd5e1;">
                                    <input type="radio" name="scope_type" id="scope_batch" value="batch" class="form-check-input mt-1" checked onchange="changeScope('batch')">
                                    <div>
                                        <div class="fw-bold text-dark mb-0.5"><i class="fa-solid fa-graduation-cap text-primary me-1"></i> Theo Khóa học</div>
                                        <div class="small text-muted" style="font-size: 12.5px;">Phát sinh nhanh cho toàn bộ sinh viên thuộc Khóa (K26...)</div>
                                    </div>
                                </label>
                            </div>
                            <div class="col-md-4">
                                <label class="scope-card border rounded p-3 d-flex align-items-start gap-2 h-100 cursor-pointer transition shadow-xs" id="scopeCardMajor" for="scope_major" style="cursor: pointer; border-color: #cbd5e1;">
                                    <input type="radio" name="scope_type" id="scope_major" value="major" class="form-check-input mt-1" onchange="changeScope('major')">
                                    <div>
                                        <div class="fw-bold text-dark mb-0.5"><i class="fa-solid fa-book-medical text-success me-1"></i> Theo Ngành đào tạo</div>
                                        <div class="small text-muted" style="font-size: 12.5px;">Phát sinh cho toàn bộ các lớp của 1 Ngành (ĐD, Dược...)</div>
                                    </div>
                                </label>
                            </div>
                            <div class="col-md-4">
                                <label class="scope-card border rounded p-3 d-flex align-items-start gap-2 h-100 cursor-pointer transition shadow-xs" id="scopeCardClasses" for="scope_classes" style="cursor: pointer; border-color: #cbd5e1;">
                                    <input type="radio" name="scope_type" id="scope_classes" value="classes" class="form-check-input mt-1" onchange="changeScope('classes')">
                                    <div>
                                        <div class="fw-bold text-dark mb-0.5"><i class="fa-solid fa-list-check text-info me-1"></i> Chọn Lớp tùy chỉnh</div>
                                        <div class="small text-muted" style="font-size: 12.5px;">Tích chọn 1 hoặc nhiều lớp cụ thể theo ý muốn</div>
                                    </div>
                                </label>
                            </div>
                        </div>

                        {{-- Panel 1: Theo Khóa học --}}
                        <div id="panelBatch" class="p-3 bg-light rounded-3 border mb-3">
                            <div class="row g-3 align-items-center">
                                <div class="col-md-6">
                                    <label class="form-label fw-bold text-dark small mb-1">Khóa học áp dụng:</label>
                                    <select name="batch_id" id="batchSelect" class="form-select" onchange="updateSummary()">
                                        @foreach($batches as $b)
                                        <option value="{{ $b->id }}" {{ $loop->first ? 'selected' : '' }}>{{ $b->name }} ({{ $b->code }})</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-bold text-dark small mb-1">Lọc Ngành (Tùy chọn):</label>
                                    <select name="training_program_id" id="batchMajorFilter" class="form-select" onchange="updateSummary()">
                                        <option value="">-- Tất cả các ngành trong khóa --</option>
                                        @foreach($trainingPrograms as $tp)
                                        <option value="{{ $tp->id }}">{{ $tp->name }} ({{ $tp->code }})</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="mt-2 text-muted small" id="batchPreviewText">
                                <i class="fa-solid fa-circle-check text-success me-1"></i> Đang tải thông tin lớp và sinh viên...
                            </div>
                        </div>

                        {{-- Panel 2: Theo Ngành đào tạo --}}
                        <div id="panelMajor" class="p-3 bg-light rounded-3 border mb-3 d-none">
                            <div class="row g-3 align-items-center">
                                <div class="col-md-6">
                                    <label class="form-label fw-bold text-dark small mb-1">Chọn Ngành đào tạo: <span class="text-danger">*</span></label>
                                    <select name="training_program_id" id="majorSelect" class="form-select" onchange="onMajorSelectChange()">
                                        <option value="">-- Chọn ngành đào tạo --</option>
                                        @foreach($trainingPrograms as $tp)
                                        <option value="{{ $tp->id }}" data-code="{{ $tp->code }}" data-name="{{ $tp->name }}">{{ $tp->name }} ({{ $tp->code }})</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-bold text-dark small mb-1">Khóa học (Tùy chọn):</label>
                                    <select name="batch_id" id="majorBatchFilter" class="form-select" onchange="updateSummary()">
                                        <option value="">-- Tất cả các khóa --</option>
                                        @foreach($batches as $b)
                                        <option value="{{ $b->id }}" {{ $loop->first ? 'selected' : '' }}>{{ $b->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="mt-2 text-muted small" id="majorPreviewText">
                                <i class="fa-solid fa-info-circle text-primary me-1"></i> Chọn ngành để xem số lớp và sinh viên.
                            </div>
                        </div>

                        {{-- Panel 3: Chọn Lớp tùy chỉnh (Multi-select) --}}
                        <div id="panelClasses" class="p-3 bg-light rounded-3 border mb-3 d-none">
                            <div class="d-flex justify-content-between align-items-center mb-2 flex-wrap gap-2">
                                <div class="small fw-bold text-dark">
                                    Danh sách Lớp học (<span id="selectedClassCount">0</span> lớp đã chọn — <span id="selectedStudentCount">0</span> sinh viên):
                                </div>
                                <div class="d-flex gap-2">
                                    <button type="button" class="btn btn-sm btn-outline-primary bg-white py-1 px-2.5" onclick="selectAllClasses(true)">
                                        <i class="fa-solid fa-check-double me-1"></i> Chọn tất cả
                                    </button>
                                    <button type="button" class="btn btn-sm btn-outline-secondary bg-white py-1 px-2.5" onclick="selectAllClasses(false)">
                                        <i class="fa-solid fa-xmark me-1"></i> Bỏ chọn tất cả
                                    </button>
                                </div>
                            </div>

                            {{-- Bộ lọc trong panel lớp --}}
                            <div class="row g-2 mb-2.5">
                                <div class="col-md-6">
                                    <select id="filterClassByMajor" class="form-select form-select-sm" onchange="filterClassList()">
                                        <option value="">-- Lọc theo ngành đào tạo --</option>
                                        @foreach($trainingPrograms as $tp)
                                        <option value="{{ $tp->id }}">{{ $tp->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <input type="text" id="filterClassKeyword" class="form-control form-control-sm" placeholder="Tìm tên lớp hoặc mã lớp (vd: K26N1, K26D...)" onkeyup="filterClassList()">
                                </div>
                            </div>

                            {{-- Lưới Checkbox Lớp học --}}
                            <div class="border rounded bg-white p-2.5" style="max-height: 280px; overflow-y: auto;">
                                <div class="row g-2" id="classListContainer">
                                    @foreach($classes as $cl)
                                    @php
                                        $majorName = $cl->trainingProgramModel?->name ?? $cl->major_name;
                                        $isCssdOrYhct = str_contains(mb_strtolower($majorName), 'sắc đẹp') || str_contains(mb_strtolower($majorName), 'cổ truyền');
                                        $badgeColor = $isCssdOrYhct ? 'bg-warning-subtle text-warning-emphasis' : 'bg-primary-subtle text-primary';
                                    @endphp
                                    <div class="col-md-6 class-item" data-batch="{{ $cl->batch_id }}" data-major="{{ $cl->training_program_id }}" data-name="{{ mb_strtolower($cl->name) }}" data-code="{{ mb_strtolower($cl->code) }}" data-students="{{ $cl->students_count }}">
                                        <label class="d-flex align-items-center justify-content-between p-2 border rounded hover-bg-light cursor-pointer mb-0 h-100" style="cursor: pointer;">
                                            <div class="d-flex align-items-center gap-2">
                                                <input type="checkbox" name="class_ids[]" value="{{ $cl->id }}" class="form-check-input class-checkbox mt-0" data-count="{{ $cl->students_count }}" onchange="updateClassCount()">
                                                <div>
                                                    <div class="fw-semibold text-dark text-truncate" style="max-width: 210px; font-size: 13.5px;" title="{{ $cl->name }}">
                                                        <span class="badge bg-secondary me-1">{{ $cl->code }}</span>{{ $cl->name }}
                                                    </div>
                                                    <div class="text-muted" style="font-size: 11.5px;">
                                                        <span class="badge {{ $badgeColor }} py-0.5 px-1.5 me-1">{{ $cl->trainingProgramModel?->name ?? 'Chuyên ngành' }}</span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="text-end ps-2">
                                                <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1" style="font-size: 12px;">
                                                    {{ $cl->students_count }} SV
                                                </span>
                                            </div>
                                        </label>
                                    </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- 2. CƠ CHẾ ĐỊNH MỨC HỌC PHÍ --}}
                    <div class="mb-4">
                        <label class="form-label fw-bold text-dark fs-6 d-flex align-items-center justify-content-between">
                            <span><i class="fa-solid fa-coins text-warning me-2"></i>2. Mức học phí áp dụng: <span class="text-danger">*</span></span>
                        </label>

                        <div class="row g-2 mb-3">
                            <div class="col-md-6">
                                <label class="border rounded p-3 d-flex align-items-start gap-2 h-100 cursor-pointer shadow-xs" id="cardFeeAuto" for="fee_auto" style="cursor: pointer; border-color: #0284c7; background: #f0f9ff;">
                                    <input type="radio" name="fee_mode" id="fee_auto" value="auto_by_major" class="form-check-input mt-1" checked onchange="changeFeeMode('auto')">
                                    <div>
                                        <div class="fw-bold text-dark mb-1">
                                            <i class="fa-solid fa-wand-magic-sparkles text-primary me-1"></i> Tự động theo định mức từng ngành
                                            <span class="badge bg-success ms-1">Khuyên dùng</span>
                                        </div>
                                        <div class="small text-muted" style="font-size: 12.5px;">
                                            • Y sĩ / Điều dưỡng / Dược: <strong>10.500.000 đ/kỳ</strong><br>
                                            • Chăm sóc sắc đẹp / YHCT: <strong>9.750.000 đ/kỳ</strong>
                                        </div>
                                    </div>
                                </label>
                            </div>
                            <div class="col-md-6">
                                <label class="border rounded p-3 d-flex align-items-start gap-2 h-100 cursor-pointer shadow-xs" id="cardFeeFixed" for="fee_fixed" style="cursor: pointer; border-color: #cbd5e1;">
                                    <input type="radio" name="fee_mode" id="fee_fixed" value="fixed" class="form-check-input mt-1" onchange="changeFeeMode('fixed')">
                                    <div>
                                        <div class="fw-bold text-dark mb-1">
                                            <i class="fa-solid fa-tag text-secondary me-1"></i> Áp dụng 1 mức tiền chung cố định
                                        </div>
                                        <div class="small text-muted" style="font-size: 12.5px;">
                                            Tất cả sinh viên trong đợt phát sinh đều nộp cùng một số tiền chỉ định dưới đây.
                                        </div>
                                    </div>
                                </label>
                            </div>
                        </div>

                        {{-- Panel nhập tiền tùy chọn nếu chọn Fixed --}}
                        <div id="panelFixedAmount" class="p-3 bg-light rounded-3 border mb-3 d-none">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label fw-bold text-dark small mb-1">Biểu phí chuẩn (Tùy chọn):</label>
                                    <select name="fee_catalog_id" id="feeCatalogSelect" class="form-select" onchange="onFeeCatalogChange()">
                                        <option value="">-- Nhập định mức tùy ý --</option>
                                        @foreach($feeCatalogs as $cat)
                                        <option value="{{ $cat->id }}" data-amount="{{ (int)$cat->amount }}" data-name="{{ $cat->name }}">
                                            {{ $cat->name }} ({{ number_format($cat->amount) }} đ)
                                        </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-bold text-dark small mb-1">Số tiền nộp / sinh viên (VNĐ): <span class="text-danger">*</span></label>
                                    <input type="number" name="amount" id="amountInput" class="form-control fw-bold text-primary" value="10500000" step="50000">
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- 3. HỌC KỲ, HẠN NỘP & TIÊU ĐỀ --}}
                    <div class="mb-4">
                        <label class="form-label fw-bold text-dark fs-6">
                            <i class="fa-solid fa-calendar-check text-info me-2"></i>3. Học kỳ & Hạn nộp học phí: <span class="text-danger">*</span>
                        </label>

                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold text-dark small mb-1">Học kỳ phát sinh: <span class="text-danger">*</span></label>
                                <select name="semester_number" id="semesterSelect" class="form-select" required onchange="updateBillingTitle()">
                                    <option value="1" selected>Học kỳ I</option>
                                    <option value="2">Học kỳ II</option>
                                    <option value="3">Học kỳ III</option>
                                    <option value="4">Học kỳ IV</option>
                                    <option value="5">Học kỳ V</option>
                                    <option value="6">Học kỳ VI</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold text-dark small mb-1">Hạn cuối nộp học phí: <span class="text-danger">*</span></label>
                                <input type="date" name="due_date" id="dueDateInput" class="form-control" value="{{ now()->addDays(30)->format('Y-m-d') }}" required onchange="updateSummary()">
                            </div>
                        </div>

                        <div>
                            <label class="form-label fw-semibold text-dark small mb-1">Tiêu đề đợt thu học phí:</label>
                            <input type="text" name="billing_period" id="billingPeriodInput" class="form-control" value="Học phí Học kỳ I (Năm học 2026 - 2027)" required>
                        </div>
                    </div>

                    {{-- 4. HỘP TỔNG KẾT XEM TRƯỚC (LIVE SUMMARY PREVIEW) --}}
                    <div class="alert p-3 mb-4 rounded-3 border" style="background:#f8fafc; border-color:#e2e8f0;">
                        <div class="d-flex align-items-center gap-2 mb-2">
                            <i class="fa-solid fa-clipboard-check text-primary fs-5"></i>
                            <strong class="text-dark">Tóm tắt thông tin phát sinh công nợ:</strong>
                        </div>
                        <div class="row g-2 small text-muted">
                            <div class="col-md-6">
                                <div>• Phạm vi phát sinh: <strong class="text-dark" id="sumScopeText">Toàn bộ Khóa K26</strong></div>
                                <div>• Số lượng lớp dự kiến: <strong class="text-primary" id="sumClassCount">17 lớp</strong></div>
                                <div>• Tổng sinh viên dự kiến: <strong class="text-success fs-6" id="sumStudentCount">1.034 sinh viên</strong></div>
                            </div>
                            <div class="col-md-6">
                                <div>• Cơ chế mức học phí: <strong class="text-dark" id="sumFeeText">Tự động chuẩn theo ngành (10.5M / 9.75M)</strong></div>
                                <div>• Học kỳ: <strong class="text-dark" id="sumSemesterText">Học kỳ I</strong></div>
                                <div>• Hạn nộp: <strong class="text-danger" id="sumDueDateText">{{ now()->addDays(30)->format('d/m/Y') }}</strong></div>
                            </div>
                        </div>
                    </div>

                    <button type="submit" id="submitBtn" class="btn btn-primary w-100 py-2.5 fw-bold shadow" style="background:#0284c7; border:none; border-radius: 8px; font-size: 16px;">
                        <i class="fa-solid fa-bolt me-1.5"></i> TIẾN HÀNH PHÁT SINH HỌC PHÍ HÀNG LOẠT
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

{{-- Dữ liệu JSON các lớp học từ PHP để JS xử lý real-time --}}
<script>
const allClassesData = @json($classes);
const allBatchesData = @json($batches);
const allMajorsData = @json($trainingPrograms);

let currentScope = 'batch';
let currentFeeMode = 'auto';

function changeScope(scope) {
    currentScope = scope;
    document.querySelectorAll('.scope-card').forEach(card => {
        card.style.borderColor = '#cbd5e1';
        card.style.background = '#ffffff';
    });

    document.getElementById('panelBatch').classList.add('d-none');
    document.getElementById('panelMajor').classList.add('d-none');
    document.getElementById('panelClasses').classList.add('d-none');

    if (scope === 'batch') {
        document.getElementById('scopeCardBatch').style.borderColor = '#0284c7';
        document.getElementById('scopeCardBatch').style.background = '#f0f9ff';
        document.getElementById('panelBatch').classList.remove('d-none');
    } else if (scope === 'major') {
        document.getElementById('scopeCardMajor').style.borderColor = '#0284c7';
        document.getElementById('scopeCardMajor').style.background = '#f0f9ff';
        document.getElementById('panelMajor').classList.remove('d-none');
        if (!document.getElementById('majorSelect').value && allMajorsData.length > 0) {
            document.getElementById('majorSelect').selectedIndex = 1;
        }
    } else if (scope === 'classes') {
        document.getElementById('scopeCardClasses').style.borderColor = '#0284c7';
        document.getElementById('scopeCardClasses').style.background = '#f0f9ff';
        document.getElementById('panelClasses').classList.remove('d-none');
        // Tự động tick tất cả nếu chưa tick cái nào
        const checkedCount = document.querySelectorAll('.class-checkbox:checked').length;
        if (checkedCount === 0) {
            selectAllClasses(true);
        }
    }

    updateSummary();
}

function changeFeeMode(mode) {
    currentFeeMode = mode;
    const cardAuto = document.getElementById('cardFeeAuto');
    const cardFixed = document.getElementById('cardFeeFixed');
    const panelFixed = document.getElementById('panelFixedAmount');

    if (mode === 'auto') {
        cardAuto.style.borderColor = '#0284c7';
        cardAuto.style.background = '#f0f9ff';
        cardFixed.style.borderColor = '#cbd5e1';
        cardFixed.style.background = '#ffffff';
        panelFixed.classList.add('d-none');
    } else {
        cardFixed.style.borderColor = '#0284c7';
        cardFixed.style.background = '#f0f9ff';
        cardAuto.style.borderColor = '#cbd5e1';
        cardAuto.style.background = '#ffffff';
        panelFixed.classList.remove('d-none');
    }

    updateSummary();
}

function onMajorSelectChange() {
    updateSummary();
}

function selectAllClasses(checked) {
    const visibleItems = document.querySelectorAll('.class-item:not(.d-none) .class-checkbox');
    visibleItems.forEach(cb => cb.checked = checked);
    updateClassCount();
}

function filterClassList() {
    const majorId = document.getElementById('filterClassByMajor').value;
    const keyword = document.getElementById('filterClassKeyword').value.trim().toLowerCase();

    document.querySelectorAll('.class-item').forEach(item => {
        const itemMajor = item.getAttribute('data-major');
        const itemName = item.getAttribute('data-name');
        const itemCode = item.getAttribute('data-code');

        let matchMajor = !majorId || itemMajor === majorId;
        let matchKw = !keyword || itemName.includes(keyword) || itemCode.includes(keyword);

        if (matchMajor && matchKw) {
            item.classList.remove('d-none');
        } else {
            item.classList.add('d-none');
        }
    });
}

function updateClassCount() {
    let count = 0;
    let studentSum = 0;
    document.querySelectorAll('.class-checkbox:checked').forEach(cb => {
        count++;
        studentSum += parseInt(cb.getAttribute('data-count') || 0);
    });

    document.getElementById('selectedClassCount').textContent = count;
    document.getElementById('selectedStudentCount').textContent = studentSum.toLocaleString('vi-VN');
    updateSummary();
}

function onFeeCatalogChange() {
    const catSelect = document.getElementById('feeCatalogSelect');
    const opt = catSelect.options[catSelect.selectedIndex];
    const amount = opt.getAttribute('data-amount');
    const name = opt.getAttribute('data-name');
    if (amount && parseInt(amount) > 0) {
        document.getElementById('amountInput').value = amount;
    }
    if (name) {
        const sem = document.getElementById('semesterSelect').value;
        const roman = ['I', 'II', 'III', 'IV', 'V', 'VI'][parseInt(sem) - 1] || sem;
        document.getElementById('billingPeriodInput').value = `${name} - Kỳ ${roman} (2026 - 2027)`;
    }
    updateSummary();
}

function updateBillingTitle() {
    const sem = document.getElementById('semesterSelect').value;
    const roman = ['I', 'II', 'III', 'IV', 'V', 'VI'][parseInt(sem) - 1] || sem;
    document.getElementById('billingPeriodInput').value = `Học phí Học kỳ ${roman} (Năm học 2026 - 2027)`;
    updateSummary();
}

function updateSummary() {
    let scopeText = '';
    let classCount = 0;
    let studentCount = 0;

    if (currentScope === 'batch') {
        const bSelect = document.getElementById('batchSelect');
        const mFilter = document.getElementById('batchMajorFilter');
        const bId = bSelect.value;
        const mId = mFilter.value;
        const bText = bSelect.options[bSelect.selectedIndex]?.text || '';
        const mText = mFilter.options[mFilter.selectedIndex]?.text || '';

        let filtered = allClassesData.filter(cl => !bId || cl.batch_id == bId);
        if (mId) {
            filtered = filtered.filter(cl => cl.training_program_id == mId);
            scopeText = `${bText} — ${mText}`;
        } else {
            scopeText = `Toàn bộ ${bText}`;
        }

        classCount = filtered.length;
        studentCount = filtered.reduce((sum, cl) => sum + (cl.students_count || 0), 0);

        document.getElementById('batchPreviewText').innerHTML = 
            `<i class="fa-solid fa-circle-check text-success me-1"></i> Tìm thấy <strong>${classCount} lớp</strong> với tổng số <strong>${studentCount.toLocaleString('vi-VN')} sinh viên</strong> đang học.`;

    } else if (currentScope === 'major') {
        const mSelect = document.getElementById('majorSelect');
        const bFilter = document.getElementById('majorBatchFilter');
        const mId = mSelect.value;
        const bId = bFilter.value;
        const mText = mSelect.options[mSelect.selectedIndex]?.text || '';
        const bText = bFilter.options[bFilter.selectedIndex]?.text || '';

        let filtered = allClassesData.filter(cl => !mId || cl.training_program_id == mId);
        if (bId) {
            filtered = filtered.filter(cl => cl.batch_id == bId);
            scopeText = `Ngành ${mText} (${bText})`;
        } else {
            scopeText = `Ngành ${mText}`;
        }

        classCount = filtered.length;
        studentCount = filtered.reduce((sum, cl) => sum + (cl.students_count || 0), 0);

        document.getElementById('majorPreviewText').innerHTML = 
            `<i class="fa-solid fa-circle-check text-success me-1"></i> Ngành này có <strong>${classCount} lớp</strong> với <strong>${studentCount.toLocaleString('vi-VN')} sinh viên</strong> đang học.`;

    } else if (currentScope === 'classes') {
        const checkedBoxes = document.querySelectorAll('.class-checkbox:checked');
        classCount = checkedBoxes.length;
        studentCount = 0;
        checkedBoxes.forEach(cb => studentCount += parseInt(cb.getAttribute('data-count') || 0));
        scopeText = `${classCount} lớp học được chọn tùy chỉnh`;
    }

    document.getElementById('sumScopeText').textContent = scopeText;
    document.getElementById('sumClassCount').textContent = `${classCount} lớp`;
    document.getElementById('sumStudentCount').textContent = `${studentCount.toLocaleString('vi-VN')} sinh viên`;

    // Fee text
    if (currentFeeMode === 'auto') {
        document.getElementById('sumFeeText').textContent = 'Tự động theo ngành (10.500.000đ / 9.750.000đ)';
    } else {
        const amt = parseInt(document.getElementById('amountInput').value || 0);
        document.getElementById('sumFeeText').textContent = `Cố định ${amt.toLocaleString('vi-VN')} đ/SV`;
    }

    // Semester
    const sem = document.getElementById('semesterSelect').value;
    const roman = ['I', 'II', 'III', 'IV', 'V', 'VI'][parseInt(sem) - 1] || sem;
    document.getElementById('sumSemesterText').textContent = `Học kỳ ${roman}`;

    // Due date
    const dVal = document.getElementById('dueDateInput').value;
    if (dVal) {
        const parts = dVal.split('-');
        if (parts.length === 3) {
            document.getElementById('sumDueDateText').textContent = `${parts[2]}/${parts[1]}/${parts[0]}`;
        }
    }
}

function confirmSubmit(e) {
    if (currentScope === 'classes') {
        const checkedCount = document.querySelectorAll('.class-checkbox:checked').length;
        if (checkedCount === 0) {
            alert('Vui lòng tích chọn ít nhất một Lớp học!');
            return false;
        }
    }

    const scope = document.getElementById('sumScopeText').textContent;
    const classes = document.getElementById('sumClassCount').textContent;
    const students = document.getElementById('sumStudentCount').textContent;
    const sem = document.getElementById('sumSemesterText').textContent;

    const msg = `XÁC NHẬN PHÁT SINH HỌC PHÍ:\n\n` +
        `• Phạm vi: ${scope}\n` +
        `• Số lớp: ${classes}\n` +
        `• Số sinh viên: ${students}\n` +
        `• Học kỳ: ${sem}\n\n` +
        `Bạn có chắc chắn muốn tiến hành phát sinh công nợ học phí không?`;

    return confirm(msg);
}

// Khởi chạy khi load trang
document.addEventListener('DOMContentLoaded', function() {
    changeScope('batch');
});
</script>
@endsection
