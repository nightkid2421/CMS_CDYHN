<?php

namespace App\Http\Controllers\KeToan;

use App\Http\Controllers\Controller;
use App\Models\FeeReminder;
use App\Models\StudentDebt;
use App\Models\StudentClass;
use App\Models\Notification;
use App\Models\NotificationRecipient;
use Illuminate\Http\Request;

class DebtNotificationController extends Controller
{
    /**
     * Danh sách Lịch sử Nhắc nợ & Gửi thông báo học phí
     */
    public function index(Request $request)
    {
        $classes = StudentClass::where('status', 'dang_hoc')->orderBy('code')->get();
        $reminders = FeeReminder::with(['student', 'studentDebt', 'sender'])->orderByDesc('sent_at')->paginate(25);

        // Số sinh viên đang nợ học phí
        $unpaidDebtsCount = StudentDebt::where('remaining_amount', '>', 0)->count();
        $overdueDebtsCount = StudentDebt::where('status', StudentDebt::STATUS_QUA_HAN)->count();

        return view('ke-toan.notifications.index', compact('reminders', 'classes', 'unpaidDebtsCount', 'overdueDebtsCount'));
    }

    /**
     * Gửi thông báo nhắc nợ học phí hàng loạt cho 1 Lớp hoặc Sinh viên nợ quá hạn
     */
    public function sendBatch(Request $request)
    {
        $validated = $request->validate([
            'target_type' => 'required|in:class,all_overdue',
            'class_id' => 'nullable|exists:student_classes,id',
            'title' => 'required|string|max:255',
            'content' => 'required|string',
        ]);

        $query = StudentDebt::with('student')->where('remaining_amount', '>', 0);

        if ($validated['target_type'] === 'class' && !empty($validated['class_id'])) {
            $query->where('class_id', $validated['class_id']);
        } elseif ($validated['target_type'] === 'all_overdue') {
            $query->where('status', StudentDebt::STATUS_QUA_HAN);
        }

        $debts = $query->get();
        $sentCount = 0;

        foreach ($debts as $d) {
            if (!$d->student) continue;

            FeeReminder::create([
                'student_debt_id' => $d->id,
                'student_id' => $d->student_id,
                'title' => $validated['title'],
                'content' => $validated['content'] . " (Số tiền cần nộp: " . number_format($d->remaining_amount) . " đ. Hạn nộp: " . ($d->due_date ? $d->due_date->format('d/m/Y') : 'Ngay lập tức') . ". Chuyển khoản MB Bank 8381668888)",
                'channel' => 'app_notification',
                'sent_at' => now(),
                'sent_by' => auth()->id(),
                'status' => 'da_gui',
            ]);

            // Tăng số lần đã nhắc nợ
            $d->increment('reminder_count');
            $d->update(['last_reminded_at' => now()]);

            $sentCount++;
        }

        return back()->with('success', "Đã gửi thông báo nhắc nợ học phí thành công tới {$sentCount} sinh viên!");
    }
}
