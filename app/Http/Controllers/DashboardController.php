<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Module;
use App\Models\NotificationRecipient;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    /**
     * CORE-14: Dashboard cá nhân / tổng hợp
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

        // Hoạt động gần đây
        $recentActivity = AuditLog::where('user_id', $user->id)
            ->orderByDesc('created_at')
            ->limit(10)
            ->get();

        // Thống kê cho Admin
        $stats = [];
        if ($user->isSuperAdmin()) {
            $stats = [
                'total_users' => User::count(),
                'active_users' => User::where('status', 'active')->count(),
                'total_modules' => Module::active()->count(),
                'today_logins' => AuditLog::where('action', 'login')
                    ->whereDate('created_at', today())->count(),
            ];
        }

        return view('dashboard', compact(
            'user', 'modules', 'pendingActions', 'unreadCount',
            'recentNotifications', 'recentActivity', 'stats'
        ));
    }
}
