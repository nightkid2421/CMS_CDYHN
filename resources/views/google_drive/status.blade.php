@extends('layouts.admin')

@section('title', 'Cấu hình & Kết nối Google Drive')

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="mb-1 font-weight-bold text-dark">
                <i class="fab fa-google-drive text-primary mr-2"></i>Cấu hình & Kết nối Google Drive
            </h4>
            <p class="text-muted mb-0">Lưu trữ hồ sơ scan bản mềm của Giảng viên & Sinh viên trên Google Drive trường</p>
        </div>
        <div>
            <a href="https://drive.google.com/drive/folders/{{ $rootFolderId }}" target="_blank" class="btn btn-outline-primary btn-sm">
                <i class="fas fa-external-link-alt mr-1"></i>Mở thư mục gốc trên Drive
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle mr-2"></i>{{ session('success') }}
            <button type="button" class="close" data-dismiss="alert">&times;</button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-triangle mr-2"></i>{{ session('error') }}
            <button type="button" class="close" data-dismiss="alert">&times;</button>
        </div>
    @endif

    <div class="row">
        <!-- Card Trạng thái kết nối -->
        <div class="col-lg-6 mb-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-header bg-white border-bottom py-3">
                    <h5 class="card-title mb-0 font-weight-bold">
                        <i class="fas fa-plug text-info mr-2"></i>Trạng thái kết nối
                    </h5>
                </div>
                <div class="card-body">
                    <table class="table table-borderless mb-0">
                        <tr>
                            <td class="text-muted" style="width: 40%;">Google Drive Service:</td>
                            <td>
                                @if($isConfigured)
                                    <span class="badge badge-success px-2 py-1"><i class="fas fa-check-circle mr-1"></i>Đã kích hoạt</span>
                                @else
                                    <span class="badge badge-secondary px-2 py-1">Chưa kích hoạt</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <td class="text-muted">Phương thức xác thực:</td>
                            <td>
                                @if($isOAuthConnected)
                                    <span class="badge badge-primary px-2 py-1"><i class="fas fa-user-check mr-1"></i>OAuth 2.0 (Toàn quyền upload)</span>
                                @elseif($isConfigured)
                                    <span class="badge badge-warning px-2 py-1"><i class="fas fa-robot mr-1"></i>Service Account (Duyệt thư mục)</span>
                                @else
                                    <span class="badge badge-danger px-2 py-1">Chưa kết nối</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <td class="text-muted">Tài khoản kết nối:</td>
                            <td>
                                <strong>{{ $accountInfo['email'] ?? 'Chưa xác định' }}</strong>
                                @if(!empty($accountInfo['name']))
                                    <span class="text-muted d-block small">({{ $accountInfo['name'] }})</span>
                                @endif
                            </td>
                        </tr>
                        @if(!empty($accountInfo['limit_gb']))
                        <tr>
                            <td class="text-muted">Dung lượng sử dụng:</td>
                            <td>
                                <div class="font-weight-bold">{{ $accountInfo['usage_gb'] }} GB / {{ $accountInfo['limit_gb'] }} GB</div>
                                <div class="progress mt-1" style="height: 6px;">
                                    <div class="progress-bar bg-info" role="progressbar" style="width: {{ min(100, round(($accountInfo['usage_gb'] / max(1, $accountInfo['limit_gb'])) * 100)) }}%"></div>
                                </div>
                            </td>
                        </tr>
                        @endif
                        <tr>
                            <td class="text-muted">Thư mục gốc:</td>
                            <td>
                                <code>{{ $rootFolderName ?: $rootFolderId ?: 'Chưa đặt' }}</code>
                                @if($rootFolderId)
                                    <a href="https://drive.google.com/drive/folders/{{ $rootFolderId }}" target="_blank" class="ml-1 text-primary">
                                        <i class="fas fa-external-link-alt small"></i>
                                    </a>
                                @endif
                            </td>
                        </tr>
                    </table>

                    @if(!$isOAuthConnected)
                        <div class="mt-4 p-3 bg-light rounded border border-warning">
                            <h6 class="text-warning font-weight-bold mb-2">
                                <i class="fas fa-exclamation-circle mr-1"></i>Lưu ý về Quota Upload của Google
                            </h6>
                            <p class="small text-muted mb-3">
                                Tài khoản <code>dulieu.yhn@gmail.com</code> là tài khoản cá nhân. Để tải được các tệp scan mềm vào Drive mà không bị lỗi hạn mức của Google (storageQuotaExceeded), hệ thống cần kết nối bằng OAuth 2.0 trực tiếp với tài khoản <code>dulieu.yhn@gmail.com</code>.
                            </p>
                            <a href="{{ route('google-drive.connect') }}" class="btn btn-primary btn-block">
                                <i class="fab fa-google mr-2"></i>Đăng nhập & Cho phép dulieu.yhn@gmail.com
                            </a>
                        </div>
                    @else
                        <div class="mt-4 p-3 bg-light rounded border border-success">
                            <span class="text-success font-weight-bold">
                                <i class="fas fa-check-double mr-1"></i>Đã sẵn sàng tải và quản lý hồ sơ scan của Giảng viên & Sinh viên!
                            </span>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Card Hướng dẫn cấu hình OAuth -->
        <div class="col-lg-6 mb-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-header bg-white border-bottom py-3">
                    <h5 class="card-title mb-0 font-weight-bold">
                        <i class="fas fa-cogs text-secondary mr-2"></i>Thông tin cấu hình OAuth 2.0
                    </h5>
                </div>
                <div class="card-body">
                    <p class="small text-muted mb-3">
                        Để nút "Đăng nhập & Cho phép" hoạt động, cần tạo <strong>OAuth Client ID</strong> trên Google Cloud Console:
                    </p>
                    <ol class="small text-muted pl-3 mb-3">
                        <li class="mb-2">Vào Google Cloud Console > <strong>APIs & Services</strong> > <strong>Credentials</strong>.</li>
                        <li class="mb-2">Bấm <strong>+ Create Credentials</strong> > chọn <strong>OAuth client ID</strong>.</li>
                        <li class="mb-2">Application type chọn: <strong>Web application</strong>.</li>
                        <li class="mb-2">
                            Mục <strong>Authorized redirect URIs</strong>, thêm đường dẫn sau:
                            <div class="input-group input-group-sm mt-1">
                                <input type="text" class="form-control" readonly value="{{ url('/google-drive/callback') }}" id="redirectUriInput">
                                <div class="input-group-append">
                                    <button class="btn btn-outline-secondary" type="button" onclick="navigator.clipboard.writeText(document.getElementById('redirectUriInput').value); alert('Đã sao chép URI!');">
                                        <i class="fas fa-copy"></i>
                                    </button>
                                </div>
                            </div>
                        </li>
                        <li class="mb-2">Bấm <strong>Create</strong>, sau đó tải file JSON hoặc copy Client ID & Secret vào hệ thống.</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
