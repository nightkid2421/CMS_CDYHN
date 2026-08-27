<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // ============================================================
        // BẢNG NOTIFICATIONS — Thông báo liên module (CORE-09, NTF-01..16)
        // ============================================================
        Schema::create('notifications', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->enum('type', ['action', 'update', 'warning', 'info'])->default('info');
            $table->string('title', 200);
            $table->text('body');
            $table->string('link')->nullable()->comment('URL đến trang xử lý');
            $table->string('module_source', 30)->nullable()->comment('Module phát sự kiện');
            $table->string('module_target', 30)->nullable()->comment('Module đích');
            $table->string('event_type', 50)->nullable()->comment('Loại sự kiện: student_suspend, payment_received...');
            $table->json('data')->nullable()->comment('Dữ liệu bổ sung');
            $table->string('group_key', 100)->nullable()->comment('Key gom nhóm TB cùng loại (NTF-12)');
            $table->unsignedInteger('group_count')->default(1);
            $table->unsignedBigInteger('campus_id')->nullable();
            $table->timestamps();

            $table->index(['module_target', 'created_at']);
            $table->index(['event_type', 'created_at']);
            $table->index('group_key');
        });

        // ============================================================
        // BẢNG NOTIFICATION_RECIPIENTS — Người nhận thông báo
        // ============================================================
        Schema::create('notification_recipients', function (Blueprint $table) {
            $table->id();
            $table->uuid('notification_id');
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->timestamp('read_at')->nullable();
            $table->timestamp('resolved_at')->nullable()->comment('Đã xử lý');
            $table->unsignedTinyInteger('escalation_level')->default(0)->comment('0=chưa, 1=nhắc 24h, 2=TP 48h, 3=Admin 72h');
            $table->timestamp('escalated_at')->nullable();
            $table->timestamps();

            $table->foreign('notification_id')->references('id')->on('notifications')->onDelete('cascade');
            $table->unique(['notification_id', 'user_id']);
            $table->index(['user_id', 'read_at']);
            $table->index(['user_id', 'resolved_at']);
        });

        // ============================================================
        // BẢNG NOTIFICATION_TEMPLATES — Mẫu thông báo (NTF-07)
        // ============================================================
        Schema::create('notification_templates', function (Blueprint $table) {
            $table->id();
            $table->string('event_type', 50)->unique();
            $table->string('title_template', 200)->comment('VD: SV {student_name} nộp đơn {request_type}');
            $table->text('body_template');
            $table->enum('notification_type', ['action', 'update', 'warning', 'info'])->default('info');
            $table->json('channels')->default('["in_app"]')->comment('["in_app", "email"]');
            $table->unsignedInteger('deadline_hours')->nullable()->comment('Thời hạn xử lý (giờ)');
            $table->boolean('escalation_enabled')->default(false);
            $table->boolean('groupable')->default(false)->comment('Có gom nhóm không (NTF-12)');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // ============================================================
        // BẢNG NOTIFICATION_ROUTING_RULES — Quy tắc routing (NTF-05, NTF-09)
        // ============================================================
        Schema::create('notification_routing_rules', function (Blueprint $table) {
            $table->id();
            $table->string('event_type', 50);
            $table->string('target_module', 30)->nullable();
            $table->json('target_roles')->nullable()->comment('["admin_tchc", "chuyen_vien_hssv"]');
            $table->json('target_permissions')->nullable();
            $table->boolean('scope_by_campus')->default(false)->comment('Chỉ gửi cùng cơ sở? (NTF-15)');
            $table->boolean('scope_by_data')->default(false)->comment('Chỉ gửi người phụ trách lớp/khóa?');
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index('event_type');
        });

        // ============================================================
        // BẢNG NOTIFICATION_PREFERENCES — Cấu hình user (NTF-13)
        // ============================================================
        Schema::create('notification_preferences', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('event_type', 50);
            $table->boolean('email_enabled')->default(true);
            $table->boolean('sound_enabled')->default(true);
            $table->timestamps();

            $table->unique(['user_id', 'event_type']);
        });

        // ============================================================
        // BẢNG NOTIFICATION_LOGS — Log gửi thông báo (NTF-16)
        // ============================================================
        Schema::create('notification_logs', function (Blueprint $table) {
            $table->id();
            $table->uuid('notification_id');
            $table->string('channel', 20)->comment('in_app, email');
            $table->enum('status', ['sent', 'failed', 'escalated'])->default('sent');
            $table->foreignId('recipient_id')->nullable()->constrained('users')->nullOnDelete();
            $table->text('error_message')->nullable();
            $table->timestamp('sent_at')->useCurrent();

            $table->foreign('notification_id')->references('id')->on('notifications')->onDelete('cascade');
            $table->index(['notification_id', 'channel']);
        });

        // ============================================================
        // BẢNG JOBS — Queue cho email, notification async
        // ============================================================
        Schema::create('jobs', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('queue')->index();
            $table->longText('payload');
            $table->unsignedTinyInteger('attempts');
            $table->unsignedInteger('reserved_at')->nullable();
            $table->unsignedInteger('available_at');
            $table->unsignedInteger('created_at');
        });

        Schema::create('failed_jobs', function (Blueprint $table) {
            $table->id();
            $table->string('uuid')->unique();
            $table->text('connection');
            $table->text('queue');
            $table->longText('payload');
            $table->longText('exception');
            $table->timestamp('failed_at')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('failed_jobs');
        Schema::dropIfExists('jobs');
        Schema::dropIfExists('notification_logs');
        Schema::dropIfExists('notification_preferences');
        Schema::dropIfExists('notification_routing_rules');
        Schema::dropIfExists('notification_templates');
        Schema::dropIfExists('notification_recipients');
        Schema::dropIfExists('notifications');
    }
};
