<?php

// ============================================================
// ROUTES — Module TCHC-HSSV — CMS CDYHN
// Tổ chức Hành chính - Học sinh Sinh viên - Công văn Văn thư
// ============================================================

use App\Http\Controllers\TchcHssv\OrganizationController;
use App\Http\Controllers\TchcHssv\StaffController;
use App\Http\Controllers\TchcHssv\ContractController;
use App\Http\Controllers\TchcHssv\StaffAssignmentController;
use App\Http\Controllers\TchcHssv\StaffDocumentController;
use App\Http\Controllers\TchcHssv\StaffReportController;
use App\Http\Controllers\TchcHssv\StudentController;
use App\Http\Controllers\TchcHssv\StudentDocumentController;
use App\Http\Controllers\TchcHssv\StudentDecisionController;
use App\Http\Controllers\TchcHssv\StudentRequestController;
use App\Http\Controllers\TchcHssv\ConductScoreController;
use App\Http\Controllers\TchcHssv\StudentPolicyController;
use App\Http\Controllers\TchcHssv\StudentReportController;
use App\Http\Controllers\TchcHssv\DocumentIncomingController;
use App\Http\Controllers\TchcHssv\DocumentOutgoingController;
use App\Http\Controllers\TchcHssv\DocumentReportController;
use App\Http\Controllers\TchcHssv\BatchController;
use App\Http\Controllers\TchcHssv\StudentClassController;
use App\Http\Controllers\TchcHssv\EvaluationController;
use App\Http\Controllers\TchcHssv\FacilityController;
use App\Http\Controllers\TchcHssv\HssvDashboardController;
use App\Http\Controllers\TchcHssv\DisciplineRewardController;
use App\Http\Controllers\TchcHssv\StudentPortalController;
use Illuminate\Support\Facades\Route;

Route::prefix('tchc-hssv')->name('tchc-hssv.')->middleware('module:TCHC_HSSV,TCHC,HSSV')->group(function () {

    // ============================================================
    // NHÓM A — TỔ CHỨC HÀNH CHÍNH
    // ============================================================
    Route::prefix('to-chuc')->name('tchc.')->middleware('module:TCHC,TCHC_HSSV')->group(function () {

        // Cơ cấu tổ chức (TCHC-01)
        Route::resource('co-cau', OrganizationController::class)
            ->names('organizations')
            ->parameters(['co-cau' => 'organization']);

        // Hồ sơ cán bộ (TCHC-02, TCHC-03)
        Route::resource('can-bo', StaffController::class)
            ->names('staff')
            ->parameters(['can-bo' => 'staff']);

        // Hợp đồng lao động (TCHC-04)
        Route::resource('hop-dong', ContractController::class)
            ->names('contracts')
            ->parameters(['hop-dong' => 'contract'])
            ->except(['show']);

        // Quá trình công tác (TCHC-05)
        Route::resource('qua-trinh', StaffAssignmentController::class)
            ->names('assignments')
            ->parameters(['qua-trinh' => 'assignment'])
            ->only(['index', 'create', 'store', 'destroy']);

        // Bằng cấp / chứng chỉ (TCHC-06)
        Route::resource('bang-cap', StaffDocumentController::class)
            ->names('documents')
            ->parameters(['bang-cap' => 'staffDocument'])
            ->except(['show']);

        // Báo cáo nhân sự (TCHC-13)
        Route::get('bao-cao', [StaffReportController::class, 'index'])->name('reports.index');
        Route::get('bao-cao/export', [StaffReportController::class, 'export'])->name('reports.export');

        // ============================================================
        // ĐÁNH GIÁ CÁN BỘ HÀNG THÁNG
        // ============================================================
        Route::prefix('danh-gia')->name('evaluations.')->group(function () {
            Route::get('/', [EvaluationController::class, 'index'])->name('index');
            Route::post('tao-phieu', [EvaluationController::class, 'generate'])->name('generate');

            // Tiêu chí
            Route::get('tieu-chi', [EvaluationController::class, 'criteriaIndex'])->name('criteria');
            Route::get('tieu-chi/tao', [EvaluationController::class, 'criteriaCreate'])->name('criteria.create');
            Route::post('tieu-chi', [EvaluationController::class, 'criteriaStore'])->name('criteria.store');
            Route::get('tieu-chi/{set}/sua', [EvaluationController::class, 'criteriaEdit'])->name('criteria.edit');
            Route::put('tieu-chi/{set}', [EvaluationController::class, 'criteriaUpdate'])->name('criteria.update');

            // Tự chấm & Duyệt
            Route::get('{evaluation}/tu-cham', [EvaluationController::class, 'selfScore'])->name('self-score');
            Route::post('{evaluation}/tu-cham', [EvaluationController::class, 'saveSelfScore'])->name('save-self-score');
            Route::get('{evaluation}/duyet', [EvaluationController::class, 'review'])->name('review');
            Route::post('{evaluation}/duyet', [EvaluationController::class, 'saveReview'])->name('save-review');
        });

        // ============================================================
        // CƠ SỞ VẬT CHẤT
        // ============================================================
        Route::resource('csvc', FacilityController::class)
            ->names('facilities')
            ->parameters(['csvc' => 'facility']);
        Route::post('csvc/{facility}/bao-tri', [FacilityController::class, 'addMaintenance'])->name('facilities.maintenance');
    });

    // ============================================================
    // NHÓM B — HỌC SINH - SINH VIÊN
    // ============================================================
    Route::prefix('hssv')->name('hssv.')->middleware('module:HSSV,TCHC_HSSV')->group(function () {

        // Dashboard HSSV
        Route::get('/', [HssvDashboardController::class, 'index'])->name('dashboard');

        // Hồ sơ sinh viên (HSSV-01)
        Route::resource('sinh-vien', StudentController::class)
            ->names('students')
            ->parameters(['sinh-vien' => 'student']);
        Route::get('sinh-vien-mau', [StudentController::class, 'template'])->name('students.template');
        Route::post('sinh-vien-import', [StudentController::class, 'import'])->name('students.import');

        // Hồ sơ nhập học / giấy tờ (HSSV-02)
        Route::get('ho-so-nhap-hoc/{student}', [StudentDocumentController::class, 'checklist'])->name('documents.checklist');
        Route::post('ho-so-nhap-hoc/{student}', [StudentDocumentController::class, 'updateChecklist'])->name('documents.update-checklist');

        // Quyết định hành chính (HSSV-04)
        Route::resource('quyet-dinh', StudentDecisionController::class)
            ->names('decisions')
            ->parameters(['quyet-dinh' => 'decision']);
        Route::post('quyet-dinh/{decision}/approve', [StudentDecisionController::class, 'approve'])->name('decisions.approve');

        // Đơn / yêu cầu SV (HSSV-05)
        Route::resource('yeu-cau', StudentRequestController::class)
            ->names('requests')
            ->parameters(['yeu-cau' => 'studentRequest']);

        // Điểm rèn luyện (HSSV-08)
        Route::get('ren-luyen/nhap-lop', [ConductScoreController::class, 'classEntry'])->name('conduct.class-entry');
        Route::post('ren-luyen/nhap-lop', [ConductScoreController::class, 'bulkStore'])->name('conduct.bulk-store');
        Route::get('ren-luyen/in/{classId}/{semester?}', [ConductScoreController::class, 'printClass'])->name('conduct.print');
        Route::get('ren-luyen/lop/{studentClass?}', [ConductScoreController::class, 'classEntry']);
        Route::resource('ren-luyen', ConductScoreController::class)
            ->names('conduct')
            ->parameters(['ren-luyen' => 'conductScore'])
            ->except(['show']);

        // Khen thưởng (HSSV-06)
        Route::get('khen-thuong', [DisciplineRewardController::class, 'rewardIndex'])->name('rewards.index');
        Route::get('khen-thuong/them', [DisciplineRewardController::class, 'rewardCreate'])->name('rewards.create');
        Route::post('khen-thuong', [DisciplineRewardController::class, 'rewardStore'])->name('rewards.store');
        Route::get('khen-thuong/{reward}/sua', [DisciplineRewardController::class, 'rewardEdit'])->name('rewards.edit');
        Route::put('khen-thuong/{reward}', [DisciplineRewardController::class, 'rewardUpdate'])->name('rewards.update');
        Route::delete('khen-thuong/{reward}', [DisciplineRewardController::class, 'rewardDestroy'])->name('rewards.destroy');

        // Kỷ luật (HSSV-07)
        Route::get('ky-luat', [DisciplineRewardController::class, 'disciplineIndex'])->name('discipline.index');
        Route::get('ky-luat/them', [DisciplineRewardController::class, 'disciplineCreate'])->name('discipline.create');
        Route::post('ky-luat', [DisciplineRewardController::class, 'disciplineStore'])->name('discipline.store');
        Route::get('ky-luat/{disciplineRecord}/sua', [DisciplineRewardController::class, 'disciplineEdit'])->name('discipline.edit');
        Route::put('ky-luat/{disciplineRecord}', [DisciplineRewardController::class, 'disciplineUpdate'])->name('discipline.update');
        Route::delete('ky-luat/{disciplineRecord}', [DisciplineRewardController::class, 'disciplineDestroy'])->name('discipline.destroy');

        // Chính sách miễn giảm (HSSV-10)
        Route::get('chinh-sach', [StudentPolicyController::class, 'index'])->name('policy.index');
        Route::post('chinh-sach/assign', [StudentPolicyController::class, 'assign'])->name('policy.assign');
        Route::delete('chinh-sach/{studentPolicyObject}', [StudentPolicyController::class, 'remove'])->name('policy.remove');
        Route::post('chinh-sach/{studentPolicyObject}/verify', [StudentPolicyController::class, 'verify'])->name('policy.verify');

        // Báo cáo HSSV (HSSV-13)
        Route::get('bao-cao', [StudentReportController::class, 'index'])->name('reports.index');
        Route::get('bao-cao/export', [StudentReportController::class, 'export'])->name('reports.export');

        // KHÓA HỌC
        Route::resource('khoa-hoc', BatchController::class)
            ->names('batches')
            ->parameters(['khoa-hoc' => 'batch']);

        // LỚP HỌC
        Route::resource('lop-hoc', StudentClassController::class)
            ->names('classes')
            ->parameters(['lop-hoc' => 'studentClass']);

        // Chuyển lớp / Chuyển khóa
        Route::get('chuyen-lop/{student}', [StudentClassController::class, 'transferForm'])->name('classes.transfer-form');
        Route::post('chuyen-lop/{student}', [StudentClassController::class, 'transfer'])->name('classes.transfer');
    });

    // ============================================================
    // NHÓM D — CỔNG THÔNG TIN SINH VIÊN
    // ============================================================
    Route::prefix('portal')->name('portal.')->group(function () {
        Route::get('/', [StudentPortalController::class, 'index'])->name('index');
        Route::post('/tra-cuu', [StudentPortalController::class, 'lookup'])->name('lookup');
    });

    // ============================================================
    // NHÓM C — CÔNG VĂN - VĂN THƯ
    // ============================================================
    Route::prefix('cong-van')->name('congvan.')->middleware('module:TCHC,TCHC_HSSV')->group(function () {

        // Công văn đến (CV-01)
        Route::resource('den', DocumentIncomingController::class)
            ->names('incoming')
            ->parameters(['den' => 'documentIncoming']);

        // Công văn đi (CV-02)
        Route::resource('di', DocumentOutgoingController::class)
            ->names('outgoing')
            ->parameters(['di' => 'documentOutgoing']);
        Route::post('di/{documentOutgoing}/approve', [DocumentOutgoingController::class, 'approve'])->name('outgoing.approve');

        // Báo cáo công văn (CV-09)
        Route::get('bao-cao', [DocumentReportController::class, 'index'])->name('reports.index');
        Route::get('bao-cao/export', [DocumentReportController::class, 'export'])->name('reports.export');
    });
});
