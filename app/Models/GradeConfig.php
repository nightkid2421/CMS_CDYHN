<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GradeConfig extends Model
{
    use HasFactory;

    protected $fillable = [
        'subject_id', 'component_code', 'component_name',
        'coefficient', 'display_order', 'is_required',
    ];

    protected $casts = [
        'coefficient' => 'integer',
        'is_required' => 'boolean',
    ];

    // ──── Relationships ────
    public function subject()
    {
        return $this->belongsTo(Subject::class);
    }

    // ──── Static: Tạo bộ hệ số mặc định cho môn ────
    public static function createDefaultConfig(int $subjectId): void
    {
        $defaults = [
            ['component_code' => 'CC', 'component_name' => 'Chuyên cần', 'coefficient' => 1, 'display_order' => 1],
            ['component_code' => 'GK', 'component_name' => 'Giữa kỳ', 'coefficient' => 2, 'display_order' => 2],
            ['component_code' => 'TH', 'component_name' => 'Thực hành', 'coefficient' => 3, 'display_order' => 3],
            ['component_code' => 'CK', 'component_name' => 'Cuối kỳ', 'coefficient' => 4, 'display_order' => 4],
        ];

        foreach ($defaults as $d) {
            self::firstOrCreate(
                ['subject_id' => $subjectId, 'component_code' => $d['component_code']],
                array_merge($d, ['subject_id' => $subjectId])
            );
        }
    }
}
