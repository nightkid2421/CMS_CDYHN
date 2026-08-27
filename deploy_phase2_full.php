<?php
/**
 * DEPLOY SCRIPT — Giai đoạn 2 FULL: Module TCHC-HSSV (toàn bộ 3 sprint)
 * Chạy: php deploy_phase2_full.php
 */

$basePath = __DIR__;
$zipPath = $basePath . '/CMS_CDYHN_phase2_full.zip';

$files = [
    // ============================================================
    // MODELS (19)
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
    'app/Models/Batch.php',
    'app/Models/StudentClass.php',
    'app/Models/StudentClassHistory.php',

    // ============================================================
    // CONTROLLERS — Admin (2)
    // ============================================================
    'app/Http/Controllers/Admin/CatalogController.php',
    'app/Http/Controllers/AttachmentController.php',

    // ============================================================
    // CONTROLLERS — TCHC-HSSV (16)
    // ============================================================
    'app/Http/Controllers/TchcHssv/OrganizationController.php',
    'app/Http/Controllers/TchcHssv/StaffController.php',
    'app/Http/Controllers/TchcHssv/ContractController.php',
    'app/Http/Controllers/TchcHssv/StaffAssignmentController.php',
    'app/Http/Controllers/TchcHssv/StaffDocumentController.php',
    'app/Http/Controllers/TchcHssv/StaffReportController.php',
    'app/Http/Controllers/TchcHssv/StudentController.php',
    'app/Http/Controllers/TchcHssv/StudentDocumentController.php',
    'app/Http/Controllers/TchcHssv/StudentDecisionController.php',
    'app/Http/Controllers/TchcHssv/StudentRequestController.php',
    'app/Http/Controllers/TchcHssv/ConductScoreController.php',
    'app/Http/Controllers/TchcHssv/StudentPolicyController.php',
    'app/Http/Controllers/TchcHssv/StudentReportController.php',
    'app/Http/Controllers/TchcHssv/DocumentIncomingController.php',
    'app/Http/Controllers/TchcHssv/DocumentOutgoingController.php',
    'app/Http/Controllers/TchcHssv/DocumentReportController.php',
    'app/Http/Controllers/TchcHssv/BatchController.php',
    'app/Http/Controllers/TchcHssv/StudentClassController.php',

    // ============================================================
    // SERVICES (1)
    // ============================================================
    'app/Services/FileUploadService.php',

    // ============================================================
    // DATABASE (3)
    // ============================================================
    'database/migrations/2024_01_01_000005_create_attachments_table.php',
    'database/migrations/2024_01_01_000006_create_tchc_hssv_tables.php',
    'database/migrations/2024_01_01_000007_create_classes_batches_tables.php',
    'database/seeders/TchcHssvSeeder.php',
    'database/seeders/DatabaseSeeder.php',

    // ============================================================
    // ROUTES (2)
    // ============================================================
    'routes/tchc-hssv.php',
    'routes/web.php',

    // ============================================================
    // VIEWS — Catalogs (3)
    // ============================================================
    'resources/views/admin/catalogs/index.blade.php',
    'resources/views/admin/catalogs/create.blade.php',
    'resources/views/admin/catalogs/edit.blade.php',

    // ============================================================
    // VIEWS — Organizations (4)
    // ============================================================
    'resources/views/tchc-hssv/to-chuc/organizations/index.blade.php',
    'resources/views/tchc-hssv/to-chuc/organizations/_tree_node.blade.php',
    'resources/views/tchc-hssv/to-chuc/organizations/create.blade.php',
    'resources/views/tchc-hssv/to-chuc/organizations/edit.blade.php',
    'resources/views/tchc-hssv/to-chuc/organizations/show.blade.php',

    // ============================================================
    // VIEWS — Staff (4)
    // ============================================================
    'resources/views/tchc-hssv/to-chuc/staff/index.blade.php',
    'resources/views/tchc-hssv/to-chuc/staff/create.blade.php',
    'resources/views/tchc-hssv/to-chuc/staff/show.blade.php',
    'resources/views/tchc-hssv/to-chuc/staff/edit.blade.php',

    // ============================================================
    // VIEWS — Students (4)
    // ============================================================
    'resources/views/tchc-hssv/hssv/students/index.blade.php',
    'resources/views/tchc-hssv/hssv/students/create.blade.php',
    'resources/views/tchc-hssv/hssv/students/show.blade.php',
    'resources/views/tchc-hssv/hssv/students/edit.blade.php',

    // ============================================================
    // VIEWS — Batches (4)
    // ============================================================
    'resources/views/tchc-hssv/hssv/batches/index.blade.php',
    'resources/views/tchc-hssv/hssv/batches/create.blade.php',
    'resources/views/tchc-hssv/hssv/batches/show.blade.php',
    'resources/views/tchc-hssv/hssv/batches/edit.blade.php',

    // ============================================================
    // VIEWS — Classes (5)
    // ============================================================
    'resources/views/tchc-hssv/hssv/classes/index.blade.php',
    'resources/views/tchc-hssv/hssv/classes/create.blade.php',
    'resources/views/tchc-hssv/hssv/classes/show.blade.php',
    'resources/views/tchc-hssv/hssv/classes/edit.blade.php',
    'resources/views/tchc-hssv/hssv/classes/transfer.blade.php',

    // ============================================================
    // VIEWS — HSSV Sub-modules (7)
    // ============================================================
    'resources/views/tchc-hssv/hssv/decisions/index.blade.php',
    'resources/views/tchc-hssv/hssv/decisions/create.blade.php',
    'resources/views/tchc-hssv/hssv/requests/index.blade.php',
    'resources/views/tchc-hssv/hssv/requests/create.blade.php',
    'resources/views/tchc-hssv/hssv/conduct/index.blade.php',
    'resources/views/tchc-hssv/hssv/conduct/create.blade.php',
    'resources/views/tchc-hssv/hssv/policies/index.blade.php',
    'resources/views/tchc-hssv/hssv/student-docs/index.blade.php',
    'resources/views/tchc-hssv/hssv/reports/index.blade.php',

    // ============================================================
    // VIEWS — TCHC Sub-modules (6)
    // ============================================================
    'resources/views/tchc-hssv/to-chuc/contracts/index.blade.php',
    'resources/views/tchc-hssv/to-chuc/contracts/create.blade.php',
    'resources/views/tchc-hssv/to-chuc/assignments/index.blade.php',
    'resources/views/tchc-hssv/to-chuc/assignments/create.blade.php',
    'resources/views/tchc-hssv/to-chuc/staff-docs/index.blade.php',
    'resources/views/tchc-hssv/to-chuc/staff-docs/create.blade.php',
    'resources/views/tchc-hssv/to-chuc/reports/index.blade.php',

    // ============================================================
    // VIEWS — Documents (7)
    // ============================================================
    'resources/views/tchc-hssv/cong-van/incoming/index.blade.php',
    'resources/views/tchc-hssv/cong-van/incoming/create.blade.php',
    'resources/views/tchc-hssv/cong-van/incoming/show.blade.php',
    'resources/views/tchc-hssv/cong-van/incoming/edit.blade.php',
    'resources/views/tchc-hssv/cong-van/outgoing/index.blade.php',
    'resources/views/tchc-hssv/cong-van/outgoing/create.blade.php',
    'resources/views/tchc-hssv/cong-van/outgoing/show.blade.php',
    'resources/views/tchc-hssv/cong-van/outgoing/edit.blade.php',
    'resources/views/tchc-hssv/cong-van/reports/index.blade.php',

    // ============================================================
    // LAYOUT + CONFIG (2)
    // ============================================================
    'resources/views/layouts/admin.blade.php',
    'app/Http/Kernel.php',

    // ============================================================
    // DEPLOY HELPER
    // ============================================================
    'deploy_run.php',
];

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
    } else {
        $missing[] = $file;
        echo "  ⚠️ THIẾU: {$file}\n";
    }
}
$zip->close();

echo "========================================\n";
echo "📦 Đã tạo: CMS_CDYHN_phase2_full.zip\n";
echo "📊 Số file: {$count}\n";
echo "📏 Dung lượng: " . round(filesize($zipPath) / 1024, 1) . " KB\n";
if (!empty($missing)) {
    echo "\n⚠️ Files thiếu: " . count($missing) . "\n";
    foreach ($missing as $m) echo "   - {$m}\n";
}
echo "\n✅ SẴN SÀNG UPLOAD!\n";
