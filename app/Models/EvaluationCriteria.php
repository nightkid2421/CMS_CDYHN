<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EvaluationCriteria extends Model
{
    protected $table = 'evaluation_criteria';

    protected $fillable = [
        'criteria_set_id', 'title', 'description', 'max_score', 'sort_order', 'category',
    ];

    public function criteriaSet() { return $this->belongsTo(EvaluationCriteriaSet::class, 'criteria_set_id'); }
}
