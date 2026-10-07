<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Giấy báo trúng tuyển — {{ $candidate->full_name }} — {{ $notice->notice_number }}</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }
        body {
            font-family: 'Times New Roman', Times, serif;
            font-size: 11pt;
            line-height: 1.32;
            color: #000;
            background-color: #f3f4f6;
        }
        .print-toolbar {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            background: #1e3a8a;
            color: #fff;
            padding: 12px 24px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 8px rgba(0,0,0,0.2);
            z-index: 9999;
            font-family: system-ui, -apple-system, sans-serif;
            font-size: 14px;
        }
        .print-toolbar .btn {
            display: inline-block;
            padding: 8px 18px;
            border-radius: 6px;
            text-decoration: none;
            font-weight: 600;
            cursor: pointer;
            border: none;
            font-size: 14px;
        }
        .print-toolbar .btn-primary {
            background: #10b981;
            color: #fff;
            margin-right: 8px;
        }
        .print-toolbar .btn-secondary {
            background: #64748b;
            color: #fff;
        }
        .a4-page {
            position: relative;
            width: 210mm;
            min-height: 297mm;
            max-height: 297mm;
            padding: 9mm 14mm 6mm 14mm;
            margin: 60px auto 30px auto;
            background: #fff;
            box-shadow: 0 4px 16px rgba(0,0,0,0.12);
            overflow: hidden;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }
        /* Watermark hình tròn mờ ở giữa trang */
        .watermark-bg {
            position: absolute;
            top: 52%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 440px;
            height: 440px;
            background-image: url('{{ asset('logo-watermark.png') }}');
            background-repeat: no-repeat;
            background-position: center center;
            background-size: contain;
            opacity: 0.08;
            pointer-events: none;
            z-index: 1;
        }
        .content-wrap {
            position: relative;
            z-index: 2;
        }
        .header-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 6px;
        }
        .header-table td {
            vertical-align: top;
        }
        .header-left {
            width: 46%;
            text-align: center;
        }
        .header-right {
            width: 54%;
            text-align: center;
        }
        .school-name {
            font-weight: bold;
            font-size: 11pt;
            text-transform: uppercase;
        }
        .school-sub {
            font-weight: bold;
            font-size: 11pt;
            text-transform: uppercase;
            text-decoration: underline;
        }
        .nation-title {
            font-weight: bold;
            font-size: 11pt;
            text-transform: uppercase;
        }
        .motto {
            font-weight: bold;
            font-size: 11pt;
            text-decoration: underline;
        }
        .title-section {
            text-align: center;
            margin: 8px 0 6px 0;
        }
        .doc-title {
            font-size: 16pt;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .doc-subtitle {
            font-size: 12pt;
            font-weight: bold;
            margin-top: 1px;
        }
        .doc-announcement {
            font-size: 12pt;
            font-weight: bold;
            text-transform: uppercase;
            margin-top: 10px;
            letter-spacing: 0.3px;
        }
        .info-section {
            margin-top: 8px;
            margin-bottom: 6px;
        }
        .info-row {
            margin-bottom: 2.5px;
            font-size: 11pt;
            line-height: 1.35;
        }
        .bold-val {
            font-weight: bold;
        }
        .flex-between {
            display: flex;
            justify-content: space-between;
        }
        .sub-heading {
            font-weight: bold;
            font-size: 11pt;
            margin: 6px 0 2px 0;
        }
        .checklist {
            list-style: none;
            padding-left: 10px;
            margin-bottom: 4px;
        }
        .checklist li {
            margin-bottom: 1.5px;
            font-size: 11pt;
            line-height: 1.3;
        }
        .fee-table {
            width: 100%;
            border-collapse: collapse;
            margin: 2px 0 4px 0;
            font-size: 11pt;
        }
        .fee-table td {
            padding: 1.2px 0;
        }
        .fee-name {
            width: 76%;
            padding-left: 10px;
        }
        .fee-amount {
            width: 24%;
            text-align: right;
            font-weight: bold;
        }
        .fee-total-label {
            font-weight: bold;
            padding-top: 2px !important;
        }
        .fee-total-amount {
            font-weight: bold;
            text-align: right;
            padding-top: 2px !important;
        }
        .policy-text {
            font-style: italic;
            font-weight: bold;
            font-size: 10.5pt;
            margin: 6px 0 4px 0;
            text-align: center;
            line-height: 1.35;
            padding: 0 10px;
        }
        .signature-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 4px;
        }
        .signature-table td {
            vertical-align: top;
        }
        .qr-col {
            width: 40%;
            text-align: center;
            padding-top: 10px;
        }
        .qr-box {
            display: inline-block;
            text-align: center;
        }
        .qr-img {
            width: 86px;
            height: 86px;
            display: block;
            margin: 0 auto 2px auto;
        }
        .qr-caption {
            font-style: italic;
            font-size: 10.5pt;
        }
        .sign-col {
            width: 60%;
            text-align: center;
            position: relative;
        }
        .sign-title {
            font-weight: bold;
            font-size: 11pt;
            text-transform: uppercase;
        }
        .sign-sub {
            font-weight: bold;
            font-size: 11pt;
            text-transform: uppercase;
        }
        .sign-seal-container {
            position: relative;
            height: 72px;
            margin: 0 auto;
        }
        .sign-seal-img {
            position: absolute;
            left: 50%;
            top: 50%;
            transform: translate(-50%, -50%);
            width: 240px;
            height: auto;
            pointer-events: none;
        }
        .sign-name {
            font-weight: bold;
            font-size: 12pt;
        }
        .note-section {
            border-top: 1px solid #222;
            margin-top: 6px;
            padding-top: 3px;
            font-size: 9.5pt;
            font-style: italic;
            line-height: 1.3;
        }
        .note-title {
            font-weight: bold;
            text-decoration: underline;
        }
        .page-footer {
            border-top: 1px solid #cbd5e1;
            padding-top: 3px;
            margin-top: 4px;
            text-align: center;
            font-size: 8.5pt;
            font-weight: bold;
            color: #000;
        }

        @media print {
            html, body {
                background: #fff;
                padding: 0;
                margin: 0;
                width: 210mm;
                height: 297mm;
            }
            .print-toolbar {
                display: none !important;
            }
            .a4-page {
                box-shadow: none;
                margin: 0;
                width: 210mm;
                height: 297mm;
                max-height: 297mm;
                padding: 8mm 14mm 5mm 14mm;
                overflow: hidden;
            }
            @page {
                size: A4 portrait;
                margin: 0;
            }
        }
    </style>
</head>
<body>

@php
    $feeConfig = $notice->fee_config;
    $supportUser = $candidate->assignedUser;
    
    // Xử lý địa chỉ
    $addressStr = $candidate->address ?: ($candidate->province ?: 'P. Khương Đình, TP. Hà Nội');
    
    // Ngày sinh
    $birthDateStr = $candidate->birth_date ? $candidate->birth_date->format('d.m.Y') : '................................';
    
    // Thông tin GV hỗ trợ (nếu có theo ngành)
    $teacherName = $supportUser ? ('Thầy/Cô ' . $supportUser->full_name) : 'Thầy Lê Trung Kiên';
    $teacherPhone = $supportUser ? $supportUser->phone : '0985933385';
@endphp

<div class="print-toolbar">
    <div>
        <strong>Giấy báo trúng tuyển:</strong> {{ $notice->notice_number }} — <strong>{{ $candidate->full_name }}</strong> ({{ $feeConfig['major_name'] }})
    </div>
    <div>
        <button onclick="window.print()" class="btn btn-primary">🖨️ In Giấy Báo (A4)</button>
        <a href="{{ route('tuyen-sinh.candidates.show', $candidate->id) }}" class="btn btn-secondary">Đóng</a>
    </div>
</div>

<div class="a4-page">
    <!-- Watermark nền tròn Trường Cao đẳng Y Hà Nội -->
    <div class="watermark-bg"></div>

    <div class="content-wrap">
        <!-- Header 2 cột Quốc hiệu & Tên trường -->
        <table class="header-table">
            <tr>
                <td class="header-left">
                    <div class="school-name">TRƯỜNG CAO ĐẲNG Y HÀ NỘI</div>
                    <div class="school-sub">HỘI ĐỒNG TUYỂN SINH</div>
                </td>
                <td class="header-right">
                    <div class="nation-title">CỘNG HOÀ XÃ HỘI CHỦ NGHĨA VIỆT NAM</div>
                    <div class="motto">Độc lập - Tự do - Hạnh phúc</div>
                </td>
            </tr>
        </table>

        <!-- Tiêu đề chính -->
        <div class="title-section">
            <div class="doc-title">GIẤY BÁO TRÚNG TUYỂN</div>
            <div class="doc-subtitle">Cao đẳng hệ chính quy năm 2026</div>
            <div class="doc-announcement">HỘI ĐỒNG TUYỂN SINH TRƯỜNG CAO ĐẲNG Y HÀ NỘI THÔNG BÁO</div>
        </div>

        <!-- Thông tin thí sinh & trúng tuyển -->
        <div class="info-section">
            <div class="info-row flex-between">
                <div>
                    Thí sinh: <span class="bold-val">{{ $candidate->full_name }}</span>
                </div>
                <div style="min-width: 200px; text-align: left;">
                    Sinh ngày: <span class="bold-val">{{ $birthDateStr }}</span>
                </div>
            </div>
            <div class="info-row">
                Hộ khẩu thường trú: <span class="bold-val">{{ $addressStr }}</span>
            </div>
            <div class="info-row">
                Đã trúng tuyển vào ngành: <span class="bold-val">{{ $feeConfig['major_name'] }} - Trình độ cao đẳng hệ chính quy</span>
            </div>
            <div class="info-row">
                <i>{{ $feeConfig['condition_note'] }}</i>
            </div>
            <div class="info-row">
                Thời gian nhập học: <span class="bold-val">{{ $feeConfig['enrollment_time_text'] }}</span>
            </div>
            <div class="info-row">
                Địa điểm nhập học: <span class="bold-val">Trụ sở chính - Trường Cao đẳng Y Hà Nội.</span>
            </div>
            <div class="info-row">
                Địa chỉ: <span class="bold-val">Số 456 đường Khương Đình, phường Khương Đình, TP. Hà Nội.</span>
            </div>
            <div class="info-row">
                @if($feeConfig['group_type'] === 'cssd_yhct')
                    GV hỗ trợ: <span class="bold-val">{{ $teacherName }}</span>; ĐT: <span class="bold-val">{{ $teacherPhone }}</span>; Hotline: <span class="bold-val">0968 266 345.</span>
                @else
                    Hotline tư vấn tuyển sinh: <span class="bold-val">0968 266 345.</span>
                @endif
            </div>
        </div>

        <!-- 1. Hồ sơ nhập học gồm -->
        <div class="sub-heading">1. Hồ sơ nhập học gồm:</div>
        <ul class="checklist">
            <li>- Giấy báo trúng tuyển;</li>
            <li>- Lý lịch Học sinh - Sinh viên (có chứng thực của cơ quan có thẩm quyền);</li>
            <li>{!! $feeConfig['hoc_ba_note'] !!}</li>
            <li>- 02 bản sao công chứng Giấy CNTN tạm thời hoặc Bằng tốt nghiệp THPT;</li>
            <li>{!! $feeConfig['photo_note'] !!}</li>
            <li>- Giấy chuyển nghĩa vụ Quân sự <i>(đối với nam)</i>; Giấy tờ ưu tiên <i>(nếu có)</i>.</li>
        </ul>

        <!-- 2. Các khoản lệ phí, học phí khi nhập học -->
        <div class="sub-heading">2. Các khoản lệ phí, học phí khi nhập học:</div>
        <table class="fee-table">
            <tr>
                <td class="fee-name">- Học phí kỳ I ({{ number_format($feeConfig['monthly_rate'], 0, ',', '.') }}đ/tháng x 05 tháng):</td>
                <td class="fee-amount">{{ number_format($feeConfig['tuition_fee'], 0, ',', '.') }}đ</td>
            </tr>
            <tr>
                <td class="fee-name">- Tài liệu học tập đợt 1 (cả khóa 2 đợt):</td>
                <td class="fee-amount">{{ number_format($feeConfig['material_fee'], 0, ',', '.') }}đ</td>
            </tr>
            <tr>
                <td class="fee-name">- Lệ phí nhập học, lệ phí hồ sơ:</td>
                <td class="fee-amount">{{ number_format($feeConfig['admission_fee'], 0, ',', '.') }}đ</td>
            </tr>
            <tr>
                <td class="fee-name">- Thẻ sinh viên:</td>
                <td class="fee-amount">{{ number_format($feeConfig['student_card_fee'], 0, ',', '.') }}đ</td>
            </tr>
            <tr>
                <td class="fee-name">- Lệ phí Khám sức khoẻ:</td>
                <td class="fee-amount">{{ number_format($feeConfig['health_check_fee'], 0, ',', '.') }}đ</td>
            </tr>
            <tr>
                <td class="fee-name">{!! $feeConfig['uniform_label'] !!}</td>
                <td class="fee-amount">{{ number_format($feeConfig['uniform_combo_fee'], 0, ',', '.') }}đ</td>
            </tr>
            <tr>
                <td class="fee-name">- Bảo hiểm Y tế năm học 2026 - 2027 (tạm thu 15 tháng)</td>
                <td class="fee-amount">{{ number_format($feeConfig['insurance_fee'], 0, ',', '.') }}đ</td>
            </tr>
            <tr>
                <td class="fee-total-label">Tổng cộng:</td>
                <td class="fee-total-amount">{{ number_format($feeConfig['total_fee'], 0, ',', '.') }}đ</td>
            </tr>
        </table>

        <!-- Chính sách cấp bù học phí 70% (nếu có) -->
        @if($feeConfig['has_tuition_subsidy'])
        <div class="policy-text">
            {{ $feeConfig['subsidy_text'] }}
        </div>
        @else
        <div style="height: 10px;"></div>
        @endif

        <!-- Chữ ký & QR Code -->
        <table class="signature-table">
            <tr>
                <td class="qr-col">
                    <div class="qr-box">
                        {!! $qrImgHtml !!}
                        <div class="qr-caption">Mã QR</div>
                    </div>
                </td>
                <td class="sign-col">
                    <div class="sign-title">CHỦ TỊCH HỘI ĐỒNG TUYỂN SINH</div>
                    <div class="sign-sub">HIỆU TRƯỞNG</div>
                    <div class="sign-seal-container">
                        <img src="{{ asset('images/seal-signature.svg') }}" alt="Con dấu & Chữ ký" class="sign-seal-img">
                    </div>
                    <div class="sign-name">{{ $notice->signer_name ?: 'GS.TS. Lê Trung Hải' }}</div>
                </td>
            </tr>
        </table>

        <!-- Ghi chú -->
        <div class="note-section">
            <div class="note-title">Ghi chú:</div>
            <div>{!! $feeConfig['resign_note'] !!}</div>
            <div>- Nhà trường hỗ trợ sinh viên đăng ký ở Ký túc xá thành phố Hà Nội và sinh viên có nhu cầu tìm nhà trọ.</div>
        </div>
    </div>

    <!-- Footer cố định đáy trang -->
    <div class="page-footer">
        Trụ sở chính: Số 456 đường Khương Đình, phường Khương Đình, TP. Hà Nội - Điện thoại: (024) 6295 6822 - 0968 266 345
    </div>
</div>

</body>
</html>
