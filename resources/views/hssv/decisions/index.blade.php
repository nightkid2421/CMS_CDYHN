@extends('layouts.admin')
@section('title', 'Quản lý Quyết định Sinh viên')
@section('page-title', 'Quyết định sinh viên')

@section('breadcrumb')
    <a href="{{ route('dashboard') }}">Dashboard</a><span class="separator">/</span>
    <a href="{{ route('tchc-hssv.hssv.dashboard') }}">HSSV</a><span class="separator">/</span>
    <span>Quyết định sinh viên</span>
@endsection

@section('content')
<div class="page-header d-flex justify-between align-center flex-wrap gap-2 mb-4">
    <div>
        <h1 class="page-title"><i class="fa-solid fa-file-contract text-primary me-2"></i>Quyết định Hành chính Sinh viên (HSSV-04)</h1>
        <p class="page-subtitle">Quản lý các quyết định: Bảo lưu, Trở lại học, Thôi học, Đình chỉ, Chuyển trường, Tốt nghiệp</p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('tchc-hssv.hssv.decisions.create') }}" class="btn btn-primary">
            <i class="fa-solid fa-plus me-1"></i> Tạo Quyết định mới
        </a>
    </div>
</div>

{{-- Bộ lọc --}}
<div class="card p-3 mb-4">
    <form method="GET" action="{{ route('tchc-hssv.hssv.decisions.index') }}" class="d-flex gap-3 align-center flex-wrap">
        <input type="text" name="search" class="form-input" style="max-width:220px;" placeholder="🔍 Tìm SV, MSSV..." value="{{ request('search') }}">

        <select name="type" class="form-select" style="max-width:200px;" onchange="this.form.submit()">
            <option value="">— Tất cả Loại quyết định —</option>
            <option value="bao_luu" {{ request('type') == 'bao_luu' ? 'selected' : '' }}>Bảo lưu kết quả</option>
            <option value="tro_lai_hoc" {{ request('type') == 'tro_lai_hoc' ? 'selected' : '' }}>Trở lại học</option>
            <option value="thoi_hoc" {{ request('type') == 'thoi_hoc' ? 'selected' : '' }}>Buộc thôi học</option>
            <option value="dinh_chi" {{ request('type') == 'dinh_chi' ? 'selected' : '' }}>Đình chỉ</option>
            <option value="chuyen_truong" {{ request('type') == 'chuyen_truong' ? 'selected' : '' }}>Chuyển trường</option>
            <option value="tot_nghiep" {{ request('type') == 'tot_nghiep' ? 'selected' : '' }}>Tốt nghiệp</option>
        </select>

        <select name="status" class="form-select" style="max-width:160px;" onchange="this.form.submit()">
            <option value="">— Trạng thái —</option>
            <option value="da_duyet" {{ request('status') == 'da_duyet' ? 'selected' : '' }}>Đã duyệt</option>
            <option value="du_thao" {{ request('status') == 'du_thao' ? 'selected' : '' }}>Dự thảo</option>
            <option value="cho_duyet" {{ request('status') == 'cho_duyet' ? 'selected' : '' }}>Chờ duyệt</option>
            <option value="huy" {{ request('status') == 'huy' ? 'selected' : '' }}>Đã hủy</option>
        </select>

        <button type="submit" class="btn btn-primary btn-sm"><i class="fa-solid fa-filter me-1"></i> Lọc</button>

        @if(request()->hasAny(['search', 'type', 'status']))
        <a href="{{ route('tchc-hssv.hssv.decisions.index') }}" class="btn btn-secondary btn-sm"><i class="fa-solid fa-xmark me-1"></i> Xóa lọc</a>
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
                    <th>Loại quyết định</th>
                    <th>Nội dung / Trích yếu</th>
                    <th>Ngày QĐ</th>
                    <th>Trạng thái</th>
                    <th style="text-align:right;">Thao tác</th>
                </tr>
            </thead>
            <tbody>
                @forelse($decisions as $d)
                <tr>
                    <td class="font-monospace fw-bold text-muted">{{ $d->decision_number ?? 'Chưa có số' }}</td>
                    <td>
                        <a href="{{ route('tchc-hssv.hssv.students.show', $d->student) }}" class="fw-bold text-decoration-none text-dark">
                            {{ $d->student?->full_name }}
                        </a>
                        <div class="small font-monospace text-primary">{{ $d->student?->student_code }}</div>
                    </td>
                    <td>
                        <div>{{ $d->student?->studentClass?->display_name ?? '—' }}</div>
                        <small class="text-muted">{{ $d->student?->batch?->name }}</small>
                    </td>
                    <td>
                        @php
                            $typeBadges = [
                                'bao_luu'       => ['bg-warning-subtle text-dark border border-warning-subtle', 'Bảo lưu'],
                                'tro_lai_hoc'   => ['bg-success-subtle text-success border border-success-subtle', 'Trở lại học'],
                                'thoi_hoc'      => ['bg-danger-subtle text-danger border border-danger-subtle', 'Thôi học'],
                                'dinh_chi'      => ['bg-danger text-white', 'Đình chỉ'],
                                'chuyen_truong' => ['bg-info-subtle text-info border border-info-subtle', 'Chuyển trường'],
                                'tot_nghiep'    => ['bg-primary-subtle text-primary border border-primary-subtle', 'Tốt nghiệp'],
                            ];
                            $badge = $typeBadges[$d->decision_type_name] ?? ['bg-secondary-subtle text-secondary', $d->decision_type_name];
                        @endphp
                        <span class="badge {{ $badge[0] }}">{{ $badge[1] }}</span>
                    </td>
                    <td style="max-width:260px;">
                        <div class="text-truncate" title="{{ $d->content }}">{{ $d->content ?? '—' }}</div>
                    </td>
                    <td style="font-size:12px;">{{ $d->decision_date?->format('d/m/Y') ?? '—' }}</td>
                    <td>
                        @if($d->status === 'da_duyet')
                            <span class="status-badge status-active">● Đã duyệt</span>
                        @elseif($d->status === 'cho_duyet')
                            <span class="status-badge status-warning">● Chờ duyệt</span>
                        @elseif($d->status === 'du_thao')
                            <span class="status-badge status-disabled">● Dự thảo</span>
                        @else
                            <span class="status-badge status-disabled">● Đã hủy</span>
                        @endif
                    </td>
                    <td style="text-align:right;">
                        <div class="d-flex gap-1 justify-end">
                            <a href="{{ route('tchc-hssv.hssv.decisions.show', $d) }}" class="btn btn-sm btn-info" title="Xem chi tiết">
                                <i class="fa-solid fa-eye"></i>
                            </a>
                            <a href="{{ route('tchc-hssv.hssv.decisions.edit', $d) }}" class="btn btn-sm btn-primary" title="Sửa">
                                <i class="fa-solid fa-pen"></i>
                            </a>
                            <form action="{{ route('tchc-hssv.hssv.decisions.destroy', $d) }}" method="POST" onsubmit="return confirm('Bạn có chắc muốn xóa quyết định này?')">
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
                        <div class="empty-icon"><i class="fa-solid fa-file-contract fa-2x text-muted"></i></div>
                        <div class="empty-text mt-2">Chưa có quyết định hành chính nào</div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($decisions->hasPages())
    <div style="padding:12px 16px;border-top:1px solid var(--glass-border,#e5e7eb);">
        {{ $decisions->links('pagination::bootstrap-5') }}
    </div>
    @endif
</div>
@endsection
