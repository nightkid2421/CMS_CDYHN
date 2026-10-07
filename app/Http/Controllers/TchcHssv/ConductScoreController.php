<?php

namespace App\Http\Controllers\TchcHssv;

use App\Http\Controllers\Controller;
use App\Models\Batch;
use App\Models\ConductScore;
use App\Models\Semester;
use App\Models\Student;
use App\Models\StudentClass;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ConductScoreController extends Controller
{
    public function index(Request $request)
    {
        $query = ConductScore::with(['student.studentClass', 'student.batch', 'evaluator']);

        if ($classId = $request->input('class_id')) {
            $query->whereHas('student', fn($q) => $q->where('class_id', $classId));
        }

        if ($batchId = $request->input('batch_id')) {
            $query->whereHas('student', fn($q) => $q->where('batch_id', $batchId));
        }

        if ($grade = $request->input('grade')) {
            $query->where('grade', $grade);
        }

        if ($semesterId = $request->input('semester_id')) {
            $query->where('semester_id', $semesterId);
        }

        if ($search = $request->input('search')) {
            $query->whereHas('student', fn($q) => $q
                ->where('full_name', 'like', "%{$search}%")
                ->orWhere('student_code', 'like', "%{$search}%"));
        }

        $scores = $query->orderByDesc('id')->paginate(20)->withQueryString();

        $batches = Batch::active()->orderByDesc('start_year')->get();
        $classes = StudentClass::active()->whereNull('parent_class_id')->orderBy('name')->get();
        $semesters = Semester::orderByDesc('id')->get();

        $stats = [
            'total'    => ConductScore::count(),
            'xuat_sac' => ConductScore::where('grade', 'xuat_sac')->count(),
            'tot'      => ConductScore::where('grade', 'tot')->count(),
            'kha'      => ConductScore::where('grade', 'kha')->count(),
            'tb'       => ConductScore::where('grade', 'trung_binh')->count(),
            'yeu'      => ConductScore::whereIn('grade', ['yeu', 'kem'])->count(),
        ];

        return view('hssv.conduct.index', compact('scores', 'batches', 'classes', 'semesters', 'stats'));
    }

    public function create()
    {
        $students = Student::active()->with('studentClass')->orderBy('full_name')->get();
        $semesters = Semester::orderByDesc('id')->get();
        return view('hssv.conduct.create', compact('students', 'semesters'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'student_id'  => 'required|exists:students,id',
            'semester_id' => 'nullable|integer',
            'score'       => 'required|integer|min:0|max:100',
            'note'        => 'nullable|string|max:500',
        ]);

        $validated['grade'] = ConductScore::calculateGrade($validated['score']);
        $validated['evaluator_id'] = auth()->id();

        ConductScore::updateOrCreate(
            ['student_id' => $validated['student_id'], 'semester_id' => $validated['semester_id']],
            $validated
        );

        return redirect()->route('tchc-hssv.hssv.conduct.index')->with('success', 'Chấm điểm rèn luyện thành công!');
    }

    public function edit(ConductScore $conductScore)
    {
        $conductScore->load(['student.studentClass']);
        $semesters = Semester::orderByDesc('id')->get();
        return view('hssv.conduct.create', compact('conductScore', 'semesters'));
    }

    public function update(Request $request, ConductScore $conductScore)
    {
        $validated = $request->validate([
            'score' => 'required|integer|min:0|max:100',
            'note'  => 'nullable|string|max:500',
        ]);

        $validated['grade'] = ConductScore::calculateGrade($validated['score']);
        $validated['evaluator_id'] = auth()->id();
        $conductScore->update($validated);

        return redirect()->route('tchc-hssv.hssv.conduct.index')->with('success', 'Cập nhật điểm thành công!');
    }

    public function destroy(ConductScore $conductScore)
    {
        $conductScore->delete();
        return redirect()->route('tchc-hssv.hssv.conduct.index')->with('success', 'Đã xóa điểm rèn luyện.');
    }

    /**
     * Nhập điểm rèn luyện hàng loạt theo Lớp học (giống Excel)
     */
    public function classEntry(Request $request, $studentClass = null)
    {
        $classes = StudentClass::active()->whereNull('parent_class_id')->with('batch')->orderBy('name')->get();
        $semesters = Semester::orderByDesc('id')->get();

        $selectedClassId = $studentClass instanceof StudentClass 
            ? $studentClass->id 
            : ($studentClass ?? $request->input('class_id', $classes->first()?->id));
            
        $selectedSemesterId = $request->input('semester_id', $semesters->first()?->id);

        $selectedClass = $selectedClassId ? StudentClass::with(['batch', 'homeroomTeacher'])->find($selectedClassId) : null;
        $selectedSemester = $selectedSemesterId ? Semester::find($selectedSemesterId) : null;

        $students = collect();
        if ($selectedClass) {
            $classIds = collect([$selectedClass->id])
                ->merge($selectedClass->groups()->pluck('id'));

            $students = Student::whereIn('class_id', $classIds)
                ->where('status', 'dang_hoc')
                ->with(['conductScores' => fn($q) => $q->where('semester_id', $selectedSemesterId)])
                ->orderBy('full_name')
                ->get();
        }

        return view('hssv.conduct.class-entry', compact(
            'classes', 'semesters', 'selectedClass', 'selectedSemester',
            'selectedClassId', 'selectedSemesterId', 'students'
        ));
    }

    /**
     * Lưu điểm rèn luyện hàng loạt theo Lớp
     */
    public function bulkStore(Request $request)
    {
        $request->validate([
            'class_id'    => 'required|exists:student_classes,id',
            'semester_id' => 'nullable|integer',
            'scores'      => 'required|array',
            'scores.*'    => 'nullable|integer|min:0|max:100',
            'notes'       => 'nullable|array',
        ]);

        $semesterId = $request->input('semester_id');
        $scores = $request->input('scores', []);
        $notes = $request->input('notes', []);
        $evaluatorId = auth()->id();

        DB::transaction(function () use ($scores, $notes, $semesterId, $evaluatorId) {
            foreach ($scores as $studentId => $score) {
                if ($score === null || $score === '') continue;

                $scoreVal = (int) $score;
                $grade = ConductScore::calculateGrade($scoreVal);
                $note = $notes[$studentId] ?? null;

                ConductScore::updateOrCreate(
                    [
                        'student_id'  => $studentId,
                        'semester_id' => $semesterId,
                    ],
                    [
                        'score'        => $scoreVal,
                        'grade'        => $grade,
                        'note'         => $note,
                        'evaluator_id' => $evaluatorId,
                    ]
                );
            }
        });

        return redirect()->route('tchc-hssv.hssv.conduct.class-entry', [
            'class_id'    => $request->input('class_id'),
            'semester_id' => $semesterId,
        ])->with('success', 'Đã lưu điểm rèn luyện toàn lớp thành công!');
    }

    /**
     * In bảng kê điểm rèn luyện của cả lớp (Mẫu A4 ngang)
     */
    public function printClass($classId, $semester = null)
    {
        $studentClass = StudentClass::with(['batch', 'organization', 'homeroomTeacher'])->findOrFail($classId);
        $semesterObj = $semester ? Semester::find($semester) : Semester::current()->first();

        $students = Student::where('class_id', $studentClass->id)
            ->where('status', 'dang_hoc')
            ->with(['conductScores' => fn($q) => $q->where('semester_id', $semesterObj?->id)])
            ->orderBy('full_name')
            ->get();

        return view('hssv.conduct.print', compact('studentClass', 'semesterObj', 'students'));
    }
}
