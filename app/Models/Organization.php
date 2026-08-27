<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Organization extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'code', 'name', 'parent_id', 'type', 'head_staff_id',
        'phone', 'email', 'status', 'effective_from', 'effective_to', 'sort_order',
    ];

    protected $casts = [
        'effective_from' => 'date',
        'effective_to'   => 'date',
    ];

    // ========== RELATIONSHIPS ==========

    public function parent()
    {
        return $this->belongsTo(self::class, 'parent_id');
    }

    public function children()
    {
        return $this->hasMany(self::class, 'parent_id')->orderBy('sort_order');
    }

    /** Tất cả con cháu (recursive) */
    public function descendants()
    {
        return $this->children()->with('descendants');
    }

    public function head()
    {
        return $this->belongsTo(Staff::class, 'head_staff_id');
    }

    public function staff()
    {
        return $this->hasMany(Staff::class);
    }

    // ========== QUERY SCOPES ==========

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopeRoots($query)
    {
        return $query->whereNull('parent_id');
    }

    // ========== HELPERS ==========

    /** Tên loại đơn vị tiếng Việt */
    public function getTypeLabelAttribute(): string
    {
        return match ($this->type) {
            'truong'    => 'Trường',
            'khoa'      => 'Khoa',
            'phong'     => 'Phòng',
            'bo_mon'    => 'Bộ môn',
            'to_bo_mon' => 'Tổ bộ môn',
            'trung_tam' => 'Trung tâm',
            default     => 'Khác',
        };
    }

    /** Đường dẫn từ gốc (VD: Trường > Khoa Điều dưỡng > Bộ môn Nội) */
    public function getPathAttribute(): string
    {
        $parts = [$this->name];
        $current = $this;
        while ($current->parent) {
            $current = $current->parent;
            array_unshift($parts, $current->name);
        }
        return implode(' › ', $parts);
    }

    /** Đếm nhân sự đang làm việc */
    public function getActiveStaffCountAttribute(): int
    {
        return $this->staff()->where('status', 'dang_lam')->count();
    }
}
