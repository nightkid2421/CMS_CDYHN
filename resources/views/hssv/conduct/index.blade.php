@extends('layouts.admin')
@section('title', 'Điểm Rèn Luyện Sinh Viên')
@section('page-title', 'Điểm rèn luyện')

@section('breadcrumb')
    <a href="{{ route('dashboard') }}">Dashboard</a><span class="separator">/</span>
    <a href="{{ route('tchc-hssv.hssv.dashboard') }}">HSSV</a><span class="separator">/</span>
    <span>Điểm rèn luyện</span>
@endsection

@section('content')
<div class="page-header d-flex justify-between align-center flex-wrap gap-2 mb-4">
    <div>
        <h1 class="page-title"><i class="fa-solid fa-star text-warning me-2"></i>Đánh giá Điểm Rèn Luyện (HSSV-06)</h1>
        <p class="page-subtitle">Theo dõi và chấm điểm rèn luyện sinh viên theo học kỳ & xếp loại tự động (Xuất sắc, Tốt, Khá, TB, Yếu)</p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('tchc-hssv.hssv.conduct.class-entry') }}" class="btn btn-primary">
            <i class="fa-solid fa-table me-1"></i> Chấm theo Lớp (Excel Mode)
        </a>
        <a href="{{ route('tchc-hssv.hssv.conduct.create') }}" class="btn btn-outline-primary">
            <i class="fa-solid fa-plus me-1"></i> Nhập từng cá nhân
        </a>
    </div>
</div>

{{-- KPI cards --}}
<div class="d-flex gap-3 flex-wrap mb-4">
    <div class="card" style="flex:1;min-width:130px;padding:16px;">
        <div style="font-size:12px;color:var(--text-muted);font-weight:600;">Tổng lượt đánh giá</div>
        <div style="font-size:24px;font-weight:700;color:var(--text-main);">{{ $stats['total'] }}</div>
    </div>
    <div class="card" style="flex:1;min-width:130px;padding:16px;background:#ecfdf5;border-color:#a7f3d0;">
        <div style="font-size:12px;color:#065f46;font-weight:600;">Xuất sắc (≥90)</div>
        <div style="font-size:24px;font-weight:700;color:#059669;">{{ $stats['xuat_sac'] }}</div>
    </div>
    <div class="card" style="flex:1;min-width:130px;padding:16px;background:#eff6ff;border-color:#bfdbfe;">
        <div style="font-size:12px;color:#1e40af;font-weight:600;">Tốt (80 - 89)</div>
        <div style="font-size:24px;font-weight:700;color:#2563eb;">{{ $stats['tot'] }}</div>
    </div>
    <div class="card" style="flex:1;min-width:130px;padding:16px;">
        <div style="font-size:12px;color:var(--text-muted);font-weight:600;">Khá (65 - 79)</div>
        <div style="font-size:24px;font-weight:700;color:#0284c7;">{{ $stats['kha'] }}</div>
    </div>
    <div class="card" style="flex:1;min-width:130px;padding:16px;">
        <div style="font-size:12px;color:var(--text-muted);font-weight:600;">Trung bình (50 - 64)</div>
        <div style="font-size:24px;font-weight:700;color:#d97706;">{{ $stats['tb'] }}</div>
    </div>
    <div class="card" style="flex:1;min-width:130px;padding:16px;background:#fef2f2;border-color:#fecaca;">
        <div style="font-size:12px;color:#991b1b;font-weight:600;">Yếu / Kém (<50)</div>
        <div style="font-size:24px;font-weight:700;color:#dc2626;">{{ $stats['yeu'] }}</div>
    </div>
</div>

{{-- Bộ lọc --}}
<div class="card p-3 mb-4">
    <form method="GET" action="{{ route('tchc-hssv.hssv.conduct.index') }}" class="d-flex gap-3 align-center flex-wrap">
        <input type="text" name="search" class="form-input" style="max-width:200px;" placeholder="🔍 Tìm SV, MSSV..." value="{{ request('search') }}">

        <select name="batch_id" class="form-select" style="max-width:160px;" onchange="this.form.submit()">
            <option value="">— Tất cả Khóa —</option>
            @foreach($batches as $b)
            <option value="{{ $b->id }}" {{ request('batch_id') == $b->id ? 'selected' : '' }}>{{ $b->name }}</option>
            @endforeach
        </select>

        <select name="class_id" class="form-select" style="max-width:220px;" onchange="this.form.submit()">
            <option value="">— Tất cả Lớp học —</option>
            @foreach($classes as $c)
            <option value="{{ $c->id }}" {{ request('class_id') == $c->id ? 'selected' : '' }}>{{ $c->display_name }}</option>
            @endforeach
        </select>

        <select name="grade" class="form-select" style="max-width:160px;" onchange="this.form.submit()">
            <option value="">— Xếp loại —</option>
            <option value="xuat_sac" {{ request('grade') == 'xuat_sac' ? 'selected' : '' }}>Xuất sắc</option>
            <option value="tot" {{ request('grade') == 'tot' ? 'selected' : '' }}>Tốt</option>
            <option value="kha" {{ request('grade') == 'kha' ? 'selected' : '' }}>Khá</option>
            <option value="trung_binh" {{ request('grade') == 'trung_binh' ? 'selected' : '' }}>Trung bình</option>
            <option value="yeu" {{ request('grade') == 'yeu' ? 'selected' : '' }}>Yếu</option>
            <option value="kem" {{ request('grade') == 'kem' ? 'selected' : '' }}>Kém</option>
        </select>

        <button type="submit" class="btn btn-primary btn-sm"><i class="fa-solid fa-filter me-1"></i> Lọc</button>

        @if(request()->hasAny(['search', 'batch_id', 'class_id', 'grade']))
        <a href="{{ route('tchc-hssv.hssv.conduct.index') }}" class="btn btn-secondary btn-sm"><i class="fa-solid fa-xmark me-1"></i> Xóa lọc</a>
        @endif
    </form>
</div>

{{-- Bảng dữ liệu --}}
<div class="card p-0" style="overflow:hidden;">
    <div class="table-responsive">
        <table class="data-table">
            <thead>
                <tr>
                    <th>MSSV</th>
                    <th>Họ và tên</th>
                    <th>Lớp học</th>
                    <th>Khóa</th>
                    <th class="text-center">Điểm ĐRL</th>
                    <th class="text-center">Xếp loại</th>
                    <th>Ghi chú</th>
                    <th>Người chấm</th>
                    <th style="text-align:right;">Thao tác</th>
                </tr>
            </thead>
            <tbody>
                @forelse($scores as $sc)
                <tr>
                    <td class="font-monospace fw-bold text-primary">{{ $sc->student?->student_code }}</td>
                    <td>
                        <a href="{{ route('tchc-hssv.hssv.students.show', $sc->student) }}" class="fw-bold text-decoration-none text-dark">
                            {{ $sc->student?->full_name }}
                        </a>
                    </td>
                    <td>{{ $sc->student?->studentClass?->display_name ?? 'K26 Chưa phân lớp' }}</td>
                    <td>{{ $sc->student?->batch?->name }}</td>
                    <td class="text-center">
                        <span style="font-size:16px;font-weight:800;color:{{ $sc->score >= 80 ? '#059669' : ($sc->score >= 65 ? '#0284c7' : ($sc->score >= 50 ? '#d97706' : '#dc2626')) }};">
                            {{ $sc->score }}
                        </span>
                    </td>
                    <td class="text-center">
                        @php
                            $badgeClass = match($sc->grade) {
                                'xuat_sac' => 'bg-success text-white',
                                'tot'      => 'bg-success-subtle text-success border border-success-subtle',
                                'kha'      => 'bg-info-subtle text-info border border-info-subtle',
                                'trung_binh'=> 'bg-warning-subtle text-dark border border-warning-subtle',
                                default    => 'bg-danger-subtle text-danger border border-danger-subtle',
                            };
                        @endphp
                        <span class="badge {{ $badgeClass }} px-2 py-1">{{ $sc->grade_label }}</span>
                    </td>
                    <td class="text-muted" style="font-size:13px;max-width:200px;">{{ $sc->note ?? '—' }}</td>
                    <td class="small text-muted">{{ $sc->evaluator?->name ?? 'Hệ thống' }}</td>
                    <td style="text-align:right;">
                        <div class="d-flex gap-1 justify-end">
                            <a href="{{ route('tchc-hssv.hssv.conduct.edit', $sc) }}" class="btn btn-sm btn-primary" title="Sửa điểm">
                                <i class="fa-solid fa-pen"></i>
                            </a>
                            <form action="{{ route('tchc-hssv.hssv.conduct.destroy', $sc) }}" method="POST" onsubmit="return confirm('Bạn có chắc muốn xóa điểm này?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger" title="Xóa">
                                    <i class="fa-solid fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="9" class="empty-state py-5">
                        <div class="empty-icon"><i class="fa-solid fa-star fa-2x text-muted"></i></div>
                        <div class="empty-text mt-2">Chưa có dữ liệu điểm rèn luyện nào</div>
                        <div class="mt-3">
                            <a href="{{ route('tchc-hssv.hssv.conduct.class-entry') }}" class="btn btn-primary btn-sm">
                                <i class="fa-solid fa-table me-1"></i> Chấm điểm theo Lớp ngay
                            </a>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($scores->hasPages())
    <div style="padding:12px 16px;border-top:1px solid var(--glass-border,#e5e7eb);">
        {{ $scores->links('pagination::bootstrap-5') }}
    </div>
    @endif
</div>
@endsection
