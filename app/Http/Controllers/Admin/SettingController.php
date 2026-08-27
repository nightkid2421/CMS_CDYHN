<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SettingController extends Controller
{
    /** CORE-15: Cấu hình hệ thống */
    public function index()
    {
        $settings = DB::table('system_settings')->orderBy('group')->orderBy('key')->get()->groupBy('group');
        return view('admin.settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $inputs = $request->except('_token', '_method');
        $changes = [];

        foreach ($inputs as $key => $value) {
            $setting = DB::table('system_settings')->where('key', $key)->first();
            if ($setting && $setting->value !== $value) {
                $changes[$key] = ['old' => $setting->value, 'new' => $value];
                DB::table('system_settings')->where('key', $key)->update([
                    'value' => $value,
                    'updated_at' => now(),
                ]);
            }
        }

        if (!empty($changes)) {
            AuditLog::log('update', 'CORE', [
                'description' => 'Cập nhật cấu hình hệ thống',
                'entity_type' => 'SystemSettings',
                'old_values' => array_map(fn($c) => $c['old'], $changes),
                'new_values' => array_map(fn($c) => $c['new'], $changes),
            ]);
        }

        return back()->with('success', 'Cập nhật cấu hình thành công!');
    }
}
