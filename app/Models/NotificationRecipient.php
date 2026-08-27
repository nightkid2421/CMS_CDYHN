<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NotificationRecipient extends Model
{
    protected $fillable = [
        'notification_id', 'user_id', 'read_at', 'resolved_at',
        'escalation_level', 'escalated_at',
    ];
    protected $casts = [
        'read_at' => 'datetime', 'resolved_at' => 'datetime', 'escalated_at' => 'datetime',
    ];
    public function notification() { return $this->belongsTo(Notification::class); }
    public function user() { return $this->belongsTo(User::class); }
    public function scopeUnread($q) { return $q->whereNull('read_at'); }
    public function scopeUnresolved($q) { return $q->whereNull('resolved_at'); }
}
