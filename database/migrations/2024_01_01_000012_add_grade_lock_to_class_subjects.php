<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Thêm cột khóa điểm cho phân công môn
        if (Schema::hasTable('class_subjects') && !Schema::hasColumn('class_subjects', 'grade_locked')) {
            Schema::table('class_subjects', function (Blueprint $table) {
                $table->boolean('grade_locked')->default(false)->after('status');
                $table->timestamp('grade_locked_at')->nullable()->after('grade_locked');
                $table->foreignId('grade_locked_by')->nullable()->after('grade_locked_at')->constrained('users')->nullOnDelete();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('class_subjects', 'grade_locked')) {
            Schema::table('class_subjects', function (Blueprint $table) {
                // Drop FK an toàn - có thể không tồn tại
                try { $table->dropForeign(['grade_locked_by']); } catch (\Exception $e) {}
                try { $table->dropForeign('class_subjects_grade_locked_by_foreign'); } catch (\Exception $e) {}
            });
            Schema::table('class_subjects', function (Blueprint $table) {
                $table->dropColumn(['grade_locked', 'grade_locked_at', 'grade_locked_by']);
            });
        }
    }
};
