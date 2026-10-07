<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tra cứu Xác thực Giấy báo Trúng tuyển — Trường Cao đẳng Y Hà Nội</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: system-ui, -apple-system, sans-serif;
            padding: 20px;
        }
        .verify-card {
            background: #ffffff;
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.3);
            max-width: 650px;
            width: 100%;
            overflow: hidden;
        }
        .verify-header {
            background: linear-gradient(135deg, #1e3a8a 0%, #2563eb 100%);
            color: white;
            padding: 30px 24px;
            text-align: center;
        }
        .verify-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 18px;
            background: #dcfce7;
            color: #166534;
            border-radius: 30px;
            font-weight: 700;
            font-size: 14px;
            margin-top: 12px;
        }
    </style>
</head>
<body>

@php
    $feeConfig = $notice ? $notice->fee_config : null;
@endphp

<div class="verify-card">
    <div class="verify-header">
        <div style="font-size: 13px; text-transform: uppercase; letter-spacing: 1px; opacity: 0.9;">Cổng Thông tin Điện tử Xác thực Văn bản</div>
        <h4 class="fw-bold mt-1 mb-0">TRƯỜNG CAO ĐẲNG Y HÀ NỘI</h4>
        <div style="font-size: 12px; opacity: 0.85; margin-top: 2px;">HỘI ĐỒNG TUYỂN SINH CHÍNH QUY NĂM 2026</div>
    </div>

    <div class="p-4">
        @if($notice)
        <div class="text-center mb-4">
            <div class="verify-badge">
                <i class="fa-solid fa-circle-check fs-5"></i> VĂN BẢN CHÍNH THỨC & ĐƯỢC XÁC THỰC
            </div>
            <p class="text-muted small mt-2 mb-0">Mã định danh xác thực điện tử: <code>{{ $notice->verification_token }}</code></p>
        </div>

        <div class="border rounded-3 p-3 bg-light mb-4">
            <h6 class="fw-bold text-primary mb-3"><i class="fa-solid fa-file-certificate me-2"></i>Thông tin Giấy báo trúng tuyển</h6>
            
            <div class="row g-2 small">
                <div class="col-5 text-muted">Số Giấy báo:</div>
                <div class="col-7 fw-bold text-dark">{{ $notice->notice_number }}</div>

                <div class="col-5 text-muted">Họ và tên thí sinh:</div>
                <div class="col-7 fw-bold text-primary fs-6">{{ $notice->candidate ? $notice->candidate->full_name : '' }}</div>

                <div class="col-5 text-muted">Ngày sinh:</div>
                <div class="col-7 text-dark">{{ $notice->candidate && $notice->candidate->birth_date ? $notice->candidate->birth_date->format('d/m/Y') : '—' }}</div>

                <div class="col-5 text-muted">Hộ khẩu thường trú:</div>
                <div class="col-7 text-dark">{{ $notice->candidate ? ($notice->candidate->address ?: $notice->candidate->province) : '—' }}</div>

                <div class="col-5 text-muted">Ngành trúng tuyển:</div>
                <div class="col-7 fw-bold text-success">{{ $feeConfig ? $feeConfig['major_name'] : $notice->major_name }}</div>

                <div class="col-5 text-muted">Hệ đào tạo:</div>
                <div class="col-7 text-dark">Cao đẳng hệ chính quy (Thời gian: 3 năm)</div>

                <div class="col-5 text-muted">Thời gian nhập học:</div>
                <div class="col-7 fw-bold text-danger">{{ $feeConfig ? $feeConfig['enrollment_time_text'] : ($notice->enrollment_deadline ? $notice->enrollment_deadline->format('d/m/Y') : '15/08/2026') }}</div>

                <div class="col-5 text-muted">Địa điểm nhập học:</div>
                <div class="col-7 text-dark">Trụ sở chính: Số 456 đường Khương Đình, phường Khương Đình, TP. Hà Nội</div>

                <div class="col-5 text-muted">Kinh phí nhập học:</div>
                <div class="col-7 fw-bold text-dark">{{ number_format($feeConfig ? $feeConfig['total_fee'] : $notice->total_estimate_fee, 0, ',', '.') }} VNĐ (Học phí kỳ I + Lệ phí)</div>

                @if($feeConfig && $feeConfig['has_tuition_subsidy'])
                <div class="col-5 text-muted">Chính sách cấp bù:</div>
                <div class="col-7 text-primary fw-semibold">Cấp bù 70% học phí theo Nghị định 238/2025/NĐ-CP của Chính phủ</div>
                @endif

                <div class="col-5 text-muted">Người ký văn bản:</div>
                <div class="col-7 fw-bold text-dark">{{ $notice->signer_name ?: 'GS.TS. Lê Trung Hải' }} ({{ $notice->signer_title ?: 'CHỦ TỊCH HỘI ĐỒNG TUYỂN SINH - HIỆU TRƯỞNG' }})</div>
            </div>
        </div>

        <div class="text-center text-muted small">
            <i class="fa-solid fa-shield-halved text-success me-1"></i> Văn bản điện tử này được tạo và bảo chứng chính thức trên Hệ thống Quản trị Tuyển sinh — Trường Cao đẳng Y Hà Nội.
        </div>
        @else
        <div class="text-center py-4">
            <div class="mb-3">
                <i class="fa-solid fa-circle-xmark text-danger fa-4x"></i>
            </div>
            <h5 class="fw-bold text-danger">MÃ XÁC THỰC KHÔNG HỢP LỆ</h5>
            <p class="text-muted small">Không tìm thấy thông tin Giấy báo trúng tuyển tương ứng trên hệ thống của Nhà trường.</p>
        </div>
        @endif
    </div>
</div>

</body>
</html>
