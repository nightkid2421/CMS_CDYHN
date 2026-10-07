<?php

namespace App\Http\Controllers\DaoTao;

use App\Http\Controllers\Controller;
use App\Models\Batch;
use App\Models\Grade;
use App\Models\Notification;
use App\Models\RetakeFee;
use App\Models\Student;
use App\Models\StudentClass;
use App\Models\Subject;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RetakeRegistrationController extends Controller
{
    /**
     * Màn hình Xét & Đăng ký Học lại, Thi lại của Phòng Đào tạo
     * Phòng Đào tạo rà soát sinh viên nợ môn / điểm < 5.0 và đánh dấu chuyển sang Kế toán thu tiền
     */
    public function index(Request $request)
    {
        $batches = Batch::orderByDesc('start_year')->get();
        $selectedBatchId = $request->input('batch_id', $batches->first()?->id);
        
        $classes = StudentClass::whereNull('parent_class_id')
            ->when($selectedBatchId, fn($q) => $q->where('batch_id', $selectedBatchId))
            ->orderBy('name')
            ->get();
        $classesByMajor = $classes->groupBy('major_name');

        $subjects = Subject::active()->orderBy('name')->get();

        // 1. Danh sách sinh viên có điểm "Không đạt" (< 5.0) hoặc nợ môn cần xét
        $failedGradesQuery = Grade::with(['student.studentClass', 'student.batch', 'classSubject.subject', 'classSubject.semester'])
            ->where(function ($q) {
                $q->where('grade_status', 'khong_dat')
                  ->orWhere('average_score', '<', 5.0);
            });

        if ($selectedBatchId) {
            $failedGradesQuery->whereHas('student', fn($sq) => $sq->where('batch_id', $selectedBatchId));
        }

        if ($request->filled('class_id')) {
            $failedGradesQuery->whereHas('student', fn($sq) => $sq->where('class_id', $request->class_id));
        }

        if ($request->filled('subject_id')) {
            $failedGradesQuery->whereHas('classSubject', fn($csq) => $csq->where('subject_id', $request->subject_id));
        }

        if ($request->filled('search')) {
            $search = trim($request->search);
            $failedGradesQuery->whereHas('student', function ($sq) use ($search) {
                $sq->where('full_name', 'LIKE', "%{$search}%")
                  ->orWhere('student_code', 'LIKE', "%{$search}%")
                  ->orWhere('phone', 'LIKE', "%{$search}%");
            });
        }

        $failedGrades = $failedGradesQuery->orderByDesc('id')->paginate(15, ['*'], 'failed_page')->withQueryString();

        // 2. Danh sách các lượt thi lại/học lại ĐÃ CHUYỂN sang Kế toán
        $transferredQuery = RetakeFee::with(['student.studentClass', 'student.batch', 'collector'])
            ->when($selectedBatchId, fn($q) => $q->where('batch_id', $selectedBatchId));

        if ($request->filled('class_id')) {
            $transferredQuery->where('class_id', $request->class_id);
        }

        if ($request->filled('type') && $request->type !== 'all') {
            $transferredQuery->where('type', $request->type);
        }

        if ($request->filled('status') && $request->status !== 'all') {
            $transferredQuery->where('status', $request->status);
        }

        $transferredFees = $transferredQuery->orderByDesc('id')->paginate(20, ['*'], 'transferred_page')->withQueryString();

        // Thống kê nhanh của Phòng Đào tạo
        $stats = [
            'total_failed' => (clone $failedGradesQuery)->count(),
            'total_transferred' => (clone $transferredQuery)->count(),
            'total_paid_by_accountant' => (clone $transferredQuery)->where('status', RetakeFee::STATUS_DA_THU)->count(),
            'total_pending_accountant' => (clone $transferredQuery)->where('status', RetakeFee::STATUS_CHUA_THU)->count(),
        ];

        return view('dao-tao.retakes.index', compact(
            'batches',
            'selectedBatchId',
            'classes',
            'classesByMajor',
            'subjects',
            'failedGrades',
            'transferredFees',
            'stats'
        ));
    }

    /**
     * Phòng Đào tạo đánh dấu 1 sinh viên & Chuyển sang Kế toán thu tiền
     */
    public function transferToAccountant(Request $request)
    {
        $validated = $request->validate([
            'student_id' => 'required|exists:students,id',
            'type' => 'required|in:hoc_lai,thi_lai,cai_thien',
            'subject_name' => 'required|string|max:255',
            'subject_code' => 'nullable|string|max:50',
            'credits' => 'required|integer|min:1|max:10',
            'unit_price' => 'required|numeric|min:0',
            'session_name' => 'required|string|max:255',
            'semester_number' => 'nullable|integer|between:1,6',
            'academic_year' => 'nullable|string|max:50',
            'note' => 'nullable|string|max:500',
        ]);

        $student = Student::with(['studentClass', 'batch'])->findOrFail($validated['student_id']);
        $totalAmount = $validated['credits'] * $validated['unit_price'];
        $receiptNumber = RetakeFee::generateReceiptNumber($validated['type']);

        $retakeFee = DB::transaction(function () use ($validated, $student, $totalAmount, $receiptNumber) {
            $fee = RetakeFee::create([
                'receipt_number' => $receiptNumber,
                'student_id'     => $student->id,
                'class_id'       => $student->class_id,
                'batch_id'       => $student->batch_id,
                'type'           => $validated['type'],
                'subject_name'   => $validated['subject_name'],
                'subject_code'   => $validated['subject_code'],
                'credits'        => $validated['credits'],
                'unit_price'     => $validated['unit_price'],
                'total_amount'   => $totalAmount,
                'paid_amount'    => 0, // Chờ kế toán thu
                'payment_method' => 'chuyen_khoan',
                'status'         => RetakeFee::STATUS_CHUA_THU,
                'semester_number'=> $validated['semester_number'] ?: 1,
                'academic_year'  => $validated['academic_year'] ?: '2026 - 2027',
                'session_name'   => $validated['session_name'],
                'note'           => $validated['note'] ?: "Do Phòng Đào tạo chuyển sang xét {$validated['type']}",
                'collector_id'   => null,
                'source'         => RetakeFee::SOURCE_DAO_TAO, // Đào tạo chuyển
            ]);

            return $fee;
        });

        return back()->with('success', "Đã đánh dấu & chuyển sinh viên {$student->full_name} ({$student->student_code}) sang Kế toán thu tiền môn {$validated['subject_name']}. Mã phiếu chờ thu: {$receiptNumber}");
    }

    /**
     * Phòng Đào tạo chuyển HÀNG LOẠT sinh viên nợ môn sang Kế toán thu tiền
     */
    public function batchTransfer(Request $request)
    {
        $validated = $request->validate([
            'grade_ids' => 'required|array|min:1',
            'grade_ids.*' => 'exists:grades,id',
            'type' => 'required|in:hoc_lai,thi_lai,cai_thien',
            'session_name' => 'required|string|max:255',
            'unit_price' => 'required|numeric|min:0',
        ]);

        $grades = Grade::with(['student.studentClass', 'classSubject.subject', 'classSubject.semester'])
            ->whereIn('id', $validated['grade_ids'])
            ->get();

        $count = 0;
        DB::transaction(function () use ($grades, $validated, &$count) {
            foreach ($grades as $g) {
                $st = $g->student;
                if (!$st) continue;

                $subj = $g->classSubject?->subject;
                $subjectName = $subj ? $subj->name : 'Môn học';
                $subjectCode = $subj ? $subj->code : '';
                $credits = ($validated['type'] === 'thi_lai') ? 1 : ($subj ? $subj->credits : 3);
                $totalAmount = $credits * $validated['unit_price'];

                $receiptNumber = RetakeFee::generateReceiptNumber($validated['type']);

                RetakeFee::create([
                    'receipt_number' => $receiptNumber,
                    'student_id'     => $st->id,
                    'class_id'       => $st->class_id,
                    'batch_id'       => $st->batch_id,
                    'type'           => $validated['type'],
                    'subject_name'   => $subjectName,
                    'subject_code'   => $subjectCode,
                    'credits'        => $credits,
                    'unit_price'     => $validated['unit_price'],
                    'total_amount'   => $totalAmount,
                    'paid_amount'    => 0,
                    'payment_method' => 'chuyen_khoan',
                    'status'         => RetakeFee::STATUS_CHUA_THU,
                    'semester_number'=> $g->classSubject?->semester?->semester_number ?: 1,
                    'academic_year'  => '2026 - 2027',
                    'session_name'   => $validated['session_name'],
                    'note'           => "Đào tạo chuyển hàng loạt danh sách nợ môn " . ($subj ? $subj->name : ''),
                    'source'         => RetakeFee::SOURCE_DAO_TAO,
                ]);

                $count++;
            }
        });

        return back()->with('success', "Đã chuyển thành công {$count} sinh viên sang Phòng Kế toán để tiến hành thu tiền!");
    }
}
