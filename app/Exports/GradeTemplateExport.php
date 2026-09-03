<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Alignment;

class GradeTemplateExport implements FromArray, WithTitle, WithStyles, ShouldAutoSize
{
    protected $studentClass;
    protected $classSubject;
    protected $students;
    protected $gradeConfigs;

    public function __construct($studentClass, $classSubject, $students, $gradeConfigs)
    {
        $this->studentClass = $studentClass;
        $this->classSubject = $classSubject;
        $this->students = $students;
        $this->gradeConfigs = $gradeConfigs;
    }

    public function array(): array
    {
        $subjectCode = $this->classSubject->subject->code ?? $this->classSubject->subject_id;
        $subjectName = $this->classSubject->subject->name ?? '';

        $rows = [];

        // Dòng 1: Metadata (mã môn để auto-detect khi import)
        $rows[] = ['#MA_MON:' . $subjectCode, $subjectName, 'Lớp: ' . ($this->studentClass->name ?? '')];

        // Dòng 2: Header
        $headers = ['STT', 'MSSV', 'Họ tên'];
        foreach ($this->gradeConfigs as $gc) {
            $headers[] = $gc->component_code;
        }
        $rows[] = $headers;

        // Dòng 3+: Data sinh viên
        foreach ($this->students as $i => $student) {
            $row = [$i + 1, $student->student_code, $student->full_name];
            foreach ($this->gradeConfigs as $gc) {
                $row[] = null; // Để trống cho cán bộ điền
            }
            $rows[] = $row;
        }

        return $rows;
    }

    public function title(): string
    {
        return 'Nhập điểm';
    }

    public function styles(Worksheet $sheet)
    {
        $lastCol = chr(ord('C') + $this->gradeConfigs->count() - 1);
        if ($this->gradeConfigs->count() > 23) $lastCol = 'Z';
        $lastRow = $this->students->count() + 2;

        // Dòng 1: metadata — ẩn nhạt
        $sheet->getStyle('A1:' . $lastCol . '1')->applyFromArray([
            'font' => ['italic' => true, 'color' => ['rgb' => '999999'], 'size' => 9],
        ]);

        // Dòng 2: header — vàng đậm
        $sheet->getStyle('A2:' . $lastCol . '2')->applyFromArray([
            'font' => ['bold' => true, 'size' => 11],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => 'F8C944'],
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical' => Alignment::VERTICAL_CENTER,
            ],
            'borders' => [
                'allBorders' => ['borderStyle' => Border::BORDER_THIN],
            ],
        ]);

        // Data rows — border + căn giữa điểm
        if ($lastRow >= 3) {
            $sheet->getStyle('A3:' . $lastCol . $lastRow)->applyFromArray([
                'borders' => [
                    'allBorders' => ['borderStyle' => Border::BORDER_THIN],
                ],
            ]);

            // Căn giữa cột điểm (D onwards)
            $firstScoreCol = 'D';
            $sheet->getStyle($firstScoreCol . '3:' . $lastCol . $lastRow)->applyFromArray([
                'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
                'numberFormat' => ['formatCode' => '0.0'],
            ]);

            // Căn giữa STT
            $sheet->getStyle('A3:A' . $lastRow)->applyFromArray([
                'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
            ]);
        }

        // Column widths
        $sheet->getColumnDimension('A')->setWidth(6);
        $sheet->getColumnDimension('B')->setWidth(15);
        $sheet->getColumnDimension('C')->setWidth(25);

        // Protect MSSV + Họ tên columns (user shouldn't edit these)
        $sheet->getStyle('A1:C' . $lastRow)->applyFromArray([
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => 'F5F5F5'],
            ],
        ]);
        // But keep header yellow
        $sheet->getStyle('A2:' . $lastCol . '2')->applyFromArray([
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => 'F8C944'],
            ],
        ]);

        return [];
    }
}
