<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Grade extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id', 'class_subject_id', 'attendance_score', 'midterm_score',
        'final_score', 'practice_score', 'component_scores', 'average_score',
        'grade_letter', 'grade_status', 'attempt_number', 'note', 'graded_by',
    ];

    protected $casts = [
        'attendance_score' => 'decimal:1',
        'midterm_score' => 'decimal:1',
        'final_score' => 'decimal:1',
        'practice_score' => 'decimal:1',
        'average_score' => 'decimal:1',
        'component_scores' => 'array',
    ];

    // ──── Tính TB theo hệ số của môn ────
    public function calculateAverage(): float
    {
        $scores = $this->component_scores;

        if (!empty($scores) && $this->classSubject?->subject) {
            // Dùng hệ số riêng từ grade_configs
            $configs = GradeConfig::where('subject_id', $this->classSubject->subject_id)
                ->orderBy('display_order')
                ->get();

            if ($configs->isNotEmpty()) {
                $totalWeight = 0;
                $weightedSum = 0;
                foreach ($configs as $cfg) {
                    $score = $scores[$cfg->component_code] ?? null;
                    if ($score !== null && $score !== '') {
                        $weightedSum += floatval($score) * $cfg->coefficient;
                        $totalWeight += $cfg->coefficient;
                    }
                }
                return $totalWeight > 0 ? round($weightedSum / $totalWeight, 1) : 0;
            }
        }

        // Fallback: dùng 4 cột cố định
        $cc = $this->attendance_score ?? 0;
        $gk = $this->midterm_score ?? 0;
        $ck = $this->final_score ?? 0;
        $th = $this->practice_score ?? $ck;

        return round($cc * 0.1 + $gk * 0.2 + $ck * 0.5 + $th * 0.2, 1);
    }

    // ──── Xếp loại theo thang Giỏi/Khá/TB-Khá/TB/Yếu ────
    public function calculateGradeLetter(): string
    {
        $avg = $this->average_score ?? $this->calculateAverage();
        return match(true) {
            $avg >= 9.0 => 'A+',
            $avg >= 8.5 => 'A',
            $avg >= 8.0 => 'B+',
            $avg >= 7.0 => 'B',
            $avg >= 6.5 => 'C+',
            $avg >= 5.5 => 'C',
            $avg >= 5.0 => 'D+',
            $avg >= 4.0 => 'D',
            default => 'F',
        };
    }

    public function getClassificationLabel(): string
    {
        $avg = $this->average_score ?? 0;
        return match(true) {
            $avg >= 8.0 => 'Giỏi',
            $avg >= 7.0 => 'Khá',
            $avg >= 6.0 => 'TB-Khá',
            $avg >= 5.0 => 'Trung bình',
            default => 'Yếu',
        };
    }

    // ──── Accessors ────
    public function getGradeStatusLabelAttribute(): string
    {
        return match($this->grade_status) {
            'dat' => 'Đạt',
            'khong_dat' => 'Không đạt',
            'mien' => 'Miễn',
            'chua_hoan_thanh' => 'Chưa hoàn thành',
            default => $this->grade_status,
        };
    }

    // ──── Relationships ────
    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function classSubject()
    {
        return $this->belongsTo(ClassSubject::class);
    }

    public function grader()
    {
        return $this->belongsTo(User::class, 'graded_by');
    }

    public function appeals()
    {
        return $this->hasMany(GradeAppeal::class);
    }
}
