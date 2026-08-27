<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Module extends Model
{
    protected $fillable = ['code', 'name', 'description', 'icon', 'color', 'route_prefix', 'sort_order', 'is_active'];
    protected $casts = ['is_active' => 'boolean'];

    public function groups()
    {
        return $this->hasMany(ModuleGroup::class)->orderBy('sort_order');
    }

    public function menus()
    {
        return $this->hasMany(Menu::class)->orderBy('sort_order');
    }

    public function users()
    {
        return $this->belongsToMany(User::class, 'user_modules')
            ->withPivot('valid_from', 'valid_until', 'granted_by')
            ->withTimestamps();
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}
