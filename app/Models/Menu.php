<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Menu extends Model
{
    protected $fillable = [
        'module_id', 'module_group_id', 'parent_id', 'title', 'icon',
        'route', 'url', 'permission', 'sort_order', 'is_active',
    ];
    protected $casts = ['is_active' => 'boolean'];

    public function module() { return $this->belongsTo(Module::class); }
    public function group() { return $this->belongsTo(ModuleGroup::class, 'module_group_id'); }
    public function parent() { return $this->belongsTo(Menu::class, 'parent_id'); }
    public function children() { return $this->hasMany(Menu::class, 'parent_id')->orderBy('sort_order'); }
    public function scopeActive($q) { return $q->where('is_active', true); }
    public function scopeRoots($q) { return $q->whereNull('parent_id'); }
}
