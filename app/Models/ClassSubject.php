<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ClassSubject extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_class_id', 'subject_id', 'semester_id', 'teacher_id',
        'room', 'schedule_info', 'max_students', 'status', 'note', 'created_by',
        'grade_locked', 'grade_locked_at', 'grade_locked_by',
    ];

    protected $casts = [
        'schedule_info' => 'array',
        'grade_locked' => 'boolean',
        'grade_locked_at' => 'datetime',
    ];

    public function isGradeLocked(): bool { return (bool) $this->grade_locked; }
    public function gradeLockUser() { return $this->belongsTo(\App\Models\User::class, 'grade_locked_by'); }

    // ──── Accessors ────
    public function getStatusLabelAttribute(): string
    {
        return match($this->status) {
            'active' => 'Đang dạy',
            'completed' => 'Hoàn thành',
            'cancelled' => 'Đã hủy',
            default => $this->status,
        };
    }

    public function getScheduleTextAttribute(): string
    {
        if (empty($this->schedule_info)) return '—';

        $days = ['CN', 'T2', 'T3', 'T4', 'T5', 'T6', 'T7'];
        $parts = [];
        foreach ($this->schedule_info as $s) {
            $day = $days[$s['day'] ?? 0] ?? '?';
            $from = $s['start_period'] ?? '?';
            $to = $s['end_period'] ?? '?';
            $parts[] = "{$day} (Tiết {$from}-{$to})";
        }
        return implode(', ', $parts);
    }

    // ──── Relationships ────
    public function studentClass()
    {
        return $this->belongsTo(StudentClass::class);
    }

    public function subject()
    {
        return $this->belongsTo(Subject::class);
    }

    public function semester()
    {
        return $this->belongsTo(Semester::class);
    }

    public function teacher()
    {
        return $this->belongsTo(Staff::class, 'teacher_id');
    }

    public function grades()
    {
        return $this->hasMany(Grade::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
