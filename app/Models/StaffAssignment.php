<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StaffAssignment extends Model
{
    protected $fillable = [
        'staff_id', 'organization_id', 'position_id', 'assignment_type',
        'decision_number', 'decision_date', 'effective_from', 'effective_to',
        'note', 'created_by',
    ];

    protected $casts = [
        'decision_date'  => 'date',
        'effective_from' => 'date',
        'effective_to'   => 'date',
    ];

    public function staff() { return $this->belongsTo(Staff::class); }
    public function organization() { return $this->belongsTo(Organization::class); }
    public function position() { return $this->belongsTo(Position::class); }
    public function creator() { return $this->belongsTo(User::class, 'created_by'); }

    public function getTypeLabelAttribute(): string
    {
        return match ($this->assignment_type) {
            'dieu_dong'   => 'Điều động',
            'bo_nhiem'    => 'Bổ nhiệm',
            'kiem_nhiem'  => 'Kiêm nhiệm',
            'luan_chuyen' => 'Luân chuyển',
            'mien_nhiem'  => 'Miễn nhiệm',
            default       => $this->assignment_type,
        };
    }
}
