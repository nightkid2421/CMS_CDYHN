<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <title>Nhật ký thu tiền ngày {{ date('d/m/Y', strtotime($selectedDate)) }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        @page { size: A4 landscape; margin: 8mm 10mm; }
        body { font-family: "Times New Roman", Times, serif; font-size: 13px; color: #000; background: #fff; }
        .table-print th, .table-print td { border: 1px solid #000; padding: 4px 6px; vertical-align: middle; }
        .table-print th { background-color: #f1f5f9 !important; font-weight: bold; text-align: center; }
        @media print { .no-print { display: none !important; } }
    </style>
</head>
<body class="p-3">

<div class="no-print mb-3 d-flex justify-content-between">
    <div>
        <button onclick="window.print()" class="btn btn-primary fw-bold px-4 py-1.5 shadow-sm" style="background:#0284c7; border:none;">
            <i class="fa-solid fa-print me-1"></i> In Nhật Ký Thu Tiền Ngày (A4)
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
        <div style="font-size: 11px; font-style: italic;">Hà Nội, ngày {{ date('d', strtotime($selectedDate)) }} tháng {{ date('m', strtotime($selectedDate)) }} năm {{ date('Y', strtotime($selectedDate)) }}</div>
    </div>
</div>

<div class="text-center my-3">
    <h4 class="fw-bold text-uppercase mb-1" style="font-size: 18px;">BÁO CÁO NHẬT KÝ THU TIỀN TRONG NGÀY</h4>
    <div style="font-size: 13px; font-style: italic;">
        Ngày: <strong>{{ date('d/m/Y', strtotime($selectedDate)) }}</strong> • Tổng số giao dịch: <strong>{{ $transactions->count() }} lượt</strong>
    </div>
</div>

<div class="row g-2 mb-3" style="font-size: 12.5px;">
    <div class="col-4"><strong>1. Tổng thực thu:</strong> <span class="fw-bold fs-6">{{ number_format($totalAmount) }} đ</span></div>
    <div class="col-4"><strong>2. Chuyển khoản VietQR MB Bank:</strong> <span class="fw-bold">{{ number_format($bankAmount) }} đ</span></div>
    <div class="col-4"><strong>3. Tiền mặt tại quầy:</strong> <span class="fw-bold">{{ number_format($cashAmount) }} đ</span></div>
</div>

<table class="table table-print w-100 mb-4" style="font-size: 12px;">
    <thead>
        <tr>
            <th style="width: 35px;">STT</th>
            <th style="width: 70px;">Giờ</th>
            <th style="width: 110px;">Số Phiếu Thu</th>
            <th style="width: 80px;">MSSV / Mã</th>
            <th style="width: 160px;">Họ và Tên Người Nộp</th>
            <th style="width: 140px;">Lớp Học / Khóa</th>
            <th>Nội Dung Khoản Thu</th>
            <th style="width: 90px;">Hình Thức</th>
            <th style="width: 110px;">Số Tiền (VNĐ)</th>
            <th style="width: 90px;">Người Thu</th>
        </tr>
    </thead>
    <tbody>
        @forelse($transactions as $t)
        <tr>
            <td class="text-center">{{ $loop->iteration }}</td>
            <td class="text-center">{{ Carbon\Carbon::parse($t->payment_date)->format('H:i') }}</td>
            <td class="text-center fw-bold" style="font-family: monospace;">{{ $t->receipt_number }}</td>
            <td class="text-center fw-bold">{{ $t->student_code }}</td>
            <td class="fw-bold">{{ $t->payer_name }}</td>
            <td>{{ $t->class_name }}</td>
            <td>{{ $t->type_label }} @if($t->note) - <em>{{ $t->note }}</em>@endif</td>
            <td class="text-center">{{ $t->payment_method === 'chuyen_khoan' ? 'CK Bank' : 'Tiền mặt' }}</td>
            <td class="text-end fw-bold">{{ number_format($t->amount) }}</td>
            <td class="text-center">{{ $t->collector_name }}</td>
        </tr>
        @empty
        <tr>
            <td colspan="10" class="text-center py-4">Không có giao dịch thu tiền nào trong ngày</td>
        </tr>
        @endforelse
    </tbody>
    <tfoot>
        <tr style="font-weight: bold; background-color: #f8fafc;">
            <td colspan="8" class="text-center text-uppercase">Tổng cộng thực thu trong ngày (VNĐ):</td>
            <td class="text-end text-success" style="font-size: 13.5px;">{{ number_format($totalAmount) }} đ</td>
            <td></td>
        </tr>
    </tfoot>
</table>

<table class="w-100 text-center" style="margin-top: 30px; font-size: 12.5px;">
    <tr>
        <td style="width: 25%; font-weight: bold;">Người lập nhật ký<br><span style="font-weight: normal; font-size: 11px; font-style: italic;">(Ký, ghi rõ họ tên)</span><br><br><br><br><strong>{{ auth()->user()->full_name ?? 'Kế toán viên' }}</strong></td>
        <td style="width: 25%; font-weight: bold;">Thủ quỹ bàn giao<br><span style="font-weight: normal; font-size: 11px; font-style: italic;">(Ký, ghi rõ họ tên)</span><br><br><br><br><strong>Phạm Thị Lan</strong></td>
        <td style="width: 25%; font-weight: bold;">Kế toán trưởng<br><span style="font-weight: normal; font-size: 11px; font-style: italic;">(Ký, ghi rõ họ tên)</span><br><br><br><br><strong>Nguyễn Thu Trang</strong></td>
        <td style="width: 25%; font-weight: bold;">Ban Giám hiệu duyệt<br><span style="font-weight: normal; font-size: 11px; font-style: italic;">(Ký, đóng dấu)</span><br><br><br><br><strong>Hiệu trưởng</strong></td>
    </tr>
</table>

</body>
</html>
