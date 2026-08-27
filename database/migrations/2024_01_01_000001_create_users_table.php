<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // ============================================================
        // BẢNG USERS — Tài khoản đăng nhập
        // ============================================================
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('username', 50)->unique();
            $table->string('email', 100)->unique()->nullable();
            $table->string('staff_code', 20)->unique()->nullable()->comment('Mã CB/NV');
            $table->string('password');
            $table->string('full_name', 100);
            $table->string('avatar')->nullable();
            $table->string('phone', 20)->nullable();
            $table->enum('status', ['active', 'locked', 'disabled'])->default('active');
            $table->timestamp('locked_until')->nullable()->comment('Khóa tạm đến khi nào');
            $table->unsignedTinyInteger('failed_login_count')->default(0);
            $table->timestamp('last_login_at')->nullable();
            $table->string('last_login_ip', 45)->nullable();
            $table->boolean('must_change_password')->default(true);
            $table->date('valid_from')->nullable();
            $table->date('valid_until')->nullable();
            $table->json('settings')->nullable()->comment('Dark mode, notification prefs...');
            $table->timestamp('email_verified_at')->nullable();
            $table->rememberToken();
            $table->softDeletes();
            $table->timestamps();

            $table->index('status');
            $table->index('staff_code');
        });

        // ============================================================
        // BẢNG PASSWORD_RESET_TOKENS
        // ============================================================
        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        // ============================================================
        // BẢNG SESSIONS — Quản lý phiên đăng nhập
        // ============================================================
        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sessions');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('users');
    }
};
