<?php

namespace Database\Seeders;

use App\Models\Batch;
use App\Models\Organization;
use App\Models\Student;
use App\Models\StudentClass;
use App\Models\TrainingProgram;
use Illuminate\Database\Seeder;

class K26YhctImportSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('🚀 Bắt đầu nạp lớp Cao đẳng Y học cổ truyền 1 - K26 (57 sinh viên: 26T101 - 26T157)...');

        // 1. Lấy Khóa K26
        $batch = Batch::firstOrCreate(
            ['code' => 'K26'],
            [
                'name' => 'Khóa 26 (2026 - 2029)',
                'start_year' => 2026,
                'end_year' => 2029,
                'duration_years' => 3,
                'status' => 'dang_hoc',
            ]
        );

        // 2. Chương trình Đào tạo Y học cổ truyền & Khoa Y học cổ truyền
        $program = TrainingProgram::where('code', 'CD_YHCT')->first()
            ?? TrainingProgram::where('name', 'like', '%cổ truyền%')->first();

        $khoa = Organization::where('code', 'K_YHCT')->first()
            ?? Organization::where('name', 'like', '%cổ truyền%')->first();

        // 3. Tạo lớp K26T1
        $class = StudentClass::updateOrCreate(
            ['code' => 'K26T1'],
            [
                'name'                => 'Cao đẳng Y học cổ truyền 1 - K26',
                'batch_id'            => $batch->id,
                'training_program_id' => $program?->id,
                'organization_id'     => $khoa?->id,
                'capacity'            => 60,
                'status'              => 'active',
            ]
        );

        $this->command->info("✅ Đã tạo lớp học: {$class->name} ({$class->code}) - ID: {$class->id}");

        // 4. Đọc file k26_students.csv (có sẵn tiếng Việt UTF-8 chuẩn xác)
        $csvFile = __DIR__ . '/k26_students.csv';
        if (!file_exists($csvFile)) {
            $this->command->error("File {$csvFile} không tồn tại!");
            return;
        }

        $handle = fopen($csvFile, 'r');
        $count = 0;

        while (($cols = fgetcsv($handle)) !== false) {
            if (empty(array_filter($cols))) continue;
            if (count($cols) < 15) continue;

            $code         = trim($cols[1] ?? '');
            $lastName     = trim($cols[2] ?? '');
            $firstName    = trim($cols[3] ?? '');
            $birthDateStr = trim($cols[4] ?? '');
            $genderStr    = trim($cols[5] ?? '');
            $ethnicity    = trim($cols[6] ?? '');
            $hamlet       = trim($cols[7] ?? '');
            $ward         = trim($cols[8] ?? '');
            $province     = trim($cols[9] ?? '');
            $fullLoc      = trim($cols[10] ?? '');
            $highSchool   = trim($cols[11] ?? '');
            $area         = trim($cols[12] ?? '');
            $priority     = trim($cols[13] ?? '');
            $phone        = trim($cols[14] ?? '');
            $docNH        = trim($cols[15] ?? '');
            $docLL        = trim($cols[16] ?? '');
            $docDK        = trim($cols[17] ?? '');
            $docCC        = trim($cols[18] ?? '');
            $docTN        = trim($cols[19] ?? '');
            $examGroupRaw = trim($cols[20] ?? '');
            $score1       = is_numeric(trim($cols[21] ?? '')) ? (float)trim($cols[21]) : null;
            $score2       = is_numeric(trim($cols[22] ?? '')) ? (float)trim($cols[22]) : null;
            $score3       = is_numeric(trim($cols[23] ?? '')) ? (float)trim($cols[23]) : null;
            $totalScore   = is_numeric(trim($cols[24] ?? '')) ? (float)trim($cols[24]) : null;
            $fatherName   = trim($cols[25] ?? '');
            $fatherPhone  = trim($cols[26] ?? '');
            $motherName   = trim($cols[27] ?? '');
            $motherPhone  = trim($cols[28] ?? '');

            if (empty($code) || empty($firstName)) continue;

            $gender = (mb_strtolower($genderStr, 'UTF-8') === 'nam') ? 'male' : 'female';
            $area = mb_substr($area, 0, 20);
            $priority = mb_substr($priority, 0, 20);

            // Clean exam group to block code (e.g. B00, C03, D01)
            $examGroup = null;
            if (preg_match('/[A-Za-z]\d{2}/', $examGroupRaw, $m)) {
                $examGroup = strtoupper($m[0]);
            } else {
                $examGroup = mb_substr($examGroupRaw, 0, 10) ?: null;
            }

            // Birth Date (format d.m.Y)
            $birthDate = null;
            if (!empty($birthDateStr)) {
                $cleanDate = str_replace(['/', '-'], '.', $birthDateStr);
                $parts = explode('.', $cleanDate);
                if (count($parts) === 3) {
                    $day = str_pad($parts[0], 2, '0', STR_PAD_LEFT);
                    $month = str_pad($parts[1], 2, '0', STR_PAD_LEFT);
                    $year = $parts[2];
                    $birthDate = "{$year}-{$month}-{$day}";
                }
            }

            // Clean phone numbers
            $cleanPhoneFn = function ($p) {
                if (empty($p)) return null;
                $cleaned = preg_replace('/[^\d]/', '', $p);
                if (strlen($cleaned) === 9 && $cleaned[0] !== '0') {
                    $cleaned = '0' . $cleaned;
                }
                return strlen($cleaned) >= 10 ? substr($cleaned, 0, 11) : null;
            };

            $studentPhone = $cleanPhoneFn($phone);
            $fPhone = $cleanPhoneFn($fatherPhone);
            $mPhone = $cleanPhoneFn($motherPhone);

            // Permanent address
            $permParts = array_filter([$hamlet, $ward, $province]);
            $permAddress = !empty($permParts) ? implode(', ', $permParts) : ($fullLoc ?: null);

            $student = Student::updateOrCreate(
                ['student_code' => $code],
                [
                    'first_name'        => $firstName,
                    'last_name'         => $lastName,
                    'full_name'         => trim("{$lastName} {$firstName}"),
                    'gender'            => $gender,
                    'birth_date'        => $birthDate,
                    'ethnicity'         => $ethnicity ?: 'Kinh',
                    'phone'             => $studentPhone,
                    'email'             => strtolower($code) . '@cdyhn.edu.vn',
                    'hamlet'            => $hamlet ?: null,
                    'ward'              => $ward ?: null,
                    'province'          => $province ?: null,
                    'permanent_address' => $permAddress,
                    'high_school'       => $highSchool ?: null,
                    'admission_area'    => $area ?: null,
                    'priority_object'   => $priority ?: null,
                    'batch_id'          => $batch->id,
                    'class_id'          => $class->id,
                    'status'            => 'dang_hoc',

                    // Giấy tờ
                    'doc_admission_notice'       => $docNH ?: '1',
                    'doc_curriculum_vitae'       => $docLL ?: '1',
                    'doc_exam_registration'      => $docDK ?: '1',
                    'doc_id_card'                => $docCC ?: '1',
                    'doc_high_school_diploma'    => $docTN ?: '2',
                    'doc_high_school_transcript' => '1',

                    // Điểm thi
                    'admission_exam_group'       => $examGroup,
                    'exam_score_1'               => $score1,
                    'exam_score_2'               => $score2,
                    'exam_score_3'               => $score3,
                    'exam_total_score'           => $totalScore ?? ($score1 && $score2 && $score3 ? ($score1 + $score2 + $score3) : null),

                    // Phụ huynh
                    'father_name'                => ($fatherName !== '.' && !str_contains(mb_strtolower($fatherName), 'mất')) ? $fatherName : (str_contains(mb_strtolower($fatherName), 'mất') ? 'Đã mất' : null),
                    'father_phone'               => $fPhone,
                    'mother_name'                => ($motherName !== '.' && !str_contains(mb_strtolower($motherName), 'mất')) ? $motherName : (str_contains(mb_strtolower($motherName), 'mất') ? 'Đã mất' : null),
                    'mother_phone'               => $mPhone,
                ]
            );

            $student->syncContactsAndDocuments();
            $count++;
        }

        fclose($handle);

        $this->command->info("🎉 Đã nạp thành công {$count} sinh viên vào lớp {$class->name} ({$class->code})");
    }
}
