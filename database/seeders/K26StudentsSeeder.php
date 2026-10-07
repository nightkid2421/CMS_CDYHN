<?php

namespace Database\Seeders;

use App\Models\Batch;
use App\Models\Student;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class K26StudentsSeeder extends Seeder
{
    public function run(): void
    {
        $batch = Batch::where('code', 'K26')->first();
        $batchId = $batch?->id;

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

            $stt          = trim($cols[0] ?? '');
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
            $examGroup    = trim($cols[20] ?? '');
            $score1       = is_numeric(trim($cols[21] ?? '')) ? (float)trim($cols[21]) : null;
            $score2       = is_numeric(trim($cols[22] ?? '')) ? (float)trim($cols[22]) : null;
            $score3       = is_numeric(trim($cols[23] ?? '')) ? (float)trim($cols[23]) : null;
            $totalScore   = is_numeric(trim($cols[24] ?? '')) ? (float)trim($cols[24]) : null;
            $fatherName   = trim($cols[25] ?? '');
            $fatherPhone  = trim($cols[26] ?? '');
            $motherName   = trim($cols[27] ?? '');
            $motherPhone  = trim($cols[28] ?? '');

            if (empty($code) || empty($firstName)) continue;

            // Gender
            $gender = (mb_strtolower($genderStr, 'UTF-8') === 'nam') ? 'male' : 'female';

            // Clean priority and area (ensure within 30 chars)
            $area = mb_substr($area, 0, 20);
            $priority = mb_substr($priority, 0, 20);
            $examGroup = mb_substr($examGroup, 0, 10);

            // Birth Date (format d.m.Y)
            $birthDate = null;
            if (!empty($birthDateStr)) {
                try {
                    $cleanDate = str_replace(['/', '-'], '.', $birthDateStr);
                    $parts = explode('.', $cleanDate);
                    if (count($parts) === 3) {
                        $day = str_pad($parts[0], 2, '0', STR_PAD_LEFT);
                        $month = str_pad($parts[1], 2, '0', STR_PAD_LEFT);
                        $year = $parts[2];
                        $birthDate = "{$year}-{$month}-{$day}";
                    }
                } catch (\Throwable) {
                    $birthDate = null;
                }
            }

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
                    'phone'             => $phone ?: null,
                    'hamlet'            => $hamlet ?: null,
                    'ward'              => $ward ?: null,
                    'province'          => $province ?: null,
                    'permanent_address' => $permAddress,
                    'high_school'       => $highSchool ?: null,
                    'admission_area'    => $area ?: null,
                    'priority_object'   => $priority ?: null,
                    'doc_admission_notice'    => $docNH ?: '1',
                    'doc_curriculum_vitae'    => $docLL ?: '1',
                    'doc_exam_registration'   => $docDK ?: '1',
                    'doc_id_card'             => $docCC ?: '1',
                    'doc_high_school_diploma' => $docTN ?: '2',
                    'doc_high_school_transcript' => '1',
                    'admission_exam_group'    => $examGroup ?: null,
                    'exam_score_1'            => $score1,
                    'exam_score_2'            => $score2,
                    'exam_score_3'            => $score3,
                    'exam_total_score'        => $totalScore,
                    'father_name'       => ($fatherName !== '.' && $fatherName !== 'Đã mất') ? $fatherName : ($fatherName === 'Đã mất' ? 'Đã mất' : null),
                    'father_phone'      => ($fatherPhone !== '.' && $fatherPhone !== 'Không' && $fatherPhone !== 'Không nhớ') ? $fatherPhone : null,
                    'mother_name'       => ($motherName !== '.' && $motherName !== 'Đã mất') ? $motherName : ($motherName === 'Đã mất' ? 'Đã mất' : null),
                    'mother_phone'      => ($motherPhone !== '.' && $motherPhone !== 'Không' && $motherPhone !== 'Không nhớ') ? $motherPhone : null,
                    'batch_id'          => $batchId,
                    'status'            => 'dang_hoc',
                ]
            );

            $student->syncContactsAndDocuments();
            $count++;
        }

        fclose($handle);

        $this->command->info("🎉 Đã nạp thành công {$count} hồ sơ học sinh - sinh viên K26 chuẩn thực tế!");
    }
}
