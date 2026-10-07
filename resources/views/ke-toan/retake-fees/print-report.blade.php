<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bảng kê thu tiền {{ $typeLabel }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        @page {
            size: A4 landscape;
            margin: 10mm 12mm;
        }
        body {
            font-family: "Times New Roman", Times, serif;
            font-size: 13px;
            color: #000;
            background: #fff;
        }
        .report-table th, .report-table td {
            border: 1px solid #000;
            padding: 5px 8px;
            vertical-align: middle;
        }
        .report-table th {
            background-color: #f1f5f9 !important;
            font-weight: bold;
            text-align: center;
        }
        @media print {
            .no-print {
                display: none !important;
            }
        }
    </style>
</head>
<body class="p-4">

<div class="no-print mb-3 d-flex justify-content-between align-items-center">
    <div>
        <button onclick="window.print()" class="btn btn-primary fw-bold px-4 py-2 shadow-sm" style="background:#0284c7; border:none;">
            <i class="fa-solid fa-print me-1"></i> In Bảng Kê (A4 Ngang)
        </button>
        <button onclick="window.close()" class="btn btn-outline-secondary px-3 py-2 ms-2">
            Đóng
        </button>
    </div>
</div>

{{-- Header Trường --}}
<div class="d-flex justify-content-between align-items-start mb-3">
    <div class="text-center" style="width: 40%;">
        <div style="font-size: 12px; font-weight: bold;">BỘ LAO ĐỘNG - THƯƠNG BINH VÀ XÃ HỘI</div>
        <div style="font-size: 13px; font-weight: bold;">TRƯỜNG CAO ĐẲNG Y DƯỢC HÀ NỘI</div>
        <div style="font-size: 11px;">Phòng Kế toán - Tài chính</div>
    </div>
    <div class="text-center" style="width: 50%;">
        <div style="font-size: 12px; font-weight: bold;">CỘNG HÒA XÃ HỘI CHỦ NGHĨA VIỆT NAM</div>
        <div style="font-size: 12px; font-weight: bold;">Độc lập - Tự do - Hạnh phúc</div>
        <div style="font-size: 11px; font-style: italic;">Hà Nội, ngày {{ date('d') }} tháng {{ date('m') }} năm {{ date('Y') }}</div>
    </div>
</div>

<div class="text-center my-3">
    <h4 class="fw-bold text-uppercase mb-1" style="font-size: 18px;">
        BẢNG KÊ THU TIỀN {{ $typeLabel }}
    </h4>
    <div style="font-size: 13px; font-style: italic;">
        Năm học: 2026 - 2027 • Tổng số lượt thu: <strong>{{ $fees->count() }} lượt</strong>
    </div>
</div>

<table class="table report-table w-100 mb-4" style="font-size: 12.5px;">
    <thead>
        <tr>
            <th style="width: 40px;">STT</th>
            <th style="width: 110px;">Số Phiếu Thu</th>
            <th style="width: 90px;">MSSV</th>
            <th style="width: 160px;">Họ và Tên Sinh Viên</th>
            <th style="width: 140px;">Lớp Học</th>
            <th style="width: 80px;">Loại Thu</th>
            <th>Tên Môn Học / Học Phần</th>
            <th style="width: 60px;">Số TC</th>
            <th style="width: 100px;">Đơn Giá</th>
            <th style="width: 110px;">Số Tiền Thu</th>
            <th style="width: 90px;">Hình Thức</th>
            <th style="width: 90px;">Ngày Thu</th>
        </tr>
    </thead>
    <tbody>
        @forelse($fees as $f)
        @php
            $st = $f->student;
            $cl = $f->studentClass ?: ($st ? $st->studentClass : null);
        @endphp
        <tr>
            <td class="text-center">{{ $loop->iteration }}</td>
            <td class="text-center fw-bold" style="font-family: monospace;">{{ $f->receipt_number }}</td>
            <td class="text-center fw-bold" style="font-family: monospace;">{{ $st ? $st->student_code : '' }}</td>
            <td class="fw-bold">{{ $st ? $st->full_name : '' }}</td>
            <td>{{ $cl ? $cl->name : 'K26 Chung' }}</td>
            <td class="text-center">{{ $f->type_label }}</td>
            <td>{{ $f->subject_name }} @if($f->subject_code)({{ $f->subject_code }})@endif</td>
            <td class="text-center">{{ $f->credits }}</td>
            <td class="text-end">{{ number_format($f->unit_price) }}</td>
            <td class="text-end fw-bold">{{ number_format($f->paid_amount ?: $f->total_amount) }}</td>
            <td class="text-center">{{ $f->payment_method === 'chuyen_khoan' ? 'CK Bank' : 'Tiền mặt' }}</td>
            <td class="text-center">{{ $f->payment_date ? $f->payment_date->format('d/m/Y') : $f->created_at->format('d/m/Y') }}</td>
        </tr>
        @empty
        <tr>
            <td colspan="12" class="text-center py-4">Chưa có dữ liệu lượt thu nào</td>
        </tr>
        @endforelse
    </tbody>
    <tfoot>
        <tr style="font-weight: bold; background-color: #f8fafc;">
            <td colspan="9" class="text-center text-uppercase">Tổng cộng thực thu (VNĐ):</td>
            <td class="text-end text-success" style="font-size: 14px;">{{ number_format($totalPaid) }} đ</td>
            <td colspan="2"></td>
        </tr>
    </tfoot>
</table>

{{-- Chữ ký --}}
<table class="w-100 text-center" style="margin-top: 30px; font-size: 13px;">
    <tr>
        <td style="width: 33%; font-weight: bold;">
            Người lập bảng kê<br>
            <span style="font-weight: normal; font-size: 11.5px; font-style: italic;">(Ký, ghi rõ họ tên)</span>
            <br><br><br><br>
            <strong>{{ auth()->user()->full_name ?? auth()->user()->username ?? 'Kế toán viên' }}</strong>
        </td>
        <td style="width: 33%; font-weight: bold;">
            Kế toán trưởng<br>
            <span style="font-weight: normal; font-size: 11.5px; font-style: italic;">(Ký, ghi rõ họ tên)</span>
            <br><br><br><br>
            <strong>Nguyễn Thu Trang</strong>
        </td>
        <td style="width: 33%; font-weight: bold;">
            Ban Giám hiệu duyệt<br>
            <span style="font-weight: normal; font-size: 11.5px; font-style: italic;">(Ký, đóng dấu)</span>
            <br><br><br><br>
            <strong>Hiệu trưởng</strong>
        </td>
    </tr>
</table>

</body>
</html>
