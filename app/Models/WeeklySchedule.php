<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WeeklySchedule extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_class_id', 'subject_id', 'teacher_id',
        'week_start_date', 'day_of_week', 'session',
        'room', 'lesson_type', 'note',
        'external_conflict', 'created_by',
    ];

    protected $casts = [
        'week_start_date' => 'date',
        'external_conflict' => 'array',
    ];

    // ──── Labels ────

    public function getSessionLabelAttribute(): string
    {
        return match($this->session) {
            'sang' => 'Sáng',
            'chieu' => 'Chiều',
            'toi' => 'Tối',
            default => $this->session,
        };
    }

    public function getDayLabelAttribute(): string
    {
        return match($this->day_of_week) {
            2 => 'Thứ 2', 3 => 'Thứ 3', 4 => 'Thứ 4',
            5 => 'Thứ 5', 6 => 'Thứ 6', 7 => 'Thứ 7', 8 => 'CN',
            default => "T{$this->day_of_week}",
        };
    }

    public function getLessonTypeLabelAttribute(): string
    {
        return match($this->lesson_type) {
            'ly_thuyet' => 'Lý thuyết',
            'thuc_hanh' => 'Thực hành',
            'thi' => 'Thi',
            default => $this->lesson_type,
        };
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

    public function teacher()
    {
        return $this->belongsTo(Staff::class, 'teacher_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    // ──── Scopes ────

    public function scopeForWeek($query, string $weekStartDate)
    {
        return $query->where('week_start_date', $weekStartDate);
    }

    public function scopeForClass($query, int $classId)
    {
        return $query->where('student_class_id', $classId);
    }

    public function scopeForTeacher($query, int $teacherId)
    {
        return $query->where('teacher_id', $teacherId);
    }

    // ──── Helpers ────

    /**
     * Tính ngày thứ 2 đầu tuần cho 1 ngày bất kỳ
     */
    public static function weekStartFor(\Carbon\Carbon $date): string
    {
        return $date->copy()->startOfWeek(\Carbon\Carbon::MONDAY)->format('Y-m-d');
    }

    /**
     * Lấy ngày cụ thể trong tuần
     */
    public function getActualDateAttribute(): string
    {
        $start = \Carbon\Carbon::parse($this->week_start_date);
        $offset = $this->day_of_week - 2; // T2=0, T3=1...
        return $start->addDays(max(0, $offset))->format('Y-m-d');
    }
}
