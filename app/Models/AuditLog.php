<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AuditLog extends Model
{
    public $timestamps = false;
    protected $fillable = [
        'user_id', 'user_name', 'action', 'module', 'entity_type',
        'entity_id', 'description', 'old_values', 'new_values',
        'ip_address', 'user_agent', 'url', 'created_at',
    ];
    protected $casts = [
        'old_values' => 'array',
        'new_values' => 'array',
        'created_at' => 'datetime',
    ];

    public function user() { return $this->belongsTo(User::class); }

    /** Ghi log nhanh */
    public static function log(string $action, ?string $module = null, array $data = []): self
    {
        $user = auth()->user();
        return static::create(array_merge([
            'user_id' => $user?->id,
            'user_name' => $user?->full_name,
            'action' => $action,
            'module' => $module,
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
            'url' => request()->fullUrl(),
            'created_at' => now(),
        ], $data));
    }
}
