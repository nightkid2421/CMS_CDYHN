<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\File;
use ZipArchive;

class CmsRestoreCommand extends Command
{
    protected $signature = 'cms:restore {backup_name? : Tên file backup cần khôi phục} {--force : Bỏ qua bước xác nhận}';
    protected $description = 'Khôi phục hệ thống CMS CDYHN từ một bản sao lưu (Backup)';

    public function handle()
    {
        $this->info('====================================================');
        $this->info('  KHÔI PHỤC HỆ THỐNG (RESTORE) CMS CDYHN');
        $this->info('====================================================');

        $backupDir = base_path('backups');
        if (!File::exists($backupDir)) {
            $this->error("Thư mục backups chưa tồn tại!");
            return 1;
        }

        $backupName = $this->argument('backup_name');

        // Nếu không truyền tên backup, hiển thị danh sách để chọn
        if (!$backupName) {
            $files = File::glob("{$backupDir}/backup_*");
            if (empty($files)) {
                $this->warn("Chưa có bản backup nào trong thư mục backups!");
                return 1;
            }

            usort($files, fn($a, $b) => filemtime($b) <=> filemtime($a));

            $choices = [];
            foreach ($files as $index => $filePath) {
                $base = basename($filePath);
                $time = date('d/m/Y H:i:s', filemtime($filePath));
                $size = round(filesize($filePath) / 1024, 2) . ' KB';
                $choices[$base] = "[{$time}] {$base} ({$size})";
            }

            $selected = $this->choice(
                'Chọn bản backup muốn khôi phục:',
                array_values($choices),
                0
            );

            // Tìm lại key tương ứng
            $backupName = array_search($selected, $choices);
        }

        // Loại bỏ extension nếu người dùng nhập tên không có đuôi
        $backupName = preg_replace('/\.(sqlite|zip)$/', '', $backupName);

        $sqliteFile = "{$backupDir}/{$backupName}.sqlite";
        $zipFile = "{$backupDir}/{$backupName}.zip";

        if (!File::exists($sqliteFile) && !File::exists($zipFile)) {
            $this->error("Không tìm thấy bản backup nào có tên: {$backupName}");
            return 1;
        }

        if (!$this->option('force')) {
            $confirm = $this->confirm("⚠️  CẢNH BÁO: Dữ liệu hiện tại sẽ được thay thế bằng bản backup '{$backupName}'. Bạn có chắc chắn muốn khôi phục?", true);
            if (!$confirm) {
                $this->warn("Đã hủy thao tác khôi phục.");
                return 0;
            }
        }

        // TỰ ĐỘNG TẠO SAFETY BACKUP của trạng thái hiện tại trước khi ghi đè
        $safetyTimestamp = date('Y-m-d_H-i-s');
        $safetyDb = "{$backupDir}/safety_before_restore_{$safetyTimestamp}.sqlite";
        $currentDb = database_path('database.sqlite');
        if (File::exists($currentDb)) {
            File::copy($currentDb, $safetyDb);
            $this->line("🔒 Đã tạo bản lưu an toàn trước khi khôi phục: <comment>safety_before_restore_{$safetyTimestamp}.sqlite</comment>");
        }

        // 1. Khôi phục từ file ZIP (nếu có)
        if (File::exists($zipFile) && class_exists('ZipArchive')) {
            $zip = new ZipArchive();
            if ($zip->open($zipFile) === true) {
                $zip->extractTo(base_path('storage/app/temp_restore'));
                $zip->close();

                // Restore database
                $extractedDb = base_path('storage/app/temp_restore/database.sqlite');
                if (File::exists($extractedDb)) {
                    File::copy($extractedDb, $currentDb);
                }

                // Dọn temp
                File::deleteDirectory(base_path('storage/app/temp_restore'));
                $this->info("✓ Đã khôi phục thành công từ Full Archive: {$backupName}.zip");
            }
        } elseif (File::exists($sqliteFile)) {
            // 2. Khôi phục từ file .sqlite
            File::copy($sqliteFile, $currentDb);
            $this->info("✓ Đã khôi phục thành công Database từ: {$backupName}.sqlite");
        }

        // Xóa cache hệ thống
        $this->callSilent('optimize:clear');

        $this->newLine();
        $this->info("🎉 HỆ THỐNG ĐÃ ĐƯỢC KHÔI PHỤC HOÀN TẤT VỀ TRẠNG THÁI BẢN SAO LƯU!");

        return 0;
    }
}
