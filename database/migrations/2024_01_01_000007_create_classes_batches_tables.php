<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // ============================================================
        // BẢNG BATCHES — Khóa học (VD: Khóa 2024, Khóa 2025)
        // ============================================================
        Schema::create('batches', function (Blueprint $table) {
            $table->id();
            $table->string('code', 20)->unique()->comment('VD: K2024, K2025');
            $table->string('name', 200)->comment('VD: Khóa 2024-2027');
            $table->year('start_year')->comment('Năm bắt đầu');
            $table->year('end_year')->nullable()->comment('Năm kết thúc dự kiến');
            $table->integer('duration_years')->default(3)->comment('Thời gian đào tạo (năm)');
            $table->enum('status', ['dang_tuyen', 'dang_hoc', 'da_tot_nghiep', 'dong'])
                  ->default('dang_tuyen')->comment('Trạng thái khóa');
            $table->text('note')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();
        });

        // ============================================================
        // BẢNG STUDENT_CLASSES — Lớp học (VD: Điều dưỡng K24A, Dược K24B)
        // ============================================================
        Schema::create('student_classes', function (Blueprint $table) {
            $table->id();
            $table->string('code', 30)->unique()->comment('VD: DD_K24A, DS_K24B');
            $table->string('name', 200)->comment('VD: Điều dưỡng K24 nhóm A');
            $table->foreignId('batch_id')->constrained('batches')->onDelete('cascade')->comment('Thuộc khóa');
            $table->foreignId('organization_id')->nullable()->constrained('organizations')->nullOnDelete()->comment('Thuộc Khoa/Phòng');
            $table->string('class_group', 10)->nullable()->comment('Nhóm: A, B, C... (null = lớp chính không chia nhóm)');
            $table->unsignedBigInteger('parent_class_id')->nullable()->comment('Lớp cha (nếu là nhóm con)');
            $table->unsignedBigInteger('homeroom_teacher_id')->nullable()->comment('GVCN - FK staff');
            $table->integer('capacity')->nullable()->comment('Sĩ số tối đa');
            $table->string('training_program', 200)->nullable()->comment('Chương trình đào tạo');
            $table->enum('status', ['active', 'graduated', 'closed'])->default('active');
            $table->unsignedInteger('sort_order')->default(0);
            $table->text('note')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('parent_class_id')->references('id')->on('student_classes')->nullOnDelete();
            $table->foreign('homeroom_teacher_id')->references('id')->on('staff')->nullOnDelete();

            $table->index(['batch_id', 'status']);
            $table->index('organization_id');
            $table->index('parent_class_id');
        });

        // ============================================================
        // BẢNG STUDENT_CLASS_HISTORY — Lịch sử chuyển lớp/khóa
        // ============================================================
        Schema::create('student_class_history', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained()->onDelete('cascade');
            $table->unsignedBigInteger('from_class_id')->nullable();
            $table->unsignedBigInteger('to_class_id')->nullable();
            $table->unsignedBigInteger('from_batch_id')->nullable();
            $table->unsignedBigInteger('to_batch_id')->nullable();
            $table->enum('transfer_type', ['nhap_hoc', 'chuyen_lop', 'chuyen_khoa', 'chuyen_nhom', 'tot_nghiep'])
                  ->comment('Loại: nhập học, chuyển lớp, chuyển khóa, chuyển nhóm, tốt nghiệp');
            $table->string('decision_number', 50)->nullable()->comment('Số quyết định');
            $table->date('effective_date')->nullable();
            $table->text('reason')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->foreign('from_class_id')->references('id')->on('student_classes')->nullOnDelete();
            $table->foreign('to_class_id')->references('id')->on('student_classes')->nullOnDelete();
            $table->foreign('from_batch_id')->references('id')->on('batches')->nullOnDelete();
            $table->foreign('to_batch_id')->references('id')->on('batches')->nullOnDelete();

            $table->index(['student_id', 'transfer_type']);
        });

        // ============================================================
        // CẬP NHẬT BẢNG STUDENTS — Thêm FK class_id, batch_id
        // ============================================================
        Schema::table('students', function (Blueprint $table) {
            // class_id đã có sẵn (nullable unsignedBigInteger), chỉ cần thêm FK
            $table->foreign('class_id')->references('id')->on('student_classes')->nullOnDelete();

            // Thêm cột batch_id riêng (tách khỏi admission_batch_id vì batch giờ là FK thực)
            $table->unsignedBigInteger('batch_id')->nullable()->after('class_id')->comment('FK khóa học');
            $table->foreign('batch_id')->references('id')->on('batches')->nullOnDelete();

            // Index cho lọc
            $table->index(['class_id', 'status']);
            $table->index('batch_id');
        });
    }

    public function down(): void
    {
        Schema::table('students', function (Blueprint $table) {
            $table->dropForeign(['class_id']);
            $table->dropForeign(['batch_id']);
            $table->dropIndex(['class_id', 'status']);
            $table->dropIndex(['batch_id']);
            $table->dropColumn('batch_id');
        });
        Schema::dropIfExists('student_class_history');
        Schema::dropIfExists('student_classes');
        Schema::dropIfExists('batches');
    }
};
