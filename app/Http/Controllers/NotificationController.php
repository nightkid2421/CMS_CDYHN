<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use App\Models\NotificationRecipient;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    /**
     * NTF-10: Trang lịch sử thông báo
     */
    public function index(Request $request)
    {
        $query = NotificationRecipient::where('user_id', auth()->id())
            ->with('notification')
            ->orderByDesc('created_at');

        // Lọc theo loại
        if ($type = $request->input('type')) {
            $query->whereHas('notification', fn($q) => $q->where('type', $type));
        }

        // Lọc theo trạng thái đọc
        if ($request->input('unread_only')) {
            $query->whereNull('read_at');
        }

        $notifications = $query->paginate(20)->withQueryString();

        return view('notifications.index', compact('notifications'));
    }

    /**
     * NTF-01: Lấy thông báo gần nhất cho dropdown panel
     */
    public function recent()
    {
        $items = NotificationRecipient::where('user_id', auth()->id())
            ->with('notification')
            ->orderByDesc('created_at')
            ->limit(15)
            ->get()
            ->map(function ($item) {
                $n = $item->notification;
                return [
                    'id' => $item->id,
                    'type' => $n->type,
                    'title' => $n->title,
                    'body' => $n->body,
                    'link' => $n->link,
                    'read_at' => $item->read_at,
                    'created_at' => $n->created_at->diffForHumans(),
                ];
            });

        return response()->json($items);
    }

    /**
     * NTF-02: Đếm thông báo chưa đọc
     */
    public function unreadCount()
    {
        $count = auth()->user()->unreadNotificationsCount();
        return response()->json(['count' => $count]);
    }

    /**
     * NTF-03: Đánh dấu đã đọc
     */
    public function markAsRead(NotificationRecipient $notification)
    {
        if ($notification->user_id !== auth()->id()) {
            abort(403);
        }

        $notification->update(['read_at' => now()]);
        return response()->json(['success' => true]);
    }

    /**
     * NTF-03: Đánh dấu tất cả đã đọc
     */
    public function markAllAsRead()
    {
        NotificationRecipient::where('user_id', auth()->id())
            ->whereNull('read_at')
            ->update(['read_at' => now()]);

        return response()->json(['success' => true]);
    }
}
