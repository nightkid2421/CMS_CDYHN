<?php

namespace App\Http\Controllers\TuyenSinh;

use App\Http\Controllers\Controller;
use App\Models\AdmissionSheetSetting;
use App\Services\GoogleSheetSyncService;
use Illuminate\Http\Request;

class GoogleSheetController extends Controller
{
    public function index()
    {
        $setting = AdmissionSheetSetting::first() ?? new AdmissionSheetSetting([
            'sheet_name' => 'File Google Sheet Tổng hợp Tuyển sinh 2026 - CDYHN',
            'sheet_url' => '',
            'sheet_gid' => '0',
            'status' => 'active',
            'auto_sync_enabled' => true,
        ]);

        return view('tuyen-sinh.google-sheets.index', compact('setting'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'sheet_name' => 'required|string|max:255',
            'sheet_url' => 'required|url',
            'sheet_gid' => 'nullable|string|max:50',
        ]);

        $setting = AdmissionSheetSetting::first();
        if (!$setting) {
            $setting = new AdmissionSheetSetting();
            $setting->created_by = auth()->id();
        }

        $setting->sheet_name = $request->input('sheet_name');
        $setting->sheet_url = $request->input('sheet_url');
        $setting->sheet_gid = $request->input('sheet_gid', '0');
        $setting->auto_sync_enabled = $request->has('auto_sync_enabled');
        
        if ($request->has('column_mapping')) {
            $setting->column_mapping = $request->input('column_mapping');
        }

        $setting->save();

        return redirect()->route('tuyen-sinh.google-sheets.index')->with('success', 'Đã cập nhật cấu hình Google Sheet thành công!');
    }

    public function syncNow(GoogleSheetSyncService $syncService)
    {
        $setting = AdmissionSheetSetting::first();
        if (!$setting || empty($setting->sheet_url)) {
            return back()->with('error', 'Vui lòng cấu hình URL Google Sheet hợp lệ trước khi đồng bộ!');
        }

        $result = $syncService->sync($setting);

        if ($result['total'] === 0) {
            $msg = "Đồng bộ hoàn tất: Dữ liệu Google Sheet đã được cập nhật đầy đủ đến dòng mới nhất (Dòng {$setting->last_synced_row}), không có dòng mới phát sinh.";
            return back()->with('success', $msg);
        }

        $msg = "Đồng bộ hoàn tất: Đã tiếp nhận mới {$result['added']} Lead, {$result['re_registered']} lượt đăng ký lại (tổng {$result['total']} dòng mới được xử lý).";
        if ($result['failed'] > 0) {
            $msg .= ", thất bại {$result['failed']} dòng. " . implode(' | ', array_slice($result['errors'], 0, 3));
            return back()->with('warning', $msg);
        }

        return back()->with('success', $msg);
    }
}
