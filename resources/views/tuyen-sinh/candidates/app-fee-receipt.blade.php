<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Biên lai Lệ phí xét tuyển - {{ $candidate->full_name }} ({{ $candidate->application_fee_receipt_no }})</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,300;0,400;0,500;0,700;1,400&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Roboto', 'Times New Roman', serif;
            font-size: 13px;
            color: #1e293b;
            background: #e2e8f0;
            padding: 20px;
        }
        .no-print-bar {
            max-width: 820px;
            margin: 0 auto 15px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 8px 16px;
            font-weight: 600;
            font-size: 13px;
            border-radius: 6px;
            cursor: pointer;
            text-decoration: none;
            border: 1px solid transparent;
        }
        .btn-primary { background: #0284c7; color: #fff; }
        .btn-secondary { background: #64748b; color: #fff; }
        .receipt-wrapper {
            max-width: 820px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: 1fr 280px;
            gap: 20px;
            background: #fff;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            border: 1px solid #cbd5e1;
        }
        .header-row {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            border-bottom: 2px solid #0284c7;
            padding-bottom: 12px;
            margin-bottom: 15px;
        }
        .brand-title { font-size: 14px; font-weight: 700; color: #0284c7; text-transform: uppercase; }
        .brand-sub { font-size: 11px; color: #64748b; }
        .receipt-title {
            text-align: center;
            margin-bottom: 15px;
        }
        .receipt-title h2 {
            font-size: 17px;
            font-weight: 800;
            color: #0f172a;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .receipt-no {
            font-size: 11.5px;
            color: #64748b;
            font-weight: 500;
        }
        .info-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 12px;
        }
        .info-table td {
            padding: 5px 2px;
            vertical-align: top;
            font-size: 12.5px;
        }
        .label {
            color: #475569;
            width: 150px;
            font-weight: 500;
        }
        .value {
            color: #0f172a;
            font-weight: 600;
        }
        .amount-box {
            background: #f8fafc;
            border: 1.5px dashed #0284c7;
            border-radius: 6px;
            padding: 10px 14px;
            margin: 12px 0;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .amount-val {
            font-size: 18px;
            font-weight: 800;
            color: #0284c7;
        }
        .amount-words {
            font-style: italic;
            color: #334155;
            font-size: 12px;
        }
        .signatures {
            margin-top: 20px;
            display: flex;
            justify-content: space-between;
            text-align: center;
        }
        .sig-box {
            width: 48%;
        }
        .sig-role {
            font-weight: 700;
            font-size: 11.5px;
            text-transform: uppercase;
            color: #0f172a;
        }
        .sig-sub {
            font-size: 10.5px;
            color: #64748b;
            font-style: italic;
            margin-bottom: 40px;
        }
        .sig-name {
            font-weight: 700;
            font-size: 12px;
            color: #0f172a;
            border-top: 1px dotted #cbd5e1;
            padding-top: 4px;
            display: inline-block;
            min-width: 140px;
        }
        
        /* Cột bên phải: Thẻ QR thanh toán */
        .qr-sidebar {
            background: #f0f7ff;
            border: 1.5px solid #bfdbfe;
            border-radius: 8px;
            padding: 14px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }
        .qr-header {
            font-size: 12.5px;
            font-weight: 700;
            color: #1e40af;
            border-bottom: 1px solid #dbeafe;
            padding-bottom: 6px;
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            gap: 6px;
        }
        .qr-row {
            display: flex;
            justify-content: space-between;
            font-size: 11.5px;
            padding: 3px 0;
            border-bottom: 1px dashed #e0f2fe;
        }
        .qr-row .lbl { color: #64748b; }
        .qr-row .val { font-weight: 700; color: #0f172a; text-align: right; }
        .qr-box {
            background: #fff;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            padding: 8px;
            text-align: center;
            margin: 10px 0;
        }
        .qr-box img {
            width: 100%;
            max-width: 190px;
            height: auto;
            border-radius: 4px;
        }
        .qr-warning {
            font-size: 11px;
            font-weight: 700;
            color: #dc2626;
            text-align: center;
            margin-top: 4px;
        }

        @media print {
            body { background: #fff; padding: 0; }
            .no-print-bar { display: none !important; }
            .receipt-wrapper {
                box-shadow: none;
                border: 1px solid #94a3b8;
                max-width: 100%;
                padding: 15px;
                grid-template-columns: 1fr 240px;
                gap: 15px;
            }
        }
    </style>
</head>
<body>

<div class="no-print-bar">
    <a href="javascript:window.close()" class="btn btn-secondary"><i class="fa-solid fa-arrow-left"></i> Đóng tab</a>
    <button onclick="window.print()" class="btn btn-primary"><i class="fa-solid fa-print"></i> In Biên lai & Mã QR (Ctrl + P)</button>
</div>

<div class="receipt-wrapper">
    {{-- Cột trái: Nội dung Biên lai thu tiền --}}
    <div class="receipt-main">
        <div class="header-row">
            <div>
                <div class="brand-title">TRƯỜNG CAO ĐẲNG Y HÀ NỘI</div>
                <div class="brand-sub">HỘI ĐỒNG TUYỂN SINH & CRM Y DƯỢC</div>
                <div class="brand-sub">Số 225 Trường Chinh, Q. Thanh Xuân, Hà Nội</div>
            </div>
            <div style="text-align: right;">
                <div style="font-weight: 700; font-size: 11px; color: #64748b;">MẪU SỐ: 02-LPXT</div>
                <div style="font-size: 10px; color: #64748b;">Ban hành QĐ TS 2026</div>
            </div>
        </div>

        <div class="receipt-title">
            <h2>BIÊN LAI THU LỆ PHÍ XÉT TUYỂN</h2>
            <div class="receipt-no">Số: <strong>{{ $candidate->application_fee_receipt_no ?: 'LPXT2026-00001' }}</strong> • Ngày: {{ $candidate->application_fee_paid_at ? $candidate->application_fee_paid_at->format('d/m/Y H:i') : date('d/m/Y H:i') }}</div>
        </div>

        <table class="info-table">
            <tr>
                <td class="label">Họ và tên thí sinh:</td>
                <td class="value" style="font-size: 14px; color: #0284c7; text-transform: uppercase;">{{ $candidate->full_name }}</td>
            </tr>
            <tr>
                <td class="label">Mã hồ sơ:</td>
                <td class="value">{{ $candidate->candidate_code }}</td>
            </tr>
            <tr>
                <td class="label">Ngày sinh:</td>
                <td class="value">{{ $candidate->birth_date ? $candidate->birth_date->format('d/m/Y') : '—' }}</td>
            </tr>
            <tr>
                <td class="label">Số điện thoại:</td>
                <td class="value">{{ $candidate->phone }}</td>
            </tr>
            <tr>
                <td class="label">Ngành xét tuyển:</td>
                <td class="value">{{ $candidate->major_name }}</td>
            </tr>
            <tr>
                <td class="label">Hình thức nộp:</td>
                <td class="value">
                    @if($candidate->application_fee_method === 'chuyen_khoan')
                        <span style="color: #0284c7;"><i class="fa-solid fa-building-columns me-1"></i>Chuyển khoản MB Bank</span>
                    @else
                        <span style="color: #166534;"><i class="fa-solid fa-money-bill-wave me-1"></i>Tiền mặt tại bàn tư vấn</span>
                    @endif
                </td>
            </tr>
            <tr>
                <td class="label">Nội dung thu:</td>
                <td class="value">{{ $candidate->application_fee_note ?: 'Lệ phí xử lý & xét duyệt hồ sơ học bạ tuyển sinh Cao đẳng Y Dược năm 2026' }}</td>
            </tr>
        </table>

        <div class="amount-box">
            <div>
                <div style="font-size: 10px; text-transform: uppercase; color: #64748b; font-weight: 700;">Số tiền thu:</div>
                <div class="amount-val">30.000 VNĐ</div>
            </div>
            <div class="amount-words">
                (Bằng chữ: <strong>Ba mươi nghìn đồng chẵn</strong>)
            </div>
        </div>

        <div class="signatures">
            <div class="sig-box">
                <div class="sig-role">NGƯỜI NỘP TIỀN</div>
                <div class="sig-sub">(Ký và ghi rõ họ tên)</div>
                <div class="sig-name">{{ $candidate->full_name }}</div>
            </div>
            <div class="sig-box">
                <div class="sig-role">TƯ VẤN VIÊN THU TIỀN</div>
                <div class="sig-sub">(Ký và ghi rõ họ tên)</div>
                <div class="sig-name">
                    @if($candidate->applicationFeeCollector)
                        {{ $candidate->applicationFeeCollector->full_name ?: $candidate->applicationFeeCollector->username }} ({{ $candidate->applicationFeeCollector->username }})
                    @elseif($candidate->assignedUser)
                        {{ $candidate->assignedUser->full_name ?: $candidate->assignedUser->username }} ({{ $candidate->assignedUser->username }})
                    @else
                        Hội đồng Tuyển sinh CDYHN
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- Cột phải: Thẻ chuyển khoản VietQR chuẩn ảnh đính kèm --}}
    <div class="qr-sidebar">
        <div>
            <div class="qr-header">
                <i class="fa-solid fa-building-columns"></i>
                <span>THÔNG TIN CHUYỂN KHOẢN</span>
            </div>

            <div class="qr-row">
                <span class="lbl">Ngân hàng</span>
                <span class="val">MB Bank</span>
            </div>
            <div class="qr-row">
                <span class="lbl">Số TK</span>
                <span class="val" style="color: #0284c7; font-size: 12.5px;">8381668888</span>
            </div>
            <div class="qr-row">
                <span class="lbl">Chủ TK</span>
                <span class="val" style="font-size: 10.5px;">TRUONG CAO DANG Y HA NOI</span>
            </div>
            <div class="qr-row">
                <span class="lbl">Số tiền</span>
                <span class="val" style="color: #dc2626; font-size: 13px;">30.000 VNĐ</span>
            </div>
            <div class="qr-row" style="flex-direction: column; gap: 2px; align-items: flex-start; padding-top: 4px;">
                <span class="lbl">Nội dung CK</span>
                <span class="val" style="font-family: monospace; font-size: 10.5px; background: #fff; padding: 2px 4px; border-radius: 3px; border: 1px solid #bfdbfe; width: 100%; text-align: left; word-break: break-all;">
                    {{ $candidate->getApplicationFeeTransferContent() }}
                </span>
            </div>
        </div>

        <div style="text-align: center; margin-top: 8px;">
            <div style="font-size: 10.5px; font-weight: 700; color: #475569; margin-bottom: 4px;">
                📷 Quét mã QR để thanh toán
            </div>
            <div class="qr-box">
                <img src="{{ $candidate->getVietQrUrl() }}" alt="VietQR MB Bank 30k" />
            </div>
            <div class="qr-warning">
                ⚠️ Vui lòng nhập đúng nội dung chuyển khoản
            </div>
        </div>
    </div>
</div>

</body>
</html>
