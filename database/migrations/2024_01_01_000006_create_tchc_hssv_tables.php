<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // ============================================================
        // NHÓM A — TỔ CHỨC HÀNH CHÍNH
        // ============================================================

        // BẢNG ORGANIZATIONS — Cơ cấu tổ chức (TCHC-01)
        Schema::create('organizations', function (Blueprint $table) {
            $table->id();
            $table->string('code', 30)->unique();
            $table->string('name', 200);
            $table->foreignId('parent_id')->nullable()->constrained('organizations')->nullOnDelete();
            $table->enum('type', ['truong', 'khoa', 'phong', 'bo_mon', 'to_bo_mon', 'trung_tam', 'khac'])
                  ->default('phong')->comment('Loại đơn vị');
            $table->unsignedBigInteger('head_staff_id')->nullable()->comment('Người đứng đầu');
            $table->string('phone', 20)->nullable();
            $table->string('email', 100)->nullable();
            $table->enum('status', ['active', 'inactive'])->default('active');
            $table->date('effective_from')->nullable();
            $table->date('effective_to')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
            $table->softDeletes();

            $table->index(['parent_id', 'sort_order']);
            $table->index('status');
        });

        // BẢNG POSITIONS — Chức vụ / Chức danh
        Schema::create('positions', function (Blueprint $table) {
            $table->id();
            $table->string('code', 30)->unique();
            $table->string('name', 200);
            $table->string('group', 50)->nullable()->comment('Nhóm: quan_ly, giang_vien, nhan_vien');
            $table->enum('status', ['active', 'inactive'])->default('active');
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
            $table->softDeletes();
        });

        // BẢNG STAFF — Hồ sơ cán bộ / nhân viên (TCHC-02, TCHC-03)
        Schema::create('staff', function (Blueprint $table) {
            $table->id();
            $table->string('staff_code', 20)->unique()->comment('Mã cán bộ');
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete()->comment('Liên kết tài khoản');
            $table->string('first_name', 50);
            $table->string('last_name', 50);
            $table->string('full_name', 100)->comment('Họ tên đầy đủ');
            $table->enum('gender', ['male', 'female', 'other'])->nullable();
            $table->date('birth_date')->nullable();
            $table->string('birth_place', 200)->nullable();
            $table->string('id_number', 20)->nullable()->comment('CMND/CCCD');
            $table->date('id_issue_date')->nullable();
            $table->string('id_issue_place', 200)->nullable();
            $table->string('phone', 20)->nullable();
            $table->string('email', 100)->nullable();
            $table->text('address')->nullable()->comment('Địa chỉ hiện tại');
            $table->text('permanent_address')->nullable()->comment('Hộ khẩu thường trú');
            $table->string('photo', 500)->nullable()->comment('Ảnh đại diện');
            $table->enum('staff_type', ['co_huu', 'thinh_giang', 'nhan_vien'])
                  ->default('co_huu')->comment('GV cơ hữu / GV thỉnh giảng / CB nhân viên');
            $table->string('education_level', 50)->nullable()->comment('Trình độ: TS, ThS, BS CK, CN...');
            $table->string('academic_rank', 50)->nullable()->comment('Học hàm: PGS, GS');
            $table->string('specialization', 200)->nullable()->comment('Chuyên ngành');
            $table->foreignId('organization_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('position_id')->nullable()->constrained()->nullOnDelete();
            $table->enum('status', ['dang_lam', 'nghi_viec', 'nghi_huu', 'luu_tru'])->default('dang_lam');
            $table->date('joined_date')->nullable();
            $table->date('left_date')->nullable();
            $table->text('note')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['organization_id', 'status']);
            $table->index(['staff_type', 'status']);
            $table->index('full_name');
        });

        // Cập nhật FK head_staff_id trên organizations
        Schema::table('organizations', function (Blueprint $table) {
            $table->foreign('head_staff_id')->references('id')->on('staff')->nullOnDelete();
        });

        // BẢNG STAFF_ASSIGNMENTS — Quá trình công tác (TCHC-05)
        Schema::create('staff_assignments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('staff_id')->constrained()->onDelete('cascade');
            $table->foreignId('organization_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('position_id')->nullable()->constrained()->nullOnDelete();
            $table->enum('assignment_type', ['dieu_dong', 'bo_nhiem', 'kiem_nhiem', 'luan_chuyen', 'mien_nhiem'])
                  ->default('dieu_dong');
            $table->string('decision_number', 50)->nullable();
            $table->date('decision_date')->nullable();
            $table->date('effective_from')->nullable();
            $table->date('effective_to')->nullable();
            $table->text('note')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index(['staff_id', 'effective_from']);
        });

        // BẢNG STAFF_DOCUMENTS — Bằng cấp / Chứng chỉ (TCHC-06)
        Schema::create('staff_documents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('staff_id')->constrained()->onDelete('cascade');
            $table->string('document_type', 50)->comment('bang_cap, chung_chi, hanh_nghe...');
            $table->string('name', 200)->comment('Tên bằng/chứng chỉ');
            $table->string('issuer', 200)->nullable()->comment('Nơi cấp');
            $table->date('issue_date')->nullable();
            $table->date('expiry_date')->nullable()->comment('Ngày hết hạn (nếu có)');
            $table->string('document_number', 50)->nullable()->comment('Số hiệu');
            $table->unsignedBigInteger('attachment_id')->nullable();
            $table->enum('status', ['active', 'expired', 'revoked'])->default('active');
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index(['staff_id', 'document_type']);
            $table->index('expiry_date');
        });

        // BẢNG CONTRACTS — Hợp đồng lao động (TCHC-04)
        Schema::create('contracts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('staff_id')->constrained()->onDelete('cascade');
            $table->enum('contract_type', ['thu_viec', 'co_thoi_han', 'khong_thoi_han'])
                  ->default('co_thoi_han');
            $table->string('contract_number', 50)->nullable();
            $table->date('start_date');
            $table->date('end_date')->nullable();
            $table->enum('status', ['active', 'expired', 'terminated', 'renewed'])->default('active');
            $table->unsignedBigInteger('attachment_id')->nullable();
            $table->text('note')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index(['staff_id', 'status']);
            $table->index('end_date');
        });

        // BẢNG STAFF_REWARDS_DISCIPLINES — Khen thưởng / Kỷ luật CB (TCHC-08)
        Schema::create('staff_rewards_disciplines', function (Blueprint $table) {
            $table->id();
            $table->foreignId('staff_id')->constrained()->onDelete('cascade');
            $table->enum('type', ['khen_thuong', 'ky_luat']);
            $table->string('decision_number', 50)->nullable();
            $table->date('decision_date')->nullable();
            $table->text('content');
            $table->date('effective_from')->nullable();
            $table->unsignedBigInteger('attachment_id')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index(['staff_id', 'type']);
        });

        // ============================================================
        // NHÓM B — HỌC SINH - SINH VIÊN
        // ============================================================

        // BẢNG STUDENTS — Hồ sơ sinh viên (HSSV-01)
        Schema::create('students', function (Blueprint $table) {
            $table->id();
            $table->string('student_code', 20)->unique()->comment('MSSV');
            $table->string('first_name', 50);
            $table->string('last_name', 50);
            $table->string('full_name', 100);
            $table->enum('gender', ['male', 'female', 'other'])->nullable();
            $table->date('birth_date')->nullable();
            $table->string('birth_place', 200)->nullable();
            $table->string('id_number', 20)->nullable()->comment('CMND/CCCD');
            $table->string('phone', 20)->nullable();
            $table->string('email', 100)->nullable();
            $table->text('address')->nullable();
            $table->text('permanent_address')->nullable();
            $table->string('photo', 500)->nullable();
            $table->string('ethnicity', 50)->nullable()->comment('Dân tộc');
            $table->string('religion', 50)->nullable()->comment('Tôn giáo');
            $table->unsignedBigInteger('class_id')->nullable()->comment('FK lớp — nullable, tạo sau khi có module Đào tạo');
            $table->unsignedBigInteger('admission_batch_id')->nullable()->comment('Đợt tuyển sinh');
            $table->date('enrollment_date')->nullable()->comment('Ngày nhập học');
            $table->foreignId('campus_id')->nullable()->constrained()->nullOnDelete();
            $table->enum('status', ['dang_hoc', 'bao_luu', 'thoi_hoc', 'dinh_chi', 'tot_nghiep', 'chuyen_truong'])
                  ->default('dang_hoc');
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['status', 'campus_id']);
            $table->index('full_name');
            $table->index('enrollment_date');
        });

        // BẢNG STUDENT_CONTACTS — Người liên hệ (HSSV-03)
        Schema::create('student_contacts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained()->onDelete('cascade');
            $table->string('relationship', 50)->comment('Bố, Mẹ, Người giám hộ...');
            $table->string('name', 100);
            $table->string('phone', 20)->nullable();
            $table->text('address')->nullable();
            $table->boolean('is_primary')->default(false);
            $table->timestamps();

            $table->index('student_id');
        });

        // BẢNG STUDENT_DOCUMENTS — Giấy tờ hồ sơ (HSSV-02)
        Schema::create('student_documents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained()->onDelete('cascade');
            $table->unsignedBigInteger('document_type_id')->nullable()->comment('FK catalogs');
            $table->string('document_name', 200)->comment('Tên giấy tờ');
            $table->boolean('required')->default(false)->comment('Bắt buộc?');
            $table->boolean('submitted')->default(false)->comment('Đã nộp?');
            $table->date('submitted_date')->nullable();
            $table->date('expiry_date')->nullable();
            $table->unsignedBigInteger('attachment_id')->nullable();
            $table->text('note')->nullable();
            $table->foreignId('verified_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index(['student_id', 'submitted']);
        });

        // BẢNG STUDENT_DECISIONS — Quyết định hành chính (HSSV-04)
        Schema::create('student_decisions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained()->onDelete('cascade');
            $table->unsignedBigInteger('decision_type_id')->nullable()->comment('FK catalogs: loại QĐ');
            $table->string('decision_type_name', 100)->comment('bao_luu, thoi_hoc, chuyen_lop, khen_thuong, ky_luat, xac_nhan');
            $table->string('decision_number', 50)->nullable();
            $table->date('decision_date')->nullable();
            $table->date('effective_from')->nullable();
            $table->date('effective_to')->nullable();
            $table->text('content')->nullable();
            $table->enum('status', ['du_thao', 'cho_duyet', 'da_duyet', 'huy'])->default('du_thao');
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('approved_at')->nullable();
            $table->unsignedBigInteger('attachment_id')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index(['student_id', 'status']);
            $table->index('decision_type_name');
        });

        // BẢNG STUDENT_REQUESTS — Đơn / yêu cầu SV (HSSV-05)
        Schema::create('student_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained()->onDelete('cascade');
            $table->string('request_type', 50)->comment('Loại yêu cầu');
            $table->string('subject', 200);
            $table->text('content')->nullable();
            $table->enum('status', ['tiep_nhan', 'dang_xu_ly', 'hoan_thanh', 'tu_choi'])->default('tiep_nhan');
            $table->foreignId('assigned_to')->nullable()->constrained('users')->nullOnDelete();
            $table->date('deadline')->nullable();
            $table->timestamp('resolved_at')->nullable();
            $table->text('resolution')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index(['student_id', 'status']);
            $table->index('deadline');
        });

        // BẢNG CONDUCT_SCORES — Điểm rèn luyện (HSSV-08)
        Schema::create('conduct_scores', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained()->onDelete('cascade');
            $table->unsignedBigInteger('semester_id')->nullable()->comment('FK semesters');
            $table->unsignedSmallInteger('score')->default(0)->comment('Điểm rèn luyện (0-100)');
            $table->enum('grade', ['xuat_sac', 'tot', 'kha', 'trung_binh', 'yeu', 'kem'])->nullable();
            $table->foreignId('evaluator_id')->nullable()->constrained('users')->nullOnDelete();
            $table->text('note')->nullable();
            $table->timestamps();

            $table->unique(['student_id', 'semester_id']);
        });

        // BẢNG STUDENT_POLICY_OBJECTS — Pivot SV – Đối tượng chính sách (HSSV-10)
        Schema::create('student_policy_objects', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained()->onDelete('cascade');
            $table->unsignedBigInteger('policy_object_id')->comment('FK catalogs: đối tượng CS');
            $table->string('policy_name', 200)->comment('Tên CS: Con TB/LS, Hộ nghèo...');
            $table->boolean('verified')->default(false);
            $table->foreignId('verified_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('verified_at')->nullable();
            $table->unsignedBigInteger('attachment_id')->nullable();
            $table->unsignedSmallInteger('exemption_rate')->nullable()->comment('Tỷ lệ miễn giảm: 70, 100...');
            $table->timestamps();

            $table->unique(['student_id', 'policy_object_id']);
        });

        // ============================================================
        // NHÓM C — CÔNG VĂN - VĂN THƯ
        // ============================================================

        // BẢNG DOCUMENTS_INCOMING — Công văn đến (CV-01)
        Schema::create('documents_incoming', function (Blueprint $table) {
            $table->id();
            $table->string('reference_number', 100)->nullable()->comment('Số CV gốc');
            $table->date('issued_date')->nullable()->comment('Ngày ban hành');
            $table->date('received_date')->comment('Ngày nhận');
            $table->string('sender', 300)->comment('Cơ quan gửi');
            $table->string('subject', 500)->comment('Trích yếu');
            $table->enum('urgency', ['thuong', 'khan', 'thuong_khan', 'hoa_toc'])->default('thuong');
            $table->enum('category', ['chung', 'chuyen_mon_dt'])->default('chung');
            $table->foreignId('assigned_department_id')->nullable()->constrained('organizations')->nullOnDelete();
            $table->foreignId('assigned_to')->nullable()->constrained('users')->nullOnDelete();
            $table->enum('status', ['chua_xu_ly', 'dang_xu_ly', 'da_xu_ly'])->default('chua_xu_ly');
            $table->text('note')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['status', 'received_date']);
            $table->index('urgency');
        });

        // BẢNG DOCUMENTS_OUTGOING — Công văn đi (CV-02)
        Schema::create('documents_outgoing', function (Blueprint $table) {
            $table->id();
            $table->string('document_number', 100)->unique()->comment('Số CV đi (auto cấp)');
            $table->date('issued_date')->comment('Ngày ban hành');
            $table->string('recipient', 300)->comment('Nơi nhận');
            $table->string('subject', 500)->comment('Trích yếu');
            $table->enum('urgency', ['thuong', 'khan', 'thuong_khan', 'hoa_toc'])->default('thuong');
            $table->enum('category', ['chung', 'chuyen_mon_dt'])->default('chung');
            $table->foreignId('drafter_id')->nullable()->constrained('users')->nullOnDelete()->comment('Người soạn');
            $table->foreignId('approver_id')->nullable()->constrained('users')->nullOnDelete()->comment('Người duyệt');
            $table->foreignId('department_id')->nullable()->constrained('organizations')->nullOnDelete();
            $table->enum('status', ['du_thao', 'cho_duyet', 'da_duyet', 'da_gui', 'huy'])->default('du_thao');
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['status', 'issued_date']);
        });

        // BẢNG DOCUMENT_NUMBER_COUNTERS — Bộ đếm số CV đi (CV-02, CV-08)
        Schema::create('document_number_counters', function (Blueprint $table) {
            $table->id();
            $table->unsignedSmallInteger('year');
            $table->string('prefix', 50)->default('LĐXH');
            $table->unsignedInteger('last_number')->default(0);
            $table->timestamps();

            $table->unique(['year', 'prefix']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('document_number_counters');
        Schema::dropIfExists('documents_outgoing');
        Schema::dropIfExists('documents_incoming');
        Schema::dropIfExists('student_policy_objects');
        Schema::dropIfExists('conduct_scores');
        Schema::dropIfExists('student_requests');
        Schema::dropIfExists('student_decisions');
        Schema::dropIfExists('student_documents');
        Schema::dropIfExists('student_contacts');
        Schema::dropIfExists('students');
        Schema::dropIfExists('staff_rewards_disciplines');
        Schema::dropIfExists('contracts');
        Schema::dropIfExists('staff_documents');
        Schema::dropIfExists('staff_assignments');

        // Xóa FK trước khi drop
        Schema::table('organizations', function (Blueprint $table) {
            $table->dropForeign(['head_staff_id']);
        });

        Schema::dropIfExists('staff');
        Schema::dropIfExists('positions');
        Schema::dropIfExists('organizations');
    }
};
