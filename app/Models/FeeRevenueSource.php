<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FeeRevenueSource extends Model
{
    use HasFactory;

    protected $table = 'fee_revenue_sources';

    protected $fillable = [
        'code',
        'name',
        'type',
        'description',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];

    public function catalogs()
    {
        return $this->hasMany(FeeCatalog::class, 'source_id');
    }
}
