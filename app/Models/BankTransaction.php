<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BankTransaction extends Model
{
    protected $fillable = [
        'transaction_code',
        'bank_name',
        'account_number',
        'transaction_date',
        'amount',
        'description',
        'student_id',
        'candidate_id',
        'matched_type',
        'matched_id',
        'fee_receipt_id',
        'status',
        'processed_at',
        'processed_by',
        'notes',
    ];

    protected $casts = [
        'transaction_date' => 'datetime',
        'processed_at' => 'datetime',
        'amount' => 'decimal:2',
    ];

    const STATUS_PENDING = 'pending';
    const STATUS_MATCHED = 'matched';
    const STATUS_IGNORED = 'ignored';
    const STATUS_MANUAL = 'manual';

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function candidate()
    {
        return $this->belongsTo(AdmissionCandidate::class);
    }

    public function receipt()
    {
        return $this->belongsTo(FeeReceipt::class, 'fee_receipt_id');
    }

    public function processor()
    {
        return $this->belongsTo(User::class, 'processed_by');
    }
}
