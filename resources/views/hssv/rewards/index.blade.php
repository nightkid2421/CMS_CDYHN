@extends('layouts.admin')
@section('title', 'Khen thưởng & Học bổng Sinh viên')
@section('page-title', 'Khen thưởng & Học bổng')

@section('breadcrumb')
    <a href="{{ route('dashboard') }}">Dashboard</a><span class="separator">/</span>
    <a href="{{ route('tchc-hssv.hssv.dashboard') }}">HSSV</a><span class="separator">/</span>
    <span>Khen thưởng</span>
@endsection

@section('content')
<div class="page-header d-flex justify-between align-center flex-wrap gap-2 mb-4">
    <div>
        <h1 class="page-title"><i class="fa-solid fa-award text-success me-2"></i>Khen thưởng & Học bổng Sinh viên (HSSV-09)</h1>
        <p class="page-subtitle">Quản lý học bổng khuyến học, thành tích xuất sắc, chiến sĩ thi đua và các hình thức khen thưởng</p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('tchc-hssv.hssv.rewards.create') }}" class="btn btn-success">
            <i class="fa-solid fa-plus me-1"></i> Thêm Quyết định Khen thưởng
        </a>
    </div>
</div>

{{-- KPI cards --}}
<div class="d-flex gap-3 flex-wrap mb-4">
    <div class="card" style="flex:1;min-width:140px;padding:16px;">
        <div style="font-size:12px;color:var(--text-muted);font-weight:600;">Tổng lượt khen thưởng</div>
        <div style="font-size:24px;font-weight:700;color:var(--text-main);">{{ $stats['total'] }}</div>
    </div>
    <div class="card" style="flex:1;min-width:140px;padding:16px;background:#ecfdf5;border-color:#a7f3d0;">
        <div style="font-size:12px;color:#065f46;font-weight:600;">Học bổng khuyến học</div>
        <div style="font-size:24px;font-weight:700;color:#059669;">{{ $stats['hoc_bong'] }}</div>
    </div>
    <div class="card" style="flex:1;min-width:140px;padding:16px;">
        <div style="font-size:12px;color:var(--text-muted);font-weight:600;">Thành tích xuất sắc</div>
        <div style="font-size:24px;font-weight:700;color:var(--primary);">{{ $stats['thanh_tich'] }}</div>
    </div>
    <div class="card" style="flex:1;min-width:160px;padding:16px;">
        <div style="font-size:12px;color:var(--text-muted);font-weight:600;">Tổng giá trị tiền thưởng</div>
        <div style="font-size:24px;font-weight:700;color:#059669;">{{ number_format($stats['total_amount']) }} đ</div>
    </div>
</div>

{{-- Bộ lọc --}}
<div class="card p-3 mb-4">
    <form method="GET" action="{{ route('tchc-hssv.hssv.rewards.index') }}" class="d-flex gap-3 align-center flex-wrap">
        <input type="text" name="search" class="form-input" style="max-width:220px;" placeholder="🔍 Tìm SV, MSSV..." value="{{ request('search') }}">

        <select name="type" class="form-select" style="max-width:200px;" onchange="this.form.submit()">
            <option value="">— Tất cả Hình thức —</option>
            @foreach(\App\Models\Reward::TYPES as $k => $label)
            <option value="{{ $k }}" {{ request('type') == $k ? 'selected' : '' }}>{{ $label }}</option>
            @endforeach
        </select>

        <select name="batch_id" class="form-select" style="max-width:160px;" onchange="this.form.submit()">
            <option value="">— Tất cả Khóa —</option>
            @foreach($batches as $b)
            <option value="{{ $b->id }}" {{ request('batch_id') == $b->id ? 'selected' : '' }}>{{ $b->name }}</option>
            @endforeach
        </select>

        <input type="text" name="academic_year" class="form-input" style="max-width:160px;" placeholder="Năm học (2026-2027)" value="{{ request('academic_year') }}">

        <button type="submit" class="btn btn-primary btn-sm"><i class="fa-solid fa-filter me-1"></i> Lọc</button>

        @if(request()->hasAny(['search', 'type', 'batch_id', 'academic_year']))
        <a href="{{ route('tchc-hssv.hssv.rewards.index') }}" class="btn btn-secondary btn-sm"><i class="fa-solid fa-xmark me-1"></i> Xóa lọc</a>
        @endif
    </form>
</div>

{{-- Bảng dữ liệu --}}
<div class="card p-0" style="overflow:hidden;">
    <div class="table-responsive">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Số QĐ</th>
                    <th>Sinh viên</th>
                    <th>Lớp / Khóa</th>
                    <th>Hình thức khen thưởng</th>
                    <th>Năm học / HK</th>
                    <th class="text-end">Tiền thưởng / Học bổng</th>
                    <th>Ngày QĐ</th>
                    <th style="text-align:right;">Thao tác</th>
                </tr>
            </thead>
            <tbody>
                @forelse($rewards as $rw)
                <tr>
                    <td class="font-monospace fw-bold text-muted">{{ $rw->decision_number ?? 'Chưa có số' }}</td>
                    <td>
                        <a href="{{ route('tchc-hssv.hssv.students.show', $rw->student) }}" class="fw-bold text-decoration-none text-dark">
                            {{ $rw->student?->full_name }}
                        </a>
                        <div class="small font-monospace text-primary">{{ $rw->student?->student_code }}</div>
                    </td>
                    <td>
                        <div>{{ $rw->student?->studentClass?->display_name ?? '—' }}</div>
                        <small class="text-muted">{{ $rw->student?->batch?->name }}</small>
                    </td>
                    <td>
                        <span class="badge {{ $rw->type_badge_color }}">{{ $rw->type_label }}</span>
                        @if($rw->content)
                            <small class="d-block text-muted text-truncate mt-1" style="max-width:200px;" title="{{ $rw->content }}">{{ $rw->content }}</small>
                        @endif
                    </td>
                    <td>
                        <div>{{ $rw->academic_year ?? '—' }}</div>
                        <small class="text-muted">{{ $rw->semester ?? '' }}</small>
                    </td>
                    <td class="text-end fw-bold text-success font-monospace">
                        {{ $rw->amount ? number_format($rw->amount) . ' đ' : '—' }}
                    </td>
                    <td style="font-size:12px;">{{ $rw->decision_date?->format('d/m/Y') ?? '—' }}</td>
                    <td style="text-align:right;">
                        <div class="d-flex gap-1 justify-end">
                            <a href="{{ route('tchc-hssv.hssv.rewards.edit', $rw) }}" class="btn btn-sm btn-primary" title="Chỉnh sửa">
                                <i class="fa-solid fa-pen"></i>
                            </a>
                            <form action="{{ route('tchc-hssv.hssv.rewards.destroy', $rw) }}" method="POST" onsubmit="return confirm('Bạn có chắc muốn xóa khen thưởng này?')">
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
                    <td colspan="8" class="empty-state py-5">
                        <div class="empty-icon"><i class="fa-solid fa-award fa-2x text-muted"></i></div>
                        <div class="empty-text mt-2">Chưa có quyết định khen thưởng nào</div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($rewards->hasPages())
    <div style="padding:12px 16px;border-top:1px solid var(--glass-border,#e5e7eb);">
        {{ $rewards->links('pagination::bootstrap-5') }}
    </div>
    @endif
</div>
@endsection
