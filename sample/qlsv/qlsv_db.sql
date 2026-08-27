-- 1. Bảng Users (Quản trị viên)
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    full_name VARCHAR(100),
    role ENUM('truong_phong', 'nhan_vien') DEFAULT 'nhan_vien'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tạo tài khoản mặc định (Pass: 123456)
INSERT INTO users (username, password, full_name, role) VALUES 
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Trưởng Phòng', 'truong_phong'),
('staff', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Nhân Viên', 'nhan_vien');

-- 2. Bảng Sinh viên (Sửa lỗi DEFAULT 'Đang học')
CREATE TABLE IF NOT EXISTS students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_code VARCHAR(50) NOT NULL UNIQUE,
    full_name VARCHAR(100) NOT NULL,
    dob DATE,
    gender VARCHAR(10),
    class_name VARCHAR(50),
    major VARCHAR(100),
    phone VARCHAR(20),
    email VARCHAR(100),
    permanent_address TEXT,
    ethnicity VARCHAR(50),
    cccd VARCHAR(50),
    area VARCHAR(20),
    subject VARCHAR(50),
    father_name VARCHAR(100),
    father_phone VARCHAR(20),
    mother_name VARCHAR(100),
    mother_phone VARCHAR(20),
    status VARCHAR(50) DEFAULT NULL, -- Đã sửa: Bỏ mặc định tiếng Việt
    debt_period VARCHAR(100),
    decision_number VARCHAR(50),
    decision_date DATE,
    decision_reason TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 3. Bảng Điểm rèn luyện
CREATE TABLE IF NOT EXISTS training_points (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_code VARCHAR(50),
    semester VARCHAR(50),
    score INT,
    rank_level VARCHAR(50),
    FOREIGN KEY (student_code) REFERENCES students(student_code) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 4. Bảng Hồ sơ
CREATE TABLE IF NOT EXISTS profiles (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_code VARCHAR(50),
    papers JSON,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (student_code) REFERENCES students(student_code) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 5. Bảng Văn bằng (Sửa lỗi DEFAULT 'Chưa đối chiếu')
CREATE TABLE IF NOT EXISTS diplomas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_code VARCHAR(50),
    status VARCHAR(50) DEFAULT NULL, -- Đã sửa: Bỏ mặc định tiếng Việt
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (student_code) REFERENCES students(student_code) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;