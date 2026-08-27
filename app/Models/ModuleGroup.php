<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ModuleGroup extends Model
{
    protected $fillable = ['module_id', 'code', 'name', 'icon', 'sort_order', 'is_active'];
    protected $casts = ['is_active' => 'boolean'];

    public function module()
    {
        return $this->belongsTo(Module::class);
    }

    public function menus()
    {
        return $this->hasMany(Menu::class)->orderBy('sort_order');
    }
}
