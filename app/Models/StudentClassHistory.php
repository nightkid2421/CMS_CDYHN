<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class StudentClassHistory extends Model
{
    protected $table = 'student_class_history';

    protected $fillable = [
        'student_id', 'from_class_id', 'to_class_id',
        'from_batch_id', 'to_batch_id', 'transfer_type',
        'decision_number', 'effective_date', 'reason', 'created_by',
    ];

    protected $casts = ['effective_date' => 'date'];

    public function student() { return $this->belongsTo(Student::class); }
    public function fromClass() { return $this->belongsTo(StudentClass::class, 'from_class_id'); }
    public function toClass() { return $this->belongsTo(StudentClass::class, 'to_class_id'); }
    public function fromBatch() { return $this->belongsTo(Batch::class, 'from_batch_id'); }
    public function toBatch() { return $this->belongsTo(Batch::class, 'to_batch_id'); }
    public function creator() { return $this->belongsTo(User::class, 'created_by'); }

    public function getTransferTypeLabelAttribute(): string
    {
        return match ($this->transfer_type) {
            'nhap_hoc'    => 'Nhập học',
            'chuyen_lop'  => 'Chuyển lớp',
            'chuyen_khoa' => 'Chuyển khóa',
            'chuyen_nhom' => 'Chuyển nhóm',
            'tot_nghiep'  => 'Tốt nghiệp',
            default       => $this->transfer_type,
        };
    }
}
