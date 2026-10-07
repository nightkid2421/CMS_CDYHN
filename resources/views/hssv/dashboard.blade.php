@extends('layouts.admin')
@section('title', 'Dashboard Phòng HSSV')
@section('page-title', 'Tổng quan Công tác Học sinh - Sinh viên')

@section('breadcrumb')
    <a href="{{ route('dashboard') }}">Dashboard</a><span class="separator">/</span>
    <span>Phòng HSSV</span><span class="separator">/</span>
    <span>Tổng quan</span>
@endsection

@section('content')
<div class="page-header d-flex justify-between align-center flex-wrap gap-2 mb-4">
    <div>
        <h1 class="page-title"><i class="fa-solid fa-graduation-cap text-primary me-2"></i>Dashboard Phòng Quản lý HSSV</h1>
        <p class="page-subtitle">Theo dõi quy mô sinh viên, phân bổ K24/K25/K26, rèn luyện, khen thưởng, kỷ luật & hồ sơ nhập học</p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('tchc-hssv.hssv.conduct.class-entry') }}" class="btn btn-outline-primary">
            <i class="fa-solid fa-table-list me-1"></i> Chấm ĐRL theo Lớp
        </a>
        <a href="{{ route('tchc-hssv.hssv.students.create') }}" class="btn btn-primary">
            <i class="fa-solid fa-user-plus me-1"></i> Thêm Sinh viên
        </a>
    </div>
</div>

{{-- 1. KPI CARDS --}}
<div class="d-flex gap-3 flex-wrap mb-4">
    <div class="card" style="flex:1;min-width:160px;padding:18px;border-left:4px solid var(--primary,#007AFF);">
        <div style="font-size:12px;color:var(--text-muted);font-weight:600;text-transform:uppercase;">Tổng quy mô SV</div>
        <div style="font-size:26px;font-weight:800;color:var(--primary);margin-top:4px;">{{ number_format($stats['total']) }}</div>
        <div style="font-size:12px;color:var(--text-muted);margin-top:4px;">Toàn trường các khóa</div>
    </div>
    <div class="card" style="flex:1;min-width:160px;padding:18px;border-left:4px solid #10b981;">
        <div style="font-size:12px;color:var(--text-muted);font-weight:600;text-transform:uppercase;">Đang học</div>
        <div style="font-size:26px;font-weight:800;color:#10b981;margin-top:4px;">{{ number_format($stats['dang_hoc']) }}</div>
        <div style="font-size:12px;color:#10b981;margin-top:4px;"><i class="fa-solid fa-circle-check me-1"></i>Đang theo học</div>
    </div>
    <div class="card" style="flex:1;min-width:180px;padding:18px;border-left:4px solid #f59e0b;background:#fffbeb;">
        <div style="font-size:12px;color:#b45309;font-weight:700;text-transform:uppercase;">K26 Chưa phân lớp</div>
        <div style="font-size:26px;font-weight:800;color:#d97706;margin-top:4px;">{{ number_format($stats['unassigned']) }}</div>
        <a href="{{ route('tchc-hssv.hssv.students.index', ['class_filter' => 'unassigned']) }}" style="font-size:12px;color:#b45309;font-weight:600;text-decoration:none;display:inline-block;margin-top:4px;">
            <i class="fa-solid fa-arrow-right me-1"></i>Xem & Phân lớp
        </a>
    </div>
    <div class="card" style="flex:1;min-width:140px;padding:18px;border-left:4px solid #f97316;">
        <div style="font-size:12px;color:var(--text-muted);font-weight:600;text-transform:uppercase;">Bảo lưu</div>
        <div style="font-size:26px;font-weight:800;color:#f97316;margin-top:4px;">{{ number_format($stats['bao_luu']) }}</div>
        <div style="font-size:12px;color:var(--text-muted);margin-top:4px;">Tạm ngừng học</div>
    </div>
    <div class="card" style="flex:1;min-width:140px;padding:18px;border-left:4px solid #8b5cf6;">
        <div style="font-size:12px;color:var(--text-muted);font-weight:600;text-transform:uppercase;">Tốt nghiệp</div>
        <div style="font-size:26px;font-weight:800;color:#8b5cf6;margin-top:4px;">{{ number_format($stats['tot_nghiep']) }}</div>
        <div style="font-size:12px;color:var(--text-muted);margin-top:4px;">Đã ra trường</div>
    </div>
</div>

{{-- 2. PHÂN BỔ THEO KHÓA & THEO NGÀNH --}}
<div class="row g-3 mb-4">
    {{-- Phân bổ theo Khóa --}}
    <div class="col-lg-6">
        <div class="card h-100 p-3">
            <div class="d-flex justify-between align-center mb-3">
                <h3 style="font-size:15px;font-weight:700;margin:0;"><i class="fa-solid fa-layer-group text-primary me-2"></i>Quy mô Sinh viên theo Khóa</h3>
                <a href="{{ route('tchc-hssv.hssv.batches.index') }}" class="btn btn-sm btn-outline-secondary">Quản lý Khóa</a>
            </div>
            <div class="table-responsive">
                <table class="table table-sm table-bordered align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Khóa đào tạo</th>
                            <th class="text-center">Tổng SV</th>
                            <th class="text-center">Đang học</th>
                            <th class="text-center">Chưa phân lớp</th>
                            <th class="text-end">Tỷ lệ</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($byBatch as $item)
                        <tr>
                            <td class="fw-bold">
                                <span class="badge bg-primary-subtle text-primary me-1">{{ $item['batch']->code }}</span>
                                {{ $item['batch']->name }}
                            </td>
                            <td class="text-center fw-bold">{{ $item['total'] }}</td>
                            <td class="text-center text-success fw-bold">{{ $item['dang_hoc'] }}</td>
                            <td class="text-center">
                                @if($item['unassigned'] > 0)
                                    <span class="badge bg-warning-subtle text-dark fw-bold">{{ $item['unassigned'] }}</span>
                                @else
                                    <span class="text-muted">—</span>
                                @endif
                            </td>
                            <td class="text-end">
                                @php $pct = $stats['total'] > 0 ? round(($item['total'] / $stats['total']) * 100, 1) : 0; @endphp
                                <div class="d-flex align-center justify-end gap-2">
                                    <div class="progress flex-grow-1" style="height:6px;max-width:60px;">
                                        <div class="progress-bar bg-primary" style="width: {{ $pct }}%"></div>
                                    </div>
                                    <span style="font-size:12px;font-weight:600;min-width:35px;">{{ $pct }}%</span>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Phân bổ theo Ngành --}}
    <div class="col-lg-6">
        <div class="card h-100 p-3">
            <div class="d-flex justify-between align-center mb-3">
                <h3 style="font-size:15px;font-weight:700;margin:0;"><i class="fa-solid fa-stethoscope text-info me-2"></i>Quy mô Sinh viên theo Ngành</h3>
                <a href="{{ route('tchc-hssv.hssv.classes.index') }}" class="btn btn-sm btn-outline-secondary">Quản lý Lớp</a>
            </div>
            <div class="table-responsive">
                <table class="table table-sm table-bordered align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Ngành đào tạo</th>
                            <th class="text-center">Số lớp</th>
                            <th class="text-center">SV đang học</th>
                            <th class="text-end">Tỷ lệ</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($byMajor as $m)
                        <tr>
                            <td class="fw-bold">{{ $m['major'] ?? 'Chưa xác định' }}</td>
                            <td class="text-center">{{ $m['classes'] }} lớp</td>
                            <td class="text-center text-primary fw-bold">{{ $m['students'] }}</td>
                            <td class="text-end">
                                @php $mPct = $stats['dang_hoc'] > 0 ? round(($m['students'] / $stats['dang_hoc']) * 100, 1) : 0; @endphp
                                <div class="d-flex align-center justify-end gap-2">
                                    <div class="progress flex-grow-1" style="height:6px;max-width:60px;">
                                        <div class="progress-bar bg-info" style="width: {{ $mPct }}%"></div>
                                    </div>
                                    <span style="font-size:12px;font-weight:600;min-width:35px;">{{ $mPct }}%</span>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="4" class="text-center text-muted py-3">Chưa có dữ liệu lớp học</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

{{-- 3. CẢNH BÁO & VIỆC CẦN LÀM (TODO / ALERTS) --}}
<div class="row g-3 mb-4">
    {{-- Hồ sơ thiếu giấy tờ --}}
    <div class="col-lg-6">
        <div class="card h-100 p-3 border-warning-subtle">
            <div class="d-flex justify-between align-center mb-3">
                <h3 style="font-size:14px;font-weight:700;margin:0;color:#92400e;">
                    <i class="fa-solid fa-folder-open me-2"></i>Cảnh báo: Hồ sơ nhập học chưa hoàn thiện
                </h3>
                <span class="badge bg-warning text-dark">{{ count($studentsWithIncompleteDoc) }} gần nhất</span>
            </div>
            @if(count($studentsWithIncompleteDoc) > 0)
            <div class="table-responsive">
                <table class="table table-sm table-hover mb-0" style="font-size:13px;">
                    <thead>
                        <tr>
                            <th>MSSV</th>
                            <th>Họ tên</th>
                            <th>Lớp</th>
                            <th class="text-end">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($studentsWithIncompleteDoc as $docSt)
                        <tr>
                            <td class="font-monospace text-primary fw-bold">{{ $docSt->student_code }}</td>
                            <td class="fw-semibold">{{ $docSt->full_name }}</td>
                            <td>{{ $docSt->studentClass?->display_name ?? 'K26 Chung' }}</td>
                            <td class="text-end">
                                <a href="{{ route('tchc-hssv.hssv.documents.checklist', $docSt) }}" class="btn btn-xs btn-outline-warning text-dark">
                                    <i class="fa-solid fa-list-check me-1"></i>Checklist
                                </a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @else
            <div class="text-center text-muted py-4">
                <i class="fa-solid fa-circle-check text-success fa-2x mb-2 d-block"></i>
                Hồ sơ sinh viên đã được nộp đầy đủ
            </div>
            @endif
        </div>
    </div>

    {{-- Lớp chưa nhập điểm rèn luyện --}}
    <div class="col-lg-6">
        <div class="card h-100 p-3 border-info-subtle">
            <div class="d-flex justify-between align-center mb-3">
                <h3 style="font-size:14px;font-weight:700;margin:0;color:#0369a1;">
                    <i class="fa-solid fa-clipboard-question me-2"></i>Nhắc nhở: Lớp chưa có Điểm Rèn Luyện
                </h3>
                <a href="{{ route('tchc-hssv.hssv.conduct.class-entry') }}" class="btn btn-xs btn-primary">Chấm ngay</a>
            </div>
            @if($classesWithoutConduct->count() > 0)
            <ul class="list-group list-group-flush" style="font-size:13px;">
                @foreach($classesWithoutConduct as $cNoScore)
                <li class="list-group-item d-flex justify-between align-center px-0 py-2">
                    <div>
                        <span class="fw-bold">{{ $cNoScore->display_name }}</span>
                        <small class="text-muted ms-2">({{ $cNoScore->batch?->name }})</small>
                    </div>
                    <a href="{{ route('tchc-hssv.hssv.conduct.class-entry', ['class_id' => $cNoScore->id]) }}" class="btn btn-xs btn-outline-primary">
                        <i class="fa-solid fa-pen-to-square me-1"></i>Nhập điểm
                    </a>
                </li>
                @endforeach
            </ul>
            @else
            <div class="text-center text-muted py-4">
                <i class="fa-solid fa-circle-check text-success fa-2x mb-2 d-block"></i>
                Tất cả các lớp đã hoàn thành nhập điểm rèn luyện
            </div>
            @endif
        </div>
    </div>
</div>

{{-- 4. KHEN THƯỞNG & KỶ LUẬT GẦN ĐÂY --}}
<div class="row g-3 mb-4">
    {{-- Khen thưởng --}}
    <div class="col-lg-6">
        <div class="card h-100 p-3">
            <div class="d-flex justify-between align-center mb-3">
                <h3 style="font-size:14px;font-weight:700;margin:0;color:#047857;">
                    <i class="fa-solid fa-award me-2"></i>Khen thưởng & Học bổng mới
                </h3>
                <a href="{{ route('tchc-hssv.hssv.rewards.index') }}" class="btn btn-xs btn-outline-success">Xem tất cả</a>
            </div>
            @if(count($recentRewards) > 0)
            <div class="table-responsive">
                <table class="table table-sm table-hover mb-0" style="font-size:13px;">
                    <tbody>
                        @foreach($recentRewards as $rw)
                        <tr>
                            <td>
                                <span class="badge {{ $rw->type_badge_color }}">{{ $rw->type_label }}</span>
                            </td>
                            <td class="fw-bold">{{ $rw->student?->full_name }}</td>
                            <td>{{ $rw->student?->studentClass?->display_name ?? '—' }}</td>
                            <td class="text-end fw-bold text-success">
                                {{ $rw->amount ? number_format($rw->amount) . ' đ' : '—' }}
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @else
            <div class="text-center text-muted py-3">Chưa có quyết định khen thưởng gần đây</div>
            @endif
        </div>
    </div>

    {{-- Kỷ luật --}}
    <div class="col-lg-6">
        <div class="card h-100 p-3">
            <div class="d-flex justify-between align-center mb-3">
                <h3 style="font-size:14px;font-weight:700;margin:0;color:#b91c1c;">
                    <i class="fa-solid fa-triangle-exclamation me-2"></i>Kỷ luật đang hiệu lực
                </h3>
                <a href="{{ route('tchc-hssv.hssv.discipline.index') }}" class="btn btn-xs btn-outline-danger">Xem tất cả</a>
            </div>
            @if(count($activeDisciplines) > 0)
            <div class="table-responsive">
                <table class="table table-sm table-hover mb-0" style="font-size:13px;">
                    <tbody>
                        @foreach($activeDisciplines as $dc)
                        <tr>
                            <td>
                                <span class="badge {{ $dc->type_badge_color }}">{{ $dc->type_label }}</span>
                            </td>
                            <td class="fw-bold">{{ $dc->student?->full_name }}</td>
                            <td>{{ $dc->student?->studentClass?->display_name ?? '—' }}</td>
                            <td class="text-muted" style="font-size:12px;">{{ $dc->reason }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @else
            <div class="text-center text-muted py-3">Không có sinh viên nào đang trong thời hạn kỷ luật</div>
            @endif
        </div>
    </div>
</div>

{{-- 5. PHÍM TẮT THAO TÁC NHANH --}}
<div class="card p-3 bg-light">
    <div class="d-flex align-center justify-between flex-wrap gap-2">
        <div class="fw-bold text-dark"><i class="fa-solid fa-bolt text-warning me-2"></i>Thao tác nhanh Phòng HSSV:</div>
        <div class="d-flex gap-2 flex-wrap">
            <a href="{{ route('tchc-hssv.hssv.students.index') }}" class="btn btn-sm btn-outline-secondary">
                <i class="fa-solid fa-users me-1"></i> Hồ sơ SV
            </a>
            <a href="{{ route('tchc-hssv.hssv.conduct.index') }}" class="btn btn-sm btn-outline-secondary">
                <i class="fa-solid fa-star me-1"></i> Điểm rèn luyện
            </a>
            <a href="{{ route('tchc-hssv.hssv.rewards.create') }}" class="btn btn-sm btn-outline-success">
                <i class="fa-solid fa-gift me-1"></i> Thêm Khen thưởng
            </a>
            <a href="{{ route('tchc-hssv.hssv.discipline.create') }}" class="btn btn-sm btn-outline-danger">
                <i class="fa-solid fa-gavel me-1"></i> Quyết định Kỷ luật
            </a>
            <a href="{{ route('tchc-hssv.hssv.reports.index') }}" class="btn btn-sm btn-outline-info">
                <i class="fa-solid fa-chart-pie me-1"></i> Báo cáo tổng hợp
            </a>
            <a href="{{ route('tchc-hssv.portal.index') }}" target="_blank" class="btn btn-sm btn-outline-dark">
                <i class="fa-solid fa-globe me-1"></i> Cổng SV tra cứu
            </a>
        </div>
    </div>
</div>
@endsection
