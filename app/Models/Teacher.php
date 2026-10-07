<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Teacher extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'staff';

    protected $fillable = [
        'code', 'full_name', 'phone', 'email', 'department',
        'specialization', 'status', 'note', 'staff_id', 'created_by',
    ];

    // ──── Relationships ────

    public function staff()
    {
        return $this->belongsTo(Staff::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function weeklySchedules()
    {
        return $this->hasMany(WeeklySchedule::class);
    }

    // ──── Scopes ────

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    // ──── Helpers ────

    /**
     * Kiểm tra GV có bị trùng lịch không
     * @return array Danh sách lịch trùng [{class_name, subject_name, room}]
     */
    public function getConflicts(string $weekStartDate, int $dayOfWeek, string $session, ?int $excludeId = null): array
    {
        $query = $this->weeklySchedules()
            ->where('week_start_date', $weekStartDate)
            ->where('day_of_week', $dayOfWeek)
            ->where('session', $session)
            ->with(['studentClass', 'subject']);

        if ($excludeId) {
            $query->where('id', '!=', $excludeId);
        }

        return $query->get()->map(function ($ws) {
            return [
                'id' => $ws->id,
                'class_name' => $ws->studentClass->name ?? '?',
                'subject_name' => $ws->subject->name ?? '?',
                'room' => $ws->room,
            ];
        })->toArray();
    }
}
