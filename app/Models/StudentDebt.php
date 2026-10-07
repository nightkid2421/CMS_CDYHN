<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StudentDebt extends Model
{
    use HasFactory;

    protected $table = 'student_debts';

    protected $fillable = [
        'student_id',
        'class_id',
        'fee_catalog_id',
        'billing_period',
        'semester_number',
        'original_amount',
        'discount_amount',
        'payable_amount',
        'paid_amount',
        'remaining_amount',
        'due_date',
        'status',
        'reminder_count',
        'last_reminded_at',
        'notes',
        'created_by',
    ];

    protected $casts = [
        'original_amount' => 'decimal:2',
        'discount_amount' => 'decimal:2',
        'payable_amount' => 'decimal:2',
        'paid_amount' => 'decimal:2',
        'remaining_amount' => 'decimal:2',
        'due_date' => 'date',
        'last_reminded_at' => 'datetime',
        'semester_number' => 'integer',
        'reminder_count' => 'integer',
    ];

    const STATUS_CHUA_NOP = 'chua_nop';
    const STATUS_CON_NO = 'con_no';
    const STATUS_DA_HOAN_THANH = 'da_hoan_thanh';
    const STATUS_QUA_HAN = 'qua_han';

    public function student()
    {
        return $this->belongsTo(Student::class, 'student_id');
    }

    public function studentClass()
    {
        return $this->belongsTo(StudentClass::class, 'class_id');
    }

    public function feeCatalog()
    {
        return $this->belongsTo(FeeCatalog::class, 'fee_catalog_id');
    }

    public function receipts()
    {
        return $this->hasMany(FeeReceipt::class, 'student_debt_id');
    }

    public function reminders()
    {
        return $this->hasMany(FeeReminder::class, 'student_debt_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
