@extends('layouts.admin')
@section('title', 'Chi tiết Đơn / Yêu cầu Sinh viên')
@section('page-title', 'Chi tiết Đơn / Yêu cầu')

@section('breadcrumb')
    <a href="{{ route('dashboard') }}">Dashboard</a><span class="separator">/</span>
    <a href="{{ route('tchc-hssv.hssv.requests.index') }}">Đơn từ SV</a><span class="separator">/</span>
    <span>#{{ $studentRequest->id }}</span>
@endsection

@section('content')
<div class="card p-4 mx-auto" style="max-width:850px;">
    <div class="d-flex justify-between align-center mb-4 pb-2 border-bottom flex-wrap gap-2">
        <div>
            <h2 style="font-size:18px;font-weight:700;margin:0;color:var(--primary);">
                <i class="fa-solid fa-envelope-open-text me-2"></i>{{ $studentRequest->subject }}
            </h2>
            <p class="text-muted small mb-0 mt-1">
                Loại yêu cầu: <span class="badge bg-primary-subtle text-primary">{{ $studentRequest->request_type }}</span>
                · Gửi lúc: {{ $studentRequest->created_at?->format('d/m/Y H:i') }}
            </p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('tchc-hssv.hssv.requests.edit', $studentRequest) }}" class="btn btn-sm btn-primary">
                <i class="fa-solid fa-pen me-1"></i> Chỉnh sửa / Xử lý
            </a>
            <a href="{{ route('tchc-hssv.hssv.requests.index') }}" class="btn btn-sm btn-outline-secondary">
                <i class="fa-solid fa-arrow-left me-1"></i> Quay lại
            </a>
        </div>
    </div>

    {{-- Thông tin sinh viên --}}
    <div class="card p-3 bg-light mb-4">
        <h4 style="font-size:14px;font-weight:700;margin-bottom:8px;color:var(--text-primary);">
            <i class="fa-solid fa-user-graduate me-1 text-primary"></i> Thông tin Sinh viên
        </h4>
        <div class="row g-2" style="font-size:14px;">
            <div class="col-md-6">Họ và tên: <strong>{{ $studentRequest->student?->full_name }}</strong></div>
            <div class="col-md-6">MSSV: <strong class="font-monospace text-primary">{{ $studentRequest->student?->student_code }}</strong></div>
            <div class="col-md-6">Lớp: <strong>{{ $studentRequest->student?->studentClass?->code ?? 'Chưa phân lớp' }}</strong></div>
            <div class="col-md-6">Khóa: <strong>{{ $studentRequest->student?->batch?->name }}</strong></div>
            <div class="col-md-6">Số điện thoại: <strong>{{ $studentRequest->student?->phone ?? '—' }}</strong></div>
            <div class="col-md-6">Email: <strong>{{ $studentRequest->student?->email ?? '—' }}</strong></div>
        </div>
    </div>

    {{-- Chi tiết yêu cầu --}}
    <div class="mb-4">
        <table class="table table-bordered" style="font-size:14px;">
            <tr>
                <td style="width:200px;font-weight:bold;background:#f8fafc;">Tiêu đề</td>
                <td><strong style="color:var(--primary);">{{ $studentRequest->subject }}</strong></td>
            </tr>
            <tr>
                <td style="font-weight:bold;background:#f8fafc;">Nội dung chi tiết</td>
                <td style="white-space:pre-line;">{{ $studentRequest->content ?: '—' }}</td>
            </tr>
            <tr>
                <td style="font-weight:bold;background:#f8fafc;">Hạn xử lý (Deadline)</td>
                <td>
                    @if($studentRequest->deadline)
                        <span class="badge bg-light text-dark border">{{ $studentRequest->deadline->format('d/m/Y') }}</span>
                    @else
                        <span class="text-muted">Không đặt hạn</span>
                    @endif
                </td>
            </tr>
            <tr>
                <td style="font-weight:bold;background:#f8fafc;">Trạng thái xử lý</td>
                <td>
                    @php
                        $badges = [
                            'tiep_nhan'  => ['bg-info-subtle text-info border border-info-subtle', '● Tiếp nhận'],
                            'dang_xu_ly' => ['bg-warning-subtle text-dark border border-warning-subtle', '● Đang xử lý'],
                            'hoan_thanh' => ['bg-success-subtle text-success border border-success-subtle', '● Hoàn thành'],
                            'tu_choi'    => ['bg-danger-subtle text-danger border border-danger-subtle', '● Từ chối'],
                        ];
                        $badge = $badges[$studentRequest->status] ?? ['bg-secondary-subtle text-secondary', $studentRequest->status];
                    @endphp
                    <span class="badge {{ $badge[0] }} px-2 py-1">{{ $badge[1] }}</span>
                </td>
            </tr>
            @if($studentRequest->resolution)
            <tr>
                <td style="font-weight:bold;background:#f8fafc;">Kết quả xử lý / Phản hồi</td>
                <td style="color:var(--success);white-space:pre-line;">{{ $studentRequest->resolution }}</td>
            </tr>
            @endif
            @if($studentRequest->resolved_at)
            <tr>
                <td style="font-weight:bold;background:#f8fafc;">Thời gian hoàn tất</td>
                <td>{{ $studentRequest->resolved_at->format('d/m/Y H:i') }}</td>
            </tr>
            @endif
        </table>
    </div>

    {{-- Form xử lý nhanh trạng thái --}}
    <div class="card p-3 border" style="background:#fafafa;">
        <h4 style="font-size:14px;font-weight:700;margin-bottom:12px;">Cập nhật tiến độ xử lý nhanh</h4>
        <form method="POST" action="{{ route('tchc-hssv.hssv.requests.update', $studentRequest) }}">
            @csrf
            @method('PUT')
            <div class="row g-3 align-end">
                <div class="col-md-4">
                    <label class="form-label small fw-bold">Chuyển trạng thái</label>
                    <select name="status" class="form-select">
                        <option value="tiep_nhan" {{ $studentRequest->status === 'tiep_nhan' ? 'selected' : '' }}>Tiếp nhận</option>
                        <option value="dang_xu_ly" {{ $studentRequest->status === 'dang_xu_ly' ? 'selected' : '' }}>Đang xử lý</option>
                        <option value="hoan_thanh" {{ $studentRequest->status === 'hoan_thanh' ? 'selected' : '' }}>Hoàn thành</option>
                        <option value="tu_choi" {{ $studentRequest->status === 'tu_choi' ? 'selected' : '' }}>Từ chối</option>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label small fw-bold">Ghi chú kết quả / Lý do</label>
                    <input type="text" name="resolution" class="form-input" placeholder="VD: Đã cấp giấy xác nhận SV số 12/GXN..." value="{{ old('resolution', $studentRequest->resolution) }}">
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary w-100 fw-bold">
                        <i class="fa-solid fa-save me-1"></i> Lưu
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
