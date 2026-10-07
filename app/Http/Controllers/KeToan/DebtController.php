<?php

namespace App\Http\Controllers\KeToan;

use App\Http\Controllers\Controller;
use App\Models\FeeCatalog;
use App\Models\StudentClass;
use App\Models\StudentDebt;
use App\Models\Student;
use App\Models\TrainingProgram;
use App\Models\Batch;
use App\Models\AuditLog;
use Illuminate\Http\Request;

class DebtController extends Controller
{
    /**
     * Danh sách theo dõi Công nợ sinh viên (Phòng KHTC)
     */
    public function index(Request $request)
    {
        $classes = StudentClass::whereNull('parent_class_id')
            ->where('status', '!=', 'inactive')
            ->orderBy('name')
            ->get();

        $batches = Batch::where('status', 'active')->orderByDesc('name')->get();

        $query = StudentDebt::with([
            'student.classHistory.fromClass',
            'student.decisions',
            'student.studentClass',
            'studentClass',
            'feeCatalog',
        ]);

        if ($request->filled('class_id')) {
            $query->where('class_id', $request->input('class_id'));
        }

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        if ($request->filled('semester_number')) {
            $query->where('semester_number', $request->input('semester_number'));
        }

        // Lọc theo trạng thái học vụ sinh viên (Đang học, Bảo lưu, Thôi học...)
        if ($request->filled('student_status')) {
            $status = $request->input('student_status');
            $query->whereHas('student', function ($sq) use ($status) {
                $sq->where('status', $status);
            });
        }

        // Lọc theo tuổi nợ (quá hạn)
        if ($request->filled('debt_age')) {
            $today = now()->startOfDay();
            match ($request->input('debt_age')) {
                '7_days' => $query->where('remaining_amount', '>', 0)->where('due_date', '<', $today->copy()->subDays(7)),
                '14_days' => $query->where('remaining_amount', '>', 0)->where('due_date', '<', $today->copy()->subDays(14)),
                '30_days' => $query->where('remaining_amount', '>', 0)->where('due_date', '<', $today->copy()->subDays(30)),
                default => null,
            };
        }

        if ($request->filled('search')) {
            $search = trim($request->input('search'));
            $query->whereHas('student', function ($sq) use ($search) {
                $sq->where('full_name', 'LIKE', "%{$search}%")
                   ->orWhere('student_code', 'LIKE', "%{$search}%")
                   ->orWhere('phone', 'LIKE', "%{$search}%")
                   ->orWhere('id_number', 'LIKE', "%{$search}%");
            });
        }

        $debts = $query->orderByDesc('remaining_amount')->paginate(25)->withQueryString();

        $stats = [
            'total_students_in_debt' => StudentDebt::where('remaining_amount', '>', 0)->distinct('student_id')->count('student_id'),
            'total_debt_amount' => StudentDebt::where('remaining_amount', '>', 0)->sum('remaining_amount'),
            'completed_count' => StudentDebt::where('status', StudentDebt::STATUS_DA_HOAN_THANH)->count(),
            'overdue_count' => StudentDebt::where('status', StudentDebt::STATUS_QUA_HAN)->count(),
        ];

        return view('ke-toan.debts.index', compact('debts', 'classes', 'batches', 'stats'));
    }

    /**
     * Màn hình Phát sinh Công nợ học phí hàng loạt cho Khóa / Ngành / Lớp học
     */
    public function createGenerate()
    {
        $classes = StudentClass::whereNull('parent_class_id')
            ->where('status', '!=', 'inactive')
            ->with(['trainingProgramModel', 'batch'])
            ->withCount(['students' => function($q) {
                $q->where('status', 'dang_hoc');
            }])
            ->orderBy('name')
            ->get();

        $batches = Batch::where('status', 'active')->orderByDesc('name')->get();
        if ($batches->isEmpty()) {
            $batches = Batch::orderByDesc('id')->get();
        }

        $trainingPrograms = TrainingProgram::where('status', 'active')
            ->orderBy('id')
            ->get();
        if ($trainingPrograms->isEmpty()) {
            $trainingPrograms = TrainingProgram::orderBy('id')->get();
        }

        $feeCatalogs = FeeCatalog::where('status', 'active')->orderBy('name')->get();

        return view('ke-toan.debts.generate', compact('classes', 'batches', 'trainingPrograms', 'feeCatalogs'));
    }

    /**
     * Thực thi phát sinh công nợ hàng loạt cho Khóa / Ngành / Lớp học
     */
    public function storeGenerate(Request $request)
    {
        $validated = $request->validate([
            'scope_type' => 'required|in:batch,major,classes',
            'batch_id' => 'nullable|exists:batches,id',
            'training_program_id' => 'nullable|exists:training_programs,id',
            'class_ids' => 'nullable|array',
            'class_ids.*' => 'exists:student_classes,id',
            'semester_number' => 'required|integer|min:1|max:6',
            'due_date' => 'required|date',
            'fee_mode' => 'required|in:auto_by_major,fixed',
            'amount' => 'nullable|numeric|min:0',
            'billing_period' => 'nullable|string|max:150',
            'fee_catalog_id' => 'nullable|exists:fee_catalogs,id',
        ]);

        $classesQuery = StudentClass::whereNull('parent_class_id')
            ->where('status', '!=', 'inactive')
            ->with(['trainingProgramModel', 'batch']);

        $scopeDesc = '';

        if ($validated['scope_type'] === 'batch') {
            if (empty($validated['batch_id'])) {
                return back()->withInput()->with('error', 'Vui lòng chọn Khóa học cần phát sinh học phí.');
            }
            $classesQuery->where('batch_id', $validated['batch_id']);
            if (!empty($validated['training_program_id'])) {
                $classesQuery->where('training_program_id', $validated['training_program_id']);
            }
            $batchObj = Batch::find($validated['batch_id']);
            $scopeDesc = "Khóa " . ($batchObj?->name ?? $validated['batch_id']);
            if (!empty($validated['training_program_id'])) {
                $tpObj = TrainingProgram::find($validated['training_program_id']);
                $scopeDesc .= " - Ngành " . ($tpObj?->name ?? '');
            }
        } elseif ($validated['scope_type'] === 'major') {
            if (empty($validated['training_program_id'])) {
                return back()->withInput()->with('error', 'Vui lòng chọn Ngành đào tạo cần phát sinh học phí.');
            }
            $classesQuery->where('training_program_id', $validated['training_program_id']);
            if (!empty($validated['batch_id'])) {
                $classesQuery->where('batch_id', $validated['batch_id']);
            }
            $tpObj = TrainingProgram::find($validated['training_program_id']);
            $scopeDesc = "Ngành " . ($tpObj?->name ?? $validated['training_program_id']);
            if (!empty($validated['batch_id'])) {
                $batchObj = Batch::find($validated['batch_id']);
                $scopeDesc .= " - Khóa " . ($batchObj?->name ?? '');
            }
        } else {
            // scope_type === 'classes'
            if (empty($validated['class_ids']) || count($validated['class_ids']) === 0) {
                return back()->withInput()->with('error', 'Vui lòng chọn ít nhất một Lớp học cần phát sinh học phí.');
            }
            $classesQuery->whereIn('id', $validated['class_ids']);
            $scopeDesc = count($validated['class_ids']) . " lớp học được chọn";
        }

        $targetClasses = $classesQuery->get();

        if ($targetClasses->isEmpty()) {
            return back()->withInput()->with('error', 'Không tìm thấy lớp học nào phù hợp với phạm vi đã chọn.');
        }

        $semesterNumber = (int)$validated['semester_number'];
        $feeCatalogId = $validated['fee_catalog_id'] ?? null;
        if (!$feeCatalogId) {
            $defaultAmount = !empty($validated['amount']) ? (float)$validated['amount'] : 10500000;
            $catalog = FeeCatalog::firstOrCreate(
                ['code' => "HP_KY_{$semesterNumber}"],
                [
                    'name' => "Học phí Học kỳ {$semesterNumber}",
                    'semester_number' => $semesterNumber,
                    'calculation_unit' => 'ky',
                    'amount' => $defaultAmount,
                    'status' => 'active',
                ]
            );
            $feeCatalogId = $catalog->id;
        }

        $billingPeriod = $validated['billing_period'] ?: "Học phí Học kỳ {$semesterNumber} (Năm học 2026 - 2027)";

        // Lấy tất cả sinh viên đang học thuộc các lớp này
        $targetClassIds = $targetClasses->pluck('id')->toArray();
        $students = Student::whereIn('class_id', $targetClassIds)
            ->where('status', 'dang_hoc')
            ->get();

        if ($students->isEmpty()) {
            return back()->withInput()->with('error', 'Các lớp đã chọn hiện không có sinh viên nào ở trạng thái "Đang học".');
        }

        // Tạo map giữa class_id và training_program / major
        $classMap = $targetClasses->keyBy('id');

        $createdCount = 0;
        $skippedCount = 0;

        foreach ($students as $st) {
            $exists = StudentDebt::where('student_id', $st->id)
                ->where('semester_number', $semesterNumber)
                ->exists();

            if ($exists) {
                $skippedCount++;
                continue;
            }

            // Tính số tiền học phí
            if ($validated['fee_mode'] === 'auto_by_major') {
                $stClass = $classMap->get($st->class_id);
                $progName = mb_strtolower($stClass?->trainingProgramModel?->name ?? $stClass?->name ?? '', 'UTF-8');
                
                // Chăm sóc sắc đẹp hoặc Y học cổ truyền: 9.750.000đ
                if (str_contains($progName, 'sắc đẹp') || str_contains($progName, 'sac dep') ||
                    str_contains($progName, 'cổ truyền') || str_contains($progName, 'co truyen') ||
                    str_contains($progName, 'cssd') || str_contains($progName, 'yhct')) {
                    $stAmount = 9750000;
                } else {
                    // Y sĩ đa khoa, Dược, Điều dưỡng: 10.500.000đ
                    $stAmount = 10500000;
                }
            } else {
                $stAmount = !empty($validated['amount']) ? (float)$validated['amount'] : 10500000;
            }

            StudentDebt::create([
                'student_id' => $st->id,
                'class_id' => $st->class_id,
                'fee_catalog_id' => $feeCatalogId,
                'billing_period' => $billingPeriod,
                'semester_number' => $semesterNumber,
                'original_amount' => $stAmount,
                'discount_amount' => 0,
                'payable_amount' => $stAmount,
                'paid_amount' => 0,
                'remaining_amount' => $stAmount,
                'due_date' => $validated['due_date'],
                'status' => StudentDebt::STATUS_CHUA_NOP,
                'created_by' => auth()->id(),
            ]);
            $createdCount++;
        }

        AuditLog::log('generate_debts', 'KT_TC', [
            'description' => "Phát sinh công nợ Kỳ {$semesterNumber} ({$scopeDesc}): {$createdCount} sinh viên, bỏ qua {$skippedCount}",
        ]);

        $redirectBatchId = $validated['batch_id'] ?? $targetClasses->first()->batch_id;

        return redirect()->route('ke-toan.semester-fees.index', [
            'batch_id' => $redirectBatchId,
            'semester_number' => $semesterNumber,
        ])->with('success', "Đã phát sinh thành công {$createdCount} khoản công nợ học phí ({$scopeDesc} — {$targetClasses->count()} lớp, {$students->count()} sinh viên). Đã bỏ qua {$skippedCount} sinh viên đã có công nợ kỳ này.");
    }
}
