@extends('layouts.admin')

@section('title', 'Giấy báo trúng tuyển (Tầng 3)')
@section('page-title', 'Tuyển sinh — Giấy báo trúng tuyển')
@section('breadcrumb')
    <a href="{{ route('dashboard') }}" class="text-decoration-none text-muted">Dashboard</a> / <a href="{{ route('tuyen-sinh.dashboard') }}" class="text-decoration-none text-muted">Tuyển sinh</a> / <span class="text-dark">Giấy báo trúng tuyển</span>
@endsection

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
    <div>
        <h3 class="fw-bold mb-1 text-dark" style="font-size: 22px;">Giấy báo trúng tuyển & In ấn (Tầng 3)</h3>
        <p class="text-muted small mb-0">Quản lý và xuất bản in Giấy báo trúng tuyển khổ A4 chuẩn Quốc gia có mã QR xác thực</p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('tuyen-sinh.candidates.index') }}" class="btn btn-outline-secondary btn-sm px-3 bg-white" style="border-radius:6px; height: 36px; border-color:#cbd5e1;">
            <i class="fa-solid fa-arrow-left me-1"></i> Danh sách dự tuyển
        </a>
        <a href="{{ route('tuyen-sinh.profiles.index') }}" class="btn btn-primary fw-bold btn-sm px-3" style="background:#0284c7; border:none; border-radius:6px; height: 36px;">
            <i class="fa-solid fa-file-signature me-1"></i> Hồ sơ xét tuyển
        </a>
    </div>
</div>

{{-- Bộ lọc --}}
<div class="card p-2 px-3 shadow-sm border bg-white mb-3" style="border-radius: 10px; border-color: #e2e8f0 !important;">
    <form method="GET" action="{{ route('tuyen-sinh.notices.index') }}" class="d-flex align-items-center gap-2 flex-wrap">
        <div class="input-group input-group-sm" style="max-width: 300px;">
            <span class="input-group-text bg-white border-end-0 text-muted" style="border-color: #cbd5e1;"><i class="fa-solid fa-magnifying-glass"></i></span>
            <input type="text" name="search" class="form-control border-start-0 ps-1" placeholder="Số giấy báo, tên, SĐT, mã HS..." value="{{ request('search') }}" style="border-color: #cbd5e1; font-size: 13px;">
        </div>

        <div style="min-width: 160px;">
            <select name="major_name" class="form-select form-select-sm" style="border-color: #cbd5e1; font-size: 13px;">
                <option value="">-- Tất cả ngành --</option>
                @foreach($majors as $m)
                <option value="{{ $m }}" {{ request('major_name') === $m ? 'selected' : '' }}>{{ $m }}</option>
                @endforeach
            </select>
        </div>

        <button type="submit" class="btn btn-primary btn-sm px-3 fw-bold" style="background:#0284c7; border:none; border-radius: 6px;">
            <i class="fa-solid fa-filter me-1"></i> Lọc danh sách
        </button>
        <a href="{{ route('tuyen-sinh.notices.index') }}" class="btn btn-outline-secondary btn-sm px-2" style="border-radius: 6px;">
            <i class="fa-solid fa-rotate-left"></i>
        </a>
    </form>
</div>

{{-- Bảng danh sách Giấy báo trúng tuyển --}}
<div class="card p-4 shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Số Giấy báo</th>
                    <th>Thí sinh trúng tuyển</th>
                    <th>Số điện thoại</th>
                    <th>Ngành học</th>
                    <th>Ngày cấp</th>
                    <th>Hạn nhập học</th>
                    <th class="text-center">Trạng thái in</th>
                    <th class="text-end">Hành động</th>
                </tr>
            </thead>
            <tbody>
                @forelse($notices as $n)
                <tr>
                    <td>
                        <span class="badge badge-primary fs-6">{{ $n->notice_number }}</span>
                    </td>
                    <td>
                        <a href="{{ route('tuyen-sinh.candidates.show', $n->candidate_id) }}" class="fw-bold text-dark text-decoration-none">
                            {{ $n->candidate->full_name }}
                        </a>
                        <small class="text-muted d-block">Mã HS: {{ $n->candidate->candidate_code }}</small>
                    </td>
                    <td>
                        <a href="tel:{{ $n->candidate->phone }}" class="text-dark text-decoration-none">
                            {{ $n->candidate->phone }}
                        </a>
                    </td>
                    <td>
                        <span class="badge badge-light border text-dark">{{ $n->major_name }}</span>
                    </td>
                    <td>{{ $n->issue_date ? $n->issue_date->format('d/m/Y') : '—' }}</td>
                    <td>
                        <span class="text-danger fw-bold">{{ $n->enrollment_deadline ? $n->enrollment_deadline->format('d/m/Y') : '15/07/2026' }}</span>
                    </td>
                    <td class="text-center">
                        @if($n->status === 'da_in')
                        <span class="badge badge-success"><i class="fa-solid fa-print me-1"></i>Đã in</span>
                        @else
                        <span class="badge badge-warning"><i class="fa-solid fa-clock me-1"></i>Chưa in</span>
                        @endif
                    </td>
                    <td class="text-end">
                        <a href="{{ route('tuyen-sinh.notices.print', $n->id) }}" class="btn btn-sm btn-success fw-bold" target="_blank">
                            <i class="fa-solid fa-print me-1"></i> In A4 (Có QR)
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="text-center text-muted py-4">
                        <i class="fa-solid fa-certificate fa-2x text-muted mb-2"></i>
                        <p class="mb-0">Chưa có Giấy báo trúng tuyển nào được phát hành.</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4 d-flex justify-content-between align-items-center">
        <span class="text-muted small">Hiển thị {{ $notices->count() }} / {{ $notices->total() }} giấy báo</span>
        {{ $notices->links('pagination::bootstrap-5') }}
    </div>
</div>
@endsection
