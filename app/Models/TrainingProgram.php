<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class TrainingProgram extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'code', 'name', 'level', 'duration_months', 'total_credits',
        'organization_id', 'status', 'description', 'objectives', 'created_by',
    ];

    // ──── Accessors ────
    public function getLevelLabelAttribute(): string
    {
        return match($this->level) {
            'cao_dang' => 'Cao đẳng',
            'trung_cap' => 'Trung cấp',
            'so_cap' => 'Sơ cấp',
            'chung_chi' => 'Chứng chỉ',
            default => $this->level,
        };
    }

    public function getDurationLabelAttribute(): string
    {
        $years = intdiv($this->duration_months, 12);
        $months = $this->duration_months % 12;
        if ($years && $months) return "{$years} năm {$months} tháng";
        if ($years) return "{$years} năm";
        return "{$months} tháng";
    }

    // ──── Relationships ────
    public function organization()
    {
        return $this->belongsTo(Organization::class);
    }

    public function subjects()
    {
        return $this->belongsToMany(Subject::class, 'subject_training_program')
                    ->withPivot('semester_order', 'sort_order')
                    ->withTimestamps()
                    ->orderBy('subject_training_program.semester_order')
                    ->orderBy('subject_training_program.sort_order');
    }

    /** Backward compat — môn có training_program_id trực tiếp */
    public function directSubjects()
    {
        return $this->hasMany(Subject::class)->orderBy('semester_order')->orderBy('sort_order');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function graduationBatches()
    {
        return $this->hasMany(GraduationBatch::class);
    }

    // ──── Scopes ────
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }
}
