<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Bổ sung cột `source` vào retake_fees để phân biệt:
     *   manual   = Kế toán tạo tay
     *   dao_tao  = Phòng Đào tạo chuyển sang
     */
    public function up(): void
    {
        Schema::table('retake_fees', function (Blueprint $table) {
            if (!Schema::hasColumn('retake_fees', 'source')) {
                $table->string('source')->default('manual')->after('collector_id')
                    ->comment('manual=kế toán tạo tay, dao_tao=đào tạo chuyển sang');
            }
        });
    }

    public function down(): void
    {
        Schema::table('retake_fees', function (Blueprint $table) {
            $table->dropColumnIfExists('source');
        });
    }
};
