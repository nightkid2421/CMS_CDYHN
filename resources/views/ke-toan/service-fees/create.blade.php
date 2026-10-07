@extends('layouts.admin')

@section('title', 'Lập phiếu thu dịch vụ phát sinh')
@section('page-title', 'Phòng Kế hoạch Tài chính — Lập phiếu thu dịch vụ')
@section('breadcrumb')
    <a href="{{ route('dashboard') }}" class="text-decoration-none text-muted">Dashboard</a> / <a href="{{ route('ke-toan.index') }}" class="text-decoration-none text-muted">Phòng Kế hoạch Tài chính</a> / <a href="{{ route('ke-toan.service-fees.index') }}" class="text-decoration-none text-muted">Thu dịch vụ</a> / <span class="text-dark fw-semibold">Lập phiếu mới</span>
@endsection

@section('content')
<div class="container-fluid px-0">
    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
        <div>
            <h3 class="fw-bold mb-1 text-dark" style="font-size: 22px;">
                <i class="fa-solid fa-file-invoice-dollar text-primary me-2"></i>Lập Phiếu Thu Dịch Vụ Phát Sinh
            </h3>
            <p class="text-muted small mb-0">Thu phí làm lại thẻ SV, mua áo đồng phục (HSSV) hoặc Cấp lại văn bằng, chứng chỉ (Đào tạo)</p>
        </div>
        <a href="{{ route('ke-toan.service-fees.index') }}" class="btn btn-outline-secondary btn-sm bg-white shadow-sm">
            <i class="fa-solid fa-arrow-left me-1"></i> Quay lại danh sách
        </a>
    </div>

    @if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="fa-solid fa-triangle-exclamation me-2"></i> {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    <div class="row justify-content-center">
        <div class="col-lg-9">
            <div class="card p-4 shadow-sm border bg-white" style="border-radius: 10px;">
                <form action="{{ route('ke-toan.service-fees.store') }}" method="POST">
                    @csrf

                    {{-- 1. Tìm kiếm sinh viên --}}
                    <div class="mb-4">
                        <label class="form-label fw-bold text-dark fs-6">
                            1. Tìm kiếm sinh viên nộp phí <span class="text-danger">*</span>
                        </label>
                        <div class="input-group">
                            <span class="input-group-text bg-white"><i class="fa-solid fa-magnifying-glass text-primary"></i></span>
                            <input type="text" id="studentSearchInput" class="form-control" placeholder="Nhập MSSV hoặc Họ tên sinh viên để tìm nhanh..." autocomplete="off">
                        </div>
                        <div id="searchResults" class="list-group mt-1 shadow-sm d-none" style="max-height: 220px; overflow-y: auto; position: absolute; z-index: 1000; width: 95%;"></div>

                        <input type="hidden" name="student_id" id="selectedStudentId" required>

                        {{-- Card hiển thị sinh viên đã chọn --}}
                        <div id="selectedStudentCard" class="alert alert-primary d-none mt-3 p-3">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <h6 class="fw-bold mb-1" id="dispStudentName"></h6>
                                    <div class="small">
                                        <span>MSSV: <strong id="dispStudentCode"></strong></span> • 
                                        <span>Lớp: <strong id="dispStudentClass"></strong></span> • 
                                        <span>Ngày sinh: <span id="dispStudentDob"></span></span>
                                    </div>
                                    <div class="small mt-1 text-secondary">
                                        <i class="fa-solid fa-location-dot text-danger me-1"></i> Địa chỉ (2 cấp): <strong id="dispStudentAddress"></strong>
                                    </div>
                                </div>
                                <button type="button" class="btn btn-sm btn-outline-danger" onclick="clearSelectedStudent()">
                                    <i class="fa-solid fa-xmark"></i> Chọn lại
                                </button>
                            </div>
                        </div>
                    </div>

                    {{-- 2. Chọn đơn vị và dịch vụ --}}
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-bold text-dark">2. Đơn vị đề xuất thu <span class="text-danger">*</span></label>
                            <select name="source_department" id="sourceDepartment" class="form-select" required onchange="onDepartmentChange()">
                                <option value="HSSV">Phòng Công tác HSSV</option>
                                <option value="DAO_TAO">Phòng Quản lý Đào tạo</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold text-dark">3. Dịch vụ thu phí <span class="text-danger">*</span></label>
                            <select name="service_preset" id="servicePreset" class="form-select" required onchange="onPresetChange()">
                                {{-- Options will be populated by JS --}}
                            </select>
                        </div>
                    </div>

                    {{-- Tên dịch vụ & Loại --}}
                    <input type="hidden" name="service_type" id="serviceType" value="the_sinh_vien">
                    <div class="mb-3">
                        <label class="form-label fw-bold text-dark">Tên dịch vụ hiển thị trên biên lai <span class="text-danger">*</span></label>
                        <input type="text" name="service_name" id="serviceName" class="form-control fw-bold" value="Làm lại thẻ sinh viên (Cấp lại do mất/hỏng)" required>
                    </div>

                    {{-- 3. Số lượng & Đơn giá & Thành tiền --}}
                    <div class="row g-3 mb-3">
                        <div class="col-md-4">
                            <label class="form-label fw-bold text-dark">Số lượng <span class="text-danger">*</span></label>
                            <input type="number" name="quantity" id="quantity" class="form-control text-center fw-bold" value="1" min="1" max="100" required oninput="calcTotal()">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold text-dark">Đơn giá (VNĐ) <span class="text-danger">*</span></label>
                            <input type="number" name="amount" id="unitPrice" class="form-control text-end fw-bold" value="50000" min="1000" step="1000" required oninput="calcTotal()">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold text-dark">Tổng thành tiền</label>
                            <input type="text" id="totalDisplay" class="form-control text-end fw-bold fs-5 text-success bg-light" value="50,000 đ" readonly>
                        </div>
                    </div>

                    {{-- 4. Hình thức thanh toán & Ghi chú --}}
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label class="form-label fw-bold text-dark">Hình thức nộp tiền <span class="text-danger">*</span></label>
                            <select name="payment_method" class="form-select" required>
                                <option value="chuyen_khoan">Chuyển khoản VietQR MB Bank</option>
                                <option value="tien_mat">Tiền mặt tại quỹ</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold text-dark">Ghi chú bổ sung</label>
                            <input type="text" name="notes" class="form-control" placeholder="Ghi chú số phiếu yêu cầu hoặc lý do...">
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-2 pt-3 border-top">
                        <a href="{{ route('ke-toan.service-fees.index') }}" class="btn btn-secondary">Hủy bỏ</a>
                        <button type="submit" class="btn btn-primary px-4 fw-bold" style="background:#0284c7; border:none;">
                            <i class="fa-solid fa-check me-1"></i> Xác nhận Thu tiền & Xuất biên lai
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
const servicePresets = {
    HSSV: [
        { type: 'the_sinh_vien', name: 'Làm lại thẻ sinh viên (Cấp lại do mất/hỏng)', price: 50000 },
        { type: 'dong_phuc', name: 'Áo đồng phục bổ sung (Cộc tay)', price: 150000 },
        { type: 'dong_phuc', name: 'Áo Blouse trắng thực hành bổ sung', price: 180000 },
        { type: 'dong_phuc', name: 'Áo khoác gió đồng phục bổ sung', price: 220000 },
        { type: 'khac', name: 'Cấp lại giấy xác nhận sinh viên / Sổ tay', price: 20000 },
    ],
    DAO_TAO: [
        { type: 'van_bang', name: 'Cấp lại bản sao Bằng tốt nghiệp Cao đẳng', price: 100000 },
        { type: 'chung_chi', name: 'Cấp lại chứng chỉ Giáo dục Quốc phòng / Tin học / Ngoại ngữ', price: 80000 },
        { type: 'bang_diem', name: 'Cấp lại bảng điểm toàn khóa (Bản sao công chứng)', price: 50000 },
        { type: 'khac', name: 'Phí thẩm định hồ sơ chuyển trường / Bảo lưu học phần', price: 150000 },
    ]
};

function onDepartmentChange() {
    const dept = document.getElementById('sourceDepartment').value;
    const select = document.getElementById('servicePreset');
    select.innerHTML = '';
    
    servicePresets[dept].forEach((item, idx) => {
        const opt = document.createElement('option');
        opt.value = idx;
        opt.textContent = `${item.name} (${item.price.toLocaleString('vi-VN')} đ)`;
        select.appendChild(opt);
    });

    onPresetChange();
}

function onPresetChange() {
    const dept = document.getElementById('sourceDepartment').value;
    const idx = document.getElementById('servicePreset').value;
    const item = servicePresets[dept][idx];
    if (item) {
        document.getElementById('serviceType').value = item.type;
        document.getElementById('serviceName').value = item.name;
        document.getElementById('unitPrice').value = item.price;
        calcTotal();
    }
}

function calcTotal() {
    const qty = parseInt(document.getElementById('quantity').value) || 1;
    const price = parseFloat(document.getElementById('unitPrice').value) || 0;
    const total = qty * price;
    document.getElementById('totalDisplay').value = total.toLocaleString('vi-VN') + ' đ';
}

// AJAX Search Sinh viên
const searchInput = document.getElementById('studentSearchInput');
const searchResults = document.getElementById('searchResults');
let debounceTimer;

searchInput.addEventListener('input', function() {
    clearTimeout(debounceTimer);
    const q = this.value.trim();
    if (q.length < 2) {
        searchResults.classList.add('d-none');
        return;
    }

    debounceTimer = setTimeout(() => {
        fetch(`{{ route('ke-toan.service-fees.search-student') }}?q=${encodeURIComponent(q)}`)
            .then(res => res.json())
            .then(data => {
                searchResults.innerHTML = '';
                if (data.length === 0) {
                    searchResults.innerHTML = '<div class="list-group-item text-muted">Không tìm thấy sinh viên nào.</div>';
                } else {
                    data.forEach(s => {
                        const item = document.createElement('a');
                        item.href = 'javascript:void(0)';
                        item.className = 'list-group-item list-group-item-action';
                        item.innerHTML = `<strong>${s.full_name}</strong> (${s.student_code}) — Lớp: ${s.class_name}<br><small class="text-muted"><i class="fa-solid fa-location-dot text-danger"></i> ${s.formatted_address}</small>`;
                        item.onclick = () => selectStudent(s);
                        searchResults.appendChild(item);
                    });
                }
                searchResults.classList.remove('d-none');
            });
    }, 300);
});

function selectStudent(s) {
    document.getElementById('selectedStudentId').value = s.id;
    document.getElementById('dispStudentName').innerText = s.full_name;
    document.getElementById('dispStudentCode').innerText = s.student_code;
    document.getElementById('dispStudentClass').innerText = s.class_name;
    document.getElementById('dispStudentDob').innerText = s.birth_date || '—';
    document.getElementById('dispStudentAddress').innerText = s.formatted_address || '—';
    
    document.getElementById('selectedStudentCard').classList.remove('d-none');
    searchResults.classList.add('d-none');
    searchInput.value = '';
}

function clearSelectedStudent() {
    document.getElementById('selectedStudentId').value = '';
    document.getElementById('selectedStudentCard').classList.add('d-none');
    searchInput.focus();
}

// Init presets
document.addEventListener('DOMContentLoaded', () => {
    onDepartmentChange();
});
</script>
@endsection
