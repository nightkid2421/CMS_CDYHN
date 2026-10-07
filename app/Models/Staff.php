<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Staff extends Model
{
    use SoftDeletes;

    protected $table = 'staff';

    protected $fillable = [
        'staff_code', 'user_id', 'first_name', 'last_name', 'full_name',
        'gender', 'birth_date', 'birth_place', 'id_number', 'id_issue_date',
        'id_issue_place', 'phone', 'email', 'address', 'permanent_address',
        'photo', 'staff_type', 'education_level', 'academic_rank',
        'specialization', 'organization_id', 'position_id', 'status',
        'joined_date', 'left_date', 'note', 'created_by', 'updated_by',
        'google_drive_folder_id', 'google_drive_folder_url',
    ];

    protected $casts = [
        'birth_date'    => 'date',
        'id_issue_date' => 'date',
        'joined_date'   => 'date',
        'left_date'     => 'date',
    ];

    // ========== RELATIONSHIPS ==========

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function organization()
    {
        return $this->belongsTo(Organization::class);
    }

    public function position()
    {
        return $this->belongsTo(Position::class);
    }

    public function assignments()
    {
        return $this->hasMany(StaffAssignment::class)->orderByDesc('effective_from');
    }

    public function documents()
    {
        return $this->hasMany(StaffDocument::class);
    }

    public function contracts()
    {
        return $this->hasMany(Contract::class)->orderByDesc('start_date');
    }

    public function rewardsDisciplines()
    {
        return $this->hasMany(StaffRewardDiscipline::class)->orderByDesc('decision_date');
    }

    /** Lịch dạy theo tuần (module ĐT) */
    public function weeklySchedules()
    {
        return $this->hasMany(WeeklySchedule::class, 'teacher_id');
    }

    /**
     * Kiểm tra GV có bị trùng lịch không
     * @return array Danh sách lịch trùng [{class_name, subject_name, room}]
     */
    public function getConflicts(string $weekStartDate, int $dayOfWeek, string $session, ?int $excludeId = null): array
    {
        $query = $this->weeklySchedules()
            ->where('week_start_date', $weekStartDate)
            ->where('day_of_week', $dayOfWeek)
            ->where('session', $session)
            ->with(['studentClass', 'subject']);

        if ($excludeId) {
            $query->where('id', '!=', $excludeId);
        }

        return $query->get()->map(function ($ws) {
            return [
                'id' => $ws->id,
                'class_name' => $ws->studentClass->name ?? '?',
                'subject_name' => $ws->subject->name ?? '?',
                'room' => $ws->room,
            ];
        })->toArray();
    }

    /** Tệp đính kèm (polymorphic) */
    public function attachments()
    {
        return $this->morphMany(Attachment::class, 'attachable');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    // ========== QUERY SCOPES ==========

    public function scopeActive($query)
    {
        return $query->where('status', 'dang_lam');
    }

    public function scopeOfType($query, string $type)
    {
        return $query->where('staff_type', $type);
    }

    public function scopeTeachers($query)
    {
        return $query->whereIn('staff_type', ['co_huu', 'thinh_giang']);
    }

    // ========== HELPERS ==========

    /** Trạng thái tiếng Việt */
    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'dang_lam' => 'Đang làm việc',
            'nghi_viec' => 'Nghỉ việc',
            'nghi_huu' => 'Nghỉ hưu',
            'luu_tru' => 'Lưu trữ',
            default => $this->status,
        };
    }

    /** Loại nhân sự tiếng Việt */
    public function getStaffTypeLabelAttribute(): string
    {
        return match ($this->staff_type) {
            'co_huu' => 'GV cơ hữu',
            'thinh_giang' => 'GV thỉnh giảng',
            'nhan_vien' => 'Cán bộ NV',
            default => $this->staff_type,
        };
    }

    /** Giới tính tiếng Việt */
    public function getGenderLabelAttribute(): string
    {
        return match ($this->gender) {
            'male' => 'Nam',
            'female' => 'Nữ',
            default => 'Khác',
        };
    }

    /** Hợp đồng hiện tại */
    public function getCurrentContractAttribute()
    {
        return $this->contracts()->where('status', 'active')->first();
    }

    /** Kiểm tra HĐ sắp hết hạn (30 ngày) */
    public function hasExpiringContract(int $days = 30): bool
    {
        return $this->contracts()
            ->where('status', 'active')
            ->whereNotNull('end_date')
            ->where('end_date', '<=', now()->addDays($days))
            ->where('end_date', '>=', now())
            ->exists();
    }

    /** Kiểm tra có chứng chỉ sắp hết hạn */
    public function hasExpiringDocuments(int $days = 30): bool
    {
        return $this->documents()
            ->where('status', 'active')
            ->whereNotNull('expiry_date')
            ->where('expiry_date', '<=', now()->addDays($days))
            ->where('expiry_date', '>=', now())
            ->exists();
    }
}
