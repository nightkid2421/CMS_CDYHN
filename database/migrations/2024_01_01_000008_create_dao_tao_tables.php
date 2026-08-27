<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // ============================================================
        // CHƯƠNG TRÌNH ĐÀO TẠO
        // ============================================================
        if (!Schema::hasTable('training_programs')) {
            Schema::create('training_programs', function (Blueprint $table) {
                $table->id();
                $table->string('code', 30)->unique()->comment('VD: CD_DD, TC_DS');
                $table->string('name', 200)->comment('VD: Cao đẳng Điều dưỡng');
                $table->enum('level', ['cao_dang', 'trung_cap', 'so_cap', 'chung_chi'])->default('cao_dang');
                $table->integer('duration_months')->default(36)->comment('Thời gian đào tạo (tháng)');
                $table->integer('total_credits')->default(0)->comment('Tổng tín chỉ');
                $table->unsignedBigInteger('organization_id')->nullable()->comment('FK Khoa phụ trách');
                $table->enum('status', ['active', 'draft', 'archived'])->default('active');
                $table->text('description')->nullable();
                $table->text('objectives')->nullable()->comment('Mục tiêu đào tạo');
                $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamps();
                $table->softDeletes();

                $table->foreign('organization_id')->references('id')->on('organizations')->nullOnDelete();
                $table->index(['level', 'status']);
            });
        }

        // ============================================================
        // MÔN HỌC
        // ============================================================
        if (!Schema::hasTable('subjects')) {
            Schema::create('subjects', function (Blueprint $table) {
                $table->id();
                $table->string('code', 20)->unique()->comment('VD: DD101, DS201');
                $table->string('name', 200);
                $table->integer('credits')->default(2);
                $table->integer('theory_hours')->default(0)->comment('Số tiết lý thuyết');
                $table->integer('practice_hours')->default(0)->comment('Số tiết thực hành');
                $table->enum('subject_type', ['bat_buoc', 'tu_chon', 'thuc_tap', 'lam_sang'])->default('bat_buoc');
                $table->foreignId('training_program_id')->nullable()->constrained()->nullOnDelete();
                $table->unsignedTinyInteger('semester_order')->default(1)->comment('Học kỳ thứ mấy trong CTĐT');
                $table->unsignedInteger('sort_order')->default(0);
                $table->enum('status', ['active', 'inactive'])->default('active');
                $table->text('description')->nullable();
                $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamps();
                $table->softDeletes();

                $table->index(['training_program_id', 'semester_order']);
            });
        }

        // ============================================================
        // ĐIỀU KIỆN TIÊN QUYẾT MÔN HỌC
        // ============================================================
        if (!Schema::hasTable('subject_prerequisites')) {
            Schema::create('subject_prerequisites', function (Blueprint $table) {
                $table->id();
                $table->foreignId('subject_id')->constrained()->onDelete('cascade');
                $table->unsignedBigInteger('prerequisite_subject_id');
                $table->timestamps();

                $table->foreign('prerequisite_subject_id')->references('id')->on('subjects')->onDelete('cascade');
                $table->unique(['subject_id', 'prerequisite_subject_id'], 'subj_prereq_unique');
            });
        }

        // ============================================================
        // HỌC KỲ THỰC TẾ
        // ============================================================
        if (!Schema::hasTable('semesters')) {
            Schema::create('semesters', function (Blueprint $table) {
                $table->id();
                $table->string('name', 100)->comment('VD: Học kỳ 1 - 2024-2025');
                $table->string('code', 20)->unique()->comment('VD: HK1_2024');
                $table->unsignedBigInteger('batch_id')->nullable()->comment('FK khóa');
                $table->string('academic_year', 20)->comment('VD: 2024-2025');
                $table->unsignedTinyInteger('semester_number')->default(1)->comment('1, 2, hoặc 3 (hè)');
                $table->date('start_date');
                $table->date('end_date');
                $table->enum('status', ['chua_bat_dau', 'dang_dien_ra', 'ket_thuc'])->default('chua_bat_dau');
                $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamps();

                $table->foreign('batch_id')->references('id')->on('batches')->nullOnDelete();
                $table->index(['academic_year', 'semester_number']);
            });
        }

        // ============================================================
        // PHÂN CÔNG GIẢNG DẠY (Lớp - Môn - GV)
        // ============================================================
        if (!Schema::hasTable('class_subjects')) {
            Schema::create('class_subjects', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('student_class_id')->comment('FK lớp');
                $table->foreignId('subject_id')->constrained()->onDelete('cascade');
                $table->foreignId('semester_id')->constrained()->onDelete('cascade');
                $table->unsignedBigInteger('teacher_id')->nullable()->comment('FK giảng viên');
                $table->string('room', 50)->nullable()->comment('Phòng học');
                $table->json('schedule_info')->nullable()->comment('TKB: {day, start_period, end_period}');
                $table->integer('max_students')->nullable();
                $table->enum('status', ['active', 'completed', 'cancelled'])->default('active');
                $table->text('note')->nullable();
                $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamps();

                $table->foreign('student_class_id')->references('id')->on('student_classes')->onDelete('cascade');
                $table->foreign('teacher_id')->references('id')->on('staff')->nullOnDelete();
                $table->unique(['student_class_id', 'subject_id', 'semester_id'], 'class_subj_sem_unique');
                $table->index(['semester_id', 'teacher_id']);
            });
        }

        // ============================================================
        // BẢNG ĐIỂM
        // ============================================================
        if (!Schema::hasTable('grades')) {
            Schema::create('grades', function (Blueprint $table) {
                $table->id();
                $table->foreignId('student_id')->constrained()->onDelete('cascade');
                $table->foreignId('class_subject_id')->constrained()->onDelete('cascade');
                $table->decimal('attendance_score', 4, 1)->nullable()->comment('Điểm chuyên cần (0-10)');
                $table->decimal('midterm_score', 4, 1)->nullable()->comment('Điểm giữa kỳ');
                $table->decimal('final_score', 4, 1)->nullable()->comment('Điểm cuối kỳ');
                $table->decimal('practice_score', 4, 1)->nullable()->comment('Điểm thực hành');
                $table->decimal('average_score', 4, 1)->nullable()->comment('Điểm TB tổng kết');
                $table->string('grade_letter', 5)->nullable()->comment('A, B+, B, C+, C, D, F');
                $table->enum('grade_status', ['dat', 'khong_dat', 'mien', 'chua_hoan_thanh'])->default('chua_hoan_thanh');
                $table->unsignedTinyInteger('attempt_number')->default(1)->comment('Lần thi thứ');
                $table->text('note')->nullable();
                $table->foreignId('graded_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamps();

                $table->unique(['student_id', 'class_subject_id', 'attempt_number'], 'grade_unique');
                $table->index(['student_id', 'grade_status']);
            });
        }

        // ============================================================
        // PHÚC KHẢO
        // ============================================================
        if (!Schema::hasTable('grade_appeals')) {
            Schema::create('grade_appeals', function (Blueprint $table) {
                $table->id();
                $table->foreignId('grade_id')->constrained()->onDelete('cascade');
                $table->foreignId('student_id')->constrained()->onDelete('cascade');
                $table->text('reason');
                $table->enum('status', ['cho_xu_ly', 'dang_xu_ly', 'chap_nhan', 'tu_choi'])->default('cho_xu_ly');
                $table->decimal('old_score', 4, 1)->nullable();
                $table->decimal('new_score', 4, 1)->nullable();
                $table->text('resolution_note')->nullable();
                $table->foreignId('resolved_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamp('resolved_at')->nullable();
                $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamps();

                $table->index(['student_id', 'status']);
            });
        }

        // ============================================================
        // ĐỢT XÉT TỐT NGHIỆP
        // ============================================================
        if (!Schema::hasTable('graduation_batches')) {
            Schema::create('graduation_batches', function (Blueprint $table) {
                $table->id();
                $table->string('name', 200)->comment('VD: Đợt xét TN tháng 6/2027');
                $table->unsignedBigInteger('batch_id')->nullable()->comment('FK khóa');
                $table->foreignId('training_program_id')->nullable()->constrained()->nullOnDelete();
                $table->string('decision_number', 50)->nullable();
                $table->date('decision_date')->nullable();
                $table->enum('status', ['du_thao', 'da_duyet', 'da_cap_bang'])->default('du_thao');
                $table->unsignedInteger('total_students')->default(0);
                $table->text('note')->nullable();
                $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamps();

                $table->foreign('batch_id')->references('id')->on('batches')->nullOnDelete();
            });
        }

        // ============================================================
        // KẾT QUẢ TỐT NGHIỆP
        // ============================================================
        if (!Schema::hasTable('graduation_results')) {
            Schema::create('graduation_results', function (Blueprint $table) {
                $table->id();
                $table->foreignId('graduation_batch_id')->constrained()->onDelete('cascade');
                $table->foreignId('student_id')->constrained()->onDelete('cascade');
                $table->decimal('gpa', 4, 2)->nullable()->comment('Điểm TB tích lũy');
                $table->integer('total_credits_earned')->default(0);
                $table->enum('classification', ['xuat_sac', 'gioi', 'kha', 'trung_binh'])->nullable();
                $table->boolean('is_eligible')->default(false)->comment('Đủ điều kiện TN');
                $table->text('reason_ineligible')->nullable();
                $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamps();

                $table->unique(['graduation_batch_id', 'student_id']);
                $table->index(['student_id', 'is_eligible']);
            });
        }

        // ============================================================
        // VĂN BẰNG / CHỨNG CHỈ
        // ============================================================
        if (!Schema::hasTable('diplomas')) {
            Schema::create('diplomas', function (Blueprint $table) {
                $table->id();
                $table->foreignId('graduation_result_id')->nullable()->constrained()->nullOnDelete();
                $table->foreignId('student_id')->constrained()->onDelete('cascade');
                $table->string('diploma_number', 50)->unique()->comment('Số hiệu VB');
                $table->string('diploma_book_number', 50)->nullable()->comment('Số vào sổ cấp VB');
                $table->date('issued_date');
                $table->string('training_program_name', 200)->comment('Tên CTĐT ghi trên VB');
                $table->enum('classification', ['xuat_sac', 'gioi', 'kha', 'trung_binh'])->nullable();
                $table->string('signer_name', 100)->nullable();
                $table->string('signer_title', 100)->nullable();
                $table->enum('status', ['da_cap', 'chua_nhan', 'da_nhan', 'huy'])->default('da_cap');
                $table->date('received_date')->nullable();
                $table->string('received_by', 200)->nullable()->comment('Người nhận (SV hoặc ủy quyền)');
                $table->text('note')->nullable();
                $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamps();

                $table->index(['student_id', 'status']);
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('diplomas');
        Schema::dropIfExists('graduation_results');
        Schema::dropIfExists('graduation_batches');
        Schema::dropIfExists('grade_appeals');
        Schema::dropIfExists('grades');
        Schema::dropIfExists('class_subjects');
        // Không drop semesters vì có thể là bảng cũ
        // Schema::dropIfExists('semesters');
        Schema::dropIfExists('subject_prerequisites');
        Schema::dropIfExists('subjects');
        Schema::dropIfExists('training_programs');
    }
};
