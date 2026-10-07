@extends('layouts.admin')
@section('title', 'Chi tiết Quyết định')
@section('page-title', 'Chi tiết QĐ')

@section('breadcrumb')
    <a href="{{ route('dashboard') }}">Dashboard</a><span class="separator">/</span>
    <a href="{{ route('tchc-hssv.hssv.decisions.index') }}">Quyết định</a><span class="separator">/</span>
    <span>{{ $decision->decision_number ?? 'Chi tiết' }}</span>
@endsection

@section('content')
<div class="card p-4 mx-auto" style="max-width:800px;">
    <div class="d-flex justify-between align-center mb-4 pb-2 border-bottom">
        <div>
            <h2 style="font-size:18px;font-weight:700;margin:0;color:var(--primary);">
                <i class="fa-solid fa-file-contract me-2"></i>Quyết định: {{ $decision->decision_number ?? 'Chưa có số QĐ' }}
            </h2>
            <p class="text-muted small mb-0 mt-1">Ngày ban hành: {{ $decision->decision_date?->format('d/m/Y') ?? '—' }}</p>
        </div>
        <div class="d-flex gap-2">
            @if($decision->status !== 'da_duyet')
            <form method="POST" action="{{ route('tchc-hssv.hssv.decisions.approve', $decision) }}" style="display:inline;">
                @csrf
                <button type="submit" class="btn btn-sm btn-success">
                    <i class="fa-solid fa-check me-1"></i> Duyệt Quyết định
                </button>
            </form>
            @endif
            <a href="{{ route('tchc-hssv.hssv.decisions.edit', $decision) }}" class="btn btn-sm btn-primary">
                <i class="fa-solid fa-pen me-1"></i> Chỉnh sửa
            </a>
            <a href="{{ route('tchc-hssv.hssv.decisions.index') }}" class="btn btn-sm btn-outline-secondary">
                <i class="fa-solid fa-arrow-left me-1"></i> Quay lại
            </a>
        </div>
    </div>

    <div class="card p-3 bg-light mb-4">
        <h4 style="font-size:14px;font-weight:700;margin-bottom:8px;">Thông tin Sinh viên</h4>
        <div class="row g-2" style="font-size:14px;">
            <div class="col-md-6">Họ tên: <strong>{{ $decision->student?->full_name }}</strong></div>
            <div class="col-md-6">MSSV: <strong class="font-monospace text-primary">{{ $decision->student?->student_code }}</strong></div>
            <div class="col-md-6">Lớp: <strong>{{ $decision->student?->studentClass?->display_name ?? 'K26 Chưa phân lớp' }}</strong></div>
            <div class="col-md-6">Khóa: <strong>{{ $decision->student?->batch?->name }}</strong></div>
            <div class="col-md-6">Trạng thái SV hiện tại: <span class="badge bg-info-subtle text-info">{{ $decision->student?->status_label }}</span></div>
        </div>
    </div>

    <div class="mb-3">
        <table class="table table-bordered" style="font-size:14px;">
            <tr>
                <td style="width:180px;font-weight:bold;background:#f8fafc;">Loại quyết định</td>
                <td><span class="badge bg-primary-subtle text-primary">{{ $decision->decision_type_name }}</span></td>
            </tr>
            <tr>
                <td style="font-weight:bold;background:#f8fafc;">Thời hạn hiệu lực</td>
                <td>
                    @if($decision->effective_from)
                        {{ $decision->effective_from?->format('d/m/Y') }}
                        @if($decision->effective_to)
                            → {{ $decision->effective_to?->format('d/m/Y') }}
                        @endif
                    @else
                        —
                    @endif
                </td>
            </tr>
            <tr>
                <td style="font-weight:bold;background:#f8fafc;">Nội dung / Lý do</td>
                <td>{{ $decision->content ?? '—' }}</td>
            </tr>
            <tr>
                <td style="font-weight:bold;background:#f8fafc;">Người tạo</td>
                <td>{{ $decision->creator?->name ?? 'Hệ thống' }} ({{ $decision->created_at?->format('d/m/Y H:i') }})</td>
            </tr>
            <tr>
                <td style="font-weight:bold;background:#f8fafc;">Trạng thái phê duyệt</td>
                <td>
                    @if($decision->status === 'da_duyet')
                        <span class="text-success fw-bold">✅ Đã phê duyệt</span>
                        @if($decision->approver)
                            <small class="text-muted ms-2">bởi {{ $decision->approver->name }} lúc {{ $decision->approved_at?->format('d/m/Y H:i') }}</small>
                        @endif
                    @else
                        <span class="text-warning fw-bold">⏳ Chờ phê duyệt</span>
                    @endif
                </td>
            </tr>
        </table>
    </div>
</div>
@endsection
