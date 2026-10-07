@extends('layouts.admin')

@section('title', 'Thu kinh phí nhập học: ' . $candidate->full_name)

@section('content')
<div class="content-header d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <div>
        <h1 class="page-title text-gradient"><i class="fa-solid fa-cash-register text-warning me-2"></i>Thu kinh phí Nhập học & Cấp MSSV</h1>
        <p class="text-muted mb-0">Thí sinh: <strong>{{ $candidate->full_name }}</strong> (Mã HS: <code>{{ $candidate->candidate_code }}</code>) — Ngành: <span class="badge bg-primary-subtle text-primary border border-primary-subtle fs-6">{{ $feeConfig['major_name'] }}</span></p>
    </div>
    <a href="{{ route('tuyen-sinh.fees.index') }}" class="btn btn-outline-secondary">
        <i class="fa-solid fa-arrow-left me-1"></i> Quay lại
    </a>
</div>

{{-- Banner quy tắc cấp MSSV & chuyển HSSV --}}
<div class="alert alert-success border-success-subtle d-flex align-items-center mb-4 shadow-sm" style="background:#f0fdf4; border-radius: 10px;">
    <i class="fa-solid fa-graduation-cap fa-2x text-success me-3"></i>
    <div>
        <strong class="text-dark fs-6">Quy định cấp Mã số sinh viên (MSSV) & Chuyển giao HSSV:</strong>
        <p class="small text-muted mb-0">
            Thí sinh đóng <strong>1 trong 2 khoản (Học phí Kỳ I HOẶC Các khoản Lệ phí đầu khóa)</strong> đều được hệ thống tự động sinh <strong>Mã số sinh viên chính thức (<code>SV2026xxxx</code>)</strong>, chuyển hồ sơ sang <strong>Phòng Quản lý HSSV</strong> để xếp lớp và xuất <strong>Phiếu thu 2 liên</strong> hợp lệ.
        </p>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="card p-4 shadow-sm border-0">
            <form action="{{ route('tuyen-sinh.fees.collect', $candidate->id) }}" method="POST" id="feeForm">
                @csrf

                {{-- Chọn khoản thu (Học phí HOẶC Lệ phí) --}}
                <div class="mb-4">
                    <label class="form-label fw-bold text-dark mb-2">Chọn khoản thu tiền nhập học:</label>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="p-3 border rounded-3 d-block cursor-pointer option-box active shadow-sm" id="opt-tuition" style="border-color: #4f46e5 !important; background: #f5f3ff;">
                                <input type="radio" name="fee_type" value="tuition_only" class="form-check-input me-2" checked onchange="changeFeeType('tuition_only')">
                                <strong class="text-dark d-block fs-6"><i class="fa-solid fa-building-columns text-indigo me-1"></i> 1. Thu Học phí Kỳ I</strong>
                                <span class="text-indigo fw-bold fs-5 d-block mt-1" style="color: #4f46e5;">{{ number_format($feeConfig['tuition_fee']) }} đ</span>
                                <span class="d-block text-muted small mt-0.5">Học phí chính khóa kỳ I (05 tháng) • Thu qua VietQR Bank</span>
                            </label>
                        </div>
                        <div class="col-md-6">
                            <label class="p-3 border rounded-3 d-block cursor-pointer option-box shadow-sm" id="opt-other" style="border-color: #cbd5e1; background: #fff;">
                                <input type="radio" name="fee_type" value="other_fees_only" class="form-check-input me-2" onchange="changeFeeType('other_fees_only')">
                                <strong class="text-dark d-block fs-6"><i class="fa-solid fa-receipt text-primary me-1"></i> 2. Thu 8 Khoản Lệ phí</strong>
                                <span class="text-primary fw-bold fs-5 d-block mt-1">{{ number_format($feeConfig['other_fees_total']) }} đ</span>
                                <span class="d-block text-muted small mt-0.5">Tài liệu, thẻ SV, đồng phục, BHYT, KSK • Thu tại bàn</span>
                            </label>
                        </div>
                    </div>
                </div>

                {{-- Bảng chi tiết các khoản thu --}}
                <div class="table-responsive mb-4">
                    <table class="table table-bordered align-middle mb-0" style="font-size: 13.5px;">
                        <thead class="table-light">
                            <tr>
                                <th style="width: 45px;" class="text-center">STT</th>
                                <th>Danh mục khoản thu</th>
                                <th style="width: 180px;" class="text-end">Định mức (VNĐ)</th>
                            </tr>
                        </thead>
                        <tbody>
                            {{-- Khối 1: Học phí --}}
                            <tr id="row-tuition">
                                <td class="text-center fw-bold">1</td>
                                <td>
                                    <strong>Học phí kỳ I</strong> ({{ number_format($feeConfig['monthly_rate']) }}đ/tháng x 05 tháng)
                                    <input type="hidden" name="tuition_fee" id="tuition_fee" value="{{ $feeConfig['tuition_fee'] }}">
                                </td>
                                <td class="text-end fw-bold text-indigo" style="color:#4f46e5;">{{ number_format($feeConfig['tuition_fee']) }} đ</td>
                            </tr>

                            {{-- Khối 2: 8 khoản lệ phí --}}
                            <tr class="row-other" style="display: none;">
                                <td class="text-center">1</td>
                                <td>Tài liệu học tập đợt 1 (cả khóa 2 đợt)<input type="hidden" name="material_fee" value="{{ $feeConfig['material_fee'] }}"></td>
                                <td class="text-end">{{ number_format($feeConfig['material_fee']) }} đ</td>
                            </tr>
                            <tr class="row-other" style="display: none;">
                                <td class="text-center">2</td>
                                <td>Lệ phí hồ sơ & Lệ phí nhập học<input type="hidden" name="admission_fee" value="{{ $feeConfig['admission_fee'] }}"></td>
                                <td class="text-end">{{ number_format($feeConfig['admission_fee']) }} đ</td>
                            </tr>
                            <tr class="row-other" style="display: none;">
                                <td class="text-center">3</td>
                                <td>Thẻ sinh viên điện tử (cấp 01 lần)<input type="hidden" name="student_card_fee" value="{{ $feeConfig['student_card_fee'] }}"></td>
                                <td class="text-end">{{ number_format($feeConfig['student_card_fee']) }} đ</td>
                            </tr>
                            <tr class="row-other" style="display: none;">
                                <td class="text-center">4</td>
                                <td>Lệ phí Khám sức khỏe đầu khóa<input type="hidden" name="health_check_fee" value="{{ $feeConfig['health_check_fee'] }}"></td>
                                <td class="text-end">{{ number_format($feeConfig['health_check_fee']) }} đ</td>
                            </tr>
                            <tr class="row-other" style="display: none;">
                                <td class="text-center">5</td>
                                <td>Trang phục thực hành lâm sàng<input type="hidden" name="practice_uniform_fee" value="{{ $feeConfig['practice_uniform_fee'] }}"></td>
                                <td class="text-end">{{ number_format($feeConfig['practice_uniform_fee']) }} đ</td>
                            </tr>
                            <tr class="row-other" style="display: none;">
                                <td class="text-center">6</td>
                                <td>Áo đồng phục trường (Mùa hè + Mùa đông)<input type="hidden" name="uniform_fee" value="{{ $feeConfig['uniform_fee'] }}"></td>
                                <td class="text-end">{{ number_format($feeConfig['uniform_fee']) }} đ</td>
                            </tr>
                            <tr class="row-other" style="display: none;">
                                <td class="text-center">7</td>
                                <td>Bảo hiểm Y tế năm học 2026 - 2027 (tạm thu 15 tháng)<input type="hidden" name="insurance_fee" value="{{ $feeConfig['insurance_fee'] }}"></td>
                                <td class="text-end">{{ number_format($feeConfig['insurance_fee']) }} đ</td>
                            </tr>

                            {{-- Miễn giảm --}}
                            <tr class="table-warning">
                                <td class="text-center"><i class="fa-solid fa-tag text-warning"></i></td>
                                <td><strong>Miễn giảm / Học bổng đầu vào (nếu có)</strong></td>
                                <td>
                                    <input type="number" name="discount_amount" id="discount" class="form-control form-control-sm text-end" value="0" min="0" oninput="calcFinalTotal()">
                                </td>
                            </tr>
                        </tbody>
                        <tfoot class="table-light">
                            <tr>
                                <th colspan="2" class="fs-6 text-dark">TỔNG SỐ TIỀN THỰC THU:</th>
                                <th class="text-end">
                                    <input type="hidden" name="total_paid" id="totalPaidInput" value="{{ $feeConfig['tuition_fee'] }}">
                                    <span id="displayTotalPaid" class="fs-5 fw-bold text-indigo" style="color:#4f46e5;">{{ number_format($feeConfig['tuition_fee']) }} đ</span>
                                </th>
                            </tr>
                        </tfoot>
                    </table>
                </div>

                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Hình thức nộp tiền</label>
                        <select name="payment_method" class="form-select" required>
                            <option value="chuyen_khoan">💳 Chuyển khoản VietQR MB Bank: 8381668888</option>
                            <option value="tien_mat">💵 Tiền mặt tại phòng Kế toán / Tuyển sinh</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Ghi chú phiếu thu</label>
                        <input type="text" name="note" id="noteInput" class="form-control" value="Thu học phí kỳ I chính khóa 2026">
                    </div>
                </div>

                <div class="border-top pt-3 text-end">
                    <button type="submit" class="btn btn-warning btn-lg fw-bold px-4 shadow">
                        <i class="fa-solid fa-check-circle me-1"></i> Xác nhận Thu tiền & Kích hoạt Sinh viên (Cấp MSSV)
                    </button>
                </div>
            </form>
        </div>
    </div>

    <div class="col-lg-4">
        {{-- Thẻ thông tin thí sinh --}}
        <div class="card p-4 shadow-sm mb-4">
            <h5 class="fw-bold text-primary mb-3"><i class="fa-solid fa-user-check me-2"></i>Thí sinh trúng tuyển</h5>
            
            <p class="mb-2"><strong>Họ và tên:</strong> {{ $candidate->full_name }}</p>
            <p class="mb-2"><strong>Số điện thoại:</strong> {{ $candidate->phone }}</p>
            <p class="mb-2"><strong>Số CCCD:</strong> {{ $candidate->id_number ?: '—' }}</p>
            <p class="mb-2"><strong>Ngày sinh:</strong> {{ $candidate->birth_date ? $candidate->birth_date->format('d/m/Y') : '—' }}</p>
            <p class="mb-2"><strong>Ngành học:</strong> <span class="badge bg-primary-subtle text-primary border border-primary-subtle fs-6">{{ $feeConfig['major_name'] }}</span></p>
            <p class="mb-2"><strong>Cơ sở đào tạo:</strong> Số 456 đường Khương Đình, TP. Hà Nội</p>
            @if($candidate->notice)
            <p class="mb-0"><strong>Số Giấy báo:</strong> <span class="badge bg-success-subtle text-success border border-success-subtle">{{ $candidate->notice->notice_number }}</span></p>
            @endif
        </div>

        @if($feeConfig['has_tuition_subsidy'])
        <div class="card p-4 shadow-sm border-info" style="background:#f0fdf4;">
            <h6 class="fw-bold text-success mb-2"><i class="fa-solid fa-shield-halved me-1"></i>Chính sách cấp bù 70% học phí</h6>
            <p class="small text-muted mb-0">
                Theo Nghị định 238/2025/NĐ-CP của Chính phủ, sau khi nhập học chính thức, sinh viên khối ngành Y Dược sẽ được Nhà trường hướng dẫn hoàn thiện thủ tục nhận cấp bù 70% học phí từ ngân sách nhà nước trong cả khóa học.
            </p>
        </div>
        @endif
    </div>
</div>

<script>
const feeConfig = {
    tuition_fee: {{ $feeConfig['tuition_fee'] }},
    other_fees_total: {{ $feeConfig['other_fees_total'] }}
};

let currentFeeType = 'tuition_only';

function changeFeeType(type) {
    currentFeeType = type;

    document.querySelectorAll('.option-box').forEach(el => {
        el.style.borderColor = '#cbd5e1';
        el.style.background = '#fff';
    });

    const tuitionRow = document.getElementById('row-tuition');
    const otherRows = document.querySelectorAll('.row-other');
    const noteInput = document.getElementById('noteInput');

    if (type === 'tuition_only') {
        document.getElementById('opt-tuition').style.borderColor = '#4f46e5';
        document.getElementById('opt-tuition').style.background = '#f5f3ff';
        tuitionRow.style.display = '';
        otherRows.forEach(r => r.style.display = 'none');
        noteInput.value = 'Thu học phí kỳ I chính khóa 2026';
    } else if (type === 'other_fees_only') {
        document.getElementById('opt-other').style.borderColor = '#0284c7';
        document.getElementById('opt-other').style.background = '#f0f9ff';
        tuitionRow.style.display = 'none';
        otherRows.forEach(r => r.style.display = '');
        noteInput.value = 'Thu 8 khoản kinh phí & lệ phí đầu khóa';
    }

    calcFinalTotal();
}

function calcFinalTotal() {
    let baseAmount = 0;
    if (currentFeeType === 'tuition_only') {
        baseAmount = feeConfig.tuition_fee;
    } else if (currentFeeType === 'other_fees_only') {
        baseAmount = feeConfig.other_fees_total;
    }

    const discount = parseFloat(document.getElementById('discount').value) || 0;
    const finalTotal = Math.max(0, baseAmount - discount);

    document.getElementById('totalPaidInput').value = finalTotal;
    document.getElementById('displayTotalPaid').innerText = finalTotal.toLocaleString('vi-VN') + ' đ';
}
</script>
@endsection
