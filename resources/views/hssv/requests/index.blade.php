@extends('layouts.admin')
@section('title', 'Đơn từ & Yêu cầu Sinh viên')
@section('page-title', 'Đơn từ SV')

@section('breadcrumb')
    <a href="{{ route('dashboard') }}">Dashboard</a><span class="separator">/</span>
    <a href="{{ route('tchc-hssv.hssv.dashboard') }}">HSSV</a><span class="separator">/</span>
    <span>Đơn từ & Yêu cầu</span>
@endsection

@section('content')
<div class="page-header d-flex justify-between align-center flex-wrap gap-2 mb-4">
    <div>
        <h1 class="page-title"><i class="fa-solid fa-envelope-open-text text-primary me-2"></i>Đơn từ & Yêu cầu Sinh viên (HSSV-05)</h1>
        <p class="page-subtitle">Tiếp nhận và xử lý đơn xin phép, giấy xác nhận sinh viên, bảng điểm, khiếu nại...</p>
    </div>
    <a href="{{ route('tchc-hssv.hssv.requests.create') }}" class="btn btn-primary">
        <i class="fa-solid fa-plus me-1"></i> Tạo đơn / yêu cầu mới
    </a>
</div>

{{-- Bộ lọc --}}
<div class="card p-3 mb-4">
    <form method="GET" action="{{ route('tchc-hssv.hssv.requests.index') }}" class="d-flex gap-3 align-center flex-wrap">
        <input type="text" name="search" class="form-input" style="max-width:240px;" placeholder="🔍 Tìm SV, MSSV, tiêu đề..." value="{{ request('search') }}">

        <select name="status" class="form-select" style="max-width:170px;" onchange="this.form.submit()">
            <option value="">— Tất cả trạng thái —</option>
            <option value="tiep_nhan" {{ request('status') == 'tiep_nhan' ? 'selected' : '' }}>Tiếp nhận</option>
            <option value="dang_xu_ly" {{ request('status') == 'dang_xu_ly' ? 'selected' : '' }}>Đang xử lý</option>
            <option value="hoan_thanh" {{ request('status') == 'hoan_thanh' ? 'selected' : '' }}>Hoàn thành</option>
            <option value="tu_choi" {{ request('status') == 'tu_choi' ? 'selected' : '' }}>Từ chối</option>
        </select>

        <button type="submit" class="btn btn-primary btn-sm"><i class="fa-solid fa-filter me-1"></i> Lọc</button>

        @if(request()->hasAny(['search', 'status']))
        <a href="{{ route('tchc-hssv.hssv.requests.index') }}" class="btn btn-secondary btn-sm"><i class="fa-solid fa-xmark me-1"></i> Xóa lọc</a>
        @endif
    </form>
</div>

<div class="card p-0" style="overflow:hidden;">
    <div class="table-responsive">
        <table class="data-table">
            <thead>
                <tr>
                    <th style="width:70px;">Mã</th>
                    <th>Sinh viên</th>
                    <th>Lớp / Khóa</th>
                    <th>Loại yêu cầu</th>
                    <th>Tiêu đề / Trích yếu</th>
                    <th>Ngày gửi</th>
                    <th>Trạng thái</th>
                    <th style="text-align:right;">Thao tác</th>
                </tr>
            </thead>
            <tbody>
                @forelse($requests as $r)
                <tr>
                    <td class="font-monospace fw-bold text-muted">#{{ $r->id }}</td>
                    <td>
                        <a href="{{ route('tchc-hssv.hssv.students.show', $r->student) }}" class="fw-bold text-decoration-none text-dark">
                            {{ $r->student?->full_name }}
                        </a>
                        <div class="small font-monospace text-primary">{{ $r->student?->student_code }}</div>
                    </td>
                    <td>
                        <span class="badge bg-primary-subtle text-primary font-monospace">{{ $r->student?->studentClass?->code ?? 'Chưa phân lớp' }}</span>
                    </td>
                    <td>
                        <span class="badge bg-light text-dark border">{{ $r->request_type }}</span>
                    </td>
                    <td style="max-width:260px;">
                        <a href="{{ route('tchc-hssv.hssv.requests.show', $r) }}" class="fw-bold text-decoration-none text-dark text-truncate d-block" title="{{ $r->subject }}">
                            {{ $r->subject }}
                        </a>
                    </td>
                    <td style="font-size:12px;">{{ $r->created_at?->format('d/m/Y H:i') ?? '—' }}</td>
                    <td>
                        @php
                            $badges = [
                                'tiep_nhan'  => ['bg-info-subtle text-info border border-info-subtle', '● Tiếp nhận'],
                                'dang_xu_ly' => ['bg-warning-subtle text-dark border border-warning-subtle', '● Đang xử lý'],
                                'hoan_thanh' => ['bg-success-subtle text-success border border-success-subtle', '● Hoàn thành'],
                                'tu_choi'    => ['bg-danger-subtle text-danger border border-danger-subtle', '● Từ chối'],
                            ];
                            $badge = $badges[$r->status] ?? ['bg-secondary-subtle text-secondary', $r->status];
                        @endphp
                        <span class="badge {{ $badge[0] }}">{{ $badge[1] }}</span>
                    </td>
                    <td style="text-align:right;">
                        <div class="d-flex gap-1 justify-end">
                            <a href="{{ route('tchc-hssv.hssv.requests.show', $r) }}" class="btn btn-sm btn-info" title="Xem chi tiết">
                                <i class="fa-solid fa-eye"></i>
                            </a>
                            <a href="{{ route('tchc-hssv.hssv.requests.edit', $r) }}" class="btn btn-sm btn-primary" title="Xử lý / Sửa">
                                <i class="fa-solid fa-pen"></i>
                            </a>
                            <form action="{{ route('tchc-hssv.hssv.requests.destroy', $r) }}" method="POST" onsubmit="return confirm('Bạn có chắc muốn xóa yêu cầu này?')">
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
                        <div class="empty-icon"><i class="fa-solid fa-envelope-open-text fa-2x text-muted"></i></div>
                        <div class="empty-text mt-2">Chưa có đơn từ hay yêu cầu nào của sinh viên</div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($requests->hasPages())
    <div style="padding:12px 16px;border-top:1px solid var(--glass-border,#e5e7eb);">
        {{ $requests->links('pagination::bootstrap-5') }}
    </div>
    @endif
</div>
@endsection
