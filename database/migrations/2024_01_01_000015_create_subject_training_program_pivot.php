<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Chuyển Subject từ belongsTo sang belongsToMany với TrainingProgram
     * - Tạo bảng pivot subject_training_program
     * - Migrate dữ liệu cũ sang pivot
     * - Giữ cột training_program_id (backward compat)
     */
    public function up(): void
    {
        if (!Schema::hasTable('subject_training_program')) {
            Schema::create('subject_training_program', function (Blueprint $table) {
                $table->id();
                $table->foreignId('subject_id')->constrained()->cascadeOnDelete();
                $table->foreignId('training_program_id')->constrained()->cascadeOnDelete();
                $table->unsignedInteger('semester_order')->nullable()->comment('HK trong CTĐT này');
                $table->unsignedInteger('sort_order')->default(0);
                $table->timestamps();
                $table->unique(['subject_id', 'training_program_id'], 'subject_program_unique');
            });
        }

        // Migrate dữ liệu cũ: subjects.training_program_id → pivot
        $existing = DB::table('subjects')
            ->whereNotNull('training_program_id')
            ->whereNull('deleted_at')
            ->get(['id', 'training_program_id', 'semester_order']);

        foreach ($existing as $row) {
            $alreadyExists = DB::table('subject_training_program')
                ->where('subject_id', $row->id)
                ->where('training_program_id', $row->training_program_id)
                ->exists();

            if (!$alreadyExists) {
                DB::table('subject_training_program')->insert([
                    'subject_id' => $row->id,
                    'training_program_id' => $row->training_program_id,
                    'semester_order' => $row->semester_order,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('subject_training_program');
    }
};
