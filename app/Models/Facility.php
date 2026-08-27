<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Facility extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'code', 'name', 'category', 'location', 'capacity', 'status',
        'specifications', 'purchase_date', 'purchase_price', 'current_condition',
        'assigned_to_org_id', 'note', 'created_by',
    ];

    protected $casts = [
        'specifications' => 'array',
        'purchase_date' => 'date',
        'purchase_price' => 'decimal:0',
    ];

    const CATEGORIES = [
        'phong_hoc' => 'Phòng học',
        'phong_thuc_hanh' => 'Phòng thực hành',
        'van_phong' => 'Văn phòng',
        'thiet_bi' => 'Thiết bị',
        'phuong_tien' => 'Phương tiện',
    ];

    const STATUSES = [
        'available' => 'Sẵn sàng',
        'in_use' => 'Đang sử dụng',
        'maintenance' => 'Bảo trì',
        'broken' => 'Hỏng',
    ];

    public function getCategoryLabelAttribute(): string { return self::CATEGORIES[$this->category] ?? $this->category; }
    public function getStatusLabelAttribute(): string { return self::STATUSES[$this->status] ?? $this->status; }

    public function assignedOrg() { return $this->belongsTo(Organization::class, 'assigned_to_org_id'); }
    public function maintenances() { return $this->hasMany(FacilityMaintenance::class)->orderByDesc('start_date'); }
    public function creator() { return $this->belongsTo(User::class, 'created_by'); }

    public function scopeOfCategory($q, $cat) { return $q->where('category', $cat); }
    public function scopeAvailable($q) { return $q->where('status', 'available'); }
}
