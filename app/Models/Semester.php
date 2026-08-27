<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Semester extends Model
{
    use HasFactory;

    protected $fillable = [
        'academic_year_id', 'code', 'name',
        'start_date', 'end_date', 'is_current', 'status',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'is_current' => 'boolean',
    ];

    // ──── Accessors ────
    public function getStatusLabelAttribute(): string
    {
        return match($this->status) {
            'active' => 'Đang diễn ra',
            'closed' => 'Đã kết thúc',
            default => $this->status,
        };
    }

    public function getDisplayNameAttribute(): string
    {
        $yearName = $this->academicYear?->code ?? '';
        return "{$this->name}" . ($yearName ? " ({$yearName})" : '');
    }

    // ──── Relationships ────
    public function academicYear()
    {
        return $this->belongsTo(\Illuminate\Database\Eloquent\Model::class, 'academic_year_id', 'id')
            ->from('academic_years');
    }

    public function classSubjects()
    {
        return $this->hasMany(ClassSubject::class);
    }

    // ──── Scopes ────
    public function scopeCurrent($query)
    {
        return $query->where('is_current', true);
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    /**
     * Lấy academic_year object từ DB (vì không có model riêng)
     */
    public function getAcademicYearAttribute()
    {
        if (!$this->academic_year_id) return null;
        return DB::table('academic_years')->find($this->academic_year_id);
    }
}
