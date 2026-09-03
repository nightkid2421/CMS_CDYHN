<?php

namespace App\Imports;

use Maatwebsite\Excel\Concerns\ToArray;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class GradeImport implements ToArray
{
    protected $rawRows = [];

    public function array(array $rows)
    {
        $this->rawRows = $rows;
    }

    public function getRows(): array
    {
        return $this->rawRows;
    }

    /**
     * Detect subject code từ dòng đầu (#MA_MON:xxx)
     */
    public function detectSubjectCode(): ?string
    {
        if (empty($this->rawRows)) return null;

        $firstCell = trim($this->rawRows[0][0] ?? '');
        // Bỏ BOM nếu có
        $firstCell = preg_replace('/[\x{FEFF}]/u', '', $firstCell);

        if (str_starts_with($firstCell, '#MA_MON:')) {
            return str_replace('#MA_MON:', '', $firstCell);
        }

        return null;
    }

    /**
     * Lấy header row (skip metadata row nếu có)
     */
    public function getHeaderRow(): array
    {
        $subjectCode = $this->detectSubjectCode();
        $headerIndex = $subjectCode !== null ? 1 : 0;
        return $this->rawRows[$headerIndex] ?? [];
    }

    /**
     * Lấy data rows (skip metadata + header)
     */
    public function getDataRows(): array
    {
        $subjectCode = $this->detectSubjectCode();
        $startIndex = $subjectCode !== null ? 2 : 1;
        return array_slice($this->rawRows, $startIndex);
    }
}
