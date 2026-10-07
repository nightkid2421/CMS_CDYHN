<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <title>Báo cáo doanh thu tháng {{ date('m/Y', strtotime($month . '-01')) }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        @page { size: A4 landscape; margin: 10mm 12mm; }
        body { font-family: "Times New Roman", Times, serif; font-size: 13px; color: #000; background: #fff; }
        .table-print th, .table-print td { border: 1px solid #000; padding: 5px 8px; vertical-align: middle; }
        .table-print th { background-color: #f1f5f9 !important; font-weight: bold; text-align: center; }
        @media print { .no-print { display: none !important; } }
    </style>
</head>
<body class="p-3">

<div class="no-print mb-3 d-flex justify-content-between">
    <div>
        <button onclick="window.print()" class="btn btn-primary fw-bold px-4 py-1.5 shadow-sm" style="background:#0284c7; border:none;">
            <i class="fa-solid fa-print me-1"></i> In Báo Cáo Tháng (A4 Ngang)
        </button>
        <button onclick="window.close()" class="btn btn-outline-secondary btn-sm px-3 ms-2">Đóng</button>
    </div>
</div>

<div class="d-flex justify-content-between align-items-start mb-2">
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
    <h4 class="fw-bold text-uppercase mb-1" style="font-size: 18px;">BÁO CÁO TỔNG HỢP DOANH THU THÁNG {{ date('m/Y', strtotime($month . '-01')) }}</h4>
    <div style="font-size: 13px; font-style: italic;">
        Thời gian: Từ ngày 01/{{ date('m/Y', strtotime($month . '-01')) }} đến ngày {{ date('t/m/Y', strtotime($month . '-01')) }} • Tổng giao dịch: <strong>{{ $transactions->count() }} lượt</strong>
    </div>
</div>

<div class="row g-2 mb-3" style="font-size: 12.5px;">
    <div class="col-4"><strong>1. Tổng doanh thu tháng:</strong> <span class="fw-bold fs-6">{{ number_format($totalAmount) }} đ</span></div>
    <div class="col-4"><strong>2. Chuyển khoản (VietQR MB Bank):</strong> <span class="fw-bold">{{ number_format($bankAmount) }} đ</span></div>
    <div class="col-4"><strong>3. Tiền mặt tại quầy:</strong> <span class="fw-bold">{{ number_format($cashAmount) }} đ</span></div>
</div>

{{-- Bảng doanh thu theo Khóa & Ngành --}}
<div class="row g-3 mb-3">
    <div class="col-6">
        <table class="table table-print w-100" style="font-size: 12px;">
            <thead>
                <tr>
                    <th>Khóa Đào Tạo</th>
                    <th style="width: 140px;">Doanh Thu (VNĐ)</th>
                    <th style="width: 80px;">Tỷ Trọng</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><strong>Khóa K26</strong> (Năm 1: 2026 - 2029)</td>
                    <td class="text-end fw-bold">{{ number_format($byBatch['k26']) }}</td>
                    <td class="text-end">{{ $totalAmount > 0 ? round(($byBatch['k26'] / $totalAmount) * 100, 1) : 0 }}%</td>
                </tr>
                <tr>
                    <td><strong>Khóa K25</strong> (Năm 2: 2025 - 2028)</td>
                    <td class="text-end fw-bold">{{ number_format($byBatch['k25']) }}</td>
                    <td class="text-end">{{ $totalAmount > 0 ? round(($byBatch['k25'] / $totalAmount) * 100, 1) : 0 }}%</td>
                </tr>
                <tr>
                    <td><strong>Khóa K24</strong> (Năm 3: 2024 - 2027)</td>
                    <td class="text-end fw-bold">{{ number_format($byBatch['k24']) }}</td>
                    <td class="text-end">{{ $totalAmount > 0 ? round(($byBatch['k24'] / $totalAmount) * 100, 1) : 0 }}%</td>
                </tr>
            </tbody>
        </table>
    </div>

    <div class="col-6">
        <table class="table table-print w-100" style="font-size: 12px;">
            <thead>
                <tr>
                    <th>Khối Ngành Đào Tạo</th>
                    <th style="width: 140px;">Doanh Thu (VNĐ)</th>
                    <th style="width: 80px;">Tỷ Trọng</th>
                </tr>
            </thead>
            <tbody>
                @foreach($byMajor as $mName => $mAmt)
                <tr>
                    <td>🎓 {{ $mName ?: 'Chung' }}</td>
                    <td class="text-end fw-bold">{{ number_format($mAmt) }}</td>
                    <td class="text-end">{{ $totalAmount > 0 ? round(($mAmt / $totalAmount) * 100, 1) : 0 }}%</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<table class="w-100 text-center" style="margin-top: 30px; font-size: 12.5px;">
    <tr>
        <td style="width: 33%; font-weight: bold;">Người lập báo cáo<br><span style="font-weight: normal; font-size: 11px; font-style: italic;">(Ký, ghi rõ họ tên)</span><br><br><br><br><strong>{{ auth()->user()->full_name ?? 'Kế toán viên' }}</strong></td>
        <td style="width: 33%; font-weight: bold;">Kế toán trưởng<br><span style="font-weight: normal; font-size: 11px; font-style: italic;">(Ký, ghi rõ họ tên)</span><br><br><br><br><strong>Nguyễn Thu Trang</strong></td>
        <td style="width: 33%; font-weight: bold;">Ban Giám hiệu duyệt<br><span style="font-weight: normal; font-size: 11px; font-style: italic;">(Ký, đóng dấu)</span><br><br><br><br><strong>Hiệu trưởng</strong></td>
    </tr>
</table>

</body>
</html>
