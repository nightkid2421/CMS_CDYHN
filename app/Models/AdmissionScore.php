<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AdmissionScore extends Model
{
    use HasFactory;

    protected $table = 'admission_scores';

    protected $fillable = [
        'candidate_id',
        'combination_code',
        'subject_1_name',
        'subject_1_score',
        'subject_2_name',
        'subject_2_score',
        'subject_3_name',
        'subject_3_score',
        'total_score',
        'priority_score',
        'final_score',
        'cutoff_score',
        'evaluation_result',
        'evaluated_by',
        'evaluated_at',
    ];

    protected $casts = [
        'subject_1_score' => 'float',
        'subject_2_score' => 'float',
        'subject_3_score' => 'float',
        'total_score' => 'float',
        'priority_score' => 'float',
        'final_score' => 'float',
        'cutoff_score' => 'float',
        'evaluated_at' => 'datetime',
    ];

    public static function getCombinations(): array
    {
        return [
            'B00' => ['name' => 'Toán - Hóa - Sinh', 's1' => 'Toán', 's2' => 'Hóa', 's3' => 'Sinh'],
            'A00' => ['name' => 'Toán - Lý - Hóa', 's1' => 'Toán', 's2' => 'Lý', 's3' => 'Hóa'],
            'D01' => ['name' => 'Toán - Văn - Tiếng Anh', 's1' => 'Toán', 's2' => 'Văn', 's3' => 'Tiếng Anh'],
            'B08' => ['name' => 'Toán - Sinh - Tiếng Anh', 's1' => 'Toán', 's2' => 'Sinh', 's3' => 'Tiếng Anh'],
            'D07' => ['name' => 'Toán - Hóa - Tiếng Anh', 's1' => 'Toán', 's2' => 'Hóa', 's3' => 'Tiếng Anh'],
            'C00' => ['name' => 'Ngữ văn - Lịch sử - Địa lý', 's1' => 'Ngữ văn', 's2' => 'Lịch sử', 's3' => 'Địa lý'],
            'C03' => ['name' => 'Ngữ văn - Toán - Lịch sử', 's1' => 'Ngữ văn', 's2' => 'Toán', 's3' => 'Lịch sử'],
            'A02' => ['name' => 'Toán - Vật lý - Sinh học', 's1' => 'Toán', 's2' => 'Vật lý', 's3' => 'Sinh học'],
        ];
    }

    public function candidate()
    {
        return $this->belongsTo(AdmissionCandidate::class, 'candidate_id');
    }

    public function evaluator()
    {
        return $this->belongsTo(User::class, 'evaluated_by');
    }

    /**
     * Tự động tính điểm tổng và đánh giá trúng tuyển (Mặc định tổng điểm >= 15 là Trúng tuyển)
     */
    public function calculateResult(): void
    {
        $this->total_score = round($this->subject_1_score + $this->subject_2_score + $this->subject_3_score, 2);
        $this->final_score = round($this->total_score + ($this->priority_score ?? 0), 2);
        $cutoff = $this->cutoff_score ?: 15.0;
        $this->evaluation_result = ($this->final_score >= $cutoff) ? 'dat' : ($this->final_score > 0 ? 'khong_dat' : 'cho_xet');
    }
}
