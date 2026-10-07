<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('students', function (Blueprint $table) {
            // Địa chỉ chi tiết (tách thành 3 cấp theo Excel K26N4)
            $table->string('hamlet', 200)->nullable()->after('permanent_address')
                  ->comment('Xóm/Thôn/Tổ/TDP');
            $table->string('ward', 200)->nullable()->after('hamlet')
                  ->comment('Xã/Phường');
            $table->string('province', 200)->nullable()->after('ward')
                  ->comment('Tỉnh/Thành phố');

            // Trường THPT & Tuyển sinh
            $table->string('high_school', 200)->nullable()->after('province')
                  ->comment('Trường THPT đã tốt nghiệp');
            $table->string('admission_area', 20)->nullable()->after('high_school')
                  ->comment('Khu vực tuyển sinh: KV1, KV2, KV2-NT, KV3');
            $table->string('priority_object', 20)->nullable()->after('admission_area')
                  ->comment('Đối tượng ưu tiên');

            // Khối xét tuyển & Điểm thi
            $table->string('admission_exam_group', 10)->nullable()->after('priority_object')
                  ->comment('Khối xét tuyển: B00, C03, D01');
            $table->decimal('exam_score_1', 4, 1)->nullable()->after('admission_exam_group')
                  ->comment('Điểm môn 1');
            $table->decimal('exam_score_2', 4, 1)->nullable()->after('exam_score_1')
                  ->comment('Điểm môn 2');
            $table->decimal('exam_score_3', 4, 1)->nullable()->after('exam_score_2')
                  ->comment('Điểm môn 3');
            $table->decimal('exam_total_score', 5, 1)->nullable()->after('exam_score_3')
                  ->comment('Tổng điểm xét tuyển');

            // Ghi chú
            $table->text('note')->nullable()->after('exam_total_score')
                  ->comment('Ghi chú chung');
        });
    }

    public function down(): void
    {
        Schema::table('students', function (Blueprint $table) {
            $table->dropColumn([
                'hamlet', 'ward', 'province',
                'high_school', 'admission_area', 'priority_object',
                'admission_exam_group',
                'exam_score_1', 'exam_score_2', 'exam_score_3', 'exam_total_score',
                'note',
            ]);
        });
    }
};
