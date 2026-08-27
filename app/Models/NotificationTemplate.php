<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NotificationTemplate extends Model
{
    protected $fillable = [
        'event_type', 'title_template', 'body_template', 'notification_type',
        'channels', 'deadline_hours', 'escalation_enabled', 'groupable', 'is_active',
    ];
    protected $casts = ['channels' => 'array', 'escalation_enabled' => 'boolean', 'groupable' => 'boolean', 'is_active' => 'boolean'];
}
