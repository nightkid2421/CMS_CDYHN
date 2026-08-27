<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Chỉnh sửa nghiệp vụ ĐT:
     * 1. Thêm cột pivot subject_training_program (mã môn theo CTĐT, nhóm, loại, giờ)
     * 2. Tạo bảng weekly_schedules (TKB tuần) — teacher_id FK → staff
     * 3. Thêm cột thi TN vào graduation_results
     */
    public function up(): void
    {
        // ============================================================
        // 1. THÊM CỘT PIVOT subject_training_program
        // ============================================================
        if (Schema::hasTable('subject_training_program')) {
            Schema::table('subject_training_program', function (Blueprint $table) {
                if (!Schema::hasColumn('subject_training_program', 'subject_code_in_program')) {
                    $table->string('subject_code_in_program', 20)->nullable()
                          ->after('training_program_id')
                          ->comment('Mã MH trong CTĐT, VD: MH 01, MĐ 07');
                }
                if (!Schema::hasColumn('subject_training_program', 'subject_group')) {
                    $table->enum('subject_group', ['mon_chung', 'co_so', 'chuyen_nganh', 'tu_chon'])
                          ->nullable()->after('subject_code_in_program')
                          ->comment('Nhóm: chung/cơ sở/chuyên ngành/tự chọn');
                }
                if (!Schema::hasColumn('subject_training_program', 'subject_type_code')) {
                    $table->enum('subject_type_code', ['MH', 'MD'])->default('MH')
                          ->after('subject_group')
                          ->comment('MH=Môn học, MĐ=Mô đun');
                }
                if (!Schema::hasColumn('subject_training_program', 'theory_hours_in_program')) {
                    $table->unsignedInteger('theory_hours_in_program')->nullable()
                          ->after('subject_type_code')
                          ->comment('Giờ LT trong CTĐT này');
                }
                if (!Schema::hasColumn('subject_training_program', 'practice_hours_in_program')) {
                    $table->unsignedInteger('practice_hours_in_program')->nullable()
                          ->after('theory_hours_in_program')
                          ->comment('Giờ TH trong CTĐT này');
                }
                if (!Schema::hasColumn('subject_training_program', 'total_hours_in_program')) {
                    $table->unsignedInteger('total_hours_in_program')->nullable()
                          ->after('practice_hours_in_program')
                          ->comment('Tổng giờ trong CTĐT này');
                }
            });
        }

        // ============================================================
        // 2. BẢNG WEEKLY SCHEDULES (TKB theo tuần)
        //    teacher_id FK → staff (dùng chung dữ liệu TCHC)
        // ============================================================
        if (!Schema::hasTable('weekly_schedules')) {
            Schema::create('weekly_schedules', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('student_class_id')->comment('FK → student_classes');
                $table->foreignId('subject_id')->constrained()->onDelete('cascade');
                $table->unsignedBigInteger('teacher_id')->nullable()->comment('FK → staff (giảng viên)');
                $table->date('week_start_date')->comment('Ngày thứ 2 đầu tuần');
                $table->unsignedTinyInteger('day_of_week')->comment('2=T2, 3=T3... 8=CN');
                $table->enum('session', ['sang', 'chieu', 'toi'])->comment('Buổi: sáng/chiều/tối(online)');
                $table->string('room', 50)->nullable()->comment('Phòng học');
                $table->enum('lesson_type', ['ly_thuyet', 'thuc_hanh', 'thi'])->default('ly_thuyet');
                $table->text('note')->nullable();
                $table->json('external_conflict')->nullable()
                      ->comment('Thông tin trùng lịch liên trường: [{school, detail}]');
                $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamps();

                $table->foreign('student_class_id')->references('id')->on('student_classes')->onDelete('cascade');
                $table->foreign('teacher_id')->references('id')->on('staff')->nullOnDelete();

                // Check trùng lịch GV: cùng GV + cùng ngày + cùng buổi
                $table->index(['teacher_id', 'week_start_date', 'day_of_week', 'session'], 'ws_teacher_conflict');
                // Lấy TKB lớp trong tuần
                $table->index(['student_class_id', 'week_start_date'], 'ws_class_week');
            });
        }

        // ============================================================
        // 2b. BẢNG CHỌN GV CHO PHÂN CÔNG GD (ban đầu trống)
        // ============================================================
        if (!Schema::hasTable('teaching_board_staff')) {
            Schema::create('teaching_board_staff', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('staff_id')->comment('FK → staff');
                $table->unsignedSmallInteger('sort_order')->default(0);
                $table->foreignId('added_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamps();

                $table->foreign('staff_id')->references('id')->on('staff')->onDelete('cascade');
                $table->unique('staff_id');
            });
        }

        // ============================================================
        // 3. THÊM CỘT THI TỐT NGHIỆP vào graduation_results
        // ============================================================
        if (Schema::hasTable('graduation_results')) {
            Schema::table('graduation_results', function (Blueprint $table) {
                if (!Schema::hasColumn('graduation_results', 'exam_politics_score')) {
                    $table->decimal('exam_politics_score', 4, 1)->nullable()
                          ->after('exam_number')
                          ->comment('Điểm thi TN: Chính trị');
                }
                if (!Schema::hasColumn('graduation_results', 'exam_theory_score')) {
                    $table->decimal('exam_theory_score', 4, 1)->nullable()
                          ->after('exam_politics_score')
                          ->comment('Điểm thi TN: Lý thuyết');
                }
                if (!Schema::hasColumn('graduation_results', 'exam_practice_score')) {
                    $table->decimal('exam_practice_score', 4, 1)->nullable()
                          ->after('exam_theory_score')
                          ->comment('Điểm thi TN: Thực hành');
                }
                if (!Schema::hasColumn('graduation_results', 'exam_passed')) {
                    $table->boolean('exam_passed')->nullable()
                          ->after('exam_practice_score')
                          ->comment('Đạt thi TN: cả 3 môn >= 5.0');
                }
                if (!Schema::hasColumn('graduation_results', 'all_subjects_passed')) {
                    $table->boolean('all_subjects_passed')->nullable()
                          ->after('exam_passed')
                          ->comment('Đã hoàn thành hết các môn trong CTĐT');
                }
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('weekly_schedules');
        Schema::dropIfExists('teaching_board_staff');

        if (Schema::hasTable('subject_training_program')) {
            Schema::table('subject_training_program', function (Blueprint $table) {
                $cols = ['subject_code_in_program', 'subject_group', 'subject_type_code',
                         'theory_hours_in_program', 'practice_hours_in_program', 'total_hours_in_program'];
                foreach ($cols as $col) {
                    if (Schema::hasColumn('subject_training_program', $col)) {
                        $table->dropColumn($col);
                    }
                }
            });
        }

        if (Schema::hasTable('graduation_results')) {
            Schema::table('graduation_results', function (Blueprint $table) {
                $cols = ['exam_politics_score', 'exam_theory_score', 'exam_practice_score',
                         'exam_passed', 'all_subjects_passed'];
                foreach ($cols as $col) {
                    if (Schema::hasColumn('graduation_results', $col)) {
                        $table->dropColumn($col);
                    }
                }
            });
        }
    }
};
