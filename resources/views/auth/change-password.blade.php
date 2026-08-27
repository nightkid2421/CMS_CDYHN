<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đổi mật khẩu — CMS CĐYHN</title>
    <link rel="icon" type="image/png" href="{{ asset('logo.png') }}">
    <link rel="stylesheet" href="{{ asset('css/liquid-glass.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="login-page">
        <div class="login-card">
            <div class="login-logo">
                <img src="{{ asset('logo.png') }}" alt="Logo HMC" style="width:80px;height:80px;">
                <h1 style="font-size:20px;">Đổi mật khẩu</h1>
                <p style="color:var(--text-muted);font-size:13px;margin-top:6px;">
                    @if(auth()->user()->must_change_password)
                        Bạn cần đổi mật khẩu trước khi sử dụng hệ thống
                    @else
                        Cập nhật mật khẩu mới cho tài khoản của bạn
                    @endif
                </p>
            </div>

            @if ($errors->any())
                <div class="login-error">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('password.update') }}">
                @csrf

                @if(!auth()->user()->must_change_password)
                <div class="form-group">
                    <label class="form-label" for="current_password">Mật khẩu hiện tại</label>
                    <input type="password" id="current_password" name="current_password" class="form-input"
                           placeholder="Nhập mật khẩu hiện tại" required>
                </div>
                @endif

                <div class="form-group">
                    <label class="form-label" for="new_password">Mật khẩu mới</label>
                    <input type="password" id="new_password" name="new_password" class="form-input"
                           placeholder="Tối thiểu 8 ký tự, gồm chữ hoa + chữ thường + số" required minlength="8">
                </div>

                <div class="form-group">
                    <label class="form-label" for="new_password_confirmation">Xác nhận mật khẩu mới</label>
                    <input type="password" id="new_password_confirmation" name="new_password_confirmation" class="form-input"
                           placeholder="Nhập lại mật khẩu mới" required>
                </div>

                <button type="submit" class="btn btn-primary btn-block btn-lg">
                    <i class="fa-solid fa-key"></i> Đổi mật khẩu
                </button>
            </form>

            @if(!auth()->user()->must_change_password)
            <div style="text-align:center;margin-top:16px;">
                <a href="{{ route('dashboard') }}" style="color:var(--text-muted);font-size:13px;">
                    <i class="fa-solid fa-arrow-left"></i> Quay lại Dashboard
                </a>
            </div>
            @endif
        </div>
    </div>
</body>
</html>
