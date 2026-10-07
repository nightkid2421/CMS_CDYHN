@extends('layouts.admin')
@section('title', 'Báo Cáo Tổng Hợp Công Tác HSSV')
@section('page-title', 'Báo cáo tổng hợp HSSV')

@section('breadcrumb')
    <a href="{{ route('dashboard') }}">Dashboard</a><span class="separator">/</span>
    <a href="{{ route('tchc-hssv.hssv.dashboard') }}">HSSV</a><span class="separator">/</span>
    <span>Báo cáo tổng hợp</span>
@endsection

@section('content')
<div class="page-header d-flex justify-between align-center flex-wrap gap-2 mb-4">
    <div>
        <h1 class="page-title"><i class="fa-solid fa-chart-pie text-primary me-2"></i>Báo Cáo Tổng Hợp Công Tác HSSV (HSSV-13)</h1>
        <p class="page-subtitle">Thống kê đa chiều: Quy mô sinh viên, phân bổ Khóa/Ngành/Lớp, rèn luyện, khen thưởng & kỷ luật</p>
    </div>
    <div class="d-flex gap-2">
        <button onclick="window.print()" class="btn btn-outline-secondary">
            <i class="fa-solid fa-print me-1"></i> In Báo Cáo A4
        </button>
    </div>
</div>

{{-- BỘ LỌC --}}
<div class="card p-3 mb-4 bg-light">
    <form method="GET" action="{{ route('tchc-hssv.hssv.reports.index') }}" class="d-flex gap-3 align-center flex-wrap">
        <div class="d-flex align-center gap-2">
            <label class="fw-bold mb-0 text-nowrap">Lọc theo Khóa đào tạo:</label>
            <select name="batch_id" class="form-select" onchange="this.form.submit()">
                <option value="">— Tất cả các khóa (K24, K25, K26) —</option>
                @foreach($batches as $b)
                <option value="{{ $b->id }}" {{ $selectedBatchId == $b->id ? 'selected' : '' }}>
                    {{ $b->name }} ({{ $b->code }})
                </option>
                @endforeach
            </select>
        </div>
        @if($selectedBatchId)
        <a href="{{ route('tchc-hssv.hssv.reports.index') }}" class="btn btn-sm btn-secondary"><i class="fa-solid fa-xmark me-1"></i> Tất cả</a>
        @endif
    </form>
</div>

{{-- KPI TỔNG QUÁT --}}
<div class="d-flex gap-3 flex-wrap mb-4">
    <div class="card" style="flex:1;min-width:140px;padding:16px;">
        <div style="font-size:12px;color:var(--text-muted);font-weight:600;">Tổng sinh viên</div>
        <div style="font-size:26px;font-weight:800;color:var(--primary);">{{ number_format($stats['total']) }}</div>
    </div>
    <div class="card" style="flex:1;min-width:140px;padding:16px;">
        <div style="font-size:12px;color:var(--text-muted);font-weight:600;">Đang học</div>
        <div style="font-size:26px;font-weight:800;color:#059669;">{{ number_format($stats['dang_hoc']) }}</div>
    </div>
    <div class="card" style="flex:1;min-width:140px;padding:16px;background:#fffbeb;border-color:#fef3c7;">
        <div style="font-size:12px;color:#b45309;font-weight:600;">K26 Chưa phân lớp</div>
        <div style="font-size:26px;font-weight:800;color:#d97706;">{{ number_format($stats['unassigned']) }}</div>
    </div>
    <div class="card" style="flex:1;min-width:140px;padding:16px;">
        <div style="font-size:12px;color:var(--text-muted);font-weight:600;">Lượt Khen thưởng</div>
        <div style="font-size:26px;font-weight:800;color:#2563eb;">{{ $stats['reward_count'] }}</div>
    </div>
    <div class="card" style="flex:1;min-width:140px;padding:16px;">
        <div style="font-size:12px;color:var(--text-muted);font-weight:600;">Kỷ luật hiệu lực</div>
        <div style="font-size:26px;font-weight:800;color:#dc2626;">{{ $stats['active_discipline'] }}</div>
    </div>
</div>

{{-- 1. BẢNG THỐNG KÊ THEO KHÓA & NGÀNH --}}
<div class="row g-3 mb-4">
    <div class="col-lg-6">
        <div class="card h-100 p-3">
            <h3 style="font-size:15px;font-weight:700;margin-bottom:12px;"><i class="fa-solid fa-layer-group text-primary me-2"></i>1. Quy mô theo Khóa đào tạo</h3>
            <div class="table-responsive">
                <table class="table table-bordered table-sm align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Khóa</th>
                            <th class="text-center">Tổng SV</th>
                            <th class="text-center">Đang học</th>
                            <th class="text-center">Bảo lưu</th>
                            <th class="text-center">Chưa phân lớp</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($stats['batch_stats'] as $bStat)
                        <tr>
                            <td class="fw-bold">{{ $bStat['batch']->name }}</td>
                            <td class="text-center fw-bold">{{ $bStat['total'] }}</td>
                            <td class="text-center text-success fw-bold">{{ $bStat['dang_hoc'] }}</td>
                            <td class="text-center text-warning fw-bold">{{ $bStat['bao_luu'] }}</td>
                            <td class="text-center">
                                @if($bStat['unassigned'] > 0)
                                    <span class="badge bg-warning-subtle text-dark">{{ $bStat['unassigned'] }}</span>
                                @else
                                    <span class="text-muted">—</span>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card h-100 p-3">
            <h3 style="font-size:15px;font-weight:700;margin-bottom:12px;"><i class="fa-solid fa-stethoscope text-info me-2"></i>2. Quy mô theo Chuyên ngành</h3>
            <div class="table-responsive">
                <table class="table table-bordered table-sm align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Chuyên ngành</th>
                            <th class="text-center">Số lớp</th>
                            <th class="text-center">Tổng SV</th>
                            <th class="text-center">Đang học</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($stats['major_stats'] as $mStat)
                        <tr>
                            <td class="fw-bold">{{ $mStat['major'] }}</td>
                            <td class="text-center">{{ $mStat['classes'] }}</td>
                            <td class="text-center fw-bold">{{ $mStat['total'] }}</td>
                            <td class="text-center text-primary fw-bold">{{ $mStat['dang_hoc'] }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

{{-- 2. BẢNG CHI TIẾT SĨ SỐ TỪNG LỚP HỌC --}}
<div class="card p-0 mb-4" style="overflow:hidden;">
    <div class="card-header bg-light d-flex justify-between align-center p-3 border-bottom">
        <h3 style="font-size:15px;font-weight:700;margin:0;"><i class="fa-solid fa-list-check text-primary me-2"></i>3. Chi tiết Sĩ số & Giới tính từng Lớp học</h3>
        <span class="text-muted small">Cập nhật thời gian thực</span>
    </div>
    <div class="table-responsive">
        <table class="table table-bordered align-middle mb-0">
            <thead class="table-dark">
                <tr>
                    <th style="width:40px;" class="text-center">STT</th>
                    <th>Mã lớp</th>
                    <th>Tên lớp</th>
                    <th>Khóa</th>
                    <th>GVCN</th>
                    <th class="text-center">Tổng SV</th>
                    <th class="text-center">Đang học</th>
                    <th class="text-center">Nam</th>
                    <th class="text-center">Nữ</th>
                    <th class="text-end">Tỷ lệ Nữ (%)</th>
                </tr>
            </thead>
            <tbody>
                @forelse($stats['class_details'] as $idx => $cl)
                <tr>
                    <td class="text-center text-muted">{{ $idx + 1 }}</td>
                    <td class="font-monospace fw-bold text-primary">{{ $cl->code }}</td>
                    <td class="fw-bold">{{ $cl->name }}</td>
                    <td>{{ $cl->batch?->name }}</td>
                    <td>{{ $cl->homeroomTeacher?->full_name ?? '—' }}</td>
                    <td class="text-center fw-bold">{{ $cl->total_students }}</td>
                    <td class="text-center text-success fw-bold">{{ $cl->dang_hoc_students }}</td>
                    <td class="text-center">{{ $cl->male_students }}</td>
                    <td class="text-center">{{ $cl->female_students }}</td>
                    <td class="text-end fw-bold">
                        @php $femalePct = $cl->dang_hoc_students > 0 ? round(($cl->female_students / $cl->dang_hoc_students) * 100, 1) : 0; @endphp
                        {{ $femalePct }}%
                    </td>
                </tr>
                @empty
                <tr><td colspan="10" class="text-center text-muted py-4">Chưa có dữ liệu lớp học</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- 3. ĐIỂM RÈN LUYỆN & KHEN THƯỞNG KỶ LUẬT --}}
<div class="row g-3">
    <div class="col-lg-6">
        <div class="card p-3 h-100">
            <h3 style="font-size:15px;font-weight:700;margin-bottom:12px;"><i class="fa-solid fa-star text-warning me-2"></i>4. Phân bổ Xếp loại Điểm Rèn Luyện</h3>
            <div class="table-responsive">
                <table class="table table-sm table-bordered align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Xếp loại</th>
                            <th class="text-center">Số lượng SV</th>
                            <th class="text-end">Tỷ lệ</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php 
                            $totalConduct = array_sum($stats['conduct_stats']);
                            $gradeLabels = [
                                'xuat_sac'   => ['Xuất sắc (≥90)', 'text-success fw-bold'],
                                'tot'        => ['Tốt (80 - 89)', 'text-primary fw-bold'],
                                'kha'        => ['Khá (65 - 79)', 'text-info'],
                                'trung_binh' => ['Trung bình (50 - 64)', 'text-warning'],
                                'yeu'        => ['Yếu / Kém (<50)', 'text-danger fw-bold'],
                            ];
                        @endphp
                        @foreach($gradeLabels as $gKey => $gInfo)
                        @php 
                            $cnt = $stats['conduct_stats'][$gKey] ?? 0;
                            $pct = $totalConduct > 0 ? round(($cnt / $totalConduct) * 100, 1) : 0;
                        @endphp
                        <tr>
                            <td class="{{ $gInfo[1] }}">{{ $gInfo[0] }}</td>
                            <td class="text-center fw-bold">{{ $cnt }}</td>
                            <td class="text-end">{{ $pct }}%</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card p-3 h-100">
            <h3 style="font-size:15px;font-weight:700;margin-bottom:12px;"><i class="fa-solid fa-award text-success me-2"></i>5. Khen thưởng & Học bổng</h3>
            <ul class="list-group list-group-flush">
                <li class="list-group-item d-flex justify-between align-center px-0">
                    <span>Tổng số lượt khen thưởng đã ban hành:</span>
                    <strong class="text-primary">{{ $stats['reward_count'] }} quyết định</strong>
                </li>
                <li class="list-group-item d-flex justify-between align-center px-0">
                    <span>Tổng ngân sách học bổng / tiền thưởng đã trao:</span>
                    <strong class="text-success font-monospace" style="font-size:16px;">{{ number_format($stats['reward_total_amount']) }} VNĐ</strong>
                </li>
                <li class="list-group-item d-flex justify-between align-center px-0">
                    <span>Tổng số trường hợp bị xử lý kỷ luật:</span>
                    <strong class="text-danger">{{ $stats['discipline_count'] }} trường hợp</strong>
                </li>
                <li class="list-group-item d-flex justify-between align-center px-0">
                    <span>Số trường hợp đang chịu hiệu lực kỷ luật:</span>
                    <span class="badge bg-danger">{{ $stats['active_discipline'] }} SV</span>
                </li>
            </ul>
        </div>
    </div>
</div>
@endsection
