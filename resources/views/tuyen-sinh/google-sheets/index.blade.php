@extends('layouts.admin')

@section('title', 'Đồng bộ Google Sheets Tuyển sinh')

@section('content')
<div class="content-header d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="page-title text-gradient"><i class="fa-solid fa-file-excel text-success me-2"></i>Đồng bộ Google Sheets Tập trung</h1>
        <p class="text-muted mb-0">Quản lý kết nối nguồn dữ liệu tuyển sinh từ 1 file Google Sheet duy nhất</p>
    </div>
    <div class="d-flex gap-2">
        <form action="{{ route('tuyen-sinh.google-sheets.sync-now') }}" method="POST">
            @csrf
            <button type="submit" class="btn btn-success fw-bold px-4 shadow-sm" onclick="this.innerHTML='<i class=\'fa-solid fa-spinner fa-spin me-1\'></i> Đang đồng bộ...';">
                <i class="fa-solid fa-bolt me-1"></i> Đồng bộ ngay lập tức
            </button>
        </form>
        <a href="{{ route('tuyen-sinh.candidates.index') }}" class="btn btn-outline-primary">
            <i class="fa-solid fa-users me-1"></i> Xem danh sách Lead
        </a>
    </div>
</div>

<div class="row g-4">
    {{-- Cột trái: Form cấu hình Google Sheet --}}
    <div class="col-lg-7">
        <div class="card p-4 shadow-sm h-100">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="fw-bold mb-0"><i class="fa-solid fa-sliders text-primary me-2"></i>Cấu hình File Google Sheet</h5>
                @if($setting->status === 'active')
                    <span class="badge badge-success"><i class="fa-solid fa-circle-check me-1"></i>Đang hoạt động</span>
                @elseif($setting->status === 'error')
                    <span class="badge badge-danger"><i class="fa-solid fa-circle-exclamation me-1"></i>Gặp lỗi kết nối</span>
                @else
                    <span class="badge badge-secondary">Tạm dừng</span>
                @endif
            </div>

            @if($setting->last_error_message)
            <div class="alert alert-danger mb-3 p-3 rounded-3 small">
                <i class="fa-solid fa-triangle-exclamation me-1"></i> <strong>Lỗi lần đồng bộ gần nhất:</strong> {{ $setting->last_error_message }}
            </div>
            @endif

            <form action="{{ route('tuyen-sinh.google-sheets.update') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label fw-bold">Tên file quản lý</label>
                    <input type="text" name="sheet_name" class="form-control" value="{{ old('sheet_name', $setting->sheet_name) }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">Đường dẫn Google Sheet (URL)</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light"><i class="fa-solid fa-link text-muted"></i></span>
                        <input type="url" name="sheet_url" class="form-control" placeholder="https://docs.google.com/spreadsheets/d/..." value="{{ old('sheet_url', $setting->sheet_url) }}" required>
                    </div>
                    <small class="text-muted">
                        Dán trực tiếp liên kết Google Sheet của trường. Định dạng hợp lệ: <code>https://docs.google.com/spreadsheets/d/{KEY}/edit</code>
                    </small>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Sheet GID (Mã trang tính)</label>
                        <input type="text" name="sheet_gid" class="form-control" value="{{ old('sheet_gid', $setting->sheet_gid ?: '0') }}" placeholder="0">
                        <small class="text-muted">Mặc định là <code>0</code> cho trang tính đầu tiên.</small>
                    </div>
                    <div class="col-md-6 d-flex align-items-center">
                        <div class="form-check form-switch mt-3">
                            <input class="form-check-input" type="checkbox" name="auto_sync_enabled" id="autoSync" value="1" {{ $setting->auto_sync_enabled ? 'checked' : '' }}>
                            <label class="form-check-label fw-bold" for="autoSync">Bật tự động quét 1 giờ/lần (Cron Job)</label>
                        </div>
                    </div>
                </div>

                <div class="border-top pt-3 text-end">
                    <button type="submit" class="btn btn-primary px-4">
                        <i class="fa-solid fa-floppy-disk me-1"></i> Lưu cấu hình Sheet
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- Cột phải: Thông tin trạng thái & Hướng dẫn ánh xạ cột --}}
    <div class="col-lg-5">
        <div class="card p-4 shadow-sm mb-4">
            <h5 class="fw-bold mb-3"><i class="fa-solid fa-clock-rotate-left text-info me-2"></i>Trạng thái Đồng bộ</h5>
            
            <ul class="list-group list-group-flush">
                <li class="list-group-item d-flex justify-content-between px-0">
                    <span class="text-muted">Lần đồng bộ gần nhất:</span>
                    <strong class="text-dark">{{ $setting->last_synced_at ? $setting->last_synced_at->format('H:i:s d/m/Y') : 'Chưa đồng bộ' }}</strong>
                </li>
                <li class="list-group-item d-flex justify-content-between px-0">
                    <span class="text-muted">Số dòng ghi nhận lần cuối:</span>
                    <span class="badge badge-success">{{ number_format($setting->last_synced_count) }} Lead</span>
                </li>
                <li class="list-group-item d-flex justify-content-between px-0">
                    <span class="text-muted">Chu kỳ tự động:</span>
                    <span class="badge badge-primary">Mỗi 60 phút (0 * * * *)</span>
                </li>
                <li class="list-group-item d-flex justify-content-between px-0">
                    <span class="text-muted">Cơ chế trùng lặp:</span>
                    <span class="text-success fw-bold small"><i class="fa-solid fa-bell me-1"></i>Tự báo TVV chăm sóc lại</span>
                </li>
            </ul>
        </div>

        <div class="card p-4 shadow-sm border-info" style="background:#f0f9ff;">
            <h6 class="fw-bold text-primary mb-2"><i class="fa-solid fa-circle-info me-2"></i>Quy tắc đặt tiêu đề cột trên Google Sheet</h6>
            <p class="small text-muted mb-2">Hệ thống tự động nhận diện thông minh các cột trên Sheet theo từ khóa tiếng Việt không dấu hoặc có dấu:</p>
            <ul class="small mb-0 text-dark ps-3">
                <li><strong>Họ tên:</strong> <code>Họ và tên</code>, <code>Họ tên</code>, <code>Tên thí sinh</code></li>
                <li><strong>Điện thoại:</strong> <code>Số điện thoại</code>, <code>SĐT</code>, <code>Điện thoại</code></li>
                <li><strong>Ngành:</strong> <code>Ngành đăng ký</code>, <code>Ngành xét tuyển</code></li>
                <li><strong>Cơ sở:</strong> <code>Cơ sở</code>, <code>Địa điểm học</code></li>
                <li><strong>Kênh:</strong> <code>Kênh</code>, <code>Nguồn</code>, <code>Facebook Ads</code>, <code>TikTok</code></li>
                <li><strong>Ghi chú:</strong> <code>Ghi chú</code>, <code>Lời nhắn</code></li>
            </ul>
        </div>
    </div>
</div>
@endsection
