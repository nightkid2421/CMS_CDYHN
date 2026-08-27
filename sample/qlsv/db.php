<?php
// db.php
// Bảo mật: Chặn truy cập trực tiếp
if (basename($_SERVER['PHP_SELF']) == basename(__FILE__)) {
    die("Access Denied");
}

$servername = "localhost"; 
$username   = "jmvvirzghosting_caodangy_user"; 
$password   = "Yhn@2025"; 
$dbname     = "jmvvirzghosting_caodangy_qlsv"; 

$conn = new mysqli($servername, $username, $password, $dbname);
$conn->set_charset("utf8");

if ($conn->connect_error) {
    // Không hiện lỗi chi tiết ra màn hình (tránh lộ thông tin server)
    error_log("Connection failed: " . $conn->connect_error);
    die("Lỗi kết nối hệ thống. Vui lòng liên hệ IT.");
}
?>