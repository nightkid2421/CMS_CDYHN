<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class DocumentIncoming extends Model
{
    use SoftDeletes;
    protected $table = 'documents_incoming';
    protected $fillable = [
        'reference_number', 'issued_date', 'received_date', 'sender',
        'subject', 'urgency', 'category', 'assigned_department_id',
        'assigned_to', 'status', 'note', 'created_by',
    ];
    protected $casts = ['issued_date' => 'date', 'received_date' => 'date'];

    public function department() { return $this->belongsTo(Organization::class, 'assigned_department_id'); }
    public function assignee() { return $this->belongsTo(User::class, 'assigned_to'); }
    public function creator() { return $this->belongsTo(User::class, 'created_by'); }
    public function attachments() { return $this->morphMany(Attachment::class, 'attachable'); }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'chua_xu_ly' => 'Chưa xử lý',
            'dang_xu_ly' => 'Đang xử lý',
            'da_xu_ly'   => 'Đã xử lý',
            default      => $this->status,
        };
    }

    public function getUrgencyLabelAttribute(): string
    {
        return match ($this->urgency) {
            'thuong'       => 'Thường',
            'khan'         => 'Khẩn',
            'thuong_khan'  => 'Thượng khẩn',
            'hoa_toc'      => 'Hỏa tốc',
            default        => $this->urgency,
        };
    }
}
