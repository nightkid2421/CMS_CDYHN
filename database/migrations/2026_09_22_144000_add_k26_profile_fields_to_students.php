<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('students', function (Blueprint $table) {
            // Thông tin bố mẹ
            $table->string('father_name', 100)->nullable()->after('note')->comment('Họ tên Bố');
            $table->string('father_phone', 30)->nullable()->after('father_name')->comment('SĐT Bố');
            $table->string('mother_name', 100)->nullable()->after('father_phone')->comment('Họ tên Mẹ');
            $table->string('mother_phone', 30)->nullable()->after('mother_name')->comment('SĐT Mẹ');

            // Tình trạng hồ sơ giấy tờ đầu vào theo chuẩn Phòng CT HSSV K26
            $table->string('doc_admission_notice', 50)->nullable()->after('mother_phone')->comment('Giấy báo NH');
            $table->string('doc_curriculum_vitae', 50)->nullable()->after('doc_admission_notice')->comment('Sơ yếu lý lịch');
            $table->string('doc_exam_registration', 50)->nullable()->after('doc_curriculum_vitae')->comment('Phiếu ĐKDT');
            $table->string('doc_id_card', 50)->nullable()->after('doc_exam_registration')->comment('CCCD');
            $table->string('doc_high_school_diploma', 100)->nullable()->after('doc_id_card')->comment('Bằng TN THPT (CNTN)');
            $table->string('doc_high_school_transcript', 50)->nullable()->after('doc_high_school_diploma')->comment('Học bạ THPT');
        });
    }

    public function down(): void
    {
        Schema::table('students', function (Blueprint $table) {
            $table->dropColumn([
                'father_name',
                'father_phone',
                'mother_name',
                'mother_phone',
                'doc_admission_notice',
                'doc_curriculum_vitae',
                'doc_exam_registration',
                'doc_id_card',
                'doc_high_school_diploma',
                'doc_high_school_transcript',
            ]);
        });
    }
};
