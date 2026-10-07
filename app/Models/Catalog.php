<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Catalog extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'type', 'code', 'name', 'description', 'parent_id',
        'sort_order', 'is_active', 'metadata',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'metadata'  => 'array',
    ];

    // ========== RELATIONSHIPS ==========

    public function parent()
    {
        return $this->belongsTo(self::class, 'parent_id');
    }

    public function children()
    {
        return $this->hasMany(self::class, 'parent_id')->orderBy('sort_order');
    }

    // ========== QUERY SCOPES ==========

    public function scopeOfType($query, string $type)
    {
        return $query->where('type', $type);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order')->orderBy('name');
    }

    public function scopeRoots($query)
    {
        return $query->whereNull('parent_id');
    }

    // ========== HELPERS ==========

    /** Lấy danh sách cho select dropdown */
    public static function listForSelect(string $type): \Illuminate\Support\Collection
    {
        return static::ofType($type)->active()
            ->orderBy('sort_order')->orderBy('name')
            ->pluck('name', 'id');
    }

    /** Lấy danh sách dạng code => name */
    public static function listCodeName(string $type): \Illuminate\Support\Collection
    {
        return static::ofType($type)->active()
            ->orderBy('sort_order')->orderBy('name')
            ->pluck('name', 'code');
    }

    /** Kiểm tra có thể xóa không (không có dữ liệu phát sinh) */
    public function canDelete(): bool
    {
        // Nếu có children thì không xóa cứng
        return $this->children()->count() === 0;
    }

    /** Lấy tên loại danh mục tiếng Việt */
    public static function typeLabel(string $type): string
    {
        return match ($type) {
            'campus'           => 'Cơ sở / Địa điểm',
            'department'       => 'Phòng ban / Đơn vị',
            'position'         => 'Chức vụ / Chức danh',
            'education_level'  => 'Trình độ học vấn',
            'document_type'    => 'Loại giấy tờ',
            'decision_type'    => 'Loại quyết định',
            'policy_object'    => 'Đối tượng chính sách',
            'ethnicity'        => 'Dân tộc',
            'religion'         => 'Tôn giáo',
            'contract_type'    => 'Loại hợp đồng',
            'staff_type'       => 'Loại nhân sự',
            'request_type'     => 'Loại yêu cầu',
            'urgency_level'    => 'Mức độ khẩn',
            'reward_discipline_type' => 'Loại khen thưởng/kỷ luật',
            default            => $type,
        };
    }

    /** Danh sách tất cả loại danh mục */
    public static function allTypes(): array
    {
        return [
            'campus', 'department', 'position', 'education_level',
            'document_type', 'decision_type', 'policy_object',
            'ethnicity', 'religion', 'contract_type', 'staff_type',
            'request_type', 'urgency_level', 'reward_discipline_type',
        ];
    }
}
