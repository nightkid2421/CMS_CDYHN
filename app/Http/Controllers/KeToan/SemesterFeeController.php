<?php

namespace App\Http\Controllers\KeToan;

use App\Http\Controllers\Controller;
use App\Models\Batch;
use App\Models\Student;
use App\Models\StudentClass;
use App\Models\StudentDebt;
use App\Models\FeeReceipt;
use App\Models\FeeCatalog;
use App\Models\AdmissionFee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SemesterFeeController extends Controller
{
    /**
     * Danh sách Thu học phí sinh viên theo Phân cấp: Khóa ➔ Ngành ➔ Lớp / Học kỳ
     * Hỗ trợ danh sách K26 chung (chưa phân lớp) & các lớp chuyên ngành
     */
    public function index(Request $request)
    {
        // 1. Lấy danh sách Khóa học (K26, K25, K24...)
        $batches = Batch::orderByDesc('start_year')->get();
        if ($batches->isEmpty()) {
            $defaultBatch = Batch::firstOrCreate(
                ['code' => 'K26'],
                ['name' => 'Khóa K26 (2026 - 2029)', 'start_year' => 2026, 'end_year' => 2029, 'status' => 'dang_hoc']
            );
            $batches = collect([$defaultBatch]);
        }

        $selectedBatchId = $request->input('batch_id');
        if (!$selectedBatchId && $batches->isNotEmpty()) {
            $selectedBatchId = $batches->first()->id;
        }

        $selectedBatch = $batches->firstWhere('id', $selectedBatchId) ?: $batches->first();

        // 2. Lấy danh sách các Lớp chính quy thuộc Khóa học đã chọn
        $allClassesQuery = StudentClass::whereNull('parent_class_id')
            ->where('status', '!=', 'inactive');
        
        if ($selectedBatchId) {
            $allClassesQuery->where('batch_id', $selectedBatchId);
        }

        $classes = $allClassesQuery->withCount(['students' => function($q) {
            $q->where('status', 'dang_hoc');
        }])->orderBy('name')->get();

        // Nhóm các lớp theo Ngành đào tạo (Dược, Điều dưỡng, Y sĩ, Sắc đẹp, YHCT)
        $classesByMajor = $classes->groupBy('major_name');

        // Đếm số lượng sinh viên chưa phân lớp trong Khóa học này (K26 chung)
        $unassignedStudentsCount = Student::where('status', 'dang_hoc')
            ->whereNull('class_id')
            ->when($selectedBatchId, fn($q) => $q->where('batch_id', $selectedBatchId))
            ->count();

        // 3. Xây dựng Query lọc Công nợ / Học phí
        $query = StudentDebt::with(['student.studentClass', 'student.batch', 'studentClass', 'feeCatalog', 'receipts']);

        $classFilter = $request->input('class_filter', $request->input('class_id', 'all'));

        if ($classFilter === 'unassigned') {
            // Xem danh sách K26 chung (chưa phân lớp)
            $query->whereHas('student', function ($sq) use ($selectedBatchId) {
                $sq->whereNull('class_id')
                   ->when($selectedBatchId, fn($bq) => $bq->where('batch_id', $selectedBatchId));
            });
        } elseif (is_numeric($classFilter) && $classFilter > 0) {
            // Xem 1 lớp cụ thể
            $query->where('class_id', $classFilter);
        } else {
            // Xem tất cả sinh viên thuộc Khóa học này (cả đã phân lớp và chưa phân lớp)
            if ($selectedBatchId) {
                $query->where(function ($q) use ($selectedBatchId) {
                    $q->whereHas('studentClass', fn($cq) => $cq->where('batch_id', $selectedBatchId))
                      ->orWhereHas('student', fn($sq) => $sq->where('batch_id', $selectedBatchId));
                });
            }
        }

        // Lọc theo Ngành (nếu có)
        if ($request->filled('major_name')) {
            $major = $request->input('major_name');
            $query->where(function($q) use ($major) {
                $q->whereHas('studentClass', function($cq) use ($major) {
                    $cq->where('name', 'LIKE', "%{$major}%")->orWhere('code', 'LIKE', "%{$major}%");
                });
            });
        }

        // Lọc theo Học kỳ (Kỳ 1 -> Kỳ 6)
        if ($request->filled('semester_number')) {
            $query->where('semester_number', $request->input('semester_number'));
        }

        // Lọc theo trạng thái nộp
        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        // Tìm kiếm MSSV, Họ tên, SĐT, CCCD
        if ($request->filled('search')) {
            $search = trim($request->input('search'));
            $query->whereHas('student', function ($sq) use ($search) {
                $sq->where('full_name', 'LIKE', "%{$search}%")
                   ->orWhere('student_code', 'LIKE', "%{$search}%")
                   ->orWhere('phone', 'LIKE', "%{$search}%")
                   ->orWhere('id_number', 'LIKE', "%{$search}%");
            });
        }

        // 4 Thẻ KPI Kế toán (tính theo bộ lọc hiện tại)
        $totalPayable = (clone $query)->sum('payable_amount');
        $totalPaid = (clone $query)->sum('paid_amount');
        $totalRemaining = (clone $query)->sum('remaining_amount');
        $overdueCount = (clone $query)->where('status', StudentDebt::STATUS_QUA_HAN)->count();

        $stats = [
            'total_payable' => $totalPayable,
            'total_paid' => $totalPaid,
            'total_remaining' => $totalRemaining,
            'overdue_count' => $overdueCount,
        ];

        // Thông tin Lớp đang được chọn (nếu có)
        $selectedClass = null;
        $classProgress = null;
        if (is_numeric($classFilter) && $classFilter > 0) {
            $selectedClass = StudentClass::with(['students' => function($q) {
                $q->where('status', 'dang_hoc');
            }])->find($classFilter);

            if ($selectedClass) {
                $totalInClass = $selectedClass->students->count();
                $completedInClass = (clone $query)->where('class_id', $selectedClass->id)->where('status', StudentDebt::STATUS_DA_HOAN_THANH)->count();
                $percent = $totalInClass > 0 ? round(($completedInClass / $totalInClass) * 100) : 0;

                $classProgress = [
                    'total_students' => $totalInClass,
                    'completed_students' => $completedInClass,
                    'percent' => $percent,
                    'total_payable' => $totalPayable,
                    'total_paid' => $totalPaid,
                    'total_remaining' => $totalRemaining,
                ];
            }
        }

        $debts = $query->orderBy('class_id')->orderBy('semester_number')->orderByDesc('remaining_amount')->paginate(25)->withQueryString();

        return view('ke-toan.semester-fees.index', compact(
            'debts',
            'batches',
            'selectedBatch',
            'classes',
            'classesByMajor',
            'unassignedStudentsCount',
            'stats',
            'selectedClass',
            'classProgress',
            'classFilter'
        ));
    }

    /**
     * Phân lớp nhanh cho sinh viên chưa có lớp (từ danh sách K26 chung)
     */
    public function assignClass(Request $request, Student $student)
    {
        $validated = $request->validate([
            'class_id' => 'required|exists:student_classes,id',
        ]);

        $newClass = StudentClass::findOrFail($validated['class_id']);

        DB::transaction(function () use ($student, $newClass) {
            // Cập nhật lớp cho Sinh viên
            $student->update([
                'class_id' => $newClass->id,
                'batch_id' => $newClass->batch_id ?: $student->batch_id,
            ]);

            // Cập nhật class_id cho tất cả các khoản công nợ của sinh viên
            StudentDebt::where('student_id', $student->id)->update([
                'class_id' => $newClass->id,
            ]);
        });

        return back()->with('success', "Đã phân sinh viên {$student->full_name} ({$student->student_code}) vào lớp {$newClass->name} thành công!");
    }

    /**
     * Màn hình thu học phí cho 1 khoản công nợ của sinh viên
     */
    public function collect($debtId)
    {
        $debt = StudentDebt::with(['student', 'studentClass', 'feeCatalog', 'receipts'])->findOrFail($debtId);
        $student = $debt->student;

        // Sinh nội dung chuyển khoản VietQR MB Bank
        $bankAccount = '8381668888';
        $bankName = 'MB Bank';
        $accountHolder = 'TRUONG CAO DANG Y HA NOI';
        $amount = $debt->remaining_amount;
        $transferContent = $student ? $student->getTransferContent($debt->semester_number) : "Hocphi_{$debt->id}";

        $vietQrUrl = "https://img.vietqr.io/image/MB-{$bankAccount}-compact2.png?amount={$amount}&addInfo=" . urlencode($transferContent) . "&accountName=" . urlencode($accountHolder);

        return view('ke-toan.semester-fees.collect', compact(
            'debt',
            'student',
            'bankAccount',
            'bankName',
            'accountHolder',
            'amount',
            'transferContent',
            'vietQrUrl'
        ));
    }

    /**
     * Lưu phiếu thu tiền học phí theo kỳ (xuất Phiếu thu 2 liên A4)
     */
    public function store(Request $request, $debtId)
    {
        $debt = StudentDebt::with('student')->findOrFail($debtId);

        $validated = $request->validate([
            'amount' => 'required|numeric|min:10000|max:' . $debt->remaining_amount,
            'payment_method' => 'required|in:tien_mat,chuyen_khoan',
            'payment_date' => 'required|date',
            'content' => 'required|string|max:255',
            'note' => 'nullable|string|max:500',
        ]);

        return DB::transaction(function () use ($debt, $validated) {
            $receiptNumber = FeeReceipt::generateReceiptNumber();

            // 1. Tạo bản ghi Phiếu thu Kế toán
            $receipt = FeeReceipt::create([
                'receipt_number' => $receiptNumber,
                'student_debt_id' => $debt->id,
                'student_id' => $debt->student_id,
                'class_id' => $debt->class_id,
                'payer_name' => $debt->student ? $debt->student->full_name : 'Sinh viên',
                'payer_phone' => $debt->student ? $debt->student->phone : '',
                'amount' => $validated['amount'],
                'payment_method' => $validated['payment_method'],
                'content' => $validated['content'],
                'collector_id' => auth()->id(),
                'collected_at' => $validated['payment_date'],
                'status' => FeeReceipt::STATUS_DA_THU,
            ]);

            // 2. Cập nhật lại số tiền đã đóng & công nợ
            $newPaid = $debt->paid_amount + $validated['amount'];
            $newRemaining = max(0, $debt->payable_amount - $newPaid);
            $newStatus = $newRemaining <= 0 ? StudentDebt::STATUS_DA_HOAN_THANH : StudentDebt::STATUS_CON_NO;

            $debt->update([
                'paid_amount' => $newPaid,
                'remaining_amount' => $newRemaining,
                'status' => $newStatus,
            ]);

            return redirect()->route('ke-toan.receipts.print', $receipt->id)
                ->with('success', "Thu học phí thành công số tiền " . number_format($validated['amount']) . " đ. Đã tạo Phiếu thu số: {$receiptNumber}");
        });
    }

    /**
     * Xem chi tiết lịch sử đóng học phí của 1 khoản công nợ
     */
    public function show($debtId)
    {
        $debt = StudentDebt::with(['student.studentClass', 'feeCatalog', 'receipts.collector'])->findOrFail($debtId);
        $student = $debt->student;

        return view('ke-toan.semester-fees.show', compact('debt', 'student'));
    }

    /**
     * Mẫu in Bảng kê thu học phí toàn bộ Lớp (Khổ A4 ngang chuẩn Trường)
     */
    public function printClassReport(Request $request)
    {
        $classId = $request->input('class_id');
        $semesterNumber = $request->input('semester_number', 1);

        if (!$classId || $classId === 'unassigned') {
            return redirect()->route('ke-toan.semester-fees.index')
                ->with('warning', 'Vui lòng chọn một Lớp học cụ thể trước khi in bảng kê thu học phí.');
        }

        $studentClass = StudentClass::with(['homeroomTeacher', 'batch', 'organization'])->findOrFail($classId);

        $debts = StudentDebt::with(['student', 'receipts'])
            ->where('class_id', $classId)
            ->where('semester_number', $semesterNumber)
            ->orderBy('id')
            ->get();

        $totalPayable = $debts->sum('payable_amount');
        $totalPaid = $debts->sum('paid_amount');
        $totalRemaining = $debts->sum('remaining_amount');

        return view('ke-toan.semester-fees.print-class-report', compact(
            'studentClass',
            'debts',
            'semesterNumber',
            'totalPayable',
            'totalPaid',
            'totalRemaining'
        ));
    }
}
