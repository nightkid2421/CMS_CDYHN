@extends('layouts.admin')

@section('title', 'Thẩm định Hồ sơ & Chấm điểm: ' . $candidate->full_name)

@section('content')
<div class="content-header d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <div>
        <div class="d-flex align-items-center gap-2">
            <h1 class="page-title text-dark fw-bold mb-0" style="font-size: 24px;">{{ $candidate->full_name }}</h1>
            <span class="badge bg-primary-subtle text-primary border border-primary-subtle fs-6 fw-bold">{{ $candidate->major_name }}</span>
            @if($candidate->score && $candidate->score->evaluation_result === 'dat')
                <span class="badge bg-success-subtle text-success border border-success-subtle fs-6 fw-bold"><i class="fa-solid fa-check me-1"></i>Trúng tuyển</span>
            @endif
        </div>
        <p class="text-muted mb-0 small">Mã hồ sơ: <strong class="text-dark">{{ $candidate->candidate_code }}</strong> • SĐT: <strong class="text-dark">{{ $candidate->phone }}</strong> • Trường: {{ $candidate->high_school ?: '—' }}</p>
    </div>
    <div class="d-flex gap-2 flex-wrap align-items-center">
        @if(!$candidate->notice)
        <form action="{{ route('tuyen-sinh.notices.issue-single', $candidate->id) }}" method="POST" class="d-inline">
            @csrf
            <button type="submit" class="btn fw-bold text-white shadow-sm" style="background: #10b981; border: 1px solid #059669;">
                <i class="fa-solid fa-certificate me-1"></i> Cấp Giấy báo trúng tuyển
            </button>
        </form>
        @else
        <a href="{{ route('tuyen-sinh.notices.print', $candidate->notice->id) }}" class="btn fw-bold text-white shadow-sm" style="background: #10b981; border: 1px solid #059669;" target="_blank">
            <i class="fa-solid fa-print me-1"></i> In Giấy báo ({{ $candidate->notice->notice_number }})
        </a>
        @endif

        {{-- Nghiệp vụ TVV: Thu Lệ phí xét tuyển 30.000đ --}}
        @if(!$candidate->application_fee_paid)
        <button type="button" class="btn fw-bold shadow-sm" style="background: #f59e0b; color: #0f172a !important; border: 1px solid #d97706;" data-bs-toggle="modal" data-bs-target="#collectAppFeeModal">
            <i class="fa-solid fa-money-bill-wave me-1"></i> Thu LPXT (30.000đ)
        </button>
        @else
        <a href="{{ route('tuyen-sinh.candidates.app-fee-receipt', $candidate->id) }}" class="btn fw-bold text-white shadow-sm" style="background: #059669; border: 1px solid #047857;" target="_blank">
            <i class="fa-solid fa-receipt me-1"></i> Biên lai LPXT 30k
        </a>
        @endif

        {{-- Nghiệp vụ Trưởng phòng / Kế toán: Chuyển KT thu học phí nhập học & Cấp MSSV --}}
        @if(auth()->user()->isSuperAdmin() || auth()->user()->hasRole('admin_tuyen_sinh') || auth()->user()->username === 'tuyensinh.tp')
            @if(!$candidate->fee)
            <a href="{{ route('tuyen-sinh.fees.show', $candidate->id) }}" class="btn fw-bold text-white shadow-sm" style="background: #4f46e5; border: 1px solid #4338ca;">
                <i class="fa-solid fa-cash-register me-1"></i> Chuyển KT thu học phí nhập học
            </a>
            @else
            <a href="{{ route('tuyen-sinh.fees.receipt', $candidate->fee->id) }}" class="btn fw-bold text-white shadow-sm" style="background: #059669; border: 1px solid #047857;" target="_blank">
                <i class="fa-solid fa-receipt me-1"></i> Phiếu thu Học phí ({{ $candidate->fee->receipt_number }})
            </a>
            @endif
        @endif

        <a href="{{ route('tuyen-sinh.profiles.index') }}" class="btn fw-semibold shadow-sm" style="background: #ffffff; color: #334155 !important; border: 1.5px solid #94a3b8;">
            <i class="fa-solid fa-arrow-left me-1"></i> Quay lại
        </a>
    </div>
</div>

<div class="row g-4">
    {{-- Cột trái: Chấm điểm học bạ theo tổ hợp Y Dược --}}
    <div class="col-lg-6">
        <div class="card p-4 shadow-sm h-100">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="fw-bold mb-0 text-primary"><i class="fa-solid fa-calculator me-2"></i>Chấm điểm Xét tuyển Y Dược</h5>
                @if($candidate->score && $candidate->score->final_score > 0)
                <span class="badge bg-primary text-white fs-6 fw-bold">{{ $candidate->score->final_score }} Điểm</span>
                @endif
            </div>

            @php $score = $candidate->score; @endphp

            <form action="{{ route('tuyen-sinh.profiles.scores.update', $candidate->id) }}" method="POST" id="scoreForm">
                @csrf

                <div class="mb-3">
                    <label class="form-label fw-bold">Tổ hợp môn xét tuyển</label>
                    <select name="combination_code" class="form-select" id="combSelect" onchange="updateSubjectLabels()">
                        @foreach($combinations as $code => $info)
                        <option value="{{ $code }}" {{ ($score && $score->combination_code === $code) ? 'selected' : '' }}>
                            {{ $code }} — {{ $info['name'] }}
                        </option>
                        @endforeach
                    </select>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-4">
                        <label class="form-label fw-bold" id="lblSubject1">Điểm môn 1 (Toán)</label>
                        <input type="number" step="0.05" min="0" max="10" name="subject_1_score" id="s1" class="form-control" value="{{ old('subject_1_score', $score ? $score->subject_1_score : 8.0) }}" required oninput="calcTotal()">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-bold" id="lblSubject2">Điểm môn 2 (Hóa)</label>
                        <input type="number" step="0.05" min="0" max="10" name="subject_2_score" id="s2" class="form-control" value="{{ old('subject_2_score', $score ? $score->subject_2_score : 8.0) }}" required oninput="calcTotal()">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-bold" id="lblSubject3">Điểm môn 3 (Sinh)</label>
                        <input type="number" step="0.05" min="0" max="10" name="subject_3_score" id="s3" class="form-control" value="{{ old('subject_3_score', $score ? $score->subject_3_score : 8.0) }}" required oninput="calcTotal()">
                    </div>
                </div>

                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Điểm ưu tiên (Khu vực / Đối tượng)</label>
                        <input type="number" step="0.25" min="0" max="5" name="priority_score" id="priority" class="form-control" value="{{ old('priority_score', $score ? $score->priority_score : 0.5) }}" oninput="calcTotal()">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Điểm chuẩn trúng tuyển ngành</label>
                        <input type="number" step="0.5" min="0" max="30" name="cutoff_score" id="cutoff" class="form-control" value="{{ old('cutoff_score', $score ? $score->cutoff_score : 15.0) }}" oninput="calcTotal()">
                    </div>
                </div>

                {{-- Khung tính toán tổng quan thời gian thực --}}
                <div class="p-3 mb-4 rounded-3 border" style="background:#f8fafc;">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="text-muted">Tổng điểm 3 môn:</span>
                        <strong id="displayTotal" class="fs-6 text-dark">24.00đ</strong>
                    </div>
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="text-muted">Tổng điểm xét tuyển (Gồm ưu tiên):</span>
                        <strong id="displayFinal" class="fs-5 text-primary">24.50đ</strong>
                    </div>
                    <div class="d-flex justify-content-between align-items-center border-top pt-2">
                        <span class="text-muted">Đánh giá điều kiện:</span>
                        <span id="displayResult" class="badge badge-success fs-6"><i class="fa-solid fa-check me-1"></i>ĐỦ ĐIỀU KIỆN TRÚNG TUYỂN</span>
                    </div>
                </div>

                <div class="text-end">
                    <button type="submit" class="btn btn-primary px-4 fw-bold">
                        <i class="fa-solid fa-check-double me-1"></i> Lưu điểm & Đánh giá Trúng tuyển
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- Cột phải: Checklist 8 loại hồ sơ giấy tờ nhập học --}}
    <div class="col-lg-6">
        <div class="card p-4 shadow-sm h-100">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <h5 class="fw-bold mb-0 text-success"><i class="fa-solid fa-folder-open me-2"></i>Checklist 8 Giấy tờ Hồ sơ</h5>
                    <small class="text-muted">Đã hoàn thiện {{ $docProgress }}% hồ sơ giấy tờ</small>
                </div>
                <span class="badge {{ $docProgress == 100 ? 'badge-success' : 'badge-warning' }} fs-6">
                    {{ $candidate->documents->where('submitted', true)->count() }} / {{ $candidate->documents->count() }} mục
                </span>
            </div>

            <div class="progress mb-4" style="height: 10px;">
                <div class="progress-bar {{ $docProgress == 100 ? 'bg-success' : 'bg-primary' }}" style="width: {{ $docProgress }}%"></div>
            </div>

            <form action="{{ route('tuyen-sinh.profiles.documents.update', $candidate->id) }}" method="POST">
                @csrf
                <div class="list-group list-group-flush mb-4">
                    @foreach($candidate->documents as $doc)
                    <label class="list-group-item d-flex align-items-center justify-content-between px-0 py-2" style="cursor: pointer;">
                        <div class="d-flex align-items-center">
                            <input class="form-check-input me-3" type="checkbox" name="docs[]" value="{{ $doc->id }}" {{ $doc->submitted ? 'checked' : '' }}>
                            <div>
                                <span class="fw-bold text-dark">{{ $doc->document_name }}</span>
                                @if($doc->submitted_at)
                                <small class="text-muted d-block"><i class="fa-solid fa-calendar-check me-1 text-success"></i>Đã thu: {{ $doc->submitted_at->format('d/m/Y') }}</small>
                                @endif
                            </div>
                        </div>
                        @if($doc->submitted)
                        <span class="badge badge-success"><i class="fa-solid fa-check"></i> Đã đủ</span>
                        @else
                        <span class="badge badge-secondary text-muted">Còn thiếu</span>
                        @endif
                    </label>
                    @endforeach
                </div>

                <div class="text-end">
                    <button type="submit" class="btn btn-success px-4 fw-bold">
                        <i class="fa-solid fa-floppy-disk me-1"></i> Cập nhật Checklist giấy tờ
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
const combinationsMap = @json($combinations);

function updateSubjectLabels() {
    const code = document.getElementById('combSelect').value;
    const info = combinationsMap[code];
    if (info) {
        document.getElementById('lblSubject1').innerText = `Điểm môn 1 (${info.s1})`;
        document.getElementById('lblSubject2').innerText = `Điểm môn 2 (${info.s2})`;
        document.getElementById('lblSubject3').innerText = `Điểm môn 3 (${info.s3})`;
    }
}

function calcTotal() {
    const s1 = parseFloat(document.getElementById('s1').value) || 0;
    const s2 = parseFloat(document.getElementById('s2').value) || 0;
    const s3 = parseFloat(document.getElementById('s3').value) || 0;
    const priority = parseFloat(document.getElementById('priority').value) || 0;
    const cutoff = parseFloat(document.getElementById('cutoff').value) || 15.0;

    const total = s1 + s2 + s3;
    const finalScore = total + priority;

    document.getElementById('displayTotal').innerText = total.toFixed(2) + 'đ';
    document.getElementById('displayFinal').innerText = finalScore.toFixed(2) + 'đ';

    const resBadge = document.getElementById('displayResult');
    if (finalScore >= cutoff) {
        resBadge.className = 'badge bg-success-subtle text-success border border-success-subtle fs-6 fw-bold';
        resBadge.innerHTML = '<i class="fa-solid fa-check me-1"></i>ĐỦ ĐIỀU KIỆN TRÚNG TUYỂN (>= ' + cutoff.toFixed(1) + 'đ)';
    } else {
        resBadge.className = 'badge bg-danger-subtle text-danger border border-danger-subtle fs-6 fw-bold';
        resBadge.innerHTML = '<i class="fa-solid fa-xmark me-1"></i>CHƯA ĐẠT ĐIỂM CHUẨN (' + cutoff.toFixed(1) + 'đ)';
    }
}

document.addEventListener('DOMContentLoaded', () => {
    updateSubjectLabels();
    calcTotal();
});
</script>

{{-- MODAL THU LỆ PHÍ XÉT TUYỂN (30.000đ) --}}
<div class="modal fade" id="collectAppFeeModal" tabindex="-1" aria-labelledby="collectAppFeeModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 12px; overflow: hidden;">
            <div class="modal-header bg-warning text-dark py-3">
                <h5 class="modal-title fw-bold" id="collectAppFeeModalLabel">
                    <i class="fa-solid fa-money-bill-wave me-2"></i>Thu Lệ phí xét tuyển (30.000đ) & Quét mã VietQR
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('tuyen-sinh.candidates.collect-app-fee', $candidate->id) }}" method="POST">
                @csrf
                <div class="modal-body p-4">
                    <div class="row g-4">
                        {{-- Cột trái: Thông tin thí sinh & Xác nhận thu --}}
                        <div class="col-lg-6">
                            <div class="p-3 mb-3 rounded border" style="background: #f8fafc;">
                                <div class="d-flex justify-content-between mb-1">
                                    <span class="text-muted">Thí sinh:</span>
                                    <strong class="text-dark">{{ $candidate->full_name }}</strong>
                                </div>
                                <div class="d-flex justify-content-between mb-1">
                                    <span class="text-muted">Mã hồ sơ:</span>
                                    <span class="fw-bold text-primary">{{ $candidate->candidate_code }}</span>
                                </div>
                                <div class="d-flex justify-content-between mb-1">
                                    <span class="text-muted">Ngành xét tuyển:</span>
                                    <span>{{ $candidate->major_name }}</span>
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
                                        <input class="form-check-input" type="radio" name="payment_method" id="pmp_bank" value="chuyen_khoan" checked>
                                        <label class="form-check-label fw-semibold" for="pmp_bank">
                                            <i class="fa-solid fa-building-columns text-primary me-1"></i> Chuyển khoản MB
                                        </label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="payment_method" id="pmp_cash" value="tien_mat">
                                        <label class="form-check-label fw-semibold" for="pmp_cash">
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
                            @include('tuyen-sinh.partials.vietqr-card', ['candidate' => $candidate])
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
