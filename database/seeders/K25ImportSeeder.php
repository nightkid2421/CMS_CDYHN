<?php

namespace Database\Seeders;

use App\Models\Batch;
use App\Models\Student;
use App\Models\StudentClass;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class K25ImportSeeder extends Seeder
{
    public function run(): void
    {
        $batch = Batch::firstOrCreate(
            ['code' => 'K25'],
            [
                'name' => 'Khóa K25 (2025 - 2028)',
                'start_year' => 2025,
                'end_year' => 2028,
                'duration_years' => 3,
                'status' => 'dang_hoc',
            ]
        );
        $batchId = $batch->id;

        $jsonFile = base_path('k25_students_parsed.json');
        if (!file_exists($jsonFile)) {
            $this->command->error("File {$jsonFile} không tồn tại!");
            return;
        }

        $classesData = json_decode(file_get_contents($jsonFile), true);
        $totalClasses = count($classesData);
        $totalStudents = 0;

        $this->command->info("Bắt đầu import {$totalClasses} lớp Khóa K25...");

        DB::beginTransaction();
        try {
            foreach ($classesData as $classItem) {
                $classCode = $classItem['class_code'];
                $className = $classItem['class_name'];
                $orgId = $classItem['organization_id'];
                $tpId = $classItem['training_program_id'];
                $students = $classItem['students'];

                $studentClass = StudentClass::updateOrCreate(
                    [
                        'code' => $classCode,
                        'batch_id' => $batchId,
                    ],
                    [
                        'name' => $className,
                        'organization_id' => $orgId,
                        'training_program_id' => $tpId,
                        'capacity' => max(count($students), 60),
                        'status' => 'active',
                    ]
                );

                $classId = $studentClass->id;
                $classCount = 0;

                foreach ($students as $s) {
                    Student::updateOrCreate(
                        ['student_code' => $s['student_code']],
                        [
                            'first_name' => $s['first_name'],
                            'last_name' => $s['last_name'],
                            'full_name' => $s['full_name'],
                            'gender' => $s['gender'],
                            'birth_date' => $s['birth_date'],
                            'ethnicity' => $s['ethnicity'],
                            'id_number' => $s['id_number'],
                            'phone' => $s['phone'] ?? null,
                            'father_name' => $s['father_name'] ?? null,
                            'father_phone' => $s['father_phone'] ?? null,
                            'mother_name' => $s['mother_name'] ?? null,
                            'mother_phone' => $s['mother_phone'] ?? null,
                            'hamlet' => $s['hamlet'],
                            'ward' => $s['ward'],
                            'province' => $s['province'],
                            'permanent_address' => $s['permanent_address'],
                            'high_school' => $s['high_school'],
                            'admission_area' => $s['admission_area'],
                            'priority_object' => $s['priority_object'],
                            'class_id' => $classId,
                            'batch_id' => $batchId,
                            'status' => 'dang_hoc',
                        ]
                    );
                    $classCount++;
                }

                $totalStudents += $classCount;
                $this->command->info(" - [{$classCode}] {$className}: Đã lưu {$classCount} SV (Class ID: {$classId})");
            }

            DB::commit();
            $this->command->info("HOÀN TẤT: Đã tạo {$totalClasses} lớp và nạp thành công {$totalStudents} sinh viên Khóa K25!");
        } catch (\Throwable $e) {
            DB::rollBack();
            $this->command->error("LỖI: " . $e->getMessage());
            throw $e;
        }
    }
}
