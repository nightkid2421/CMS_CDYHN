<?php

namespace App\Http\Controllers\KeToan;

use App\Http\Controllers\Controller;
use App\Models\BankTransaction;
use App\Models\FeeReceipt;
use App\Models\Student;
use App\Models\StudentDebt;
use App\Models\AdmissionCandidate;
use App\Models\AdmissionFee;
use App\Models\AuditLog;
use Illuminate\Http\Request;
use PhpOffice\PhpSpreadsheet\IOFactory;

class BankReconciliationController extends Controller
{
    /**
     * Màn hình đối soát ngân hàng VietQR MB Bank
     */
    public function index(Request $request)
    {
        $query = BankTransaction::with(['student', 'candidate', 'receipt', 'processor']);

        if ($request->filled('search')) {
            $search = trim($request->input('search'));
            $query->where(function ($q) use ($search) {
                $q->where('transaction_code', 'LIKE', "%{$search}%")
                  ->orWhere('description', 'LIKE', "%{$search}%")
                  ->orWhereHas('student', function ($sq) use ($search) {
                      $sq->where('full_name', 'LIKE', "%{$search}%")
                         ->orWhere('student_code', 'LIKE', "%{$search}%");
                  });
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        if ($request->filled('matched_type')) {
            $query->where('matched_type', $request->input('matched_type'));
        }

        $transactions = $query->orderByDesc('transaction_date')->paginate(30)->withQueryString();

        $stats = [
            'total_count' => BankTransaction::count(),
            'total_amount' => BankTransaction::sum('amount'),
            'matched_count' => BankTransaction::where('status', BankTransaction::STATUS_MATCHED)->count(),
            'matched_amount' => BankTransaction::where('status', BankTransaction::STATUS_MATCHED)->sum('amount'),
            'pending_count' => BankTransaction::where('status', BankTransaction::STATUS_PENDING)->count(),
            'pending_amount' => BankTransaction::where('status', BankTransaction::STATUS_PENDING)->sum('amount'),
        ];

        return view('ke-toan.reconciliation.index', compact('transactions', 'stats'));
    }

    /**
     * Import file sao kê Excel từ Ngân hàng (MB Bank)
     */
    public function importStatement(Request $request)
    {
        $request->validate([
            'statement_file' => 'required|file|mimes:xlsx,xls,csv|max:10240',
        ]);

        $file = $request->file('statement_file');
        $spreadsheet = IOFactory::load($file->getRealPath());
        $sheet = $spreadsheet->getActiveSheet();
        $rows = $sheet->toArray(null, true, true, true);

        $imported = 0;
        $matched = 0;

        foreach ($rows as $index => $row) {
            if ($index < 2) continue; // Bỏ qua tiêu đề

            // Cột dữ liệu sao kê (Ngày GD, Số tiền, Nội dung, Mã GD)
            $transDate = !empty($row['A']) ? trim($row['A']) : null;
            $transCode = !empty($row['B']) ? trim($row['B']) : null;
            $amountRaw = !empty($row['C']) ? str_replace([',', '.'], '', trim($row['C'])) : 0;
            $amount = (float)$amountRaw;
            $description = !empty($row['D']) ? trim($row['D']) : (!empty($row['E']) ? trim($row['E']) : '');

            if ($amount <= 0 || empty($description)) {
                continue;
            }

            // Phân tích nội dung chuyển khoản theo cú pháp:
            // Hocphi_mã SV_tên SV_ngày sinh_Ngành
            $student = null;
            $matchedType = 'unmatched';
            $matchedStatus = BankTransaction::STATUS_PENDING;
            $receiptId = null;

            // Tìm mã sinh viên trong nội dung chuyển khoản
            // VD: 26C2001 hoặc SV26001
            preg_match('/([0-9]{2}[A-Z][0-9]{3,5}|SV[0-9]{4,8})/i', $description, $matches);
            if (!empty($matches[1])) {
                $code = strtoupper($matches[1]);
                $student = Student::where('student_code', $code)->first();
            }

            // Nếu không tìm thấy bằng regex, tìm kiếm theo tên sinh viên không dấu
            if (!$student) {
                // Kiểm tra từ khóa Hocphi
                if (stripos($description, 'Hocphi') !== false || stripos($description, 'HP') !== false) {
                    $parts = explode('_', $description);
                    if (count($parts) >= 2) {
                        $candidateCode = trim($parts[1]);
                        $student = Student::where('student_code', $candidateCode)->first();
                    }
                }
            }

            // Nếu khớp sinh viên, thử gạch nợ tự động
            if ($student) {
                $matchedType = 'hoc_phi';
                // Tìm khoản nợ gần nhất chưa hoàn thành
                $debt = StudentDebt::where('student_id', $student->id)
                    ->whereIn('status', ['chua_nop', 'con_no', 'qua_han'])
                    ->orderBy('semester_number')
                    ->first();

                if ($debt) {
                    $receiptNumber = 'PT' . date('ymd') . rand(1000, 9999);
                    $receipt = FeeReceipt::create([
                        'receipt_number' => $receiptNumber,
                        'student_debt_id' => $debt->id,
                        'student_id' => $student->id,
                        'class_id' => $student->class_id,
                        'payer_name' => $student->full_name,
                        'payer_phone' => $student->phone,
                        'amount' => $amount,
                        'payment_method' => 'chuyen_khoan',
                        'content' => "Thu học phí tự động từ sao kê: {$transCode} - {$description}",
                        'status' => FeeReceipt::STATUS_DA_THU,
                        'collected_at' => now(),
                        'collected_by' => auth()->id(),
                    ]);

                    $newPaid = (float)$debt->paid_amount + $amount;
                    $newRemaining = max(0, (float)$debt->payable_amount - $newPaid);
                    $debt->update([
                        'paid_amount' => $newPaid,
                        'remaining_amount' => $newRemaining,
                        'status' => $newRemaining <= 0 ? 'da_hoan_thanh' : 'con_no',
                    ]);

                    $matchedStatus = BankTransaction::STATUS_MATCHED;
                    $receiptId = $receipt->id;
                    $matched++;
                }
            }

            BankTransaction::create([
                'transaction_code' => $transCode ?: ('TX' . time() . rand(100, 999)),
                'bank_name' => 'MB Bank',
                'account_number' => '8381668888',
                'transaction_date' => $transDate ? date('Y-m-d H:i:s', strtotime($transDate)) : now(),
                'amount' => $amount,
                'description' => $description,
                'student_id' => $student?->id,
                'matched_type' => $matchedType,
                'status' => $matchedStatus,
                'fee_receipt_id' => $receiptId,
                'processed_at' => now(),
                'processed_by' => auth()->id(),
            ]);

            $imported++;
        }

        AuditLog::log('import_bank_statement', 'KT_TC', [
            'description' => "Import sao kê ngân hàng: {$imported} giao dịch, tự động khớp gạch nợ: {$matched} giao dịch",
        ]);

        return redirect()->route('ke-toan.reconciliation.index')
            ->with('success', "Đã import thành công {$imported} giao dịch sao kê, tự động khớp thành công {$matched} giao dịch!");
    }

    /**
     * Khớp thủ công giao dịch ngân hàng
     */
    public function manualMatch(Request $request, $id)
    {
        $tx = BankTransaction::findOrFail($id);
        $request->validate([
            'student_id' => 'required|exists:students,id',
            'debt_id' => 'nullable|exists:student_debts,id',
        ]);

        $student = Student::findOrFail($request->input('student_id'));
        $debt = null;
        if ($request->filled('debt_id')) {
            $debt = StudentDebt::findOrFail($request->input('debt_id'));
        } else {
            $debt = StudentDebt::where('student_id', $student->id)
                ->whereIn('status', ['chua_nop', 'con_no', 'qua_han'])
                ->orderBy('semester_number')
                ->first();
        }

        $receiptNumber = 'PT' . date('ymd') . rand(1000, 9999);
        $receipt = FeeReceipt::create([
            'receipt_number' => $receiptNumber,
            'student_debt_id' => $debt?->id,
            'student_id' => $student->id,
            'class_id' => $student->class_id,
            'payer_name' => $student->full_name,
            'payer_phone' => $student->phone,
            'amount' => $tx->amount,
            'payment_method' => 'chuyen_khoan',
            'content' => "Gạch nợ thủ công khớp sao kê: {$tx->transaction_code} - {$tx->description}",
            'status' => FeeReceipt::STATUS_DA_THU,
            'collected_at' => $tx->transaction_date ?: now(),
            'collected_by' => auth()->id(),
        ]);

        if ($debt) {
            $newPaid = (float)$debt->paid_amount + (float)$tx->amount;
            $newRemaining = max(0, (float)$debt->payable_amount - $newPaid);
            $debt->update([
                'paid_amount' => $newPaid,
                'remaining_amount' => $newRemaining,
                'status' => $newRemaining <= 0 ? 'da_hoan_thanh' : 'con_no',
            ]);
        }

        $tx->update([
            'student_id' => $student->id,
            'matched_type' => 'hoc_phi',
            'fee_receipt_id' => $receipt->id,
            'status' => BankTransaction::STATUS_MATCHED,
            'processed_at' => now(),
            'processed_by' => auth()->id(),
            'notes' => 'Khớp thủ công bởi ' . auth()->user()->full_name,
        ]);

        AuditLog::log('manual_match_bank', 'KT_TC', [
            'entity_type' => BankTransaction::class,
            'entity_id' => $tx->id,
            'description' => "Khớp thủ công GD {$tx->transaction_code} ({$tx->amount} đ) cho SV {$student->full_name} ({$student->student_code})",
        ]);

        return back()->with('success', "Đã gán khớp thủ công cho SV {$student->full_name} và sinh phiếu {$receiptNumber} thành công.");
    }
}
