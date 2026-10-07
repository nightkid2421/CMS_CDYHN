<?php

namespace App\Services;

use App\Models\Staff;
use App\Models\Student;
use Google\Client as GoogleClient;
use Google\Service\Drive as GoogleDrive;
use Google\Service\Drive\DriveFile;
use Google\Service\Drive\Permission;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Log;

class GoogleDriveService
{
    protected ?GoogleClient $client = null;
    protected ?GoogleDrive $driveService = null;

    /**
     * Lấy đường dẫn file OAuth token
     */
    public function getOAuthTokenPath(): string
    {
        $path = config('services.google_drive.oauth_token_path', env('GOOGLE_DRIVE_OAUTH_TOKEN_PATH', 'storage/app/google-oauth-token.json'));
        if (str_starts_with($path, '/') || (strlen($path) > 1 && $path[1] === ':')) {
            return $path;
        }
        return base_path($path);
    }

    /**
     * Kiểm tra xem đã kết nối OAuth hay chưa
     */
    public function isOAuthConnected(): bool
    {
        $path = $this->getOAuthTokenPath();
        return file_exists($path) && filesize($path) > 0;
    }

    /**
     * Kiểm tra xem cấu hình Google Drive có sẵn sàng không
     */
    public function isConfigured(): bool
    {
        $enabled = config('services.google_drive.enabled', env('GOOGLE_DRIVE_ENABLED', false));
        if (!$enabled) {
            return false;
        }

        // Đã có OAuth token hoặc có file Service Account
        return $this->isOAuthConnected() || file_exists($this->getCredentialsPath());
    }

    /**
     * Lấy đường dẫn file credentials JSON (Service Account)
     */
    public function getCredentialsPath(): string
    {
        $path = config('services.google_drive.credentials_path', env('GOOGLE_DRIVE_CREDENTIALS_PATH', 'storage/app/google-credentials.json'));
        if (str_starts_with($path, '/') || (strlen($path) > 1 && $path[1] === ':')) {
            return $path;
        }
        return base_path($path);
    }

    /**
     * Lấy Root Folder ID được chia sẻ trên Drive trường
     */
    public function getRootFolderId(): ?string
    {
        return config('services.google_drive.root_folder_id', env('GOOGLE_DRIVE_ROOT_FOLDER_ID'));
    }

    /**
     * Tạo URL xác thực OAuth 2.0
     */
    public function createAuthUrl(): string
    {
        $client = new GoogleClient();
        $clientId = config('services.google_drive.client_id', env('GOOGLE_DRIVE_CLIENT_ID'));
        $clientSecret = config('services.google_drive.client_secret', env('GOOGLE_DRIVE_CLIENT_SECRET'));
        $redirectUri = config('services.google_drive.redirect_uri', env('APP_URL', 'http://127.0.0.1:8000') . '/google-drive/callback');

        if (empty($clientId) || empty($clientSecret)) {
            // Thử đọc từ google-client-secret.json nếu có
            $oauthSecretPath = base_path('storage/app/google-oauth-client.json');
            if (file_exists($oauthSecretPath)) {
                $client->setAuthConfig($oauthSecretPath);
            } else {
                throw new \Exception('Chưa cấu hình GOOGLE_DRIVE_CLIENT_ID và GOOGLE_DRIVE_CLIENT_SECRET.');
            }
        } else {
            $client->setClientId($clientId);
            $client->setClientSecret($clientSecret);
        }

        $client->setRedirectUri($redirectUri);
        $client->addScope(GoogleDrive::DRIVE);
        $client->setAccessType('offline');
        $client->setPrompt('consent');
        $client->setApplicationName('CMS Cao Dang Y Ha Noi');

        return $client->createAuthUrl();
    }

    /**
     * Xử lý mã code callback từ Google OAuth
     */
    public function handleOAuthCallback(string $code): array
    {
        $client = new GoogleClient();
        $clientId = config('services.google_drive.client_id', env('GOOGLE_DRIVE_CLIENT_ID'));
        $clientSecret = config('services.google_drive.client_secret', env('GOOGLE_DRIVE_CLIENT_SECRET'));
        $redirectUri = config('services.google_drive.redirect_uri', env('APP_URL', 'http://127.0.0.1:8000') . '/google-drive/callback');

        if (empty($clientId) || empty($clientSecret)) {
            $oauthSecretPath = base_path('storage/app/google-oauth-client.json');
            if (file_exists($oauthSecretPath)) {
                $client->setAuthConfig($oauthSecretPath);
            } else {
                throw new \Exception('Thiếu OAuth Client ID / Secret.');
            }
        } else {
            $client->setClientId($clientId);
            $client->setClientSecret($clientSecret);
        }

        $client->setRedirectUri($redirectUri);
        $token = $client->fetchAccessTokenWithAuthCode($code);

        if (isset($token['error'])) {
            throw new \Exception('Lỗi xác thực Google OAuth: ' . ($token['error_description'] ?? $token['error']));
        }

        // Lưu token vào storage/app/google-oauth-token.json
        $tokenPath = $this->getOAuthTokenPath();
        file_put_contents($tokenPath, json_encode($token, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

        return $token;
    }

    /**
     * Khởi tạo Google Client (ưu tiên OAuth 2.0 của dulieu.yhn@gmail.com, fallback về Service Account)
     */
    public function getClient(): GoogleClient
    {
        if ($this->client !== null) {
            return $this->client;
        }

        $client = new GoogleClient();
        $client->setApplicationName('CMS Cao Dang Y Ha Noi');
        $client->addScope(GoogleDrive::DRIVE);

        // 1. Ưu tiên sử dụng OAuth 2.0 User Token (chính chủ dulieu.yhn@gmail.com, không bị giới hạn quota upload)
        $oauthTokenPath = $this->getOAuthTokenPath();
        if (file_exists($oauthTokenPath)) {
            $tokenData = json_decode(file_get_contents($oauthTokenPath), true);
            if (!empty($tokenData)) {
                $clientId = config('services.google_drive.client_id', env('GOOGLE_DRIVE_CLIENT_ID'));
                $clientSecret = config('services.google_drive.client_secret', env('GOOGLE_DRIVE_CLIENT_SECRET'));
                
                $oauthSecretPath = base_path('storage/app/google-oauth-client.json');
                if (file_exists($oauthSecretPath)) {
                    $client->setAuthConfig($oauthSecretPath);
                } elseif (!empty($clientId) && !empty($clientSecret)) {
                    $client->setClientId($clientId);
                    $client->setClientSecret($clientSecret);
                }

                $client->setAccessToken($tokenData);

                // Tự động gia hạn nếu token hết hạn (1 tiếng)
                if ($client->isAccessTokenExpired()) {
                    $refreshToken = $client->getRefreshToken() ?? ($tokenData['refresh_token'] ?? null);
                    if ($refreshToken) {
                        $newToken = $client->fetchAccessTokenWithRefreshToken($refreshToken);
                        if (!isset($newToken['error'])) {
                            $tokenData = array_merge($tokenData, $newToken);
                            file_put_contents($oauthTokenPath, json_encode($tokenData, JSON_PRETTY_PRINT));
                        }
                    }
                }

                $this->client = $client;
                return $this->client;
            }
        }

        // 2. Fallback về Service Account
        $credentialsPath = $this->getCredentialsPath();
        if (file_exists($credentialsPath)) {
            $client->setAuthConfig($credentialsPath);
            $this->client = $client;
            return $this->client;
        }

        throw new \Exception('Chưa cấu hình tài khoản Google Drive (thiếu OAuth Token và Service Account).');
    }

    /**
     * Lấy Drive Service
     */
    public function getDrive(): GoogleDrive
    {
        if ($this->driveService !== null) {
            return $this->driveService;
        }

        $this->driveService = new GoogleDrive($this->getClient());
        return $this->driveService;
    }

    /**
     * Tìm hoặc tạo thư mục theo tên trong thư mục cha
     */
    public function findOrCreateFolder(string $folderName, ?string $parentFolderId = null): string
    {
        $drive = $this->getDrive();
        $parentFolderId = $parentFolderId ?: $this->getRootFolderId();

        // Xây dựng câu truy vấn tìm kiếm
        $query = "mimeType = 'application/vnd.google-apps.folder' and name = '" . addslashes($folderName) . "' and trashed = false";
        if ($parentFolderId) {
            $query .= " and '{$parentFolderId}' in parents";
        }

        $response = $drive->files->listFiles([
            'q'         => $query,
            'spaces'    => 'drive',
            'fields'    => 'files(id, name)',
            'pageSize'  => 1,
            'supportsAllDrives' => true,
            'includeItemsFromAllDrives' => true,
        ]);

        if (count($response->files) > 0) {
            return $response->files[0]->id;
        }

        // Nếu chưa có, tạo thư mục mới
        $folderMetadata = new DriveFile([
            'name'     => $folderName,
            'mimeType' => 'application/vnd.google-apps.folder',
        ]);

        if ($parentFolderId) {
            $folderMetadata->setParents([$parentFolderId]);
        }

        $folder = $drive->files->create($folderMetadata, [
            'fields'            => 'id, name, webViewLink',
            'supportsAllDrives' => true,
        ]);

        return $folder->id;
    }

    /**
     * Lấy hoặc tạo thư mục nhóm: GIANG_VIEN hoặc SINH_VIEN
     */
    public function getCategoryFolderId(string $category): string
    {
        $categoryName = match (strtoupper($category)) {
            'STAFF', 'GIANG_VIEN'   => 'GIANG_VIEN',
            'STUDENT', 'SINH_VIEN' => 'SINH_VIEN',
            default                => strtoupper($category),
        };

        return $this->findOrCreateFolder($categoryName, $this->getRootFolderId());
    }

    /**
     * Đảm bảo đối tượng (Staff hoặc Student) có thư mục riêng trên Drive
     *
     * Định dạng tên thư mục: "[Mã] Họ và Tên"
     * Ví dụ: "[GV001] Nguyễn Văn A", "[SV2024001] Lê Văn C"
     *
     * @param Staff|Student $person
     * @return array ['folder_id' => '...', 'folder_url' => '...']
     */
    public function ensurePersonFolder($person): array
    {
        // Nếu đã có lưu folder_id trong DB, trả về luôn
        if (!empty($person->google_drive_folder_id) && !empty($person->google_drive_folder_url)) {
            return [
                'folder_id'  => $person->google_drive_folder_id,
                'folder_url' => $person->google_drive_folder_url,
            ];
        }

        if (!$this->isConfigured()) {
            throw new \Exception('Cấu hình Google Drive chưa được kích hoạt hoặc thiếu file chứng thực credentials.');
        }

        $isStaff = $person instanceof Staff;
        $category = $isStaff ? 'GIANG_VIEN' : 'SINH_VIEN';
        $categoryFolderId = $this->getCategoryFolderId($category);

        $code = $isStaff ? ($person->staff_code ?? 'GV' . $person->id) : ($person->student_code ?? 'SV' . $person->id);
        $name = trim($person->full_name ?? 'KhongTen');
        $folderName = "[{$code}] {$name}";

        // Tạo thư mục cá nhân
        $folderId = $this->findOrCreateFolder($folderName, $categoryFolderId);
        $folderUrl = "https://drive.google.com/drive/folders/{$folderId}";

        // Tự động phân quyền xem công khai qua link (nếu cần xem nhanh)
        try {
            $permission = new Permission([
                'type' => 'anyone',
                'role' => 'reader',
            ]);
            $this->getDrive()->permissions->create($folderId, $permission, [
                'supportsAllDrives' => true,
            ]);
        } catch (\Throwable $e) {
            Log::warning("Không thể set public reader cho thư mục {$folderName}: " . $e->getMessage());
        }

        // Lưu vào DB
        $person->google_drive_folder_id = $folderId;
        $person->google_drive_folder_url = $folderUrl;
        $person->saveQuietly();

        return [
            'folder_id'  => $folderId,
            'folder_url' => $folderUrl,
        ];
    }

    /**
     * Upload file mềm / bản scan lên thư mục cá nhân trên Google Drive
     *
     * @param UploadedFile $file
     * @param string $folderId
     * @param string|null $customFilename
     * @return array
     */
    public function uploadFile(UploadedFile $file, string $folderId, ?string $customFilename = null): array
    {
        if (!$this->isConfigured()) {
            throw new \Exception('Cấu hình Google Drive chưa được bật hoặc thiếu file credentials.');
        }

        $drive = $this->getDrive();
        $fileName = $customFilename ?: $file->getClientOriginalName();
        $mimeType = $file->getMimeType();

        $fileMetadata = new DriveFile([
            'name'     => $fileName,
            'parents'  => [$folderId],
            'mimeType' => $mimeType,
        ]);

        $content = file_get_contents($file->getRealPath());

        $uploadedFile = $drive->files->create($fileMetadata, [
            'data'              => $content,
            'mimeType'          => $mimeType,
            'uploadType'        => 'multipart',
            'fields'            => 'id, name, webViewLink, webContentLink, size, mimeType',
            'supportsAllDrives' => true,
        ]);

        // Cấp quyền xem cho file (anyone with link can read)
        try {
            $permission = new Permission([
                'type' => 'anyone',
                'role' => 'reader',
            ]);
            $drive->permissions->create($uploadedFile->id, $permission, [
                'supportsAllDrives' => true,
            ]);
        } catch (\Throwable $e) {
            Log::warning("Không thể set public reader cho file {$fileName}: " . $e->getMessage());
        }

        return [
            'file_id'          => $uploadedFile->id,
            'name'             => $uploadedFile->name,
            'web_view_link'    => $uploadedFile->webViewLink,
            'web_content_link' => $uploadedFile->webContentLink,
            'size'             => (int) ($uploadedFile->size ?: $file->getSize()),
            'mime_type'        => $uploadedFile->mimeType ?: $mimeType,
        ];
    }

    /**
     * Xóa file trên Google Drive
     */
    public function deleteFile(string $fileId): bool
    {
        if (!$this->isConfigured()) {
            return false;
        }

        try {
            $this->getDrive()->files->delete($fileId, [
                'supportsAllDrives' => true,
            ]);
            return true;
        } catch (\Throwable $e) {
            Log::error("Lỗi xóa file Google Drive {$fileId}: " . $e->getMessage());
            return false;
        }
    }
}
