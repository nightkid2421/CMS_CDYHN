<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EvaluationDetail extends Model
{
    protected $fillable = [
        'evaluation_id', 'criteria_id', 'self_score', 'reviewer_score', 'note',
    ];

    protected $casts = [
        'self_score' => 'decimal:2',
        'reviewer_score' => 'decimal:2',
    ];

    public function evaluation() { return $this->belongsTo(Evaluation::class); }
    public function criteria() { return $this->belongsTo(EvaluationCriteria::class, 'criteria_id'); }
}
