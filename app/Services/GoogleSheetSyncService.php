<?php

namespace App\Services;

use App\Models\AdmissionCandidate;
use App\Models\AdmissionDocument;
use App\Models\AdmissionInteraction;
use App\Models\AdmissionScore;
use App\Models\AdmissionSheetSetting;
use App\Models\Notification;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class GoogleSheetSyncService
{
    protected array $result = [
        'total' => 0,
        'added' => 0,
        'updated' => 0,
        're_registered' => 0,
        'failed' => 0,
        'errors' => [],
    ];

    /**
     * Đồng bộ dữ liệu từ Google Sheet Setting
     */
    public function sync(AdmissionSheetSetting $setting): array
    {
        $this->result = [
            'total' => 0,
            'added' => 0,
            'updated' => 0,
            're_registered' => 0,
            'failed' => 0,
            'errors' => [],
        ];

        try {
            $csvUrl = $setting->getCsvExportUrl();
            $csvContent = $this->fetchCsv($csvUrl);

            if (!$csvContent) {
                $setting->update([
                    'status' => 'error',
                    'last_error_message' => 'Không thể tải dữ liệu từ liên kết Google Sheet. Vui lòng kiểm tra lại quyền chia sẻ liên kết (Bất kỳ ai có liên kết đều có thể xem).',
                ]);
                $this->result['errors'][] = 'Không thể tải CSV từ Google Sheet URL.';
                return $this->result;
            }

            $rows = $this->parseCsv($csvContent);
            if (empty($rows)) {
                $setting->update([
                    'status' => 'active',
                    'last_synced_at' => now(),
                    'last_synced_count' => 0,
                    'last_error_message' => null,
                ]);
                return $this->result;
            }

            // Dòng đầu tiên là header
            $headerRow = array_shift($rows);
            $headerMap = $this->buildHeaderMap($headerRow, $setting->column_mapping ?? []);

            $totalSheetDataRows = count($rows);
            $lastSyncedRow = intval($setting->last_synced_row ?? 0);

            // Nếu đây là đồng bộ tiếp theo và chưa có dòng mới phát sinh
            if ($lastSyncedRow > 0 && $lastSyncedRow >= $totalSheetDataRows) {
                $setting->update([
                    'status' => 'active',
                    'last_synced_at' => now(),
                    'last_error_message' => null,
                ]);
                $this->result['total'] = 0;
                return $this->result;
            }

            // Lấy danh sách các dòng mới chưa từng được đồng bộ
            $rowsToProcess = $lastSyncedRow > 0 ? array_slice($rows, $lastSyncedRow) : $rows;
            $this->result['total'] = count($rowsToProcess);

            DB::beginTransaction();

            foreach ($rowsToProcess as $index => $row) {
                $currentSheetRowIndex = ($lastSyncedRow > 0 ? $lastSyncedRow : 0) + $index + 2; // Số thứ tự dòng trên Google Sheet
                $data = $this->mapRowData($row, $headerMap);

                if (empty($data['full_name']) && empty($data['phone'])) {
                    continue; // Bỏ qua dòng trống
                }

                $this->processCandidateRow($data, $currentSheetRowIndex);
            }

            DB::commit();

            // Cập nhật mốc dòng cuối cùng đã đồng bộ
            $setting->update([
                'status' => 'active',
                'last_synced_at' => now(),
                'last_synced_row' => $totalSheetDataRows,
                'last_synced_count' => $this->result['added'] + $this->result['re_registered'] + $this->result['updated'],
                'last_error_message' => !empty($this->result['errors']) ? implode(' | ', array_slice($this->result['errors'], 0, 3)) : null,
            ]);

        } catch (\Throwable $e) {
            DB::rollBack();
            Log::error('Google Sheet Sync Error: ' . $e->getMessage(), ['trace' => $e->getTraceAsString()]);
            $this->result['failed']++;
            $this->result['errors'][] = $e->getMessage();

            $setting->update([
                'status' => 'error',
                'last_error_message' => $e->getMessage(),
            ]);
        }

        return $this->result;
    }

    /**
     * Tải nội dung CSV từ URL với cơ chế tự động Fallback các endpoint Google Sheet
     */
    protected function fetchCsv(string $url): ?string
    {
        $candidateUrls = [$url];

        // Nếu là URL Google Sheet, tạo danh sách các endpoint dự phòng
        if (preg_match('/\/spreadsheets\/d\/([a-zA-Z0-9-_]+)/', $url, $matches)) {
            $sheetKey = $matches[1];
            $candidateUrls[] = "https://docs.google.com/spreadsheets/d/{$sheetKey}/gviz/tq?tqx=out:csv";
            $candidateUrls[] = "https://docs.google.com/spreadsheets/d/{$sheetKey}/export?format=csv";
            $candidateUrls[] = "https://docs.google.com/spreadsheets/d/{$sheetKey}/gviz/tq?tqx=out:csv&gid=0";
            $candidateUrls[] = "https://docs.google.com/spreadsheets/d/{$sheetKey}/export?format=csv&gid=0";
        }

        $candidateUrls = array_unique($candidateUrls);

        foreach ($candidateUrls as $targetUrl) {
            $ch = curl_init($targetUrl);
            curl_setopt_array($ch, [
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_FOLLOWLOCATION => true,
                CURLOPT_TIMEOUT => 20,
                CURLOPT_SSL_VERIFYPEER => false,
                CURLOPT_USERAGENT => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0.0.0 Safari/537.36',
            ]);
            $body = curl_exec($ch);
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);

            if ($httpCode === 200 && !empty($body) && strlen($body) > 10) {
                // Xóa BOM UTF-8 nếu có
                if (str_starts_with($body, "\xEF\xBB\xBF")) {
                    $body = substr($body, 3);
                }
                return $body;
            }
        }

        return null;
    }

    /**
     * Parse CSV an toàn hỗ trợ dấu nháy kép và xuống dòng trong ô
     */
    protected function parseCsv(string $csv): array
    {
        $csv = str_replace(["\r\n", "\r"], "\n", $csv);
        $rows = [];
        $row = [];
        $field = '';
        $inQuotes = false;
        $len = strlen($csv);

        for ($i = 0; $i < $len; $i++) {
            $ch = $csv[$i];
            if ($inQuotes) {
                if ($ch === '"') {
                    if ($i + 1 < $len && $csv[$i + 1] === '"') {
                        $field .= '"';
                        $i++;
                    } else {
                        $inQuotes = false;
                    }
                } else {
                    $field .= $ch;
                }
            } else {
                if ($ch === '"') {
                    $inQuotes = true;
                } elseif ($ch === ',') {
                    $row[] = $field;
                    $field = '';
                } elseif ($ch === "\n") {
                    $row[] = $field;
                    $rows[] = $row;
                    $row = [];
                    $field = '';
                } else {
                    $field .= $ch;
                }
            }
        }

        if ($field !== '' || !empty($row)) {
            $row[] = $field;
            $rows[] = $row;
        }

        return $rows;
    }

    /**
     * Xây dựng header mapping tự động với ưu tiên khớp chính xác (Exact Match)
     */
    protected function buildHeaderMap(array $headerRow, array $customMapping): array
    {
        $defaultAliases = [
            'stt_note' => ['stt'],
            'full_name' => ['lastname', 'last_name', 'fullname', 'họ và tên', 'họ tên', 'tên thí sinh', 'full name', 'thí sinh'],
            'phone' => ['phone', 'số điện thoại', 'sđt', 'điện thoại', 'dienthoai', 'sdt', 'mobile', 'tel'],
            'email' => ['email', 'thư điện tử', 'e-mail', 'mail'],
            'birth_date' => ['date', 'ngaysinh', 'ngày sinh', 'năm sinh', 'dob', 'birth date'],
            'gender' => ['giới tính', 'nam/nữ', 'gender'],
            'id_number' => ['cccd', 'số cccd', 'cmnd', 'số cmnd', 'căn cước'],
            'province' => ['tỉnh', 'tỉnh thành', 'tỉnh/thành phố', 'thành phố', 'province', 'city'],
            'district' => ['quận/huyện', 'quận huyện', 'huyện', 'district'],
            'address' => ['address', 'địa chỉ', 'địa chỉ liên hệ', 'hộ khẩu', 'nơi ở'],
            'high_school' => ['trường thpt', 'trường cấp 3', 'thpt', 'trường'],
            'graduation_year' => ['năm tốt nghiệp', 'năm tn', 'năm tốt nghiệp thpt'],
            'major_name' => ['nganh', 'ngành đăng ký', 'ngành quan tâm', 'ngành', 'ngành xét tuyển', 'chuyên ngành', 'major'],
            'training_system' => ['xettuyen', 'hình thức', 'hệ đào tạo', 'phương thức'],
            'combination_code' => ['chontohop', 'tổ hợp', 'khối xét', 'tohop'],
            'subject_1_score' => ['diemmon1', 'điểm 1', 'môn 1', 'mon1', 'diem1'],
            'subject_2_score' => ['diemmon2', 'điểm 2', 'môn 2', 'mon2', 'diem2'],
            'subject_3_score' => ['diemmon3', 'điểm 3', 'môn 3', 'mon3', 'diem3'],
            'final_score' => ['tongdiem', 'tổng điểm', 'tong'],
            'campus_name' => ['cơ sở', 'địa điểm học', 'cơ sở đào tạo', 'campus'],
            'channel_source' => ['kênh', 'nguồn', 'nguồn lead', 'kênh tiếp cận', 'source', 'utm_source'],
            'notes' => ['ghichu', 'ghi chú', 'lời nhắn', 'mong muốn', 'note', 'notes'],
        ];

        $headerMap = [];
        foreach ($headerRow as $colIdx => $headerCell) {
            $headerClean = mb_strtolower(trim(preg_replace('/\s+/u', ' ', (string)$headerCell)), 'UTF-8');
            if (empty($headerClean)) continue;

            // 1. Kiểm tra khớp chính xác trước (Exact Match)
            $matched = false;
            foreach ($defaultAliases as $attr => $aliases) {
                foreach ($aliases as $alias) {
                    if ($headerClean === $alias) {
                        $headerMap[$colIdx] = $attr;
                        $matched = true;
                        break 2;
                    }
                }
            }

            // 2. Nếu chưa khớp chính xác, kiểm tra chuỗi con (Partial Match)
            if (!$matched) {
                foreach ($defaultAliases as $attr => $aliases) {
                    foreach ($aliases as $alias) {
                        if (str_contains($headerClean, $alias)) {
                            $headerMap[$colIdx] = $attr;
                            break 2;
                        }
                    }
                }
            }
        }

        return $headerMap;
    }

    /**
     * Map dữ liệu của 1 dòng
     */
    protected function mapRowData(array $row, array $headerMap): array
    {
        $data = [];
        foreach ($row as $colIdx => $val) {
            $val = trim((string)$val);
            if ($val === '') continue;

            if (isset($headerMap[$colIdx])) {
                $attr = $headerMap[$colIdx];
                $data[$attr] = $val;
            }
        }

        // Chuẩn hóa dữ liệu
        if (!empty($data['full_name'])) {
            $data['full_name'] = AdmissionCandidate::normalizeName($data['full_name']);
        }
        if (!empty($data['phone'])) {
            $data['phone'] = AdmissionCandidate::normalizePhone($data['phone']);
        }

        return $data;
    }

    /**
     * Xử lý lưu hoặc cập nhật Lead / Thí sinh
     */
    protected function processCandidateRow(array $data, int $rowIndex): void
    {
        $phone = $data['phone'] ?? null;
        $idNumber = $data['id_number'] ?? null;
        $email = $data['email'] ?? null;

        if (empty($phone) && empty($data['full_name'])) {
            return;
        }

        // 1. Kiểm tra xem Lead đã tồn tại chưa (ưu tiên Phone, sau đó CCCD, Email)
        $existing = null;
        if (!empty($phone)) {
            $existing = AdmissionCandidate::where('phone', $phone)->first();
        }
        if (!$existing && !empty($idNumber)) {
            $existing = AdmissionCandidate::where('id_number', $idNumber)->first();
        }
        if (!$existing && !empty($email)) {
            $existing = AdmissionCandidate::where('email', $email)->first();
        }

        // Tạo chuỗi MD5 hash của dòng dữ liệu để nhận diện
        $rowHash = md5(json_encode($data, JSON_UNESCAPED_UNICODE));

        // TRƯỜNG HỢP 1: LEAD ĐÃ TỒN TẠI ➔ GHI NHẬN ĐĂNG KÝ LẠI & THÔNG BÁO CHO TVV
        if ($existing) {
            $existing->re_register_count += 1;
            $existing->last_re_registered_at = now();
            if (!empty($data['notes'])) {
                $existing->notes = ($existing->notes ? $existing->notes . "\n" : '') . "[" . now()->format('d/m/Y H:i') . " Đăng ký lại]: " . $data['notes'];
            }
            if (!empty($data['major_name']) && empty($existing->major_name)) {
                $existing->major_name = $data['major_name'];
            }
            $existing->save();

            // Ghi nhật ký tương tác loại 're_registered'
            AdmissionInteraction::create([
                'candidate_id' => $existing->id,
                'user_id' => $existing->assigned_user_id,
                'interaction_type' => 're_registered',
                'call_status' => 'dang_ky_lai',
                'content' => "Thí sinh đăng ký lại từ Google Sheet lúc " . now()->format('d/m/Y H:i:s') . (!empty($data['notes']) ? " (Ghi chú mới: {$data['notes']})" : ""),
            ]);

            // Bắn thông báo chuông cho Tư vấn viên đang phụ trách (nếu đã có người phụ trách)
            if ($existing->assigned_user_id) {
                $notif = Notification::create([
                    'title' => '🔔 Lead đăng ký lại: ' . $existing->full_name,
                    'body' => "Thí sinh {$existing->full_name} (SĐT: {$existing->phone}) vừa gửi lại form đăng ký trên Google Sheet. Vui lòng liên hệ chăm sóc lại ngay!",
                    'type' => 'warning',
                    'link' => route('tuyen-sinh.candidates.show', $existing->id),
                    'module_source' => 'TUYEN_SINH',
                    'module_target' => 'TUYEN_SINH',
                    'event_type' => 'lead_re_registered',
                ]);
                $notif->recipients()->create(['user_id' => $existing->assigned_user_id]);
            }

            $this->result['re_registered']++;
            return;
        }

        // TRƯỜNG HỢP 2: LEAD MỚI TINH ➔ TẠO MỚI (CHƯA PHÂN BỔ: assigned_user_id = null)
        $candidate = new AdmissionCandidate();
        $candidate->candidate_code = AdmissionCandidate::generateCandidateCode();
        $candidate->assigned_user_id = null; // Ở trong kho chờ chia Lead
        $candidate->full_name = $data['full_name'] ?? 'Thí sinh mới';
        $candidate->gender = $data['gender'] ?? null;
        
        // Parse ngày sinh linh hoạt (Y-m-d, d/m/Y, d-m-Y)
        if (!empty($data['birth_date'])) {
            $rawDate = trim($data['birth_date']);
            if (preg_match('/^(\d{4})-(\d{1,2})-(\d{1,2})/', $rawDate, $dm)) {
                $candidate->birth_date = sprintf('%04d-%02d-%02d', $dm[1], $dm[2], $dm[3]);
            } elseif (preg_match('/^(\d{1,2})[\/\-](\d{1,2})[\/\-](\d{4})/', $rawDate, $dm)) {
                $candidate->birth_date = sprintf('%04d-%02d-%02d', $dm[3], $dm[2], $dm[1]);
            } else {
                $ts = strtotime($rawDate);
                $candidate->birth_date = $ts ? date('Y-m-d', $ts) : null;
            }
        }

        $candidate->id_number = $data['id_number'] ?? null;
        $candidate->phone = $phone;
        $candidate->email = $email;
        $candidate->province = $data['province'] ?? null;
        $candidate->district = $data['district'] ?? null;
        $candidate->address = $data['address'] ?? null;
        $candidate->high_school = $data['high_school'] ?? null;
        $candidate->graduation_year = !empty($data['graduation_year']) ? intval($data['graduation_year']) : (int)date('Y');
        $candidate->major_name = $data['major_name'] ?? 'Dược';
        $candidate->campus_name = $data['campus_name'] ?? 'Cơ sở Hà Nội';
        $candidate->training_system = $data['training_system'] ?? 'Cao đẳng chính quy';
        $candidate->admission_type = 'xet_hoc_ba';
        $candidate->crm_status = AdmissionCandidate::STATUS_MOI_TIEP_NHAN;
        $candidate->channel_source = $data['channel_source'] ?? 'Google Sheet';
        $candidate->sheet_row_hash = $rowHash;
        $candidate->notes = $data['notes'] ?? null;
        $candidate->created_by = auth()->id();
        $candidate->save();

        // Khởi tạo checklist 8 loại hồ sơ giấy tờ
        $defaultDocs = AdmissionDocument::getDefaultDocumentTypes();
        foreach ($defaultDocs as $docCode => $docName) {
            AdmissionDocument::create([
                'candidate_id' => $candidate->id,
                'document_code' => $docCode,
                'document_name' => $docName,
                'submitted' => false,
            ]);
        }

        // Xử lý điểm và tổ hợp nếu có
        $comboCode = 'B00';
        if (!empty($data['combination_code'])) {
            if (preg_match('/([A-Z][0-9]{2})/i', $data['combination_code'], $cbMatch)) {
                $comboCode = strtoupper($cbMatch[1]);
            }
        }

        $m1 = !empty($data['subject_1_score']) ? floatval(str_replace(',', '.', $data['subject_1_score'])) : 0.0;
        $m2 = !empty($data['subject_2_score']) ? floatval(str_replace(',', '.', $data['subject_2_score'])) : 0.0;
        $m3 = !empty($data['subject_3_score']) ? floatval(str_replace(',', '.', $data['subject_3_score'])) : 0.0;
        $finalScore = !empty($data['final_score']) ? floatval(str_replace(',', '.', $data['final_score'])) : ($m1 + $m2 + $m3);
        $evalResult = $finalScore >= 15.0 ? 'dat' : ($finalScore > 0 ? 'khong_dat' : 'cho_xet');

        // Khởi tạo bản ghi điểm xét tuyển với điểm thực tế từ Sheet
        AdmissionScore::create([
            'candidate_id' => $candidate->id,
            'combination_code' => $comboCode,
            'subject_1_name' => 'Môn 1',
            'subject_1_score' => $m1,
            'subject_2_name' => 'Môn 2',
            'subject_2_score' => $m2,
            'subject_3_name' => 'Môn 3',
            'subject_3_score' => $m3,
            'final_score' => $finalScore,
            'cutoff_score' => 15.0,
            'evaluation_result' => $evalResult,
        ]);

        $this->result['added']++;
    }
}
