<?php

namespace App\Http\Controllers\DaoTao;

use App\Http\Controllers\Controller;
use App\Models\GraduationBatch;
use App\Models\GraduationResult;
use App\Models\Grade;
use App\Models\Student;
use App\Models\StudentClass;
use App\Models\Batch;
use App\Models\TrainingProgram;
use App\Models\ClassSubject;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class GraduationBatchController extends Controller
{
    public function index()
    {
        $graduationBatches = GraduationBatch::with(['batch', 'trainingProgram'])
            ->withCount('results')
            ->withCount('eligibleResults')
            ->orderByDesc('created_at')
            ->paginate(15);

        return view('dao-tao.graduation.batches.index', compact('graduationBatches'));
    }

    public function create()
    {
        $batches = Batch::orderByDesc('start_year')->get();
        $programs = TrainingProgram::active()->orderBy('name')->get();
        return view('dao-tao.graduation.batches.create', compact('batches', 'programs'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:200',
            'batch_id' => 'nullable|exists:batches,id',
            'training_program_id' => 'nullable|exists:training_programs,id',
            'decision_number' => 'nullable|string|max:50',
            'decision_date' => 'nullable|date',
            'note' => 'nullable|string',
        ]);

        $validated['created_by'] = auth()->id();
        $gb = GraduationBatch::create($validated);

        return redirect()->route('dao-tao.tn.batches.show', $gb)
            ->with('success', 'Đã tạo đợt xét tốt nghiệp.');
    }

    /**
     * SHOW — Tổng hợp xét TN (3 phần: Slides / Không đủ ĐK / Đủ ĐK)
     */
    public function show(GraduationBatch $graduationBatch)
    {
        $graduationBatch->load(['batch', 'trainingProgram']);
        $results = GraduationResult::where('graduation_batch_id', $graduationBatch->id)
            ->with(['student.studentClass.organization', 'student.batch'])
            ->orderByDesc('gpa')
            ->get();

        // ── THỐNG KÊ TỔNG HỢP ──
        $eligible = $results->where('is_eligible', true);
        $ineligible = $results->where('is_eligible', false);

        // Thống kê theo lớp (giống sheet TỔNG HỢP)
        $classSummary = [];
        foreach ($results as $r) {
            $className = $r->student?->studentClass?->code ?? $r->student?->studentClass?->name ?? 'N/A';
            $orgName = $r->student?->studentClass?->organization?->name ?? '—';

            if (!isset($classSummary[$className])) {
                $classSummary[$className] = [
                    'class_name' => $className,
                    'org_name' => $orgName,
                    'total' => 0,
                    'eligible' => 0,
                    'ineligible' => 0,
                    'reasons' => ['no_mon' => 0, 'no_hp' => 0, 'thieu_hs' => 0, 'thieu_tc' => 0],
                ];
            }
            $classSummary[$className]['total']++;
            if ($r->is_eligible) {
                $classSummary[$className]['eligible']++;
            } else {
                $classSummary[$className]['ineligible']++;
                // Phân loại lý do
                if ($r->reason_ineligible) {
                    if (str_contains($r->reason_ineligible, 'môn')) $classSummary[$className]['reasons']['no_mon']++;
                    if (str_contains($r->reason_ineligible, 'tín chỉ')) $classSummary[$className]['reasons']['thieu_tc']++;
                }
                $flags = is_string($r->manual_flags) ? json_decode($r->manual_flags, true) : ($r->manual_flags ?? []);
                if (!empty($flags['no_hoc_phi'])) $classSummary[$className]['reasons']['no_hp']++;
                if (!empty($flags['thieu_ho_so'])) $classSummary[$className]['reasons']['thieu_hs']++;
            }
        }
        ksort($classSummary);

        // Phân bố xếp loại
        $classificationStats = [
            'xuat_sac' => $eligible->where('classification', 'xuat_sac')->count(),
            'gioi' => $eligible->where('classification', 'gioi')->count(),
            'kha' => $eligible->where('classification', 'kha')->count(),
            'trung_binh' => $eligible->where('classification', 'trung_binh')->count(),
        ];

        // Nhóm theo ngành (organization)
        $byOrg = $eligible->groupBy(fn($r) => $r->student?->studentClass?->organization?->name ?? '—');

        return view('dao-tao.graduation.batches.show', compact(
            'graduationBatch', 'results', 'eligible', 'ineligible',
            'classSummary', 'classificationStats', 'byOrg'
        ));
    }

    /**
     * XÉT TN — Logic chính (cải thiện theo TT09/2017)
     */
    public function generateResults(Request $request, GraduationBatch $graduationBatch)
    {
        if ($graduationBatch->status !== 'du_thao') {
            return back()->with('error', 'Chỉ có thể xét khi đợt ở trạng thái dự thảo.');
        }

        // Lấy SV thuộc khóa (đang học)
        $query = Student::where('status', 'dang_hoc');
        if ($graduationBatch->batch_id) {
            $query->where('batch_id', $graduationBatch->batch_id);
        }
        $students = $query->with(['studentClass.organization'])->get();

        // CTĐT yêu cầu
        $program = $graduationBatch->trainingProgram;
        $requiredCredits = $program?->total_credits ?? 0;

        // Lấy tất cả môn trong CTĐT (qua pivot)
        $programSubjectIds = [];
        if ($program) {
            $programSubjectIds = $program->subjects()->pluck('subjects.id')->toArray();
        }

        DB::transaction(function () use ($students, $graduationBatch, $requiredCredits, $programSubjectIds) {
            GraduationResult::where('graduation_batch_id', $graduationBatch->id)->delete();

            $examCounters = []; // Đếm SBD theo ngành

            foreach ($students as $student) {
                // Lấy TẤT CẢ điểm
                $allGrades = Grade::where('student_id', $student->id)
                    ->with('classSubject.subject')
                    ->get();

                // Group theo subject_id, lấy kết quả tốt nhất
                $gradesBySubject = [];
                foreach ($allGrades as $g) {
                    $subjectId = $g->classSubject?->subject_id;
                    if (!$subjectId) continue;
                    if (!isset($gradesBySubject[$subjectId])) {
                        $gradesBySubject[$subjectId] = collect();
                    }
                    $gradesBySubject[$subjectId]->push($g);
                }

                $totalCredits = 0;
                $weightedSum = 0;
                $failedSubjects = [];
                $passedSubjectIds = [];

                foreach ($gradesBySubject as $subjectId => $grades) {
                    // Lấy kết quả cuối cùng (attempt cao nhất)
                    $best = $grades->sortByDesc('attempt_number')->first();
                    $retake = $grades->where('attempt_number', 2)->first();
                    if ($retake && $retake->grade_status === 'dat') {
                        $best = $retake;
                    }

                    $subject = $best->classSubject?->subject;
                    $credits = $subject?->credits ?? 0;
                    $subjectName = $subject?->name ?? 'N/A';
                    $subjectCode = $subject?->code ?? '';
                    $score = $best->average_score ?? 0;

                    if (in_array($best->grade_status, ['dat', 'thi_lai_dat', 'mien'])) {
                        // Đạt nhưng check điểm TK >= 5.0
                        if ($score >= 5.0) {
                            $totalCredits += $credits;
                            $weightedSum += $score * $credits;
                            $passedSubjectIds[] = $subjectId;
                        } else {
                            // Đạt theo status nhưng điểm < 5 → vẫn tính nợ
                            $failedSubjects[] = ['name' => $subjectName, 'code' => $subjectCode, 'score' => $score];
                        }
                    } else {
                        $failedSubjects[] = ['name' => $subjectName, 'code' => $subjectCode, 'score' => $score];
                    }
                }

                // Tính số môn chưa có điểm (trong CTĐT)
                $missingCount = 0;
                if (!empty($programSubjectIds)) {
                    $gradedSubjectIds = array_keys($gradesBySubject);
                    $missingCount = count(array_diff($programSubjectIds, $gradedSubjectIds));
                }

                $gpa = $totalCredits > 0 ? round($weightedSum / $totalCredits, 2) : 0;

                // Xếp loại (theo quy chế GDNN)
                $classification = match(true) {
                    $gpa >= 9.0 => 'xuat_sac',
                    $gpa >= 8.0 => 'gioi',
                    $gpa >= 7.0 => 'kha',
                    $gpa >= 5.0 => 'trung_binh',
                    default => null,
                };

                // ── Kiểm tra điều kiện TN ──
                $reasons = [];

                // ĐK1: Hoàn thành chương trình
                if ($missingCount > 0) {
                    $reasons[] = "Chưa hoàn thành CT ({$missingCount} môn thiếu điểm)";
                }

                // ĐK2: Không nợ môn nào (điểm TK >= 5.0)
                if (!empty($failedSubjects)) {
                    $count = count($failedSubjects);
                    $names = array_map(fn($s) => $s['name'] . ' (' . number_format($s['score'], 1) . ')', array_slice($failedSubjects, 0, 5));
                    $reasons[] = "Nợ {$count} môn: " . implode(', ', $names) . ($count > 5 ? '...' : '');
                }

                // ĐK3: Đủ tín chỉ
                if ($requiredCredits > 0 && $totalCredits < $requiredCredits) {
                    $reasons[] = "Thiếu tín chỉ: {$totalCredits}/{$requiredCredits}";
                }

                // ĐK4: GPA >= 5.0
                if ($gpa < 5.0 && $totalCredits > 0) {
                    $reasons[] = 'GPA < 5.0 (' . number_format($gpa, 2) . ')';
                }

                if ($totalCredits === 0 && empty($failedSubjects)) {
                    $reasons[] = 'Chưa có kết quả học tập';
                }

                $isEligible = empty($reasons);

                // Sinh SBD (nếu đủ ĐK)
                $examNumber = null;
                if ($isEligible) {
                    $orgCode = $student->studentClass?->organization?->code ?? 'X';
                    $prefix = match(true) {
                        str_contains($orgCode, 'DUOC') || str_contains($orgCode, 'duoc') => 'D',
                        str_contains($orgCode, 'Y') => 'N',
                        str_contains($orgCode, 'CSSD') || str_contains($orgCode, 'cssd') => 'C',
                        default => 'X',
                    };
                    if (!isset($examCounters[$prefix])) $examCounters[$prefix] = 0;
                    $examCounters[$prefix]++;
                    $examNumber = $prefix . str_pad($examCounters[$prefix], 3, '0', STR_PAD_LEFT);
                }

                GraduationResult::create([
                    'graduation_batch_id' => $graduationBatch->id,
                    'student_id' => $student->id,
                    'gpa' => $gpa,
                    'total_credits_earned' => $totalCredits,
                    'classification' => $classification,
                    'is_eligible' => $isEligible,
                    'reason_ineligible' => !$isEligible ? implode(' | ', $reasons) : null,
                    'failed_subjects_json' => !empty($failedSubjects) ? json_encode($failedSubjects) : null,
                    'missing_subjects_count' => $missingCount,
                    'exam_number' => $examNumber,
                    'created_by' => auth()->id(),
                ]);
            }

            $graduationBatch->update([
                'total_students' => $students->count(),
            ]);
        });

        return back()->with('success', 'Đã xét tốt nghiệp cho ' . $students->count() . ' sinh viên.');
    }

    /**
     * ĐÁNH DẤU THỦ CÔNG — Nợ HP / Thiếu hồ sơ / Kỷ luật
     */
    public function markIneligible(Request $request, GraduationResult $graduationResult)
    {
        $validated = $request->validate([
            'no_hoc_phi' => 'nullable|boolean',
            'thieu_ho_so' => 'nullable|boolean',
            'ky_luat' => 'nullable|boolean',
            'ghi_chu' => 'nullable|string|max:500',
        ]);

        $flags = [
            'no_hoc_phi' => (bool) ($validated['no_hoc_phi'] ?? false),
            'thieu_ho_so' => (bool) ($validated['thieu_ho_so'] ?? false),
            'ky_luat' => (bool) ($validated['ky_luat'] ?? false),
            'ghi_chu' => $validated['ghi_chu'] ?? null,
        ];

        // Build lý do bổ sung
        $manualReasons = [];
        if ($flags['no_hoc_phi']) $manualReasons[] = 'Nợ học phí/lệ phí';
        if ($flags['thieu_ho_so']) $manualReasons[] = 'Thiếu hồ sơ thực tập';
        if ($flags['ky_luat']) $manualReasons[] = 'Đang bị kỷ luật';
        if ($flags['ghi_chu']) $manualReasons[] = $flags['ghi_chu'];

        $existingReason = $graduationResult->reason_ineligible ?? '';
        // Xóa manual reason cũ
        $existingReason = preg_replace('/\s*\|\s*\[THỦ CÔNG\].*$/', '', $existingReason);

        if (!empty($manualReasons)) {
            $appendReason = ' | [THỦ CÔNG] ' . implode(', ', $manualReasons);
            $newReason = trim($existingReason . $appendReason, ' |');
            $graduationResult->update([
                'manual_flags' => json_encode($flags),
                'is_eligible' => false,
                'reason_ineligible' => $newReason,
            ]);
        } else {
            // Nếu bỏ hết flag → re-check xem có đủ ĐK không
            $hasAutoReason = !empty(trim($existingReason));
            $graduationResult->update([
                'manual_flags' => null,
                'is_eligible' => !$hasAutoReason,
                'reason_ineligible' => $hasAutoReason ? $existingReason : null,
            ]);
        }

        return back()->with('success', 'Đã cập nhật trạng thái SV.');
    }

    public function approve(GraduationBatch $graduationBatch)
    {
        if ($graduationBatch->status !== 'du_thao') {
            return back()->with('error', 'Đợt xét đã được duyệt.');
        }
        $graduationBatch->update(['status' => 'da_duyet']);
        return back()->with('success', 'Đã duyệt đợt xét tốt nghiệp.');
    }

    /**
     * Export Excel nhiều sheet (giống file gốc)
     */
    public function exportResults(GraduationBatch $graduationBatch)
    {
        $results = GraduationResult::where('graduation_batch_id', $graduationBatch->id)
            ->with(['student.studentClass.organization'])
            ->orderByDesc('gpa')
            ->get();

        $filename = "KetQua_TN_{$graduationBatch->id}.csv";

        $callback = function () use ($results) {
            $file = fopen('php://output', 'w');
            fprintf($file, chr(0xEF) . chr(0xBB) . chr(0xBF));
            fputcsv($file, ['STT', 'MSSV', 'Ho ten', 'Lop', 'Nganh', 'GPA', 'Tin chi', 'Xep loai', 'Du DK', 'So BD', 'No mon', 'Ly do']);

            foreach ($results as $i => $r) {
                $failedCount = 0;
                if ($r->failed_subjects_json) {
                    $failed = json_decode($r->failed_subjects_json, true);
                    $failedCount = is_array($failed) ? count($failed) : 0;
                }
                fputcsv($file, [
                    $i + 1,
                    $r->student?->student_code,
                    $r->student?->full_name,
                    $r->student?->studentClass?->code ?? '',
                    $r->student?->studentClass?->organization?->name ?? '',
                    number_format($r->gpa, 2),
                    $r->total_credits_earned,
                    $r->classification_label ?? $r->classification,
                    $r->is_eligible ? 'Du DK' : 'Khong du',
                    $r->exam_number ?? '',
                    $failedCount > 0 ? "No {$failedCount} mon" : '',
                    $r->reason_ineligible ?? '',
                ]);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ]);
    }

    public function edit(GraduationBatch $graduationBatch)
    {
        $batches = Batch::orderByDesc('start_year')->get();
        $programs = TrainingProgram::active()->orderBy('name')->get();
        return view('dao-tao.graduation.batches.edit', compact('graduationBatch', 'batches', 'programs'));
    }

    public function update(Request $request, GraduationBatch $graduationBatch)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:200',
            'decision_number' => 'nullable|string|max:50',
            'decision_date' => 'nullable|date',
            'note' => 'nullable|string',
        ]);

        $graduationBatch->update($validated);
        return redirect()->route('dao-tao.tn.batches.show', $graduationBatch)
            ->with('success', 'Đã cập nhật.');
    }

    public function destroy(GraduationBatch $graduationBatch)
    {
        $name = $graduationBatch->name;
        $graduationBatch->results()->delete();
        $graduationBatch->delete();
        return redirect()->route('dao-tao.tn.batches.index')
            ->with('success', "Đã xóa đợt xét tốt nghiệp \"{$name}\".");
    }
}
