<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Thêm training_program_id FK vào student_classes
     * để hệ thống biết lớp X theo CTĐT nào → lấy DS môn
     */
    public function up(): void
    {
        if (Schema::hasTable('student_classes') && !Schema::hasColumn('student_classes', 'training_program_id')) {
            // Thêm cột
            DB::statement('ALTER TABLE student_classes ADD COLUMN training_program_id BIGINT UNSIGNED NULL AFTER organization_id');

            // Thêm FK
            try {
                Schema::table('student_classes', function (Blueprint $table) {
                    $table->foreign('training_program_id')->references('id')->on('training_programs')->nullOnDelete();
                });
            } catch (\Exception $e) {}

            // Auto-map từ cột training_program (text) sang FK nếu khớp
            // Auto-map từ cột training_program (text) hoặc mã lớp
            $programs = DB::table('training_programs')->get(['id', 'code', 'name']);
            foreach ($programs as $prog) {
                // Match by code or name
                DB::table('student_classes')
                    ->whereNull('training_program_id')
                    ->where(function ($q) use ($prog) {
                        $q->where('training_program', $prog->code)
                          ->orWhere('training_program', $prog->name);
                    })
                    ->update(['training_program_id' => $prog->id]);
            }

            // Auto-map theo ký tự ngành trong mã lớp:
            // K24P1 → P=Dược, K24N1 → N=Điều dưỡng, K24C1 → C=CSSD
            // K24Y1 → Y=Y sĩ, K24T1 → T=YHCT
            $codeMapping = [
                'P' => 'CTDT_DUOC',      // hoặc code CTĐT Dược
                'N' => 'CTDT_DD',         // Điều dưỡng
                'C' => 'CD_CSSD',         // CSSD
                'Y' => 'CTDT_YS',         // Y sĩ
                'T' => 'CTDT_YHCT',       // YHCT
            ];

            $classes = DB::table('student_classes')->whereNull('training_program_id')->get(['id', 'code']);
            foreach ($classes as $cls) {
                // Tìm ký tự ngành: K24P1 → lấy chữ sau K+số
                if (preg_match('/^K\d+([A-Z])/i', $cls->code, $m)) {
                    $letter = strtoupper($m[1]);
                    if (isset($codeMapping[$letter])) {
                        $prog = DB::table('training_programs')
                            ->where('code', $codeMapping[$letter])
                            ->first();
                        if ($prog) {
                            DB::table('student_classes')
                                ->where('id', $cls->id)
                                ->update(['training_program_id' => $prog->id]);
                        }
                    }
                }
            }
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('student_classes', 'training_program_id')) {
            try { DB::statement('ALTER TABLE student_classes DROP FOREIGN KEY student_classes_training_program_id_foreign'); } catch (\Exception $e) {}
            Schema::table('student_classes', function (Blueprint $table) {
                $table->dropColumn('training_program_id');
            });
        }
    }
};
