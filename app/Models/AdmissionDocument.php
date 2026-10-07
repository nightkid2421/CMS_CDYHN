<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AdmissionDocument extends Model
{
    use HasFactory;

    protected $table = 'admission_documents';

    protected $fillable = [
        'candidate_id',
        'document_code',
        'document_name',
        'submitted',
        'submitted_at',
        'file_path',
        'verified_by',
        'note',
    ];

    protected $casts = [
        'submitted' => 'boolean',
        'submitted_at' => 'datetime',
    ];

    public static function getDefaultDocumentTypes(): array
    {
        return [
            'PHIEU_DKXT' => 'Phiếu đăng ký xét tuyển (theo mẫu)',
            'HOC_BA' => '02 Bản sao công chứng Học bạ THPT',
            'BANG_TN_THPT' => '02 Bản sao công chứng Bằng tốt nghiệp hoặc Giấy chứng nhận TN tạm thời',
            'CCCD' => '02 Bản sao công chứng Căn cước công dân',
            'GIAY_KS' => '01 Bản sao Giấy khai sinh',
            'KHAM_SK' => 'Giấy khám sức khỏe chuyên ngành Y Dược',
            'ANH_3X4' => '04 ảnh 3x4 và 02 ảnh 2x3',
            'UU_TIEN' => 'Giấy tờ chứng nhận đối tượng ưu tiên chính sách (nếu có)',
        ];
    }

    public function candidate()
    {
        return $this->belongsTo(AdmissionCandidate::class, 'candidate_id');
    }

    public function verifier()
    {
        return $this->belongsTo(User::class, 'verified_by');
    }
}
