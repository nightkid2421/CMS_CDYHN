<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. NGUỒN THU (Học phí, Lệ phí, Dịch vụ, ...)
        if (!Schema::hasTable('fee_revenue_sources')) {
            Schema::create('fee_revenue_sources', function (Blueprint $table) {
                $table->id();
                $table->string('code', 50)->unique();
                $table->string('name', 200);
                $table->string('type', 50)->default('hoc_phi')->comment('hoc_phi, le_phi, dich_vu, khac');
                $table->text('description')->nullable();
                $table->boolean('is_active')->default(true);
                $table->integer('sort_order')->default(0);
                $table->timestamps();
            });
        }

        // 2. BIỂU HỌC PHÍ & DANH MỤC PHÍ
        if (!Schema::hasTable('fee_catalogs')) {
            Schema::create('fee_catalogs', function (Blueprint $table) {
                $table->id();
                $table->string('code', 50)->unique();
                $table->string('name', 200);
                $table->foreignId('source_id')->nullable()->constrained('fee_revenue_sources')->nullOnDelete();
                $table->foreignId('program_id')->nullable()->constrained('training_programs')->nullOnDelete();
                $table->foreignId('batch_id')->nullable()->constrained('batches')->nullOnDelete();
                $table->integer('semester_number')->nullable();
                $table->decimal('amount', 15, 2)->default(0);
                $table->string('calculation_unit', 50)->default('ky')->comment('ky, tin_chi, thang, nam');
                $table->boolean('is_mandatory')->default(true);
                $table->integer('due_days')->default(30)->comment('Số ngày hạn nộp');
                $table->text('description')->nullable();
                $table->string('status', 20)->default('active');
                $table->timestamps();
            });
        }

        // 3. CÔNG NỢ SINH VIÊN
        if (!Schema::hasTable('student_debts')) {
            Schema::create('student_debts', function (Blueprint $table) {
                $table->id();
                $table->foreignId('student_id')->constrained('students')->cascadeOnDelete();
                $table->foreignId('class_id')->nullable()->constrained('student_classes')->nullOnDelete();
                $table->foreignId('fee_catalog_id')->nullable()->constrained('fee_catalogs')->nullOnDelete();
                $table->string('billing_period', 50)->nullable()->comment('VD: HK1-2026, 2026-2027');
                $table->integer('semester_number')->nullable();
                $table->decimal('original_amount', 15, 2)->default(0);
                $table->decimal('discount_amount', 15, 2)->default(0);
                $table->decimal('payable_amount', 15, 2)->default(0);
                $table->decimal('paid_amount', 15, 2)->default(0);
                $table->decimal('remaining_amount', 15, 2)->default(0);
                $table->date('due_date')->nullable();
                $table->string('status', 20)->default('chua_nop')->comment('chua_nop, con_no, da_hoan_thanh, qua_han');
                $table->integer('reminder_count')->default(0);
                $table->timestamp('last_reminded_at')->nullable();
                $table->text('notes')->nullable();
                $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamps();

                $table->index(['student_id', 'status']);
                $table->index('billing_period');
            });
        }

        // 4. PHIẾU THU TIỀN (Mẫu 01-TT)
        if (!Schema::hasTable('fee_receipts')) {
            Schema::create('fee_receipts', function (Blueprint $table) {
                $table->id();
                $table->string('receipt_number', 50)->unique();
                $table->foreignId('student_debt_id')->nullable()->constrained('student_debts')->nullOnDelete();
                $table->foreignId('student_id')->nullable()->constrained('students')->nullOnDelete();
                $table->unsignedBigInteger('application_id')->nullable()->comment('ID admission_fees nếu thu nhập học');
                $table->foreignId('class_id')->nullable()->constrained('student_classes')->nullOnDelete();
                $table->string('payer_name', 200)->nullable();
                $table->string('payer_phone', 20)->nullable();
                $table->decimal('amount', 15, 2);
                $table->string('payment_method', 30)->default('tien_mat')->comment('tien_mat, chuyen_khoan');
                $table->text('content')->nullable();
                $table->foreignId('collected_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamp('collected_at')->nullable();
                $table->string('status', 20)->default('da_thu')->comment('da_thu, da_huy');
                $table->text('cancel_reason')->nullable();
                $table->foreignId('cancelled_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamp('cancelled_at')->nullable();
                $table->timestamps();

                $table->index(['student_id', 'status']);
                $table->index('collected_at');
            });
        }

        // 5. NHẮC NỢ
        if (!Schema::hasTable('fee_reminders')) {
            Schema::create('fee_reminders', function (Blueprint $table) {
                $table->id();
                $table->foreignId('student_debt_id')->nullable()->constrained('student_debts')->nullOnDelete();
                $table->foreignId('student_id')->nullable()->constrained('students')->nullOnDelete();
                $table->string('title', 200)->nullable();
                $table->text('content')->nullable();
                $table->string('channel', 30)->default('system')->comment('system, email, sms, zalo');
                $table->timestamp('sent_at')->nullable();
                $table->foreignId('sent_by')->nullable()->constrained('users')->nullOnDelete();
                $table->string('status', 20)->default('sent')->comment('sent, failed, pending');
                $table->timestamps();
            });
        }

        // 6. Thêm FK cho bank_transactions -> fee_receipts (deferred từ migration 000025)
        if (Schema::hasTable('bank_transactions') && Schema::hasTable('fee_receipts')) {
            Schema::table('bank_transactions', function (Blueprint $table) {
                $table->foreign('fee_receipt_id')->references('id')->on('fee_receipts')->nullOnDelete();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('fee_reminders');
        Schema::dropIfExists('fee_receipts');
        Schema::dropIfExists('student_debts');
        Schema::dropIfExists('fee_catalogs');
        Schema::dropIfExists('fee_revenue_sources');
    }
};
