<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GraduationBatch extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'batch_id', 'training_program_id', 'decision_number',
        'decision_date', 'status', 'total_students', 'note', 'created_by',
    ];

    protected $casts = [
        'decision_date' => 'date',
    ];

    public function getStatusLabelAttribute(): string
    {
        return match($this->status) {
            'du_thao' => 'Dự thảo',
            'da_duyet' => 'Đã duyệt',
            'da_cap_bang' => 'Đã cấp bằng',
            default => $this->status,
        };
    }

    public function batch()
    {
        return $this->belongsTo(Batch::class);
    }

    public function trainingProgram()
    {
        return $this->belongsTo(TrainingProgram::class);
    }

    public function results()
    {
        return $this->hasMany(GraduationResult::class);
    }

    public function eligibleResults()
    {
        return $this->hasMany(GraduationResult::class)->where('is_eligible', true);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
