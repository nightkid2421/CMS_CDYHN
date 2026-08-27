<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // ============================================================
        // THỜI KHÓA BIỂU
        // ============================================================
        if (!Schema::hasTable('timetables')) {
            Schema::create('timetables', function (Blueprint $table) {
                $table->id();
                $table->foreignId('class_subject_id')->constrained()->onDelete('cascade');
                $table->unsignedBigInteger('student_class_id')->nullable()->comment('NULL = cả lớp chung');
                $table->unsignedTinyInteger('day_of_week')->comment('2=T2, 3=T3... 8=CN');
                $table->enum('session', ['sang', 'chieu'])->comment('Buổi');
                $table->enum('lesson_type', ['ly_thuyet', 'thuc_hanh'])->default('ly_thuyet');
                $table->string('time_start', 5)->nullable()->comment('VD: 07:30');
                $table->string('time_end', 5)->nullable()->comment('VD: 11:15');
                $table->string('room', 50)->nullable();
                $table->date('effective_date')->nullable()->comment('Áp dụng từ ngày');
                $table->date('end_date')->nullable()->comment('Đến ngày');
                $table->unsignedTinyInteger('week_start')->nullable()->comment('Từ tuần');
                $table->unsignedTinyInteger('week_end')->nullable()->comment('Đến tuần');
                $table->text('note')->nullable();
                $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamps();

                $table->foreign('student_class_id')->references('id')->on('student_classes')->nullOnDelete();
                $table->index(['class_subject_id', 'day_of_week']);
                $table->index(['student_class_id', 'day_of_week', 'session']);
            });
        }

        // ============================================================
        // LỊCH THI
        // Ca 1: 7h30-9h15 | Ca 2: 9h30-11h15 | Ca 3: 13h-14h15 | Ca 4: 14h30-16h15
        // ============================================================
        if (!Schema::hasTable('exam_schedules')) {
            Schema::create('exam_schedules', function (Blueprint $table) {
                $table->id();
                $table->foreignId('class_subject_id')->constrained()->onDelete('cascade');
                $table->unsignedBigInteger('student_class_id')->nullable()->comment('NULL = cả lớp chung');
                $table->date('exam_date');
                $table->enum('exam_slot', ['ca1', 'ca2', 'ca3', 'ca4'])->comment('Ca 1-4');
                $table->enum('exam_type', ['giua_ky', 'cuoi_ky', 'phuc_khao'])->default('cuoi_ky');
                $table->string('room', 50)->nullable();
                $table->json('supervisor_ids')->nullable()->comment('DS giám thị [staff_id,...]');
                $table->text('note')->nullable();
                $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamps();

                $table->foreign('student_class_id')->references('id')->on('student_classes')->nullOnDelete();
                $table->index(['exam_date', 'exam_slot']);
                $table->index(['class_subject_id', 'exam_type']);
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('exam_schedules');
        Schema::dropIfExists('timetables');
    }
};
