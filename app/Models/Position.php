<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Position extends Model
{
    use SoftDeletes;

    protected $fillable = ['code', 'name', 'group', 'status', 'sort_order'];

    public function staff()
    {
        return $this->hasMany(Staff::class);
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function getGroupLabelAttribute(): string
    {
        return match ($this->group) {
            'quan_ly' => 'Quản lý',
            'giang_vien' => 'Giảng viên',
            'nhan_vien' => 'Nhân viên',
            default => $this->group ?? '—',
        };
    }
}
