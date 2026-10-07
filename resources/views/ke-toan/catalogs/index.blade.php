@extends('layouts.admin')

@section('title', 'Biểu học phí & Định mức thu')
@section('page-title', 'Kế toán — Biểu học phí & Định mức thu')
@section('breadcrumb')
    <a href="{{ route('dashboard') }}" class="text-decoration-none text-muted">Dashboard</a> / <span class="text-muted">Kế toán - Tài chính</span> / <span class="text-dark fw-semibold">Biểu học phí & Nguồn thu</span>
@endsection

@section('content')
<div class="container-fluid px-0">
    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
        <div>
            <h3 class="fw-bold mb-1 text-dark" style="font-size: 22px;">Biểu Mức Thu Học Phí & Khoản Thu Khác</h3>
            <p class="text-muted small mb-0">Cấu hình định mức học phí các ngành Y Dược, học lại, thi lại, lệ phí tốt nghiệp</p>
        </div>
        <button type="button" class="btn btn-primary btn-sm px-3 fw-bold" style="background:#0284c7; border:none;" data-bs-toggle="modal" data-bs-target="#createCatalogModal">
            <i class="fa-solid fa-plus me-1"></i> Thêm biểu phí mới
        </button>
    </div>

    {{-- Bảng biểu học phí --}}
    <div class="card shadow-sm border bg-white mb-4" style="border-radius: 10px;">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 text-nowrap" style="font-size: 13px;">
                <thead style="background: #f8fafc; border-bottom: 2px solid #e2e8f0;">
                    <tr>
                        <th class="text-center" style="width: 45px;">STT</th>
                        <th>Mã biểu phí</th>
                        <th>Tên khoản thu</th>
                        <th>Khóa / Ngành áp dụng</th>
                        <th>Học kỳ</th>
                        <th class="text-end">Mức thu (VNĐ)</th>
                        <th>Đơn vị tính</th>
                        <th class="text-center">Bắt buộc?</th>
                        <th class="text-center">Trạng thái</th>
                        <th class="text-center" style="width: 100px;">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($catalogs as $c)
                    <tr>
                        <td class="text-center text-muted">{{ $loop->iteration }}</td>
                        <td><code>{{ $c->code }}</code></td>
                        <td><strong class="text-dark">{{ $c->name }}</strong></td>
                        <td>
                            @if($c->program)
                            <span class="badge bg-light text-dark border">{{ $c->program->name }}</span>
                            @else
                            <span class="text-muted">Tất cả ngành</span>
                            @endif
                        </td>
                        <td>{{ $c->semester_number ? "Kỳ {$c->semester_number}" : '—' }}</td>
                        <td class="text-end fw-bold text-primary">{{ number_format($c->amount) }} đ</td>
                        <td>{{ $c->calculation_unit ?: 'Học kỳ' }}</td>
                        <td class="text-center">
                            @if($c->is_mandatory)
                            <span class="badge bg-danger-subtle text-danger border border-danger-subtle">Bắt buộc</span>
                            @else
                            <span class="badge bg-light text-muted border">Tùy chọn</span>
                            @endif
                        </td>
                        <td class="text-center">
                            @if($c->status === 'active')
                            <span class="badge bg-success-subtle text-success border border-success-subtle">Đang áp dụng</span>
                            @else
                            <span class="badge bg-light text-muted border">Tạm dừng</span>
                            @endif
                        </td>
                        <td class="text-center">
                            <button type="button" class="btn btn-sm btn-outline-primary px-2 py-1" data-bs-toggle="modal" data-bs-target="#editModal{{ $c->id }}">
                                <i class="fa-regular fa-pen-to-square"></i>
                            </button>

                            {{-- Modal sửa --}}
                            <div class="modal fade" id="editModal{{ $c->id }}" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog">
                                    <div class="modal-content text-start">
                                        <form method="POST" action="{{ route('ke-toan.catalogs.update', $c->id) }}">
                                            @csrf
                                            @method('PUT')
                                            <div class="modal-header">
                                                <h6 class="modal-title fw-bold">Chỉnh sửa biểu phí: {{ $c->code }}</h6>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">
                                                <div class="mb-3">
                                                    <label class="form-label fw-bold small">Tên khoản thu:</label>
                                                    <input type="text" name="name" class="form-control form-control-sm" value="{{ $c->name }}" required>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label fw-bold small">Mức thu (VNĐ):</label>
                                                    <input type="number" name="amount" class="form-control form-control-sm text-primary fw-bold" value="{{ $c->amount }}" required>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label fw-bold small">Trạng thái:</label>
                                                    <select name="status" class="form-select form-select-sm">
                                                        <option value="active" {{ $c->status === 'active' ? 'selected' : '' }}>Đang áp dụng</option>
                                                        <option value="inactive" {{ $c->status === 'inactive' ? 'selected' : '' }}>Tạm dừng</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Đóng</button>
                                                <button type="submit" class="btn btn-primary btn-sm fw-bold">Lưu thay đổi</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="10" class="text-center py-4 text-muted">Chưa có biểu phí nào được tạo.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- Modal Thêm mới --}}
<div class="modal fade" id="createCatalogModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" action="{{ route('ke-toan.catalogs.store') }}">
                @csrf
                <div class="modal-header">
                    <h6 class="modal-title fw-bold">Thêm Biểu Mức Thu Học Phí Mới</h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-bold small">Mã biểu phí: <span class="text-danger">*</span></label>
                        <input type="text" name="code" class="form-control form-control-sm" placeholder="VD: HP_DUOC_K26_K1" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold small">Tên khoản thu: <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control form-control-sm" placeholder="VD: Học phí Cao đẳng Dược - Kỳ I" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold small">Số tiền định mức (VNĐ): <span class="text-danger">*</span></label>
                        <input type="number" name="amount" class="form-control form-control-sm fw-bold text-primary" placeholder="10150000" required>
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-bold small">Học kỳ:</label>
                            <select name="semester_number" class="form-select form-select-sm">
                                <option value="">-- Không chọn --</option>
                                @for($i=1;$i<=6;$i++)
                                <option value="{{ $i }}">Học kỳ {{ $i }}</option>
                                @endfor
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold small">Đơn vị tính:</label>
                            <input type="text" name="calculation_unit" class="form-control form-control-sm" value="Học kỳ">
                        </div>
                    </div>
                    <div class="form-check mb-3">
                        <input class="form-check-input" type="checkbox" name="is_mandatory" value="1" id="is_mandatory" checked>
                        <label class="form-check-label small fw-bold" for="is_mandatory">Khoản thu bắt buộc đầu kỳ</label>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Đóng</button>
                    <button type="submit" class="btn btn-primary btn-sm fw-bold">Tạo biểu phí</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
