<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Timetable extends Model
{
    use HasFactory;

    protected $fillable = [
        'class_subject_id', 'student_class_id', 'day_of_week', 'session',
        'lesson_type', 'time_start', 'time_end', 'room',
        'effective_date', 'end_date', 'week_start', 'week_end',
        'note', 'created_by',
    ];

    protected $casts = [
        'effective_date' => 'date',
        'end_date' => 'date',
    ];

    // ──── Constants ────
    const DAYS = [2 => 'Thứ 2', 3 => 'Thứ 3', 4 => 'Thứ 4', 5 => 'Thứ 5', 6 => 'Thứ 6', 7 => 'Thứ 7', 8 => 'CN'];
    const SESSIONS = ['sang' => 'Sáng', 'chieu' => 'Chiều'];
    const LESSON_TYPES = ['ly_thuyet' => 'Lý thuyết', 'thuc_hanh' => 'Thực hành'];

    // ──── Accessors ────
    public function getDayLabelAttribute(): string
    {
        return self::DAYS[$this->day_of_week] ?? '?';
    }

    public function getSessionLabelAttribute(): string
    {
        return self::SESSIONS[$this->session] ?? $this->session;
    }

    public function getLessonTypeLabelAttribute(): string
    {
        return self::LESSON_TYPES[$this->lesson_type] ?? $this->lesson_type;
    }

    public function getTimeRangeAttribute(): string
    {
        if ($this->time_start && $this->time_end) {
            return "{$this->time_start} - {$this->time_end}";
        }
        // Default times by session
        return $this->session === 'sang' ? '07:30 - 11:15' : '13:00 - 16:15';
    }

    public function getClassDisplayAttribute(): string
    {
        if ($this->student_class_id) {
            return $this->studentClass?->display_name ?? 'Nhóm';
        }
        return 'Cả lớp';
    }

    // ──── Relationships ────
    public function classSubject() { return $this->belongsTo(ClassSubject::class); }
    public function studentClass() { return $this->belongsTo(StudentClass::class); }
    public function creator() { return $this->belongsTo(User::class, 'created_by'); }
}
