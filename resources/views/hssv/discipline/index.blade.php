@extends('layouts.admin')
@section('title', 'Quản lý Kỷ luật Sinh viên')
@section('page-title', 'Kỷ luật sinh viên')

@section('breadcrumb')
    <a href="{{ route('dashboard') }}">Dashboard</a><span class="separator">/</span>
    <a href="{{ route('tchc-hssv.hssv.dashboard') }}">HSSV</a><span class="separator">/</span>
    <span>Kỷ luật sinh viên</span>
@endsection

@section('content')
<div class="page-header d-flex justify-between align-center flex-wrap gap-2 mb-4">
    <div>
        <h1 class="page-title"><i class="fa-solid fa-gavel text-danger me-2"></i>Kỷ luật sinh viên (HSSV-08)</h1>
        <p class="page-subtitle">Theo dõi các mức xử lý vi phạm: Cảnh báo học vụ, Khiển trách, Cảnh cáo, Đình chỉ & Xóa tên</p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('tchc-hssv.hssv.discipline.create') }}" class="btn btn-danger">
            <i class="fa-solid fa-plus me-1"></i> Thêm Quyết định Kỷ luật
        </a>
    </div>
</div>

{{-- KPI cards --}}
<div class="d-flex gap-3 flex-wrap mb-4">
    <div class="card" style="flex:1;min-width:140px;padding:16px;">
        <div style="font-size:12px;color:var(--text-muted);font-weight:600;">Tổng quyết định</div>
        <div style="font-size:24px;font-weight:700;color:var(--text-main);">{{ $stats['total'] }}</div>
    </div>
    <div class="card" style="flex:1;min-width:140px;padding:16px;background:#fef2f2;border-color:#fecaca;">
        <div style="font-size:12px;color:#991b1b;font-weight:600;">Đang hiệu lực</div>
        <div style="font-size:24px;font-weight:700;color:#dc2626;">{{ $stats['hieu_luc'] }}</div>
    </div>
    <div class="card" style="flex:1;min-width:140px;padding:16px;">
        <div style="font-size:12px;color:var(--text-muted);font-weight:600;">Cảnh báo học vụ</div>
        <div style="font-size:24px;font-weight:700;color:#f59e0b;">{{ $stats['canh_bao'] }}</div>
    </div>
    <div class="card" style="flex:1;min-width:140px;padding:16px;">
        <div style="font-size:12px;color:var(--text-muted);font-weight:600;">Đình chỉ học tập</div>
        <div style="font-size:24px;font-weight:700;color:#7f1d1d;">{{ $stats['dinh_chi'] }}</div>
    </div>
</div>

{{-- Bộ lọc --}}
<div class="card p-3 mb-4">
    <form method="GET" action="{{ route('tchc-hssv.hssv.discipline.index') }}" class="d-flex gap-3 align-center flex-wrap">
        <input type="text" name="search" class="form-input" style="max-width:220px;" placeholder="🔍 Tìm SV, MSSV..." value="{{ request('search') }}">

        <select name="type" class="form-select" style="max-width:180px;" onchange="this.form.submit()">
            <option value="">— Tất cả Mức kỷ luật —</option>
            @foreach(\App\Models\DisciplineRecord::TYPES as $k => $label)
            <option value="{{ $k }}" {{ request('type') == $k ? 'selected' : '' }}>{{ $label }}</option>
            @endforeach
        </select>

        <select name="batch_id" class="form-select" style="max-width:160px;" onchange="this.form.submit()">
            <option value="">— Tất cả Khóa —</option>
            @foreach($batches as $b)
            <option value="{{ $b->id }}" {{ request('batch_id') == $b->id ? 'selected' : '' }}>{{ $b->name }}</option>
            @endforeach
        </select>

        <select name="status" class="form-select" style="max-width:160px;" onchange="this.form.submit()">
            <option value="">— Trạng thái —</option>
            <option value="hieu_luc" {{ request('status') == 'hieu_luc' ? 'selected' : '' }}>Hiệu lực</option>
            <option value="het_hieu_luc" {{ request('status') == 'het_hieu_luc' ? 'selected' : '' }}>Hết hiệu lực</option>
            <option value="huy" {{ request('status') == 'huy' ? 'selected' : '' }}>Đã hủy</option>
        </select>

        <button type="submit" class="btn btn-primary btn-sm"><i class="fa-solid fa-filter me-1"></i> Lọc</button>

        @if(request()->hasAny(['search', 'type', 'batch_id', 'status']))
        <a href="{{ route('tchc-hssv.hssv.discipline.index') }}" class="btn btn-secondary btn-sm"><i class="fa-solid fa-xmark me-1"></i> Xóa lọc</a>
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
                    <th>Mức kỷ luật</th>
                    <th>Lý do</th>
                    <th>Thời hạn</th>
                    <th>Trạng thái</th>
                    <th style="text-align:right;">Thao tác</th>
                </tr>
            </thead>
            <tbody>
                @forelse($records as $rec)
                <tr>
                    <td class="font-monospace fw-bold text-muted">{{ $rec->decision_number ?? 'Chưa có số' }}</td>
                    <td>
                        <a href="{{ route('tchc-hssv.hssv.students.show', $rec->student) }}" class="fw-bold text-decoration-none text-dark">
                            {{ $rec->student?->full_name }}
                        </a>
                        <div class="small font-monospace text-primary">{{ $rec->student?->student_code }}</div>
                    </td>
                    <td>
                        <div>{{ $rec->student?->studentClass?->display_name ?? '—' }}</div>
                        <small class="text-muted">{{ $rec->student?->batch?->name }}</small>
                    </td>
                    <td>
                        <span class="badge {{ $rec->type_badge_color }}">{{ $rec->type_label }}</span>
                    </td>
                    <td style="max-width:250px;">
                        <div class="text-truncate" title="{{ $rec->reason }}">{{ $rec->reason }}</div>
                    </td>
                    <td style="font-size:12px;">
                        @if($rec->effective_from)
                            {{ $rec->effective_from?->format('d/m/Y') }}
                            @if($rec->effective_to)
                                → {{ $rec->effective_to?->format('d/m/Y') }}
                            @endif
                        @else
                            <span class="text-muted">—</span>
                        @endif
                    </td>
                    <td>
                        @if($rec->status === 'hieu_luc')
                            <span class="status-badge status-danger">● Hiệu lực</span>
                        @elseif($rec->status === 'het_hieu_luc')
                            <span class="status-badge status-disabled">● Hết hạn</span>
                        @else
                            <span class="status-badge status-disabled">● Đã hủy</span>
                        @endif
                    </td>
                    <td style="text-align:right;">
                        <div class="d-flex gap-1 justify-end">
                            <a href="{{ route('tchc-hssv.hssv.discipline.edit', $rec) }}" class="btn btn-sm btn-primary" title="Chỉnh sửa">
                                <i class="fa-solid fa-pen"></i>
                            </a>
                            <form action="{{ route('tchc-hssv.hssv.discipline.destroy', $rec) }}" method="POST" onsubmit="return confirm('Bạn có chắc muốn hủy quyết định kỷ luật này?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger" title="Hủy quyết định">
                                    <i class="fa-solid fa-ban"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="empty-state py-5">
                        <div class="empty-icon"><i class="fa-solid fa-shield-halved fa-2x text-success"></i></div>
                        <div class="empty-text mt-2">Không có hồ sơ kỷ luật nào</div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($records->hasPages())
    <div style="padding:12px 16px;border-top:1px solid var(--glass-border,#e5e7eb);">
        {{ $records->links('pagination::bootstrap-5') }}
    </div>
    @endif
</div>
@endsection
