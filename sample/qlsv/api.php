<?php
// =======================================================
// API HỆ THỐNG QUẢN LÝ SINH VIÊN (BẢN ĐẦY ĐỦ - FINAL)
// =======================================================
ob_start();
error_reporting(0);
ini_set('display_errors', 0);
ini_set('session.save_path', __DIR__ . '/sessions');
ini_set('session.gc_probability', 1);

if(!session_id()) session_start();
require_once 'db.php';

// Cấu hình Header để cho phép Kế toán gọi API (CORS)
header('Content-Type: application/json; charset=utf-8');
header("Access-Control-Allow-Origin: *"); 
header("Access-Control-Allow-Headers: Content-Type, x-api-key");
ob_clean(); 

$action = $_GET['action'] ?? '';
$input = json_decode(file_get_contents('php://input'), true);

// =======================================================================
// [PHẦN 1] KHU VỰC DÀNH RIÊNG CHO PHẦN MỀM KẾ TOÁN (BẢO MẬT BẰNG KEY)
// =======================================================================
// Key này PHẢI KHỚP với API_KEY bên file index của phần mềm Kế toán
$VALID_API_KEY = 'HMC_2025_KETOAN_SECRET_KEY_!@#'; 

// Lấy API Key từ Header gửi lên
$headers = getallheaders();
$clientKey = $headers['x-api-key'] ?? ($headers['X-Api-Key'] ?? '');

// 1.1 API: Lấy danh sách SV rút gọn cho Kế toán
if ($action == 'get_students_for_accounting') {
    if ($clientKey !== $VALID_API_KEY) { echo json_encode(['status' => 'error', 'message' => 'Sai API Key']); exit; }
    
    $sql = "SELECT id, student_code, full_name, dob, class_name, status, debt_period FROM students ORDER BY class_name ASC, student_code ASC";
    $result = $conn->query($sql);
    echo json_encode($result ? $result->fetch_all(MYSQLI_ASSOC) : []);
    exit;
}

// 1.2 API: Cập nhật Công nợ thông minh (Kế toán gọi sang)
if ($action == 'update_tuition_smart') {
    if ($clientKey !== $VALID_API_KEY) { echo json_encode(['status' => 'error', 'message' => 'Sai API Key']); exit; }

    $code = $input['studentCode'];
    $type = $input['type'];   // 'add' (Báo nợ) hoặc 'remove' (Thu tiền)
    $period = trim($input['period']); // Tên khoản tiền (VD: Học phí K1)

    // Lấy thông tin nợ hiện tại
    $stmt = $conn->prepare("SELECT status, debt_period FROM students WHERE student_code = ?");
    $stmt->bind_param("s", $code);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();

    if ($row) {
        $debts = $row['debt_period'] ? array_map('trim', explode(',', $row['debt_period'])) : [];
        $newStatus = $row['status'];
        
        if ($type == 'add') {
            // Thêm nợ: Nếu chưa có thì thêm vào, đổi trạng thái thành Nợ
            if (!in_array($period, $debts)) $debts[] = $period;
            $newStatus = 'Nợ học phí';
        } 
        elseif ($type == 'remove') {
            // Xóa nợ: Lọc bỏ khoản vừa thu
            $debts = array_filter($debts, function($p) use ($period) { return $p !== $period; });
            // Nếu hết sạch nợ -> Về 'Đang học'
            if (empty($debts)) $newStatus = 'Đang học';
        }

        $newDebtsStr = implode(', ', $debts);
        $update = $conn->prepare("UPDATE students SET status = ?, debt_period = ? WHERE student_code = ?");
        $update->bind_param("sss", $newStatus, $newDebtsStr, $code);
        
        if ($update->execute()) echo json_encode(['status'=>'success']);
        else echo json_encode(['status'=>'error', 'message'=>$conn->error]);
    } else {
        echo json_encode(['status'=>'error', 'message'=>'Không tìm thấy SV']);
    }
    exit; // Kết thúc xử lý cho Kế toán
}

// =======================================================================
// [PHẦN 2] KHU VỰC QUẢN LÝ SINH VIÊN (YÊU CẦU ĐĂNG NHẬP SESSION)
// =======================================================================

// Nếu không phải Kế toán gọi API, bắt buộc phải đăng nhập
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['status' => 'error', 'message' => 'Phiên đăng nhập hết hạn.']);
    exit;
}

// 2.1 LẤY DỮ LIỆU
if ($action == 'get_students') {
    // Lấy full thông tin + trạng thái văn bằng + hồ sơ
    $sql = "SELECT s.*, 
            (SELECT status FROM diplomas WHERE student_code = s.student_code LIMIT 1) as diploma_status,
            (SELECT papers FROM profiles WHERE student_code = s.student_code LIMIT 1) as papers_json 
            FROM students s ORDER BY s.student_code ASC";
    $result = $conn->query($sql);
    echo json_encode($result ? $result->fetch_all(MYSQLI_ASSOC) : []);
}
elseif ($action == 'get_points') {
    $sql = "SELECT * FROM training_points";
    $result = $conn->query($sql);
    echo json_encode($result ? $result->fetch_all(MYSQLI_ASSOC) : []);
}

// 2.2 LƯU ĐIỂM RÈN LUYỆN (Thủ công)
elseif ($action == 'save_points_multi') {
    $code = $input['studentCode'];
    $scores = $input['scores']; 
    
    // Xử lý dữ liệu điểm
    $s1 = ($scores[1]!=='')?$scores[1]:null; $s2 = ($scores[2]!=='')?$scores[2]:null;
    $s3 = ($scores[3]!=='')?$scores[3]:null; $s4 = ($scores[4]!=='')?$scores[4]:null;
    $s5 = ($scores[5]!=='')?$scores[5]:null; $s6 = ($scores[6]!=='')?$scores[6]:null;

    // Tính trung bình
    $total = 0; $count = 0;
    foreach([$s1,$s2,$s3,$s4,$s5,$s6] as $v) { if($v!==null) { $total+=$v; $count++; } }
    $avg = ($count > 0) ? round($total/$count, 2) : null;
    
    // Xếp loại
    $rank = null;
    if ($avg !== null) {
        if ($avg >= 90) $rank = 'Xuất sắc'; elseif ($avg >= 80) $rank = 'Tốt';
        elseif ($avg >= 65) $rank = 'Khá'; elseif ($avg >= 50) $rank = 'Trung bình'; else $rank = 'Kém';
    }

    $sql = "INSERT INTO training_points (student_code, score_1, score_2, score_3, score_4, score_5, score_6, avg_score, rank_level) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
            ON DUPLICATE KEY UPDATE 
            score_1=VALUES(score_1), score_2=VALUES(score_2), score_3=VALUES(score_3), 
            score_4=VALUES(score_4), score_5=VALUES(score_5), score_6=VALUES(score_6), 
            avg_score=VALUES(avg_score), rank_level=VALUES(rank_level)";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("siiiiiiis", $code, $s1, $s2, $s3, $s4, $s5, $s6, $avg, $rank);
    if($stmt->execute()) echo json_encode(['status'=>'success', 'avg'=>$avg]);
    else echo json_encode(['status'=>'error']);
}

// 2.3 LƯU / SỬA SINH VIÊN (Chung cho cả Import và Nhập tay)
elseif ($action == 'save_student' || $action == 'import_students') {
    $students = ($action == 'import_students') ? $input['data'] : [$input];
    $count = 0;

    foreach ($students as $d) {
        $code = $d['studentCode'] ?? null; if (!$code) continue;
        $dob = (!empty($d['dob'])) ? $d['dob'] : null;
        $dd  = (!empty($d['decisionDate'])) ? $d['decisionDate'] : null;

        // Kiểm tra tồn tại để Insert hoặc Update
        $check = $conn->query("SELECT id FROM students WHERE student_code='$code'");
        if ($check->num_rows > 0) {
            $sql = "UPDATE students SET full_name=?, dob=?, class_name=?, gender=?, ethnicity=?, cccd=?, major=?, area=?, subject=?, phone=?, email=?, permanent_address=?, father_name=?, father_phone=?, mother_name=?, mother_phone=?, status=?, debt_period=?, decision_number=?, decision_date=?, decision_reason=? WHERE student_code=?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("ssssssssssssssssssssss", $d['fullName'], $dob, $d['className'], $d['gender'], $d['ethnicity'], $d['cccd'], $d['major'], $d['area'], $d['subject'], $d['phone'], $d['email'], $d['permanentAddress'], $d['fatherName'], $d['fatherPhone'], $d['motherName'], $d['motherPhone'], $d['status'], $d['debtPeriod'], $d['decisionNumber'], $dd, $d['decisionReason'], $code);
        } else {
            $sql = "INSERT INTO students (student_code, full_name, dob, class_name, gender, ethnicity, cccd, major, area, subject, phone, email, permanent_address, father_name, father_phone, mother_name, mother_phone, status, debt_period, decision_number, decision_date, decision_reason) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("ssssssssssssssssssssss", $code, $d['fullName'], $dob, $d['className'], $d['gender'], $d['ethnicity'], $d['cccd'], $d['major'], $d['area'], $d['subject'], $d['phone'], $d['email'], $d['permanentAddress'], $d['fatherName'], $d['fatherPhone'], $d['motherName'], $d['motherPhone'], $d['status'], $d['debtPeriod'], $d['decisionNumber'], $dd, $d['decisionReason']);
        }
        if($stmt->execute()) $count++;
    }
    echo json_encode(['status'=>'success', 'message'=>"Đã xử lý $count hồ sơ."]);
}

// 2.4 XÓA SINH VIÊN
elseif ($action == 'delete_student') { 
    $id = $_GET['id'] ?? 0;
    $conn->query("DELETE FROM students WHERE id=" . intval($id)); 
    echo json_encode(['status'=>'success']); 
}

// 2.5 LƯU TRẠNG THÁI VĂN BẰNG (Thủ công)
elseif ($action == 'save_diploma') { 
    $code = $input['studentCode']; $st = $input['status'];
    $check = $conn->query("SELECT id FROM diplomas WHERE student_code='$code'");
    if($check->num_rows > 0) $conn->query("UPDATE diplomas SET status='$st', updated_at=NOW() WHERE student_code='$code'");
    else $conn->query("INSERT INTO diplomas (student_code, status, updated_at) VALUES ('$code', '$st', NOW())");
    echo json_encode(['status'=>'success']);
}

// 2.6 LƯU HỒ SƠ GIẤY TỜ (Thủ công)
elseif ($action == 'save_profile') {
    $code = $input['studentCode']; $p = json_encode($input['papers'], JSON_UNESCAPED_UNICODE);
    $check = $conn->query("SELECT id FROM profiles WHERE student_code='$code'");
    if($check->num_rows > 0) $conn->query("UPDATE profiles SET papers='$p', updated_at=NOW() WHERE student_code='$code'");
    else $conn->query("INSERT INTO profiles (student_code, papers, updated_at) VALUES ('$code', '$p', NOW())");
    echo json_encode(['status'=>'success']);
}

// 2.7 RESET HỒ SƠ
elseif ($action == 'reset_profile') { 
    $conn->query("DELETE FROM profiles WHERE student_code='" . $_GET['code'] . "'");
    echo json_encode(['status'=>'success']); 
}

// =======================================================================
// [PHẦN 3] CÁC HÀM IMPORT EXCEL (ĐÃ TỐI ƯU)
// =======================================================================

// 3.1 Import Điểm
elseif ($action == 'import_points_excel') {
    $data = $input['data']; $count = 0;
    // Query chuẩn bị sẵn để chạy trong vòng lặp
    $stmt = $conn->prepare("INSERT INTO training_points (student_code, score_1, score_2, score_3, score_4, score_5, score_6, avg_score, rank_level) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?) ON DUPLICATE KEY UPDATE score_1=VALUES(score_1), score_2=VALUES(score_2), score_3=VALUES(score_3), score_4=VALUES(score_4), score_5=VALUES(score_5), score_6=VALUES(score_6), avg_score=VALUES(avg_score), rank_level=VALUES(rank_level)");
    
    foreach ($data as $r) {
        if(!$r['code']) continue;
        // Tính lại điểm trung bình
        $arr = array_filter([$r['k1'], $r['k2'], $r['k3'], $r['k4'], $r['k5'], $r['k6']], function($v){ return $v!=='' && $v!==null; });
        $avg = count($arr) > 0 ? round(array_sum($arr)/count($arr), 2) : null;
        $rank = null;
        if($avg!==null) { if($avg>=90)$rank='Xuất sắc'; elseif($avg>=80)$rank='Tốt'; elseif($avg>=65)$rank='Khá'; elseif($avg>=50)$rank='Trung bình'; else $rank='Kém'; }
        
        $stmt->bind_param("siiiiiiis", $r['code'], $r['k1'], $r['k2'], $r['k3'], $r['k4'], $r['k5'], $r['k6'], $avg, $rank);
        if($stmt->execute()) $count++;
    }
    echo json_encode(['status'=>'success', 'message'=>"Đã nhập điểm cho $count SV"]);
}

// 3.2 Import Văn bằng
elseif ($action == 'import_diploma_excel') {
    $data = $input['data']; $count = 0;
    foreach ($data as $r) {
        if(!$r['code']) continue;
        $check = $conn->query("SELECT id FROM diplomas WHERE student_code='{$r['code']}'");
        if($check->num_rows > 0) $conn->query("UPDATE diplomas SET status='{$r['status']}', updated_at=NOW() WHERE student_code='{$r['code']}'");
        else $conn->query("INSERT INTO diplomas (student_code, status, updated_at) VALUES ('{$r['code']}', '{$r['status']}', NOW())");
        $count++;
    }
    echo json_encode(['status'=>'success', 'message'=>"Đã cập nhật $count văn bằng"]);
}

// 3.3 Import Hồ sơ
elseif ($action == 'import_profile_excel') {
    $data = $input['data']; $count = 0;
    foreach ($data as $r) {
        if(!$r['code']) continue;
        $json = json_encode($r['papers'], JSON_UNESCAPED_UNICODE);
        $check = $conn->query("SELECT id FROM profiles WHERE student_code='{$r['code']}'");
        if($check->num_rows > 0) $conn->query("UPDATE profiles SET papers='$json', updated_at=NOW() WHERE student_code='{$r['code']}'");
        else $conn->query("INSERT INTO profiles (student_code, papers, updated_at) VALUES ('{$r['code']}', '$json', NOW())");
        $count++;
    }
    echo json_encode(['status'=>'success', 'message'=>"Đã cập nhật $count hồ sơ"]);
}

$conn->close();
?>