<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StaffRewardDiscipline extends Model
{
    protected $table = 'staff_rewards_disciplines';
    protected $fillable = [
        'staff_id', 'type', 'decision_number', 'decision_date',
        'content', 'effective_from', 'attachment_id', 'created_by',
    ];

    protected $casts = [
        'decision_date'  => 'date',
        'effective_from' => 'date',
    ];

    public function staff() { return $this->belongsTo(Staff::class); }
    public function attachment() { return $this->belongsTo(Attachment::class); }
    public function creator() { return $this->belongsTo(User::class, 'created_by'); }

    public function getTypeLabelAttribute(): string
    {
        return $this->type === 'khen_thuong' ? 'Khen thưởng' : 'Kỷ luật';
    }
}
