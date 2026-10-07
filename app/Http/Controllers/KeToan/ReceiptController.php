<?php

namespace App\Http\Controllers\KeToan;

use App\Http\Controllers\Controller;
use App\Models\FeeReceipt;
use App\Models\AdmissionFee;
use App\Models\AccountingPeriod;
use App\Models\AuditLog;
use App\Models\User;
use App\Services\QrCodeService;
use Illuminate\Http\Request;

class ReceiptController extends Controller
{
    /**
     * Sổ Phiếu thu tiền tập trung toàn trường (Phòng KHTC)
     */
    public function index(Request $request)
    {
        $query = FeeReceipt::with(['student', 'studentClass', 'collector', 'studentDebt']);

        if ($request->filled('search')) {
            $search = trim($request->input('search'));
            $query->where(function ($q) use ($search) {
                $q->where('receipt_number', 'LIKE', "%{$search}%")
                  ->orWhere('payer_name', 'LIKE', "%{$search}%")
                  ->orWhere('payer_phone', 'LIKE', "%{$search}%");
            });
        }

        if ($request->filled('payment_method')) {
            $query->where('payment_method', $request->input('payment_method'));
        }

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        if ($request->filled('from_date')) {
            $query->whereDate('collected_at', '>=', $request->input('from_date'));
        }

        if ($request->filled('to_date')) {
            $query->whereDate('collected_at', '<=', $request->input('to_date'));
        }

        $receipts = $query->orderByDesc('collected_at')->paginate(25)->withQueryString();

        $stats = [
            'total_receipts' => FeeReceipt::where('status', FeeReceipt::STATUS_DA_THU)->count(),
            'total_amount' => FeeReceipt::where('status', FeeReceipt::STATUS_DA_THU)->sum('amount'),
            'cash_amount' => FeeReceipt::where('status', FeeReceipt::STATUS_DA_THU)->where('payment_method', 'tien_mat')->sum('amount'),
            'bank_amount' => FeeReceipt::where('status', FeeReceipt::STATUS_DA_THU)->where('payment_method', 'chuyen_khoan')->sum('amount'),
        ];

        return view('ke-toan.receipts.index', compact('receipts', 'stats'));
    }

    /**
     * Mẫu in Phiếu thu học phí / Giấy xác nhận chuyển tiền (Mẫu 01-TT 2 liên A4)
     */
    public function print($id)
    {
        $receipt = FeeReceipt::with(['student', 'studentClass', 'collector', 'studentDebt'])->findOrFail($id);

        $verifyUrl = route('ke-toan.receipts.print', $receipt->id);
        $qrImgHtml = QrCodeService::renderImg($verifyUrl, 85, 'qr-receipt');

        return view('ke-toan.receipts.print', compact('receipt', 'qrImgHtml'));
    }

    /**
     * Màn hình chỉnh sửa phiếu thu (Chỉ Kế toán trưởng / Trưởng phòng KHTC)
     */
    public function edit($id)
    {
        $user = auth()->user();
        if (!$user || !$user->isChiefAccountant()) {
            return redirect()->route('ke-toan.receipts.index')
                ->with('error', 'Bạn không có quyền chỉnh sửa phiếu thu. Chức năng này chỉ dành cho Kế toán trưởng hoặc Trưởng phòng KHTC.');
        }

        $receipt = FeeReceipt::with(['student', 'studentClass', 'collector', 'studentDebt'])->findOrFail($id);

        if ($receipt->status === FeeReceipt::STATUS_DA_HUY) {
            return redirect()->route('ke-toan.receipts.index')
                ->with('error', 'Phiếu thu này đã bị hủy, không thể chỉnh sửa.');
        }

        // Kiểm tra khóa kỳ
        if (AccountingPeriod::isDateLocked($receipt->collected_at)) {
            return redirect()->route('ke-toan.receipts.index')
                ->with('error', 'Kỳ kế toán chứa ngày phát sinh phiếu thu này đã khóa sổ. Cần mở lại kỳ trước khi sửa.');
        }

        return view('ke-toan.receipts.edit', compact('receipt'));
    }

    /**
     * Lưu cập nhật phiếu thu (Bắt buộc lý do & ghi AuditLog)
     */
    public function update(Request $request, $id)
    {
        $user = auth()->user();
        if (!$user || !$user->isChiefAccountant()) {
            abort(403, 'Chỉ Kế toán trưởng hoặc Trưởng phòng KHTC mới có quyền sửa phiếu thu.');
        }

        $receipt = FeeReceipt::findOrFail($id);

        if (AccountingPeriod::isDateLocked($receipt->collected_at)) {
            return back()->with('error', 'Kỳ kế toán đã bị khóa sổ. Không thể sửa.');
        }

        $request->validate([
            'payer_name' => 'required|string|max:150',
            'payer_phone' => 'nullable|string|max:20',
            'amount' => 'required|numeric|min:1000',
            'payment_method' => 'required|in:tien_mat,chuyen_khoan',
            'content' => 'required|string|max:500',
            'edit_reason' => 'required|string|min:5|max:500',
            'collected_at' => 'required|date',
        ], [
            'edit_reason.required' => 'Bắt buộc nhập lý do chỉnh sửa chứng từ.',
            'edit_reason.min' => 'Lý do chỉnh sửa phải có ít nhất 5 ký tự.',
        ]);

        $oldValues = [
            'payer_name' => $receipt->payer_name,
            'payer_phone' => $receipt->payer_phone,
            'amount' => $receipt->amount,
            'payment_method' => $receipt->payment_method,
            'content' => $receipt->content,
            'collected_at' => $receipt->collected_at?->format('Y-m-d H:i:s'),
        ];

        $newAmount = (float)$request->input('amount');
        $diff = $newAmount - (float)$receipt->amount;

        $receipt->update([
            'payer_name' => $request->input('payer_name'),
            'payer_phone' => $request->input('payer_phone'),
            'amount' => $newAmount,
            'payment_method' => $request->input('payment_method'),
            'content' => $request->input('content'),
            'collected_at' => $request->input('collected_at'),
            'notes' => ($receipt->notes ? $receipt->notes . "\n" : '') . "[Sửa bởi {$user->full_name} lúc " . now()->format('d/m/Y H:i') . "]: " . $request->input('edit_reason'),
        ]);

        // Cập nhật công nợ tương ứng nếu có liên kết
        if ($receipt->studentDebt && $diff != 0) {
            $debt = $receipt->studentDebt;
            $updatedPaid = max(0, (float)$debt->paid_amount + $diff);
            $updatedRemaining = max(0, (float)$debt->payable_amount - $updatedPaid);
            $debt->update([
                'paid_amount' => $updatedPaid,
                'remaining_amount' => $updatedRemaining,
                'status' => $updatedRemaining <= 0 ? 'da_hoan_thanh' : 'con_no',
            ]);
        }

        // Ghi AuditLog
        AuditLog::log('edit_receipt', 'KT_TC', [
            'entity_type' => FeeReceipt::class,
            'entity_id' => $receipt->id,
            'description' => "Kế toán trưởng sửa phiếu {$receipt->receipt_number}. Lý do: " . $request->input('edit_reason'),
            'old_values' => $oldValues,
            'new_values' => [
                'payer_name' => $receipt->payer_name,
                'payer_phone' => $receipt->payer_phone,
                'amount' => $receipt->amount,
                'payment_method' => $receipt->payment_method,
                'content' => $receipt->content,
                'collected_at' => $receipt->collected_at?->format('Y-m-d H:i:s'),
                'edit_reason' => $request->input('edit_reason'),
            ],
        ]);

        return redirect()->route('ke-toan.receipts.index')
            ->with('success', "Đã cập nhật thành công phiếu thu {$receipt->receipt_number}.");
    }

    /**
     * Hủy Phiếu thu có ghi lý do (Chỉ Kế toán trưởng / Trưởng phòng KHTC)
     */
    public function cancel(Request $request, $id)
    {
        $user = auth()->user();
        if (!$user || !$user->isChiefAccountant()) {
            return back()->with('error', 'Bạn không có quyền hủy phiếu thu. Chức năng này chỉ dành cho Kế toán trưởng hoặc Trưởng phòng KHTC.');
        }

        $receipt = FeeReceipt::findOrFail($id);

        if (AccountingPeriod::isDateLocked($receipt->collected_at)) {
            return back()->with('error', 'Kỳ kế toán đã khóa sổ, không thể hủy phiếu thu này.');
        }

        $request->validate([
            'cancel_reason' => 'required|string|min:5|max:500',
        ], [
            'cancel_reason.required' => 'Bắt buộc nhập lý do hủy phiếu thu.',
            'cancel_reason.min' => 'Lý do hủy phải có ít nhất 5 ký tự.',
        ]);

        $receipt->update([
            'status' => FeeReceipt::STATUS_DA_HUY,
            'cancel_reason' => $request->input('cancel_reason'),
            'cancelled_by' => auth()->id(),
            'cancelled_at' => now(),
        ]);

        // Nếu phiếu thu này gắn với công nợ, hoàn trả lại nợ
        if ($receipt->studentDebt) {
            $debt = $receipt->studentDebt;
            $newPaid = max(0, (float)$debt->paid_amount - (float)$receipt->amount);
            $newRemaining = max(0, (float)$debt->payable_amount - $newPaid);
            $debt->update([
                'paid_amount' => $newPaid,
                'remaining_amount' => $newRemaining,
                'status' => $newRemaining <= 0 ? 'da_hoan_thanh' : 'con_no',
            ]);
        }

        // Ghi AuditLog
        AuditLog::log('cancel_receipt', 'KT_TC', [
            'entity_type' => FeeReceipt::class,
            'entity_id' => $receipt->id,
            'description' => "Kế toán trưởng hủy phiếu {$receipt->receipt_number}. Lý do: " . $request->input('cancel_reason'),
            'old_values' => ['status' => FeeReceipt::STATUS_DA_THU],
            'new_values' => [
                'status' => FeeReceipt::STATUS_DA_HUY,
                'cancel_reason' => $request->input('cancel_reason'),
                'cancelled_by' => $user->id,
            ],
        ]);

        return back()->with('success', "Đã hủy phiếu thu {$receipt->receipt_number} thành công.");
    }
}
