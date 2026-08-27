<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Subject extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'code', 'name', 'credits', 'theory_hours', 'practice_hours',
        'subject_type', 'training_program_id', 'semester_order', 'sort_order',
        'status', 'description', 'created_by',
    ];

    // ──── Accessors ────
    public function getSubjectTypeLabelAttribute(): string
    {
        return match($this->subject_type) {
            'bat_buoc' => 'Bắt buộc',
            'tu_chon' => 'Tự chọn',
            'thuc_tap' => 'Thực tập',
            'lam_sang' => 'Lâm sàng',
            default => $this->subject_type,
        };
    }

    public function getTotalHoursAttribute(): int
    {
        return $this->theory_hours + $this->practice_hours;
    }

    // ──── Relationships ────

    /** Nhiều CTĐT (many-to-many) */
    public function trainingPrograms()
    {
        return $this->belongsToMany(TrainingProgram::class, 'subject_training_program')
                    ->withPivot('semester_order', 'sort_order', 'subject_code_in_program',
                                'subject_group', 'subject_type_code',
                                'theory_hours_in_program', 'practice_hours_in_program', 'total_hours_in_program')
                    ->withTimestamps();
    }

    /** CTĐT chính (backward compat) */
    public function trainingProgram()
    {
        return $this->belongsTo(TrainingProgram::class);
    }

    public function prerequisites()
    {
        return $this->belongsToMany(self::class, 'subject_prerequisites', 'subject_id', 'prerequisite_subject_id');
    }

    public function requiredBy()
    {
        return $this->belongsToMany(self::class, 'subject_prerequisites', 'prerequisite_subject_id', 'subject_id');
    }

    public function classSubjects()
    {
        return $this->hasMany(ClassSubject::class);
    }

    public function gradeConfigs()
    {
        return $this->hasMany(GradeConfig::class)->orderBy('display_order');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    // ──── Scopes ────
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }
}
