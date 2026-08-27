<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // ============================================================
        // TÁCH MODULE: TCHC_HSSV → TCHC + HSSV (idempotent - chạy lại an toàn)
        // ============================================================

        // 1. Đổi tên module TCHC_HSSV → TCHC (nếu chưa đổi)
        if (DB::table('modules')->where('code', 'TCHC_HSSV')->exists()) {
            DB::table('modules')
                ->where('code', 'TCHC_HSSV')
                ->update([
                    'code' => 'TCHC',
                    'name' => 'Hành chính',
                    'description' => 'Tổ chức Hành chính - Công văn Văn thư',
                    'icon' => 'building',
                ]);
        }

        // 2. Tạo module HSSV mới (nếu chưa có)
        $hssvExists = DB::table('modules')->where('code', 'HSSV')->exists();
        if (!$hssvExists) {
            $hssvModuleId = DB::table('modules')->insertGetId([
                'code' => 'HSSV',
                'name' => 'Học sinh - Sinh viên',
                'description' => 'Quản lý Học sinh Sinh viên',
                'icon' => 'graduation-cap',
                'color' => '#AF52DE',
                'route_prefix' => 'hssv',
                'sort_order' => 2,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        } else {
            $hssvModuleId = DB::table('modules')->where('code', 'HSSV')->value('id');
        }

        // 3. Dồn sort_order các module còn lại
        DB::table('modules')->where('code', 'TCHC')->update(['sort_order' => 1]);
        DB::table('modules')->where('code', 'HSSV')->update(['sort_order' => 2]);
        DB::table('modules')->where('code', 'DAO_TAO')->update(['sort_order' => 3]);
        DB::table('modules')->where('code', 'KT_TC')->update(['sort_order' => 4]);
        DB::table('modules')->where('code', 'TUYEN_SINH')->update(['sort_order' => 5]);

        // 4. Chuyển group HSSV từ TCHC sang module HSSV mới
        $tchcModuleId = DB::table('modules')->where('code', 'TCHC')->value('id');
        if ($tchcModuleId && $hssvModuleId) {
            DB::table('module_groups')
                ->where('module_id', $tchcModuleId)
                ->where('code', 'HSSV')
                ->update(['module_id' => $hssvModuleId, 'sort_order' => 1]);
        }

        // 5. Tạo thêm groups cho HSSV (nếu chưa có)
        if ($hssvModuleId) {
            if (!DB::table('module_groups')->where('code', 'HSSV_QLSV')->exists()) {
                DB::table('module_groups')->insert([
                    'module_id' => $hssvModuleId,
                    'code' => 'HSSV_QLSV',
                    'name' => 'Quản lý Sinh viên',
                    'icon' => 'graduation-cap',
                    'sort_order' => 1,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
            if (!DB::table('module_groups')->where('code', 'HSSV_HOCVU')->exists()) {
                DB::table('module_groups')->insert([
                    'module_id' => $hssvModuleId,
                    'code' => 'HSSV_HOCVU',
                    'name' => 'Học vụ',
                    'icon' => 'clipboard-list',
                    'sort_order' => 2,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }

        // 6. Gán module HSSV cho tất cả user đang có TCHC
        if ($tchcModuleId && $hssvModuleId && Schema::hasTable('user_modules')) {
            $userModules = DB::table('user_modules')
                ->where('module_id', $tchcModuleId)
                ->get();

            foreach ($userModules as $um) {
                $exists = DB::table('user_modules')
                    ->where('user_id', $um->user_id)
                    ->where('module_id', $hssvModuleId)
                    ->exists();

                if (!$exists) {
                    DB::table('user_modules')->insert([
                        'user_id' => $um->user_id,
                        'module_id' => $hssvModuleId,
                        'granted_by' => $um->granted_by ?? $um->user_id,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            }
        }
    }

    public function down(): void
    {
        $hssvModuleId = DB::table('modules')->where('code', 'HSSV')->value('id');
        $tchcModuleId = DB::table('modules')->where('code', 'TCHC')->value('id');

        if ($tchcModuleId && $hssvModuleId) {
            DB::table('module_groups')
                ->where('module_id', $hssvModuleId)
                ->where('code', 'HSSV')
                ->update(['module_id' => $tchcModuleId]);

            DB::table('module_groups')
                ->where('module_id', $hssvModuleId)
                ->whereIn('code', ['HSSV_QLSV', 'HSSV_HOCVU'])
                ->delete();

            if (Schema::hasTable('user_modules')) {
                DB::table('user_modules')->where('module_id', $hssvModuleId)->delete();
            }

            DB::table('modules')->where('id', $hssvModuleId)->delete();
        }

        DB::table('modules')->where('code', 'TCHC')->update([
            'code' => 'TCHC_HSSV',
            'name' => 'TCHC-HSSV',
            'description' => 'Tổ chức Hành chính - Học sinh Sinh viên - Công văn Văn thư',
            'sort_order' => 1,
        ]);

        DB::table('modules')->where('code', 'DAO_TAO')->update(['sort_order' => 2]);
        DB::table('modules')->where('code', 'KT_TC')->update(['sort_order' => 3]);
        DB::table('modules')->where('code', 'TUYEN_SINH')->update(['sort_order' => 4]);
    }
};
