<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class StudentClass extends Model
{
    use SoftDeletes;
    protected $table = 'student_classes';

    protected $fillable = [
        'code', 'name', 'batch_id', 'organization_id', 'training_program_id',
        'class_group', 'parent_class_id', 'homeroom_teacher_id', 'capacity',
        'training_program', 'status', 'sort_order', 'note', 'created_by',
    ];

    // ========== RELATIONSHIPS ==========

    /** Khóa học */
    public function batch() { return $this->belongsTo(Batch::class); }

    /** Khoa/Phòng */
    public function organization() { return $this->belongsTo(Organization::class); }

    /** GVCN */
    public function homeroomTeacher() { return $this->belongsTo(Staff::class, 'homeroom_teacher_id'); }

    /** CTĐT */
    public function trainingProgramModel() { return $this->belongsTo(TrainingProgram::class, 'training_program_id'); }

    /** Sinh viên thuộc lớp */
    public function students() { return $this->hasMany(Student::class, 'class_id'); }

    /** Lớp cha (nếu là nhóm A, B, C...) */
    public function parentClass() { return $this->belongsTo(self::class, 'parent_class_id'); }

    /** Các nhóm con (A, B, C...) */
    public function groups() { return $this->hasMany(self::class, 'parent_class_id')->orderBy('class_group'); }

    public function creator() { return $this->belongsTo(User::class, 'created_by'); }

    // ========== SCOPES ==========

    public function scopeActive($query) { return $query->where('status', 'active'); }
    public function scopeMainClasses($query) { return $query->whereNull('parent_class_id'); }
    public function scopeOfBatch($query, $batchId) { return $query->where('batch_id', $batchId); }

    // ========== HELPERS ==========

    /** Tên ngành đào tạo */
    public function getMajorNameAttribute(): string
    {
        return $this->trainingProgramModel?->name ?? $this->training_program ?? $this->organization?->name ?? 'Chưa xác định';
    }

    /** Tên hiển thị đầy đủ: "Điều dưỡng K24A (Nhóm A)" */
    public function getDisplayNameAttribute(): string
    {
        $name = $this->name;
        if ($this->class_group) {
            $name .= " (Nhóm {$this->class_group})";
        }
        return $name;
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'active'    => 'Đang hoạt động',
            'graduated' => 'Đã tốt nghiệp',
            'closed'    => 'Đã đóng',
            default     => $this->status,
        };
    }

    public function getStatusColorAttribute(): string
    {
        return match ($this->status) {
            'active'    => 'status-active',
            'graduated' => 'status-success',
            'closed'    => 'status-disabled',
            default     => '',
        };
    }

    /** Số SV hiện tại */
    public function getStudentCountAttribute(): int
    {
        // Nếu là lớp chính, đếm cả SV ở nhóm con
        if (!$this->parent_class_id) {
            $groupIds = $this->groups()->pluck('id')->toArray();
            return Student::whereIn('class_id', array_merge([$this->id], $groupIds))
                         ->where('status', 'dang_hoc')
                         ->count();
        }
        return $this->students()->where('status', 'dang_hoc')->count();
    }

    /** Tổng tất cả SV (kể cả đã TN, thôi học) */
    public function getTotalStudentCountAttribute(): int
    {
        if (!$this->parent_class_id) {
            $groupIds = $this->groups()->pluck('id')->toArray();
            return Student::whereIn('class_id', array_merge([$this->id], $groupIds))->count();
        }
        return $this->students()->count();
    }

    /** Tỷ lệ sĩ số / sức chứa */
    public function getOccupancyRateAttribute(): ?int
    {
        if (!$this->capacity) return null;
        return (int) round(($this->student_count / $this->capacity) * 100);
    }

    /** Kiểm tra còn chỗ không */
    public function hasAvailableSlot(): bool
    {
        if (!$this->capacity) return true;
        return $this->student_count < $this->capacity;
    }

    /** Kiểm tra có phải lớp cha */
    public function isMainClass(): bool { return $this->parent_class_id === null; }

    /** Kiểm tra có phải nhóm con */
    public function isGroup(): bool { return $this->parent_class_id !== null; }
}
