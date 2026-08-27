<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('graduation_results', function (Blueprint $table) {
            if (!Schema::hasColumn('graduation_results', 'failed_subjects_json')) {
                $table->json('failed_subjects_json')->nullable()->after('reason_ineligible')
                    ->comment('JSON: [{name, code, score}]');
            }
            if (!Schema::hasColumn('graduation_results', 'missing_subjects_count')) {
                $table->unsignedInteger('missing_subjects_count')->default(0)->after('failed_subjects_json')
                    ->comment('Số môn chưa có điểm');
            }
            if (!Schema::hasColumn('graduation_results', 'manual_flags')) {
                $table->json('manual_flags')->nullable()->after('missing_subjects_count')
                    ->comment('JSON: {no_hoc_phi, thieu_ho_so, ky_luat, ghi_chu}');
            }
            if (!Schema::hasColumn('graduation_results', 'exam_number')) {
                $table->string('exam_number', 20)->nullable()->after('manual_flags')
                    ->comment('Số báo danh thi TN');
            }
        });
    }

    public function down(): void
    {
        Schema::table('graduation_results', function (Blueprint $table) {
            $cols = ['failed_subjects_json', 'missing_subjects_count', 'manual_flags', 'exam_number'];
            foreach ($cols as $col) {
                if (Schema::hasColumn('graduation_results', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};
