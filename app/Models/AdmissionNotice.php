<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class AdmissionNotice extends Model
{
    use HasFactory;

    protected $table = 'admission_notices';

    protected $fillable = [
        'candidate_id',
        'notice_number',
        'issue_date',
        'enrollment_deadline',
        'major_name',
        'degree_level',
        'study_duration',
        'campus_name',
        'total_estimate_fee',
        'verification_token',
        'status',
        'printed_at',
        'signer_name',
        'signer_title',
    ];

    protected $casts = [
        'issue_date' => 'date',
        'enrollment_deadline' => 'date',
        'total_estimate_fee' => 'decimal:2',
        'printed_at' => 'datetime',
    ];

    public function candidate()
    {
        return $this->belongsTo(AdmissionCandidate::class, 'candidate_id');
    }

    /**
     * Lấy cấu hình biểu phí & nội dung giấy báo theo ngành
     */
    public function getFeeConfigAttribute(): array
    {
        return AdmissionFee::getFeeConfigByMajor($this->major_name);
    }

    /**
     * Sinh số Giấy báo tự động: [Số]/GB-CDYHN-[Năm]
     */
    public static function generateNoticeNumber(): string
    {
        $year = date('Y');
        $count = self::whereYear('issue_date', $year)->count() + 1;
        $numStr = str_pad((string)$count, 3, '0', STR_PAD_LEFT);
        return "{$numStr}/GB-CDYHN-{$year}";
    }

    /**
     * Sinh token xác thực QR Code duy nhất
     */
    public static function generateVerificationToken(): string
    {
        return Str::random(32);
    }
}
