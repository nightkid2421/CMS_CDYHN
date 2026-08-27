<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Diploma extends Model
{
    use HasFactory;

    protected $fillable = [
        'graduation_result_id', 'student_id', 'diploma_number', 'diploma_book_number',
        'issued_date', 'training_program_name', 'classification',
        'signer_name', 'signer_title', 'status',
        'received_date', 'received_by', 'note', 'created_by',
    ];

    protected $casts = [
        'issued_date' => 'date',
        'received_date' => 'date',
    ];

    public function getStatusLabelAttribute(): string
    {
        return match($this->status) {
            'da_cap' => 'Đã cấp',
            'chua_nhan' => 'Chưa nhận',
            'da_nhan' => 'Đã nhận',
            'huy' => 'Đã hủy',
            default => $this->status,
        };
    }

    public function getClassificationLabelAttribute(): ?string
    {
        if (!$this->classification) return null;
        return match($this->classification) {
            'xuat_sac' => 'Xuất sắc',
            'gioi' => 'Giỏi',
            'kha' => 'Khá',
            'trung_binh' => 'Trung bình',
            default => $this->classification,
        };
    }

    public function graduationResult()
    {
        return $this->belongsTo(GraduationResult::class);
    }

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
