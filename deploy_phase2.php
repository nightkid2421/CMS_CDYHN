<?php
/**
 * DEPLOY SCRIPT — Giai đoạn 2: Module TCHC-HSSV
 * Tạo file ZIP chỉ chứa các file mới/thay đổi để upload lên hosting
 *
 * Chạy: php deploy_phase2.php
 * Kết quả: tạo file CMS_CDYHN_phase2.zip
 */

$basePath = __DIR__;
$zipPath = $basePath . '/CMS_CDYHN_phase2.zip';

// Danh sách các file mới + đã cập nhật trong Giai đoạn 2
$files = [
    // ============================================================
    // MODELS (19 files mới)
    // ============================================================
    'app/Models/Catalog.php',
    'app/Models/Attachment.php',
    'app/Models/Organization.php',
    'app/Models/Position.php',
    'app/Models/Staff.php',
    'app/Models/StaffAssignment.php',
    'app/Models/StaffDocument.php',
    'app/Models/Contract.php',
    'app/Models/StaffRewardDiscipline.php',
    'app/Models/Student.php',
    'app/Models/StudentContact.php',
    'app/Models/StudentDocument.php',
    'app/Models/StudentDecision.php',
    'app/Models/StudentRequest.php',
    'app/Models/ConductScore.php',
    'app/Models/StudentPolicyObject.php',
    'app/Models/DocumentIncoming.php',
    'app/Models/DocumentOutgoing.php',

    // ============================================================
    // CONTROLLERS (5 files mới)
    // ============================================================
    'app/Http/Controllers/Admin/CatalogController.php',
    'app/Http/Controllers/AttachmentController.php',
    'app/Http/Controllers/TchcHssv/OrganizationController.php',
    'app/Http/Controllers/TchcHssv/StaffController.php',

    // ============================================================
    // SERVICES (1 file mới)
    // ============================================================
    'app/Services/FileUploadService.php',

    // ============================================================
    // MIGRATIONS (2 files mới)
    // ============================================================
    'database/migrations/2024_01_01_000005_create_attachments_table.php',
    'database/migrations/2024_01_01_000006_create_tchc_hssv_tables.php',

    // ============================================================
    // SEEDERS (1 file mới + 1 file cập nhật)
    // ============================================================
    'database/seeders/TchcHssvSeeder.php',
    'database/seeders/DatabaseSeeder.php',

    // ============================================================
    // ROUTES (1 file mới + 1 file cập nhật)
    // ============================================================
    'routes/tchc-hssv.php',
    'routes/web.php',

    // ============================================================
    // VIEWS — Catalogs (3 files mới)
    // ============================================================
    'resources/views/admin/catalogs/index.blade.php',
    'resources/views/admin/catalogs/create.blade.php',
    'resources/views/admin/catalogs/edit.blade.php',

    // ============================================================
    // VIEWS — TCHC-HSSV (6 files mới)
    // ============================================================
    'resources/views/tchc-hssv/to-chuc/organizations/index.blade.php',
    'resources/views/tchc-hssv/to-chuc/organizations/_tree_node.blade.php',
    'resources/views/tchc-hssv/to-chuc/organizations/create.blade.php',
    'resources/views/tchc-hssv/to-chuc/staff/index.blade.php',
    'resources/views/tchc-hssv/to-chuc/staff/create.blade.php',
    'resources/views/tchc-hssv/to-chuc/staff/show.blade.php',

    // ============================================================
    // LAYOUT (cập nhật sidebar)
    // ============================================================
    'resources/views/layouts/admin.blade.php',

    // ============================================================
    // KERNEL (cập nhật middleware alias)
    // ============================================================
    'app/Http/Kernel.php',

    // ============================================================
    // DEPLOY HELPER — chạy trên hosting
    // ============================================================
    'deploy_run.php',
];

// Tạo ZIP
$zip = new ZipArchive();
if ($zip->open($zipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
    die("❌ Không thể tạo file ZIP!\n");
}

$count = 0;
$missing = [];

foreach ($files as $file) {
    $fullPath = $basePath . '/' . $file;
    if (file_exists($fullPath)) {
        $zip->addFile($fullPath, $file);
        $count++;
        echo "  ✅ {$file}\n";
    } else {
        $missing[] = $file;
        echo "  ⚠️ THIẾU: {$file}\n";
    }
}

$zip->close();

echo "\n========================================\n";
echo "📦 Đã tạo: CMS_CDYHN_phase2.zip\n";
echo "📊 Số file: {$count}\n";
echo "📏 Dung lượng: " . round(filesize($zipPath) / 1024, 1) . " KB\n";

if (!empty($missing)) {
    echo "\n⚠️ CÁC FILE BỊ THIẾU:\n";
    foreach ($missing as $m) {
        echo "   - {$m}\n";
    }
}

echo "\n✅ SẴN SÀNG UPLOAD!\n";
echo "Tiếp theo: Upload file CMS_CDYHN_phase2.zip lên hosting\n";
