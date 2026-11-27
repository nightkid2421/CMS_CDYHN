<?php

// ============================================================
// ROUTES — PHÒNG KẾ HOẠCH TÀI CHÍNH (KT_TC) — CMS CDYHN
// ============================================================

use App\Http\Controllers\KeToan\EnrollmentFeeController;
use App\Http\Controllers\KeToan\SemesterFeeController;
use App\Http\Controllers\KeToan\DebtController;
use App\Http\Controllers\KeToan\ReceiptController;
use App\Http\Controllers\KeToan\FeeCatalogController;
use App\Http\Controllers\KeToan\DebtNotificationController;
use App\Http\Controllers\KeToan\RetakeFeeController;
use App\Http\Controllers\KeToan\ServiceFeeController;
use App\Http\Controllers\KeToan\BankReconciliationController;
use App\Http\Controllers\KeToan\HistoricalPaymentImportController;
use App\Http\Controllers\KeToan\AccountingPeriodController;
use App\Http\Controllers\KeToan\FinancialReportController;
use Illuminate\Support\Facades\Route;

Route::prefix('ke-toan')->name('ke-toan.')->middleware('module:KT_TC')->group(function () {

    Route::get('/', function () {
        return redirect()->route('ke-toan.semester-fees.index');
    })->name('index');

    // 1. THU HỌC PHÍ NHẬP HỌC (THU_NHAP_HOC)
    Route::prefix('nhap-hoc')->name('enrollment-fees.')->group(function () {
        Route::get('/', [EnrollmentFeeController::class, 'index'])->name('index');
        
        // 1.1. Thu riêng Học phí Kỳ I (Qua Bank VietQR)
        Route::get('/{candidate}/thu-hoc-phi', [EnrollmentFeeController::class, 'collectTuition'])->name('collect-tuition');
        Route::post('/{candidate}/thu-hoc-phi', [EnrollmentFeeController::class, 'storeTuition'])->name('store-tuition');
        Route::get('/{fee}/in-phieu-hoc-phi', [EnrollmentFeeController::class, 'receiptTuition'])->name('receipt-tuition');

        // 1.2. Thu riêng Các khoản Lệ phí đầu khóa
        Route::get('/{candidate}/thu-le-phi', [EnrollmentFeeController::class, 'collectOtherFees'])->name('collect-other-fees');
        Route::post('/{candidate}/thu-le-phi', [EnrollmentFeeController::class, 'storeOtherFees'])->name('store-other-fees');
        Route::get('/{fee}/in-phieu-le-phi', [EnrollmentFeeController::class, 'receiptOtherFees'])->name('receipt-other-fees');

        // 1.3. In phiếu tổng hợp Mẫu 01-TT (2 liên A4)
        Route::get('/{candidate}/thu-tien', [EnrollmentFeeController::class, 'collect'])->name('collect');
        Route::post('/{candidate}/thu-tien', [EnrollmentFeeController::class, 'store'])->name('store');
        Route::get('/{fee}/phieu-thu', [EnrollmentFeeController::class, 'receipt'])->name('receipt');

        // 1.4. Chi tiết hồ sơ tài chính
        Route::get('/{candidate}/chi-tiet', [EnrollmentFeeController::class, 'show'])->name('show');
    });

    // 2. THU HỌC PHÍ THEO LỚP / HỌC KỲ (THU_SINH_VIEN)
    Route::prefix('hoc-phi-ky')->name('semester-fees.')->group(function () {
        Route::get('/', [SemesterFeeController::class, 'index'])->name('index');
        Route::get('/in-bang-ke-lop', [SemesterFeeController::class, 'printClassReport'])->name('print-class-report');
        Route::post('/phan-lop/{student}', [SemesterFeeController::class, 'assignClass'])->name('assign-class');
        Route::get('/{debt}/thu-tien', [SemesterFeeController::class, 'collect'])->name('collect');
        Route::post('/{debt}/thu-tien', [SemesterFeeController::class, 'store'])->name('store');
        Route::get('/{debt}/chi-tiet', [SemesterFeeController::class, 'show'])->name('show');
    });

    // 2.2. THU HỌC LẠI & THI LẠI (THU_HOC_LAI_THI_LAI) - Đào tạo gửi sang
    Route::prefix('hoc-lai-thi-lai')->name('retake-fees.')->group(function () {
        Route::get('/', [RetakeFeeController::class, 'index'])->name('index');
        Route::get('/tao-moi', [RetakeFeeController::class, 'create'])->name('create');
        Route::post('/tao-moi', [RetakeFeeController::class, 'store'])->name('store');
        Route::get('/in-bang-ke', [RetakeFeeController::class, 'printReport'])->name('print-report');
        Route::get('/{retakeFee}/thu-tien', [RetakeFeeController::class, 'collect'])->name('collect');
        Route::post('/{retakeFee}/thu-tien', [RetakeFeeController::class, 'processPayment'])->name('process-payment');
        Route::get('/{retakeFee}/in-phieu', [RetakeFeeController::class, 'printReceipt'])->name('print');
        Route::post('/{retakeFee}/huy', [RetakeFeeController::class, 'cancel'])->name('cancel');
    });

    // 3. QUẢN LÝ CÔNG NỢ SINH VIÊN (CONG_NO)
    Route::prefix('cong-no')->name('debts.')->group(function () {
        Route::get('/', [DebtController::class, 'index'])->name('index');
        Route::get('/phat-sinh-cong-no', [DebtController::class, 'createGenerate'])->name('generate');
        Route::post('/phat-sinh-cong-no', [DebtController::class, 'storeGenerate'])->name('generate.store');
    });

    // 4. SỔ PHIẾU THU TIỀN (PHIEU_THU) — Mẫu 01-TT Giấy xác nhận chuyển tiền
    Route::prefix('phieu-thu')->name('receipts.')->group(function () {
        Route::get('/', [ReceiptController::class, 'index'])->name('index');
        Route::get('/{receipt}/in', [ReceiptController::class, 'print'])->name('print');
        Route::get('/{receipt}/chinh-sua', [ReceiptController::class, 'edit'])->name('edit');
        Route::put('/{receipt}/chinh-sua', [ReceiptController::class, 'update'])->name('update');
        Route::post('/{receipt}/huy', [ReceiptController::class, 'cancel'])->name('cancel');
    });

    // 5. THU DỊCH VỤ HSSV & ĐÀO TẠO (THU_DICH_VU) - Làm lại thẻ SV, Đồng phục, Bằng tốt nghiệp...
    Route::prefix('thu-dich-vu')->name('service-fees.')->group(function () {
        Route::get('/', [ServiceFeeController::class, 'index'])->name('index');
        Route::get('/lap-phieu', [ServiceFeeController::class, 'create'])->name('create');
        Route::get('/tim-sinh-vien', [ServiceFeeController::class, 'searchStudent'])->name('search-student');
        Route::post('/lap-phieu', [ServiceFeeController::class, 'store'])->name('store');
        Route::get('/{serviceFee}/in', [ServiceFeeController::class, 'print'])->name('print');
        Route::post('/{serviceFee}/huy', [ServiceFeeController::class, 'cancel'])->name('cancel');
    });

    // 6. ĐỐI SOÁT NGÂN HÀNG & IMPORT SAO KÊ VIETQR (DOI_SOAT_NGAN_HANG)
    Route::prefix('doi-soat-ngan-hang')->name('reconciliation.')->group(function () {
        Route::get('/', [BankReconciliationController::class, 'index'])->name('index');
        Route::post('/import-sao-ke', [BankReconciliationController::class, 'importStatement'])->name('import');
        Route::post('/{id}/khop-thu-cong', [BankReconciliationController::class, 'manualMatch'])->name('manual-match');
    });

    // 7. IMPORT THU TIỀN KHÓA CŨ (IMPORT_KHOA_CU) - Khóa K24, K25
    Route::prefix('import-khoa-cu')->name('historical-import.')->group(function () {
        Route::get('/', [HistoricalPaymentImportController::class, 'index'])->name('index');
        Route::get('/tai-file-mau', [HistoricalPaymentImportController::class, 'downloadTemplate'])->name('template');
        Route::post('/import', [HistoricalPaymentImportController::class, 'import'])->name('process');
    });

    // 8. KỲ KẾ TOÁN & KHÓA SỔ (KY_KE_TOAN)
    Route::prefix('ky-ke-toan')->name('periods.')->group(function () {
        Route::get('/', [AccountingPeriodController::class, 'index'])->name('index');
        Route::post('/', [AccountingPeriodController::class, 'store'])->name('store');
        Route::post('/{period}/khoa-mo', [AccountingPeriodController::class, 'toggleLock'])->name('toggle-lock');
    });

    // 9. BIỂU HỌC PHÍ & NGUỒN THU (BIEU_PHI)
    Route::prefix('bieu-phi')->name('catalogs.')->group(function () {
        Route::get('/', [FeeCatalogController::class, 'index'])->name('index');
        Route::post('/', [FeeCatalogController::class, 'store'])->name('store');
        Route::put('/{catalog}', [FeeCatalogController::class, 'update'])->name('update');
    });

    // 10. NHẮC NỢ & THÔNG BÁO HỌC PHÍ (NHAC_NO)
    Route::prefix('nhac-no')->name('notifications.')->group(function () {
        Route::get('/', [DebtNotificationController::class, 'index'])->name('index');
        Route::post('/gui-hang-loat', [DebtNotificationController::class, 'sendBatch'])->name('send-batch');
    });

    // 11. BÁO CÁO TÀI CHÍNH TỔNG HỢP & CHI TIẾT THEO KỲ (BAO_CAO_TAI_CHINH)
    Route::prefix('bao-cao')->name('reports.')->group(function () {
        Route::get('/', [FinancialReportController::class, 'index'])->name('index');
        Route::get('/ngay', [FinancialReportController::class, 'dailyReport'])->name('daily');
        Route::get('/ngay/in', [FinancialReportController::class, 'dailyReportPrint'])->name('daily.print');
        Route::get('/tuan', [FinancialReportController::class, 'weeklyReport'])->name('weekly');
        Route::get('/tuan/in', [FinancialReportController::class, 'weeklyReportPrint'])->name('weekly.print');
        Route::get('/thang', [FinancialReportController::class, 'monthlyReport'])->name('monthly');
        Route::get('/thang/in', [FinancialReportController::class, 'monthlyReportPrint'])->name('monthly.print');
        Route::get('/nam', [FinancialReportController::class, 'yearlyReport'])->name('yearly');
        Route::get('/nam/in', [FinancialReportController::class, 'yearlyReportPrint'])->name('yearly.print');
        Route::get('/hoc-ky', [FinancialReportController::class, 'semesterReport'])->name('semester');
        Route::get('/hoc-ky/export', [FinancialReportController::class, 'semesterReportExport'])->name('semester.export');
    });

});
