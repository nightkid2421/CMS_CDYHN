<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ExamSchedule extends Model
{
    use HasFactory;

    protected $fillable = [
        'class_subject_id', 'student_class_id', 'exam_date', 'exam_slot',
        'exam_type', 'room', 'supervisor_ids', 'note', 'created_by',
    ];

    protected $casts = [
        'exam_date' => 'date',
        'supervisor_ids' => 'array',
    ];

    // ──── Constants ────
    const SLOTS = [
        'ca1' => ['label' => 'Ca 1 (Sáng)', 'time' => '7:30 - 9:15', 'session' => 'sang'],
        'ca2' => ['label' => 'Ca 2 (Sáng)', 'time' => '9:30 - 11:15', 'session' => 'sang'],
        'ca3' => ['label' => 'Ca 3 (Chiều)', 'time' => '13:00 - 14:15', 'session' => 'chieu'],
        'ca4' => ['label' => 'Ca 4 (Chiều)', 'time' => '14:30 - 16:15', 'session' => 'chieu'],
    ];

    const EXAM_TYPES = [
        'giua_ky' => 'Giữa kỳ',
        'cuoi_ky' => 'Cuối kỳ',
        'phuc_khao' => 'Phúc khảo',
    ];

    // ──── Accessors ────
    public function getSlotLabelAttribute(): string
    {
        return self::SLOTS[$this->exam_slot]['label'] ?? $this->exam_slot;
    }

    public function getSlotTimeAttribute(): string
    {
        return self::SLOTS[$this->exam_slot]['time'] ?? '';
    }

    public function getExamTypeLabelAttribute(): string
    {
        return self::EXAM_TYPES[$this->exam_type] ?? $this->exam_type;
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

    // ──── Helpers ────
    public function getSupervisors()
    {
        if (empty($this->supervisor_ids)) return collect();
        return Staff::whereIn('id', $this->supervisor_ids)->get();
    }
}
