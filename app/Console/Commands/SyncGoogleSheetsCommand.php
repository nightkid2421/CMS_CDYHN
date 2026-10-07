<?php

namespace App\Console\Commands;

use App\Models\AdmissionSheetSetting;
use App\Services\GoogleSheetSyncService;
use Illuminate\Console\Command;

class SyncGoogleSheetsCommand extends Command
{
    protected $signature = 'admissions:sync-sheets';
    protected $description = 'Đồng bộ Lead tự động từ Google Sheet (chạy mỗi 1 giờ)';

    public function handle(GoogleSheetSyncService $syncService)
    {
        $this->info('Bắt đầu quét và đồng bộ dữ liệu từ Google Sheet...');

        $setting = AdmissionSheetSetting::where('auto_sync_enabled', true)->first();
        if (!$setting || empty($setting->sheet_url)) {
            $this->warn('Không tìm thấy cấu hình Google Sheet hoặc URL đang để trống.');
            return 0;
        }

        $result = $syncService->sync($setting);

        $this->info("Đồng bộ hoàn tất:");
        $this->line("- Tổng dòng trong Sheet: {$result['total']}");
        $this->line("- Lead mới tiếp nhận: {$result['added']}");
        $this->line("- Lead đăng ký lại: {$result['re_registered']}");
        $this->line("- Lỗi: {$result['failed']}");

        return 0;
    }
}
