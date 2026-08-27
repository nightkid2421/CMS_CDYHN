<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\DB;

class DocumentOutgoing extends Model
{
    use SoftDeletes;
    protected $table = 'documents_outgoing';
    protected $fillable = [
        'document_number', 'issued_date', 'recipient', 'subject',
        'urgency', 'category', 'drafter_id', 'approver_id',
        'department_id', 'status', 'created_by',
    ];
    protected $casts = ['issued_date' => 'date'];

    public function drafter() { return $this->belongsTo(User::class, 'drafter_id'); }
    public function approver() { return $this->belongsTo(User::class, 'approver_id'); }
    public function department() { return $this->belongsTo(Organization::class, 'department_id'); }
    public function creator() { return $this->belongsTo(User::class, 'created_by'); }
    public function attachments() { return $this->morphMany(Attachment::class, 'attachable'); }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'du_thao'   => 'Dự thảo',
            'cho_duyet' => 'Chờ duyệt',
            'da_duyet'  => 'Đã duyệt',
            'da_gui'    => 'Đã gửi',
            'huy'       => 'Đã hủy',
            default     => $this->status,
        };
    }

    /** Cấp số CV đi tự động (CV-02, CV-08) */
    public static function generateNumber(string $prefix = 'LĐXH'): string
    {
        $year = now()->year;
        $counter = DB::table('document_number_counters')
            ->where('year', $year)
            ->where('prefix', $prefix)
            ->lockForUpdate()
            ->first();

        if ($counter) {
            $nextNumber = $counter->last_number + 1;
            DB::table('document_number_counters')
                ->where('id', $counter->id)
                ->update(['last_number' => $nextNumber, 'updated_at' => now()]);
        } else {
            $nextNumber = 1;
            DB::table('document_number_counters')->insert([
                'year' => $year,
                'prefix' => $prefix,
                'last_number' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        return str_pad($nextNumber, 3, '0', STR_PAD_LEFT) . '/' . $prefix;
    }
}
