<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RetakeFee extends Model
{
    use HasFactory;

    protected $table = 'retake_fees';

    protected $fillable = [
        'receipt_number',
        'student_id',
        'class_id',
        'batch_id',
        'subject_id',
        'type',
        'subject_name',
        'subject_code',
        'credits',
        'unit_price',
        'total_amount',
        'paid_amount',
        'payment_method',
        'payment_date',
        'status',
        'academic_year',
        'semester_number',
        'session_name',
        'note',
        'collector_id',
        'source',
    ];

    protected $casts = [
        'unit_price' => 'decimal:2',
        'total_amount' => 'decimal:2',
        'paid_amount' => 'decimal:2',
        'payment_date' => 'datetime',
        'credits' => 'integer',
        'semester_number' => 'integer',
    ];

    // Nguồn tạo phiếu
    const SOURCE_MANUAL   = 'manual';   // Kế toán tạo tay
    const SOURCE_DAO_TAO  = 'dao_tao';  // Phòng Đào tạo chuyển sang

    // Loại thu
    const TYPE_HOC_LAI = 'hoc_lai';
    const TYPE_THI_LAI = 'thi_lai';
    const TYPE_CAI_THIEN = 'cai_thien';

    // Trạng thái
    const STATUS_DA_THU = 'da_thu';
    const STATUS_CHUA_THU = 'chua_thu';
    const STATUS_DA_HUY = 'da_huy';

    // ========== RELATIONSHIPS ==========

    public function student()
    {
        return $this->belongsTo(Student::class, 'student_id');
    }

    public function studentClass()
    {
        return $this->belongsTo(StudentClass::class, 'class_id');
    }

    public function batch()
    {
        return $this->belongsTo(Batch::class, 'batch_id');
    }

    public function subject()
    {
        return $this->belongsTo(Subject::class, 'subject_id');
    }

    public function collector()
    {
        return $this->belongsTo(User::class, 'collector_id');
    }

    // ========== HELPERS & ACCESSORS ==========

    public function getTypeLabelAttribute(): string
    {
        return match ($this->type) {
            self::TYPE_HOC_LAI => 'Học lại',
            self::TYPE_THI_LAI => 'Thi lại',
            self::TYPE_CAI_THIEN => 'Học cải thiện',
            default => $this->type,
        };
    }

    public function getTypeBadgeColorAttribute(): string
    {
        return match ($this->type) {
            self::TYPE_HOC_LAI => 'bg-primary-subtle text-primary border border-primary-subtle',
            self::TYPE_THI_LAI => 'bg-warning-subtle text-dark border border-warning-subtle',
            self::TYPE_CAI_THIEN => 'bg-info-subtle text-info border border-info-subtle',
            default => 'bg-light text-dark',
        };
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            self::STATUS_DA_THU => 'Đã thu tiền',
            self::STATUS_CHUA_THU => 'Chờ thu tiền',
            self::STATUS_DA_HUY => 'Đã hủy',
            default => $this->status,
        };
    }

    public function getStatusBadgeColorAttribute(): string
    {
        return match ($this->status) {
            self::STATUS_DA_THU => 'bg-success-subtle text-success border border-success-subtle',
            self::STATUS_CHUA_THU => 'bg-secondary-subtle text-secondary border border-secondary-subtle',
            self::STATUS_DA_HUY => 'bg-danger-subtle text-danger border border-danger-subtle',
            default => 'bg-light text-dark',
        };
    }

    public static function generateReceiptNumber(string $type = 'hoc_lai'): string
    {
        $prefix = match ($type) {
            self::TYPE_THI_LAI => 'PT-TL',
            self::TYPE_CAI_THIEN => 'PT-CT',
            default => 'PT-HL',
        };

        $year = date('Y');
        $count = self::whereYear('created_at', $year)->where('type', $type)->count() + 1;
        $numStr = str_pad((string)$count, 4, '0', STR_PAD_LEFT);
        return "{$prefix}{$year}-{$numStr}";
    }

    public static function convertNumberToWords($number)
    {
        $number = (int)$number;
        if ($number === 0) return 'không đồng';

        $digits = [
            0 => 'không', 1 => 'một', 2 => 'hai', 3 => 'ba', 4 => 'bốn',
            5 => 'năm', 6 => 'sáu', 7 => 'bảy', 8 => 'tám', 9 => 'chín'
        ];

        $units = ['', 'nghìn', 'triệu', 'tỷ', 'nghìn tỷ', 'triệu tỷ'];

        $readGroup = function ($group, $hasHigherGroup = false) use ($digits) {
            $h = (int)($group / 100);
            $t = (int)(($group % 100) / 10);
            $u = $group % 10;
            $res = '';

            if ($h > 0 || $hasHigherGroup) {
                $res .= $digits[$h] . ' trăm ';
            }

            if ($t > 1) {
                $res .= $digits[$t] . ' mươi ';
                if ($u === 1) $res .= 'mốt ';
                elseif ($u === 5) $res .= 'lăm ';
                elseif ($u > 0) $res .= $digits[$u] . ' ';
            } elseif ($t === 1) {
                $res .= 'mười ';
                if ($u === 5) $res .= 'lăm ';
                elseif ($u > 0) $res .= $digits[$u] . ' ';
            } else {
                if ($u > 0 && ($h > 0 || $hasHigherGroup)) {
                    $res .= 'lẻ ' . $digits[$u] . ' ';
                } elseif ($u > 0) {
                    $res .= $digits[$u] . ' ';
                }
            }
            return trim($res);
        };

        $str = (string)$number;
        $len = strlen($str);
        $groups = [];
        for ($i = $len; $i > 0; $i -= 3) {
            $start = max(0, $i - 3);
            $groups[] = (int)substr($str, $start, $i - $start);
        }

        $result = '';
        $numGroups = count($groups);
        for ($i = $numGroups - 1; $i >= 0; $i--) {
            $g = $groups[$i];
            if ($g > 0) {
                $groupText = $readGroup($g, $i < $numGroups - 1);
                $result .= $groupText . ' ' . $units[$i] . ' ';
            }
        }

        $result = trim(preg_replace('/\s+/', ' ', $result));
        return mb_strtoupper(mb_substr($result, 0, 1)) . mb_substr($result, 1) . ' đồng chẵn./.';
    }
}
