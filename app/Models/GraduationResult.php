<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GraduationResult extends Model
{
    use HasFactory;

    protected $fillable = [
        'graduation_batch_id', 'student_id', 'gpa', 'total_credits_earned',
        'classification', 'is_eligible', 'reason_ineligible',
        'failed_subjects_json', 'missing_subjects_count', 'manual_flags', 'exam_number',
        'exam_politics_score', 'exam_theory_score', 'exam_practice_score',
        'exam_passed', 'all_subjects_passed',
        'created_by',
    ];

    protected $casts = [
        'gpa' => 'decimal:2',
        'is_eligible' => 'boolean',
        'failed_subjects_json' => 'array',
        'manual_flags' => 'array',
        'exam_politics_score' => 'decimal:1',
        'exam_theory_score' => 'decimal:1',
        'exam_practice_score' => 'decimal:1',
        'exam_passed' => 'boolean',
        'all_subjects_passed' => 'boolean',
    ];

    public function getClassificationLabelAttribute(): ?string
    {
        if (!$this->classification) return null;
        return match($this->classification) {
            'xuat_sac' => 'Xuất sắc',
            'gioi' => 'Giỏi',
            'kha' => 'Khá',
            'trung_binh' => 'Trung bình',
            default => $this->classification,
        };
    }

    public function graduationBatch()
    {
        return $this->belongsTo(GraduationBatch::class);
    }

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function diploma()
    {
        return $this->hasOne(Diploma::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
