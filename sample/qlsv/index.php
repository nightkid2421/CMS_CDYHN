<?php
ob_start();
error_reporting(0);
ini_set('display_errors', 0);
ini_set('session.save_path', __DIR__ . '/sessions');
ini_set('session.gc_probability', 1);

if(!session_id()) session_start();
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit(); }
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hệ thống Quản lý Sinh viên</title>
    <link rel="icon" type="image/png" href="logo HMC-min.PNG">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <style>
        :root { --sidebar-width: 280px; --header-height: 70px; --text-light: #ecf0f1; --primary: #3498db; }
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Inter', sans-serif; }
        body { background-color: #f4f6f9; display: flex; height: 100vh; overflow: hidden; }
        .sidebar { width: var(--sidebar-width); background: linear-gradient(180deg, #2c3e50 0%, #3498db 100%); color: var(--text-light); display: flex; flex-direction: column; height: 100vh; position: fixed; left: 0; top: 0; z-index: 1000; box-shadow: 4px 0 10px rgba(0,0,0,0.1); }
        .brand { background: rgba(0,0,0,0.2); border-bottom: 1px solid rgba(255,255,255,0.1); color: #fff; font-size: 16px; font-weight: 800; text-transform: uppercase; letter-spacing: 2px; text-align: center; padding: 25px 0; display: flex; align-items: center; justify-content: center; gap: 10px; }
        .menu { flex: 1; overflow-y: auto; padding-top: 20px; }
        .menu-btn { display: flex; align-items: center; padding: 15px 30px; cursor: pointer; transition: 0.3s; color: rgba(255,255,255,0.75); text-decoration: none; border: none; background: none; width: 100%; text-align: left; font-size: 0.95rem; font-weight: 500; border-left: 4px solid transparent; margin-bottom: 5px; }
        .menu-btn i { margin-right: 15px; width: 20px; text-align: center; font-size: 1.1em; }
        .menu-btn:hover, .menu-btn.active { background: rgba(255,255,255,0.1); color: #fff; border-left-color: #00d2d3; padding-left: 35px; }
        .user-panel { padding: 20px; background: rgba(0,0,0,0.2); }
        .logout-btn { display: block; background: rgba(255,107,107,0.15); border: 1px solid rgba(255,107,107,0.4); color: #ffcece; border-radius: 8px; text-align: center; padding: 12px; text-decoration: none; font-weight: 600; margin-top: 10px; transition: 0.3s; }
        .logout-btn:hover { background: #ff4757; color: white; border-color: #ff4757; }
        
        .main-content { margin-left: var(--sidebar-width); flex: 1; display: flex; flex-direction: column; height: 100vh; overflow: hidden; width: calc(100% - var(--sidebar-width)); }
        .top-header { height: var(--header-height); background: white; display: flex; align-items: center; justify-content: space-between; padding: 0 40px; box-shadow: 0 2px 5px rgba(0,0,0,0.05); flex-shrink: 0; }
        .header-actions { display: flex; gap: 10px; align-items: center; } 

        .content-scroll { flex: 1; overflow-y: auto; padding: 30px; }
        .tab-content { display: none; animation: fadeIn 0.3s; } .tab-content.active { display: block; } @keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
        .card { background: white; padding: 25px; border-radius: 12px; box-shadow: 0 5px 20px rgba(0,0,0,0.05); margin-bottom: 20px; }
        .form-row { display: flex; flex-wrap: wrap; gap: 20px; margin-bottom: 15px; }
        .form-group { flex: 1 1 200px; display: flex; flex-direction: column; }
        .form-group label { font-weight: 600; margin-bottom: 8px; font-size: 0.9em; color: #555; }
        .form-group input, .form-group select { padding: 12px; border: 1px solid #e0e0e0; border-radius: 8px; outline: none; }
        .form-group input:focus { border-color: #3498db; box-shadow: 0 0 0 3px rgba(52,152,219,0.1); }
        .btn { padding: 8px 16px; border: none; border-radius: 6px; cursor: pointer; color: white; font-weight: 500; font-size: 0.9em; display: inline-flex; align-items: center; gap: 5px; }
        .btn-primary { background: #3498db; } .btn-success { background: #2ecc71; } .btn-danger { background: #e74c3c; } .btn-warning { background: #f39c12; color: #333; } .btn-info { background: #17a2b8; }
        .data-table { width: 100%; border-collapse: separate; border-spacing: 0; margin-top: 15px; }
        .data-table th { background-color: #f8f9fa; padding: 15px; text-align: left; color: #444; font-weight: 700; border-bottom: 2px solid #eee; white-space: nowrap; }
        .data-table td { padding: 15px; border-bottom: 1px solid #eee; color: #555; vertical-align: middle; }
        .data-table tr:hover { background-color: #fcfcfc; }
        .search-box { width: 100%; padding: 12px; margin-bottom: 15px; border: 1px solid #ddd; border-radius: 8px; font-size: 15px; }
        .pagination { display: flex; justify-content: center; gap: 10px; margin-top: 20px; }
        .pagination button { padding: 8px 15px; border: 1px solid #ddd; background: white; cursor: pointer; border-radius: 4px; }
        .pagination button.active { background: var(--primary); color: white; border-color: var(--primary); }
        .badge { padding: 4px 8px; border-radius: 4px; font-size: 0.85em; color: white; }
        
        .point-cell { font-weight: bold; text-align: center; width: 50px; }
        .avg-cell { font-weight: 800; text-align: center; color: #2980b9; background-color: #ebf5fb; }
        .rank-badge { padding: 5px 10px; border-radius: 20px; font-size: 12px; font-weight: bold; color: white; display: inline-block; min-width: 80px; text-align: center; }
        .rank-xs { background-color: #27ae60; box-shadow: 0 2px 5px rgba(39, 174, 96, 0.3); } 
        .rank-t { background-color: #2ecc71; box-shadow: 0 2px 5px rgba(46, 204, 113, 0.3); } 
        .rank-k { background-color: #f1c40f; color: #333; } 
        .rank-tb { background-color: #e67e22; } 
        .rank-y { background-color: #e74c3c; box-shadow: 0 2px 5px rgba(231, 76, 60, 0.3); }
        .hidden-file { display: none; }
    </style>
</head>
<body>

    <div class="sidebar">
        <div class="brand"><img src="logo HMC-min.PNG" alt="Logo HMC" style="width: 60px; height: 60px; filter: drop-shadow(0 4px 6px rgba(0,0,0,0.1));"><div><div style="line-height: 1.2;">QUẢN LÝ SV</div><div style="font-size: 0.6em; opacity: 0.8; letter-spacing: 1px;">CAO ĐẲNG Y HN</div></div></div>
        <div class="menu">
            <button class="menu-btn active" onclick="openTab('student-entry')"><i class="fa-solid fa-user-pen"></i> Nhập liệu Sinh viên</button>
            <button class="menu-btn" onclick="openTab('global-search-tab')"><i class="fa-solid fa-magnifying-glass"></i> Tra cứu & Danh sách</button>
            <button class="menu-btn" onclick="openTab('training-points')"><i class="fa-solid fa-star"></i> Điểm Rèn luyện</button>
            <button class="menu-btn" onclick="openTab('special-cases')"><i class="fa-solid fa-triangle-exclamation"></i> Trường hợp Đặc biệt</button>
            <button class="menu-btn" onclick="openTab('diploma-verification')"><i class="fa-solid fa-certificate"></i> Đối chiếu Văn bằng</button>
            <button class="menu-btn" onclick="openTab('student-profiles')"><i class="fa-solid fa-folder-open"></i> Hồ sơ Giấy tờ</button>
            <button class="menu-btn" onclick="openTab('import-export')"><i class="fa-solid fa-file-csv"></i> Nhập/Xuất Excel</button>
            <button class="menu-btn" onclick="openTab('reports')"><i class="fa-solid fa-chart-pie"></i> Báo cáo Thống kê</button>
        </div>
        <div class="user-panel">
            <div style="font-size: 0.9em; opacity: 0.9;">Xin chào:</div><div style="font-weight: bold; font-size: 1.1em; margin-bottom: 10px;"><?php echo $_SESSION['full_name']; ?></div>
            <a href="logout.php" class="logout-btn"><i class="fa-solid fa-right-from-bracket"></i> Đăng xuất</a>
        </div>
    </div>

    <div class="main-content">
        <div class="top-header">
            <div>
                <h2 id="page-title" style="color: #2c3e50; font-weight: 700; margin-bottom: 0;">Nhập liệu Sinh viên</h2>
                <span style="color: #7f8c8d; font-size: 0.9em;"><i class="fa-regular fa-calendar"></i> Hôm nay: <?php echo date("d/m/Y"); ?></span>
            </div>
            <div id="header-actions" class="header-actions"></div>
        </div>

        <div class="content-scroll">
            
            <div id="student-entry" class="tab-content active">
                <div class="card">
                    <form id="student-form">
                        <input type="hidden" id="student-id">
                        <h4 style="margin-bottom: 20px; color: #3498db; border-left: 4px solid #3498db; padding-left: 10px;">1. Thông tin Cá nhân</h4>
                        <div class="form-row">
                            <div class="form-group"><label>Mã SV (*)</label><input type="text" id="student-code" required placeholder="Nhập mã SV..."></div>
                            <div class="form-group"><label>Họ và Tên (*)</label><input type="text" id="full-name" required placeholder="Nhập họ tên..."></div>
                            <div class="form-group"><label>Ngày sinh</label><input type="date" id="dob"></div>
                            <div class="form-group"><label>Giới tính</label><select id="gender"><option value="Nam">Nam</option><option value="Nữ">Nữ</option></select></div>
                            <div class="form-group"><label>Dân tộc</label><input type="text" id="ethnicity"></div>
                            <div class="form-group"><label>CCCD</label><input type="text" id="cccd"></div>
                        </div>
                        <h4 style="margin-bottom: 20px; margin-top: 25px; color: #3498db; border-left: 4px solid #3498db; padding-left: 10px;">2. Thông tin Đào tạo & Liên hệ</h4>
                        <div class="form-row">
                            <div class="form-group"><label>Lớp (*)</label><input type="text" id="class-name" required></div>
                            <div class="form-group"><label>Ngành học</label><input type="text" id="major"></div>
                            <div class="form-group"><label>Khu vực</label><input type="text" id="area"></div>
                            <div class="form-group"><label>Đối tượng</label><input type="text" id="subject"></div>
                            <div class="form-group"><label>SĐT</label><input type="text" id="phone"></div>
                            <div class="form-group"><label>Email</label><input type="text" id="email"></div>
                            <div class="form-group" style="flex:100%"><label>Địa chỉ thường trú</label><input type="text" id="permanent-address"></div>
                        </div>
                        <h4 style="margin-bottom: 20px; margin-top: 25px; color: #3498db; border-left: 4px solid #3498db; padding-left: 10px;">3. Thông tin Gia đình</h4>
                        <div class="form-row">
                            <div class="form-group"><label>Họ tên Bố</label><input type="text" id="father-name"></div>
                            <div class="form-group"><label>SĐT Bố</label><input type="text" id="father-phone"></div>
                            <div class="form-group"><label>Họ tên Mẹ</label><input type="text" id="mother-name"></div>
                            <div class="form-group"><label>SĐT Mẹ</label><input type="text" id="mother-phone"></div>
                        </div>
                        <h4 style="margin-bottom: 20px; margin-top: 25px; color: #3498db; border-left: 4px solid #3498db; padding-left: 10px;">4. Tình trạng Học tập</h4>
                        <div class="form-row" style="background: #fff9db; padding: 20px; border-radius: 8px; border: 1px solid #ffe066;">
                            <div class="form-group">
                                <label>Trạng thái</label>
                                <select id="status" onchange="toggleStatusFields()">
                                    <option value="Đang học">Đang học</option>
                                    <option value="Nợ học phí">Nợ học phí</option>
                                    <option value="Bảo lưu">Bảo lưu</option>
                                    <option value="Bỏ học">Bỏ học</option>
                                    <option value="Buộc thôi học">Buộc thôi học</option>
                                    <option value="Chuyển khóa">Chuyển khóa</option>
                                </select>
                            </div>
                            <div class="form-group" id="debt-field" style="display:none"><label>Kỳ nợ</label><input type="text" id="debt-period"></div>
                            <div class="form-group" id="decision-num-field" style="display:none"><label>Số QĐ</label><input type="text" id="decision-number"></div>
                            <div class="form-group" id="decision-date-field" style="display:none"><label>Ngày QĐ</label><input type="date" id="decision-date"></div>
                            <div class="form-group" id="decision-reason-field" style="display:none; flex:2"><label>Lý do</label><input type="text" id="decision-reason"></div>
                        </div>
                        <div style="margin-top:30px; text-align: right;">
    <button type="button" class="btn btn-secondary" id="back-btn" onclick="backToClassList()" style="display:none; margin-right: 10px; background: #95a5a6;">
        <i class="fa-solid fa-arrow-left"></i> Quay lại DS Lớp
    </button>
    
    <button type="button" class="btn btn-warning" id="reset-btn" onclick="resetForm()">Reset</button>
    <button type="submit" class="btn btn-primary" id="save-btn">Lưu Sinh viên</button>
</div>
                    </form>
                </div>
            </div>

            <div id="global-search-tab" class="tab-content">
                <div class="card">
                    <div class="form-row" style="align-items: flex-end; margin-bottom: 15px;">
                        <div class="form-group" style="max-width: 250px;">
                            <label><i class="fa-solid fa-filter"></i> Lọc theo Lớp:</label>
                            <select id="class-filter-global" onchange="renderGlobalSearch(1)"></select>
                        </div>
                        <div class="form-group" style="flex: 2;">
                            <label>Tìm kiếm:</label>
                            <input type="text" class="search-box" id="global-search-input" style="margin-bottom:0" placeholder="🔍 Nhập Tên, Mã SV, SĐT, Email... để tìm" onkeyup="renderGlobalSearch(1)">
                        </div>
                    </div>
                    
                    <div style="overflow-x:auto;">
                        <table class="data-table" id="global-search-table">
                            <thead><tr><th>Mã SV</th><th>Họ tên</th><th>Lớp</th><th>SĐT</th><th>Email</th><th>Địa chỉ</th><th>Tình trạng</th><th>Thao tác</th></tr></thead>
                            <tbody></tbody>
                        </table>
                    </div>
                    <div id="search-info" style="margin-top:15px; text-align:right; font-weight:bold; color:#666;"></div>
                    <div id="pagination" class="pagination"></div>
                </div>
            </div>

            <div id="training-points" class="tab-content">
                <div class="card">
                    <div class="form-row" style="align-items: flex-end; margin-bottom: 20px;">
                        <div class="form-group" style="flex: 1;">
                            <label><i class="fa-solid fa-filter"></i> Chọn Lớp để nhập điểm:</label>
                            <select id="class-filter" style="font-weight:bold; color:#3498db; cursor:pointer;" onchange="renderTrainingTable()">
                                <option value="">-- Chọn lớp --</option>
                            </select>
                        </div>
                        <div class="form-group" style="flex: 2;">
                            <label>Tìm kiếm nhanh trong lớp:</label>
                            <input type="text" id="point-search-in-class" placeholder="Gõ tên hoặc mã SV..." onkeyup="renderTrainingTable()">
                        </div>
                    </div>

                    <div style="overflow-x:auto;">
                        <table class="data-table" id="points-table">
                            <thead>
                                <tr>
                                    <th style="width: 8%;">Mã SV</th>
                                    <th style="width: 15%;">Họ tên</th>
                                    <th>Ngày sinh</th>
                                    <th class="point-cell">K1</th>
                                    <th class="point-cell">K2</th>
                                    <th class="point-cell">K3</th>
                                    <th class="point-cell">K4</th>
                                    <th class="point-cell">K5</th>
                                    <th class="point-cell">K6</th>
                                    <th class="avg-cell">TB</th>
                                    <th style="width: 100px; text-align: center;">Xếp loại</th> <th style="text-align: center;">Thao tác</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr><td colspan="13" style="text-align:center; padding: 20px;">Vui lòng chọn lớp để hiển thị danh sách</td></tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div id="special-cases" class="tab-content">
                <div class="card">
                    <div class="form-row">
                        <div class="form-group">
                            <select id="filter-special" onchange="renderSpecialTable()" style="padding:12px;">
                                <option value="all">-- Lọc theo trạng thái --</option>
                                <option value="Nợ học phí">Nợ học phí</option>
                                <option value="Bảo lưu">Bảo lưu</option>
                                <option value="Bỏ học">Bỏ học</option>
                            </select>
                        </div>
                        <div class="form-group" style="flex:2">
                            <input type="text" class="search-box" id="search-special" style="margin-bottom:0" placeholder="🔍 Tìm kiếm trong danh sách đặc biệt..." onkeyup="renderSpecialTable()">
                        </div>
                    </div>
                    <table class="data-table" id="special-table">
                        <thead><tr><th>Mã SV</th><th>Họ tên</th><th>Lớp</th><th>Tình trạng</th><th>Chi tiết</th></tr></thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>

            <div id="diploma-verification" class="tab-content">
                <div class="card">
                    <div class="form-row" style="align-items: flex-end; margin-bottom: 15px;">
                        <div class="form-group"><label>Lọc Lớp:</label><select id="class-filter-diploma" onchange="renderDiplomaTable(1)"></select></div>
                        <div class="form-group" style="flex:2"><input type="text" id="search-diploma" placeholder="Tìm kiếm..." onkeyup="renderDiplomaTable(1)"></div>
                    </div>
                    <table class="data-table" id="diploma-table"><thead><tr><th>Mã SV</th><th>Họ tên</th><th>Ngày sinh</th><th>Lớp</th><th>Trạng thái Văn bằng</th><th>Thao tác</th></tr></thead><tbody></tbody></table>
                    <div id="diploma-info" style="margin-top:15px; text-align:right;"></div>
                    <div id="pagination-diploma" class="pagination"></div>
                </div>
            </div>

            <div id="student-profiles" class="tab-content">
                <div class="card">
                    <div class="form-row" style="align-items: flex-end; margin-bottom: 15px;">
                        <div class="form-group"><label>Lọc Lớp:</label><select id="class-filter-profile" onchange="renderProfileTable(1)"></select></div>
                        <div class="form-group" style="flex:2"><input type="text" id="search-profile" placeholder="Tìm kiếm..." onkeyup="renderProfileTable(1)"></div>
                    </div>
                    <div style="overflow-x:auto;">
                    <table class="data-table" id="profile-table">
                        <thead><tr><th>Mã SV</th><th>Họ tên</th><th>Ngày sinh</th><th>Bằng TN</th><th>Học bạ</th><th>Giấy khai sinh</th><th>CCCD</th><th>Sơ yếu lý lịch</th><th>Thao tác</th></tr></thead>
                        <tbody></tbody>
                    </table>
                    </div>
                    <div id="profile-info" style="margin-top:15px; text-align:right;"></div>
                    <div id="pagination-profile" class="pagination"></div>
                </div>
            </div>

            <div id="import-export" class="tab-content">
                <div class="form-row">
                    <div class="card" style="flex:1; text-align: center; border-top: 4px solid #3498db;">
                        <h3><i class="fa-solid fa-file-import" style="font-size: 2em; color: #3498db; margin-bottom: 10px;"></i><br>Nhập từ Excel</h3>
                        <p style="margin: 15px 0; color: #666;">Chọn file Excel theo mẫu để nhập dữ liệu hàng loạt.</p>
                        <input type="file" id="excel-file" accept=".xlsx" style="margin-bottom: 15px;">
                        <br><button class="btn btn-primary" onclick="processImport()">Bắt đầu Nhập File</button>
                    </div>
                    <div class="card" style="flex:1; text-align: center; border-top: 4px solid #2ecc71;">
                        <h3><i class="fa-solid fa-file-export" style="font-size: 2em; color: #2ecc71; margin-bottom: 10px;"></i><br>Xuất ra Excel</h3>
                        <p style="margin: 15px 0; color: #666;">Tải xuống danh sách sinh viên hiện tại.</p>
                        <br><button class="btn btn-success" onclick="exportToExcel()">Xuất Danh sách SV</button>
                    </div>
                </div>
            </div>

            <div id="reports" class="tab-content">
                <div class="card">
                    <h3>Thống kê Tổng hợp</h3>
                    <div id="report-content" style="margin-top: 20px;">Loading...</div>
                </div>
            </div>
        </div> 
    </div>

    <div id="point-modal" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.5); z-index: 2000;">
        <div style="background:white; width:500px; margin: 50px auto; padding:25px; border-radius:12px;">
            <h4 style="margin-bottom: 20px; text-align: center; border-bottom: 2px solid #3498db; padding-bottom: 10px;">Nhập Điểm Rèn Luyện<br><span id="modal-pt-name" style="font-size: 0.8em; color: #555;"></span></h4>
            <input type="hidden" id="modal-pt-code">
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                <div class="form-group"><label>Kỳ 1</label><input type="number" id="pt-sem-1" class="sem-input" min="0" max="100"></div>
                <div class="form-group"><label>Kỳ 2</label><input type="number" id="pt-sem-2" class="sem-input" min="0" max="100"></div>
                <div class="form-group"><label>Kỳ 3</label><input type="number" id="pt-sem-3" class="sem-input" min="0" max="100"></div>
                <div class="form-group"><label>Kỳ 4</label><input type="number" id="pt-sem-4" class="sem-input" min="0" max="100"></div>
                <div class="form-group"><label>Kỳ 5</label><input type="number" id="pt-sem-5" class="sem-input" min="0" max="100"></div>
                <div class="form-group"><label>Kỳ 6</label><input type="number" id="pt-sem-6" class="sem-input" min="0" max="100"></div>
            </div>
            <div style="text-align:right; margin-top: 25px;">
                <button class="btn btn-primary" onclick="savePointsMulti()">Lưu Điểm</button>
                <button class="btn btn-danger" onclick="document.getElementById('point-modal').style.display='none'">Đóng</button>
            </div>
        </div>
    </div>

    <div id="profile-modal" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.5); z-index: 2000;">
        <div style="background:white; width:450px; margin: 50px auto; padding:25px; border-radius:12px; box-shadow: 0 5px 25px rgba(0,0,0,0.2);">
            <h4 style="margin-bottom: 15px; border-bottom: 1px solid #eee; padding-bottom: 10px;">Cập nhật Hồ sơ: <span id="modal-sv-name" style="color:#3498db;"></span></h4>
            <input type="hidden" id="modal-sv-code">
            <div id="paper-list" style="max-height:300px; overflow-y:auto; margin:15px 0;"></div>
            <div style="display: flex; justify-content: space-between;">
                <button class="btn btn-warning" onclick="resetProfile()"><i class="fa-solid fa-rotate-right"></i> Reset</button>
                <div><button class="btn btn-primary" onclick="saveProfile()">Lưu lại</button><button class="btn btn-danger" onclick="document.getElementById('profile-modal').style.display='none'">Đóng</button></div>
            </div>
        </div>
    </div>

<script>
// --- THÊM BIẾN LƯU LỚP ĐANG SỬA ---
let EDITING_CLASS = ''; 

// --- HÀM QUAY LẠI DANH SÁCH LỚP ---
function backToClassList() {
    // 1. Chuyển về tab tra cứu
    openTab('global-search-tab');
    
    // 2. Nếu có lớp đang sửa, set lại bộ lọc và tìm kiếm lại
    if (EDITING_CLASS) {
        const filterSelect = document.getElementById('class-filter-global');
        if(filterSelect) {
            filterSelect.value = EDITING_CLASS;
            // Gọi hàm render để hiển thị danh sách lớp đó
            renderGlobalSearch(1); 
        }
    }
    // Reset lại form về trạng thái thêm mới để lần sau vào không bị lỗi
    resetForm();
}

// --- HÀM RESET FORM (Để ẩn nút Quay lại khi thêm mới) ---
function resetForm() {
    document.getElementById('student-form').reset();
    document.getElementById('student-id').value = '';
    document.getElementById('student-code').readOnly = false;
    document.getElementById('save-btn').textContent = "Lưu Sinh viên";
    document.getElementById('save-btn').classList.remove('btn-success');
    document.getElementById('save-btn').classList.add('btn-primary');
    
    // Ẩn nút quay lại, hiện nút reset
    document.getElementById('back-btn').style.display = 'none';
    document.getElementById('reset-btn').style.display = 'inline-block';
    
    EDITING_CLASS = ''; // Xóa biến nhớ lớp
    toggleStatusFields(); // Ẩn các trường điều kiện nợ/bảo lưu
}
    let STUDENTS = []; 
    let POINTS = [];   
    const REQUIRED_PAPERS = ['Bằng tốt nghiệp', 'Học bạ', 'Giấy khai sinh', 'CCCD', 'Sơ yếu lý lịch'];
    const ROWS_PER_PAGE_MAIN = 60; 
    const ROWS_PER_PAGE_COMMON = 50; 
    let PAGE_SEARCH = 1; let PAGE_DIPLOMA = 1; let PAGE_PROFILE = 1;

    const TAB_CONFIG = {
        'student-entry': { title: 'Nhập liệu Sinh viên', html: '' },
        'global-search-tab': { title: 'Tra cứu & Danh sách Sinh viên', html: '' },
        'training-points': {
            title: 'Quản lý Điểm Rèn Luyện',
            html: `
                <input type="file" id="excel-points" class="hidden-file" accept=".xlsx" onchange="importPointsExcel()">
                <button class="btn btn-warning" onclick="document.getElementById('excel-points').click()"><i class="fa-solid fa-file-import"></i> Nhập Điểm</button>
                <button class="btn btn-success" onclick="exportPointsExcel()"><i class="fa-solid fa-file-excel"></i> Xuất điểm </button>
            `
        },
        'special-cases': { title: 'Danh sách Trường hợp Đặc biệt', html: '' },
        'diploma-verification': {
            title: 'Đối chiếu & Quản lý Văn bằng',
            html: `
                <input type="file" id="excel-diploma" class="hidden-file" accept=".xlsx" onchange="importDiplomaExcel()">
                <button class="btn btn-warning" onclick="document.getElementById('excel-diploma').click()"><i class="fa-solid fa-file-import"></i> Nhập</button>
                <button class="btn btn-success" onclick="exportDiplomaExcel()"><i class="fa-solid fa-file-excel"></i> Xuất Excel</button>
            `
        },
        'student-profiles': {
            title: 'Quản lý Hồ sơ Giấy tờ',
            html: `
                 <input type="file" id="excel-profile" class="hidden-file" accept=".xlsx" onchange="importProfileExcel()">
                <button class="btn btn-warning" onclick="document.getElementById('excel-profile').click()"><i class="fa-solid fa-file-import"></i> Nhập </button>
                <button class="btn btn-success" onclick="exportProfileExcel()"><i class="fa-solid fa-file-excel"></i> Xuất Excel</button>
            `
        },
        'import-export': { title: 'Nhập & Xuất Dữ liệu Tổng hợp', html: '' },
        'reports': { title: 'Báo cáo & Thống kê', html: '' }
    };

    async function api(action, data = null) {
        try {
            const opts = data ? { method: 'POST', body: JSON.stringify(data) } : {};
            const res = await fetch('api.php?action=' + action, opts);
            const text = await res.text();
            try { return JSON.parse(text); } catch { console.warn(text); return null; }
        } catch { alert("Mất kết nối!"); return null; }
    }

    window.onload = async function() { 
        await loadData(); 
        const lastTab = localStorage.getItem('activeTab') || 'student-entry';
        openTab(lastTab); 
    };

    async function loadData() {
        const [sv, pt] = await Promise.all([api('get_students'), api('get_points')]);
        STUDENTS = sv || []; POINTS = pt || [];
        updateClassDropdown();
    }

    function updateClassDropdown() {
        const classes = [...new Set(STUDENTS.map(s => s.class_name).filter(c => c))].sort();
        // Cập nhật tất cả các dropdown lọc lớp (bao gồm cả Tab Tra Cứu)
        const ids = ['class-filter', 'class-filter-diploma', 'class-filter-profile', 'class-filter-global'];
        ids.forEach(id => {
            const select = document.getElementById(id);
            if(select) {
                const current = select.value;
                select.innerHTML = '<option value="">-- Chọn lớp --</option>';
                classes.forEach(c => select.innerHTML += `<option value="${c}">${c}</option>`);
                if(current) select.value = current;
            }
        });
    }

    function openTab(id) {
        localStorage.setItem('activeTab', id);
        document.querySelectorAll('.tab-content').forEach(e => e.classList.remove('active'));
        document.getElementById(id).classList.add('active');
        document.querySelectorAll('.menu-btn').forEach(e => e.classList.remove('active'));
        const activeBtn = Array.from(document.querySelectorAll('.menu-btn')).find(b => b.getAttribute('onclick').includes(id));
        if (activeBtn) activeBtn.classList.add('active');

        const config = TAB_CONFIG[id];
        if (config) {
            document.getElementById('page-title').textContent = config.title;
            document.getElementById('header-actions').innerHTML = config.html;
        }

        if(id=='global-search-tab') renderGlobalSearch(PAGE_SEARCH);
        if(id=='training-points') {
            const currentClass = document.getElementById('class-filter').value;
            if(currentClass) renderTrainingTable();
        }
        if(id=='special-cases') renderSpecialTable();
        if(id=='diploma-verification') renderDiplomaTable(PAGE_DIPLOMA);
        if(id=='student-profiles') renderProfileTable(PAGE_PROFILE);
        if(id=='reports') renderReport();
    }

    // --- SEARCH (ĐÃ CẬP NHẬT LỌC LỚP) ---
    function renderGlobalSearch(p=1) { 
        PAGE_SEARCH = p;
        const tb = document.querySelector('#global-search-table tbody'); tb.innerHTML='';
        const term = document.getElementById('global-search-input').value.toLowerCase().trim();
        const cls = document.getElementById('class-filter-global').value; // Lấy lớp đã chọn

        let data = STUDENTS.filter(s => {
             // 1. Lọc theo lớp (nếu có chọn)
            if (cls && s.class_name !== cls) return false;
            // 2. Tìm kiếm
            return !term || Object.values(s).join(' ').toLowerCase().includes(term);
        });

        const totalPages = Math.ceil(data.length/ROWS_PER_PAGE_MAIN);
        if(PAGE_SEARCH > totalPages && totalPages > 0) PAGE_SEARCH = totalPages;
        
        data.slice((PAGE_SEARCH-1)*ROWS_PER_PAGE_MAIN, PAGE_SEARCH*ROWS_PER_PAGE_MAIN).forEach(s => {
            let st = s.status=='Đang học'?'#2ecc71':'#e74c3c';
            // Sửa lại cột Thao tác: Dùng Flexbox để nút nằm ngang
            tb.innerHTML += `<tr><td>${s.student_code}</td><td style="font-weight:bold;color:#2c3e50">${s.full_name}</td><td>${s.class_name}</td><td>${s.phone||'-'}</td><td>${s.email||'-'}</td><td>${s.permanent_address||'-'}</td><td><span class="badge" style="background:${st}">${s.status}</span></td><td><div style="display:flex; gap:5px; justify-content:center;"><button class="btn btn-info" onclick="editSV('${s.student_code}')" title="Sửa">✏️</button><button class="btn btn-danger" onclick="delSV(${s.id})" title="Xóa">🗑️</button></div></td></tr>`;
        });
        document.getElementById('search-info').innerText = `Hiển thị ${tb.rows.length} / ${data.length} kết quả`;
        renderPagination(data.length, ROWS_PER_PAGE_MAIN, PAGE_SEARCH, 'pagination', renderGlobalSearch);
    }

    // --- CÁC HÀM XỬ LÝ NGÀY THÁNG CHUẨN ---
    function formatDate(dateString) {
        if (!dateString) return '';
        const p = dateString.split('-');
        if (p.length === 3) return `${p[2]}/${p[1]}/${p[0]}`;
        return dateString;
    }

    function standardizeDate(input) {
        if (!input) return null;
        if (typeof input === 'number') {
            const date = new Date(Math.round((input - 25569) * 86400 * 1000));
            const y = date.getFullYear();
            const m = String(date.getMonth() + 1).padStart(2, '0');
            const d = String(date.getDate()).padStart(2, '0');
            return `${y}-${m}-${d}`;
        }
        if (typeof input === 'string') {
            input = input.trim();
            if (input.includes('/')) {
                const p = input.split('/');
                if (p.length === 3) {
                    const d = p[0].padStart(2, '0');
                    const m = p[1].padStart(2, '0');
                    const y = p[2];
                    return `${y}-${m}-${d}`;
                }
            }
            if (input.includes('-') && input.length === 10) return input;
        }
        return null;
    }

    // --- DIPLOMA (Đã cập nhật xuất file chia sheet & import ngược) ---
    function renderDiplomaTable(p=1) {
        PAGE_DIPLOMA = p;
        const term = document.getElementById('search-diploma').value.toLowerCase();
        const clsElem = document.getElementById('class-filter-diploma');
        const cls = clsElem ? clsElem.value : '';
        const tb = document.querySelector('#diploma-table tbody'); tb.innerHTML='';
        let data = STUDENTS.filter(s => {
            if (cls && s.class_name !== cls) return false;
            const match = !term || s.student_code.includes(term) || s.full_name.toLowerCase().includes(term);
            return match;
        });
        const totalPages = Math.ceil(data.length/ROWS_PER_PAGE_COMMON);
        if(PAGE_DIPLOMA > totalPages && totalPages > 0) PAGE_DIPLOMA = totalPages;
        data.slice((PAGE_DIPLOMA-1)*ROWS_PER_PAGE_COMMON, PAGE_DIPLOMA*ROWS_PER_PAGE_COMMON).forEach(s=>{
            const st = s.diploma_status || 'Chưa đối chiếu';
            const btn = st=='Đã đối chiếu' ? `<button class="btn btn-warning" onclick="upDip('${s.student_code}','Chưa đối chiếu')">Hủy</button>` : `<button class="btn btn-success" onclick="upDip('${s.student_code}','Đã đối chiếu')">Xác nhận</button>`;
            const badge = st=='Đã đối chiếu' ? '<span class="badge" style="background:#2ecc71">Đã xác nhận</span>' : '<span class="badge" style="background:#95a5a6">Chưa</span>';
            tb.innerHTML += `<tr><td>${s.student_code}</td><td>${s.full_name}</td><td>${formatDate(s.dob)}</td><td>${s.class_name||'-'}</td><td>${badge}</td><td>${btn}</td></tr>`;
        });
        document.getElementById('diploma-info').innerText = `Hiển thị ${tb.rows.length} / ${data.length} kết quả`;
        renderPagination(data.length, ROWS_PER_PAGE_COMMON, PAGE_DIPLOMA, 'pagination-diploma', renderDiplomaTable);
    }
    
    function exportDiplomaExcel() {
        if (STUDENTS.length === 0) return alert("Không có dữ liệu để xuất!");
        const wb = XLSX.utils.book_new();
        const classes = [...new Set(STUDENTS.map(s => s.class_name).filter(c => c))].sort();
        let hasData = false;
        classes.forEach(cls => {
            const list = STUDENTS.filter(s => s.class_name === cls).map(s => ({
                "Mã SV": s.student_code, "Họ tên": s.full_name, "Ngày sinh": formatDate(s.dob),
                "Lớp": s.class_name, "Trạng thái": s.diploma_status || "Chưa đối chiếu"
            }));
            if (list.length > 0) {
                hasData = true;
                const ws = XLSX.utils.json_to_sheet(list);
                ws['!cols'] = [{wch:15}, {wch:25}, {wch:12}, {wch:10}, {wch:20}];
                const sheetName = cls.replace(/[\\/?*[\]]/g, "").substring(0, 31) || "Lop_Khac";
                XLSX.utils.book_append_sheet(wb, ws, sheetName);
            }
        });
        if (!hasData) return alert("Không tìm thấy dữ liệu lớp học nào.");
        XLSX.writeFile(wb, "Trang_Thai_Van_Bang_Theo_Lop.xlsx");
    }

    function importDiplomaExcel() {
        const file = document.getElementById('excel-diploma').files[0];
        if (!file) return alert("Vui lòng chọn file Excel!");
        const reader = new FileReader();
        reader.onload = async (e) => {
            try {
                const wb = XLSX.read(e.target.result, { type: 'array' });
                let allData = [];
                wb.SheetNames.forEach(sheetName => {
                    const rows = XLSX.utils.sheet_to_json(wb.Sheets[sheetName]);
                    rows.forEach(r => {
                        const code = r['Mã SV'] || r['Ma SV'] || r['Student Code'];
                        const status = r['Trạng thái'] || r['Trang thai'] || r['Status'];
                        if (code) allData.push({ code: code, status: status || 'Chưa đối chiếu' });
                    });
                });
                if (allData.length === 0) return alert("File không có dữ liệu hoặc sai tên cột 'Mã SV'.");
                if (confirm(`Tìm thấy ${allData.length} sinh viên từ ${wb.SheetNames.length} sheet.\nTiến hành cập nhật?`)) {
                    await api('import_diploma_excel', { data: allData });
                    alert("Đã cập nhật trạng thái văn bằng thành công!");
                    document.getElementById('excel-diploma').value = ''; 
                    await loadData();
                    renderDiplomaTable(PAGE_DIPLOMA);
                }
            } catch (err) { alert("Lỗi file Excel: " + err.message); }
        };
        reader.readAsArrayBuffer(file);
    }
    
    async function upDip(c,s) { if(confirm(`Đổi trạng thái thành: ${s}?`)) { await api('save_diploma',{studentCode:c,status:s}); await loadData(); renderDiplomaTable(PAGE_DIPLOMA); } }

    // --- PROFILE (Đã cập nhật xuất file chia sheet & import ngược) ---
    function renderProfileTable(p=1) {
        PAGE_PROFILE = p;
        const term = document.getElementById('search-profile').value.toLowerCase().trim();
        const clsElem = document.getElementById('class-filter-profile');
        const cls = clsElem ? clsElem.value : '';
        const tbody = document.querySelector('#profile-table tbody'); tbody.innerHTML = '';
        let data = STUDENTS.filter(s => {
            if (cls && s.class_name !== cls) return false;
            return !term || s.student_code.includes(term) || s.full_name.toLowerCase().includes(term);
        });
        const totalPages = Math.ceil(data.length/ROWS_PER_PAGE_COMMON);
        if(PAGE_PROFILE > totalPages && totalPages > 0) PAGE_PROFILE = totalPages;
        data.slice((PAGE_PROFILE-1)*ROWS_PER_PAGE_COMMON, PAGE_PROFILE*ROWS_PER_PAGE_COMMON).forEach(s => {
            let papersData = {}; try { papersData = JSON.parse(s.papers_json || '{}'); } catch(e) {}
            let details = []; let isComplete = true;
            REQUIRED_PAPERS.forEach(p => {
                const val = papersData[p];
                if (val === 'Bản chính' || val === 'Bản sao') {} 
                else if (val === 'Photo') { details.push(`${p}: <b style="color:orange">Bản Photo</b>`); isComplete = false; } 
                else { details.push(`${p}: <b style="color:red">Chưa có</b>`); isComplete = false; }
            });
            let statusHtml = isComplete ? '<span class="badge" style="background:#2ecc71">Đủ hồ sơ</span>' : `<div style="font-size:0.9em;">${details.join('<br>')}</div>`;
            tbody.innerHTML += `<tr><td>${s.student_code}</td><td style="font-weight:bold;">${s.full_name}</td><td>${formatDate(s.dob)}</td><td>${s.class_name || '-'}</td><td>${statusHtml}</td><td><button class="btn btn-info" onclick="openProfileModal('${s.student_code}', '${s.full_name}')">Cập nhật</button></td></tr>`;
        });
        document.getElementById('profile-info').innerText = `Hiển thị ${tbody.rows.length} / ${data.length} kết quả`;
        renderPagination(data.length, ROWS_PER_PAGE_COMMON, PAGE_PROFILE, 'pagination-profile', renderProfileTable);
    }
    
    function exportProfileExcel() {
        if (STUDENTS.length === 0) return alert("Không có dữ liệu!");
        const wb = XLSX.utils.book_new();
        const classes = [...new Set(STUDENTS.map(s => s.class_name).filter(c => c))].sort();
        let hasData = false;
        classes.forEach(cls => {
            const list = STUDENTS.filter(s => s.class_name === cls).map(s => {
                let p = {}; try { p = JSON.parse(s.papers_json || '{}'); } catch (e) {}
                let row = { "Mã SV": s.student_code, "Họ tên": s.full_name, "Ngày sinh": formatDate(s.dob), "Lớp": s.class_name };
                REQUIRED_PAPERS.forEach(k => row[k] = p[k] || "Thiếu");
                return row;
            });
            if (list.length > 0) {
                hasData = true;
                const ws = XLSX.utils.json_to_sheet(list);
                ws['!cols'] = [{wch:15}, {wch:25}, {wch:12}, {wch:10}, {wch:15}, {wch:15}, {wch:15}, {wch:15}, {wch:15}];
                const sheetName = cls.replace(/[\\/?*[\]]/g, "").substring(0, 31) || "Lop_Khac";
                XLSX.utils.book_append_sheet(wb, ws, sheetName);
            }
        });
        if (!hasData) return alert("Không tìm thấy dữ liệu.");
        XLSX.writeFile(wb, "Ho_So_Giay_To_Theo_Lop.xlsx");
    }

    function importProfileExcel() {
        const file = document.getElementById('excel-profile').files[0];
        if (!file) return alert("Vui lòng chọn file Excel!");
        const reader = new FileReader();
        reader.onload = async (e) => {
            try {
                const wb = XLSX.read(e.target.result, { type: 'array' });
                let allData = [];
                wb.SheetNames.forEach(sheetName => {
                    const rows = XLSX.utils.sheet_to_json(wb.Sheets[sheetName]);
                    rows.forEach(r => {
                        const code = r['Mã SV'] || r['Ma SV'];
                        if (code) {
                            let papers = {};
                            REQUIRED_PAPERS.forEach(k => { if (r[k] !== undefined) papers[k] = r[k]; });
                            allData.push({ code: code, papers: papers });
                        }
                    });
                });
                if (allData.length === 0) return alert("File không hợp lệ (Thiếu cột Mã SV).");
                if (confirm(`Tìm thấy hồ sơ của ${allData.length} sinh viên.\nTiến hành cập nhật?`)) {
                    await api('import_profile_excel', { data: allData });
                    alert("Đã cập nhật hồ sơ giấy tờ thành công!");
                    document.getElementById('excel-profile').value = '';
                    await loadData();
                    renderProfileTable(PAGE_PROFILE);
                }
            } catch (err) { alert("Lỗi xử lý file: " + err.message); }
        };
        reader.readAsArrayBuffer(file);
    }

    function openProfileModal(code, name) {
        document.getElementById('profile-modal').style.display = 'block';
        document.getElementById('modal-sv-name').textContent = name;
        document.getElementById('modal-sv-code').value = code;
        const s = STUDENTS.find(x => x.student_code == code);
        let currentPapers = {}; try { currentPapers = JSON.parse(s.papers_json || '{}'); } catch(e) {}
        const container = document.getElementById('paper-list'); container.innerHTML = '';
        REQUIRED_PAPERS.forEach(p => {
            const val = currentPapers[p] || ''; 
            container.innerHTML += `<div style="margin-bottom:15px; display:flex; justify-content:space-between; align-items:center; border-bottom:1px dashed #eee; padding-bottom:10px;"><label style="font-weight:600;">${p}</label><select class="paper-select" data-paper="${p}" style="padding:8px; border:1px solid #ddd; border-radius:4px; width:150px;"><option value="">-- Chưa có --</option><option value="Bản chính" ${val==='Bản chính'?'selected':''}>Bản chính</option><option value="Bản sao" ${val==='Bản sao'?'selected':''}>Bản sao</option><option value="Photo" ${val==='Photo'?'selected':''}>Photo</option></select></div>`;
        });
    }
    async function saveProfile() {
        const code = document.getElementById('modal-sv-code').value;
        const selects = document.querySelectorAll('.paper-select');
        let papers = {}; selects.forEach(sel => { if (sel.value) papers[sel.getAttribute('data-paper')] = sel.value; });
        await api('save_profile', {studentCode: code, papers: papers});
        alert("Đã lưu hồ sơ!"); document.getElementById('profile-modal').style.display = 'none';
        await loadData(); renderProfileTable(PAGE_PROFILE);
    }
    async function resetProfile() {
        const code = document.getElementById('modal-sv-code').value;
        if(confirm("XÓA trắng hồ sơ của sinh viên này?")) {
            await fetch(`api.php?action=reset_profile&code=${code}`); alert("Đã xóa!");
            document.getElementById('profile-modal').style.display = 'none'; await loadData(); renderProfileTable(PAGE_PROFILE);
        }
    }

    // --- TRAINING POINTS (CẬP NHẬT CÓ MÀU SẮC & XẾP LOẠI) ---
    function renderTrainingTable() {
        const className = document.getElementById('class-filter').value;
        const search = document.getElementById('point-search-in-class').value.toLowerCase().trim();
        const tbody = document.querySelector('#points-table tbody');
        
        if (!className) {
            tbody.innerHTML = '<tr><td colspan="13" style="text-align:center; padding: 20px; color: #666;">Vui lòng chọn lớp từ danh sách phía trên</td></tr>';
            return;
        }

        tbody.innerHTML = '';
        const filteredStudents = STUDENTS.filter(s => {
            const matchesClass = s.class_name === className;
            const matchesSearch = !search || s.student_code.toLowerCase().includes(search) || s.full_name.toLowerCase().includes(search);
            return matchesClass && matchesSearch;
        });

        filteredStudents.forEach(s => {
            const p = POINTS.find(x => x.student_code == s.student_code) || {};
            const rank = p.rank_level || 'Chưa xếp';
            let badgeClass = 'bg-secondary';
            if(rank === 'Xuất sắc') badgeClass = 'rank-xs';
            else if(rank === 'Tốt') badgeClass = 'rank-t';
            else if(rank === 'Khá') badgeClass = 'rank-k';
            else if(rank === 'Trung bình') badgeClass = 'rank-tb';
            else if(rank === 'Kém' || rank === 'Yếu') badgeClass = 'rank-y';
            const rankHtml = (rank !== 'Chưa xếp') ? `<span class="rank-badge ${badgeClass}">${rank}</span>` : `<span style="color:#aaa; font-style:italic;">-</span>`;
            tbody.innerHTML += `
            <tr>
                <td>${s.student_code}</td>
                <td style="font-weight:bold;">${s.full_name}</td>
                <td>${formatDate(s.dob)}</td>
                <td class="point-cell">${p.score_1 || '-'}</td>
                <td class="point-cell">${p.score_2 || '-'}</td>
                <td class="point-cell">${p.score_3 || '-'}</td>
                <td class="point-cell">${p.score_4 || '-'}</td>
                <td class="point-cell">${p.score_5 || '-'}</td>
                <td class="point-cell">${p.score_6 || '-'}</td>
                <td class="avg-cell">${p.avg_score || '-'}</td>
                <td style="text-align:center;">${rankHtml}</td>
                <td style="text-align:center;">
                    <button class="btn btn-info" onclick="openPointModal('${s.student_code}', '${s.full_name}')">Nhập điểm</button>
                </td>
            </tr>`;
        });
    }

    function openPointModal(code, name) {
        document.getElementById('point-modal').style.display = 'block';
        document.getElementById('modal-pt-name').textContent = `${name} (${code})`;
        document.getElementById('modal-pt-code').value = code;
        for(let i=1; i<=6; i++) document.getElementById(`pt-sem-${i}`).value = '';
        const p = POINTS.find(x => x.student_code == code) || {};
        if(p.score_1) document.getElementById('pt-sem-1').value = p.score_1;
        if(p.score_2) document.getElementById('pt-sem-2').value = p.score_2;
        if(p.score_3) document.getElementById('pt-sem-3').value = p.score_3;
        if(p.score_4) document.getElementById('pt-sem-4').value = p.score_4;
        if(p.score_5) document.getElementById('pt-sem-5').value = p.score_5;
        if(p.score_6) document.getElementById('pt-sem-6').value = p.score_6;
    }

    async function savePointsMulti() {
        const code = document.getElementById('modal-pt-code').value;
        const scores = {};
        for(let i=1; i<=6; i++) {
            const val = document.getElementById(`pt-sem-${i}`).value;
            if(val !== '') scores[i] = val;
        }
        const res = await api('save_points_multi', { studentCode: code, scores: scores });
        if (res && res.status === 'success') {
            let index = POINTS.findIndex(x => x.student_code == code);
            const newData = { 
                student_code: code, 
                score_1: scores[1], score_2: scores[2], score_3: scores[3], 
                score_4: scores[4], score_5: scores[5], score_6: scores[6],
                avg_score: res.avg 
            };
            if(res.avg >= 90) newData.rank_level = 'Xuất sắc';
            else if(res.avg >= 80) newData.rank_level = 'Tốt';
            else if(res.avg >= 65) newData.rank_level = 'Khá';
            else if(res.avg >= 50) newData.rank_level = 'Trung bình';
            else newData.rank_level = 'Kém';
            if(index !== -1) POINTS[index] = { ...POINTS[index], ...newData };
            else POINTS.push(newData);
            document.getElementById('point-modal').style.display = 'none';
            renderTrainingTable();
        } else {
            alert("Lỗi lưu điểm: " + (res.message || 'Unknown error'));
        }
    }

    // --- HELPERS (PAGINATION) ---
    function renderPagination(totalItems, rowsPerPage, currentPage, targetDivId, callback) {
        const div = document.getElementById(targetDivId); div.innerHTML = '';
        const totalPages = Math.ceil(totalItems / rowsPerPage);
        if(totalPages <= 1) return;
        const createBtn = (text, page, disabled=false) => {
            const btn = document.createElement('button'); btn.innerText = text; btn.disabled = disabled;
            if(page === currentPage) btn.classList.add('active');
            btn.onclick = () => callback(page); div.appendChild(btn);
        };
        createBtn('«', currentPage - 1, currentPage === 1);
        let start = Math.max(1, currentPage - 2), end = Math.min(totalPages, currentPage + 2);
        for(let i=start; i<=end; i++) createBtn(i, i);
        createBtn('»', currentPage + 1, currentPage === totalPages);
    }

    // --- OTHER FUNCTIONS ---
    function renderSpecialTable() {
        const term = document.getElementById('search-special').value.toLowerCase();
        const f = document.getElementById('filter-special').value;
        const tb = document.querySelector('#special-table tbody'); tb.innerHTML='';
        STUDENTS.filter(s=>{
            if(s.status=='Đang học') return false;
            if(f!='all' && s.status!=f) return false;
            return !term || s.student_code.toLowerCase().includes(term) || s.full_name.toLowerCase().includes(term);
        }).forEach(s=>{
            let d = s.status=='Nợ học phí' ? (s.debt_period||'') : `QĐ: ${s.decision_number||''} ${s.decision_reason||''}`;
            tb.innerHTML += `<tr><td>${s.student_code}</td><td>${s.full_name}</td><td>${s.class_name}</td><td><span class="badge" style="background:#e74c3c">${s.status}</span></td><td>${d}</td></tr>`;
        });
    }
document.getElementById('student-form').addEventListener('submit', async (e) => {
    e.preventDefault();
    try {
        const getVal = (id) => document.getElementById(id).value;
        const data = {
            studentCode: getVal('student-code'), fullName: getVal('full-name'), dob: getVal('dob'), gender: getVal('gender'),
            ethnicity: getVal('ethnicity'), cccd: getVal('cccd'), className: getVal('class-name'), major: getVal('major'),
            area: getVal('area'), subject: getVal('subject'), phone: getVal('phone'), email: getVal('email'),
            permanentAddress: getVal('permanent-address'), fatherName: getVal('father-name'), fatherPhone: getVal('father-phone'),
            motherName: getVal('mother-name'), motherPhone: getVal('mother-phone'), status: getVal('status'),
            debtPeriod: getVal('debt-period'), decisionNumber: getVal('decision-number'),
            decisionDate: getVal('decision-date'), decisionReason: getVal('decision-reason')
        };
        const res = await api('save_student', data);
        
        if(res && res.status === 'success') { 
            alert('Lưu dữ liệu thành công!');
            
            // --- LOGIC MỚI: Load lại dữ liệu rồi quay về lớp cũ ---
            await loadData(); 
            
            if (EDITING_CLASS) {
                // Nếu đang sửa thì quay về danh sách lớp đó
                backToClassList();
            } else {
                // Nếu thêm mới thì reset form và ở lại hoặc về trang chủ tùy bạn
                resetForm();
                // Mặc định thêm mới xong thì vẫn về tab tìm kiếm để xem kết quả
                openTab('global-search-tab');
            }
        }
        else alert('Lỗi: ' + (res ? res.message : 'Unknown'));
    } catch (err) { console.error(err); alert("Lỗi xử lý form!"); }
});
function editSV(code) {
    openTab('student-entry');
    const s = STUDENTS.find(x => x.student_code == code); 
    if(!s) return;

    // --- LƯU LẠI LỚP CỦA SINH VIÊN ĐANG SỬA ---
    EDITING_CLASS = s.class_name;

    // --- XỬ LÝ GIAO DIỆN NÚT BẤM ---
    document.getElementById('back-btn').style.display = 'inline-block'; // Hiện nút Back
    document.getElementById('reset-btn').style.display = 'none'; // Ẩn nút Reset cho gọn

    // Fill dữ liệu vào form (giữ nguyên logic cũ)
    document.getElementById('student-code').value = s.student_code; 
    document.getElementById('full-name').value = s.full_name;
    document.getElementById('dob').value = s.dob; 
    document.getElementById('class-name').value = s.class_name;
    document.getElementById('gender').value = s.gender; 
    document.getElementById('ethnicity').value = s.ethnicity;
    document.getElementById('cccd').value = s.cccd; 
    document.getElementById('major').value = s.major;
    document.getElementById('area').value = s.area; 
    document.getElementById('subject').value = s.subject;
    document.getElementById('phone').value = s.phone; 
    document.getElementById('email').value = s.email;
    document.getElementById('permanent-address').value = s.permanent_address;
    document.getElementById('father-name').value = s.father_name; 
    document.getElementById('father-phone').value = s.father_phone;
    document.getElementById('mother-name').value = s.mother_name; 
    document.getElementById('mother-phone').value = s.mother_phone;
    document.getElementById('status').value = s.status;
    
    toggleStatusFields();

    document.getElementById('debt-period').value = s.debt_period; 
    document.getElementById('decision-number').value = s.decision_number;
    document.getElementById('decision-date').value = s.decision_date; 
    document.getElementById('decision-reason').value = s.decision_reason;

    // Đổi nút Lưu thành Cập nhật
    const saveBtn = document.getElementById('save-btn');
    saveBtn.textContent = "Cập nhật";
    saveBtn.classList.remove('btn-primary');
    saveBtn.classList.add('btn-success');
    
    document.getElementById('student-code').readOnly = true;
}
    async function delSV(id) { if(confirm('Xóa?')) { await api('delete_student&id='+id); await loadData(); renderGlobalSearch(1); } }
    function toggleStatusFields() {
        const s = document.getElementById('status').value;
        document.getElementById('debt-field').style.display = (s === 'Nợ học phí') ? 'flex' : 'none';
        const isSpecial = ['Bảo lưu','Bỏ học','Buộc thôi học', 'Chuyển khóa'].includes(s);
        document.getElementById('decision-num-field').style.display = isSpecial ? 'flex' : 'none';
        document.getElementById('decision-date-field').style.display = isSpecial ? 'flex' : 'none';
        document.getElementById('decision-reason-field').style.display = isSpecial ? 'flex' : 'none';
    }
function processImport() {
    const fileInput = document.getElementById("excel-file");
    const file = fileInput.files[0];
    if (!file) return alert("Vui lòng chọn file Excel (.xlsx) để nhập!");
    if (file.name.endsWith('.csv')) return alert("Vui lòng sử dụng file Excel (.xlsx) để hỗ trợ nhập nhiều lớp.");

    const reader = new FileReader();
    reader.onload = function(e) {
        try {
            const data = new Uint8Array(e.target.result);
            const workbook = XLSX.read(data, { type: "array" });
            let allStudentsToImport = [];

            workbook.SheetNames.forEach(sheetName => {
                const worksheet = workbook.Sheets[sheetName];
                const excelRows = XLSX.utils.sheet_to_json(worksheet, { defval: "", trim: true });
                const sheetData = excelRows.map(row => {
                    const get = (keys) => { for (let k of keys) if (row[k] !== undefined) return row[k]; return ""; };
                    return {
                        studentCode: get(["Mã SV", "Ma SV", "MSSV", "Student Code"]),
                        fullName:    get(["Họ và Tên", "Ho va Ten", "Họ Tên", "Full Name"]),
                        dob:         standardizeDate(get(["Ngày sinh", "Ngay sinh", "DOB"])), // Sửa dùng standardizeDate
                        gender:      get(["Giới tính", "Gioi tinh", "Gender"]),
                        ethnicity:   get(["Dân tộc", "Dan toc"]),
                        cccd:        get(["CCCD", "CMND", "Căn cước"]),
                        className:   get(["Lớp", "Lop", "Class"]),
                        major:       get(["Ngành học", "Nganh hoc", "Major"]),
                        area:        get(["Khu vực", "Khu vuc", "Area"]),
                        subject:     get(["Đối tượng", "Doi tuong"]),
                        phone:       get(["Số điện thoại", "SĐT", "SDT", "Phone"]),
                        email:       get(["Email", "Thư điện tử"]),
                        permanentAddress: get(["Địa chỉ", "Dia chi", "Địa chỉ thường trú"]),
                        fatherName:  get(["Họ và tên Bố", "Họ tên Bố", "Ten Bo"]),
                        fatherPhone: get(["SĐT Bố", "SDT Bo"]),
                        motherName:  get(["Họ và tên Mẹ", "Họ tên Mẹ", "Ten Me"]),
                        motherPhone: get(["SĐT Mẹ", "SDT Me"]),
                        status:      get(["Trạng thái", "Tinh trang", "Status"]) || "Đang học",
                        debtPeriod:  get(["Kỳ nợ", "Ky no", "Kỳ Nợ HP"]),
                        decisionNumber: get(["Số QĐ", "So QD", "Số Quyết định"]),
                        decisionDate:   standardizeDate(get(["Ngày QĐ", "Ngay QD", "Ngày Quyết định"])),
                        decisionReason: get(["Lý do", "Ly do", "Lý do Quyết định"])
                    };
                });
                const validRows = sheetData.filter(s => s.studentCode && s.studentCode.toString().trim() !== "");
                allStudentsToImport = allStudentsToImport.concat(validRows);
            });

            if (allStudentsToImport.length === 0) return alert("Không tìm thấy cột 'Mã SV'. Vui lòng kiểm tra file Excel.");

            if (confirm(`Hệ thống tìm thấy ${allStudentsToImport.length} sinh viên hợp lệ.\nBạn có muốn nhập dữ liệu này?`)) {
                api("import_students", { data: allStudentsToImport }).then(res => {
                    if (res && res.status === 'success') {
                        alert("✅ " + res.message);
                        fileInput.value = "";
                        loadData();
                        openTab('global-search-tab');
                    } else {
                        alert("❌ Lỗi: " + (res ? res.message : "Mất kết nối Server"));
                    }
                });
            }
        } catch (err) { alert("❌ Lỗi đọc file: " + err.message); }
    };
    reader.readAsArrayBuffer(file);
}

// 1. ĐIỂM RÈN LUYỆN (Export chia Sheet theo lớp)
function exportPointsExcel() {
    if(STUDENTS.length === 0) return alert("Chưa có dữ liệu!");
    const wb = XLSX.utils.book_new();
    const classes = [...new Set(STUDENTS.map(s => s.class_name).filter(c=>c))];

    classes.forEach(cls => {
        const list = STUDENTS.filter(s => s.class_name === cls).map(s => {
            const p = POINTS.find(x => x.student_code == s.student_code) || {};
            return {
                "Mã SV": s.student_code, "Họ tên": s.full_name, "Ngày sinh": formatDate(s.dob),
                "K1": p.score_1, "K2": p.score_2, "K3": p.score_3,
                "K4": p.score_4, "K5": p.score_5, "K6": p.score_6,
                "Trung bình": p.avg_score, "Xếp loại": p.rank_level
            };
        });
        if(list.length > 0) {
            const ws = XLSX.utils.json_to_sheet(list);
            XLSX.utils.book_append_sheet(wb, ws, cls); 
        }
    });
    XLSX.writeFile(wb, "Diem_Ren_Luyen_Theo_Lop.xlsx");
}

function importPointsExcel() {
    const file = document.getElementById('excel-points').files[0];
    if(!file) return;
    const reader = new FileReader();
    reader.onload = async (e) => {
        const wb = XLSX.read(e.target.result, {type:'array'});
        let data = [];
        wb.SheetNames.forEach(n => {
            const rows = XLSX.utils.sheet_to_json(wb.Sheets[n]);
            rows.forEach(r => {
                if(r['Mã SV']) data.push({ code: r['Mã SV'], k1: r['K1'], k2: r['K2'], k3: r['K3'], k4: r['K4'], k5: r['K5'], k6: r['K6'] });
            });
        });
        if(confirm(`Nhập điểm cho ${data.length} SV?`)) {
            await api('import_points_excel', {data: data});
            alert("Hoàn tất!"); await loadData(); renderTrainingTable();
        }
    };
    reader.readAsArrayBuffer(file);
}

function exportToExcel() {
    if (!STUDENTS || STUDENTS.length === 0) {
        alert("Danh sách sinh viên trống, không có dữ liệu để xuất!");
        return;
    }
    const wb = XLSX.utils.book_new();
    let hasClass = false;
    const studentsByClass = {};
    STUDENTS.forEach(s => {
        const className = s.class_name ? s.class_name.trim() : "Khác";
        if (!studentsByClass[className]) studentsByClass[className] = [];
        studentsByClass[className].push(s);
    });

    for (const [className, classStudents] of Object.entries(studentsByClass)) {
        hasClass = true;
        const exportData = classStudents.map(s => ({
            "Mã SV": s.student_code || "", "Họ và Tên": s.full_name || "", "Ngày sinh": formatDate(s.dob),
            "Giới tính": s.gender || "", "Dân tộc": s.ethnicity || "", "CCCD": s.cccd || "", "Lớp": s.class_name || "",
            "Ngành học": s.major || "", "Khu vực": s.area || "", "Đối tượng": s.subject || "", "Số điện thoại": s.phone || "",
            "Email": s.email || "", "Địa chỉ": s.permanent_address || "", "Họ và tên Bố": s.father_name || "",
            "SĐT Bố": s.father_phone || "", "Họ và tên Mẹ": s.mother_name || "", "SĐT Mẹ": s.mother_phone || "",
            "Trạng thái": s.status || "Đang học", "Kỳ nợ": s.debt_period || "", "Số QĐ": s.decision_number || "",
            "Ngày QĐ": formatDate(s.decision_date), "Lý do": s.decision_reason || ""
        }));

        const ws = XLSX.utils.json_to_sheet(exportData);
        ws['!cols'] = [{wch: 15}, {wch: 25}, {wch: 12}, {wch: 8}, {wch: 10}, {wch: 15}, {wch: 10}, {wch: 20}, {wch: 10}, {wch: 10}, {wch: 15}, {wch: 25}, {wch: 35}, {wch: 20}, {wch: 15}, {wch: 20}, {wch: 15}, {wch: 15}, {wch: 10}, {wch: 15}, {wch: 12}, {wch: 25}];
        let safeSheetName = className.replace(/[\\/?*[\]]/g, "").substring(0, 31) || "Sheet1";
        XLSX.utils.book_append_sheet(wb, ws, safeSheetName);
    }
    if (!hasClass) return alert("Không có dữ liệu lớp học.");
    XLSX.writeFile(wb, "DanhSachSinhVien_ChuanHoa.xlsx");
}
    function renderReport(){document.getElementById("report-content").innerHTML=`<div style="display:flex; gap:20px; flex-wrap:wrap;"><div class="card" style="flex:1; background:#e3f2fd; border-left:5px solid #2196f3; padding:20px;"><h2>${STUDENTS.length}</h2><p style="color:#666">Tổng sinh viên</p></div><div class="card" style="flex:1; background:#e8f5e9; border-left:5px solid #4caf50; padding:20px;"><h2>${STUDENTS.filter(e=>"Đang học"==e.status).length}</h2><p style="color:#666">Đang học</p></div><div class="card" style="flex:1; background:#fff3e0; border-left:5px solid #ff9800; padding:20px;"><h2>${STUDENTS.filter(e=>"Nợ học phí"==e.status).length}</h2><p style="color:#666">Nợ học phí</p></div><div class="card" style="flex:1; background:#ffebee; border-left:5px solid #f44336; padding:20px;"><h2>${STUDENTS.filter(e=>["Bỏ học","Buộc thôi học", "Chuyển khóa"].includes(e.status)).length}</h2><p style="color:#666">Nghỉ học</p></div></div>`}
</script>
</body>
</html>