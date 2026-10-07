<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DisciplineRecord extends Model
{
    use HasFactory;

    protected $table = 'discipline_records';

    protected $fillable = [
        'student_id', 'type', 'decision_number', 'decision_date',
        'effective_from', 'effective_to', 'reason', 'content',
        'status', 'created_by', 'approved_by',
    ];

    protected $casts = [
        'decision_date'  => 'date',
        'effective_from' => 'date',
        'effective_to'   => 'date',
    ];

    // ── Hằng số loại kỷ luật ──
    const TYPE_CANH_BAO   = 'canh_bao';     // Cảnh báo học vụ
    const TYPE_KHIEN_TRACH = 'khien_trach'; // Khiển trách
    const TYPE_CANH_CAO   = 'canh_cao';     // Cảnh cáo
    const TYPE_DINH_CHI   = 'dinh_chi';     // Đình chỉ học tập
    const TYPE_XOA_TEN    = 'xoa_ten';      // Xóa tên

    const TYPES = [
        self::TYPE_CANH_BAO    => 'Cảnh báo học vụ',
        self::TYPE_KHIEN_TRACH => 'Khiển trách',
        self::TYPE_CANH_CAO    => 'Cảnh cáo',
        self::TYPE_DINH_CHI    => 'Đình chỉ học tập',
        self::TYPE_XOA_TEN     => 'Xóa tên',
    ];

    const STATUS_HIEU_LUC     = 'hieu_luc';
    const STATUS_HET_HIEU_LUC = 'het_hieu_luc';
    const STATUS_HUY          = 'huy';

    // ── Relations ──
    public function student()    { return $this->belongsTo(Student::class); }
    public function creator()    { return $this->belongsTo(User::class, 'created_by'); }
    public function approver()   { return $this->belongsTo(User::class, 'approved_by'); }

    // ── Accessors ──
    public function getTypeLabelAttribute(): string
    {
        return self::TYPES[$this->type] ?? $this->type;
    }

    public function getTypeBadgeColorAttribute(): string
    {
        return match ($this->type) {
            self::TYPE_CANH_BAO    => 'bg-warning-subtle text-dark border border-warning-subtle',
            self::TYPE_KHIEN_TRACH => 'bg-orange-subtle text-dark border border-warning',
            self::TYPE_CANH_CAO    => 'bg-danger-subtle text-danger border border-danger-subtle',
            self::TYPE_DINH_CHI    => 'bg-danger text-white border border-danger',
            self::TYPE_XOA_TEN     => 'bg-dark text-white border border-dark',
            default                => 'bg-secondary-subtle text-secondary',
        };
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            self::STATUS_HIEU_LUC     => 'Hiệu lực',
            self::STATUS_HET_HIEU_LUC => 'Hết hiệu lực',
            self::STATUS_HUY          => 'Đã hủy',
            default                   => $this->status,
        };
    }

    public function getIsActiveAttribute(): bool
    {
        return $this->status === self::STATUS_HIEU_LUC;
    }
}
