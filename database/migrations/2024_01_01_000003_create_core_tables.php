<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // ============================================================
        // BẢNG AUDIT_LOGS — Nhật ký hoạt động (CORE-08)
        // ============================================================
        Schema::create('audit_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('user_name', 100)->nullable()->comment('Cache tên user');
            $table->string('action', 30)->comment('create, update, delete, login, logout, export, import, approve...');
            $table->string('module', 30)->nullable()->comment('Module code');
            $table->string('entity_type', 100)->nullable()->comment('Model class');
            $table->unsignedBigInteger('entity_id')->nullable();
            $table->string('description')->nullable();
            $table->json('old_values')->nullable()->comment('Giá trị trước thay đổi');
            $table->json('new_values')->nullable()->comment('Giá trị sau thay đổi');
            $table->string('ip_address', 45)->nullable();
            $table->string('user_agent')->nullable();
            $table->string('url')->nullable();
            $table->timestamp('created_at')->useCurrent();

            $table->index(['user_id', 'created_at']);
            $table->index(['entity_type', 'entity_id']);
            $table->index(['module', 'action']);
            $table->index('created_at');
        });

        // ============================================================
        // BẢNG SYSTEM_SETTINGS — Cấu hình hệ thống (CORE-15)
        // ============================================================
        Schema::create('system_settings', function (Blueprint $table) {
            $table->id();
            $table->string('group', 50)->default('general')->comment('Nhóm: general, email, security...');
            $table->string('key', 100)->unique();
            $table->text('value')->nullable();
            $table->string('type', 20)->default('string')->comment('string, integer, boolean, json, text');
            $table->string('label', 200)->nullable()->comment('Nhãn hiển thị tiếng Việt');
            $table->text('description')->nullable();
            $table->boolean('is_public')->default(false)->comment('Hiển thị cho tất cả user?');
            $table->timestamps();

            $table->index('group');
        });

        // ============================================================
        // BẢNG ACADEMIC_YEARS — Năm học (CORE-19)
        // ============================================================
        Schema::create('academic_years', function (Blueprint $table) {
            $table->id();
            $table->string('code', 20)->unique()->comment('VD: 2026-2027');
            $table->string('name', 100);
            $table->date('start_date');
            $table->date('end_date');
            $table->boolean('is_current')->default(false);
            $table->enum('status', ['active', 'closed'])->default('active');
            $table->timestamps();
        });

        // ============================================================
        // BẢNG SEMESTERS — Học kỳ
        // ============================================================
        Schema::create('semesters', function (Blueprint $table) {
            $table->id();
            $table->foreignId('academic_year_id')->constrained()->onDelete('cascade');
            $table->string('code', 20)->comment('VD: HK1-2026');
            $table->string('name', 100);
            $table->date('start_date');
            $table->date('end_date');
            $table->boolean('is_current')->default(false);
            $table->enum('status', ['active', 'closed'])->default('active');
            $table->timestamps();

            $table->unique(['academic_year_id', 'code']);
        });

        // ============================================================
        // BẢNG CATALOGS — Danh mục dùng chung (CORE-07)
        // ============================================================
        Schema::create('catalogs', function (Blueprint $table) {
            $table->id();
            $table->string('type', 50)->comment('Loại danh mục: province, ethnicity, religion, doc_type...');
            $table->string('code', 50);
            $table->string('name', 200);
            $table->string('description')->nullable();
            $table->foreignId('parent_id')->nullable()->constrained('catalogs')->nullOnDelete();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->json('metadata')->nullable()->comment('Dữ liệu mở rộng tùy loại');
            $table->softDeletes();
            $table->timestamps();

            $table->unique(['type', 'code']);
            $table->index(['type', 'is_active', 'sort_order']);
        });

        // ============================================================
        // BẢNG CAMPUSES — Cơ sở (phân quyền Campus)
        // ============================================================
        Schema::create('campuses', function (Blueprint $table) {
            $table->id();
            $table->string('code', 20)->unique();
            $table->string('name', 200);
            $table->string('address')->nullable();
            $table->string('phone', 20)->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // ============================================================
        // BẢNG USER_CAMPUSES — Gán cơ sở cho user (phân quyền Campus)
        // ============================================================
        Schema::create('user_campuses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('campus_id')->constrained()->onDelete('cascade');
            $table->timestamps();

            $table->unique(['user_id', 'campus_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('user_campuses');
        Schema::dropIfExists('campuses');
        Schema::dropIfExists('catalogs');
        Schema::dropIfExists('semesters');
        Schema::dropIfExists('academic_years');
        Schema::dropIfExists('system_settings');
        Schema::dropIfExists('audit_logs');
    }
};
