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
        // Trường bổ sung theo chuẩn Excel K26
        'hamlet', 'ward', 'province',
        'high_school', 'admission_area', 'priority_object',
        'admission_exam_group', 'exam_score_1', 'exam_score_2', 'exam_score_3', 'exam_total_score',
        'note',
        'father_name', 'father_phone', 'mother_name', 'mother_phone',
        'doc_admission_notice', 'doc_curriculum_vitae', 'doc_exam_registration', 'doc_id_card', 'doc_high_school_diploma', 'doc_high_school_transcript',
        'google_drive_folder_id', 'google_drive_folder_url',
        'created_by', 'updated_by',
    ];

    protected $casts = [
        'birth_date'       => 'date',
        'enrollment_date'  => 'date',
        'exam_score_1'     => 'float',
        'exam_score_2'     => 'float',
        'exam_score_3'     => 'float',
        'exam_total_score' => 'float',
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

    /** Kỷ luật sinh viên */
    public function disciplineRecords()
    {
        return $this->hasMany(DisciplineRecord::class)->orderByDesc('decision_date');
    }

    /** Khen thưởng sinh viên */
    public function rewards()
    {
        return $this->hasMany(Reward::class)->orderByDesc('decision_date');
    }

    /** Quan hệ công nợ sinh viên */
    public function debts()
    {
        return $this->hasMany(StudentDebt::class);
    }

    /** Quan hệ thu dịch vụ */
    public function serviceFees()
    {
        return $this->hasMany(ServiceFee::class);
    }

    /**
     * Địa chỉ sinh viên 2 cấp chuẩn hóa: Xã, Phường / Thành phố, Tỉnh
     */
    public function getFormattedAddressAttribute(): string
    {
        $parts = array_filter([$this->ward, $this->province]);
        if (!empty($parts)) {
            return implode(', ', $parts);
        }
        return $this->permanent_address ?: ($this->address ?: '—');
    }

    /**
     * Cú pháp nội dung chuyển khoản chuẩn theo quy định:
     * Hocphi_mã SV_tên SV_ngày sinh_Ngành
     */
    public function getTransferContent($semesterNumber = null): string
    {
        $code = $this->student_code ?: 'SV';
        $cleanName = \Illuminate\Support\Str::ascii($this->full_name);
        $cleanName = preg_replace('/[^A-Za-z0-9 ]/', '', $cleanName);
        $cleanName = trim(preg_replace('/\s+/', ' ', $cleanName));
        $dob = $this->birth_date ? $this->birth_date->format('dmY') : '01012000';
        $major = $this->studentClass?->major_name ?: ($this->batch?->name ?: 'YHN');
        $cleanMajor = \Illuminate\Support\Str::ascii($major);
        $cleanMajor = preg_replace('/[^A-Za-z0-9]/', '', $cleanMajor);
        $prefix = "Hocphi";
        return "{$prefix}_{$code}_{$cleanName}_{$dob}_{$cleanMajor}";
    }

    /**
     * Nội dung hiển thị có dấu để xem và đối soát
     */
    public function getTransferContentDisplay($semesterNumber = null): string
    {
        $code = $this->student_code ?: 'SV';
        $name = $this->full_name;
        $dob = $this->birth_date ? $this->birth_date->format('d/m/Y') : '';
        $major = $this->studentClass?->major_name ?: 'Y Dược';
        $prefix = $semesterNumber ? "Học phí Kỳ {$semesterNumber}" : "Học phí";
        return "{$prefix} - {$code} - {$name} - {$dob} - {$major}";
    }

    /**
     * Đồng bộ thông tin Bố, Mẹ vào bảng student_contacts và giấy tờ vào student_documents
     */
    public function syncContactsAndDocuments(): void
    {
        // 1. Phụ huynh: Bố
        if (!empty($this->father_name)) {
            StudentContact::updateOrCreate(
                ['student_id' => $this->id, 'relationship' => 'Bố'],
                [
                    'name'       => $this->father_name,
                    'phone'      => $this->father_phone,
                    'is_primary' => true,
                ]
            );
        }

        // Phụ huynh: Mẹ
        if (!empty($this->mother_name)) {
            StudentContact::updateOrCreate(
                ['student_id' => $this->id, 'relationship' => 'Mẹ'],
                [
                    'name'       => $this->mother_name,
                    'phone'      => $this->mother_phone,
                    'is_primary' => empty($this->father_name),
                ]
            );
        }

        // 2. Hồ sơ giấy tờ
        $docs = [
            'Giấy báo nhập học' => $this->doc_admission_notice,
            'Sơ yếu lý lịch' => $this->doc_curriculum_vitae,
            'Phiếu đăng ký dự tuyển' => $this->doc_exam_registration,
            'Bản sao CCCD' => $this->doc_id_card,
            'Bằng tốt nghiệp THPT (hoặc CNTN)' => $this->doc_high_school_diploma,
            'Học bạ THPT' => $this->doc_high_school_transcript,
        ];

        foreach ($docs as $docName => $status) {
            if ($status !== null && $status !== '') {
                $isSubmitted = !in_array(trim(strval($status)), ['0', 'chua_nop', 'Chưa nộp', '']);
                StudentDocument::updateOrCreate(
                    ['student_id' => $this->id, 'document_name' => $docName],
                    [
                        'required'       => true,
                        'submitted'      => $isSubmitted,
                        'submitted_date' => $isSubmitted ? now() : null,
                        'note'           => strval($status),
                    ]
                );
            }
        }
    }
}

