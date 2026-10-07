<?php

namespace App\Http\Controllers;

use App\Services\GoogleDriveService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class GoogleDriveAuthController extends Controller
{
    protected GoogleDriveService $driveService;

    public function __construct(GoogleDriveService $driveService)
    {
        $this->driveService = $driveService;
    }

    /**
     * Bắt đầu luồng kết nối Google Drive qua OAuth 2.0
     */
    public function connect()
    {
        try {
            $authUrl = $this->driveService->createAuthUrl();
            return redirect()->away($authUrl);
        } catch (\Throwable $e) {
            return redirect()->route('google-drive.status')->with('error', 'Lỗi khởi tạo xác thực Google: ' . $e->getMessage());
        }
    }

    /**
     * Xử lý callback sau khi người dùng cấp quyền trên Google
     */
    public function callback(Request $request)
    {
        if ($request->has('error')) {
            return redirect()->route('google-drive.status')->with('error', 'Người dùng đã từ chối cấp quyền hoặc có lỗi: ' . $request->get('error'));
        }

        $code = $request->get('code');
        if (empty($code)) {
            return redirect()->route('google-drive.status')->with('error', 'Không nhận được authorization code từ Google.');
        }

        try {
            $this->driveService->handleOAuthCallback($code);
            return redirect()->route('google-drive.status')->with('success', 'Kết nối tài khoản Google Drive (dulieu.yhn@gmail.com) thành công! Giờ đây các bản scan hồ sơ có thể tải trực tiếp lên Google Drive.');
        } catch (\Throwable $e) {
            Log::error('Lỗi OAuth Callback Google Drive: ' . $e->getMessage());
            return redirect()->route('google-drive.status')->with('error', 'Lỗi lưu thông tin xác thực Google: ' . $e->getMessage());
        }
    }

    /**
     * Trang trạng thái kết nối Google Drive
     */
    public function status()
    {
        $isConfigured = $this->driveService->isConfigured();
        $isOAuthConnected = $this->driveService->isOAuthConnected();
        $rootFolderId = $this->driveService->getRootFolderId();

        $accountInfo = null;
        $rootFolderName = null;
        $error = null;

        if ($isConfigured) {
            try {
                $drive = $this->driveService->getDrive();
                $about = $drive->about->get(['fields' => 'user, storageQuota']);
                $accountInfo = [
                    'email'        => $about->user->emailAddress ?? 'N/A',
                    'name'         => $about->user->displayName ?? 'N/A',
                    'usage_gb'     => round(($about->storageQuota->usage ?? 0) / (1024 * 1024 * 1024), 2),
                    'limit_gb'     => round(($about->storageQuota->limit ?? 0) / (1024 * 1024 * 1024), 2),
                ];

                if ($rootFolderId) {
                    $rootFile = $drive->files->get($rootFolderId, ['fields' => 'id, name, webViewLink']);
                    $rootFolderName = $rootFile->name;
                }
            } catch (\Throwable $e) {
                $error = $e->getMessage();
            }
        }

        return view('google_drive.status', compact(
            'isConfigured',
            'isOAuthConnected',
            'rootFolderId',
            'accountInfo',
            'rootFolderName',
            'error'
        ));
    }
}
