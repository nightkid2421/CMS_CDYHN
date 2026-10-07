<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('retake_fees')) {
            Schema::create('retake_fees', function (Blueprint $table) {
                $table->id();
                $table->string('receipt_number')->unique(); // PT-HL2026-00001 or PT-TL2026-00001
                $table->foreignId('student_id')->constrained('students')->cascadeOnDelete();
                $table->foreignId('class_id')->nullable()->constrained('student_classes')->nullOnDelete();
                $table->foreignId('batch_id')->nullable()->constrained('batches')->nullOnDelete();
                $table->foreignId('subject_id')->nullable()->constrained('subjects')->nullOnDelete();
                
                $table->string('type')->default('hoc_lai'); // hoc_lai, thi_lai, cai_thien
                $table->string('subject_name'); // Tên môn học
                $table->string('subject_code')->nullable(); // Mã môn học
                $table->integer('credits')->default(2); // Số tín chỉ
                $table->decimal('unit_price', 12, 2)->default(350000); // Đơn giá / tín chỉ hoặc đơn giá thi lại
                $table->decimal('total_amount', 12, 2)->default(0); // Thành tiền
                $table->decimal('paid_amount', 12, 2)->default(0); // Đã nộp
                
                $table->string('payment_method')->default('chuyen_khoan'); // tien_mat, chuyen_khoan
                $table->dateTime('payment_date')->nullable();
                $table->string('status')->default('da_thu'); // da_thu, chua_thu, da_huy
                
                $table->string('academic_year')->nullable(); // 2026 - 2027
                $table->integer('semester_number')->nullable(); // 1 -> 6
                $table->string('session_name')->nullable(); // Đợt thi / Đợt học lại
                $table->text('note')->nullable();
                
                $table->foreignId('collector_id')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('retake_fees');
    }
};
