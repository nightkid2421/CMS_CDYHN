<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EvaluationCriteriaSet extends Model
{
    protected $fillable = [
        'name', 'year', 'month', 'total_max_score', 'is_active', 'created_by',
    ];

    // ──── Relationships ────
    public function criteria()
    {
        return $this->hasMany(EvaluationCriteria::class, 'criteria_set_id')->orderBy('sort_order');
    }

    public function evaluations()
    {
        return $this->hasMany(Evaluation::class, 'criteria_set_id');
    }

    public function creator() { return $this->belongsTo(User::class, 'created_by'); }

    // ──── Scopes ────
    public function scopeActive($query) { return $query->where('is_active', true); }

    // ──── Accessors ────
    public function getDisplayNameAttribute(): string
    {
        $m = $this->month ? "Tháng {$this->month}/" : '';
        return "{$this->name} ({$m}{$this->year})";
    }
}
