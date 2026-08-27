<?php
$basePath = __DIR__;
$zipName  = 'sua_v1.zip';
$zipPath  = $basePath . '/' . $zipName;

$files = [
    // ── CLEANUP (xóa sau khi dùng) ──
    'public/cleanup_schedule.php',

    // ── MIGRATIONS ──
    'database/migrations/2024_01_01_000008_create_dao_tao_tables.php',
    'database/migrations/2024_01_01_000009_create_grade_configs_table.php',
    'database/migrations/2024_01_01_000010_create_timetables_exam_schedules.php',
    'database/migrations/2024_01_01_000011_create_evaluation_facility_tables.php',
    'database/migrations/2024_01_01_000012_add_grade_lock_to_class_subjects.php',
    'database/migrations/2024_01_01_000013_split_hssv_module.php',
    'database/migrations/2024_01_01_000014_recovery_grade_lock_and_hssv_split.php',
    'database/migrations/2024_01_01_000015_create_subject_training_program_pivot.php',
    'database/migrations/2024_01_01_000016_add_graduation_detail_columns.php',
    'database/migrations/2024_01_01_000017_training_module_overhaul.php',
    'database/migrations/2024_01_01_000018_create_teaching_board_staff.php',
    'database/migrations/2024_01_01_000019_nullable_weekly_schedule_fks.php',

    // ── MIDDLEWARE ──
    'app/Http/Middleware/CheckModuleAccess.php',

    // ── SEEDERS ──
    'database/seeders/EvaluationCriteriaSeeder.php',
    'database/seeders/CoreSeeder.php',
    'database/seeders/TchcHssvSeeder.php',
    'database/seeders/TestDataSeeder.php',

    // ── MODELS ──
    'app/Models/EvaluationCriteriaSet.php',
    'app/Models/EvaluationCriteria.php',
    'app/Models/Evaluation.php',
    'app/Models/EvaluationDetail.php',
    'app/Models/Facility.php',
    'app/Models/FacilityMaintenance.php',
    'app/Models/ClassSubject.php',
    'app/Models/Grade.php',
    'app/Models/GradeConfig.php',
    'app/Models/Semester.php',
    'app/Models/Subject.php',
    'app/Models/Organization.php',
    'app/Models/StaffRewardDiscipline.php',
    'app/Models/TrainingProgram.php',
    'app/Models/Staff.php',
    'app/Models/WeeklySchedule.php',

    // ── CONTROLLERS ──
    'app/Http/Controllers/TchcHssv/EvaluationController.php',
    'app/Http/Controllers/TchcHssv/FacilityController.php',
    'app/Http/Controllers/TchcHssv/StaffController.php',
    'app/Http/Controllers/AttachmentController.php',
    'app/Http/Controllers/DaoTao/SemesterController.php',
    'app/Http/Controllers/DaoTao/ClassSubjectController.php',
    'app/Http/Controllers/DaoTao/TimetableController.php',
    'app/Http/Controllers/DaoTao/ExamScheduleController.php',
    'app/Http/Controllers/DaoTao/GradeController.php',
    'app/Http/Controllers/DaoTao/TrainingProgramController.php',
    'app/Http/Controllers/DaoTao/SubjectController.php',
    'app/Http/Controllers/DaoTao/GradeAppealController.php',
    'app/Http/Controllers/DaoTao/TrainingReportController.php',
    'app/Http/Controllers/DaoTao/GraduationBatchController.php',
    'app/Http/Controllers/DaoTao/GraduationResultController.php',
    'app/Http/Controllers/DaoTao/DiplomaController.php',
    'app/Http/Controllers/DaoTao/TeachingAssignmentController.php',
    'app/Http/Controllers/DaoTao/WeeklyScheduleController.php',

    // ── SERVICES ──
    'app/Services/FileUploadService.php',

    // ── LAYOUT ──
    'resources/views/layouts/admin.blade.php',

    // ── VIEWS — Evaluations ──
    'resources/views/tchc-hssv/to-chuc/evaluations/criteria-index.blade.php',
    'resources/views/tchc-hssv/to-chuc/evaluations/criteria-create.blade.php',
    'resources/views/tchc-hssv/to-chuc/evaluations/criteria-edit.blade.php',
    'resources/views/tchc-hssv/to-chuc/evaluations/index.blade.php',
    'resources/views/tchc-hssv/to-chuc/evaluations/self-score.blade.php',
    'resources/views/tchc-hssv/to-chuc/evaluations/review.blade.php',

    // ── VIEWS — Facilities ──
    'resources/views/tchc-hssv/to-chuc/facilities/index.blade.php',
    'resources/views/tchc-hssv/to-chuc/facilities/create.blade.php',
    'resources/views/tchc-hssv/to-chuc/facilities/edit.blade.php',
    'resources/views/tchc-hssv/to-chuc/facilities/show.blade.php',

    // ── VIEWS — Staff ──
    'resources/views/tchc-hssv/to-chuc/staff/index.blade.php',
    'resources/views/tchc-hssv/to-chuc/staff/show.blade.php',

    // ── VIEWS — Grades ──
    'resources/views/dao-tao/grades/class-list.blade.php',
    'resources/views/dao-tao/grades/class-overview.blade.php',
    'resources/views/dao-tao/grades/class-semester.blade.php',
    'resources/views/dao-tao/grades/subject-entry.blade.php',
    'resources/views/dao-tao/grades/retake-entry.blade.php',
    'resources/views/dao-tao/grades/config-subject.blade.php',
    'resources/views/dao-tao/grades/transcript.blade.php',
    'resources/views/dao-tao/grades/student-detail.blade.php',

    // ── VIEWS — Teaching Assignment ──
    'resources/views/dao-tao/teaching-assignments/index.blade.php',
    'resources/views/dao-tao/teaching-assignments/teachers.blade.php',

    // ── VIEWS — Weekly Schedule ──
    'resources/views/dao-tao/weekly-schedule/index.blade.php',

    // ── VIEWS — TKB + Exam ──
    'resources/views/dao-tao/timetable/index.blade.php',
    'resources/views/dao-tao/timetable/create.blade.php',
    'resources/views/dao-tao/timetable/edit.blade.php',


    // ── VIEWS — Appeals ──
    'resources/views/dao-tao/appeals/index.blade.php',
    'resources/views/dao-tao/appeals/show.blade.php',

    // ── MODELS — Graduation ──
    'app/Models/GraduationResult.php',

    // ── VIEWS — Graduation ──
    'resources/views/dao-tao/graduation/batches/index.blade.php',
    'resources/views/dao-tao/graduation/batches/create.blade.php',
    'resources/views/dao-tao/graduation/batches/show.blade.php',
    'resources/views/dao-tao/graduation/results/index.blade.php',


    // ── VIEWS — Reports ──
    'resources/views/dao-tao/reports/index.blade.php',

    // ── VIEWS — Subjects ──
    'resources/views/dao-tao/subjects/index.blade.php',
    'resources/views/dao-tao/subjects/create.blade.php',
    'resources/views/dao-tao/subjects/edit.blade.php',

    // ── VIEWS — Semesters ──
    'resources/views/dao-tao/semesters/create.blade.php',
    'resources/views/dao-tao/semesters/edit.blade.php',

    // ── VIEWS — Dashboard ──
    'resources/views/dashboard.blade.php',

    // ── ROUTES ──
    'routes/tchc-hssv.php',
    'routes/dao-tao.php',
];

// ── BUILD ──
if (file_exists($zipPath)) unlink($zipPath);
$zip = new ZipArchive();
if ($zip->open($zipPath, ZipArchive::CREATE) !== true) { die("Cannot create ZIP\n"); }

$missing = [];
foreach ($files as $f) {
    $full = $basePath . '/' . $f;
    if (file_exists($full)) { $zip->addFile($full, $f); }
    else { $missing[] = $f; }
}
$zip->close();

$size = round(filesize($zipPath) / 1024, 1);
echo "========================================\n";
echo "{$zipName}\n";
echo "So file: " . count($files) . "\n";
echo "Dung luong: {$size} KB\n\n";
if (count($missing) > 0) {
    echo "⚠ THIEU " . count($missing) . " FILE:\n";
    foreach ($missing as $m) echo "  - {$m}\n";
} else {
    echo "KHONG THIEU FILE\n";
}
echo "========================================\n";
