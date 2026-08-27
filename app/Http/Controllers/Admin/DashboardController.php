<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Module;
use App\Models\NotificationRecipient;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * CORE-14: Dashboard cá nhân
     * - Việc cần xử lý (thông báo Hành động chưa resolved)
     * - Thông báo chưa đọc
     * - Số liệu tổng hợp theo module
     */
    public function index(Request $request)
    {
        $user = $request->user();
        $modules = $user->accessibleModules();

        // Thông báo Hành động chưa xử lý (NTF-11)
        $pendingActions = NotificationRecipient::where('user_id', $user->id)
            ->whereNull('resolved_at')
            ->whereHas('notification', fn($q) => $q->where('type', 'action'))
            ->with('notification')
            ->orderByDesc('created_at')
            ->limit(10)
            ->get();

        // Thông báo chưa đọc
        $unreadCount = $user->unreadNotificationsCount();

        // Thông báo gần nhất
        $recentNotifications = NotificationRecipient::where('user_id', $user->id)
            ->with('notification')
            ->orderByDesc('created_at')
            ->limit(5)
            ->get();

        // Hoạt động gần đây (audit)
        $recentActivity = AuditLog::where('user_id', $user->id)
            ->orderByDesc('created_at')
            ->limit(10)
            ->get();

        return view('admin.dashboard', compact(
            'user', 'modules', 'pendingActions', 'unreadCount',
            'recentNotifications', 'recentActivity'
        ));
    }
}
