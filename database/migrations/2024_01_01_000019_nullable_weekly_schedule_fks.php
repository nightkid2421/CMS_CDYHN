<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Cho phép tạo lịch phân công chỉ có ghi chú (không bắt buộc lớp/môn).
     * Dùng raw SQL vì ->change() cần doctrine/dbal.
     */
    public function up(): void
    {
        if (Schema::hasTable('weekly_schedules')) {
            // Bỏ FK trước
            try { DB::statement('ALTER TABLE weekly_schedules DROP FOREIGN KEY weekly_schedules_subject_id_foreign'); } catch (\Exception $e) {}
            try { DB::statement('ALTER TABLE weekly_schedules DROP FOREIGN KEY weekly_schedules_student_class_id_foreign'); } catch (\Exception $e) {}

            // Cho phép NULL
            DB::statement('ALTER TABLE weekly_schedules MODIFY student_class_id BIGINT UNSIGNED NULL');
            DB::statement('ALTER TABLE weekly_schedules MODIFY subject_id BIGINT UNSIGNED NULL');

            // Tạo lại FK
            try {
                Schema::table('weekly_schedules', function (Blueprint $table) {
                    $table->foreign('student_class_id')->references('id')->on('student_classes')->nullOnDelete();
                    $table->foreign('subject_id')->references('id')->on('subjects')->nullOnDelete();
                });
            } catch (\Exception $e) {}
        }
    }

    public function down(): void {}
};
