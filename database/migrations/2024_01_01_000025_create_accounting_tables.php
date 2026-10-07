<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. BẢNG KỲ KẾ TOÁN & KHÓA SỔ (KTTC-09)
        if (!Schema::hasTable('accounting_periods')) {
            Schema::create('accounting_periods', function (Blueprint $table) {
                $table->id();
                $table->string('code', 50)->unique()->comment('VD: 2026-09, HK1-2026');
                $table->string('name', 200)->comment('VD: Kỳ kế toán Tháng 9/2026');
                $table->string('period_type', 30)->default('month')->comment('month, quarter, semester, year');
                $table->date('start_date');
                $table->date('end_date');
                $table->enum('status', ['open', 'closed'])->default('open');
                $table->timestamp('closed_at')->nullable();
                $table->foreignId('closed_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamp('reopened_at')->nullable();
                $table->foreignId('reopened_by')->nullable()->constrained('users')->nullOnDelete();
                $table->text('reopen_reason')->nullable()->comment('Bắt buộc ghi rõ lý do mở lại kỳ đã khóa');
                $table->text('notes')->nullable();
                $table->timestamps();

                $table->index(['start_date', 'end_date', 'status']);
            });
        }

        // 2. BẢNG SAO KÊ NGÂN HÀNG & ĐỐI SOÁT TỰ ĐỘNG (KTTC-11)
        if (!Schema::hasTable('bank_transactions')) {
            Schema::create('bank_transactions', function (Blueprint $table) {
                $table->id();
                $table->string('transaction_code', 100)->nullable()->index()->comment('Mã GD ngân hàng / FT code');
                $table->string('bank_name', 50)->default('MB Bank');
                $table->string('account_number', 50)->default('8381668888');
                $table->dateTime('transaction_date')->nullable();
                $table->decimal('amount', 15, 2);
                $table->text('description')->comment('Nội dung chuyển khoản gốc từ sao kê');
                $table->foreignId('student_id')->nullable()->constrained('students')->nullOnDelete();
                $table->foreignId('candidate_id')->nullable()->constrained('admission_candidates')->nullOnDelete();
                $table->string('matched_type', 50)->default('unmatched')->comment('hoc_phi, nhap_hoc, hoc_lai, dich_vu, unmatched');
                $table->unsignedBigInteger('matched_id')->nullable()->comment('ID của bản ghi nợ hoặc phiếu');
                $table->unsignedBigInteger('fee_receipt_id')->nullable()->index();
                $table->enum('status', ['pending', 'matched', 'ignored', 'manual'])->default('pending');
                $table->timestamp('processed_at')->nullable();
                $table->foreignId('processed_by')->nullable()->constrained('users')->nullOnDelete();
                $table->text('notes')->nullable();
                $table->timestamps();

                $table->index(['status', 'transaction_date']);
            });
        }

        // 3. BẢNG THU DỊCH VỤ HSSV & ĐÀO TẠO (Làm lại thẻ SV, Đồng phục, Cấp lại bằng...)
        if (!Schema::hasTable('service_fees')) {
            Schema::create('service_fees', function (Blueprint $table) {
                $table->id();
                $table->string('receipt_number', 50)->unique();
                $table->foreignId('student_id')->constrained('students')->cascadeOnDelete();
                $table->foreignId('class_id')->nullable()->constrained('student_classes')->nullOnDelete();
                $table->string('service_type', 50)->comment('the_sinh_vien, dong_phuc, van_bang, chung_chi, bang_diem, khac');
                $table->string('service_name', 200);
                $table->decimal('amount', 15, 2);
                $table->integer('quantity')->default(1);
                $table->decimal('total_amount', 15, 2);
                $table->string('source_department', 30)->default('HSSV')->comment('HSSV, DAO_TAO');
                $table->unsignedBigInteger('request_id')->nullable()->comment('ID yêu cầu bên student_requests nếu có');
                $table->enum('status', ['cho_thu', 'da_thu', 'da_huy'])->default('da_thu');
                $table->string('payment_method', 30)->default('chuyen_khoan')->comment('tien_mat, chuyen_khoan');
                $table->timestamp('collected_at')->nullable();
                $table->foreignId('collected_by')->nullable()->constrained('users')->nullOnDelete();
                $table->foreignId('campus_id')->nullable()->constrained('campuses')->nullOnDelete();
                $table->text('cancel_reason')->nullable();
                $table->foreignId('cancelled_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamp('cancelled_at')->nullable();
                $table->text('notes')->nullable();
                $table->timestamps();

                $table->index(['student_id', 'service_type', 'status']);
                $table->index('collected_at');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('service_fees');
        Schema::dropIfExists('bank_transactions');
        Schema::dropIfExists('accounting_periods');
    }
};
