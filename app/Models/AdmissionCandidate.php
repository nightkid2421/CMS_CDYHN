<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class AdmissionCandidate extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'admission_candidates';

    protected $fillable = [
        'candidate_code',
        'assigned_user_id',
        'assigned_at',
        'assigned_by',
        'full_name',
        'gender',
        'birth_date',
        'id_number',
        'phone',
        'email',
        'province',
        'district',
        'address',
        'permanent_address',
        'high_school',
        'graduation_year',
        'major_code',
        'major_name',
        'campus_name',
        'training_system',
        'admission_type',
        'crm_status',
        'call_attempts_count',
        'next_followup_at',
        're_register_count',
        'last_re_registered_at',
        'channel_source',
        'sheet_row_hash',
        'notes',
        'application_fee_paid',
        'application_fee_amount',
        'application_fee_paid_at',
        'application_fee_method',
        'application_fee_receipt_no',
        'application_fee_collector_id',
        'application_fee_note',
        'created_by',
    ];

    protected $casts = [
        'birth_date' => 'date',
        'assigned_at' => 'datetime',
        'next_followup_at' => 'datetime',
        'last_re_registered_at' => 'datetime',
        'application_fee_paid' => 'boolean',
        'application_fee_amount' => 'decimal:2',
        'application_fee_paid_at' => 'datetime',
        'call_attempts_count' => 'integer',
        're_register_count' => 'integer',
    ];

    // Các trạng thái CRM Telesale chuẩn Y Dược
    const STATUS_MOI_TIEP_NHAN = 'moi_tiep_nhan';
    const STATUS_DANG_LIEN_HE = 'dang_lien_he';
    const STATUS_DANG_TU_VAN = 'dang_tu_van';
    const STATUS_HEN_NOP_HO_SO = 'hen_nop_ho_so';
    const STATUS_DA_NOP_HO_SO = 'da_nop_ho_so';
    const STATUS_DA_TRUNG_TUYEN = 'da_trung_tuyen';
    const STATUS_TU_CHOI = 'tu_choi';

    public static function getCrmStatusLabels(): array
    {
        return [
            self::STATUS_MOI_TIEP_NHAN => 'Mới tiếp nhận (Chưa gọi)',
            self::STATUS_DANG_LIEN_HE => 'Đang liên hệ / Chưa nghe máy',
            self::STATUS_DANG_TU_VAN => 'Đang tư vấn / Quan tâm cao',
            self::STATUS_HEN_NOP_HO_SO => 'Hẹn nộp hồ sơ / Tham quan trường',
            self::STATUS_DA_NOP_HO_SO => 'Đã nộp hồ sơ xét tuyển',
            self::STATUS_DA_TRUNG_TUYEN => 'Đã trúng tuyển & Nhập học',
            self::STATUS_TU_CHOI => 'Từ chối / Sai số / Không nhu cầu',
        ];
    }

    public function getCrmStatusLabelAttribute(): string
    {
        return self::getCrmStatusLabels()[$this->crm_status] ?? $this->crm_status;
    }

    public function getCrmStatusBadgeAttribute(): string
    {
        return match ($this->crm_status) {
            self::STATUS_MOI_TIEP_NHAN => '<span class="badge badge-info"><i class="fa-solid fa-sparkles me-1"></i>Mới tiếp nhận</span>',
            self::STATUS_DANG_LIEN_HE => '<span class="badge badge-warning"><i class="fa-solid fa-phone-volume me-1"></i>Đang liên hệ</span>',
            self::STATUS_DANG_TU_VAN => '<span class="badge badge-primary"><i class="fa-solid fa-comments me-1"></i>Đang tư vấn</span>',
            self::STATUS_HEN_NOP_HO_SO => '<span class="badge badge-secondary" style="background:#8b5cf6;"><i class="fa-solid fa-calendar-check me-1"></i>Hẹn nộp hồ sơ</span>',
            self::STATUS_DA_NOP_HO_SO => '<span class="badge badge-info" style="background:#0ea5e9;"><i class="fa-solid fa-file-signature me-1"></i>Đã nộp hồ sơ</span>',
            self::STATUS_DA_TRUNG_TUYEN => '<span class="badge badge-success"><i class="fa-solid fa-graduation-cap me-1"></i>Trúng tuyển & Nhập học</span>',
            self::STATUS_TU_CHOI => '<span class="badge badge-danger"><i class="fa-solid fa-ban me-1"></i>Từ chối / Sai số</span>',
            default => '<span class="badge badge-secondary">' . e($this->crm_status) . '</span>',
        };
    }

    /**
     * Scope phân quyền xem Lead:
     * - Trưởng phòng/SuperAdmin: Thấy tất cả
     * - Tư vấn viên (TV01 -> TV20): CHỈ THẤY LEAD CỦA CHÍNH MÌNH
     */
    public function scopeForUser($query, ?User $user = null)
    {
        $user = $user ?? auth()->user();
        if (!$user) {
            return $query;
        }

        // Nếu là SuperAdmin hoặc Trưởng phòng Tuyển sinh -> thấy toàn bộ
        if ($user->isSuperAdmin() || $user->hasRole('admin_tuyen_sinh') || $user->username === 'tuyensinh.tp') {
            return $query;
        }

        // Tư vấn viên chỉ thấy các Lead được gán cho tài khoản của mình
        return $query->where('assigned_user_id', $user->id);
    }

    /**
     * Sinh mã Thí sinh tự động (TS2026xxxx)
     */
    public static function generateCandidateCode(): string
    {
        $year = date('Y');
        $prefix = 'TS' . $year;
        $latest = self::withTrashed()
            ->where('candidate_code', 'LIKE', "{$prefix}%")
            ->orderBy('id', 'desc')
            ->first();

        if ($latest && preg_match('/TS' . $year . '(\d{4,6})/', $latest->candidate_code, $matches)) {
            $nextNumber = intval($matches[1]) + 1;
        } else {
            $nextNumber = 1;
        }

        return $prefix . str_pad((string)$nextNumber, 4, '0', STR_PAD_LEFT);
    }

    /**
     * Chuẩn hóa số điện thoại về 10 chữ số
     */
    public static function normalizePhone(?string $phone): string
    {
        if (empty($phone)) {
            return '';
        }
        $cleaned = preg_replace('/[^\d]/', '', $phone);
        if (str_starts_with($cleaned, '84') && strlen($cleaned) >= 11) {
            $cleaned = '0' . substr($cleaned, 2);
        } elseif (strlen($cleaned) === 9 && in_array($cleaned[0], ['3', '5', '7', '8', '9'])) {
            $cleaned = '0' . $cleaned;
        }
        return $cleaned;
    }

    /**
     * Chuẩn hóa Họ và tên tiếng Việt viết hoa chữ cái đầu
     */
    public static function normalizeName(?string $name): string
    {
        if (empty($name)) {
            return '';
        }
        $name = mb_strtolower(trim(preg_replace('/\s+/u', ' ', $name)), 'UTF-8');
        return mb_convert_case($name, MB_CASE_TITLE, 'UTF-8');
    }

    // Quan hệ Eloquent
    public function assignedUser()
    {
        return $this->belongsTo(User::class, 'assigned_user_id');
    }

    public function assignedBy()
    {
        return $this->belongsTo(User::class, 'assigned_by');
    }

    public function interactions()
    {
        return $this->hasMany(AdmissionInteraction::class, 'candidate_id')->orderBy('created_at', 'desc');
    }

    public function score()
    {
        return $this->hasOne(AdmissionScore::class, 'candidate_id');
    }

    public function documents()
    {
        return $this->hasMany(AdmissionDocument::class, 'candidate_id');
    }

    public function notice()
    {
        return $this->hasOne(AdmissionNotice::class, 'candidate_id');
    }

    public function fee()
    {
        return $this->hasOne(AdmissionFee::class, 'candidate_id');
    }

    public function admissionFee()
    {
        return $this->hasOne(AdmissionFee::class, 'candidate_id');
    }

    public function student()
    {
        return $this->hasOneThrough(Student::class, AdmissionFee::class, 'candidate_id', 'id', 'id', 'student_id');
    }

    public function applicationFeeCollector()
    {
        return $this->belongsTo(User::class, 'application_fee_collector_id');
    }

    /**
     * Sinh số biên lai Lệ phí xét tuyển: LPXT2026-xxxxx
     */
    public static function generateAppFeeReceiptNumber(): string
    {
        $year = date('Y');
        $prefix = 'LPXT' . $year . '-';
        $count = self::where('application_fee_paid', true)->whereYear('application_fee_paid_at', $year)->count() + 1;
        return $prefix . str_pad((string)$count, 5, '0', STR_PAD_LEFT);
    }

    /**
     * Cú pháp nội dung chuyển khoản chuẩn: [HO TEN KHONG DAU] [NGAY SINH/SDT] NOP LPXT
     */
    public function getApplicationFeeTransferContent(): string
    {
        $nameNoSign = strtoupper(\App\Services\QrCodeService::removeVietnameseAccents($this->full_name));
        $dobOrPhone = $this->birth_date ? $this->birth_date->format('dmY') : ($this->phone ? preg_replace('/[^\d]/', '', $this->phone) : $this->candidate_code);
        $phoneStr = $this->phone ? '+' . preg_replace('/[^\d]/', '', $this->phone) : '';
        
        if (!empty($phoneStr) && $this->birth_date) {
            return "{$nameNoSign} {$dobOrPhone} {$phoneStr} NOP LPXT";
        }
        return "{$nameNoSign} {$dobOrPhone} NOP LPXT";
    }

    /**
     * URL mã VietQR MB Bank thanh toán Lệ phí xét tuyển 30k
     */
    public function getVietQrUrl(): string
    {
        return \App\Services\QrCodeService::generateVietQrUrl($this->getApplicationFeeTransferContent(), 30000);
    }

    /**
     * Cú pháp nội dung chuyển khoản học phí chuẩn theo quy định:
     * Hocphi_mã SV_tên SV_ngày sinh_Ngành
     */
    public function getTuitionTransferContent(): string
    {
        // Ưu tiên MSSV nếu đã liên kết hồ sơ SV chính thức, ngược lại dùng mã thí sinh
        $code = $this->student?->student_code ?: ($this->candidate_code ?: ('TS' . $this->id));

        // Tên không dấu để tương thích 100% các ngân hàng
        $cleanName = \Illuminate\Support\Str::ascii($this->full_name);
        $cleanName = preg_replace('/[^A-Za-z0-9 ]/', '', $cleanName);
        $cleanName = trim(preg_replace('/\s+/', ' ', $cleanName));

        // Ngày sinh định dạng ddmmyyyy
        $dob = $this->birth_date ? $this->birth_date->format('dmY') : '01012008';

        // Ngành học viết gọn không dấu
        $major = $this->major_name ?: ($this->major_code ?: 'YHN');
        $cleanMajor = \Illuminate\Support\Str::ascii($major);
        $cleanMajor = preg_replace('/[^A-Za-z0-9]/', '', $cleanMajor);

        return "Hocphi_{$code}_{$cleanName}_{$dob}_{$cleanMajor}";
    }

    public function getTransferContent(): string
    {
        return $this->getTuitionTransferContent();
    }
}
