<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class StudentDecision extends Model
{
    protected $fillable = [
        'student_id', 'decision_type_id', 'decision_type_name', 'decision_number',
        'decision_date', 'effective_from', 'effective_to', 'content',
        'status', 'approved_by', 'approved_at', 'attachment_id', 'created_by',
    ];
    protected $casts = [
        'decision_date'  => 'date',
        'effective_from' => 'date',
        'effective_to'   => 'date',
        'approved_at'    => 'datetime',
    ];

    public function student() { return $this->belongsTo(Student::class); }
    public function approver() { return $this->belongsTo(User::class, 'approved_by'); }
    public function attachment() { return $this->belongsTo(Attachment::class); }
    public function creator() { return $this->belongsTo(User::class, 'created_by'); }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'du_thao'   => 'Dự thảo',
            'cho_duyet' => 'Chờ duyệt',
            'da_duyet'  => 'Đã duyệt',
            'huy'       => 'Đã hủy',
            default     => $this->status,
        };
    }
}
