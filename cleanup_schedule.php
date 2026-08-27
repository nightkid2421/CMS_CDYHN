<?php
/**
 * Script dọn lịch cũ sai teacher_id
 * Truy cập: https://cms.caodangyhanoi.edu.vn/cleanup_schedule.php
 * XÓA FILE NÀY SAU KHI CHẠY XONG
 */

require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
$kernel->handle($request = Illuminate\Http\Request::capture());

use App\Models\Staff;
use App\Models\WeeklySchedule;

// Lấy tất cả Staff ID hợp lệ
$validIds = Staff::pluck('id')->toArray();

echo "<h3>Cleanup Weekly Schedules</h3>";
echo "<p>Staff IDs hợp lệ: " . implode(', ', $validIds) . "</p>";

// Tìm lịch sai
$bad = WeeklySchedule::whereNotIn('teacher_id', $validIds)->get();
echo "<p>Lịch sai teacher_id: <b>" . $bad->count() . "</b></p>";

if ($bad->count() > 0) {
    echo "<ul>";
    foreach ($bad as $b) {
        echo "<li>ID={$b->id}, teacher_id={$b->teacher_id}, day={$b->day_of_week}, session={$b->session}</li>";
    }
    echo "</ul>";

    // Xóa
    $deleted = WeeklySchedule::whereNotIn('teacher_id', $validIds)->delete();
    echo "<p style='color:green;font-weight:bold;'>✅ Đã xóa {$deleted} bản ghi.</p>";
} else {
    echo "<p style='color:blue;'>Không có lịch sai.</p>";
}

echo "<p><a href='/dao-tao/dao-tao/phan-cong-gd'>← Quay lại Phân công GD</a></p>";
echo "<p style='color:red;'><b>⚠ XÓA FILE cleanup_schedule.php SAU KHI CHẠY XONG!</b></p>";
