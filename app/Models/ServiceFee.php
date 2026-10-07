<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ServiceFee extends Model
{
    protected $fillable = [
        'receipt_number',
        'student_id',
        'class_id',
        'service_type',
        'service_name',
        'amount',
        'quantity',
        'total_amount',
        'source_department',
        'request_id',
        'status',
        'payment_method',
        'collected_at',
        'collected_by',
        'campus_id',
        'cancel_reason',
        'cancelled_by',
        'cancelled_at',
        'notes',
    ];

    protected $casts = [
        'collected_at' => 'datetime',
        'cancelled_at' => 'datetime',
        'amount' => 'decimal:2',
        'total_amount' => 'decimal:2',
        'quantity' => 'integer',
    ];

    const STATUS_CHO_THU = 'cho_thu';
    const STATUS_DA_THU = 'da_thu';
    const STATUS_DA_HUY = 'da_huy';

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function studentClass()
    {
        return $this->belongsTo(StudentClass::class, 'class_id');
    }

    public function collector()
    {
        return $this->belongsTo(User::class, 'collected_by');
    }

    public function campus()
    {
        return $this->belongsTo(Campus::class);
    }

    public function canceller()
    {
        return $this->belongsTo(User::class, 'cancelled_by');
    }
}
