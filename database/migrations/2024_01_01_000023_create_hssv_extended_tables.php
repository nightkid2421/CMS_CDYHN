<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // ── 1. Kỷ luật sinh viên ──────────────────────────────────────
        if (!Schema::hasTable('discipline_records')) {
            Schema::create('discipline_records', function (Blueprint $table) {
                $table->id();
                $table->foreignId('student_id')->constrained('students')->cascadeOnDelete();
                $table->string('type')->default('canh_bao');
                // canh_bao, khien_trach, canh_cao, dinh_chi, xoa_ten
                $table->string('decision_number')->nullable(); // Số quyết định
                $table->date('decision_date')->nullable();
                $table->date('effective_from')->nullable();
                $table->date('effective_to')->nullable();
                $table->text('reason')->nullable(); // Lý do kỷ luật
                $table->text('content')->nullable(); // Nội dung quyết định
                $table->string('status')->default('hieu_luc');
                // hieu_luc, het_hieu_luc, huy
                $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
                $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamps();
            });
        }

        // ── 2. Khen thưởng sinh viên ──────────────────────────────────
        if (!Schema::hasTable('rewards')) {
            Schema::create('rewards', function (Blueprint $table) {
                $table->id();
                $table->foreignId('student_id')->constrained('students')->cascadeOnDelete();
                $table->string('type')->default('hoc_bong_khuyen_hoc');
                // hoc_bong_khuyen_hoc, thanh_tich_xuat_sac, chien_si_thi_dua, bang_khen, giay_khen
                $table->string('decision_number')->nullable();
                $table->date('decision_date')->nullable();
                $table->string('academic_year')->nullable(); // 2026 - 2027
                $table->string('semester')->nullable(); // HK1, HK2, Ca nam
                $table->decimal('amount', 12, 2)->nullable(); // Giá trị học bổng (nếu có)
                $table->text('content')->nullable(); // Nội dung khen thưởng
                $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamps();
            });
        }

        // ── 3. Loại chính sách HSSV ───────────────────────────────────
        if (!Schema::hasTable('policy_types')) {
            Schema::create('policy_types', function (Blueprint $table) {
                $table->id();
                $table->string('code')->unique(); // HOC_BONG, MIEN_GIAM, TRO_CAP...
                $table->string('name'); // Tên chính sách
                $table->string('category')->default('hoc_bong');
                // hoc_bong, mien_giam, tro_cap, uu_tien
                $table->text('description')->nullable();
                $table->boolean('is_active')->default(true);
                $table->integer('sort_order')->default(0);
                $table->timestamps();
            });
        }

        // ── 4. Lịch sử chuyển lớp ────────────────────────────────────
        if (!Schema::hasTable('student_class_histories')) {
            Schema::create('student_class_histories', function (Blueprint $table) {
                $table->id();
                $table->foreignId('student_id')->constrained('students')->cascadeOnDelete();
                $table->foreignId('from_class_id')->nullable()->constrained('student_classes')->nullOnDelete();
                $table->foreignId('to_class_id')->nullable()->constrained('student_classes')->nullOnDelete();
                $table->date('transfer_date');
                $table->string('reason')->nullable();
                $table->string('decision_number')->nullable();
                $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('student_class_histories');
        Schema::dropIfExists('policy_types');
        Schema::dropIfExists('rewards');
        Schema::dropIfExists('discipline_records');
    }
};
