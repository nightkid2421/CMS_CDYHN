<?php

namespace App\Http\Controllers\KeToan;

use App\Http\Controllers\Controller;
use App\Models\AdmissionCandidate;
use App\Models\AdmissionFee;
use App\Models\Batch;
use App\Models\FeeReceipt;
use App\Models\RetakeFee;
use App\Models\Student;
use App\Models\StudentClass;
use App\Models\StudentDebt;
use App\Models\ServiceFee;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class FinancialReportController extends Controller
{
    /**
     * Helper: Tổng hợp các giao dịch thu tiền trong một khoảng thời gian
     */
    private function getTransactionsBetween($startDate, $endDate)
    {
        $start = Carbon::parse($startDate)->startOfDay();
        $end = Carbon::parse($endDate)->endOfDay();

        $transactions = collect();

        // 1. Thu học phí chính quy / công nợ (FeeReceipt)
        $receipts = FeeReceipt::with(['student.studentClass', 'student.batch', 'collector'])
            ->where('status', FeeReceipt::STATUS_DA_THU)
            ->whereBetween('collected_at', [$start, $end])
            ->get();

        foreach ($receipts as $r) {
            $st = $r->student;
            $cl = $r->studentClass ?: ($st ? $st->studentClass : null);
            $bt = $st ? $st->batch : null;

            $transactions->push((object)[
                'id' => 'RCP_' . $r->id,
                'receipt_number' => $r->receipt_number,
                'type' => 'hoc_phi_chinh_quy',
                'type_label' => 'Học phí chính quy',
                'payer_name' => $r->payer_name ?: ($st ? $st->full_name : 'Sinh viên'),
                'student_code' => $st ? $st->student_code : '—',
                'class_name' => $cl ? $cl->name : ($bt ? $bt->code . ' Chung' : 'Chưa phân lớp'),
                'major_name' => $cl ? $cl->major_name : 'Y Dược',
                'batch_name' => $bt ? $bt->name : 'K26',
                'batch_id' => $bt ? $bt->id : null,
                'amount' => (float)$r->amount,
                'payment_method' => $r->payment_method,
                'payment_date' => $r->collected_at,
                'collector_name' => $r->collector ? ($r->collector->full_name ?: $r->collector->username) : 'Kế toán',
                'note' => $r->content,
            ]);
        }

        // 2. Thu tiền học lại & thi lại (RetakeFee)
        $retakeFees = RetakeFee::with(['student.studentClass', 'student.batch', 'collector'])
            ->where('status', RetakeFee::STATUS_DA_THU)
            ->whereBetween('payment_date', [$start, $end])
            ->get();

        foreach ($retakeFees as $rf) {
            $st = $rf->student;
            $cl = $rf->studentClass ?: ($st ? $st->studentClass : null);
            $bt = $rf->batch ?: ($st ? $st->batch : null);

            $transactions->push((object)[
                'id' => 'RTK_' . $rf->id,
                'receipt_number' => $rf->receipt_number,
                'type' => 'hoc_lai_thi_lai',
                'type_label' => $rf->type_label,
                'payer_name' => $st ? $st->full_name : 'Sinh viên',
                'student_code' => $st ? $st->student_code : '—',
                'class_name' => $cl ? $cl->name : ($bt ? $bt->code . ' Chung' : 'Chưa phân lớp'),
                'major_name' => $cl ? $cl->major_name : 'Y Dược',
                'batch_name' => $bt ? $bt->name : 'K26',
                'batch_id' => $bt ? $bt->id : null,
                'amount' => (float)($rf->paid_amount ?: $rf->total_amount),
                'payment_method' => $rf->payment_method,
                'payment_date' => $rf->payment_date ?: $rf->created_at,
                'collector_name' => $rf->collector ? ($rf->collector->full_name ?: $rf->collector->username) : 'Kế toán',
                'note' => "Môn: {$rf->subject_name} ({$rf->session_name})",
            ]);
        }

        // 3. Thu nhập học & lệ phí đầu khóa (AdmissionFee)
        $admFees = AdmissionFee::with(['candidate'])
            ->where(function ($q) use ($start, $end) {
                $q->whereBetween('payment_date', [$start, $end])
                  ->orWhereBetween('tuition_paid_at', [$start, $end])
                  ->orWhereBetween('other_fee_paid_at', [$start, $end]);
            })
            ->get();

        foreach ($admFees as $af) {
            $cand = $af->candidate;
            // Nếu có thu học phí qua Bank
            if ($af->tuition_paid_at && Carbon::parse($af->tuition_paid_at)->between($start, $end)) {
                $transactions->push((object)[
                    'id' => 'ADM_HP_' . $af->id,
                    'receipt_number' => 'PT-HP' . ($cand ? $cand->candidate_code : $af->id),
                    'type' => 'hoc_phi_nhap_hoc',
                    'type_label' => 'Học phí Kỳ I (Bank)',
                    'payer_name' => $cand ? $cand->full_name : 'Thí sinh',
                    'student_code' => $cand ? $cand->candidate_code : '—',
                    'class_name' => 'K26 Chung',
                    'major_name' => $cand ? $cand->major_name : 'Y Dược',
                    'batch_name' => 'Khóa K26 (2026 - 2029)',
                    'batch_id' => 1,
                    'amount' => (float)($af->tuition_fee ?: $af->total_paid),
                    'payment_method' => $af->tuition_payment_method ?: 'chuyen_khoan',
                    'payment_date' => Carbon::parse($af->tuition_paid_at),
                    'collector_name' => 'Kế toán',
                    'note' => 'Học phí Kỳ I nhập học',
                ]);
            }

            // Nếu có thu 8 khoản lệ phí
            if ($af->other_fee_paid_at && Carbon::parse($af->other_fee_paid_at)->between($start, $end)) {
                $otherAmount = (float)($af->material_fee + $af->admission_fee + $af->student_card_fee + $af->health_check_fee + $af->practice_uniform_fee + $af->uniform_fee + $af->insurance_fee);
                if ($otherAmount <= 0) {
                    $otherAmount = (float)($af->total_paid - ($af->tuition_paid ? $af->tuition_fee : 0));
                }
                if ($otherAmount <= 0) {
                    $otherAmount = 2850000;
                }

                $transactions->push((object)[
                    'id' => 'ADM_LP_' . $af->id,
                    'receipt_number' => 'PT-LP' . ($cand ? $cand->candidate_code : $af->id),
                    'type' => 'le_phi_dau_khoa',
                    'type_label' => 'Lệ phí đầu khóa',
                    'payer_name' => $cand ? $cand->full_name : 'Thí sinh',
                    'student_code' => $cand ? $cand->candidate_code : '—',
                    'class_name' => 'K26 Chung',
                    'major_name' => $cand ? $cand->major_name : 'Y Dược',
                    'batch_name' => 'Khóa K26 (2026 - 2029)',
                    'batch_id' => 1,
                    'amount' => $otherAmount,
                    'payment_method' => $af->other_fee_payment_method ?: 'tien_mat',
                    'payment_date' => Carbon::parse($af->other_fee_paid_at),
                    'collector_name' => 'Kế toán',
                    'note' => '8 khoản lệ phí nhập học ban đầu',
                ]);
            }
        }

        // 4. Thu phí dịch vụ HSSV & Đào tạo (ServiceFee)
        $serviceFees = ServiceFee::with(['student.studentClass', 'collector'])
            ->where('status', ServiceFee::STATUS_DA_THU)
            ->whereBetween('collected_at', [$start, $end])
            ->get();

        foreach ($serviceFees as $sf) {
            $st = $sf->student;
            $cl = $sf->studentClass ?: ($st ? $st->studentClass : null);
            $bt = $st ? $st->batch : null;

            $transactions->push((object)[
                'id' => 'SRV_' . $sf->id,
                'receipt_number' => $sf->receipt_number,
                'type' => 'dich_vu',
                'type_label' => 'Dịch vụ: ' . $sf->service_name,
                'payer_name' => $st ? $st->full_name : 'Sinh viên',
                'student_code' => $st ? $st->student_code : '—',
                'class_name' => $cl ? $cl->name : ($bt ? $bt->code . ' Chung' : '—'),
                'major_name' => $cl ? $cl->major_name : 'Y Dược',
                'batch_name' => $bt ? $bt->name : 'K26',
                'batch_id' => $bt ? $bt->id : null,
                'amount' => (float)$sf->total_amount,
                'payment_method' => $sf->payment_method,
                'payment_date' => $sf->collected_at ?: $sf->created_at,
                'collector_name' => $sf->collector ? ($sf->collector->full_name ?: $sf->collector->username) : 'Kế toán',
                'note' => "{$sf->source_department}: {$sf->service_name}",
            ]);
        }

        return $transactions->sortByDesc('payment_date');
    }

    /**
     * 1. Dashboard Tổng quan Báo cáo Kế toán
     */
    public function index(Request $request)
    {
        $today = now()->format('Y-m-d');
        $thisWeekStart = now()->startOfWeek()->format('Y-m-d');
        $thisWeekEnd = now()->endOfWeek()->format('Y-m-d');
        $thisMonthStart = now()->startOfMonth()->format('Y-m-d');
        $thisMonthEnd = now()->endOfMonth()->format('Y-m-d');
        $thisYearStart = now()->startOfYear()->format('Y-m-d');
        $thisYearEnd = now()->endOfYear()->format('Y-m-d');

        // Thống kê nhanh 4 mốc thời gian
        $todayTrans = $this->getTransactionsBetween($today, $today);
        $weekTrans = $this->getTransactionsBetween($thisWeekStart, $thisWeekEnd);
        $monthTrans = $this->getTransactionsBetween($thisMonthStart, $thisMonthEnd);
        $yearTrans = $this->getTransactionsBetween($thisYearStart, $thisYearEnd);

        $summary = [
            'today' => [
                'total' => $todayTrans->sum('amount'),
                'count' => $todayTrans->count(),
                'bank' => $todayTrans->where('payment_method', 'chuyen_khoan')->sum('amount'),
                'cash' => $todayTrans->where('payment_method', 'tien_mat')->sum('amount'),
            ],
            'week' => [
                'total' => $weekTrans->sum('amount'),
                'count' => $weekTrans->count(),
                'bank' => $weekTrans->where('payment_method', 'chuyen_khoan')->sum('amount'),
                'cash' => $weekTrans->where('payment_method', 'tien_mat')->sum('amount'),
            ],
            'month' => [
                'total' => $monthTrans->sum('amount'),
                'count' => $monthTrans->count(),
                'bank' => $monthTrans->where('payment_method', 'chuyen_khoan')->sum('amount'),
                'cash' => $monthTrans->where('payment_method', 'tien_mat')->sum('amount'),
            ],
            'year' => [
                'total' => $yearTrans->sum('amount'),
                'count' => $yearTrans->count(),
                'bank' => $yearTrans->where('payment_method', 'chuyen_khoan')->sum('amount'),
                'cash' => $yearTrans->where('payment_method', 'tien_mat')->sum('amount'),
            ],
        ];

        // Biểu đồ cơ cấu nguồn thu trong tháng
        $sources = [
            'hoc_phi_chinh_quy' => $monthTrans->where('type', 'hoc_phi_chinh_quy')->sum('amount'),
            'hoc_phi_nhap_hoc' => $monthTrans->where('type', 'hoc_phi_nhap_hoc')->sum('amount'),
            'le_phi_dau_khoa' => $monthTrans->where('type', 'le_phi_dau_khoa')->sum('amount'),
            'hoc_lai_thi_lai' => $monthTrans->where('type', 'hoc_lai_thi_lai')->sum('amount'),
        ];

        // Danh sách giao dịch mới nhất
        $recentTransactions = $monthTrans->take(10);

        return view('ke-toan.reports.index', compact('summary', 'sources', 'recentTransactions'));
    }

    /**
     * 2. Báo cáo theo Ngày
     */
    public function dailyReport(Request $request)
    {
        $selectedDate = $request->input('date', now()->format('Y-m-d'));
        $transactions = $this->getTransactionsBetween($selectedDate, $selectedDate);

        $totalAmount = $transactions->sum('amount');
        $bankAmount = $transactions->where('payment_method', 'chuyen_khoan')->sum('amount');
        $cashAmount = $transactions->where('payment_method', 'tien_mat')->sum('amount');

        // Phân loại nguồn thu
        $bySource = [
            'hoc_phi_chinh_quy' => $transactions->where('type', 'hoc_phi_chinh_quy')->sum('amount'),
            'hoc_phi_nhap_hoc' => $transactions->where('type', 'hoc_phi_nhap_hoc')->sum('amount'),
            'le_phi_dau_khoa' => $transactions->where('type', 'le_phi_dau_khoa')->sum('amount'),
            'hoc_lai_thi_lai' => $transactions->where('type', 'hoc_lai_thi_lai')->sum('amount'),
        ];

        return view('ke-toan.reports.daily', compact('selectedDate', 'transactions', 'totalAmount', 'bankAmount', 'cashAmount', 'bySource'));
    }

    /**
     * 2.1. In Báo cáo Ngày A4
     */
    public function dailyReportPrint(Request $request)
    {
        $selectedDate = $request->input('date', now()->format('Y-m-d'));
        $transactions = $this->getTransactionsBetween($selectedDate, $selectedDate);

        $totalAmount = $transactions->sum('amount');
        $bankAmount = $transactions->where('payment_method', 'chuyen_khoan')->sum('amount');
        $cashAmount = $transactions->where('payment_method', 'tien_mat')->sum('amount');

        $bySource = [
            'hoc_phi_chinh_quy' => $transactions->where('type', 'hoc_phi_chinh_quy')->sum('amount'),
            'hoc_phi_nhap_hoc' => $transactions->where('type', 'hoc_phi_nhap_hoc')->sum('amount'),
            'le_phi_dau_khoa' => $transactions->where('type', 'le_phi_dau_khoa')->sum('amount'),
            'hoc_lai_thi_lai' => $transactions->where('type', 'hoc_lai_thi_lai')->sum('amount'),
        ];

        return view('ke-toan.reports.daily-print', compact('selectedDate', 'transactions', 'totalAmount', 'bankAmount', 'cashAmount', 'bySource'));
    }

    /**
     * 3. Báo cáo theo Tuần
     */
    public function weeklyReport(Request $request)
    {
        $week = $request->input('week', now()->format('Y-\WW'));
        $year = (int)substr($week, 0, 4);
        $weekNumber = (int)substr($week, 6);

        $startDate = Carbon::now()->setISODate($year, $weekNumber)->startOfWeek();
        $endDate = Carbon::now()->setISODate($year, $weekNumber)->endOfWeek();

        $transactions = $this->getTransactionsBetween($startDate->format('Y-m-d'), $endDate->format('Y-m-d'));

        $totalAmount = $transactions->sum('amount');
        $bankAmount = $transactions->where('payment_method', 'chuyen_khoan')->sum('amount');
        $cashAmount = $transactions->where('payment_method', 'tien_mat')->sum('amount');

        // Diễn biến 7 ngày trong tuần
        $dailyBreakdown = [];
        for ($i = 0; $i < 7; $i++) {
            $day = (clone $startDate)->addDays($i);
            $dayStr = $day->format('Y-m-d');
            $dayTrans = $transactions->filter(fn($t) => Carbon::parse($t->payment_date)->format('Y-m-d') === $dayStr);
            $dailyBreakdown[] = [
                'date' => $dayStr,
                'day_name' => $day->locale('vi')->dayName,
                'total' => $dayTrans->sum('amount'),
                'bank' => $dayTrans->where('payment_method', 'chuyen_khoan')->sum('amount'),
                'cash' => $dayTrans->where('payment_method', 'tien_mat')->sum('amount'),
                'count' => $dayTrans->count(),
            ];
        }

        return view('ke-toan.reports.weekly', compact('week', 'startDate', 'endDate', 'transactions', 'totalAmount', 'bankAmount', 'cashAmount', 'dailyBreakdown'));
    }

    /**
     * 3.1. In Báo cáo Tuần A4
     */
    public function weeklyReportPrint(Request $request)
    {
        $week = $request->input('week', now()->format('Y-\WW'));
        $year = (int)substr($week, 0, 4);
        $weekNumber = (int)substr($week, 6);

        $startDate = Carbon::now()->setISODate($year, $weekNumber)->startOfWeek();
        $endDate = Carbon::now()->setISODate($year, $weekNumber)->endOfWeek();

        $transactions = $this->getTransactionsBetween($startDate->format('Y-m-d'), $endDate->format('Y-m-d'));

        $totalAmount = $transactions->sum('amount');
        $bankAmount = $transactions->where('payment_method', 'chuyen_khoan')->sum('amount');
        $cashAmount = $transactions->where('payment_method', 'tien_mat')->sum('amount');

        $dailyBreakdown = [];
        for ($i = 0; $i < 7; $i++) {
            $day = (clone $startDate)->addDays($i);
            $dayStr = $day->format('Y-m-d');
            $dayTrans = $transactions->filter(fn($t) => Carbon::parse($t->payment_date)->format('Y-m-d') === $dayStr);
            $dailyBreakdown[] = [
                'date' => $dayStr,
                'day_name' => $day->locale('vi')->dayName,
                'total' => $dayTrans->sum('amount'),
                'bank' => $dayTrans->where('payment_method', 'chuyen_khoan')->sum('amount'),
                'cash' => $dayTrans->where('payment_method', 'tien_mat')->sum('amount'),
                'count' => $dayTrans->count(),
            ];
        }

        return view('ke-toan.reports.weekly-print', compact('week', 'startDate', 'endDate', 'transactions', 'totalAmount', 'bankAmount', 'cashAmount', 'dailyBreakdown'));
    }

    /**
     * 4. Báo cáo theo Tháng
     */
    public function monthlyReport(Request $request)
    {
        $month = $request->input('month', now()->format('Y-m'));
        $start = Carbon::parse($month . '-01')->startOfMonth();
        $end = Carbon::parse($month . '-01')->endOfMonth();

        $transactions = $this->getTransactionsBetween($start->format('Y-m-d'), $end->format('Y-m-d'));

        $totalAmount = $transactions->sum('amount');
        $bankAmount = $transactions->where('payment_method', 'chuyen_khoan')->sum('amount');
        $cashAmount = $transactions->where('payment_method', 'tien_mat')->sum('amount');

        // Doanh thu theo Khóa K24, K25, K26
        $byBatch = [
            'k26' => $transactions->filter(fn($t) => str_contains($t->batch_name, 'K26'))->sum('amount'),
            'k25' => $transactions->filter(fn($t) => str_contains($t->batch_name, 'K25'))->sum('amount'),
            'k24' => $transactions->filter(fn($t) => str_contains($t->batch_name, 'K24'))->sum('amount'),
        ];

        // Doanh thu theo Khối ngành
        $byMajor = $transactions->groupBy('major_name')->map(fn($group) => $group->sum('amount'));

        // Doanh thu theo từng tuần trong tháng
        $weeksInMonth = [];
        $currentWeekStart = clone $start;
        $wIndex = 1;
        while ($currentWeekStart->lte($end)) {
            $currentWeekEnd = (clone $currentWeekStart)->endOfWeek();
            if ($currentWeekEnd->gt($end)) {
                $currentWeekEnd = clone $end;
            }

            $wTrans = $this->getTransactionsBetween($currentWeekStart->format('Y-m-d'), $currentWeekEnd->format('Y-m-d'));
            $weeksInMonth[] = [
                'label' => 'Tuần ' . $wIndex . ' (' . $currentWeekStart->format('d/m') . ' - ' . $currentWeekEnd->format('d/m') . ')',
                'total' => $wTrans->sum('amount'),
                'count' => $wTrans->count(),
            ];

            $currentWeekStart = (clone $currentWeekEnd)->addDay()->startOfDay();
            $wIndex++;
        }

        return view('ke-toan.reports.monthly', compact('month', 'start', 'end', 'transactions', 'totalAmount', 'bankAmount', 'cashAmount', 'byBatch', 'byMajor', 'weeksInMonth'));
    }

    /**
     * 4.1. In Báo cáo Tháng A4 Ngang
     */
    public function monthlyReportPrint(Request $request)
    {
        $month = $request->input('month', now()->format('Y-m'));
        $start = Carbon::parse($month . '-01')->startOfMonth();
        $end = Carbon::parse($month . '-01')->endOfMonth();

        $transactions = $this->getTransactionsBetween($start->format('Y-m-d'), $end->format('Y-m-d'));

        $totalAmount = $transactions->sum('amount');
        $bankAmount = $transactions->where('payment_method', 'chuyen_khoan')->sum('amount');
        $cashAmount = $transactions->where('payment_method', 'tien_mat')->sum('amount');

        $byBatch = [
            'k26' => $transactions->filter(fn($t) => str_contains($t->batch_name, 'K26'))->sum('amount'),
            'k25' => $transactions->filter(fn($t) => str_contains($t->batch_name, 'K25'))->sum('amount'),
            'k24' => $transactions->filter(fn($t) => str_contains($t->batch_name, 'K24'))->sum('amount'),
        ];

        $byMajor = $transactions->groupBy('major_name')->map(fn($group) => $group->sum('amount'));

        return view('ke-toan.reports.monthly-print', compact('month', 'start', 'end', 'transactions', 'totalAmount', 'bankAmount', 'cashAmount', 'byBatch', 'byMajor'));
    }

    /**
     * 5. Báo cáo theo Năm / Năm học
     */
    public function yearlyReport(Request $request)
    {
        $year = $request->input('year', now()->format('Y'));
        $start = Carbon::parse($year . '-01-01')->startOfYear();
        $end = Carbon::parse($year . '-12-31')->endOfYear();

        $transactions = $this->getTransactionsBetween($start->format('Y-m-d'), $end->format('Y-m-d'));

        $totalAmount = $transactions->sum('amount');
        $bankAmount = $transactions->where('payment_method', 'chuyen_khoan')->sum('amount');
        $cashAmount = $transactions->where('payment_method', 'tien_mat')->sum('amount');

        // Doanh thu chi tiết 12 tháng trong năm
        $monthsBreakdown = [];
        for ($m = 1; $m <= 12; $m++) {
            $mStart = Carbon::createFromDate($year, $m, 1)->startOfMonth();
            $mEnd = (clone $mStart)->endOfMonth();

            $mTrans = $this->getTransactionsBetween($mStart->format('Y-m-d'), $mEnd->format('Y-m-d'));
            $monthsBreakdown[] = [
                'month' => $m,
                'month_name' => 'Tháng ' . $m,
                'total' => $mTrans->sum('amount'),
                'bank' => $mTrans->where('payment_method', 'chuyen_khoan')->sum('amount'),
                'cash' => $mTrans->where('payment_method', 'tien_mat')->sum('amount'),
                'count' => $mTrans->count(),
            ];
        }

        // Cơ cấu nguồn thu
        $bySource = [
            'hoc_phi_chinh_quy' => $transactions->where('type', 'hoc_phi_chinh_quy')->sum('amount'),
            'hoc_phi_nhap_hoc' => $transactions->where('type', 'hoc_phi_nhap_hoc')->sum('amount'),
            'le_phi_dau_khoa' => $transactions->where('type', 'le_phi_dau_khoa')->sum('amount'),
            'hoc_lai_thi_lai' => $transactions->where('type', 'hoc_lai_thi_lai')->sum('amount'),
        ];

        // Tình hình thu hồi nợ học phí theo Khóa
        $batches = Batch::all();
        $batchStats = [];
        foreach ($batches as $b) {
            $debts = StudentDebt::where('batch_id', $b->id)->get();
            $batchStats[] = [
                'batch' => $b,
                'due' => $debts->sum('amount_due'),
                'paid' => $debts->sum('amount_paid'),
                'remaining' => $debts->sum('amount_remaining'),
                'rate' => $debts->sum('amount_due') > 0 ? round(($debts->sum('amount_paid') / $debts->sum('amount_due')) * 100, 1) : 100,
            ];
        }

        return view('ke-toan.reports.yearly', compact('year', 'transactions', 'totalAmount', 'bankAmount', 'cashAmount', 'monthsBreakdown', 'bySource', 'batchStats'));
    }

    /**
     * 5.1. In Báo cáo Năm A4 Ngang
     */
    public function yearlyReportPrint(Request $request)
    {
        $year = $request->input('year', now()->format('Y'));
        $start = Carbon::parse($year . '-01-01')->startOfYear();
        $end = Carbon::parse($year . '-12-31')->endOfYear();

        $transactions = $this->getTransactionsBetween($start->format('Y-m-d'), $end->format('Y-m-d'));

        $totalAmount = $transactions->sum('amount');
        $bankAmount = $transactions->where('payment_method', 'chuyen_khoan')->sum('amount');
        $cashAmount = $transactions->where('payment_method', 'tien_mat')->sum('amount');

        $monthsBreakdown = [];
        for ($m = 1; $m <= 12; $m++) {
            $mStart = Carbon::createFromDate($year, $m, 1)->startOfMonth();
            $mEnd = (clone $mStart)->endOfMonth();

            $mTrans = $this->getTransactionsBetween($mStart->format('Y-m-d'), $mEnd->format('Y-m-d'));
            $monthsBreakdown[] = [
                'month' => $m,
                'month_name' => 'Tháng ' . $m,
                'total' => $mTrans->sum('amount'),
                'bank' => $mTrans->where('payment_method', 'chuyen_khoan')->sum('amount'),
                'cash' => $mTrans->where('payment_method', 'tien_mat')->sum('amount'),
                'count' => $mTrans->count(),
            ];
        }

        $bySource = [
            'hoc_phi_chinh_quy' => $transactions->where('type', 'hoc_phi_chinh_quy')->sum('amount'),
            'hoc_phi_nhap_hoc' => $transactions->where('type', 'hoc_phi_nhap_hoc')->sum('amount'),
            'le_phi_dau_khoa' => $transactions->where('type', 'le_phi_dau_khoa')->sum('amount'),
            'hoc_lai_thi_lai' => $transactions->where('type', 'hoc_lai_thi_lai')->sum('amount'),
        ];

        return view('ke-toan.reports.yearly-print', compact('year', 'transactions', 'totalAmount', 'bankAmount', 'cashAmount', 'monthsBreakdown', 'bySource'));
    }

    /**
     * 6. Báo cáo tài chính chi tiết theo Học kỳ (Kỳ 1 -> Kỳ 6)
     */
    public function semesterReport(Request $request)
    {
        $selectedBatchId = $request->input('batch_id');
        $selectedSemester = $request->input('semester_number');

        $batches = Batch::orderByDesc('start_year')->get();
        $query = StudentDebt::with(['student.studentClass', 'student.batch', 'studentClass']);

        if ($selectedBatchId) {
            $query->where(function($q) use ($selectedBatchId) {
                $q->whereHas('studentClass', fn($cq) => $cq->where('batch_id', $selectedBatchId))
                  ->orWhereHas('student', fn($sq) => $sq->where('batch_id', $selectedBatchId));
            });
        }

        if ($selectedSemester) {
            $query->where('semester_number', $selectedSemester);
        }

        $allDebts = $query->get();

        // Bóc tách theo từng học kỳ
        $bySemester = [];
        for ($sem = 1; $sem <= 6; $sem++) {
            $semDebts = $allDebts->where('semester_number', $sem);
            $totalPayable = $semDebts->sum('payable_amount');
            $totalPaid = $semDebts->sum('paid_amount');
            $totalRemaining = $semDebts->sum('remaining_amount');
            $count = $semDebts->count();
            $rate = $totalPayable > 0 ? round(($totalPaid / $totalPayable) * 100, 1) : 0;

            $bySemester[$sem] = [
                'semester_number' => $sem,
                'semester_name' => "Học kỳ {$sem}",
                'count' => $count,
                'payable' => $totalPayable,
                'paid' => $totalPaid,
                'remaining' => $totalRemaining,
                'rate' => $rate,
            ];
        }

        // Bóc tách theo Khóa
        $byBatch = [];
        foreach ($batches as $b) {
            $bDebts = $allDebts->filter(function($d) use ($b) {
                return ($d->studentClass && $d->studentClass->batch_id == $b->id) || ($d->student && $d->student->batch_id == $b->id);
            });
            $payable = $bDebts->sum('payable_amount');
            $paid = $bDebts->sum('paid_amount');
            $remaining = $bDebts->sum('remaining_amount');
            $byBatch[] = [
                'batch' => $b,
                'payable' => $payable,
                'paid' => $paid,
                'remaining' => $remaining,
                'rate' => $payable > 0 ? round(($paid / $payable) * 100, 1) : 0,
                'count' => $bDebts->count(),
            ];
        }

        $summary = [
            'total_students' => $allDebts->unique('student_id')->count(),
            'total_payable' => $allDebts->sum('payable_amount'),
            'total_paid' => $allDebts->sum('paid_amount'),
            'total_remaining' => $allDebts->sum('remaining_amount'),
            'rate' => $allDebts->sum('payable_amount') > 0 ? round(($allDebts->sum('paid_amount') / $allDebts->sum('payable_amount')) * 100, 1) : 0,
        ];

        return view('ke-toan.reports.semester', compact(
            'batches',
            'selectedBatchId',
            'selectedSemester',
            'bySemester',
            'byBatch',
            'summary',
            'allDebts'
        ));
    }

    /**
     * Xuất Excel Báo cáo Học kỳ
     */
    public function semesterReportExport(Request $request)
    {
        $selectedBatchId = $request->input('batch_id');
        $selectedSemester = $request->input('semester_number');

        $query = StudentDebt::with(['student.studentClass', 'student.batch', 'studentClass']);

        if ($selectedBatchId) {
            $query->where(function($q) use ($selectedBatchId) {
                $q->whereHas('studentClass', fn($cq) => $cq->where('batch_id', $selectedBatchId))
                  ->orWhereHas('student', fn($sq) => $sq->where('batch_id', $selectedBatchId));
            });
        }

        if ($selectedSemester) {
            $query->where('semester_number', $selectedSemester);
        }

        $debts = $query->orderBy('class_id')->orderBy('student_id')->get();

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('BaoCaoHocKy');

        // Header Title
        $sheet->setCellValue('A1', 'TRƯỜNG CAO ĐẲNG Y HÀ NỘI — PHÒNG KẾ HOẠCH TÀI CHÍNH');
        $sheet->setCellValue('A2', 'BÁO CÁO DOANH THU & CÔNG NỢ HỌC PHÍ CHI TIẾT THEO HỌC KỲ');
        $sheet->setCellValue('A3', 'Thời điểm kết xuất: ' . now()->format('d/m/Y H:i'));

        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(13);
        $sheet->getStyle('A2')->getFont()->setBold(true)->setSize(12);

        // Header Columns
        $cols = [
            'A5' => 'STT',
            'B5' => 'Mã SV',
            'C5' => 'Họ và tên',
            'D5' => 'Địa chỉ (2 cấp)',
            'E5' => 'Lớp học',
            'F5' => 'Khóa',
            'G5' => 'Học kỳ',
            'H5' => 'Khoản thu',
            'I5' => 'Phải nộp (VNĐ)',
            'J5' => 'Đã nộp (VNĐ)',
            'K5' => 'Còn nợ (VNĐ)',
            'L5' => 'Trạng thái',
        ];

        foreach ($cols as $c => $txt) {
            $sheet->setCellValue($c, $txt);
            $sheet->getStyle($c)->getFont()->setBold(true);
            $sheet->getStyle($c)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
                ->getStartColor()->setARGB('FFE2E8F0');
        }

        $rowIdx = 6;
        $totalPayable = 0;
        $totalPaid = 0;
        $totalRemaining = 0;

        foreach ($debts as $idx => $d) {
            $st = $d->student;
            $cl = $d->studentClass ?: ($st ? $st->studentClass : null);
            $bt = $cl ? $cl->batch : ($st ? $st->batch : null);

            $payable = (float)$d->payable_amount;
            $paid = (float)$d->paid_amount;
            $remaining = (float)$d->remaining_amount;

            $totalPayable += $payable;
            $totalPaid += $paid;
            $totalRemaining += $remaining;

            $sheet->setCellValue("A{$rowIdx}", $idx + 1);
            $sheet->setCellValue("B{$rowIdx}", $st ? $st->student_code : '—');
            $sheet->setCellValue("C{$rowIdx}", $st ? $st->full_name : '—');
            $sheet->setCellValue("D{$rowIdx}", $st ? $st->formatted_address : '—');
            $sheet->setCellValue("E{$rowIdx}", $cl ? $cl->name : '—');
            $sheet->setCellValue("F{$rowIdx}", $bt ? $bt->code : '—');
            $sheet->setCellValue("G{$rowIdx}", "Kỳ {$d->semester_number}");
            $sheet->setCellValue("H{$rowIdx}", $d->title);
            $sheet->setCellValue("I{$rowIdx}", $payable);
            $sheet->setCellValue("J{$rowIdx}", $paid);
            $sheet->setCellValue("K{$rowIdx}", $remaining);
            $sheet->setCellValue("L{$rowIdx}", $d->status === 'da_hoan_thanh' ? 'Đã hoàn thành' : ($d->status === 'qua_han' ? 'Quá hạn' : 'Còn nợ'));

            $sheet->getStyle("I{$rowIdx}:K{$rowIdx}")->getNumberFormat()->setFormatCode('#,##0');
            $rowIdx++;
        }

        // Dòng tổng cộng
        $sheet->setCellValue("A{$rowIdx}", 'TỔNG CỘNG');
        $sheet->mergeCells("A{$rowIdx}:H{$rowIdx}");
        $sheet->setCellValue("I{$rowIdx}", $totalPayable);
        $sheet->setCellValue("J{$rowIdx}", $totalPaid);
        $sheet->setCellValue("K{$rowIdx}", $totalRemaining);
        $sheet->getStyle("A{$rowIdx}:L{$rowIdx}")->getFont()->setBold(true);
        $sheet->getStyle("I{$rowIdx}:K{$rowIdx}")->getNumberFormat()->setFormatCode('#,##0');

        foreach (range('A', 'L') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        $fileName = 'Bao_Cao_Tai_Chinh_Hoc_Ky_' . date('Ymd_His') . '.xlsx';
        $writer = new Xlsx($spreadsheet);

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header("Content-Disposition: attachment; filename=\"{$fileName}\"");
        header('Cache-Control: max-age=0');
        $writer->save('php://output');
        exit;
    }
}
