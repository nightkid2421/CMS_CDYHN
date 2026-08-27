<?php
ob_start();
error_reporting(0); // Tắt báo lỗi ra màn hình
ini_set('display_errors', 0);
ini_set('session.save_path', __DIR__ . '/sessions');
ini_set('session.gc_probability', 1);

// Cấu hình cookie bảo mật hơn
ini_set('session.cookie_httponly', 1); 
ini_set('session.use_only_cookies', 1);

if(!session_id()) session_start();
require_once 'db.php';

$msg = "";

if (isset($_SESSION['user_id'])) {
    header("Location: ./"); // Chuyển về trang chủ (không cần index.php)
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $u = $_POST['username'];
    $p = $_POST['password'];

    if ($conn->connect_error) { die("Lỗi hệ thống."); }

    // Dùng Prepared Statement để chống hack
    $stmt = $conn->prepare("SELECT id, full_name, role, password FROM users WHERE username = ?");
    $stmt->bind_param("s", $u);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($row = $result->fetch_assoc()) {
        $checkPass = false;
        // Ưu tiên password_verify, nếu không được thì check thường (để tương thích cũ)
        if (password_verify($p, $row['password'])) { $checkPass = true; } 
        elseif ($p == $row['password']) { $checkPass = true; }

        if ($checkPass) {
            // QUAN TRỌNG: Tạo ID session mới để chống Session Fixation
            session_regenerate_id(true);
            
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['full_name'] = $row['full_name'];
            
            header("Location: ./"); // Chuyển hướng sạch
            exit();
        } else {
            $msg = "❌ Sai mật khẩu!";
        }
    } else {
        $msg = "❌ Tài khoản không tồn tại!";
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng nhập Hệ thống</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* Copy lại CSS cũ của bạn vào đây để không bị mất giao diện */
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Inter', sans-serif; }
        body { background-color: #f0f2f5; height: 100vh; display: flex; justify-content: center; align-items: center; }
        .login-box { width: 100%; max-width: 450px; background: white; padding: 40px 30px; border-radius: 12px; box-shadow: 0 10px 25px rgba(0,0,0,0.1); text-align: center; }
        .logo-area { margin-bottom: 30px; }
        h1 { color: #4361ee; font-size: 24px; font-weight: 800; text-transform: uppercase; margin: 0 0 8px 0; letter-spacing: 0.5px; }
        h2 { color: #2b3a55; font-size: 16px; font-weight: 600; margin: 0 0 15px 0; }
        .badge { display: inline-block; background-color: #eef2ff; color: #4361ee; padding: 5px 15px; border-radius: 50px; font-size: 13px; font-weight: 600; letter-spacing: 0.5px; }
        .form-group { margin-bottom: 20px; text-align: left; }
        .form-group label { display: block; margin-bottom: 8px; font-weight: 600; color: #555; font-size: 14px; }
        .form-group input { width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 8px; font-size: 15px; transition: 0.3s; }
        .form-group input:focus { border-color: #4361ee; outline: none; box-shadow: 0 0 0 3px rgba(67, 97, 238, 0.15); }
        .btn-login { width: 100%; padding: 14px; background: #4361ee; color: white; border: none; border-radius: 8px; font-size: 16px; font-weight: 600; cursor: pointer; transition: 0.3s; }
        .btn-login:hover { background: #304ffe; transform: translateY(-2px); box-shadow: 0 5px 15px rgba(67, 97, 238, 0.3); }
        .error-msg { background: #ffebee; color: #c62828; padding: 10px; border-radius: 6px; margin-bottom: 20px; font-size: 14px; border: 1px solid #ffcdd2; }
    </style>
</head>
<body>
    <div class="login-box">
        <div class="logo-area">
            <div style="margin-bottom: 15px;">
                <img src="logo HMC-min.PNG" alt="Logo HMC" style="width: 120px; height: auto;">
            </div>
            <h1>HỆ THỐNG QUẢN LÝ SV</h1>
            <h2>Trường Cao Đẳng Y Hà Nội</h2>
            <div class="badge">PHÒNG HỌC SINH - SINH VIÊN</div>
        </div>
        <?php if($msg): ?>
            <div class="error-msg"><?php echo htmlspecialchars($msg); ?></div> <?php endif; ?>
        <form method="POST">
            <div class="form-group">
                <label>Tên đăng nhập</label>
                <input type="text" name="username" placeholder="Nhập tài khoản..." required>
            </div>
            <div class="form-group">
                <label>Mật khẩu</label>
                <input type="password" name="password" placeholder="Nhập mật khẩu..." required>
            </div>
            <button type="submit" class="btn-login">Đăng nhập</button>
        </form>
    </div>
</body>
</html>