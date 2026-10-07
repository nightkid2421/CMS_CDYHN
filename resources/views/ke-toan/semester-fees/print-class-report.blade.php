<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bảng kê thu học phí — Lớp {{ $studentClass->name }} (Học kỳ {{ $semesterNumber }})</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { 
            font-family: 'Times New Roman', Times, serif; 
            font-size: 11pt; 
            line-height: 1.35; 
            color: #000; 
            background: #f8fafc; 
        }
        .report-page {
            width: 297mm; 
            min-height: 210mm;
            padding: 15mm 15mm 15mm 15mm; 
            margin: 30px auto;
            background: #fff; 
            box-shadow: 0 4px 16px rgba(0,0,0,0.12);
        }
        .header-table { width: 100%; border-collapse: collapse; margin-bottom: 12px; }
        .school-title { font-weight: bold; font-size: 11.5pt; text-transform: uppercase; }
        .school-sub { font-size: 10.5pt; color: #222; }
        .motto-title { font-weight: bold; font-size: 11.5pt; text-transform: uppercase; text-align: center; }
        .motto-sub { font-size: 11pt; font-weight: bold; text-align: center; }
        
        .report-title { text-align: center; margin: 15px 0 10px 0; }
        .report-title h2 { font-size: 15pt; font-weight: bold; text-transform: uppercase; margin: 0; }
        .report-title .sub-title { font-size: 11.5pt; font-style: italic; margin-top: 3px; }
        
        .meta-table { width: 100%; border-collapse: collapse; font-size: 11pt; margin-bottom: 10px; }
        .meta-table td { padding: 2px 0; }
        
        .data-table { width: 100%; border-collapse: collapse; font-size: 10.5pt; margin: 10px 0; }
        .data-table th, .data-table td { border: 1px solid #000; padding: 5px 6px; }
        .data-table th { background-color: #f1f5f9; font-weight: bold; text-align: center; }
        
        .sign-table { width: 100%; border-collapse: collapse; margin-top: 25px; page-break-inside: avoid; }
        .sign-table td { text-align: center; vertical-align: top; width: 33.33%; font-size: 11pt; }
        .sign-role { font-weight: bold; text-transform: uppercase; font-size: 11pt; }
        .sign-sub-role { font-size: 10pt; font-style: italic; }
        .sign-space { height: 60px; }
        .sign-name { font-weight: bold; font-size: 11.5pt; }

        @media print {
            body { background: #fff !important; }
            .no-print { display: none !important; }
            .report-page { 
                box-shadow: none !important; 
                margin: 0 !important; 
                width: 100% !important; 
                padding: 10mm 12mm !important; 
            }
            @page { size: A4 landscape; margin: 8mm; }
        }
    </style>
</head>
<body>

<div class="container no-print my-3 text-center">
    <button onclick="window.print()" class="btn btn-primary px-4 py-2.5 fw-bold shadow" style="background:#0284c7; border:none; font-size: 15px;">
        <i class="fa-solid fa-print me-2"></i> IN BẢNG KÊ THEO DÕI HỌC PHÍ (Ctrl + P)
    </button>
    <a href="{{ route('ke-toan.semester-fees.index', ['class_id' => $studentClass->id, 'semester_number' => $semesterNumber]) }}" class="btn btn-outline-secondary px-3 py-2.5 ms-2 bg-white fw-bold shadow-sm" style="font-size: 14px;">
        <i class="fa-solid fa-arrow-left me-1"></i> Quay lại
    </a>
</div>

<div class="report-page">
    <table class="header-table">
        <tr>
            <td style="width: 45%; vertical-align: top;">
                <div class="school-title">UBND THÀNH PHỐ HÀ NỘI</div>
                <div class="school-title" style="text-decoration: underline;">TRƯỜNG CAO ĐẲNG Y HÀ NỘI</div>
                <div class="school-sub">Số: ..... /BK-TCKT</div>
            </td>
            <td style="width: 55%; vertical-align: top;">
                <div class="motto-title">CỘNG HÒA XÃ HỘI CHỦ NGHĨA VIỆT NAM</div>
                <div class="motto-sub">Độc lập - Tự do - Hạnh phúc</div>
                <div style="text-align: center; font-style: italic; font-size: 10.5pt; margin-top: 3px;">Hà Nội, ngày {{ date('d') }} tháng {{ date('m') }} năm {{ date('Y') }}</div>
            </td>
        </tr>
    </table>

    <div class="report-title">
        <h2>BẢNG KÊ THEO DÕI THU HỌC PHÍ THEO LỚP</h2>
        <div class="sub-title">Áp dụng cho: <strong>HỌC KỲ {{ $semesterNumber }} — NĂM HỌC 2026 - 2027</strong></div>
    </div>

    <table class="meta-table">
        <tr>
            <td style="width: 35%;"><strong>Lớp học:</strong> {{ $studentClass->name }} (Mã lớp: <code>{{ $studentClass->code }}</code>)</td>
            <td style="width: 35%;"><strong>Khóa đào tạo:</strong> {{ $studentClass->batch ? $studentClass->batch->name : 'Khóa K26 (2026 - 2029)' }}</td>
            <td style="width: 30%;"><strong>GVCN:</strong> {{ $studentClass->homeroomTeacher ? $studentClass->homeroomTeacher->full_name : '—' }}</td>
        </tr>
        <tr>
            <td><strong>Tổng số sinh viên:</strong> {{ $debts->count() }} sinh viên</td>
            <td><strong>Đã hoàn thành:</strong> <span class="text-success fw-bold">{{ $debts->where('status', 'da_hoan_thanh')->count() }} SV</span></td>
            <td><strong>Còn nợ:</strong> <span class="text-danger fw-bold">{{ $debts->where('remaining_amount', '>', 0)->count() }} SV</span></td>
        </tr>
    </table>

    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 35px;">STT</th>
                <th style="width: 100px;">Mã SV</th>
                <th>Họ và tên Sinh viên</th>
                <th style="width: 95px;">Số ĐT</th>
                <th style="width: 105px;" class="text-end">Phải nộp (đ)</th>
                <th style="width: 95px;" class="text-end">Miễn giảm (đ)</th>
                <th style="width: 105px;" class="text-end">Đã nộp (đ)</th>
                <th style="width: 105px;" class="text-end">Còn nợ (đ)</th>
                <th style="width: 90px;" class="text-center">Trạng thái</th>
                <th style="width: 110px;" class="text-center">Ký nhận / Ghi chú</th>
            </tr>
        </thead>
        <tbody>
            @forelse($debts as $d)
            @php $st = $d->student; @endphp
            <tr>
                <td class="text-center">{{ $loop->iteration }}</td>
                <td class="text-center fw-bold">{{ $st ? $st->student_code : '—' }}</td>
                <td class="fw-bold">{{ $st ? $st->full_name : '—' }}</td>
                <td class="text-center">{{ $st ? $st->phone : '—' }}</td>
                <td class="text-end">{{ number_format($d->payable_amount) }}</td>
                <td class="text-end text-muted">{{ number_format($d->discount_amount) }}</td>
                <td class="text-end fw-bold">{{ number_format($d->paid_amount) }}</td>
                <td class="text-end fw-bold {{ $d->remaining_amount > 0 ? 'text-danger' : '' }}">{{ number_format($d->remaining_amount) }}</td>
                <td class="text-center" style="font-size: 9.5pt;">
                    @if($d->status === 'da_hoan_thanh')
                        Đã xong
                    @elseif($d->status === 'con_no')
                        Còn nợ
                    @else
                        Chưa nộp
                    @endif
                </td>
                <td class="text-center"></td>
            </tr>
            @empty
            <tr>
                <td colspan="10" class="text-center py-3 text-muted">Chưa có sinh viên nào trong danh sách công nợ lớp này.</td>
            </tr>
            @endforelse
        </tbody>
        <tfoot>
            <tr style="font-weight: bold; background-color: #f1f5f9;">
                <td colspan="4" class="text-center text-uppercase">TỔNG CỘNG:</td>
                <td class="text-end">{{ number_format($totalPayable) }} đ</td>
                <td class="text-end">{{ number_format($debts->sum('discount_amount')) }} đ</td>
                <td class="text-end text-success">{{ number_format($totalPaid) }} đ</td>
                <td class="text-end text-danger">{{ number_format($totalRemaining) }} đ</td>
                <td colspan="2"></td>
            </tr>
        </tfoot>
    </table>

    <table class="sign-table">
        <tr>
            <td>
                <div class="sign-role">NGƯỜI LẬP BIỂU</div>
                <div class="sign-sub-role">(Ký, ghi rõ họ tên)</div>
                <div class="sign-space"></div>
                <div class="sign-name">{{ auth()->user() ? auth()->user()->full_name : 'Cán bộ Kế toán' }}</div>
            </td>
            <td>
                <div class="sign-role">KẾ TOÁN TRƯỞNG</div>
                <div class="sign-sub-role">(Ký, ghi rõ họ tên)</div>
                <div class="sign-space"></div>
                <div class="sign-name">Trần Thị Mai Lan</div>
            </td>
            <td>
                <div class="sign-role">BAN GIÁM HIỆU DUYỆT</div>
                <div class="sign-sub-role">(Ký, đóng dấu)</div>
                <div class="sign-space"></div>
                <div class="sign-name">HIỆU TRƯỞNG</div>
            </td>
        </tr>
    </table>
</div>

</body>
</html>
