<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. Cấu hình Google Sheet tập trung
        Schema::create('admission_sheet_settings', function (Blueprint $table) {
            $table->id();
            $table->string('sheet_name')->default('Google Sheet Tuyển sinh');
            $table->text('sheet_url');
            $table->string('sheet_gid', 50)->default('0');
            $table->string('status', 20)->default('active'); // active, syncing, error, paused
            $table->json('column_mapping')->nullable(); // ánh xạ cột
            $table->boolean('auto_sync_enabled')->default(true);
            $table->timestamp('last_synced_at')->nullable();
            $table->integer('last_synced_count')->default(0);
            $table->integer('last_synced_row')->default(0); // Dòng cuối cùng đã đồng bộ
            $table->text('last_error_message')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        // 2. Danh sách Lead & Hồ sơ thí sinh
        Schema::create('admission_candidates', function (Blueprint $table) {
            $table->id();
            $table->string('candidate_code', 50)->unique(); // TS2026xxxx
            $table->foreignId('assigned_user_id')->nullable()->constrained('users')->nullOnDelete(); // TV01 -> TV20
            $table->timestamp('assigned_at')->nullable();
            $table->foreignId('assigned_by')->nullable()->constrained('users')->nullOnDelete();

            // Thông tin cá nhân
            $table->string('full_name');
            $table->string('gender', 10)->nullable(); // Nam / Nữ
            $table->date('birth_date')->nullable();
            $table->string('id_number', 30)->nullable()->index(); // CCCD
            $table->string('phone', 20)->nullable()->index();
            $table->string('email', 100)->nullable();
            $table->string('province', 100)->nullable();
            $table->string('district', 100)->nullable();
            $table->string('address', 255)->nullable();
            $table->string('permanent_address', 255)->nullable();
            $table->string('high_school', 255)->nullable();
            $table->integer('graduation_year')->nullable();

            // Nguyện vọng & Ngành xét tuyển
            $table->string('major_code', 50)->nullable();
            $table->string('major_name', 150)->nullable(); // Dược, Điều dưỡng, Hộ sinh, Xét nghiệm, Phục hồi chức năng...
            $table->string('campus_name', 100)->default('Cơ sở Hà Nội'); // Cơ sở Hà Nội, Bắc Ninh, Nam Định
            $table->string('training_system', 50)->default('Cao đẳng chính quy'); // Chính quy, Liên thông, VB2
            $table->string('admission_type', 50)->default('xet_hoc_ba'); // xet_hoc_ba, xet_diem_thi, tuyen_thang

            // Trạng thái CRM Telesale
            // moi_tiep_nhan, dang_lien_he, dang_tu_van, hen_nop_ho_so, da_nop_ho_so, da_trung_tuyen, tu_choi
            $table->string('crm_status', 30)->default('moi_tiep_nhan')->index();
            $table->integer('call_attempts_count')->default(0);
            $table->timestamp('next_followup_at')->nullable()->index();
            $table->integer('re_register_count')->default(0); // Số lần đăng ký lại
            $table->timestamp('last_re_registered_at')->nullable();

            // Nguồn Lead & Tracking
            $table->string('channel_source', 100)->default('Google Sheet'); // Facebook Ads, TikTok, Landing Page, THPT, CTV, Trực tiếp...
            $table->string('sheet_row_hash', 64)->nullable()->index(); // MD5 chống trùng
            // Lệ phí xét tuyển (30.000đ do TVV thu)
            $table->boolean('application_fee_paid')->default(false)->index();
            $table->decimal('application_fee_amount', 10, 2)->default(30000);
            $table->timestamp('application_fee_paid_at')->nullable();
            $table->string('application_fee_method', 30)->nullable(); // tien_mat, chuyen_khoan
            $table->string('application_fee_receipt_no', 50)->nullable()->index();
            $table->foreignId('application_fee_collector_id')->nullable()->constrained('users')->nullOnDelete();
            $table->text('application_fee_note')->nullable();

            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();
        });

        // 3. Nhật ký chăm sóc & Lịch sử Telesale
        Schema::create('admission_interactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('candidate_id')->constrained('admission_candidates')->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete(); // TVV thực hiện
            $table->string('interaction_type', 30)->default('call'); // call, sms, zalo, re_registered, meeting, note
            $table->string('call_status', 30)->nullable(); // nghe_may, ban_may, khong_nghe, sai_so, hen_goi_lai
            $table->text('content');
            $table->timestamp('next_followup_at')->nullable();
            $table->timestamps();
        });

        // 4. Điểm xét tuyển & Điểm học bạ Y Dược
        Schema::create('admission_scores', function (Blueprint $table) {
            $table->id();
            $table->foreignId('candidate_id')->constrained('admission_candidates')->cascadeOnDelete();
            $table->string('combination_code', 10)->default('B00'); // A00, B00, B08, D07
            $table->string('subject_1_name', 50)->default('Toán');
            $table->decimal('subject_1_score', 5, 2)->default(0);
            $table->string('subject_2_name', 50)->default('Hóa');
            $table->decimal('subject_2_score', 5, 2)->default(0);
            $table->string('subject_3_name', 50)->default('Sinh');
            $table->decimal('subject_3_score', 5, 2)->default(0);
            $table->decimal('total_score', 5, 2)->default(0); // Tổng 3 môn
            $table->decimal('priority_score', 5, 2)->default(0); // Điểm ưu tiên
            $table->decimal('final_score', 5, 2)->default(0); // Tổng + Ưu tiên
            $table->decimal('cutoff_score', 5, 2)->default(15.0); // Điểm chuẩn ngành
            $table->string('evaluation_result', 20)->default('cho_xet'); // dat, khong_dat, cho_xet
            $table->foreignId('evaluated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('evaluated_at')->nullable();
            $table->timestamps();
        });

        // 5. Checklist 8 loại giấy tờ hồ sơ
        Schema::create('admission_documents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('candidate_id')->constrained('admission_candidates')->cascadeOnDelete();
            $table->string('document_code', 50); // PHIEU_DKXT, HOC_BA, BANG_TN_THPT, CCCD, GIAY_KS, KHAM_SK, ANH_3X4, UU_TIEN
            $table->string('document_name', 150);
            $table->boolean('submitted')->default(false);
            $table->timestamp('submitted_at')->nullable();
            $table->string('file_path', 500)->nullable();
            $table->foreignId('verified_by')->nullable()->constrained('users')->nullOnDelete();
            $table->text('note')->nullable();
            $table->timestamps();
        });

        // 6. Giấy báo trúng tuyển & Mã QR xác thực
        Schema::create('admission_notices', function (Blueprint $table) {
            $table->id();
            $table->foreignId('candidate_id')->constrained('admission_candidates')->cascadeOnDelete();
            $table->string('notice_number', 50)->unique(); // 268/GB-CDYHN-2026
            $table->date('issue_date');
            $table->date('enrollment_deadline')->nullable();
            $table->string('major_name', 150);
            $table->string('degree_level', 50)->default('Cao đẳng chính quy');
            $table->string('study_duration', 50)->default('3 năm');
            $table->string('campus_name', 150)->default('Số 225 Trường Chinh, Phường Phương Liệt, Hà Nội');
            $table->decimal('total_estimate_fee', 15, 2)->default(13150000); // 13.150.000 đ
            $table->string('verification_token', 64)->unique(); // Token QR chống giả
            $table->string('status', 20)->default('da_tao'); // da_tao, da_gui, da_in
            $table->timestamp('printed_at')->nullable();
            $table->string('signer_name', 100)->default('ThS. Trần Phương Thảo');
            $table->string('signer_title', 100)->default('CHỦ TỊCH HỘI ĐỒNG TUYỂN SINH - HIỆU TRƯỞNG');
            $table->timestamps();
        });

        // 7. Học phí nhập học & Phiếu thu liên thông Kế toán Mẫu 01-TT
        Schema::create('admission_fees', function (Blueprint $table) {
            $table->id();
            $table->foreignId('candidate_id')->constrained('admission_candidates')->cascadeOnDelete();
            $table->foreignId('student_id')->nullable()->constrained('students')->nullOnDelete(); // Gán khi đã sinh MSSV
            $table->string('receipt_number', 50)->unique(); // PT2026-xxxxx (Mẫu 01-TT)
            $table->decimal('tuition_fee', 15, 2)->default(10150000); // Học phí kỳ I
            $table->decimal('material_fee', 15, 2)->default(1000000); // Tài liệu đợt 1
            $table->decimal('admission_fee', 15, 2)->default(200000); // Lệ phí hồ sơ & nhập học
            $table->decimal('student_card_fee', 15, 2)->default(50000); // Thẻ SV
            $table->decimal('health_check_fee', 15, 2)->default(300000); // Lệ phí khám SK
            $table->decimal('practice_uniform_fee', 15, 2)->default(200000); // Trang phục thực hành
            $table->decimal('uniform_fee', 15, 2)->default(400000); // Áo đồng phục hè + đông
            $table->decimal('insurance_fee', 15, 2)->default(850000); // BHYT 15 tháng
            $table->decimal('discount_amount', 15, 2)->default(0); // Miễn giảm
            $table->decimal('total_paid', 15, 2)->default(13150000); // Tổng thu thực tế
            $table->string('payment_method', 30)->default('tien_mat'); // tien_mat, chuyen_khoan
            $table->dateTime('payment_date');
            $table->foreignId('collector_user_id')->nullable()->constrained('users')->nullOnDelete(); // Kế toán thu
            $table->string('status', 20)->default('da_thu'); // da_thu, da_huy
            $table->text('note')->nullable();
            $table->timestamps();
        });

        // 8. Bảng theo dõi con trỏ Round-Robin chia Lead
        Schema::create('admission_round_robin_trackers', function (Blueprint $table) {
            $table->id();
            $table->integer('last_assigned_user_index')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('admission_round_robin_trackers');
        Schema::dropIfExists('admission_fees');
        Schema::dropIfExists('admission_notices');
        Schema::dropIfExists('admission_documents');
        Schema::dropIfExists('admission_scores');
        Schema::dropIfExists('admission_interactions');
        Schema::dropIfExists('admission_candidates');
        Schema::dropIfExists('admission_sheet_settings');
    }
};
