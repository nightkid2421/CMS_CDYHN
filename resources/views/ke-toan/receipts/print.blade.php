<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Phiếu thu' }} — {{ $receipt->receipt_number }}</title>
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
        .a4-page {
            position: relative;
            width: 210mm; 
            height: 297mm;
            max-height: 297mm;
            padding: 10mm 15mm 8mm 15mm; 
            margin: 30px auto 30px auto;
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
            border-top: 1px dashed #475569;
            position: relative;
            margin: 2px 0;
        }
        .cut-badge {
            position: absolute;
            background: #fff;
            padding: 0 12px;
            font-size: 8.5pt;
            color: #475569;
            font-style: italic;
        }
        
        .header-table { width: 100%; border-collapse: collapse; margin-bottom: 6px; }
        .school-title { font-weight: bold; font-size: 11pt; text-transform: uppercase; }
        .school-address { font-size: 9.5pt; font-style: italic; margin-top: 2px; }
        .template-code { text-align: right; font-size: 9.5pt; vertical-align: top; }
        .template-code strong { font-size: 10.5pt; }
        .book-no { margin-top: 4px; font-size: 9.5pt; }
        
        .receipt-title { text-align: center; margin: 6px 0 10px 0; }
        .receipt-title h2 { font-size: 16pt; font-weight: bold; text-transform: uppercase; letter-spacing: 0.5px; margin: 0; }
        .receipt-title .sub-title { font-size: 10.5pt; font-weight: bold; font-style: italic; color: #1e3a8a; }
        .receipt-date { font-size: 10pt; font-style: italic; margin-top: 3px; }
        
        .content-body { font-size: 11pt; line-height: 1.6; }
        .dotted-fill { border-bottom: 1px dotted #555; display: inline-block; }
        
        .sign-table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        .sign-table td { text-align: center; vertical-align: top; width: 50%; font-size: 10.5pt; }
        .sign-role { font-weight: bold; font-size: 10.5pt; }
        .sign-sub-role { font-size: 9.5pt; font-style: italic; }
        .sign-space { height: 48px; }
        .sign-name { font-weight: bold; font-size: 10.5pt; }

        .footer-note {
            font-size: 9pt;
            font-style: italic;
            text-decoration: underline;
            margin-top: 2px;
        }

        @media print {
            body { background: #fff !important; }
            .no-print { display: none !important; }
            .a4-page { 
                box-shadow: none !important; 
                margin: 0 !important; 
                width: 210mm !important; 
                height: 297mm !important; 
                max-height: 297mm !important; 
                padding: 10mm 15mm 8mm 15mm !important; 
                overflow: hidden !important;
            }
            @page { size: A4 portrait; margin: 0; }
        }
    </style>
</head>
<body>

@php
    $payDate = $receipt->collected_at ?: now();
    $st = $receipt->student;
    $cl = $receipt->studentClass ?: ($st ? $st->studentClass : null);
    $batch = $cl ? $cl->batch : ($st ? $st->batch : null);
    
    // Địa chỉ 2 cấp: xã, phường / thành phố, tỉnh
    $address = '...................................................................................................';
    if ($st) {
        $address = $st->formatted_address ?: ($st->permanent_address ?: ($st->address ?: '...................................................................................................'));
    }

    // Ngày sinh
    $dob = $st && $st->birth_date ? $st->birth_date->format('d/m/Y') : '..............................';

    // Quyển số / Ngành
    $majorName = $cl ? ($cl->major_name ?: $cl->name) : 'Y Dược';
    $batchCode = $batch ? $batch->code : 'K26';
    $bookNumber = "05/{$batchCode}/{$majorName}";

    // Tiêu đề chứng từ theo yêu cầu 2: Giấy xác nhận chuyển tiền
    $titleDoc = ($receipt->payment_method === 'tien_mat') ? 'PHIẾU THU' : 'GIẤY XÁC NHẬN CHUYỂN TIỀN';

    $amountNum = (float)$receipt->amount;
    $amountWords = \App\Services\VietnameseNumberToWords::convert($amountNum);
@endphp

<div class="container no-print my-3 text-center">
    <div class="d-inline-flex gap-2">
        <button onclick="window.print()" class="btn btn-primary px-4 py-2 fw-bold shadow-sm" style="background:#0284c7; border:none;">
            <i class="fa-solid fa-print me-2"></i> In phiếu (2 liên A4)
        </button>
        <button onclick="toggleDocTitle()" class="btn btn-outline-primary px-3 py-2 bg-white">
            <i class="fa-solid fa-repeat me-1"></i> Đổi tiêu đề: <span id="btnDocTitleText">{{ $titleDoc }}</span>
        </button>
        <a href="{{ route('ke-toan.receipts.index') }}" class="btn btn-outline-secondary px-3 py-2 bg-white">
            <i class="fa-solid fa-arrow-left me-1"></i> Quay lại
        </a>
    </div>
</div>

<div class="a4-page">

    {{-- LIÊN 1: LƯU PHÒNG KẾ HOẠCH TÀI CHÍNH --}}
    <div class="receipt-half">
        <div>
            <table class="header-table">
                <tr>
                    <td style="width: 58%; vertical-align: top;">
                        <div class="school-title">TRƯỜNG CAO ĐẲNG Y HÀ NỘI</div>
                        <div class="school-address">Địa chỉ: Số 456 đường Khương Đình, Phường Khương Đình, Hà Nội</div>
                    </td>
                    <td class="template-code" style="width: 42%; vertical-align: top;">
                        <div><strong>Mẫu số: 01-TT</strong></div>
                        <div style="font-size: 8.5pt;">(Ban hành theo TT số 133/2016/TT-BTC ngày 26/08/2016 của BTC)</div>
                        <div class="book-no">
                            Quyển số: <strong>{{ $bookNumber }}</strong><br>
                            Số: <strong style="color: #0284c7;">{{ $receipt->receipt_number }}</strong>
                        </div>
                    </td>
                </tr>
            </table>

            <div class="receipt-title">
                <h2 class="doc-title-display">{{ $titleDoc }}</h2>
                <div class="receipt-date">Ngày {{ $payDate->format('d') }} tháng {{ $payDate->format('m') }} năm {{ $payDate->format('Y') }}</div>
            </div>

            <div class="content-body">
                <div>
                    Họ và tên: <strong>{{ $receipt->payer_name }}</strong>
                    @if($st && $st->student_code)
                        (MSSV: <strong>{{ $st->student_code }}</strong> - Lớp: <strong>{{ $cl ? $cl->code : '—' }}</strong>)
                    @endif
                    <span style="float: right;">Ngày sinh: <strong>{{ $dob }}</strong></span>
                </div>
                <div style="margin-top: 3px;">
                    Địa chỉ: <strong>{{ $address }}</strong>
                </div>
                <div style="margin-top: 3px;">
                    Nội dung thu: <strong>{{ $receipt->content }}</strong>
                </div>
                <div style="margin-top: 3px;">
                    Số tiền: <strong>{{ number_format($amountNum) }}đ.</strong>
                </div>
                <div style="margin-top: 3px;">
                    Viết bằng chữ: <em>{{ $amountWords }}.</em>
                </div>
                <div style="margin-top: 3px;">
                    Kèm theo: Chứng từ {{ $receipt->payment_method === 'chuyen_khoan' ? 'chuyển tiền qua Ngân hàng' : 'tiền mặt' }}
                    <span style="margin-left: 15px;">Đã nhận đủ số tiền: <em>{{ $amountWords }}.</em></span>
                </div>
            </div>
        </div>

        <div>
            <table class="sign-table">
                <tr>
                    <td>
                        <div class="sign-role">Người thu tiền</div>
                        <div class="sign-sub-role">(Ký, ghi rõ họ tên)</div>
                        <div class="sign-space"></div>
                        <div class="sign-name">{{ $receipt->collector ? ($receipt->collector->full_name ?: $receipt->collector->username) : 'Phòng KHTC' }}</div>
                    </td>
                    <td>
                        <div style="font-style: italic; font-size: 10pt; margin-bottom: 2px;">
                            Ngày {{ $payDate->format('d') }} tháng {{ $payDate->format('m') }} năm {{ $payDate->format('Y') }}
                        </div>
                        <div class="sign-role">Người nộp</div>
                        <div class="sign-sub-role">(Ký, ghi rõ họ tên)</div>
                        <div class="sign-space"></div>
                        <div class="sign-name">{{ $receipt->payer_name }}</div>
                    </td>
                </tr>
            </table>
        </div>
    </div>

    {{-- ĐƯỜNG CẮT NÉT ĐỨT GIỮA 2 LIÊN --}}
    <div class="cut-line">
        <span class="cut-badge">✂ Cắt rời theo đường nét đứt (Liên 1 lưu Phòng KHTC — Liên 2 giao sinh viên)</span>
    </div>

    {{-- LIÊN 2: GIAO CHO NGƯỜI NỘP TIỀN --}}
    <div class="receipt-half">
        <div>
            <table class="header-table">
                <tr>
                    <td style="width: 58%; vertical-align: top;">
                        <div class="school-title">TRƯỜNG CAO ĐẲNG Y HÀ NỘI</div>
                        <div class="school-address">Địa chỉ: Số 456 đường Khương Đình, Phường Khương Đình, Hà Nội</div>
                    </td>
                    <td class="template-code" style="width: 42%; vertical-align: top;">
                        <div><strong>Mẫu số: 01-TT</strong></div>
                        <div style="font-size: 8.5pt;">(Ban hành theo TT số 133/2016/TT-BTC ngày 26/08/2016 của BTC)</div>
                        <div class="book-no">
                            Quyển số: <strong>{{ $bookNumber }}</strong><br>
                            Số: <strong style="color: #0284c7;">{{ $receipt->receipt_number }}</strong>
                        </div>
                    </td>
                </tr>
            </table>

            <div class="receipt-title">
                <h2 class="doc-title-display">{{ $titleDoc }}</h2>
                <div class="receipt-date">Ngày {{ $payDate->format('d') }} tháng {{ $payDate->format('m') }} năm {{ $payDate->format('Y') }}</div>
            </div>

            <div class="content-body">
                <div>
                    Họ và tên: <strong>{{ $receipt->payer_name }}</strong>
                    @if($st && $st->student_code)
                        (MSSV: <strong>{{ $st->student_code }}</strong> - Lớp: <strong>{{ $cl ? $cl->code : '—' }}</strong>)
                    @endif
                    <span style="float: right;">Ngày sinh: <strong>{{ $dob }}</strong></span>
                </div>
                <div style="margin-top: 3px;">
                    Địa chỉ: <strong>{{ $address }}</strong>
                </div>
                <div style="margin-top: 3px;">
                    Nội dung thu: <strong>{{ $receipt->content }}</strong>
                </div>
                <div style="margin-top: 3px;">
                    Số tiền: <strong>{{ number_format($amountNum) }}đ.</strong>
                </div>
                <div style="margin-top: 3px;">
                    Viết bằng chữ: <em>{{ $amountWords }}.</em>
                </div>
                <div style="margin-top: 3px;">
                    Kèm theo: Chứng từ {{ $receipt->payment_method === 'chuyen_khoan' ? 'chuyển tiền qua Ngân hàng' : 'tiền mặt' }}
                    <span style="margin-left: 15px;">Đã nhận đủ số tiền: <em>{{ $amountWords }}.</em></span>
                </div>
            </div>
        </div>

        <div>
            <table class="sign-table">
                <tr>
                    <td>
                        <div class="sign-role">Người thu tiền</div>
                        <div class="sign-sub-role">(Ký, ghi rõ họ tên)</div>
                        <div class="sign-space"></div>
                        <div class="sign-name">{{ $receipt->collector ? ($receipt->collector->full_name ?: $receipt->collector->username) : 'Phòng KHTC' }}</div>
                    </td>
                    <td>
                        <div style="font-style: italic; font-size: 10pt; margin-bottom: 2px;">
                            Ngày {{ $payDate->format('d') }} tháng {{ $payDate->format('m') }} năm {{ $payDate->format('Y') }}
                        </div>
                        <div class="sign-role">Người nộp</div>
                        <div class="sign-sub-role">(Ký, ghi rõ họ tên)</div>
                        <div class="sign-space"></div>
                        <div class="sign-name">{{ $receipt->payer_name }}</div>
                    </td>
                </tr>
            </table>

            <div class="footer-note text-center">
                Lưu ý: Sinh viên giữ phiếu này hết khóa học, xuất trình khi được yêu cầu.
            </div>
        </div>
    </div>

</div>

<script>
    function toggleDocTitle() {
        const titles = document.querySelectorAll('.doc-title-display');
        const current = titles[0].innerText.trim();
        const next = current.includes('PHIẾU THU') ? 'GIẤY XÁC NHẬN CHUYỂN TIỀN' : 'PHIẾU THU';
        titles.forEach(t => t.innerText = next);
        document.getElementById('btnDocTitleText').innerText = next;
    }
</script>

</body>
</html>
