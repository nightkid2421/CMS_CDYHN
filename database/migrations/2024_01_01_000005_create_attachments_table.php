<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // ============================================================
        // BẢNG ATTACHMENTS — Tệp đính kèm (CORE-11)
        // Dùng polymorphic: gắn được vào Staff, Student, Decision, Document...
        // ============================================================
        Schema::create('attachments', function (Blueprint $table) {
            $table->id();
            $table->string('attachable_type', 100)->nullable()->comment('Model class (polymorphic)');
            $table->unsignedBigInteger('attachable_id')->nullable()->comment('Model ID (polymorphic)');
            $table->string('category', 50)->nullable()->comment('Phân loại: avatar, document, decision, scan...');
            $table->string('original_name', 255)->comment('Tên file gốc');
            $table->string('stored_path', 500)->comment('Đường dẫn lưu trữ');
            $table->string('disk', 20)->default('local')->comment('Disk: local, public, s3...');
            $table->string('mime_type', 100)->nullable();
            $table->unsignedBigInteger('size')->default(0)->comment('Dung lượng (bytes)');
            $table->unsignedSmallInteger('version')->default(1)->comment('Phiên bản file');
            $table->text('description')->nullable();
            $table->foreignId('uploaded_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['attachable_type', 'attachable_id']);
            $table->index('category');
            $table->index('uploaded_by');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('attachments');
    }
};
