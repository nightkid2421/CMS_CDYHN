<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Phiếu thu {{ $fee->type_label }} — {{ $fee->receipt_number }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        @page {
            size: A4 portrait;
            margin: 8mm 12mm;
        }
        body {
            font-family: "Times New Roman", Times, serif;
            font-size: 13.5px;
            color: #000;
            background: #f1f5f9;
            line-height: 1.4;
        }
        .print-page {
            background: #fff;
            max-width: 210mm;
            margin: 20px auto;
            padding: 10mm 15mm;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
        .receipt-half {
            min-height: 125mm;
        }
        .cut-line {
            border-top: 1.5px dashed #64748b;
            position: relative;
            margin: 15px 0;
            text-align: center;
        }
        .cut-line span {
            position: absolute;
            top: -11px;
            background: #fff;
            padding: 0 15px;
            font-size: 12px;
            color: #64748b;
            font-style: italic;
        }
        .receipt-title {
            font-size: 18px;
            font-weight: bold;
            text-transform: uppercase;
            margin: 8px 0 2px 0;
        }
        .receipt-subtitle {
            font-size: 12.5px;
            font-style: italic;
            margin-bottom: 8px;
        }
        .info-row {
            margin-bottom: 4px;
        }
        .signature-table td {
            border: none;
            padding: 2px 5px;
        }
        @media print {
            body {
                background: #fff !important;
            }
            .print-page {
                box-shadow: none !important;
                margin: 0 !important;
                padding: 0 !important;
                max-width: 100% !important;
            }
            .no-print {
                display: none !important;
            }
        }
    </style>
</head>
<body>

{{-- Thanh công cụ in ấn --}}
<div class="no-print bg-dark text-white py-2.5 px-4 sticky-top shadow-sm d-flex justify-content-between align-items-center flex-wrap gap-2">
    <div class="d-flex align-items-center gap-2">
        <span class="badge bg-primary fs-6 px-3 py-1.5"><i class="fa-solid fa-receipt me-1"></i>PHIẾU THU {{ mb_strtoupper($fee->type_label) }} (2 LIÊN A4)</span>
        <span class="text-light small">Mã: <strong>{{ $fee->receipt_number }}</strong> — {{ $student->full_name }} ({{ $student->student_code }})</span>
    </div>
    <div class="d-flex gap-2">
        <button onclick="window.print()" class="btn btn-warning fw-bold px-4 py-1.5 shadow-sm text-dark">
            <i class="fa-solid fa-print me-1"></i> IN PHIẾU THU (2 LIÊN)
        </button>
        <a href="{{ route('ke-toan.retake-fees.index') }}" class="btn btn-outline-light btn-sm px-3">
            <i class="fa-solid fa-arrow-left me-1"></i> Đóng
        </a>
    </div>
</div>

<div class="print-page">
    @php
        $stClass = $student->studentClass;
        $batch = $student->batch;
        $paymentDate = $fee->payment_date ?: $fee->created_at;
        $day = $paymentDate->format('d');
        $month = $paymentDate->format('m');
        $year = $paymentDate->format('Y');
        $collectorName = $fee->collector ? ($fee->collector->full_name ?: $fee->collector->username) : 'Kế toán';
    @endphp

    {{-- ==================== LIÊN 1: BẢO LƯU KẾ TOÁN ==================== --}}
    <div class="receipt-half">
        <div class="d-flex justify-content-between align-items-start">
            <div class="text-center" style="width: 50%;">
                <div style="font-weight: bold; font-size: 12.5px;">BỘ LAO ĐỘNG - THƯƠNG BINH VÀ XÃ HỘI</div>
                <div style="font-weight: bold; font-size: 13px;">TRƯỜNG CAO ĐẲNG Y DƯỢC HÀ NỘI</div>
                <div style="font-size: 11px;">Số 225 Trường Chinh, Thanh Xuân, Hà Nội</div>
            </div>
            <div class="text-center" style="width: 45%;">
                <div style="font-weight: bold; font-size: 12.5px;">Mẫu số 01 - TT</div>
                <div style="font-size: 11px; font-style: italic;">(Ban hành theo Thông tư 200/2014/TT-BTC)</div>
                <div style="font-weight: bold; font-size: 12px; margin-top: 2px;">
                    Mã số phiếu: <span style="font-family: monospace; font-size: 13px;">{{ $fee->receipt_number }}</span>
                </div>
                <div style="font-size: 11px; font-weight: bold; color: #1e40af;">[LIÊN 1: LƯU TẠI PHÒNG KẾ TOÁN]</div>
            </div>
        </div>

        <div class="text-center">
            <div class="receipt-title">PHIẾU THU TIỀN {{ mb_strtoupper($fee->type_label) }}</div>
            <div class="receipt-subtitle">Ngày {{ $day }} tháng {{ $month }} năm {{ $year }}</div>
        </div>

        <div class="info-row">
            - Họ và tên người nộp tiền: <strong>{{ $student->full_name }}</strong> &nbsp;&nbsp;&nbsp;&nbsp;
            - Mã số SV: <strong style="font-family: monospace; font-size: 14px;">{{ $student->student_code }}</strong> &nbsp;&nbsp;&nbsp;&nbsp;
            - Số ĐT: <strong>{{ $student->phone }}</strong>
        </div>
        <div class="info-row">
            - Lớp: <strong>{{ $stClass ? $stClass->name : ($batch ? $batch->code . ' Chung' : 'Chưa phân lớp') }}</strong> &nbsp;&nbsp;&nbsp;&nbsp;
            - Ngành đào tạo: <strong>{{ $stClass ? $stClass->major_name : 'Y Dược' }}</strong> &nbsp;&nbsp;&nbsp;&nbsp;
            - Khóa: <strong>{{ $batch ? $batch->name : 'K26' }}</strong>
        </div>
        <div class="info-row">
            - Nội dung nộp: <strong>Nộp tiền {{ mb_strtoupper($fee->type_label) }} môn: {{ $fee->subject_name }}</strong> @if($fee->subject_code)(Mã môn: {{ $fee->subject_code }})@endif
        </div>
        <div class="info-row">
            - Chi tiết định mức: <strong>{{ $fee->credits }} Tín chỉ</strong> × <strong>{{ number_format($fee->unit_price) }} đ/TC</strong> &nbsp;&nbsp;&nbsp;&nbsp;
            - Đợt thu: <strong>{{ $fee->session_name ?: 'Học kỳ ' . $fee->semester_number . ' (' . $fee->academic_year . ')' }}</strong>
        </div>
        <div class="info-row">
            - Số tiền nộp: <strong style="font-size: 15px; color: #0f172a;">{{ number_format($fee->paid_amount ?: $fee->total_amount) }} VNĐ</strong>
            &nbsp;&nbsp;&nbsp;&nbsp; (Hình thức: <em>{{ $fee->payment_method === 'chuyen_khoan' ? 'Chuyển khoản VietQR MB Bank' : 'Nộp tiền mặt' }}</em>)
        </div>
        <div class="info-row">
            - Viết bằng chữ: <em>{{ $amountInWords }}</em>
        </div>

        <table class="w-100 text-center signature-table" style="margin-top: 15px;">
            <tr>
                <td style="width: 25%; font-weight: bold;">Người nộp tiền<br><span style="font-weight: normal; font-size: 11px; font-style: italic;">(Ký, ghi rõ họ tên)</span><br><br><br><br><strong>{{ $student->full_name }}</strong></td>
                <td style="width: 25%; font-weight: bold;">Người thu tiền<br><span style="font-weight: normal; font-size: 11px; font-style: italic;">(Ký, ghi rõ họ tên)</span><br><br><br><br><strong>{{ $collectorName }}</strong></td>
                <td style="width: 25%; font-weight: bold;">Thủ quỹ<br><span style="font-weight: normal; font-size: 11px; font-style: italic;">(Ký, ghi rõ họ tên)</span><br><br><br><br><strong>Phạm Thị Lan</strong></td>
                <td style="width: 25%; font-weight: bold;">Kế toán trưởng<br><span style="font-weight: normal; font-size: 11px; font-style: italic;">(Ký, họ tên, đóng dấu)</span><br><br><br><br><strong>Nguyễn Thu Trang</strong></td>
            </tr>
        </table>
    </div>

    {{-- ĐƯỜNG CẮT PHIẾU 2 LIÊN --}}
    <div class="cut-line">
        <span>✂ Cắt theo đường này — 1 bản Lưu kế toán, 1 bản Giao người nộp</span>
    </div>

    {{-- ==================== LIÊN 2: GIAO CHO NGƯỜI NỘP TIỀN ==================== --}}
    <div class="receipt-half">
        <div class="d-flex justify-content-between align-items-start">
            <div class="text-center" style="width: 50%;">
                <div style="font-weight: bold; font-size: 12.5px;">BỘ LAO ĐỘNG - THƯƠNG BINH VÀ XÃ HỘI</div>
                <div style="font-weight: bold; font-size: 13px;">TRƯỜNG CAO ĐẲNG Y DƯỢC HÀ NỘI</div>
                <div style="font-size: 11px;">Số 225 Trường Chinh, Thanh Xuân, Hà Nội</div>
            </div>
            <div class="text-center" style="width: 45%;">
                <div style="font-weight: bold; font-size: 12.5px;">Mẫu số 01 - TT</div>
                <div style="font-size: 11px; font-style: italic;">(Ban hành theo Thông tư 200/2014/TT-BTC)</div>
                <div style="font-weight: bold; font-size: 12px; margin-top: 2px;">
                    Mã số phiếu: <span style="font-family: monospace; font-size: 13px;">{{ $fee->receipt_number }}</span>
                </div>
                <div style="font-size: 11px; font-weight: bold; color: #15803d;">[LIÊN 2: GIAO CHO SINH VIÊN / NGƯỜI NỘP]</div>
            </div>
        </div>

        <div class="text-center">
            <div class="receipt-title">PHIẾU THU TIỀN {{ mb_strtoupper($fee->type_label) }}</div>
            <div class="receipt-subtitle">Ngày {{ $day }} tháng {{ $month }} năm {{ $year }}</div>
        </div>

        <div class="info-row">
            - Họ và tên người nộp tiền: <strong>{{ $student->full_name }}</strong> &nbsp;&nbsp;&nbsp;&nbsp;
            - Mã số SV: <strong style="font-family: monospace; font-size: 14px;">{{ $student->student_code }}</strong> &nbsp;&nbsp;&nbsp;&nbsp;
            - Số ĐT: <strong>{{ $student->phone }}</strong>
        </div>
        <div class="info-row">
            - Lớp: <strong>{{ $stClass ? $stClass->name : ($batch ? $batch->code . ' Chung' : 'Chưa phân lớp') }}</strong> &nbsp;&nbsp;&nbsp;&nbsp;
            - Ngành đào tạo: <strong>{{ $stClass ? $stClass->major_name : 'Y Dược' }}</strong> &nbsp;&nbsp;&nbsp;&nbsp;
            - Khóa: <strong>{{ $batch ? $batch->name : 'K26' }}</strong>
        </div>
        <div class="info-row">
            - Nội dung nộp: <strong>Nộp tiền {{ mb_strtoupper($fee->type_label) }} môn: {{ $fee->subject_name }}</strong> @if($fee->subject_code)(Mã môn: {{ $fee->subject_code }})@endif
        </div>
        <div class="info-row">
            - Chi tiết định mức: <strong>{{ $fee->credits }} Tín chỉ</strong> × <strong>{{ number_format($fee->unit_price) }} đ/TC</strong> &nbsp;&nbsp;&nbsp;&nbsp;
            - Đợt thu: <strong>{{ $fee->session_name ?: 'Học kỳ ' . $fee->semester_number . ' (' . $fee->academic_year . ')' }}</strong>
        </div>
        <div class="info-row">
            - Số tiền nộp: <strong style="font-size: 15px; color: #0f172a;">{{ number_format($fee->paid_amount ?: $fee->total_amount) }} VNĐ</strong>
            &nbsp;&nbsp;&nbsp;&nbsp; (Hình thức: <em>{{ $fee->payment_method === 'chuyen_khoan' ? 'Chuyển khoản VietQR MB Bank' : 'Nộp tiền mặt' }}</em>)
        </div>
        <div class="info-row">
            - Viết bằng chữ: <em>{{ $amountInWords }}</em>
        </div>

        <table class="w-100 text-center signature-table" style="margin-top: 15px;">
            <tr>
                <td style="width: 25%; font-weight: bold;">Người nộp tiền<br><span style="font-weight: normal; font-size: 11px; font-style: italic;">(Ký, ghi rõ họ tên)</span><br><br><br><br><strong>{{ $student->full_name }}</strong></td>
                <td style="width: 25%; font-weight: bold;">Người thu tiền<br><span style="font-weight: normal; font-size: 11px; font-style: italic;">(Ký, ghi rõ họ tên)</span><br><br><br><br><strong>{{ $collectorName }}</strong></td>
                <td style="width: 25%; font-weight: bold;">Thủ quỹ<br><span style="font-weight: normal; font-size: 11px; font-style: italic;">(Ký, ghi rõ họ tên)</span><br><br><br><br><strong>Phạm Thị Lan</strong></td>
                <td style="width: 25%; font-weight: bold;">Kế toán trưởng<br><span style="font-weight: normal; font-size: 11px; font-style: italic;">(Ký, họ tên, đóng dấu)</span><br><br><br><br><strong>Nguyễn Thu Trang</strong></td>
            </tr>
        </table>
    </div>
</div>

</body>
</html>
