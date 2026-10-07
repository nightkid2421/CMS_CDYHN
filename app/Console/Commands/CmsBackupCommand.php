<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use ZipArchive;

class CmsBackupCommand extends Command
{
    protected $signature = 'cms:backup {--tag=checkpoint : Tên gợi nhớ cho bản backup} {--no-zip : Chỉ backup riêng file database sqlite}';
    protected $description = 'Tạo bản sao lưu toàn diện (Database + Files upload + Cấu hình) của hệ thống CMS CDYHN';

    public function handle()
    {
        $this->info('====================================================');
        $this->info('  BẮT ĐẦU TẠO BẢN SAO LƯU (BACKUP) CMS CDYHN');
        $this->info('====================================================');

        $backupDir = base_path('backups');
        if (!File::exists($backupDir)) {
            File::makeDirectory($backupDir, 0755, true);
        }

        $timestamp = date('Y-m-d_H-i-s');
        $tag = preg_replace('/[^a-zA-Z0-9_-]/', '_', $this->option('tag') ?: 'checkpoint');
        $backupName = "backup_{$timestamp}_{$tag}";

        // 1. Sao lưu Database SQLite
        $dbPath = database_path('database.sqlite');
        if (!File::exists($dbPath)) {
            $this->error("Không tìm thấy file database tại: {$dbPath}");
            return 1;
        }

        $dbBackupPath = "{$backupDir}/{$backupName}.sqlite";
        File::copy($dbPath, $dbBackupPath);
        $this->line("✓ Đã sao lưu Database: <info>{$backupName}.sqlite</info> (" . round(filesize($dbBackupPath) / 1024, 2) . " KB)");

        // 2. Tạo gói nén ZIP đầy đủ (DB + Uploads + Env) nếu hỗ trợ ZipArchive
        if (!$this->option('no-zip') && class_exists('ZipArchive')) {
            $zipPath = "{$backupDir}/{$backupName}.zip";
            $zip = new ZipArchive();

            if ($zip->open($zipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) === true) {
                // Thêm database
                $zip->addFile($dbPath, 'database.sqlite');

                // Thêm .env
                if (File::exists(base_path('.env'))) {
                    $zip->addFile(base_path('.env'), '.env.backup');
                }

                // Thêm thư mục storage/app nếu có
                $storageApp = storage_path('app');
                if (File::exists($storageApp)) {
                    $files = new \RecursiveIteratorIterator(
                        new \RecursiveDirectoryIterator($storageApp),
                        \RecursiveIteratorIterator::LEAVES_ONLY
                    );

                    foreach ($files as $file) {
                        if (!$file->isDir()) {
                            $filePath = $file->getRealPath();
                            $relativePath = 'storage_app/' . substr($filePath, strlen($storageApp) + 1);
                            $zip->addFile($filePath, $relativePath);
                        }
                    }
                }

                // Thêm manifest
                $manifest = [
                    'created_at'   => now()->toDateTimeString(),
                    'tag'          => $tag,
                    'app_version'  => 'CMS CDYHN 2.0',
                    'students'     => \App\Models\Student::count(),
                    'classes'      => \App\Models\StudentClass::count(),
                    'staff'        => \App\Models\Staff::count(),
                    'users'        => \App\Models\User::count(),
                ];
                $zip->addFromString('manifest.json', json_encode($manifest, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

                $zip->close();
                $this->line("✓ Đã đóng gói Full Archive: <info>{$backupName}.zip</info> (" . round(filesize($zipPath) / 1024, 2) . " KB)");
            }
        }

        // Tự động dọn dẹp giữ tối đa 30 bản backup gần nhất
        $allBackups = File::glob("{$backupDir}/backup_*");
        if (count($allBackups) > 60) {
            usort($allBackups, fn($a, $b) => filemtime($a) <=> filemtime($b));
            $toDelete = array_slice($allBackups, 0, count($allBackups) - 60);
            foreach ($toDelete as $f) {
                File::delete($f);
            }
        }

        $this->newLine();
        $this->info("✅ TẠO BẢN BACKUP THÀNH CÔNG!");
        $this->comment("👉 Khi cần khôi phục, chỉ cần chạy lệnh:");
        $this->line("   <fg=yellow>php artisan cms:restore {$backupName}</>");
        $this->line("   hoặc chạy: <fg=yellow>php artisan cms:restore</> để chọn từ danh sách.");

        return 0;
    }
}
