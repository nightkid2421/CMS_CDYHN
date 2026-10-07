<?php

// ============================================================
// ROUTES — Module ĐÀO TẠO — CMS CDYHN
// Chương trình ĐT, Môn học, TKB, Điểm, Tốt nghiệp, Văn bằng
// ============================================================

use App\Http\Controllers\DaoTao\TrainingProgramController;
use App\Http\Controllers\DaoTao\SubjectController;
use App\Http\Controllers\DaoTao\SemesterController;
use App\Http\Controllers\DaoTao\ClassSubjectController;
use App\Http\Controllers\DaoTao\GradeController;
use App\Http\Controllers\DaoTao\GradeAppealController;
use App\Http\Controllers\DaoTao\TrainingReportController;
use App\Http\Controllers\DaoTao\GraduationBatchController;
use App\Http\Controllers\DaoTao\GraduationResultController;
use App\Http\Controllers\DaoTao\DiplomaController;
use App\Http\Controllers\DaoTao\TimetableController;
use App\Http\Controllers\DaoTao\ExamScheduleController;
use App\Http\Controllers\DaoTao\TeachingAssignmentController;
use App\Http\Controllers\DaoTao\WeeklyScheduleController;
use App\Http\Controllers\DaoTao\RetakeRegistrationController;
use Illuminate\Support\Facades\Route;

Route::prefix('dao-tao')->name('dao-tao.')->middleware('module:DAO_TAO')->group(function () {

    // ============================================================
    // NHÓM A — ĐÀO TẠO CHÍNH
    // ============================================================
    Route::prefix('dao-tao')->name('dt.')->group(function () {

        // Báo cáo đào tạo (lên đầu — trước CTĐT)
        Route::get('bao-cao', [TrainingReportController::class, 'index'])->name('reports.index');
        Route::get('bao-cao/export', [TrainingReportController::class, 'export'])->name('reports.export');

        // Chương trình đào tạo
        Route::resource('chuong-trinh', TrainingProgramController::class)
            ->names('programs')
            ->parameters(['chuong-trinh' => 'trainingProgram']);

        // Môn học
        Route::resource('mon-hoc', SubjectController::class)
            ->names('subjects')
            ->parameters(['mon-hoc' => 'subject']);

        // Học kỳ
        Route::resource('hoc-ky', SemesterController::class)
            ->names('semesters')
            ->parameters(['hoc-ky' => 'semester']);

        // Phân công giảng dạy cũ (giữ backward compat)
        Route::resource('phan-cong', ClassSubjectController::class)
            ->names('class-subjects')
            ->parameters(['phan-cong' => 'classSubject']);

        // Xếp lịch HK cho lớp (chọn môn nào vào HK nào)
        Route::get('phan-cong/xep-lich/{studentClass}', [ClassSubjectController::class, 'classSchedule'])->name('class-subjects.class-schedule');
        Route::post('phan-cong/xep-lich/{studentClass}', [ClassSubjectController::class, 'storeClassSchedule'])->name('class-subjects.store-schedule');

        // ── PHÂN CÔNG GD (GV dọc, Thứ/Ngày ngang — chọn GV từ DS) ──
        Route::get('phan-cong-gd', [TeachingAssignmentController::class, 'index'])->name('teaching.index');
        Route::get('phan-cong-gd/giang-vien', [TeachingAssignmentController::class, 'teacherList'])->name('teaching.teachers');
        Route::post('phan-cong-gd/giang-vien/them', [TeachingAssignmentController::class, 'addToBoard'])->name('teaching.add-to-board');
        Route::post('phan-cong-gd/giang-vien/bo', [TeachingAssignmentController::class, 'removeFromBoard'])->name('teaching.remove-from-board');
        Route::post('phan-cong-gd/them-lich', [TeachingAssignmentController::class, 'storeSchedule'])->name('teaching.store-schedule');
        Route::post('phan-cong-gd/check-conflict', [TeachingAssignmentController::class, 'checkConflict'])->name('teaching.check-conflict');

        // Dọn lịch cũ sai teacher_id (tạm — xóa sau khi fix xong)
        Route::get('phan-cong-gd/cleanup', function () {
            $validIds = \App\Models\Staff::pluck('id')->toArray();
            $deleted = \App\Models\WeeklySchedule::whereNotIn('teacher_id', $validIds)->delete();
            return redirect()->back()->with('success', "Đã xóa {$deleted} lịch cũ sai teacher_id.");
        })->name('teaching.cleanup');

        // ── TKB TUẦN (lưới dọc: Sáng/Chiều/Tối × T2-T7) ──
        Route::get('tkb/{studentClass}', [WeeklyScheduleController::class, 'index'])->name('weekly-schedule.index');
        Route::post('tkb/{studentClass}', [WeeklyScheduleController::class, 'store'])->name('weekly-schedule.store');
        Route::put('tkb/buoi/{weeklySchedule}', [WeeklyScheduleController::class, 'update'])->name('weekly-schedule.update');
        Route::delete('tkb/buoi/{weeklySchedule}', [WeeklyScheduleController::class, 'destroy'])->name('weekly-schedule.destroy');
        Route::post('tkb/buoi/{weeklySchedule}/doi', [WeeklyScheduleController::class, 'moveSlot'])->name('weekly-schedule.move');
        Route::post('tkb/{studentClass}/copy', [WeeklyScheduleController::class, 'copyWeek'])->name('weekly-schedule.copy-week');

        // ── QUẢN LÝ ĐIỂM (flow mới: Lớp → SV → Môn → Nhập) ──
        // Bước 1: DS lớp
        Route::get('diem', [GradeController::class, 'index'])->name('grades.index');
        // Bước 2: Tổng quan lớp (Excel ngang — cột=môn, hàng=SV)
        Route::get('diem/lop/{studentClass}', [GradeController::class, 'classOverview'])->name('grades.class-overview');
        // API: chi tiết điểm SV trong 1 HK (cho popup AJAX)
        Route::get('diem/api/lop/{studentClass}/sv/{student}/hk/{semester}', [GradeController::class, 'semesterDetailApi'])->name('grades.semester-detail-api');
        // Bước 2b: Chi tiết điểm SV
        Route::get('diem/lop/{studentClass}/sv/{student}', [GradeController::class, 'studentDetail'])->name('grades.student-detail');
        // Bước 3: Nhập điểm 1 môn kiểu Excel
        Route::get('diem/lop/{studentClass}/mon/{subject}', [GradeController::class, 'subjectEntry'])->name('grades.subject-entry');
        Route::post('diem/lop/{studentClass}/mon/{subject}', [GradeController::class, 'storeSubjectGrades'])->name('grades.store-subject');
        // Bảng điểm cá nhân
        Route::get('diem/bang-diem/{student}', [GradeController::class, 'transcript'])->name('grades.transcript');
        // Cấu hình hệ số điểm
        Route::get('diem/cau-hinh/{subject}', [GradeController::class, 'configSubject'])->name('grades.config');
        Route::post('diem/cau-hinh/{subject}', [GradeController::class, 'storeConfig'])->name('grades.store-config');
        // Bảng điểm lớp toàn HK (giống Excel)
        Route::get('diem/lop/{studentClass}/hoc-ky', [GradeController::class, 'classSemesterGrades'])->name('grades.class-semester');
        // Export CSV
        Route::get('diem/lop/{studentClass}/export', [GradeController::class, 'exportSemester'])->name('grades.export-semester');
        // Khóa/Mở điểm
        Route::post('diem/khoa-diem/{classSubject}', [GradeController::class, 'toggleLock'])->name('grades.toggle-lock');
        // Thi lại (Lần 2)
        Route::get('diem/lop/{studentClass}/thi-lai/{subject}', [GradeController::class, 'retakeEntry'])->name('grades.retake-entry');
        Route::post('diem/lop/{studentClass}/thi-lai/{subject}', [GradeController::class, 'storeRetakeGrades'])->name('grades.store-retake');

        // Import điểm từ Excel
        Route::get('diem/lop/{studentClass}/import', [GradeController::class, 'importForm'])->name('grades.import-form');
        Route::get('diem/lop/{studentClass}/import/template', [GradeController::class, 'downloadTemplate'])->name('grades.download-template');
        Route::post('diem/lop/{studentClass}/import', [GradeController::class, 'importGrades'])->name('grades.import');

        // Phúc khảo
        Route::get('phuc-khao', [GradeAppealController::class, 'index'])->name('appeals.index');
        Route::get('phuc-khao/{gradeAppeal}', [GradeAppealController::class, 'show'])->name('appeals.show');
        Route::post('phuc-khao/{gradeAppeal}/resolve', [GradeAppealController::class, 'resolve'])->name('appeals.resolve');

        // ── THỜI KHÓA BIỂU CŨ (giữ backward compat) ──
        Route::get('thoi-khoa-bieu', [TimetableController::class, 'index'])->name('timetable.index');
        Route::get('thoi-khoa-bieu/them', [TimetableController::class, 'create'])->name('timetable.create');
        Route::post('thoi-khoa-bieu', [TimetableController::class, 'store'])->name('timetable.store');
        Route::get('thoi-khoa-bieu/{timetable}/sua', [TimetableController::class, 'edit'])->name('timetable.edit');
        Route::put('thoi-khoa-bieu/{timetable}', [TimetableController::class, 'update'])->name('timetable.update');
        Route::delete('thoi-khoa-bieu/{timetable}', [TimetableController::class, 'destroy'])->name('timetable.destroy');

        // ── LỊCH THI ──
        Route::get('lich-thi', [ExamScheduleController::class, 'index'])->name('exams.index');
        Route::get('lich-thi/them', [ExamScheduleController::class, 'create'])->name('exams.create');
        Route::post('lich-thi', [ExamScheduleController::class, 'store'])->name('exams.store');
        Route::get('lich-thi/{exam}/sua', [ExamScheduleController::class, 'edit'])->name('exams.edit');
        Route::put('lich-thi/{exam}', [ExamScheduleController::class, 'update'])->name('exams.update');
        Route::delete('lich-thi/{exam}', [ExamScheduleController::class, 'destroy'])->name('exams.destroy');
    });

    // ============================================================
    // NHÓM B — TỐT NGHIỆP & VĂN BẰNG
    // ============================================================
    Route::prefix('tot-nghiep')->name('tn.')->group(function () {

        // Đợt xét tốt nghiệp
        Route::resource('dot-xet', GraduationBatchController::class)
            ->names('batches')
            ->parameters(['dot-xet' => 'graduationBatch']);
        Route::post('dot-xet/{graduationBatch}/approve', [GraduationBatchController::class, 'approve'])->name('batches.approve');
        Route::post('dot-xet/{graduationBatch}/generate-results', [GraduationBatchController::class, 'generateResults'])->name('batches.generate-results');
        Route::get('dot-xet/{graduationBatch}/export', [GraduationBatchController::class, 'exportResults'])->name('batches.export-results');
        Route::post('mark-ineligible/{graduationResult}', [GraduationBatchController::class, 'markIneligible'])->name('batches.mark-ineligible');

        // Kết quả tốt nghiệp
        Route::get('ket-qua', [GraduationResultController::class, 'index'])->name('results.index');
        Route::get('ket-qua/{graduationResult}', [GraduationResultController::class, 'show'])->name('results.show');

        // Văn bằng / Chứng chỉ
        Route::resource('van-bang', DiplomaController::class)
            ->names('diplomas')
            ->parameters(['van-bang' => 'diploma']);
        Route::post('van-bang/{diploma}/receive', [DiplomaController::class, 'markReceived'])->name('diplomas.receive');
        Route::get('tra-cuu', [DiplomaController::class, 'lookup'])->name('diplomas.lookup');
    });

    // ============================================================
    // NHÓM C — HỌC LẠI / THI LẠI
    // ============================================================
    Route::prefix('hoc-lai-thi-lai')->name('retakes.')->group(function () {
        Route::get('/', [RetakeRegistrationController::class, 'index'])->name('index');
        Route::post('/chuyen', [RetakeRegistrationController::class, 'transferToAccountant'])->name('transfer');
        Route::post('/chuyen-hang-loat', [RetakeRegistrationController::class, 'batchTransfer'])->name('batch-transfer');
    });
});
