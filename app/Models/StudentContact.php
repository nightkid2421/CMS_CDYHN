<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class StudentContact extends Model
{
    protected $fillable = ['student_id', 'relationship', 'name', 'phone', 'address', 'is_primary'];
    protected $casts = ['is_primary' => 'boolean'];
    public function student() { return $this->belongsTo(Student::class); }
}
