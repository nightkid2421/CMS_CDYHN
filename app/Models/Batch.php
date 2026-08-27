<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Batch extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'code', 'name', 'start_year', 'end_year', 'duration_years',
        'status', 'note', 'created_by',
    ];

    protected $casts = [
        'start_year' => 'integer',
        'end_year'   => 'integer',
    ];

    // ========== RELATIONSHIPS ==========

    public function classes() { return $this->hasMany(StudentClass::class); }
    public function students() { return $this->hasMany(Student::class); }
    public function creator() { return $this->hasMany(User::class, 'created_by'); }

    // ========== SCOPES ==========

    public function scopeActive($query) { return $query->whereIn('status', ['dang_tuyen', 'dang_hoc']); }
    public function scopeOfStatus($query, string $status) { return $query->where('status', $status); }

    // ========== HELPERS ==========

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'dang_tuyen'    => 'Đang tuyển sinh',
            'dang_hoc'      => 'Đang học',
            'da_tot_nghiep' => 'Đã tốt nghiệp',
            'dong'          => 'Đã đóng',
            default         => $this->status,
        };
    }

    public function getStatusColorAttribute(): string
    {
        return match ($this->status) {
            'dang_tuyen'    => 'status-info',
            'dang_hoc'      => 'status-active',
            'da_tot_nghiep' => 'status-success',
            'dong'          => 'status-disabled',
            default         => '',
        };
    }

    public function getStudentCountAttribute(): int { return $this->students()->count(); }
    public function getClassCountAttribute(): int { return $this->classes()->count(); }
}
