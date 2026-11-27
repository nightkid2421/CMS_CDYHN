<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Hệ thống Quản trị nội bộ - Trường Cao đẳng Y Hà Nội">
    <title>Đăng nhập — CMS CĐYHN</title>
    <link rel="icon" type="image/png" href="{{ asset('logo.png') }}">
    <link rel="stylesheet" href="{{ asset('css/liquid-glass.css') }}?v={{ filemtime(public_path('css/liquid-glass.css')) }}">
</head>
<body>
    <main class="login-page">
        <div class="login-card">
            <div class="login-logo">
                <img src="{{ asset('logo.png') }}" alt="Logo Trường Cao đẳng Y Hà Nội">
                <h1>HỆ THỐNG QUẢN TRỊ NỘI BỘ</h1>
                <h2>Trường Cao Đẳng Y Hà Nội</h2>
                <span class="badge-label">CMS — CONTENT MANAGEMENT SYSTEM</span>
            </div>

            @if ($errors->any())
                <div class="login-error" role="alert">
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
                    <div class="login-password-wrap">
                        <input type="password" id="password" name="password" class="form-input"
                               placeholder="Nhập mật khẩu"
                               autocomplete="current-password" required>
                        <button type="button" class="login-password-toggle" id="togglePassword"
                                aria-label="Hiện hoặc ẩn mật khẩu" title="Hiện/ẩn mật khẩu">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                <circle cx="12" cy="12" r="3"></circle>
                            </svg>
                        </button>
                    </div>
                </div>

                <div class="login-remember">
                    <input type="checkbox" id="remember" name="remember" value="1">
                    <label for="remember">Ghi nhớ đăng nhập</label>
                </div>

                <button type="submit" class="btn btn-primary btn-block btn-lg">
                    Đăng nhập
                </button>
            </form>

            <div class="login-footer">
                © {{ date('Y') }} Trường Cao đẳng Y Hà Nội — Hanoi Medical College
            </div>
        </div>
    </main>
    <script>
        (function () {
            var btn = document.getElementById('togglePassword');
            var input = document.getElementById('password');
            if (!btn || !input) return;
            btn.addEventListener('click', function () {
                var isPassword = input.type === 'password';
                input.type = isPassword ? 'text' : 'password';
                btn.setAttribute('aria-pressed', isPassword ? 'true' : 'false');
            });
        })();
    </script>
</body>
</html>
