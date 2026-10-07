<?php

// ============================================================
// ROUTES — Web Routes — CMS CDYHN
// ============================================================

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\PasswordController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\AuditLogController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\AcademicYearController;
use App\Http\Controllers\Admin\CatalogController;
use App\Http\Controllers\AttachmentController;
use Illuminate\Support\Facades\Route;

// ============================================================
// GUEST ROUTES (Chưa đăng nhập)
// ============================================================
Route::middleware('guest')->group(function () {
    Route::get('/', fn () => redirect()->route('login'));
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->middleware('throttle:login');
});

// ============================================================
// AUTHENTICATED ROUTES
// ============================================================
Route::middleware(['auth'])->group(function () {

    // Đăng xuất
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

    // Đổi mật khẩu bắt buộc lần đầu (không bị redirect bởi force.password)
    Route::get('/doi-mat-khau', [PasswordController::class, 'showChangeForm'])->name('password.change');
    Route::post('/doi-mat-khau', [PasswordController::class, 'changePassword'])->name('password.update');

    // ============================================================
    // ROUTES CẦN ĐÃ ĐỔI MẬT KHẨU
    // ============================================================
    Route::middleware(['force.password'])->group(function () {

        // Dashboard
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        // ============================================================
        // NOTIFICATIONS
        // ============================================================
        Route::prefix('thong-bao')->name('notifications.')->group(function () {
            Route::get('/', [NotificationController::class, 'index'])->name('index');
            Route::get('/api/recent', [NotificationController::class, 'recent'])->name('api.recent');
            Route::get('/api/count', [NotificationController::class, 'unreadCount'])->name('api.count');
            Route::post('/api/{notification}/read', [NotificationController::class, 'markAsRead'])->name('api.read');
            Route::post('/api/read-all', [NotificationController::class, 'markAllAsRead'])->name('api.read-all');
        });

        // ============================================================
        // ATTACHMENTS — Tệp đính kèm (CORE-11)
        // ============================================================
        Route::post('attachments/upload', [AttachmentController::class, 'upload'])->name('attachments.upload');
        Route::get('attachments/{attachment}/download', [AttachmentController::class, 'download'])->name('attachments.download');
        Route::get('attachments/drive-folder/{type}/{id}', [AttachmentController::class, 'openDriveFolder'])->name('attachments.drive-folder');
        Route::delete('attachments/{attachment}', [AttachmentController::class, 'destroy'])->name('attachments.destroy');

        // ============================================================
        // GOOGLE DRIVE AUTH & STATUS
        // ============================================================
        Route::get('google-drive/connect', [\App\Http\Controllers\GoogleDriveAuthController::class, 'connect'])->name('google-drive.connect');
        Route::get('google-drive/status', [\App\Http\Controllers\GoogleDriveAuthController::class, 'status'])->name('google-drive.status');

        // ============================================================
        // ADMIN ROUTES (Super Admin)
        // ============================================================
        Route::prefix('admin')->name('admin.')->middleware('role:super_admin')->group(function () {

            // Quản lý tài khoản (CORE-04)
            Route::resource('tai-khoan', UserController::class)->names('users')->parameters(['tai-khoan' => 'user']);
            Route::post('tai-khoan/{user}/toggle-status', [UserController::class, 'toggleStatus'])->name('users.toggle-status');
            Route::post('tai-khoan/{user}/reset-password', [UserController::class, 'resetPassword'])->name('users.reset-password');
            Route::get('tai-khoan/{user}/modules', [UserController::class, 'modules'])->name('users.modules');
            Route::put('tai-khoan/{user}/modules', [UserController::class, 'updateModules'])->name('users.modules.update');

            // Quản lý vai trò & quyền (CORE-05)
            Route::resource('vai-tro', RoleController::class)->names('roles')->parameters(['vai-tro' => 'role'])->except(['show']);

            // Danh mục dùng chung (CORE-07)
            Route::resource('danh-muc', CatalogController::class)
                ->names('catalogs')
                ->parameters(['danh-muc' => 'catalog']);

            // Nhật ký hoạt động (CORE-08)
            Route::get('nhat-ky', [AuditLogController::class, 'index'])->name('audit-logs.index');
            Route::get('nhat-ky/{auditLog}', [AuditLogController::class, 'show'])->name('audit-logs.show');
            Route::get('nhat-ky-export', [AuditLogController::class, 'export'])->name('audit-logs.export');

            // Cấu hình hệ thống (CORE-15)
            Route::get('cau-hinh', [SettingController::class, 'index'])->name('settings.index');
            Route::put('cau-hinh', [SettingController::class, 'update'])->name('settings.update');

            // Năm học / Học kỳ (CORE-19)
            Route::resource('nam-hoc', AcademicYearController::class)
                ->parameters(['nam-hoc' => 'academicYear'])
                ->names('academic-years');
            Route::post('nam-hoc/{academicYear}/set-current', [AcademicYearController::class, 'setCurrent'])->name('academic-years.set-current');
        });

        // ============================================================
        // MODULE TCHC-HSSV ROUTES
        // ============================================================
        require __DIR__ . '/tchc-hssv.php';

        // ============================================================
        // MODULE ĐÀO TẠO ROUTES
        // ============================================================
        require __DIR__ . '/dao-tao.php';

        // ============================================================
        // MODULE TUYỂN SINH ROUTES
        // ============================================================
        require __DIR__ . '/tuyen-sinh.php';

        // ============================================================
        // MODULE KẾ TOÁN - TÀI CHÍNH ROUTES (KT_TC)
        // ============================================================
        require __DIR__ . '/ke-toan.php';
    });
});

// ============================================================
// PUBLIC ROUTES — Tra cứu xác thực Giấy báo trúng tuyển qua mã QR
// ============================================================
Route::get('/tra-cuu-giay-bao/{token}', [App\Http\Controllers\TuyenSinh\PublicVerifyController::class, 'verify'])->name('tuyen-sinh.verify');

// GOOGLE DRIVE OAUTH CALLBACK
Route::get('google-drive/callback', [\App\Http\Controllers\GoogleDriveAuthController::class, 'callback'])->name('google-drive.callback');
