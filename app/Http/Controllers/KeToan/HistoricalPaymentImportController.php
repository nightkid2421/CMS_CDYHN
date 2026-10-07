<?php

namespace App\Http\Controllers\KeToan;

use App\Http\Controllers\Controller;
use App\Models\Student;
use App\Models\StudentClass;
use App\Models\StudentDebt;
use App\Models\FeeReceipt;
use App\Models\AuditLog;
use Illuminate\Http\Request;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class HistoricalPaymentImportController extends Controller
{
    /**
     * Màn hình Import dữ liệu thu tiền khóa cũ (K24, K25)
     */
    public function index()
    {
        return view('ke-toan.historical-import.index');
    }

    /**
     * Tải file mẫu Excel import đóng tiền khóa cũ
     */
    public function downloadTemplate()
    {
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('ThuTienKhoaCu');

        // Tiêu đề cột
        $headers = [
            'A1' => 'Mã sinh viên (*)',
            'B1' => 'Họ và tên (*)',
            'C1' => 'Lớp học',
            'D1' => 'Học kỳ (1, 2, 3...) (*)',
            'E1' => 'Số tiền đã đóng (*)',
            'F1' => 'Hình thức (tien_mat/chuyen_khoan)',
            'G1' => 'Ngày thu (dd/mm/yyyy)',
            'H1' => 'Số phiếu thu / Mã biên nhận',
            'I1' => 'Ghi chú',
        ];

        foreach ($headers as $cell => $text) {
            $sheet->setCellValue($cell, $text);
            $sheet->getStyle($cell)->getFont()->setBold(true);
            $sheet->getStyle($cell)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
                ->getStartColor()->setARGB('FFE2E8F0');
        }

        // Dữ liệu mẫu
        $sampleData = [
            ['24C1001', 'Nguyễn Văn An', 'K24C1', 1, 9500000, 'chuyen_khoan', '15/09/2024', 'PT240901', 'Đã đóng đủ học phí kỳ 1 khóa cũ'],
            ['24C1002', 'Trần Thị Bình', 'K24C1', 2, 9500000, 'tien_mat', '15/02/2025', 'PT250202', 'Đã thu tiền mặt tại quỹ'],
            ['25C2015', 'Lê Hoàng Cường', 'K25C2', 1, 10000000, 'chuyen_khoan', '20/09/2025', 'PT250915', 'Đóng đợt 1'],
        ];

        $rowIdx = 2;
        foreach ($sampleData as $row) {
            $sheet->setCellValue("A{$rowIdx}", $row[0]);
            $sheet->setCellValue("B{$rowIdx}", $row[1]);
            $sheet->setCellValue("C{$rowIdx}", $row[2]);
            $sheet->setCellValue("D{$rowIdx}", $row[3]);
            $sheet->setCellValue("E{$rowIdx}", $row[4]);
            $sheet->setCellValue("F{$rowIdx}", $row[5]);
            $sheet->setCellValue("G{$rowIdx}", $row[6]);
            $sheet->setCellValue("H{$rowIdx}", $row[7]);
            $sheet->setCellValue("I{$rowIdx}", $row[8]);
            $rowIdx++;
        }

        foreach (range('A', 'I') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        $fileName = 'Mau_Import_Thu_Tien_Khoa_Cu_CDYHN.xlsx';
        $writer = new Xlsx($spreadsheet);

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header("Content-Disposition: attachment; filename=\"{$fileName}\"");
        header('Cache-Control: max-age=0');
        $writer->save('php://output');
        exit;
    }

    /**
     * Xử lý file Excel import đóng tiền khóa cũ
     */
    public function import(Request $request)
    {
        $request->validate([
            'excel_file' => 'required|file|mimes:xlsx,xls,csv|max:15360',
            'auto_clear_debt' => 'nullable|boolean',
        ]);

        $file = $request->file('excel_file');
        $autoClearDebt = $request->boolean('auto_clear_debt', true);

        $spreadsheet = IOFactory::load($file->getRealPath());
        $sheet = $spreadsheet->getActiveSheet();
        $rows = $sheet->toArray(null, true, true, true);

        $successCount = 0;
        $errorRows = [];

        foreach ($rows as $index => $row) {
            if ($index < 2) continue; // Bỏ qua tiêu đề

            $studentCode = !empty($row['A']) ? trim($row['A']) : null;
            $fullName = !empty($row['B']) ? trim($row['B']) : null;
            $className = !empty($row['C']) ? trim($row['C']) : null;
            $semesterNumber = !empty($row['D']) ? (int)trim($row['D']) : 1;
            $amountRaw = !empty($row['E']) ? str_replace([',', '.'], '', trim($row['E'])) : 0;
            $amount = (float)$amountRaw;
            $method = !empty($row['F']) && in_array(trim($row['F']), ['tien_mat', 'chuyen_khoan']) ? trim($row['F']) : 'chuyen_khoan';
            $dateRaw = !empty($row['G']) ? trim($row['G']) : null;
            $customReceiptNumber = !empty($row['H']) ? trim($row['H']) : null;
            $notes = !empty($row['I']) ? trim($row['I']) : 'Dữ liệu thu tay khóa cũ (Import Excel)';

            if (empty($studentCode) || $amount <= 0) {
                continue;
            }

            // Tìm sinh viên theo mã SV
            $student = Student::where('student_code', $studentCode)->first();
            if (!$student) {
                // Nếu chưa có sinh viên, có thể tìm theo tên hoặc báo lỗi dòng này
                $errorRows[] = "Dòng {$index}: Không tìm thấy sinh viên có mã '{$studentCode}'";
                continue;
            }

            // Định dạng ngày thu
            $collectedAt = now();
            if ($dateRaw) {
                $parsed = date_create_from_format('d/m/Y', $dateRaw) ?: date_create_from_format('Y-m-d', $dateRaw);
                if ($parsed) {
                    $collectedAt = $parsed;
                }
            }

            // Kiểm tra hoặc tạo công nợ tương ứng
            $debt = null;
            if ($autoClearDebt) {
                $debt = StudentDebt::firstOrCreate(
                    [
                        'student_id' => $student->id,
                        'debt_type' => 'hoc_phi',
                        'semester_number' => $semesterNumber,
                    ],
                    [
                        'class_id' => $student->class_id,
                        'title' => "Học phí Kỳ {$semesterNumber} (Khóa cũ)",
                        'nominal_amount' => $amount,
                        'payable_amount' => $amount,
                        'paid_amount' => 0,
                        'remaining_amount' => $amount,
                        'status' => 'chua_nop',
                    ]
                );

                // Cập nhật số đã nộp và số dư
                $newPaid = (float)$debt->paid_amount + $amount;
                $newRemaining = max(0, (float)$debt->payable_amount - $newPaid);
                $debt->update([
                    'paid_amount' => $newPaid,
                    'remaining_amount' => $newRemaining,
                    'status' => $newRemaining <= 0 ? 'da_hoan_thanh' : 'con_no',
                ]);
            }

            // Sinh phiếu thu
            $receiptNumber = $customReceiptNumber ?: ('PTKC' . date('ym') . rand(1000, 9999));
            // Tránh trùng mã phiếu
            if (FeeReceipt::where('receipt_number', $receiptNumber)->exists()) {
                $receiptNumber .= '_' . rand(10, 99);
            }

            FeeReceipt::create([
                'receipt_number' => $receiptNumber,
                'student_debt_id' => $debt?->id,
                'student_id' => $student->id,
                'class_id' => $student->class_id,
                'payer_name' => $fullName ?: $student->full_name,
                'payer_phone' => $student->phone,
                'amount' => $amount,
                'payment_method' => $method,
                'content' => "Thu học phí Kỳ {$semesterNumber} khóa cũ — {$notes}",
                'status' => FeeReceipt::STATUS_DA_THU,
                'collected_at' => $collectedAt,
                'collected_by' => auth()->id(),
                'notes' => "[Import Excel khóa cũ]: " . $notes,
            ]);

            $successCount++;
        }

        AuditLog::log('import_historical_payments', 'KT_TC', [
            'description' => "Import dữ liệu thu tiền khóa cũ: {$successCount} bản ghi thành công",
        ]);

        $message = "Đã import thành công {$successCount} bản ghi đóng tiền khóa cũ và tự động gạch nợ!";
        if (!empty($errorRows)) {
            $message .= " Tuy nhiên có " . count($errorRows) . " dòng không hợp lệ (xem chi tiết trong log).";
        }

        return redirect()->route('ke-toan.historical-import.index')
            ->with('success', $message)
            ->with('import_errors', array_slice($errorRows, 0, 10));
    }
}
