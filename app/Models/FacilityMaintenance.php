<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FacilityMaintenance extends Model
{
    protected $fillable = [
        'facility_id', 'type', 'description', 'cost', 'start_date',
        'end_date', 'performed_by', 'status', 'note', 'created_by',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'cost' => 'decimal:0',
    ];

    const TYPES = ['bao_tri' => 'Bảo trì', 'sua_chua' => 'Sửa chữa', 'nang_cap' => 'Nâng cấp'];
    const STATUSES = ['planned' => 'Kế hoạch', 'in_progress' => 'Đang thực hiện', 'completed' => 'Hoàn thành'];

    public function getTypeLabelAttribute(): string { return self::TYPES[$this->type] ?? $this->type; }
    public function getStatusLabelAttribute(): string { return self::STATUSES[$this->status] ?? $this->status; }

    public function facility() { return $this->belongsTo(Facility::class); }
    public function creator() { return $this->belongsTo(User::class, 'created_by'); }
}
