<?php

namespace App\Services;

use App\Models\Attachment;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class FileUploadService
{
    /**
     * Định dạng file cho phép (theo CORE-11)
     */
    protected array $allowedMimes = [
        'image/jpeg', 'image/png', 'image/gif', 'image/webp',
        'application/pdf',
        'application/vnd.ms-excel',
        'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        'application/msword',
        'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
        'text/csv', 'text/plain',
    ];

    /**
     * Dung lượng tối đa (10MB)
     */
    protected int $maxSize = 10 * 1024 * 1024;

    /**
     * Upload file và tạo record Attachment
     *
     * @param UploadedFile $file File được upload
     * @param string $directory Thư mục lưu (VD: 'staff', 'students', 'documents')
     * @param array $extra Dữ liệu bổ sung cho Attachment
     * @return Attachment
     * @throws \Exception
     */
    public function upload(UploadedFile $file, string $directory = 'attachments', array $extra = []): Attachment
    {
        // Validate mime type
        if (!in_array($file->getMimeType(), $this->allowedMimes)) {
            throw new \Exception(
                'Định dạng file không được phép. Chỉ chấp nhận: ảnh (jpg, png, gif, webp), PDF, Excel, Word, CSV.'
            );
        }

        // Validate size
        if ($file->getSize() > $this->maxSize) {
            throw new \Exception(
                'File quá lớn. Dung lượng tối đa cho phép: ' . ($this->maxSize / 1024 / 1024) . 'MB.'
            );
        }

        // Tạo tên file an toàn (không thể thực thi)
        $extension = $file->getClientOriginalExtension();
        $safeName = Str::random(32) . '.' . strtolower($extension);

        // Lưu file ngoài public root (bảo mật - CORE-11)
        $path = $file->storeAs(
            $directory . '/' . date('Y/m'),
            $safeName,
            'local' // Lưu trong storage/app/ (ngoài public)
        );

        // Tạo record attachment
        return Attachment::create(array_merge([
            'original_name' => $file->getClientOriginalName(),
            'stored_path'   => $path,
            'disk'          => 'local',
            'mime_type'     => $file->getMimeType(),
            'size'          => $file->getSize(),
            'uploaded_by'   => auth()->id(),
        ], $extra));
    }

    /**
     * Upload nhiều file
     *
     * @param array $files Mảng UploadedFile
     * @param string $directory
     * @param array $extra
     * @return array Mảng Attachment IDs
     */
    public function uploadMultiple(array $files, string $directory = 'attachments', array $extra = []): array
    {
        $ids = [];
        foreach ($files as $file) {
            if ($file instanceof UploadedFile && $file->isValid()) {
                $attachment = $this->upload($file, $directory, $extra);
                $ids[] = $attachment->id;
            }
        }
        return $ids;
    }

    /**
     * Xóa file vật lý + record
     */
    public function delete(Attachment $attachment): bool
    {
        Storage::disk($attachment->disk)->delete($attachment->stored_path);
        return $attachment->forceDelete();
    }

    /**
     * Lấy đường dẫn thật của file để download
     */
    public function getFilePath(Attachment $attachment): string
    {
        return Storage::disk($attachment->disk)->path($attachment->stored_path);
    }

    /**
     * Kiểm tra file có tồn tại trên disk không
     */
    public function exists(Attachment $attachment): bool
    {
        return Storage::disk($attachment->disk)->exists($attachment->stored_path);
    }
}
