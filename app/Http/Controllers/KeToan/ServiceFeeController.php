<?php

namespace App\Http\Controllers\KeToan;

use App\Http\Controllers\Controller;
use App\Models\ServiceFee;
use App\Models\Student;
use App\Models\StudentClass;
use App\Models\AuditLog;
use App\Services\QrCodeService;
use Illuminate\Http\Request;

class ServiceFeeController extends Controller
{
    /**
     * Danh sách các khoản thu dịch vụ (HSSV: thẻ SV, đồng phục; Đào tạo: cấp lại bằng, chứng chỉ)
     */
    public function index(Request $request)
    {
        $query = ServiceFee::with(['student', 'studentClass', 'collector']);

        if ($request->filled('search')) {
            $search = trim($request->input('search'));
            $query->where(function ($q) use ($search) {
                $q->where('receipt_number', 'LIKE', "%{$search}%")
                  ->orWhere('service_name', 'LIKE', "%{$search}%")
                  ->orWhereHas('student', function ($sq) use ($search) {
                      $sq->where('full_name', 'LIKE', "%{$search}%")
                         ->orWhere('student_code', 'LIKE', "%{$search}%");
                  });
            });
        }

        if ($request->filled('service_type')) {
            $query->where('service_type', $request->input('service_type'));
        }

        if ($request->filled('source_department')) {
            $query->where('source_department', $request->input('source_department'));
        }

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        $fees = $query->orderByDesc('created_at')->paginate(25)->withQueryString();

        $stats = [
            'total_count' => ServiceFee::where('status', ServiceFee::STATUS_DA_THU)->count(),
            'total_amount' => ServiceFee::where('status', ServiceFee::STATUS_DA_THU)->sum('total_amount'),
            'hssv_amount' => ServiceFee::where('status', ServiceFee::STATUS_DA_THU)->where('source_department', 'HSSV')->sum('total_amount'),
            'daotao_amount' => ServiceFee::where('status', ServiceFee::STATUS_DA_THU)->where('source_department', 'DAO_TAO')->sum('total_amount'),
        ];

        return view('ke-toan.service-fees.index', compact('fees', 'stats'));
    }

    /**
     * Màn hình lập phiếu thu dịch vụ phát sinh
     */
    public function create()
    {
        $classes = StudentClass::where('status', 'active')->orderBy('name')->get();
        return view('ke-toan.service-fees.create', compact('classes'));
    }

    /**
     * Tìm kiếm sinh viên qua AJAX
     */
    public function searchStudent(Request $request)
    {
        $search = trim($request->input('q'));
        if (empty($search)) {
            return response()->json([]);
        }

        $students = Student::with('studentClass')
            ->where('full_name', 'LIKE', "%{$search}%")
            ->orWhere('student_code', 'LIKE', "%{$search}%")
            ->limit(15)
            ->get()
            ->map(function ($s) {
                return [
                    'id' => $s->id,
                    'student_code' => $s->student_code,
                    'full_name' => $s->full_name,
                    'class_name' => $s->studentClass?->name ?? '—',
                    'class_id' => $s->class_id,
                    'formatted_address' => $s->formatted_address,
                    'phone' => $s->phone,
                    'birth_date' => $s->birth_date ? $s->birth_date->format('d/m/Y') : '',
                ];
            });

        return response()->json($students);
    }

    /**
     * Lưu phiếu thu dịch vụ
     */
    public function store(Request $request)
    {
        $request->validate([
            'student_id' => 'required|exists:students,id',
            'service_type' => 'required|string',
            'service_name' => 'required|string|max:200',
            'amount' => 'required|numeric|min:1000',
            'quantity' => 'required|integer|min:1',
            'source_department' => 'required|in:HSSV,DAO_TAO',
            'payment_method' => 'required|in:tien_mat,chuyen_khoan',
            'notes' => 'nullable|string|max:500',
        ]);

        $student = Student::findOrFail($request->input('student_id'));
        $qty = (int)$request->input('quantity', 1);
        $amount = (float)$request->input('amount');
        $total = $qty * $amount;

        // Sinh mã phiếu DV
        $prefix = 'DV' . date('ym');
        $last = ServiceFee::where('receipt_number', 'LIKE', "{$prefix}%")->orderByDesc('id')->first();
        $nextNum = 1;
        if ($last) {
            $numPart = (int)substr($last->receipt_number, -4);
            $nextNum = $numPart + 1;
        }
        $receiptNumber = $prefix . str_pad($nextNum, 4, '0', STR_PAD_LEFT);

        $fee = ServiceFee::create([
            'receipt_number' => $receiptNumber,
            'student_id' => $student->id,
            'class_id' => $student->class_id,
            'service_type' => $request->input('service_type'),
            'service_name' => $request->input('service_name'),
            'amount' => $amount,
            'quantity' => $qty,
            'total_amount' => $total,
            'source_department' => $request->input('source_department'),
            'status' => ServiceFee::STATUS_DA_THU,
            'payment_method' => $request->input('payment_method'),
            'collected_at' => now(),
            'collected_by' => auth()->id(),
            'notes' => $request->input('notes'),
        ]);

        AuditLog::log('collect_service_fee', 'KT_TC', [
            'entity_type' => ServiceFee::class,
            'entity_id' => $fee->id,
            'description' => "Thu phí dịch vụ {$fee->service_name} cho sinh viên {$student->full_name} ({$student->student_code}). Số tiền: " . number_format($total) . " đ",
            'new_values' => $fee->toArray(),
        ]);

        return redirect()->route('ke-toan.service-fees.index')
            ->with('success', "Đã lập phiếu thu dịch vụ {$receiptNumber} thành công (" . number_format($total) . " đ).");
    }

    /**
     * Mẫu in Biên lai dịch vụ Mẫu 01-TT (2 liên A4)
     */
    public function print($id)
    {
        $fee = ServiceFee::with(['student', 'studentClass', 'collector'])->findOrFail($id);
        return view('ke-toan.service-fees.print', compact('fee'));
    }

    /**
     * Hủy phiếu thu dịch vụ (Chỉ Kế toán trưởng)
     */
    public function cancel(Request $request, $id)
    {
        $user = auth()->user();
        if (!$user || !$user->isChiefAccountant()) {
            return back()->with('error', 'Chỉ Kế toán trưởng hoặc Trưởng phòng KHTC mới có quyền hủy phiếu thu dịch vụ.');
        }

        $fee = ServiceFee::findOrFail($id);

        $request->validate([
            'cancel_reason' => 'required|string|min:5|max:500',
        ]);

        $fee->update([
            'status' => ServiceFee::STATUS_DA_HUY,
            'cancel_reason' => $request->input('cancel_reason'),
            'cancelled_by' => $user->id,
            'cancelled_at' => now(),
        ]);

        AuditLog::log('cancel_service_fee', 'KT_TC', [
            'entity_type' => ServiceFee::class,
            'entity_id' => $fee->id,
            'description' => "Hủy phiếu thu dịch vụ {$fee->receipt_number}. Lý do: " . $request->input('cancel_reason'),
        ]);

        return back()->with('success', "Đã hủy phiếu thu dịch vụ {$fee->receipt_number}.");
    }
}
