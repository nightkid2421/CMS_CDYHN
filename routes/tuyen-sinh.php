<?php

use App\Http\Controllers\TuyenSinh\AdmissionNoticeController;
use App\Http\Controllers\TuyenSinh\AdmissionProfileController;
use App\Http\Controllers\TuyenSinh\CandidateController;
use App\Http\Controllers\TuyenSinh\DashboardController;
use App\Http\Controllers\TuyenSinh\EnrollmentFeeController;
use App\Http\Controllers\TuyenSinh\GoogleSheetController;
use App\Http\Controllers\TuyenSinh\LeadDistributionController;
use App\Http\Controllers\TuyenSinh\ReportController;
use Illuminate\Support\Facades\Route;

Route::prefix('tuyen-sinh')->name('tuyen-sinh.')->middleware(['auth', 'force.password', 'module:TUYEN_SINH'])->group(function () {
    
    // 1. Dashboard Tuyển sinh
    Route::get('/', [DashboardController::class, 'index'])->name('index');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // 2. Đồng bộ Google Sheets
    Route::prefix('google-sheets')->name('google-sheets.')->group(function () {
        Route::get('/', [GoogleSheetController::class, 'index'])->name('index');
        Route::post('/update', [GoogleSheetController::class, 'update'])->name('update');
        Route::post('/sync-now', [GoogleSheetController::class, 'syncNow'])->name('sync-now');
    });

    // 3. Phân bổ / Chia Lead
    Route::prefix('distribution')->name('distribution.')->group(function () {
        Route::get('/', [LeadDistributionController::class, 'index'])->name('index');
        Route::post('/manual', [LeadDistributionController::class, 'manual'])->name('manual');
        Route::post('/auto', [LeadDistributionController::class, 'auto'])->name('auto');
    });

    // 4. Quản lý Lead (Thí sinh) CRM & Telesale
    Route::prefix('candidates')->name('candidates.')->group(function () {
        Route::get('/', [CandidateController::class, 'index'])->name('index');
        Route::get('/create', [CandidateController::class, 'create'])->name('create');
        Route::post('/', [CandidateController::class, 'store'])->name('store');
        Route::post('/batch-mark-submitted', [CandidateController::class, 'batchMarkSubmitted'])->name('batch-mark-submitted');
        Route::post('/batch-collect-application-fee', [CandidateController::class, 'batchCollectApplicationFee'])->name('batch-collect-app-fee');
        Route::get('/{id}', [CandidateController::class, 'show'])->name('show');
        Route::get('/{id}/edit', [CandidateController::class, 'edit'])->name('edit');
        Route::put('/{id}', [CandidateController::class, 'update'])->name('update');
        Route::delete('/{id}', [CandidateController::class, 'destroy'])->name('destroy');
        Route::post('/{id}/mark-submitted', [CandidateController::class, 'markSubmitted'])->name('mark-submitted');
        Route::get('/{id}/print-notice', [AdmissionNoticeController::class, 'printOrIssueCandidateNotice'])->name('print-notice');
        Route::post('/{id}/collect-application-fee', [CandidateController::class, 'collectApplicationFee'])->name('collect-app-fee');
        Route::get('/{id}/application-fee-receipt', [CandidateController::class, 'applicationFeeReceipt'])->name('app-fee-receipt');
        Route::post('/{id}/interactions', [CandidateController::class, 'addInteraction'])->name('interactions.store');
        Route::post('/{id}/reassign', [CandidateController::class, 'reassign'])->name('reassign');
    });

    // 4.1. Danh sách Nộp Lệ phí xét tuyển (30.000đ)
    Route::prefix('application-fees')->name('application-fees.')->group(function () {
        Route::get('/', [\App\Http\Controllers\TuyenSinh\ApplicationFeeController::class, 'index'])->name('index');
    });

    // 5. Hồ sơ xét tuyển & Điểm học bạ Y Dược (TS-02)
    Route::prefix('admission-profiles')->name('profiles.')->group(function () {
        Route::get('/', [AdmissionProfileController::class, 'index'])->name('index');
        Route::get('/{id}', [AdmissionProfileController::class, 'show'])->name('show');
        Route::post('/{id}/scores', [AdmissionProfileController::class, 'updateScore'])->name('scores.update');
        Route::post('/{id}/documents', [AdmissionProfileController::class, 'updateDocuments'])->name('documents.update');
    });

    // 6. Giấy báo trúng tuyển & In A4 có QR Code (TS-03)
    Route::prefix('admission-notices')->name('notices.')->group(function () {
        Route::get('/', [AdmissionNoticeController::class, 'index'])->name('index');
        Route::post('/issue/{candidateId}', [AdmissionNoticeController::class, 'issueSingle'])->name('issue-single');
        Route::post('/batch-issue', [AdmissionNoticeController::class, 'batchIssue'])->name('batch-issue');
        Route::get('/{id}/print', [AdmissionNoticeController::class, 'print'])->name('print');
        Route::post('/batch-print', [AdmissionNoticeController::class, 'batchPrint'])->name('batch-print');
    });

    // 7. Thu học phí nhập học (Mẫu 01-TT) & Liên thông HSSV (TS-06)
    Route::prefix('fees')->name('fees.')->group(function () {
        Route::get('/', [EnrollmentFeeController::class, 'index'])->name('index');
        Route::get('/collect/{candidateId}', [EnrollmentFeeController::class, 'show'])->name('show');
        Route::post('/collect/{candidateId}', [EnrollmentFeeController::class, 'collect'])->name('collect');
        Route::get('/receipt/{id}', [EnrollmentFeeController::class, 'receipt'])->name('receipt');
    });

    // 8. Báo cáo Tuyển sinh & KPI 20 Tư vấn viên
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
});
