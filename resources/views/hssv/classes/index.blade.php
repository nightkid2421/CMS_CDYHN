@extends('layouts.admin')
@section('title', 'Quản lý Lớp học')
@section('page-title', 'Lớp học')

@section('breadcrumb')
    <a href="{{ route('dashboard') }}">Dashboard</a><span class="separator">/</span>
    <a href="{{ route('tchc-hssv.hssv.dashboard') }}">HSSV</a><span class="separator">/</span>
    <span>Danh sách Lớp học</span>
@endsection

@section('content')
<div class="page-header d-flex justify-between align-center flex-wrap gap-2 mb-4">
    <div>
        <h1 class="page-title"><i class="fa-solid fa-users-rectangle text-primary me-2"></i>Quản lý Danh sách Lớp học</h1>
        <p class="page-subtitle">Danh sách các lớp học theo Khóa (K26T1, K26C1, K26P1, K26N1, K26Y1...)</p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('tchc-hssv.hssv.classes.create') }}" class="btn btn-primary">
            <i class="fa-solid fa-plus me-1"></i> Tạo lớp mới
        </a>
    </div>
</div>

<div class="card p-3 mb-4">
    <form method="GET" class="d-flex gap-3 align-center flex-wrap">
        <input type="text" name="search" class="form-input" style="max-width:200px;" placeholder="🔍 Tìm mã lớp..." value="{{ request('search') }}">
        
        <select name="batch_id" class="form-select" style="max-width:200px;" onchange="this.form.submit()">
            <option value="">— Tất cả khóa —</option>
            @foreach($batches as $b)
                <option value="{{ $b->id }}" {{ request('batch_id', '1') == $b->id ? 'selected' : '' }}>{{ $b->name }}</option>
            @endforeach
        </select>

        <select name="status" class="form-select" style="max-width:160px;" onchange="this.form.submit()">
            <option value="">— Trạng thái —</option>
            <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Đang hoạt động</option>
            <option value="graduated" {{ request('status') == 'graduated' ? 'selected' : '' }}>Đã tốt nghiệp</option>
            <option value="closed" {{ request('status') == 'closed' ? 'selected' : '' }}>Đã đóng</option>
        </select>

        <button type="submit" class="btn btn-primary btn-sm"><i class="fa-solid fa-filter me-1"></i> Lọc</button>

        @if(request()->hasAny(['search','batch_id','status']))
        <a href="{{ route('tchc-hssv.hssv.classes.index') }}" class="btn btn-secondary btn-sm"><i class="fa-solid fa-xmark me-1"></i> Xóa lọc</a>
        @endif
    </form>
</div>

<div class="card p-0" style="overflow:hidden;">
    <div class="table-responsive">
        <table class="data-table">
            <thead>
                <tr>
                    <th style="width:140px;">Mã Lớp</th>
                    <th>Khóa</th>
                    <th style="text-align:center;">Sĩ số hiện tại</th>
                    <th style="text-align:center;">Sức chứa</th>
                    <th>Trạng thái</th>
                    <th style="text-align:right;">Thao tác</th>
                </tr>
            </thead>
            <tbody>
                @forelse($classes as $c)
                <tr>
                    <td>
                        <a href="{{ route('tchc-hssv.hssv.classes.show', $c) }}" class="fw-bold font-monospace text-primary text-decoration-none" style="font-size:15px;">
                            {{ $c->code }}
                        </a>
                    </td>
                    <td style="font-size:13px;">
                        <span class="badge bg-light text-dark border">{{ $c->batch?->code ?? '—' }}</span>
                    </td>
                    <td style="text-align:center;font-weight:700;color:var(--primary);font-size:15px;">
                        {{ $c->student_count }}
                    </td>
                    <td style="text-align:center;font-size:13px;">
                        @if($c->capacity)
                            {{ $c->capacity }} SV
                            @if($c->occupancy_rate >= 90) <span title="Sắp đầy sĩ số">⚠️</span> @endif
                        @else — @endif
                    </td>
                    <td><span class="status-badge {{ $c->status_color }}">{{ $c->status_label }}</span></td>
                    <td style="text-align:right;">
                        <div class="d-flex gap-2 justify-end">
                            <a href="{{ route('tchc-hssv.hssv.conduct.class-entry') }}?class_id={{ $c->id }}" class="btn btn-sm btn-outline-warning" title="Chấm ĐRL theo lớp">
                                <i class="fa-solid fa-star me-1"></i> ĐRL
                            </a>
                            <a href="{{ route('tchc-hssv.hssv.classes.show', $c) }}" class="btn btn-sm btn-info" title="Xem danh sách SV">
                                <i class="fa-solid fa-eye"></i>
                            </a>
                            <a href="{{ route('tchc-hssv.hssv.classes.edit', $c) }}" class="btn btn-sm btn-primary" title="Sửa">
                                <i class="fa-solid fa-pen"></i>
                            </a>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="empty-state py-5">
                        <div class="empty-icon"><i class="fa-solid fa-users-rectangle fa-2x text-muted"></i></div>
                        <div class="empty-text mt-2">Chưa có lớp học nào</div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($classes->hasPages())
    <div style="padding:12px 16px;border-top:1px solid var(--glass-border,#e5e7eb);">
        {{ $classes->links('pagination::bootstrap-5') }}
    </div>
    @endif
</div>
@endsection
