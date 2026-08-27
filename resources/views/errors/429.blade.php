<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>429 — Quá nhiều yêu cầu</title>
    <link rel="icon" type="image/png" href="{{ asset('logo.png') }}">
    <link rel="stylesheet" href="{{ asset('css/liquid-glass.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="login-page">
        <div class="login-card" style="max-width:480px;">
            <div style="text-align:center;margin-bottom:24px;">
                <div style="width:80px;height:80px;border-radius:50%;background:rgba(231,76,60,0.1);display:flex;align-items:center;justify-content:center;margin:0 auto 16px;font-size:36px;">
                    <i class="fa-solid fa-shield-halved" style="color:var(--danger);"></i>
                </div>
                <h1 style="font-size:24px;font-weight:800;color:var(--danger);margin-bottom:8px;">429</h1>
                <h2 style="font-size:16px;font-weight:600;color:var(--text-primary);margin-bottom:8px;">Quá nhiều yêu cầu</h2>
                <p style="font-size:14px;color:var(--text-muted);line-height:1.6;">
                    Tài khoản của bạn đã bị tạm khóa do nhập sai mật khẩu nhiều lần.
                    Vui lòng thử lại sau <strong id="countdown">60</strong> giây.
                </p>
            </div>

            <div style="background:var(--bg-body);border-radius:8px;padding:16px;text-align:center;margin-bottom:20px;">
                <div style="font-size:36px;font-weight:800;color:var(--primary);font-family:var(--font-mono);" id="timer">01:00</div>
                <div style="font-size:12px;color:var(--text-muted);margin-top:4px;">Thời gian chờ còn lại</div>
            </div>

            <a href="{{ route('login') }}" class="btn btn-primary btn-block btn-lg" id="retryBtn" style="pointer-events:none;opacity:0.5;">
                <i class="fa-solid fa-rotate-right"></i> Thử lại
            </a>
        </div>
    </div>

    <script>
        let seconds = {{ $exception->getHeaders()['Retry-After'] ?? 60 }};
        const timer = document.getElementById('timer');
        const countdown = document.getElementById('countdown');
        const retryBtn = document.getElementById('retryBtn');

        function updateTimer() {
            const m = Math.floor(seconds / 60);
            const s = seconds % 60;
            timer.textContent = `${String(m).padStart(2,'0')}:${String(s).padStart(2,'0')}`;
            countdown.textContent = seconds;

            if (seconds <= 0) {
                clearInterval(interval);
                retryBtn.style.pointerEvents = 'auto';
                retryBtn.style.opacity = '1';
                timer.textContent = '00:00';
                timer.style.color = 'var(--success)';
            }
            seconds--;
        }

        updateTimer();
        const interval = setInterval(updateTimer, 1000);
    </script>
</body>
</html>
