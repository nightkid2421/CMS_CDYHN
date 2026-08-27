<?php
$basePath = __DIR__;
$zipPath  = $basePath . '/CMS_CDYHN_phase3_v3.zip';

$files = [
    // MIGRATIONS (3)
    'database/migrations/2024_01_01_000008_create_dao_tao_tables.php',
    'database/migrations/2024_01_01_000009_create_grade_configs_table.php',
    'database/migrations/2024_01_01_000010_create_timetables_exam_schedules.php',

    // MODELS (13)
    'app/Models/TrainingProgram.php',
    'app/Models/Subject.php',
    'app/Models/SubjectPrerequisite.php',
    'app/Models/Semester.php',
    'app/Models/ClassSubject.php',
    'app/Models/Grade.php',
    'app/Models/GradeConfig.php',
    'app/Models/GradeAppeal.php',
    'app/Models/GraduationBatch.php',
    'app/Models/GraduationResult.php',
    'app/Models/Diploma.php',
    'app/Models/Timetable.php',
    'app/Models/ExamSchedule.php',

    // CONTROLLERS (12)
    'app/Http/Controllers/DaoTao/TrainingProgramController.php',
    'app/Http/Controllers/DaoTao/SubjectController.php',
    'app/Http/Controllers/DaoTao/SemesterController.php',
    'app/Http/Controllers/DaoTao/ClassSubjectController.php',
    'app/Http/Controllers/DaoTao/GradeController.php',
    'app/Http/Controllers/DaoTao/GradeAppealController.php',
    'app/Http/Controllers/DaoTao/TrainingReportController.php',
    'app/Http/Controllers/DaoTao/GraduationBatchController.php',
    'app/Http/Controllers/DaoTao/GraduationResultController.php',
    'app/Http/Controllers/DaoTao/DiplomaController.php',
    'app/Http/Controllers/DaoTao/TimetableController.php',
    'app/Http/Controllers/DaoTao/ExamScheduleController.php',

    // ROUTES
    'routes/dao-tao.php',
    'routes/web.php',

    // VIEWS — Programs (4)
    'resources/views/dao-tao/programs/index.blade.php',
    'resources/views/dao-tao/programs/create.blade.php',
    'resources/views/dao-tao/programs/show.blade.php',
    'resources/views/dao-tao/programs/edit.blade.php',
    // VIEWS — Subjects (3)
    'resources/views/dao-tao/subjects/index.blade.php',
    'resources/views/dao-tao/subjects/create.blade.php',
    'resources/views/dao-tao/subjects/edit.blade.php',
    // VIEWS — Semesters (3)
    'resources/views/dao-tao/semesters/index.blade.php',
    'resources/views/dao-tao/semesters/create.blade.php',
    'resources/views/dao-tao/semesters/edit.blade.php',
    // VIEWS — Class-Subjects (3)
    'resources/views/dao-tao/class-subjects/index.blade.php',
    'resources/views/dao-tao/class-subjects/create.blade.php',
    'resources/views/dao-tao/class-subjects/edit.blade.php',
    // VIEWS — Grades (5)
    'resources/views/dao-tao/grades/class-list.blade.php',
    'resources/views/dao-tao/grades/class-overview.blade.php',
    'resources/views/dao-tao/grades/subject-entry.blade.php',
    'resources/views/dao-tao/grades/config-subject.blade.php',
    'resources/views/dao-tao/grades/transcript.blade.php',
    // VIEWS — Appeals (2)
    'resources/views/dao-tao/appeals/index.blade.php',
    'resources/views/dao-tao/appeals/show.blade.php',
    // VIEWS — Reports (1)
    'resources/views/dao-tao/reports/index.blade.php',
    // VIEWS — TKB (3) NEW
    'resources/views/dao-tao/timetable/index.blade.php',
    'resources/views/dao-tao/timetable/create.blade.php',
    'resources/views/dao-tao/timetable/edit.blade.php',
    // VIEWS — Exam (3) NEW
    'resources/views/dao-tao/exam/index.blade.php',
    'resources/views/dao-tao/exam/create.blade.php',
    'resources/views/dao-tao/exam/edit.blade.php',
    // VIEWS — Graduation (5)
    'resources/views/dao-tao/graduation/batches/index.blade.php',
    'resources/views/dao-tao/graduation/batches/create.blade.php',
    'resources/views/dao-tao/graduation/batches/show.blade.php',
    'resources/views/dao-tao/graduation/batches/edit.blade.php',
    'resources/views/dao-tao/graduation/results/index.blade.php',
    // VIEWS — Diplomas (5)
    'resources/views/dao-tao/diplomas/index.blade.php',
    'resources/views/dao-tao/diplomas/create.blade.php',
    'resources/views/dao-tao/diplomas/show.blade.php',
    'resources/views/dao-tao/diplomas/edit.blade.php',
    'resources/views/dao-tao/diplomas/lookup.blade.php',

    // LAYOUT
    'resources/views/layouts/admin.blade.php',
    'deploy_run.php',
];

$zip = new ZipArchive();
if ($zip->open($zipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
    die("❌ Không thể tạo file ZIP!\n");
}

$count = 0; $missing = [];
foreach ($files as $file) {
    $fullPath = $basePath . '/' . $file;
    if (file_exists($fullPath)) { $zip->addFile($fullPath, $file); $count++; }
    else { $missing[] = $file; }
}
$zip->close();

echo "========================================\n";
echo "📦 CMS_CDYHN_phase3_v3.zip\n";
echo "📊 Số file: {$count}\n";
echo "📏 Dung lượng: " . round(filesize($zipPath) / 1024, 1) . " KB\n";
if (!empty($missing)) { echo "\n⚠️ Thiếu:\n"; foreach ($missing as $m) echo "   - {$m}\n"; }
echo "\n✅ SẴN SÀNG UPLOAD!\n========================================\n";
