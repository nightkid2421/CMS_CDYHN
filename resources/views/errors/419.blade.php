<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>419 — Phiên làm việc đã hết hạn | CMS CĐYHN</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        body {
            background-color: #f8fafc;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
        }
        .error-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.05);
            max-width: 500px;
            width: 90%;
            padding: 40px 30px;
            text-align: center;
        }
        .error-icon {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            background: #fef3c7;
            color: #d97706;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 36px;
            margin-bottom: 24px;
        }
    </style>
</head>
<body>
    <div class="error-card">
        <div class="error-icon">
            <i class="fa-solid fa-clock-rotate-left"></i>
        </div>
        <h3 class="fw-bold text-dark mb-2">Phiên làm việc đã hết hạn (419)</h3>
        <p class="text-muted mb-4" style="font-size: 14.5px;">
            Trang web đã ở trạng thái chờ quá lâu hoặc dữ liệu bảo mật đã được làm mới. Vui lòng bấm nút dưới đây để tải lại trang.
        </p>
        <div class="d-flex flex-column gap-2">
            <button onclick="window.location.reload();" class="btn btn-primary fw-bold py-2.5 shadow-sm" style="background: #0284c7; border: none; border-radius: 8px;">
                <i class="fa-solid fa-rotate-right me-1.5"></i> Tải lại trang ngay
            </button>
            <a href="{{ url('/') }}" class="btn btn-light fw-semibold py-2 text-secondary" style="border-radius: 8px;">
                <i class="fa-solid fa-house me-1.5"></i> Về trang chủ
            </a>
        </div>
    </div>
</body>
</html>
