<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // ============================================================
        // CẤU HÌNH HỆ SỐ ĐIỂM THEO MÔN HỌC
        // Mỗi môn có hệ số riêng (VD: CC hệ 1, GK hệ 2, Thi hệ 5...)
        // ============================================================
        if (!Schema::hasTable('grade_configs')) {
            Schema::create('grade_configs', function (Blueprint $table) {
                $table->id();
                $table->foreignId('subject_id')->constrained()->onDelete('cascade');
                $table->string('component_code', 20)->comment('VD: CC, GK, TH, CK, TN...');
                $table->string('component_name', 100)->comment('VD: Chuyên cần, Giữa kỳ, Thực hành, Cuối kỳ...');
                $table->unsignedTinyInteger('coefficient')->default(1)->comment('Hệ số: 1, 2, 3, 5...');
                $table->unsignedTinyInteger('display_order')->default(0);
                $table->boolean('is_required')->default(true);
                $table->timestamps();

                $table->unique(['subject_id', 'component_code']);
                $table->index('subject_id');
            });
        }

        // Thêm cột component_scores (JSON) vào bảng grades nếu chưa có
        if (Schema::hasTable('grades') && !Schema::hasColumn('grades', 'component_scores')) {
            Schema::table('grades', function (Blueprint $table) {
                $table->json('component_scores')->nullable()->after('practice_score')
                    ->comment('JSON: {"CC":8,"GK":7,"TH":6,"CK":5} — điểm thành phần linh hoạt');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('grade_configs');
        if (Schema::hasTable('grades') && Schema::hasColumn('grades', 'component_scores')) {
            Schema::table('grades', function (Blueprint $table) {
                $table->dropColumn('component_scores');
            });
        }
    }
};
