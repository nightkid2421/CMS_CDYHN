<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Evaluation extends Model
{
    protected $fillable = [
        'criteria_set_id', 'staff_id', 'year', 'month', 'status',
        'self_total_score', 'reviewer_total_score', 'final_grade',
        'reviewer_id', 'submitted_at', 'reviewed_at', 'note',
    ];

    protected $casts = [
        'self_total_score' => 'decimal:2',
        'reviewer_total_score' => 'decimal:2',
        'submitted_at' => 'datetime',
        'reviewed_at' => 'datetime',
    ];

    const GRADES = [
        'xuat_sac' => 'Xuất sắc',
        'tot' => 'Tốt',
        'kha' => 'Khá',
        'trung_binh' => 'Trung bình',
        'yeu' => 'Yếu',
    ];

    // ──── Relationships ────
    public function criteriaSet() { return $this->belongsTo(EvaluationCriteriaSet::class, 'criteria_set_id'); }
    public function staff() { return $this->belongsTo(Staff::class); }
    public function reviewer() { return $this->belongsTo(User::class, 'reviewer_id'); }

    public function details()
    {
        return $this->hasMany(EvaluationDetail::class)->orderBy('criteria_id');
    }

    // ──── Accessors ────
    public function getStatusLabelAttribute(): string
    {
        return match($this->status) {
            'draft' => 'Nháp',
            'submitted' => 'Đã nộp',
            'reviewed' => 'Đã duyệt',
            'approved' => 'Hoàn thành',
            default => $this->status,
        };
    }

    public function getGradeLabelAttribute(): string
    {
        return self::GRADES[$this->final_grade] ?? $this->final_grade ?? '—';
    }

    // ──── Helpers ────
    /**
     * Tính xếp loại theo tổng điểm reviewer (thang 100)
     */
    public static function calculateGrade(float $score, int $maxScore = 100): string
    {
        $pct = ($score / max($maxScore, 1)) * 100;
        if ($pct >= 90) return 'xuat_sac';
        if ($pct >= 80) return 'tot';
        if ($pct >= 65) return 'kha';
        if ($pct >= 50) return 'trung_binh';
        return 'yeu';
    }
}
