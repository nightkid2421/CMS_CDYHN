<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use Illuminate\Http\Request;

class AuditLogController extends Controller
{
    /** CORE-08: Xem nhật ký hoạt động */
    public function index(Request $request)
    {
        $query = AuditLog::with('user')->orderByDesc('created_at');

        if ($userId = $request->input('user_id')) $query->where('user_id', $userId);
        if ($action = $request->input('action')) $query->where('action', $action);
        if ($module = $request->input('module')) $query->where('module', $module);
        if ($from = $request->input('from')) $query->where('created_at', '>=', $from);
        if ($to = $request->input('to')) $query->where('created_at', '<=', $to . ' 23:59:59');

        $logs = $query->paginate(30)->withQueryString();

        $actions = AuditLog::distinct()->pluck('action');
        $modules = AuditLog::distinct()->whereNotNull('module')->pluck('module');

        return view('admin.audit-logs.index', compact('logs', 'actions', 'modules'));
    }

    public function show(AuditLog $log)
    {
        $log->load('user');
        return view('admin.audit-logs.show', compact('log'));
    }

    public function export(Request $request)
    {
        $query = AuditLog::with('user')->orderByDesc('created_at');

        if ($userId = $request->input('user_id')) $query->where('user_id', $userId);
        if ($action = $request->input('action')) $query->where('action', $action);
        if ($module = $request->input('module')) $query->where('module', $module);
        if ($from = $request->input('from')) $query->where('created_at', '>=', $from);
        if ($to = $request->input('to')) $query->where('created_at', '<=', $to . ' 23:59:59');

        $logs = $query->limit(5000)->get();
        $filename = 'nhat_ky_hoat_dong_' . date('Ymd_His') . '.csv';

        $callback = function () use ($logs) {
            $file = fopen('php://output', 'w');
            fprintf($file, chr(0xEF) . chr(0xBB) . chr(0xBF)); // UTF-8 BOM
            fputcsv($file, ['ID', 'Thời gian', 'Người thực hiện', 'Hành động', 'Phân hệ', 'Mô tả', 'IP Address']);

            foreach ($logs as $log) {
                fputcsv($file, [
                    $log->id,
                    $log->created_at?->format('d/m/Y H:i:s'),
                    $log->user?->full_name ?? 'Hệ thống',
                    $log->action,
                    $log->module,
                    $log->description,
                    $log->ip_address,
                ]);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ]);
    }
}
