<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    use HasUuids;
    protected $keyType = 'string';
    public $incrementing = false;
    protected $fillable = [
        'type', 'title', 'body', 'link', 'module_source', 'module_target',
        'event_type', 'data', 'group_key', 'group_count', 'campus_id',
    ];
    protected $casts = ['data' => 'array'];
    public function recipients() { return $this->hasMany(NotificationRecipient::class); }
}
