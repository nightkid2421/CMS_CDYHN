<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Hệ thống Quản trị nội bộ - Trường Cao đẳng Y Hà Nội">
    <title>Đăng nhập — CMS CĐYHN</title>
    <link rel="icon" type="image/png" href="{{ asset('logo.png') }}">
    <link rel="stylesheet" href="{{ asset('css/liquid-glass.css') }}">
</head>
<body>
    <div class="login-page">
        <div class="login-card">
            <div class="login-logo">
                <img src="{{ asset('logo.png') }}" alt="Logo Trường Cao đẳng Y Hà Nội">
                <h1>HỆ THỐNG QUẢN TRỊ NỘI BỘ</h1>
                <h2>Trường Cao Đẳng Y Hà Nội</h2>
                <span class="badge-label">CMS — CONTENT MANAGEMENT SYSTEM</span>
            </div>

            @if ($errors->any())
                <div class="login-error">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <div class="form-group">
                    <label class="form-label" for="login">Tên đăng nhập / Email / Mã CB</label>
                    <input type="text" id="login" name="login" class="form-input"
                           value="{{ old('login') }}"
                           placeholder="Nhập tên đăng nhập, email hoặc mã cán bộ"
                           autocomplete="username" autofocus required>
                </div>

                <div class="form-group">
                    <label class="form-label" for="password">Mật khẩu</label>
                    <input type="password" id="password" name="password" class="form-input"
                           placeholder="Nhập mật khẩu"
                           autocomplete="current-password" required>
                </div>

                <div class="form-group" style="display:flex;align-items:center;gap:8px;">
                    <input type="checkbox" id="remember" name="remember" value="1"
                           style="width:16px;height:16px;accent-color:var(--primary);">
                    <label for="remember" style="font-size:13px;color:var(--text-muted);cursor:pointer;margin-bottom:0;">
                        Ghi nhớ đăng nhập
                    </label>
                </div>

                <button type="submit" class="btn btn-primary btn-block btn-lg" style="margin-top:8px;">
                    Đăng nhập
                </button>
            </form>

            <div style="text-align:center;margin-top:24px;font-size:12px;color:var(--text-muted);">
                © {{ date('Y') }} Trường Cao đẳng Y Hà Nội — Hanoi Medical College
            </div>
        </div>
    </div>
</body>
</html>
