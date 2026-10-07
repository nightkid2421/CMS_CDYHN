<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FeeReminder extends Model
{
    use HasFactory;

    protected $table = 'fee_reminders';

    protected $fillable = [
        'student_debt_id',
        'student_id',
        'title',
        'content',
        'channel',
        'sent_at',
        'sent_by',
        'status',
    ];

    protected $casts = [
        'sent_at' => 'datetime',
    ];

    public function student()
    {
        return $this->belongsTo(Student::class, 'student_id');
    }

    public function studentDebt()
    {
        return $this->belongsTo(StudentDebt::class, 'student_debt_id');
    }

    public function sender()
    {
        return $this->belongsTo(User::class, 'sent_by');
    }
}
