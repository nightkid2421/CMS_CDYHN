<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\NotificationRecipient;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    /** Trang lịch sử thông báo (NTF-10) */
    public function index(Request $request)
    {
        $query = NotificationRecipient::where('user_id', auth()->id())
            ->with('notification')
            ->orderByDesc('created_at');

        if ($type = $request->input('type')) {
            $query->whereHas('notification', fn($q) => $q->where('type', $type));
        }
        if ($request->input('unread')) {
            $query->whereNull('read_at');
        }

        $notifications = $query->paginate(20)->withQueryString();
        return view('admin.notifications.index', compact('notifications'));
    }

    /** API: Thông báo gần nhất cho dropdown (NTF-01) */
    public function recent()
    {
        $items = NotificationRecipient::where('user_id', auth()->id())
            ->with('notification')
            ->orderByDesc('created_at')
            ->limit(10)
            ->get()
            ->map(fn($r) => [
                'id' => $r->notification_id,
                'type' => $r->notification->type,
                'title' => $r->notification->title,
                'body' => $r->notification->body,
                'link' => $r->notification->link,
                'module_source' => $r->notification->module_source,
                'read_at' => $r->read_at,
                'created_at' => $r->created_at->diffForHumans(),
            ]);

        return response()->json($items);
    }

    /** API: Đánh dấu đã đọc (NTF-03) */
    public function markRead(string $id)
    {
        NotificationRecipient::where('user_id', auth()->id())
            ->where('notification_id', $id)
            ->whereNull('read_at')
            ->update(['read_at' => now()]);

        return response()->json(['ok' => true]);
    }

    /** API: Đánh dấu tất cả đã đọc (NTF-03) */
    public function markAllRead()
    {
        NotificationRecipient::where('user_id', auth()->id())
            ->whereNull('read_at')
            ->update(['read_at' => now()]);

        return response()->json(['ok' => true]);
    }

    /** API: Đếm chưa đọc (NTF-02) */
    public function unreadCount()
    {
        $count = NotificationRecipient::where('user_id', auth()->id())
            ->whereNull('read_at')
            ->count();

        return response()->json(['count' => $count]);
    }
}
