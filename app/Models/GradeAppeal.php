<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GradeAppeal extends Model
{
    use HasFactory;

    protected $fillable = [
        'grade_id', 'student_id', 'reason', 'status',
        'old_score', 'new_score', 'resolution_note',
        'resolved_by', 'resolved_at', 'created_by',
    ];

    protected $casts = [
        'old_score' => 'decimal:1',
        'new_score' => 'decimal:1',
        'resolved_at' => 'datetime',
    ];

    public function getStatusLabelAttribute(): string
    {
        return match($this->status) {
            'cho_xu_ly' => 'Chờ xử lý',
            'dang_xu_ly' => 'Đang xử lý',
            'chap_nhan' => 'Chấp nhận',
            'tu_choi' => 'Từ chối',
            default => $this->status,
        };
    }

    public function grade()
    {
        return $this->belongsTo(Grade::class);
    }

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function resolver()
    {
        return $this->belongsTo(User::class, 'resolved_by');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
