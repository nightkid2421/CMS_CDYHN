@extends('layouts.admin')

@section('title', 'Import thu tiền khóa cũ (K24, K25)')
@section('page-title', 'Phòng Kế hoạch Tài chính — Import thu tiền khóa cũ')
@section('breadcrumb')
    <a href="{{ route('dashboard') }}" class="text-decoration-none text-muted">Dashboard</a> / <a href="{{ route('ke-toan.index') }}" class="text-decoration-none text-muted">Phòng Kế hoạch Tài chính</a> / <span class="text-dark fw-semibold">Import khóa cũ</span>
@endsection

@section('content')
<div class="container-fluid px-0">
    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
        <div>
            <h3 class="fw-bold mb-1 text-dark" style="font-size: 22px;">
                <i class="fa-solid fa-file-excel text-success me-2"></i>Import Dữ Liệu Thu Tiền Khóa Cũ (K24, K25)
            </h3>
            <p class="text-muted small mb-0">
                Tải lên dữ liệu thu tay, sổ sách cũ để lưu lịch sử và gạch nợ tự động, tránh phải nhập tay lại từ đầu
            </p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('ke-toan.historical-import.template') }}" class="btn btn-outline-success btn-sm px-3 fw-bold bg-white shadow-sm" style="height: 36px; display:inline-flex; align-items:center;">
                <i class="fa-solid fa-download me-1.5"></i> Tải file mẫu Excel (.xlsx)
            </a>
        </div>
    </div>

    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="fa-solid fa-circle-check me-2"></i> {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    @if(session('import_errors') && count(session('import_errors')) > 0)
    <div class="alert alert-warning alert-dismissible fade show" role="alert">
        <h6 class="fw-bold mb-1"><i class="fa-solid fa-triangle-exclamation me-1"></i> Một số dòng không import được:</h6>
        <ul class="mb-0 small ps-3">
            @foreach(session('import_errors') as $err)
            <li>{{ $err }}</li>
            @endforeach
        </ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card p-4 shadow-sm border bg-white mb-4" style="border-radius: 10px;">
                <div class="alert alert-light border mb-4">
                    <h6 class="fw-bold text-dark mb-2">
                        <i class="fa-solid fa-circle-info text-primary me-2"></i> Hướng dẫn nhập liệu file Excel:
                    </h6>
                    <ol class="small mb-0 ps-3 lh-lg text-muted">
                        <li>Bấm nút <strong>"Tải file mẫu Excel"</strong> ở góc trên bên phải để có cấu trúc cột chuẩn.</li>
                        <li>Điền các thông tin bắt buộc: <strong>Mã sinh viên</strong>, <strong>Họ và tên</strong>, <strong>Học kỳ (1, 2, 3...)</strong>, <strong>Số tiền đã đóng</strong>.</li>
                        <li>Cột <strong>Hình thức</strong>: Điền <code>tien_mat</code> hoặc <code>chuyen_khoan</code>.</li>
                        <li>Cột <strong>Ngày thu</strong>: Định dạng <code>dd/mm/yyyy</code> (VD: 15/09/2024).</li>
                        <li>Hệ thống sẽ tự động gạch nợ học phí kỳ tương ứng và lưu trữ lịch sử chứng từ.</li>
                    </ol>
                </div>

                <form action="{{ route('ke-toan.historical-import.process') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="mb-4">
                        <label class="form-label fw-bold text-dark fs-6">
                            Chọn tệp dữ liệu Excel (.xlsx, .xls, .csv): <span class="text-danger">*</span>
                        </label>
                        <input type="file" name="excel_file" class="form-control form-control-lg" accept=".xlsx,.xls,.csv" required>
                        <small class="text-muted">Dung lượng tối đa: 15MB.</small>
                    </div>

                    <div class="form-check mb-4">
                        <input class="form-check-input" type="checkbox" name="auto_clear_debt" value="1" id="autoClearDebt" checked>
                        <label class="form-check-label fw-semibold text-dark" for="autoClearDebt">
                            Tự động gạch nợ học phí kỳ tương ứng của sinh viên (Khuyến nghị)
                        </label>
                        <div class="small text-muted">Nếu bỏ chọn, hệ thống chỉ lưu phiếu thu lịch sử mà không cập nhật số dư công nợ.</div>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 py-2.5 fw-bold shadow" style="background:#0284c7; border:none; border-radius: 8px; font-size: 15px;">
                        <i class="fa-solid fa-cloud-arrow-up me-2"></i> TIẾN HÀNH IMPORT DỮ LIỆU ĐÓNG TIỀN
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
