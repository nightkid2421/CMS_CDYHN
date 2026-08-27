<?php
header('Content-Type: text/html; charset=utf-8');
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h1>🔍 KIỂM TRA HỆ THỐNG DATABASE</h1>";

// 1. Kiểm tra file cấu hình
if (!file_exists('db.php')) {
    die("<h3 style='color:red'>❌ Lỗi: Không tìm thấy file db.php!</h3>");
}

require_once 'db.php';

// 2. Kiểm tra kết nối
if ($conn->connect_error) {
    die("<h3 style='color:red'>❌ Kết nối thất bại: " . $conn->connect_error . "</h3>");
}
echo "<h3 style='color:green'>✅ Kết nối Database thành công!</h3>";

// 3. Kiểm tra tên Database đang dùng
$result = $conn->query("SELECT DATABASE()");
$row = $result->fetch_row();
echo "<p>📦 Đang kết nối tới Database: <strong>" . $row[0] . "</strong></p>";

// 4. Kiểm tra dung lượng và giới hạn (Kiểm tra xem có bị đầy không)
echo "<hr><h3>📊 Trạng thái Lưu trữ:</h3>";
$table_name = 'students'; 

$sql = "SHOW TABLE STATUS LIKE '$table_name'";
$result = $conn->query($sql);

if ($result && $result->num_rows > 0) {
    $status = $result->fetch_assoc();
    $rows = $status['Rows'];
    $data_len = $status['Data_length'];
    $index_len = $status['Index_length'];
    $total_size = round(($data_len + $index_len) / 1024 / 1024, 2); // MB
    
    echo "<ul>";
    echo "<li>Tổng số sinh viên hiện tại: <strong>$rows</strong></li>";
    echo "<li>Dung lượng bảng: <strong>$total_size MB</strong></li>";
    echo "<li>Engine: " . $status['Engine'] . "</li>";
    echo "<li>Collation: " . $status['Collation'] . "</li>";
    echo "</ul>";
    
    // Thử Insert một dòng giả để xem có bị chặn không
    echo "<hr><h3>🧪 Test Ghi dữ liệu (Insert Test):</h3>";
    $test_code = "TEST_" . rand(1000,9999);
    $test_sql = "INSERT INTO students (student_code, full_name, class_name) VALUES ('$test_code', 'Test User', 'KiemTra')";
    
    if ($conn->query($test_sql) === TRUE) {
        echo "<h3 style='color:green'>✅ Ghi dữ liệu THÀNH CÔNG!</h3>";
        echo "<p>Đã thêm SV ảo mã: $test_code. Hệ thống hoạt động bình thường, không bị đầy bộ nhớ.</p>";
        // Xóa ngay để dọn dẹp
        $conn->query("DELETE FROM students WHERE student_code = '$test_code'");
    } else {
        echo "<h3 style='color:red'>❌ Ghi dữ liệu THẤT BẠI!</h3>";
        echo "<p>Lỗi MySQL: <strong>" . $conn->error . "</strong></p>";
        if (strpos($conn->error, 'full') !== false) {
            echo "<p style='color:red; font-weight:bold'>=> KẾT LUẬN: DATABASE ĐÃ BỊ ĐẦY (FULL)!</p>";
        }
    }
} else {
    echo "<p style='color:red'>❌ Không tìm thấy bảng 'students'. Bạn đã Import file .sql cấu trúc chưa?</p>";
}

echo "<hr><p><em>Nếu ở trên báo 'Ghi dữ liệu THÀNH CÔNG', thì lỗi không phải do đầy bộ nhớ mà do file Excel hoặc Code Import.</em></p>";
?>