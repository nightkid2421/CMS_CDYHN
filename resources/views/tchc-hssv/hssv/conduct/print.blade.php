<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Bảng Điểm Rèn Luyện — {{ $studentClass->name }}</title>
    <style>
        @page {
            size: A4 landscape;
            margin: 15mm 15mm 15mm 15mm;
        }
        body {
            font-family: 'Times New Roman', Times, serif;
            font-size: 13px;
            color: #000;
            line-height: 1.4;
            background: #fff;
            margin: 0;
            padding: 20px;
        }
        .header-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
        }
        .header-table td {
            vertical-align: top;
        }
        .school-name {
            font-size: 13px;
            font-weight: bold;
            text-transform: uppercase;
            text-align: center;
        }
        .sub-name {
            font-size: 12px;
            text-align: center;
            font-weight: normal;
        }
        .doc-title {
            font-size: 18px;
            font-weight: bold;
            text-transform: uppercase;
            text-align: center;
            margin: 15px 0 5px 0;
        }
        .doc-subtitle {
            font-size: 13px;
            font-style: italic;
            text-align: center;
            margin-bottom: 15px;
        }
        .info-bar {
            margin-bottom: 15px;
            font-size: 13px;
        }
        .data-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
        }
        .data-table th, .data-table td {
            border: 1px solid #000;
            padding: 6px 8px;
            font-size: 12px;
        }
        .data-table th {
            background-color: #f2f2f2;
            text-align: center;
            font-weight: bold;
        }
        .text-center { text-align: center; }
        .text-end { text-align: right; }
        .fw-bold { font-weight: bold; }
        
        .summary-box {
            margin: 15px 0;
            font-size: 12px;
        }
        
        .signature-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 25px;
            page-break-inside: avoid;
        }
        .signature-table td {
            text-align: center;
            vertical-align: top;
            width: 25%;
            font-size: 13px;
        }
        .signature-title {
            font-weight: bold;
            text-transform: uppercase;
            margin-bottom: 60px;
        }
        
        @media print {
            .no-print { display: none !important; }
            body { padding: 0; }
        }
    </style>
</head>
<body>

<div class="no-print" style="position:fixed;top:10px;right:10px;z-index:9999;background:#333;padding:8px 12px;border-radius:4px;">
    <button onclick="window.print()" style="background:#007aff;color:#fff;border:none;padding:6px 16px;border-radius:4px;cursor:pointer;font-weight:bold;">
        🖨️ In Bảng Điểm (A4 Ngang)
    </button>
    <button onclick="window.close()" style="background:#666;color:#fff;border:none;padding:6px 12px;border-radius:4px;cursor:pointer;margin-left:8px;">
        Đóng
    </button>
</div>

<table class="header-table">
    <tr>
        <td style="width:45%;text-align:center;">
            <div class="school-name">BỘ LAO ĐỘNG - THƯƠNG BINH VÀ XÃ HỘI</div>
            <div class="school-name" style="font-size:14px;margin-top:2px;">TRƯỜNG CAO ĐẲNG Y DƯỢC HÀ NỘI</div>
            <div class="sub-name"><strong>PHÒNG QUẢN LÝ HỌC SINH - SINH VIÊN</strong></div>
            <div style="font-size:11px;margin-top:2px;">Số: ....../BTH-HSSV</div>
        </td>
        <td style="width:55%;text-align:center;">
            <div class="school-name">CỘNG HÒA XÃ HỘI CHỦ NGHĨA VIỆT NAM</div>
            <div class="sub-name" style="font-weight:bold;">Độc lập - Tự do - Hạnh phúc</div>
            <div style="border-bottom:1px solid #000;width:160px;margin:3px auto 5px auto;"></div>
            <div class="sub-name" style="font-style:italic;">Hà Nội, ngày {{ date('d') }} tháng {{ date('m') }} năm {{ date('Y') }}</div>
        </td>
    </tr>
</table>

<div class="doc-title">BẢNG TỔNG HỢP ĐIỂM RÈN LUYỆN SINH VIÊN</div>
<div class="doc-subtitle">
    {{ $semesterObj ? $semesterObj->display_name : 'Học kỳ 1 — Năm học 2026 - 2027' }}
</div>

<div class="info-bar">
    <table style="width:100%;border:none;">
        <tr>
            <td style="width:40%;"><strong>Lớp:</strong> {{ $studentClass->name }} ({{ $studentClass->code }})</td>
            <td style="width:30%;"><strong>Khóa:</strong> {{ $studentClass->batch?->name }}</td>
            <td style="width:30%;"><strong>Chuyên ngành:</strong> {{ $studentClass->major_name }}</td>
        </tr>
        <tr>
            <td><strong>GVCN:</strong> {{ $studentClass->homeroomTeacher?->full_name ?? '..................................' }}</td>
            <td><strong>Sĩ số:</strong> {{ count($students) }} sinh viên</td>
            <td><strong>Khoa chuyên môn:</strong> {{ $studentClass->organization?->name ?? 'Khoa Y Dược' }}</td>
        </tr>
    </table>
</div>

<table class="data-table">
    <thead>
        <tr>
            <th style="width:35px;">STT</th>
            <th style="width:90px;">Mã SV</th>
            <th style="width:180px;">Họ và tên</th>
            <th style="width:75px;">Ngày sinh</th>
            <th style="width:55px;">Giới tính</th>
            <th style="width:65px;">Điểm ĐRL</th>
            <th style="width:85px;">Xếp loại</th>
            <th>Ghi chú / Đề xuất khen thưởng - kỷ luật</th>
            <th style="width:90px;">Ký xác nhận</th>
        </tr>
    </thead>
    <tbody>
        @php
            $statXuatSac = 0;
            $statTot = 0;
            $statKha = 0;
            $statTB = 0;
            $statYeu = 0;
        @endphp
        @forelse($students as $idx => $st)
        @php
            $scoreObj = $st->conductScores->first();
            $sc = $scoreObj?->score;
            $gr = $scoreObj?->grade_label ?? '—';
            if ($scoreObj) {
                if ($scoreObj->grade === 'xuat_sac') $statXuatSac++;
                elseif ($scoreObj->grade === 'tot') $statTot++;
                elseif ($scoreObj->grade === 'kha') $statKha++;
                elseif ($scoreObj->grade === 'trung_binh') $statTB++;
                else $statYeu++;
            }
        @endphp
        <tr>
            <td class="text-center">{{ $idx + 1 }}</td>
            <td class="text-center fw-bold">{{ $st->student_code }}</td>
            <td><strong>{{ $st->full_name }}</strong></td>
            <td class="text-center">{{ $st->birth_date?->format('d/m/Y') ?? '—' }}</td>
            <td class="text-center">{{ $st->gender_label }}</td>
            <td class="text-center fw-bold">{{ $sc ?? '—' }}</td>
            <td class="text-center fw-bold">{{ $gr }}</td>
            <td>{{ $scoreObj?->note ?? '' }}</td>
            <td></td>
        </tr>
        @empty
        <tr>
            <td colspan="9" class="text-center">Lớp chưa có sinh viên</td>
        </tr>
        @endforelse
    </tbody>
</table>

@php $totalRated = count($students); @endphp
<div class="summary-box">
    <strong>* Tổng hợp kết quả xếp loại:</strong>
    Sĩ số: <strong>{{ $totalRated }}</strong> SV | 
    Xuất sắc: <strong>{{ $statXuatSac }}</strong> SV ({{ $totalRated > 0 ? round(($statXuatSac/$totalRated)*100, 1) : 0 }}%) | 
    Tốt: <strong>{{ $statTot }}</strong> SV ({{ $totalRated > 0 ? round(($statTot/$totalRated)*100, 1) : 0 }}%) | 
    Khá: <strong>{{ $statKha }}</strong> SV ({{ $totalRated > 0 ? round(($statKha/$totalRated)*100, 1) : 0 }}%) | 
    Trung bình: <strong>{{ $statTB }}</strong> SV ({{ $totalRated > 0 ? round(($statTB/$totalRated)*100, 1) : 0 }}%) | 
    Yếu/Kém: <strong>{{ $statYeu }}</strong> SV ({{ $totalRated > 0 ? round(($statYeu/$totalRated)*100, 1) : 0 }}%)
</div>

<table class="signature-table">
    <tr>
        <td>
            <div class="signature-title">NGƯỜI LẬP BẢNG</div>
            <div style="font-style:italic;">(Ký và ghi rõ họ tên)</div>
        </td>
        <td>
            <div class="signature-title">GIÁO VIÊN CHỦ NHIỆM</div>
            <div style="font-style:italic;">(Ký và ghi rõ họ tên)</div>
        </td>
        <td>
            <div class="signature-title">TRƯỞNG PHÒNG HSSV</div>
            <div style="font-style:italic;">(Ký và ghi rõ họ tên)</div>
        </td>
        <td>
            <div class="signature-title">BAN GIÁM HIỆU DUYỆT</div>
            <div style="font-style:italic;">(Ký, đóng dấu)</div>
        </td>
    </tr>
</table>

</body>
</html>
