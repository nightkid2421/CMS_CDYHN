<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // ============================================================
        // BỘ TIÊU CHÍ ĐÁNH GIÁ
        // ============================================================
        if (!Schema::hasTable('evaluation_criteria_sets')) {
            Schema::create('evaluation_criteria_sets', function (Blueprint $table) {
                $table->id();
                $table->string('name', 200)->comment('VD: Đánh giá CB tháng 8/2025');
                $table->unsignedSmallInteger('year');
                $table->unsignedTinyInteger('month')->nullable()->comment('null = áp dụng cả năm');
                $table->integer('total_max_score')->default(100);
                $table->boolean('is_active')->default(true);
                $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamps();

                $table->index(['year', 'month']);
            });
        }

        // ============================================================
        // TIÊU CHÍ ĐÁNH GIÁ CHI TIẾT
        // ============================================================
        if (!Schema::hasTable('evaluation_criteria')) {
            Schema::create('evaluation_criteria', function (Blueprint $table) {
                $table->id();
                $table->foreignId('criteria_set_id')->constrained('evaluation_criteria_sets')->onDelete('cascade');
                $table->string('title', 300);
                $table->text('description')->nullable();
                $table->integer('max_score')->default(10);
                $table->unsignedInteger('sort_order')->default(0);
                $table->string('category', 50)->nullable()->comment('Nhóm tiêu chí');
                $table->timestamps();

                $table->index(['criteria_set_id', 'sort_order']);
            });
        }

        // ============================================================
        // PHIẾU ĐÁNH GIÁ (mỗi CB mỗi tháng)
        // ============================================================
        if (!Schema::hasTable('evaluations')) {
            Schema::create('evaluations', function (Blueprint $table) {
                $table->id();
                $table->foreignId('criteria_set_id')->constrained('evaluation_criteria_sets')->onDelete('cascade');
                $table->foreignId('staff_id')->constrained('staff')->onDelete('cascade');
                $table->unsignedSmallInteger('year');
                $table->unsignedTinyInteger('month');
                $table->enum('status', ['draft', 'submitted', 'reviewed', 'approved'])->default('draft');
                $table->decimal('self_total_score', 6, 2)->nullable()->comment('Tổng điểm tự chấm');
                $table->decimal('reviewer_total_score', 6, 2)->nullable()->comment('Tổng điểm trưởng phòng');
                $table->string('final_grade', 20)->nullable()->comment('Xuất sắc/Tốt/Khá/TB/Yếu');
                $table->foreignId('reviewer_id')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamp('submitted_at')->nullable();
                $table->timestamp('reviewed_at')->nullable();
                $table->text('note')->nullable();
                $table->timestamps();

                $table->unique(['staff_id', 'year', 'month']);
                $table->index(['year', 'month', 'status']);
            });
        }

        // ============================================================
        // CHI TIẾT ĐIỂM TỪNG TIÊU CHÍ
        // ============================================================
        if (!Schema::hasTable('evaluation_details')) {
            Schema::create('evaluation_details', function (Blueprint $table) {
                $table->id();
                $table->foreignId('evaluation_id')->constrained('evaluations')->onDelete('cascade');
                $table->foreignId('criteria_id')->constrained('evaluation_criteria')->onDelete('cascade');
                $table->decimal('self_score', 5, 2)->nullable()->comment('CB tự chấm');
                $table->decimal('reviewer_score', 5, 2)->nullable()->comment('Trưởng phòng chấm');
                $table->text('note')->nullable();
                $table->timestamps();

                $table->unique(['evaluation_id', 'criteria_id']);
            });
        }

        // ============================================================
        // CƠ SỞ VẬT CHẤT
        // ============================================================
        if (!Schema::hasTable('facilities')) {
            Schema::create('facilities', function (Blueprint $table) {
                $table->id();
                $table->string('code', 30)->unique()->comment('VD: PH-101, TB-012');
                $table->string('name', 200);
                $table->enum('category', ['phong_hoc', 'phong_thuc_hanh', 'van_phong', 'thiet_bi', 'phuong_tien'])->default('phong_hoc');
                $table->string('location', 200)->nullable()->comment('VD: Tầng 1 - Tòa A');
                $table->integer('capacity')->nullable()->comment('Sức chứa (người) nếu là phòng');
                $table->enum('status', ['available', 'in_use', 'maintenance', 'broken'])->default('available');
                $table->json('specifications')->nullable()->comment('Thông số kỹ thuật');
                $table->date('purchase_date')->nullable();
                $table->decimal('purchase_price', 15, 0)->nullable()->comment('Giá mua (VNĐ)');
                $table->string('current_condition', 50)->nullable()->comment('Mới/Tốt/Cũ/Hỏng');
                $table->foreignId('assigned_to_org_id')->nullable()->constrained('organizations')->nullOnDelete();
                $table->text('note')->nullable();
                $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamps();
                $table->softDeletes();

                $table->index(['category', 'status']);
            });
        }

        // ============================================================
        // LỊCH SỬ BẢO TRÌ / SỬA CHỮA
        // ============================================================
        if (!Schema::hasTable('facility_maintenances')) {
            Schema::create('facility_maintenances', function (Blueprint $table) {
                $table->id();
                $table->foreignId('facility_id')->constrained()->onDelete('cascade');
                $table->enum('type', ['bao_tri', 'sua_chua', 'nang_cap'])->default('bao_tri');
                $table->text('description');
                $table->decimal('cost', 15, 0)->nullable()->comment('Chi phí (VNĐ)');
                $table->date('start_date');
                $table->date('end_date')->nullable();
                $table->string('performed_by', 200)->nullable()->comment('Đơn vị/người thực hiện');
                $table->enum('status', ['planned', 'in_progress', 'completed'])->default('planned');
                $table->text('note')->nullable();
                $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamps();

                $table->index(['facility_id', 'start_date']);
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('facility_maintenances');
        Schema::dropIfExists('facilities');
        Schema::dropIfExists('evaluation_details');
        Schema::dropIfExists('evaluations');
        Schema::dropIfExists('evaluation_criteria');
        Schema::dropIfExists('evaluation_criteria_sets');
    }
};
