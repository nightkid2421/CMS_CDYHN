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
}
