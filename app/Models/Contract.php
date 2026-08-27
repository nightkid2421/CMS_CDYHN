<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Contract extends Model
{
    protected $fillable = [
        'staff_id', 'contract_type', 'contract_number', 'start_date',
        'end_date', 'status', 'attachment_id', 'note', 'created_by',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date'   => 'date',
    ];

    public function staff() { return $this->belongsTo(Staff::class); }
    public function attachment() { return $this->belongsTo(Attachment::class); }
    public function creator() { return $this->belongsTo(User::class, 'created_by'); }

    public function scopeActive($query) { return $query->where('status', 'active'); }

    public function getTypeLabelAttribute(): string
    {
        return match ($this->contract_type) {
            'thu_viec'        => 'Thử việc',
            'co_thoi_han'     => 'Có thời hạn',
            'khong_thoi_han'  => 'Không thời hạn',
            default           => $this->contract_type,
        };
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'active'     => 'Hiện hành',
            'expired'    => 'Hết hạn',
            'terminated' => 'Chấm dứt',
            'renewed'    => 'Đã gia hạn',
            default      => $this->status,
        };
    }

    /** Kiểm tra sắp hết hạn (30 ngày) */
    public function isExpiringSoon(int $days = 30): bool
    {
        return $this->end_date
            && $this->end_date->isBetween(now(), now()->addDays($days));
    }
}
