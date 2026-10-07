<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AdmissionRoundRobinTracker extends Model
{
    use HasFactory;

    protected $table = 'admission_round_robin_trackers';

    protected $fillable = [
        'last_assigned_user_index',
    ];
}
