<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StaffDocument extends Model
{
    protected $fillable = [
        'staff_id', 'document_type', 'name', 'issuer', 'issue_date',
        'expiry_date', 'document_number', 'attachment_id', 'status', 'created_by',
    ];

    protected $casts = [
        'issue_date'  => 'date',
        'expiry_date' => 'date',
    ];

    public function staff() { return $this->belongsTo(Staff::class); }
    public function attachment() { return $this->belongsTo(Attachment::class); }
    public function creator() { return $this->belongsTo(User::class, 'created_by'); }

    public function getTypeLabelAttribute(): string
    {
        return match ($this->document_type) {
            'bang_cap'   => 'Bằng cấp',
            'chung_chi'  => 'Chứng chỉ',
            'hanh_nghe'  => 'Chứng chỉ hành nghề',
            default      => $this->document_type,
        };
    }

    public function isExpiringSoon(int $days = 30): bool
    {
        return $this->expiry_date
            && $this->expiry_date->isBetween(now(), now()->addDays($days));
    }

    public function isExpired(): bool
    {
        return $this->expiry_date && $this->expiry_date->isPast();
    }
}
