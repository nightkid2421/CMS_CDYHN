<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class ConductScore extends Model
{
    protected $fillable = ['student_id', 'semester_id', 'score', 'grade', 'evaluator_id', 'note'];

    public function student() { return $this->belongsTo(Student::class); }
    public function evaluator() { return $this->belongsTo(User::class, 'evaluator_id'); }

    /** Tự xếp loại theo điểm */
    public static function calculateGrade(int $score): string
    {
        return match (true) {
            $score >= 90 => 'xuat_sac',
            $score >= 80 => 'tot',
            $score >= 65 => 'kha',
            $score >= 50 => 'trung_binh',
            $score >= 35 => 'yeu',
            default      => 'kem',
        };
    }

    public function getGradeLabelAttribute(): string
    {
        return match ($this->grade) {
            'xuat_sac'   => 'Xuất sắc',
            'tot'        => 'Tốt',
            'kha'        => 'Khá',
            'trung_binh' => 'Trung bình',
            'yeu'        => 'Yếu',
            'kem'        => 'Kém',
            default      => $this->grade ?? '—',
        };
    }
}
