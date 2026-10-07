<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AdmissionInteraction extends Model
{
    use HasFactory;

    protected $table = 'admission_interactions';

    protected $fillable = [
        'candidate_id',
        'user_id',
        'interaction_type',
        'call_status',
        'content',
        'next_followup_at',
    ];

    protected $casts = [
        'next_followup_at' => 'datetime',
    ];

    public function candidate()
    {
        return $this->belongsTo(AdmissionCandidate::class, 'candidate_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function getTypeBadgeAttribute(): string
    {
        return match ($this->interaction_type) {
            'call' => '<span class="badge badge-primary"><i class="fa-solid fa-phone me-1"></i>Cuộc gọi</span>',
            'sms' => '<span class="badge badge-info"><i class="fa-solid fa-sms me-1"></i>SMS</span>',
            'zalo' => '<span class="badge badge-info" style="background:#0068ff;"><i class="fa-brands fa-whatsapp me-1"></i>Zalo</span>',
            're_registered' => '<span class="badge badge-warning"><i class="fa-solid fa-bell me-1"></i>Đăng ký lại</span>',
            'meeting' => '<span class="badge badge-success"><i class="fa-solid fa-handshake me-1"></i>Gặp mặt</span>',
            default => '<span class="badge badge-secondary"><i class="fa-solid fa-note-sticky me-1"></i>Ghi chú</span>',
        };
    }
}
