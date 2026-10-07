<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;

class Attachment extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'attachable_type', 'attachable_id', 'category',
        'original_name', 'stored_path', 'disk', 'mime_type',
        'size', 'version', 'description', 'uploaded_by',
        'drive_file_id', 'drive_view_url', 'drive_download_url',
    ];

    protected $casts = [
        'size' => 'integer',
        'version' => 'integer',
    ];

    // ========== RELATIONSHIPS ==========

    /** Đối tượng sở hữu (polymorphic) */
    public function attachable()
    {
        return $this->morphTo();
    }

    /** Người upload */
    public function uploader()
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }

    // ========== HELPERS ==========

    public function isGoogleDrive(): bool
    {
        return $this->disk === 'google_drive' || !empty($this->drive_file_id);
    }

    /** Lấy URL xem online */
    public function getViewUrl(): ?string
    {
        return $this->drive_view_url;
    }

    /** Lấy URL tải file */
    public function getDownloadUrl(): string
    {
        return route('attachments.download', $this);
    }

    /** Dung lượng dễ đọc */
    public function getHumanSizeAttribute(): string
    {
        $bytes = $this->size;
        if ($bytes < 1024) return $bytes . ' B';
        if ($bytes < 1048576) return round($bytes / 1024, 1) . ' KB';
        return round($bytes / 1048576, 1) . ' MB';
    }

    /** Kiểm tra file có phải ảnh không */
    public function isImage(): bool
    {
        return str_starts_with($this->mime_type ?? '', 'image/');
    }

    /** Kiểm tra file có phải PDF không */
    public function isPdf(): bool
    {
        return $this->mime_type === 'application/pdf';
    }

    /** Lấy icon theo loại file */
    public function getIconAttribute(): string
    {
        if ($this->isImage()) return 'fa-file-image';
        if ($this->isPdf()) return 'fa-file-pdf';
        if (str_contains($this->mime_type ?? '', 'spreadsheet') || str_contains($this->mime_type ?? '', 'excel')) return 'fa-file-excel';
        if (str_contains($this->mime_type ?? '', 'word') || str_contains($this->mime_type ?? '', 'document')) return 'fa-file-word';
        return 'fa-file';
    }

    /** Xóa file vật lý khi xóa record */
    protected static function booted(): void
    {
        static::forceDeleting(function (Attachment $attachment) {
            Storage::disk($attachment->disk)->delete($attachment->stored_path);
        });
    }
}
