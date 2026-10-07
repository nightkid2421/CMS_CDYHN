<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Phiếu thu {{ $fee->receipt_number }} — {{ $fee->candidate ? $fee->candidate->full_name : '' }}</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { 
            font-family: 'Times New Roman', Times, serif; 
            font-size: 10pt; 
            line-height: 1.25; 
            color: #000; 
            background: #f3f4f6; 
        }
        .print-toolbar {
            position: fixed; top: 0; left: 0; right: 0;
            background: #1e3a8a; color: #fff; padding: 12px 24px;
            display: flex; justify-content: space-between; align-items: center;
            box-shadow: 0 2px 8px rgba(0,0,0,0.2); z-index: 9999;
            font-family: system-ui, -apple-system, sans-serif; font-size: 14px;
        }
        .print-toolbar .btn {
            display: inline-block; padding: 8px 18px; border-radius: 6px;
            text-decoration: none; font-weight: 600; cursor: pointer; border: none; font-size: 14px;
        }
        .print-toolbar .btn-primary { background: #10b981; color: #fff; margin-right: 8px; }
        .print-toolbar .btn-secondary { background: #64748b; color: #fff; }
        
        .a4-page {
            position: relative;
            width: 210mm; 
            height: 297mm;
            max-height: 297mm;
            padding: 8mm 14mm 6mm 14mm; 
            margin: 60px auto 30px auto;
            background: #fff; 
            box-shadow: 0 4px 16px rgba(0,0,0,0.12);
            overflow: hidden;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }
        .receipt-half {
            position: relative;
            height: 48.5%;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }
        .cut-line {
            height: 2%;
            display: flex;
            align-items: center;
            justify-content: center;
            border-top: 1px dashed #64748b;
            position: relative;
            margin: 2px 0;
        }
        .cut-badge {
            position: absolute;
            background: #fff;
            padding: 0 10px;
            font-size: 8.5pt;
            color: #64748b;
            font-style: italic;
        }
        .header-table { width: 100%; border-collapse: collapse; margin-bottom: 4px; }
        .school-title { font-weight: bold; font-size: 10.5pt; text-transform: uppercase; }
        .school-sub { font-size: 9pt; color: #222; }
        .template-code { text-align: right; font-size: 9pt; }
        .template-code strong { font-size: 9.5pt; }
        .receipt-title { text-align: center; margin: 2px 0 6px 0; }
        .receipt-title h2 { font-size: 13.5pt; font-weight: bold; text-transform: uppercase; letter-spacing: 0.3px; margin: 0; }
        .receipt-title .sub-lien { font-style: italic; font-weight: bold; font-size: 9.5pt; margin-top: 1px; }
        .receipt-date { font-size: 9pt; font-style: italic; }
        
        .info-table { width: 100%; border-collapse: collapse; font-size: 9.5pt; margin-bottom: 4px; }
        .info-table td { padding: 1.5px 0; vertical-align: top; }
        
        .fee-table { width: 100%; border-collapse: collapse; font-size: 9pt; margin: 3px 0 4px 0; }
        .fee-table th, .fee-table td { border: 1px solid #444; padding: 2px 5px; }
        .fee-table th { background-color: #f8fafc; font-weight: bold; text-align: center; }
        
        .sign-table { width: 100%; border-collapse: collapse; margin-top: 2px; }
        .sign-table td { text-align: center; vertical-align: top; width: 25%; font-size: 9pt; }
        .sign-role { font-weight: bold; text-transform: uppercase; font-size: 9pt; }
        .sign-sub-role { font-size: 8pt; font-style: italic; }
        .sign-space { height: 36px; }
        .sign-name { font-weight: bold; font-size: 9.5pt; }

        @media print {
            html, body { background: #fff; padding: 0; margin: 0; width: 210mm; height: 297mm; }
            .print-toolbar { display: none !important; }
            .a4-page { 
                box-shadow: none; 
                margin: 0; 
                width: 210mm; 
                height: 297mm; 
                max-height: 297mm; 
                padding: 6mm 12mm 4mm 12mm; 
                overflow: hidden;
            }
            @page { size: A4 portrait; margin: 0; }
        }
    </style>
</head>
<body>

@php
    $candidate = $fee->candidate;
    $student = $fee->student;
    $payDate = $fee->payment_date ?: now();
@endphp

<div class="print-toolbar">
    <div>
        <strong>Phiếu thu tiền (2 Liên - Mẫu 01-TT):</strong> {{ $fee->receipt_number }} — <strong>{{ $candidate ? $candidate->full_name : '' }}</strong> (MSSV: {{ $student ? $student->student_code : 'Chưa cấp' }})
    </div>
    <div>
        <button onclick="window.print()" class="btn btn-primary">🖨️ In Phiếu thu (2 Liên A4)</button>
        <a href="{{ route('tuyen-sinh.fees.index') }}" class="btn btn-secondary">Đóng</a>
    </div>
</div>

<div class="a4-page">
    {{-- LIÊN 1: LƯU TẠI TRƯỜNG / PHÒNG KẾ TOÁN --}}
    <div class="receipt-half">
        <div>
            <table class="header-table">
                <tr>
                    <td style="width: 58%; vertical-align: top;">
                        <div class="school-title">TRƯỜNG CAO ĐẲNG Y HÀ NỘI</div>
                        <div class="school-sub">HỘI ĐỒNG TUYỂN SINH — PHÒNG TÀI CHÍNH KẾ TOÁN</div>
                        <div class="school-sub">Địa chỉ: Số 456 đường Khương Đình, phường Khương Đình, TP. Hà Nội</div>
                        <div class="school-sub">Hotline: 0968 266 345 - Điện thoại: (024) 6295 6822</div>
                    </td>
                    <td class="template-code" style="width: 42%; vertical-align: top;">
                        <strong>Mẫu số 01 - TT</strong>
                        <div>(Ban hành theo TT số 200/2014/TT-BTC)</div>
                        <div style="margin-top: 2px;">Số phiếu: <strong style="color: #c026d3; font-size: 10.5pt;">{{ $fee->receipt_number }}</strong></div>
                        <div>Mã HS: <code>{{ $candidate ? ($candidate->candidate_code ?: "TS{$candidate->id}") : '' }}</code></div>
                    </td>
                </tr>
            </table>

            <div class="receipt-title">
                <h2>PHIẾU THU TIỀN NHẬP HỌC</h2>
                <div class="sub-lien">(Liên 1: Lưu tại trường)</div>
                <div class="receipt-date">Ngày {{ $payDate->format('d') }} tháng {{ $payDate->format('m') }} năm {{ $payDate->format('Y') }}</div>
            </div>

            <table class="info-table">
                <tr>
                    <td style="width: 130px;">Họ tên người nộp:</td>
                    <td><strong style="text-transform: uppercase; font-size: 10pt;">{{ $candidate ? $candidate->full_name : '' }}</strong></td>
                    <td style="width: 85px;">Mã SV:</td>
                    <td style="width: 130px;"><strong style="color: #1e40af;">{{ $student ? $student->student_code : 'Chưa sinh' }}</strong></td>
                </tr>
                <tr>
                    <td>Số điện thoại / CCCD:</td>
                    <td>{{ $candidate ? $candidate->phone : '' }} (CCCD: {{ $candidate ? ($candidate->id_number ?: '—') : '—' }})</td>
                    <td>Ngành học:</td>
                    <td><strong>{{ $candidate ? $candidate->major_name : '' }}</strong></td>
                </tr>
                <tr>
                    <td>Địa chỉ thường trú:</td>
                    <td colspan="3">{{ $candidate ? ($candidate->address ?: $candidate->province) : '' }}</td>
                </tr>
                <tr>
                    <td>Nội dung thu:</td>
                    <td colspan="3">Thu học phí kỳ I và các khoản kinh phí nhập học đầu khóa theo quy định.</td>
                </tr>
                <tr>
                    <td>Số tiền nộp:</td>
                    <td colspan="3">
                        <strong style="font-size: 11pt; color: #166534;">{{ number_format($fee->total_paid) }} VNĐ</strong>
                        <span style="font-style: italic;">(Bằng chữ: {{ \App\Services\VietnameseNumberToWords::convert($fee->total_paid) }})</span>
                    </td>
                </tr>
                <tr>
                    <td>Hình thức nộp:</td>
                    <td colspan="3">{{ $fee->payment_method === 'chuyen_khoan' ? 'Chuyển khoản Ngân hàng (VietQR)' : 'Tiền mặt' }}</td>
                </tr>
            </table>
        </div>

        <table class="sign-table">
            <tr>
                <td>
                    <div class="sign-role">Thủ trưởng đơn vị</div>
                    <div class="sign-sub-role">(Ký, họ tên)</div>
                    <div class="sign-space"></div>
                    <div class="sign-name">GS.TS. Lê Trung Hải</div>
                </td>
                <td>
                    <div class="sign-role">Kế toán trưởng</div>
                    <div class="sign-sub-role">(Ký, họ tên)</div>
                    <div class="sign-space"></div>
                    <div class="sign-name">ThS. Vũ Thị Mai</div>
                </td>
                <td>
                    <div class="sign-role">Thủ quỹ / Thu ngân</div>
                    <div class="sign-sub-role">(Ký, họ tên)</div>
                    <div class="sign-space"></div>
                    <div class="sign-name">{{ $fee->collector ? ($fee->collector->full_name ?: $fee->collector->username) : 'Kế toán viên' }}</div>
                </td>
                <td>
                    <div class="sign-role">Người nộp tiền</div>
                    <div class="sign-sub-role">(Ký, họ tên)</div>
                    <div class="sign-space"></div>
                    <div class="sign-name">{{ $candidate ? $candidate->full_name : '' }}</div>
                </td>
            </tr>
        </table>
    </div>

    {{-- ĐƯỜNG CẮT GIỮA 2 LIÊN --}}
    <div class="cut-line">
        <span class="cut-badge">✂ Cắt rời theo đường nét đứt — Phiếu thu 2 liên</span>
    </div>

    {{-- LIÊN 2: GIAO CHO SINH VIÊN / NGƯỜI NỘP TIỀN --}}
    <div class="receipt-half">
        <div>
            <table class="header-table">
                <tr>
                    <td style="width: 58%; vertical-align: top;">
                        <div class="school-title">TRƯỜNG CAO ĐẲNG Y HÀ NỘI</div>
                        <div class="school-sub">HỘI ĐỒNG TUYỂN SINH — PHÒNG TÀI CHÍNH KẾ TOÁN</div>
                        <div class="school-sub">Địa chỉ: Số 456 đường Khương Đình, phường Khương Đình, TP. Hà Nội</div>
                        <div class="school-sub">Hotline: 0968 266 345 - Điện thoại: (024) 6295 6822</div>
                    </td>
                    <td class="template-code" style="width: 42%; vertical-align: top;">
                        <strong>Mẫu số 01 - TT</strong>
                        <div>(Ban hành theo TT số 200/2014/TT-BTC)</div>
                        <div style="margin-top: 2px;">Số phiếu: <strong style="color: #c026d3; font-size: 10.5pt;">{{ $fee->receipt_number }}</strong></div>
                        <div>Mã HS: <code>{{ $candidate ? ($candidate->candidate_code ?: "TS{$candidate->id}") : '' }}</code></div>
                    </td>
                </tr>
            </table>

            <div class="receipt-title">
                <h2>PHIẾU THU TIỀN NHẬP HỌC</h2>
                <div class="sub-lien">(Liên 2: Giao cho người nộp tiền)</div>
                <div class="receipt-date">Ngày {{ $payDate->format('d') }} tháng {{ $payDate->format('m') }} năm {{ $payDate->format('Y') }}</div>
            </div>

            <table class="info-table">
                <tr>
                    <td style="width: 130px;">Họ tên người nộp:</td>
                    <td><strong style="text-transform: uppercase; font-size: 10pt;">{{ $candidate ? $candidate->full_name : '' }}</strong></td>
                    <td style="width: 85px;">Mã SV:</td>
                    <td style="width: 130px;"><strong style="color: #1e40af;">{{ $student ? $student->student_code : 'Chưa sinh' }}</strong></td>
                </tr>
                <tr>
                    <td>Số điện thoại / CCCD:</td>
                    <td>{{ $candidate ? $candidate->phone : '' }} (CCCD: {{ $candidate ? ($candidate->id_number ?: '—') : '—' }})</td>
                    <td>Ngành học:</td>
                    <td><strong>{{ $candidate ? $candidate->major_name : '' }}</strong></td>
                </tr>
                <tr>
                    <td>Địa chỉ thường trú:</td>
                    <td colspan="3">{{ $candidate ? ($candidate->address ?: $candidate->province) : '' }}</td>
                </tr>
                <tr>
                    <td>Nội dung thu:</td>
                    <td colspan="3">Thu học phí kỳ I và các khoản kinh phí nhập học đầu khóa theo quy định.</td>
                </tr>
                <tr>
                    <td>Số tiền nộp:</td>
                    <td colspan="3">
                        <strong style="font-size: 11pt; color: #166534;">{{ number_format($fee->total_paid) }} VNĐ</strong>
                        <span style="font-style: italic;">(Bằng chữ: {{ \App\Services\VietnameseNumberToWords::convert($fee->total_paid) }})</span>
                    </td>
                </tr>
                <tr>
                    <td>Hình thức nộp:</td>
                    <td colspan="3">{{ $fee->payment_method === 'chuyen_khoan' ? 'Chuyển khoản Ngân hàng (VietQR)' : 'Tiền mặt' }}</td>
                </tr>
            </table>
        </div>

        <table class="sign-table">
            <tr>
                <td>
                    <div class="sign-role">Thủ trưởng đơn vị</div>
                    <div class="sign-sub-role">(Ký, họ tên)</div>
                    <div class="sign-space"></div>
                    <div class="sign-name">GS.TS. Lê Trung Hải</div>
                </td>
                <td>
                    <div class="sign-role">Kế toán trưởng</div>
                    <div class="sign-sub-role">(Ký, họ tên)</div>
                    <div class="sign-space"></div>
                    <div class="sign-name">ThS. Vũ Thị Mai</div>
                </td>
                <td>
                    <div class="sign-role">Thủ quỹ / Thu ngân</div>
                    <div class="sign-sub-role">(Ký, họ tên)</div>
                    <div class="sign-space"></div>
                    <div class="sign-name">{{ $fee->collector ? ($fee->collector->full_name ?: $fee->collector->username) : 'Kế toán viên' }}</div>
                </td>
                <td>
                    <div class="sign-role">Người nộp tiền</div>
                    <div class="sign-sub-role">(Ký, họ tên)</div>
                    <div class="sign-space"></div>
                    <div class="sign-name">{{ $candidate ? $candidate->full_name : '' }}</div>
                </td>
            </tr>
        </table>
    </div>
</div>

</body>
</html>
