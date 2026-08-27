<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class StudentPolicyObject extends Model
{
    protected $fillable = [
        'student_id', 'policy_object_id', 'policy_name', 'verified',
        'verified_by', 'verified_at', 'attachment_id', 'exemption_rate',
    ];
    protected $casts = ['verified' => 'boolean', 'verified_at' => 'datetime'];

    public function student() { return $this->belongsTo(Student::class); }
    public function verifier() { return $this->belongsTo(User::class, 'verified_by'); }
    public function attachment() { return $this->belongsTo(Attachment::class); }
}
