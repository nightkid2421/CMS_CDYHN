<?php

namespace App\Http\Controllers\KeToan;

use App\Http\Controllers\Controller;
use App\Models\AccountingPeriod;
use App\Models\AuditLog;
use Illuminate\Http\Request;

class AccountingPeriodController extends Controller
{
    /**
     * Danh sách kỳ kế toán & trạng thái khóa sổ (KTTC-09)
     */
    public function index()
    {
        $periods = AccountingPeriod::with(['closedUser', 'reopenedUser'])
            ->orderByDesc('start_date')
            ->paginate(20);

        return view('ke-toan.periods.index', compact('periods'));
    }

    /**
     * Tạo kỳ kế toán mới
     */
    public function store(Request $request)
    {
        $request->validate([
            'code' => 'required|string|max:50|unique:accounting_periods,code',
            'name' => 'required|string|max:200',
            'period_type' => 'required|in:month,quarter,semester,year',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'notes' => 'nullable|string|max:500',
        ]);

        $period = AccountingPeriod::create([
            'code' => $request->input('code'),
            'name' => $request->input('name'),
            'period_type' => $request->input('period_type'),
            'start_date' => $request->input('start_date'),
            'end_date' => $request->input('end_date'),
            'status' => AccountingPeriod::STATUS_OPEN,
            'notes' => $request->input('notes'),
        ]);

        AuditLog::log('create_accounting_period', 'KT_TC', [
            'entity_type' => AccountingPeriod::class,
            'entity_id' => $period->id,
            'description' => "Tạo kỳ kế toán mới: {$period->name} ({$period->code})",
        ]);

        return redirect()->route('ke-toan.periods.index')
            ->with('success', "Đã tạo kỳ kế toán {$period->name} thành công.");
    }

    /**
     * Khóa hoặc Mở lại kỳ kế toán (Chỉ Kế toán trưởng)
     */
    public function toggleLock(Request $request, $id)
    {
        $user = auth()->user();
        if (!$user || !$user->isChiefAccountant()) {
            return back()->with('error', 'Chỉ Kế toán trưởng hoặc Trưởng phòng KHTC mới có quyền khóa/mở lại sổ kế toán.');
        }

        $period = AccountingPeriod::findOrFail($id);

        if ($period->status === AccountingPeriod::STATUS_OPEN) {
            // Khóa kỳ
            $period->update([
                'status' => AccountingPeriod::STATUS_CLOSED,
                'closed_at' => now(),
                'closed_by' => $user->id,
            ]);

            AuditLog::log('close_accounting_period', 'KT_TC', [
                'entity_type' => AccountingPeriod::class,
                'entity_id' => $period->id,
                'description' => "Khóa sổ kỳ kế toán: {$period->name} ({$period->code})",
            ]);

            return back()->with('success', "Đã khóa sổ kỳ kế toán {$period->name}. Các chứng từ thuộc kỳ này sẽ không được sửa đổi hay hủy.");
        } else {
            // Mở lại kỳ - Bắt buộc nhập lý do
            $request->validate([
                'reopen_reason' => 'required|string|min:5|max:500',
            ], [
                'reopen_reason.required' => 'Bắt buộc nhập lý do khi mở lại kỳ kế toán đã khóa.',
            ]);

            $period->update([
                'status' => AccountingPeriod::STATUS_OPEN,
                'reopened_at' => now(),
                'reopened_by' => $user->id,
                'reopen_reason' => $request->input('reopen_reason'),
            ]);

            AuditLog::log('reopen_accounting_period', 'KT_TC', [
                'entity_type' => AccountingPeriod::class,
                'entity_id' => $period->id,
                'description' => "Mở lại kỳ kế toán {$period->name}. Lý do: " . $request->input('reopen_reason'),
            ]);

            return back()->with('success', "Đã mở lại kỳ kế toán {$period->name} thành công.");
        }
    }
}
