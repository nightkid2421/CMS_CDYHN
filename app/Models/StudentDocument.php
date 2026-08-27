<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class StudentDocument extends Model
{
    protected $fillable = [
        'student_id', 'document_type_id', 'document_name', 'required',
        'submitted', 'submitted_date', 'expiry_date', 'attachment_id',
        'note', 'verified_by',
    ];
    protected $casts = ['required' => 'boolean', 'submitted' => 'boolean', 'submitted_date' => 'date', 'expiry_date' => 'date'];
    public function student() { return $this->belongsTo(Student::class); }
    public function attachment() { return $this->belongsTo(Attachment::class); }
    public function verifier() { return $this->belongsTo(User::class, 'verified_by'); }
}
