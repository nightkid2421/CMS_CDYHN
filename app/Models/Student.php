<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Student extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'student_code', 'first_name', 'last_name', 'full_name',
        'gender', 'birth_date', 'birth_place', 'id_number',
        'phone', 'email', 'address', 'permanent_address', 'photo',
        'ethnicity', 'religion', 'class_id', 'batch_id', 'admission_batch_id',
        'enrollment_date', 'campus_id', 'status',
        'created_by', 'updated_by',
    ];

    protected $casts = [
        'birth_date'      => 'date',
        'enrollment_date' => 'date',
    ];

    // ========== RELATIONSHIPS ==========

    /** Lớp học */
    public function studentClass() { return $this->belongsTo(StudentClass::class, 'class_id'); }

    /** Khóa học */
    public function batch() { return $this->belongsTo(Batch::class); }

    /** Lịch sử chuyển lớp/khóa */
    public function classHistory() { return $this->hasMany(StudentClassHistory::class)->orderByDesc('effective_date'); }

    public function contacts()
    {
        return $this->hasMany(StudentContact::class);
    }

    public function documents()
    {
        return $this->hasMany(StudentDocument::class);
    }

    public function decisions()
    {
        return $this->hasMany(StudentDecision::class)->orderByDesc('decision_date');
    }

    public function requests()
    {
        return $this->hasMany(StudentRequest::class)->orderByDesc('created_at');
    }

    public function conductScores()
    {
        return $this->hasMany(ConductScore::class);
    }

    public function policyObjects()
    {
        return $this->hasMany(StudentPolicyObject::class);
    }

    /** Tệp đính kèm (polymorphic) */
    public function attachments()
    {
        return $this->morphMany(Attachment::class, 'attachable');
    }

    public function creator() { return $this->belongsTo(User::class, 'created_by'); }

    // ========== QUERY SCOPES ==========

    public function scopeActive($query) { return $query->where('status', 'dang_hoc'); }

    public function scopeOfStatus($query, string $status) { return $query->where('status', $status); }

    public function scopeSearch($query, ?string $search)
    {
        if (!$search) return $query;
        return $query->where(function ($q) use ($search) {
            $q->where('full_name', 'like', "%{$search}%")
              ->orWhere('student_code', 'like', "%{$search}%")
              ->orWhere('phone', 'like', "%{$search}%")
              ->orWhere('email', 'like', "%{$search}%");
        });
    }

    // ========== HELPERS ==========

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'dang_hoc'       => 'Đang học',
            'bao_luu'        => 'Bảo lưu',
            'thoi_hoc'       => 'Thôi học',
            'dinh_chi'       => 'Đình chỉ',
            'tot_nghiep'     => 'Tốt nghiệp',
            'chuyen_truong'  => 'Chuyển trường',
            default          => $this->status,
        };
    }

    public function getStatusColorAttribute(): string
    {
        return match ($this->status) {
            'dang_hoc'   => 'status-active',
            'tot_nghiep' => 'status-success',
            'bao_luu'    => 'status-warning',
            'thoi_hoc', 'dinh_chi' => 'status-danger',
            default      => 'status-disabled',
        };
    }

    public function getGenderLabelAttribute(): string
    {
        return match ($this->gender) {
            'male' => 'Nam', 'female' => 'Nữ', default => 'Khác',
        };
    }

    /** Tỷ lệ hoàn thiện hồ sơ nhập học */
    public function getDocumentCompletionAttribute(): int
    {
        $total = $this->documents()->where('required', true)->count();
        if ($total === 0) return 100;
        $submitted = $this->documents()->where('required', true)->where('submitted', true)->count();
        return (int) round(($submitted / $total) * 100);
    }

    /** Tổng tỷ lệ miễn giảm */
    public function getExemptionRateAttribute(): int
    {
        $maxRate = $this->policyObjects()->where('verified', true)->max('exemption_rate');
        return $maxRate ?? 0;
    }
}
