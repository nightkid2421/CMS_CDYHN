<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tạo bảng chọn GV cho phân công GD (ban đầu trống, chọn từ DS).
     */
    public function up(): void
    {
        if (!Schema::hasTable('teaching_board_staff')) {
            Schema::create('teaching_board_staff', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('staff_id')->comment('FK → staff');
                $table->unsignedSmallInteger('sort_order')->default(0);
                $table->foreignId('added_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamps();

                $table->foreign('staff_id')->references('id')->on('staff')->onDelete('cascade');
                $table->unique('staff_id');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('teaching_board_staff');
    }
};
