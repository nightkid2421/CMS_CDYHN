<?php
namespace App\Http\Controllers\TchcHssv;
use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Batch;
use App\Models\Organization;
use App\Models\Staff;
use App\Models\Student;
use App\Models\StudentClass;
use App\Models\StudentClassHistory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StudentClassController extends Controller
{
    public function index(Request $request)
    {
        $query = StudentClass::with(['batch', 'organization', 'homeroomTeacher'])->mainClasses();
        if ($batchId = $request->input('batch_id')) { $query->ofBatch($batchId); }
        if ($status = $request->input('status')) { $query->where('status', $status); }
        if ($search = $request->input('search')) {
            $query->where(fn($q) => $q->where('name', 'like', "%{$search}%")->orWhere('code', 'like', "%{$search}%"));
        }
        $classes = $query->orderBy('sort_order')->paginate(20)->withQueryString();
        $batches = Batch::active()->orderByDesc('start_year')->get();
        return view('tchc-hssv.hssv.classes.index', compact('classes', 'batches'));
    }

    public function create()
    {
        $batches = Batch::active()->orderByDesc('start_year')->get();
        $organizations = Organization::active()->where('type', 'khoa')->orderBy('sort_order')->get();
        $teachers = Staff::active()->where('staff_type', 'co_huu')->orderBy('full_name')->get();
        $parentClasses = StudentClass::active()->mainClasses()->orderBy('name')->get();
        return view('tchc-hssv.hssv.classes.create', compact('batches', 'organizations', 'teachers', 'parentClasses'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'code'                 => 'required|string|max:30|unique:student_classes',
            'name'                 => 'required|string|max:200',
            'batch_id'             => 'required|exists:batches,id',
            'organization_id'      => 'nullable|exists:organizations,id',
            'class_group'          => 'nullable|string|max:10',
            'parent_class_id'      => 'nullable|exists:student_classes,id',
            'homeroom_teacher_id'  => 'nullable|exists:staff,id',
            'capacity'             => 'nullable|integer|min:1|max:200',
            'training_program'     => 'nullable|string|max:200',
            'note'                 => 'nullable|string',
        ], ['code.unique' => 'Mã lớp đã tồn tại']);

        $validated['status'] = 'active';
        $validated['created_by'] = auth()->id();
        $class = StudentClass::create($validated);

        AuditLog::log('create', 'TCHC_HSSV', [
            'description' => "Tạo lớp: {$class->display_name}",
            'entity_type' => StudentClass::class, 'entity_id' => $class->id,
        ]);

        return redirect()->route('tchc-hssv.hssv.classes.show', $class)->with('success', "Tạo lớp \"{$class->display_name}\" thành công!");
    }

    /**
     * Xem chi tiết lớp + danh sách sinh viên
     */
    public function show(StudentClass $studentClass)
    {
        $studentClass->load(['batch', 'organization', 'homeroomTeacher', 'parentClass', 'groups.students']);

        // Lấy danh sách SV trong lớp chính + nhóm con
        $classIds = collect([$studentClass->id])
            ->merge($studentClass->groups->pluck('id'));

        $students = Student::whereIn('class_id', $classIds)
            ->with('studentClass')
            ->orderBy('full_name')
            ->get();

        return view('tchc-hssv.hssv.classes.show', compact('studentClass', 'students'));
    }

    public function edit(StudentClass $studentClass)
    {
        $batches = Batch::orderByDesc('start_year')->get();
        $organizations = Organization::active()->where('type', 'khoa')->orderBy('sort_order')->get();
        $teachers = Staff::active()->where('staff_type', 'co_huu')->orderBy('full_name')->get();
        $parentClasses = StudentClass::active()->mainClasses()->where('id', '!=', $studentClass->id)->orderBy('name')->get();
        return view('tchc-hssv.hssv.classes.edit', compact('studentClass', 'batches', 'organizations', 'teachers', 'parentClasses'));
    }

    public function update(Request $request, StudentClass $studentClass)
    {
        $validated = $request->validate([
            'name'                 => 'required|string|max:200',
            'batch_id'             => 'required|exists:batches,id',
            'organization_id'      => 'nullable|exists:organizations,id',
            'class_group'          => 'nullable|string|max:10',
            'parent_class_id'      => 'nullable|exists:student_classes,id',
            'homeroom_teacher_id'  => 'nullable|exists:staff,id',
            'capacity'             => 'nullable|integer|min:1|max:200',
            'training_program'     => 'nullable|string|max:200',
            'status'               => 'required|in:active,graduated,closed',
            'note'                 => 'nullable|string',
        ]);
        $studentClass->update($validated);
        return redirect()->route('tchc-hssv.hssv.classes.show', $studentClass)->with('success', 'Cập nhật lớp thành công!');
    }

    /**
     * CHUYỂN LỚP — Form
     */
    public function transferForm(Student $student)
    {
        $student->load(['studentClass', 'batch']);
        $classes = StudentClass::active()->with('batch')->orderBy('name')->get();
        $batches = Batch::active()->orderByDesc('start_year')->get();
        return view('tchc-hssv.hssv.classes.transfer', compact('student', 'classes', 'batches'));
    }

    /**
     * CHUYỂN LỚP / CHUYỂN KHÓA — Xử lý
     */
    public function transfer(Request $request, Student $student)
    {
        $validated = $request->validate([
            'transfer_type'   => 'required|in:chuyen_lop,chuyen_khoa,chuyen_nhom',
            'to_class_id'     => 'nullable|exists:student_classes,id',
            'to_batch_id'     => 'nullable|exists:batches,id',
            'decision_number' => 'nullable|string|max:50',
            'effective_date'  => 'nullable|date',
            'reason'          => 'nullable|string',
        ]);

        DB::transaction(function () use ($student, $validated) {
            // Ghi lịch sử
            StudentClassHistory::create([
                'student_id'      => $student->id,
                'from_class_id'   => $student->class_id,
                'to_class_id'     => $validated['to_class_id'],
                'from_batch_id'   => $student->batch_id,
                'to_batch_id'     => $validated['to_batch_id'] ?? $student->batch_id,
                'transfer_type'   => $validated['transfer_type'],
                'decision_number' => $validated['decision_number'],
                'effective_date'  => $validated['effective_date'] ?? now(),
                'reason'          => $validated['reason'],
                'created_by'      => auth()->id(),
            ]);

            // Cập nhật SV
            $updateData = [];
            if ($validated['to_class_id']) {
                $updateData['class_id'] = $validated['to_class_id'];
                // Auto update batch_id từ lớp mới
                $newClass = StudentClass::find($validated['to_class_id']);
                if ($newClass) $updateData['batch_id'] = $newClass->batch_id;
            }
            if (!empty($validated['to_batch_id'])) {
                $updateData['batch_id'] = $validated['to_batch_id'];
            }
            $student->update($updateData);
        });

        AuditLog::log('update', 'TCHC_HSSV', [
            'description' => "Chuyển {$validated['transfer_type']}: {$student->full_name}",
            'entity_type' => Student::class, 'entity_id' => $student->id,
        ]);

        return redirect()->route('tchc-hssv.hssv.students.show', $student)
            ->with('success', "Chuyển lớp/khóa cho \"{$student->full_name}\" thành công!");
    }

    public function destroy(StudentClass $studentClass)
    {
        if ($studentClass->students()->count() > 0) {
            return back()->with('error', 'Không thể xóa lớp còn sinh viên.');
        }
        $studentClass->delete();
        return redirect()->route('tchc-hssv.hssv.classes.index')->with('success', 'Đã xóa lớp.');
    }
}
