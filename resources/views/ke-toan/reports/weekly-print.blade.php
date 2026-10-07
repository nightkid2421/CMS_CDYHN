<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <title>Báo cáo tiến độ thu tuần {{ $week }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        @page { size: A4 portrait; margin: 10mm 12mm; }
        body { font-family: "Times New Roman", Times, serif; font-size: 13.5px; color: #000; background: #fff; }
        .table-print th, .table-print td { border: 1px solid #000; padding: 6px 8px; vertical-align: middle; }
        .table-print th { background-color: #f1f5f9 !important; font-weight: bold; text-align: center; }
        @media print { .no-print { display: none !important; } }
    </style>
</head>
<body class="p-3">

<div class="no-print mb-3 d-flex justify-content-between">
    <div>
        <button onclick="window.print()" class="btn btn-primary fw-bold px-4 py-1.5 shadow-sm" style="background:#0284c7; border:none;">
            <i class="fa-solid fa-print me-1"></i> In Báo Cáo Tuần (A4)
        </button>
        <button onclick="window.close()" class="btn btn-outline-secondary btn-sm px-3 ms-2">Đóng</button>
    </div>
</div>

<div class="d-flex justify-content-between align-items-start mb-2">
    <div class="text-center" style="width: 45%;">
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
    <h4 class="fw-bold text-uppercase mb-1" style="font-size: 18px;">BÁO CÁO TIẾN ĐỘ THU TÀI CHÍNH THEO TUẦN</h4>
    <div style="font-size: 13px; font-style: italic;">
        Tuần: <strong>{{ $week }}</strong> (Từ ngày {{ $startDate->format('d/m/Y') }} đến ngày {{ $endDate->format('d/m/Y') }})
    </div>
</div>

<div class="row g-2 mb-3">
    <div class="col-4"><strong>Tổng thực thu tuần:</strong> <span class="fw-bold fs-6">{{ number_format($totalAmount) }} đ</span></div>
    <div class="col-4"><strong>Chuyển khoản (VietQR MB Bank):</strong> <span class="fw-bold">{{ number_format($bankAmount) }} đ</span></div>
    <div class="col-4"><strong>Tiền mặt tại quầy:</strong> <span class="fw-bold">{{ number_format($cashAmount) }} đ</span></div>
</div>

<table class="table table-print w-100 mb-4">
    <thead>
        <tr>
            <th style="width: 40px;">STT</th>
            <th>Thứ / Ngày Thu</th>
            <th style="width: 100px;">Số Giao Dịch</th>
            <th style="width: 160px;">Chuyển Khoản (Bank)</th>
            <th style="width: 160px;">Tiền Mặt Tại Quầy</th>
            <th style="width: 170px;">Tổng Thực Thu (VNĐ)</th>
        </tr>
    </thead>
    <tbody>
        @foreach($dailyBreakdown as $db)
        <tr>
            <td class="text-center">{{ $loop->iteration }}</td>
            <td>
                <strong>{{ $db['day_name'] }}</strong> ({{ date('d/m/Y', strtotime($db['date'])) }})
            </td>
            <td class="text-center fw-bold">{{ $db['count'] }}</td>
            <td class="text-end">{{ number_format($db['bank']) }}</td>
            <td class="text-end">{{ number_format($db['cash']) }}</td>
            <td class="text-end fw-bold">{{ number_format($db['total']) }}</td>
        </tr>
        @endforeach
    </tbody>
    <tfoot>
        <tr style="font-weight: bold; background-color: #f8fafc;">
            <td colspan="2" class="text-center text-uppercase">Tổng cộng tuần:</td>
            <td class="text-center">{{ $transactions->count() }}</td>
            <td class="text-end">{{ number_format($bankAmount) }}</td>
            <td class="text-end">{{ number_format($cashAmount) }}</td>
            <td class="text-end text-success" style="font-size: 14px;">{{ number_format($totalAmount) }} đ</td>
        </tr>
    </tfoot>
</table>

<table class="w-100 text-center" style="margin-top: 40px; font-size: 13px;">
    <tr>
        <td style="width: 33%; font-weight: bold;">Người lập báo cáo<br><span style="font-weight: normal; font-size: 11px; font-style: italic;">(Ký, ghi rõ họ tên)</span><br><br><br><br><strong>{{ auth()->user()->full_name ?? 'Kế toán viên' }}</strong></td>
        <td style="width: 33%; font-weight: bold;">Kế toán trưởng<br><span style="font-weight: normal; font-size: 11px; font-style: italic;">(Ký, ghi rõ họ tên)</span><br><br><br><br><strong>Nguyễn Thu Trang</strong></td>
        <td style="width: 33%; font-weight: bold;">Ban Giám hiệu duyệt<br><span style="font-weight: normal; font-size: 11px; font-style: italic;">(Ký, đóng dấu)</span><br><br><br><br><strong>Hiệu trưởng</strong></td>
    </tr>
</table>

</body>
</html>
