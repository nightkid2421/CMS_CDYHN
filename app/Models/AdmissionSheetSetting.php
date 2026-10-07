<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AdmissionSheetSetting extends Model
{
    use HasFactory;

    protected $table = 'admission_sheet_settings';

    protected $fillable = [
        'sheet_name',
        'sheet_url',
        'sheet_gid',
        'status',
        'column_mapping',
        'auto_sync_enabled',
        'last_synced_at',
        'last_synced_count',
        'last_synced_row',
        'last_error_message',
        'created_by',
    ];

    protected $casts = [
        'column_mapping' => 'array',
        'auto_sync_enabled' => 'boolean',
        'last_synced_at' => 'datetime',
    ];

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Lấy URL xuất CSV từ Google Sheet URL
     */
    public function getCsvExportUrl(): string
    {
        $url = $this->sheet_url;
        $gid = $this->sheet_gid;

        // Nếu đã là link export CSV hoặc gviz
        if (str_contains($url, 'tqx=out:csv') || str_contains($url, 'format=csv')) {
            return $url;
        }

        // Tìm Sheet ID (Key) từ URL: https://docs.google.com/spreadsheets/d/{KEY}/edit...
        if (preg_match('/\/spreadsheets\/d\/([a-zA-Z0-9-_]+)/', $url, $matches)) {
            $sheetKey = $matches[1];
            if (!empty($gid) && $gid !== '0') {
                return "https://docs.google.com/spreadsheets/d/{$sheetKey}/gviz/tq?tqx=out:csv&gid={$gid}";
            }
            return "https://docs.google.com/spreadsheets/d/{$sheetKey}/gviz/tq?tqx=out:csv";
        }

        return $url;
    }
}
