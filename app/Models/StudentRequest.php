<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class StudentRequest extends Model
{
    protected $fillable = [
        'student_id', 'request_type', 'subject', 'content',
        'status', 'assigned_to', 'deadline', 'resolved_at', 'resolution', 'created_by',
    ];
    protected $casts = ['deadline' => 'date', 'resolved_at' => 'datetime'];

    public function student() { return $this->belongsTo(Student::class); }
    public function assignee() { return $this->belongsTo(User::class, 'assigned_to'); }
    public function creator() { return $this->belongsTo(User::class, 'created_by'); }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'tiep_nhan'  => 'Tiếp nhận',
            'dang_xu_ly' => 'Đang xử lý',
            'hoan_thanh' => 'Hoàn thành',
            'tu_choi'    => 'Từ chối',
            default      => $this->status,
        };
    }
}
