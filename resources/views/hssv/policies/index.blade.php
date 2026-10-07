@extends('layouts.admin')
@section('title', 'Chính sách & Miễn giảm học phí')
@section('page-title', 'Chính sách miễn giảm')

@section('breadcrumb')
    <a href="{{ route('dashboard') }}">Dashboard</a><span class="separator">/</span>
    <a href="{{ route('tchc-hssv.hssv.dashboard') }}">HSSV</a><span class="separator">/</span>
    <span>Chính sách miễn giảm</span>
@endsection

@section('content')
<div class="page-header d-flex justify-between align-center flex-wrap gap-2 mb-4">
    <div>
        <h1 class="page-title"><i class="fa-solid fa-hand-holding-heart text-primary me-2"></i>Đối tượng Chính sách & Miễn giảm học phí (HSSV-10)</h1>
        <p class="page-subtitle">Quản lý sinh viên thuộc diện chính sách: Con thương binh, Hộ nghèo, Khuyết tật, Miễn giảm học phí</p>
    </div>
    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#assignPolicyModal" onclick="document.getElementById('assignCard').scrollIntoView({behavior:'smooth'})">
        <i class="fa-solid fa-plus me-1"></i> Gán đối tượng chính sách
    </button>
</div>

{{-- KPI Thống kê --}}
<div class="d-flex gap-3 flex-wrap mb-4">
    <div class="card" style="flex:1;min-width:160px;padding:16px;">
        <div style="font-size:12px;color:var(--text-muted);">Tổng SV diện chính sách</div>
        <div style="font-size:24px;font-weight:700;color:var(--primary);">{{ $stats['total'] }}</div>
    </div>
    <div class="card" style="flex:1;min-width:160px;padding:16px;">
        <div style="font-size:12px;color:var(--text-muted);">Đã xác thực hồ sơ</div>
        <div style="font-size:24px;font-weight:700;color:var(--success);">{{ $stats['verified'] }}</div>
    </div>
    <div class="card" style="flex:1;min-width:160px;padding:16px;background:#fef3c7;border-color:#fde68a;">
        <div style="font-size:12px;color:#92400e;font-weight:600;">Chờ thẩm định giấy tờ</div>
        <div style="font-size:24px;font-weight:700;color:#b45309;">{{ $stats['pending'] }}</div>
    </div>
</div>

<div class="row g-4 mb-4">
    {{-- Form Gán đối tượng chính sách --}}
    <div class="col-lg-4">
        <div class="card p-3" id="assignCard">
            <h3 style="font-size:15px;font-weight:700;margin-bottom:14px;color:var(--primary);">
                <i class="fa-solid fa-user-plus me-1"></i> Gán SV diện chính sách
            </h3>
            <form method="POST" action="{{ route('tchc-hssv.hssv.policy.assign') }}">
                @csrf

                <div class="mb-3">
                    <label class="form-label small fw-bold">Chọn Sinh viên <span class="text-danger">*</span></label>
                    <select name="student_id" class="form-select" required>
                        <option value="">— Chọn sinh viên —</option>
                        @foreach($students as $s)
                        <option value="{{ $s->id }}" {{ old('student_id') == $s->id ? 'selected' : '' }}>
                            {{ $s->student_code }} — {{ $s->full_name }} ({{ $s->studentClass?->code ?? 'Chưa phân lớp' }})
                        </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-bold">Đối tượng chính sách <span class="text-danger">*</span></label>
                    <select name="policy_object_id" class="form-select" required onchange="updateRate(this)">
                        <option value="">— Chọn diện chính sách —</option>
                        @foreach($policyObjects as $po)
                        <option value="{{ $po->id }}" {{ old('policy_object_id') == $po->id ? 'selected' : '' }}>
                            {{ $po->name }}
                        </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-bold">Mức miễn giảm (%) <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <input type="number" name="exemption_rate" id="exemption_rate" class="form-input" min="0" max="100" placeholder="VD: 50, 70, 100" value="{{ old('exemption_rate', 100) }}" required>
                        <span class="input-group-text">%</span>
                    </div>
                    <small class="text-muted">Nhập tỷ lệ miễn giảm học phí (0 - 100%)</small>
                </div>

                <div class="form-check mb-3">
                    <input type="checkbox" name="verified" id="verified" class="form-check-input" value="1" {{ old('verified') ? 'checked' : '' }}>
                    <label class="form-check-label small" for="verified">
                        Đã kiểm tra và thẩm định giấy tờ hợp lệ
                    </label>
                </div>

                <button type="submit" class="btn btn-primary w-100 fw-bold">
                    <i class="fa-solid fa-check me-1"></i> Lưu đối tượng chính sách
                </button>
            </form>
        </div>
    </div>

    {{-- Bảng danh sách sinh viên hưởng chính sách --}}
    <div class="col-lg-8">
        {{-- Bộ lọc --}}
        <div class="card p-3 mb-3">
            <form method="GET" action="{{ route('tchc-hssv.hssv.policy.index') }}" class="d-flex gap-2 align-center flex-wrap">
                <input type="text" name="search" class="form-input" style="max-width:200px;" placeholder="🔍 Tìm SV, MSSV..." value="{{ request('search') }}">

                <select name="policy_object_id" class="form-select" style="max-width:180px;" onchange="this.form.submit()">
                    <option value="">— Tất cả diện —</option>
                    @foreach($policyObjects as $po)
                    <option value="{{ $po->id }}" {{ request('policy_object_id') == $po->id ? 'selected' : '' }}>{{ $po->name }}</option>
                    @endforeach
                </select>

                <select name="verified" class="form-select" style="max-width:150px;" onchange="this.form.submit()">
                    <option value="">— Thẩm định —</option>
                    <option value="yes" {{ request('verified') === 'yes' ? 'selected' : '' }}>Đã xác thực</option>
                    <option value="no" {{ request('verified') === 'no' ? 'selected' : '' }}>Chưa xác thực</option>
                </select>

                <button type="submit" class="btn btn-primary btn-sm"><i class="fa-solid fa-filter"></i> Lọc</button>

                @if(request()->hasAny(['search', 'policy_object_id', 'verified']))
                <a href="{{ route('tchc-hssv.hssv.policy.index') }}" class="btn btn-secondary btn-sm"><i class="fa-solid fa-xmark"></i> Xóa</a>
                @endif
            </form>
        </div>

        <div class="card p-0" style="overflow:hidden;">
            <div class="table-responsive">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Sinh viên</th>
                            <th>Lớp</th>
                            <th>Diện chính sách</th>
                            <th style="text-align:center;">Mức miễn giảm</th>
                            <th>Thẩm định</th>
                            <th style="text-align:right;">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($policyStudents as $item)
                        <tr>
                            <td>
                                <a href="{{ route('tchc-hssv.hssv.students.show', $item->student) }}" class="fw-bold text-decoration-none text-dark">
                                    {{ $item->student?->full_name }}
                                </a>
                                <div class="small font-monospace text-primary">{{ $item->student?->student_code }}</div>
                            </td>
                            <td>
                                <span class="badge bg-light text-dark border font-monospace">{{ $item->student?->studentClass?->code ?? '—' }}</span>
                            </td>
                            <td>
                                <span class="badge bg-primary-subtle text-primary">{{ $item->policy_name }}</span>
                            </td>
                            <td style="text-align:center;">
                                <strong class="text-success" style="font-size:15px;">{{ $item->exemption_rate ?? 0 }}%</strong>
                            </td>
                            <td>
                                @if($item->verified)
                                    <span class="badge bg-success-subtle text-success border border-success-subtle">
                                        <i class="fa-solid fa-check me-1"></i> Đã xác thực
                                    </span>
                                @else
                                    <form method="POST" action="{{ route('tchc-hssv.hssv.policy.verify', $item) }}" style="display:inline;">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-outline-warning" title="Bấm để xác nhận hợp lệ">
                                            ⏳ Xác thực
                                        </button>
                                    </form>
                                @endif
                            </td>
                            <td style="text-align:right;">
                                <form action="{{ route('tchc-hssv.hssv.policy.remove', $item) }}" method="POST" onsubmit="return confirm('Gỡ diện chính sách của sinh viên này?')" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Gỡ">
                                        <i class="fa-solid fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="empty-state py-5">
                                <div class="empty-icon"><i class="fa-solid fa-hand-holding-heart fa-2x text-muted"></i></div>
                                <div class="empty-text mt-2">Chưa có sinh viên nào được gán diện chính sách</div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($policyStudents->hasPages())
            <div style="padding:12px 16px;border-top:1px solid var(--glass-border,#e5e7eb);">
                {{ $policyStudents->links('pagination::bootstrap-5') }}
            </div>
            @endif
        </div>
    </div>
</div>

<script>
function updateRate(select) {
    const text = select.options[select.selectedIndex].text;
    const rateInput = document.getElementById('exemption_rate');
    if (text.includes('100%')) rateInput.value = 100;
    else if (text.includes('70%')) rateInput.value = 70;
    else if (text.includes('50%')) rateInput.value = 50;
}
</script>
@endsection
