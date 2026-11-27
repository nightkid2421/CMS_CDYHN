<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AdmissionFee extends Model
{
    use HasFactory;

    protected $table = 'admission_fees';

    protected $fillable = [
        'candidate_id',
        'student_id',
        'receipt_number',
        'tuition_receipt_number',
        'other_fee_receipt_number',
        'tuition_fee',
        'tuition_paid',
        'tuition_paid_at',
        'tuition_payment_method',
        'material_fee',
        'admission_fee',
        'student_card_fee',
        'health_check_fee',
        'practice_uniform_fee',
        'uniform_fee',
        'insurance_fee',
        'other_fee_paid',
        'other_fee_paid_at',
        'other_fee_payment_method',
        'discount_amount',
        'total_paid',
        'payment_method',
        'payment_date',
        'collector_user_id',
        'status',
        'note',
    ];

    protected $casts = [
        'payment_date' => 'datetime',
        'tuition_paid' => 'boolean',
        'tuition_paid_at' => 'datetime',
        'other_fee_paid' => 'boolean',
        'other_fee_paid_at' => 'datetime',
        'tuition_fee' => 'decimal:2',
        'material_fee' => 'decimal:2',
        'admission_fee' => 'decimal:2',
        'student_card_fee' => 'decimal:2',
        'health_check_fee' => 'decimal:2',
        'practice_uniform_fee' => 'decimal:2',
        'uniform_fee' => 'decimal:2',
        'insurance_fee' => 'decimal:2',
        'discount_amount' => 'decimal:2',
        'total_paid' => 'decimal:2',
    ];

    public function getOtherFeesPaidAtAttribute()
    {
        return $this->attributes['other_fee_paid_at'] ?? null;
    }

    public function getTuitionAmountAttribute()
    {
        return $this->attributes['tuition_fee'] ?? 0;
    }

    public function getOtherFeesAmountAttribute()
    {
        return (float)($this->attributes['material_fee'] ?? 0)
            + (float)($this->attributes['admission_fee'] ?? 0)
            + (float)($this->attributes['student_card_fee'] ?? 0)
            + (float)($this->attributes['health_check_fee'] ?? 0)
            + (float)($this->attributes['practice_uniform_fee'] ?? 0)
            + (float)($this->attributes['uniform_fee'] ?? 0)
            + (float)($this->attributes['insurance_fee'] ?? 0);
    }

    public function candidate()
    {
        return $this->belongsTo(AdmissionCandidate::class, 'candidate_id');
    }

    public function student()
    {
        return $this->belongsTo(Student::class, 'student_id');
    }

    public function collector()
    {
        return $this->belongsTo(User::class, 'collector_user_id');
    }

    /**
     * Danh sách 5 ngành đào tạo chính quy chuẩn của Nhà trường
     */
    public static function getAllMajors(): array
    {
        return [
            'Y sĩ đa khoa',
            'Điều dưỡng',
            'Dược',
            'Chăm sóc sắc đẹp',
            'Y học cổ truyền',
        ];
    }

    /**
     * Quy định thu các khoản kinh phí và mẫu giấy báo theo 5 ngành (Khóa 2026-2029)
     */
    public static function getFeeConfigByMajor(?string $major): array
    {
        $majorClean = trim($major ?? '');
        $majorNormalized = mb_strtolower($majorClean, 'UTF-8');

        // Nhóm 2: Chăm sóc sắc đẹp, Y học cổ truyền (Học phí 1.950.000đ/tháng x 5 tháng = 9.750.000đ, Tổng 12.600.000đ)
        if (str_contains($majorNormalized, 'sắc đẹp') || str_contains($majorNormalized, 'sac dep') || 
            str_contains($majorNormalized, 'cổ truyền') || str_contains($majorNormalized, 'co truyen')) {
            
            $isSacDep = str_contains($majorNormalized, 'sắc đẹp') || str_contains($majorNormalized, 'sac dep');
            $canonicalMajor = $isSacDep ? 'Chăm sóc sắc đẹp' : 'Y học cổ truyền';

            return [
                'major_name' => $majorClean ?: $canonicalMajor,
                'canonical_major' => $canonicalMajor,
                'group_type' => 'cssd_yhct',
                'group_name' => 'Chăm sóc sắc đẹp, Y học cổ truyền',
                'monthly_rate' => 1950000,
                'tuition_fee' => 9750000, // 1.950.000đ/tháng x 05 tháng
                'material_fee' => 1000000, // Tài liệu học tập đợt 1 (cả khóa 2 đợt)
                'admission_fee' => 150000, // Lệ phí nhập học, lệ phí hồ sơ
                'student_card_fee' => 50000, // Thẻ sinh viên
                'health_check_fee' => 200000, // Lệ phí Khám sức khoẻ
                'uniform_combo_fee' => 600000, // Áo đồng phục (Mùa Hè, Mùa Đông + Trang phục thực hành)
                'practice_uniform_fee' => 200000,
                'summer_uniform_fee' => 150000,
                'winter_uniform_fee' => 250000,
                'uniform_fee' => 400000,
                'insurance_fee' => 850000, // Bảo hiểm Y tế năm học 2026 - 2027 (tạm thu 15 tháng)
                'other_fees_total' => 2850000, // 1.000.000 + 150.000 + 50.000 + 200.000 + 600.000 + 850.000 = 2.850.000đ
                'total_fee' => 12600000, // 9.750.000 + 2.850.000 = 12.600.000đ
                'semester_2_fee' => 10750000,
                
                // Mẫu giấy báo trúng tuyển riêng biệt
                'condition_note' => '(Điều kiện nhập học: Thí sinh đã được công nhận tốt nghiệp THPT).',
                'enrollment_time_text' => '08h00 ngày 19/8/2026.',
                'enrollment_deadline_date' => '2026-08-19',
                'hoc_ba_note' => '- 02 Bản sao công chứng Học bạ THPT (GDTX);',
                'photo_note' => '- 02 bản sao công chứng Căn cước công dân; 02 ảnh 2x3 và 02 ảnh 3x4;',
                'uniform_label' => '- Áo đồng phục (Mùa Hè, Mùa Đông + Trang phục thực hành):',
                'has_tuition_subsidy' => false,
                'subsidy_text' => '',
                'resign_note' => '- Giấy báo có giá trị trong 15 ngày kể từ ngày nhập học; Sau 10 ngày kể từ ngày làm thủ tục nhập học, nếu Anh (chị) thôi học, nhà trường sẽ không hoàn trả hồ sơ và các khoản tiền đã nộp.',
            ];
        }

        // Nhóm 1: Y sĩ đa khoa, Điều dưỡng, Dược (Học phí 2.100.000đ/tháng x 5 tháng = 10.500.000đ, Tổng 13.350.000đ)
        $canonicalMajor = 'Dược';
        if (str_contains($majorNormalized, 'đa khoa') || str_contains($majorNormalized, 'da khoa') || str_contains($majorNormalized, 'y sĩ') || str_contains($majorNormalized, 'y sỹ')) {
            $canonicalMajor = 'Y sĩ đa khoa';
        } elseif (str_contains($majorNormalized, 'điều dưỡng') || str_contains($majorNormalized, 'dieu duong')) {
            $canonicalMajor = 'Điều dưỡng';
        }

        return [
            'major_name' => $majorClean ?: $canonicalMajor,
            'canonical_major' => $canonicalMajor,
            'group_type' => 'y_te',
            'group_name' => 'Dược, Điều dưỡng, Y sĩ đa khoa',
            'monthly_rate' => 2100000,
            'tuition_fee' => 10500000, // 2.100.000đ/tháng x 05 tháng
            'material_fee' => 1000000, // Tài liệu học tập đợt 1 (cả khóa 2 đợt)
            'admission_fee' => 150000, // Lệ phí nhập học, lệ phí hồ sơ
            'student_card_fee' => 50000, // Thẻ sinh viên
            'health_check_fee' => 200000, // Lệ phí Khám sức khoẻ
            'uniform_combo_fee' => 600000, // Áo đồng phục (Mùa Hè, Mùa Đông, Trang phục thực hành)
            'practice_uniform_fee' => 200000,
            'summer_uniform_fee' => 150000,
            'winter_uniform_fee' => 250000,
            'uniform_fee' => 400000,
            'insurance_fee' => 850000, // Bảo hiểm Y tế năm học 2026 - 2027 (tạm thu 15 tháng)
            'other_fees_total' => 2850000,
            'total_fee' => 13350000, // 10.500.000 + 2.850.000 = 13.350.000đ
            'semester_2_fee' => 11500000,

            // Mẫu giấy báo trúng tuyển riêng biệt
            'condition_note' => '(Thí sinh đủ điều kiện nhập học khi được công nhận tốt nghiệp THPT).',
            'enrollment_time_text' => 'Từ 08h00 ngày 15/8/2026 trở đi đến khi hết chỉ tiêu.',
            'enrollment_deadline_date' => '2026-08-15',
            'hoc_ba_note' => '- 02 Bản sao công chứng Học bạ THPT (THBT);',
            'photo_note' => '- 02 bản sao công chứng Căn cước công dân; 02 ảnh 2x3; 02 ảnh 3x4;',
            'uniform_label' => '- Áo đồng phục (Mùa Hè, Mùa Đông, Trang phục thực hành):',
            'has_tuition_subsidy' => true,
            'subsidy_text' => 'Sau khi hoàn thành thủ tục nhập học và trở thành sinh viên chính thức, nhà trường sẽ hướng dẫn quy trình, thủ tục cấp bù 70% học phí trong cả quá trình học theo Nghị định 238/2025/NĐ-CP của Chính phủ.',
            'resign_note' => '- Giấy báo có giá trị trong 15 ngày kể từ ngày nhập học; Sau 10 ngày kể từ ngày làm thủ tục nhập học, nếu sinh viên thôi học, nhà trường sẽ không hoàn trả hồ sơ và các khoản tiền đã nộp.',
        ];
    }

    /**
     * Sinh số Phiếu thu chung: PT2026-xxxxx
     */
    public static function generateReceiptNumber(): string
    {
        $year = date('Y');
        $count = self::whereYear('created_at', $year)->count() + 1;
        $numStr = str_pad((string)$count, 5, '0', STR_PAD_LEFT);
        return "PT{$year}-{$numStr}";
    }

    /**
     * Sinh số Phiếu thu Học phí (Bank): PTHP2026-xxxxx
     */
    public static function generateTuitionReceiptNumber(): string
    {
        $year = date('Y');
        $count = self::whereNotNull('tuition_receipt_number')->whereYear('created_at', $year)->count() + 1;
        $numStr = str_pad((string)$count, 5, '0', STR_PAD_LEFT);
        return "PTHP{$year}-{$numStr}";
    }

    /**
     * Sinh số Phiếu thu Lệ phí đầu khóa (Thu riêng): PTLP2026-xxxxx
     */
    public static function generateOtherFeeReceiptNumber(): string
    {
        $year = date('Y');
        $count = self::whereNotNull('other_fee_receipt_number')->whereYear('created_at', $year)->count() + 1;
        $numStr = str_pad((string)$count, 5, '0', STR_PAD_LEFT);
        return "PTLP{$year}-{$numStr}";
    }
}
