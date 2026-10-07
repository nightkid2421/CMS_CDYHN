<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Reward extends Model
{
    use HasFactory;

    protected $table = 'rewards';

    protected $fillable = [
        'student_id', 'type', 'decision_number', 'decision_date',
        'academic_year', 'semester', 'amount', 'content', 'created_by',
    ];

    protected $casts = [
        'decision_date' => 'date',
        'amount'        => 'decimal:2',
    ];

    const TYPE_HOC_BONG       = 'hoc_bong_khuyen_hoc';
    const TYPE_THANH_TICH     = 'thanh_tich_xuat_sac';
    const TYPE_CHIEN_SI       = 'chien_si_thi_dua';
    const TYPE_BANG_KHEN      = 'bang_khen';
    const TYPE_GIAY_KHEN      = 'giay_khen';

    const TYPES = [
        self::TYPE_HOC_BONG   => 'Học bổng khuyến học',
        self::TYPE_THANH_TICH => 'Thành tích xuất sắc',
        self::TYPE_CHIEN_SI   => 'Chiến sĩ thi đua',
        self::TYPE_BANG_KHEN  => 'Bằng khen',
        self::TYPE_GIAY_KHEN  => 'Giấy khen',
    ];

    // ── Relations ──
    public function student() { return $this->belongsTo(Student::class); }
    public function creator() { return $this->belongsTo(User::class, 'created_by'); }

    // ── Accessors ──
    public function getTypeLabelAttribute(): string
    {
        return self::TYPES[$this->type] ?? $this->type;
    }

    public function getTypeBadgeColorAttribute(): string
    {
        return match ($this->type) {
            self::TYPE_HOC_BONG   => 'bg-success-subtle text-success border border-success-subtle',
            self::TYPE_THANH_TICH => 'bg-primary-subtle text-primary border border-primary-subtle',
            self::TYPE_CHIEN_SI   => 'bg-info-subtle text-info border border-info-subtle',
            self::TYPE_BANG_KHEN  => 'bg-warning-subtle text-dark border border-warning-subtle',
            self::TYPE_GIAY_KHEN  => 'bg-secondary-subtle text-secondary border border-secondary-subtle',
            default               => 'bg-light text-dark',
        };
    }
}
