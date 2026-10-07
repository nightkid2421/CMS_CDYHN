<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FeeReceipt extends Model
{
    use HasFactory;

    protected $table = 'fee_receipts';

    protected $fillable = [
        'receipt_number',
        'student_debt_id',
        'student_id',
        'application_id',
        'class_id',
        'payer_name',
        'payer_phone',
        'amount',
        'payment_method',
        'content',
        'collected_by',
        'collected_at',
        'status',
        'cancel_reason',
        'cancelled_by',
        'cancelled_at',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'collected_at' => 'datetime',
        'cancelled_at' => 'datetime',
    ];

    const STATUS_DA_THU = 'da_thu';
    const STATUS_DA_HUY = 'da_huy';

    public function student()
    {
        return $this->belongsTo(Student::class, 'student_id');
    }

    public function studentDebt()
    {
        return $this->belongsTo(StudentDebt::class, 'student_debt_id');
    }

    public function studentClass()
    {
        return $this->belongsTo(StudentClass::class, 'class_id');
    }

    public function collector()
    {
        return $this->belongsTo(User::class, 'collected_by');
    }

    public function canceller()
    {
        return $this->belongsTo(User::class, 'cancelled_by');
    }

    public static function generateReceiptNumber(): string
    {
        $year = date('Y');
        $count = self::whereYear('created_at', $year)->count() + 1;
        $numStr = str_pad((string)$count, 5, '0', STR_PAD_LEFT);
        return "PT-HK{$year}-{$numStr}";
    }
}
