<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

class AccountingPeriod extends Model
{
    protected $fillable = [
        'code',
        'name',
        'period_type',
        'start_date',
        'end_date',
        'status',
        'closed_at',
        'closed_by',
        'reopened_at',
        'reopened_by',
        'reopen_reason',
        'notes',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'closed_at' => 'datetime',
        'reopened_at' => 'datetime',
    ];

    const STATUS_OPEN = 'open';
    const STATUS_CLOSED = 'closed';

    public function closedUser()
    {
        return $this->belongsTo(User::class, 'closed_by');
    }

    public function reopenedUser()
    {
        return $this->belongsTo(User::class, 'reopened_by');
    }

    public function isClosed(): bool
    {
        return $this->status === self::STATUS_CLOSED;
    }

    /**
     * Kiểm tra một ngày cụ thể có thuộc kỳ kế toán đã khóa không
     */
    public static function isDateLocked($date = null): bool
    {
        $checkDate = $date ? Carbon::parse($date)->format('Y-m-d') : now()->format('Y-m-d');
        return self::where('status', self::STATUS_CLOSED)
            ->where('start_date', '<=', $checkDate)
            ->where('end_date', '>=', $checkDate)
            ->exists();
    }

    /**
     * Lấy kỳ kế toán tương ứng với ngày
     */
    public static function getPeriodForDate($date = null)
    {
        $checkDate = $date ? Carbon::parse($date)->format('Y-m-d') : now()->format('Y-m-d');
        return self::where('start_date', '<=', $checkDate)
            ->where('end_date', '>=', $checkDate)
            ->first();
    }
}
