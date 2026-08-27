<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // ============================================================
        // BẢNG MODULES — Danh sách module hệ thống
        // ============================================================
        Schema::create('modules', function (Blueprint $table) {
            $table->id();
            $table->string('code', 30)->unique()->comment('VD: TCHC_HSSV, DAO_TAO, KT_TC, TUYEN_SINH');
            $table->string('name', 100)->comment('Tên hiển thị');
            $table->string('description')->nullable();
            $table->string('icon', 50)->nullable()->comment('Icon class hoặc SVG name');
            $table->string('color', 20)->nullable()->comment('Màu accent module');
            $table->string('route_prefix', 50)->comment('Prefix URL: /tchc-hssv, /dao-tao...');
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // ============================================================
        // BẢNG MODULE_GROUPS — Nhóm menu trong module
        // VD: TCHC-HSSV có 3 nhóm: Tổ chức HC, Học sinh SV, Công văn VT
        // ============================================================
        Schema::create('module_groups', function (Blueprint $table) {
            $table->id();
            $table->foreignId('module_id')->constrained()->onDelete('cascade');
            $table->string('code', 30)->comment('VD: TCHC, HSSV, CONG_VAN');
            $table->string('name', 100);
            $table->string('icon', 50)->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->unique(['module_id', 'code']);
        });

        // ============================================================
        // BẢNG USER_MODULES — Gán module cho user (CORE-21)
        // Admin cấp quyền truy cập module cho từng tài khoản
        // ============================================================
        Schema::create('user_modules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('module_id')->constrained()->onDelete('cascade');
            $table->date('valid_from')->nullable()->comment('Có hiệu lực từ');
            $table->date('valid_until')->nullable()->comment('Hết hiệu lực');
            $table->foreignId('granted_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->unique(['user_id', 'module_id']);
        });

        // ============================================================
        // BẢNG USER_MODULE_GROUPS — Gán nhóm menu cho user
        // VD: User chỉ có quyền nhóm HSSV trong TCHC-HSSV
        // ============================================================
        Schema::create('user_module_groups', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('module_group_id')->constrained()->onDelete('cascade');
            $table->foreignId('granted_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->unique(['user_id', 'module_group_id']);
        });

        // ============================================================
        // BẢNG MENUS — Menu động theo quyền (CORE-06)
        // ============================================================
        Schema::create('menus', function (Blueprint $table) {
            $table->id();
            $table->foreignId('module_id')->constrained()->onDelete('cascade');
            $table->foreignId('module_group_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('parent_id')->nullable()->constrained('menus')->nullOnDelete();
            $table->string('title', 100);
            $table->string('icon', 50)->nullable();
            $table->string('route', 200)->nullable()->comment('Laravel route name');
            $table->string('url', 200)->nullable()->comment('URL trực tiếp nếu không có route');
            $table->string('permission', 100)->nullable()->comment('Tên permission cần kiểm tra');
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['module_id', 'sort_order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('menus');
        Schema::dropIfExists('user_module_groups');
        Schema::dropIfExists('user_modules');
        Schema::dropIfExists('module_groups');
        Schema::dropIfExists('modules');
    }
};
