<?php
namespace App\Http\Controllers\TchcHssv;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Batch;
use App\Models\Student;
use App\Models\StudentClass;
use App\Models\Catalog;
use App\Services\FileUploadService;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function index(Request $request)
    {
        $query = Student::query();
        if ($search = $request->input('search')) { $query->search($search); }
        if ($status = $request->input('status')) { $query->ofStatus($status); }
        $students = $query->orderBy('full_name')->paginate(20)->withQueryString();

        $stats = [
            'total'      => Student::count(),
            'dang_hoc'   => Student::ofStatus('dang_hoc')->count(),
            'bao_luu'    => Student::ofStatus('bao_luu')->count(),
            'tot_nghiep' => Student::ofStatus('tot_nghiep')->count(),
        ];

        return view('tchc-hssv.hssv.students.index', compact('students', 'stats'));
    }

    public function create()
    {
        $ethnicities = Catalog::where('type', 'ethnicity')->active()->ordered()->get();
        $religions = Catalog::where('type', 'religion')->active()->ordered()->get();
        $batches = Batch::active()->orderByDesc('start_year')->get();
        $classes = StudentClass::active()->with('batch')->orderBy('name')->get();
        return view('tchc-hssv.hssv.students.create', compact('ethnicities', 'religions', 'batches', 'classes'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'student_code' => 'required|string|max:20|unique:students',
            'first_name'   => 'required|string|max:50',
            'last_name'    => 'required|string|max:50',
            'gender'       => 'nullable|in:male,female,other',
            'birth_date'   => 'nullable|date',
            'birth_place'  => 'nullable|string|max:200',
            'id_number'    => 'nullable|string|max:20',
            'phone'        => 'nullable|string|max:20',
            'email'        => 'nullable|email|max:100',
            'address'      => 'nullable|string',
            'permanent_address' => 'nullable|string',
            'ethnicity'    => 'nullable|string|max:50',
            'religion'     => 'nullable|string|max:50',
            'enrollment_date' => 'nullable|date',
            'class_id'     => 'nullable|exists:student_classes,id',
            'batch_id'     => 'nullable|exists:batches,id',
            'photo'        => 'nullable|image|max:2048',
        ], ['student_code.required' => 'MSSV là bắt buộc', 'student_code.unique' => 'MSSV đã tồn tại']);

        $validated['full_name'] = trim($validated['last_name'] . ' ' . $validated['first_name']);
        $validated['status'] = 'dang_hoc';
        $validated['created_by'] = auth()->id();

        if ($request->hasFile('photo')) {
            $svc = app(FileUploadService::class);
            $att = $svc->upload($request->file('photo'), 'students/photos');
            $validated['photo'] = $att->stored_path;
        }

        $student = Student::create($validated);

        AuditLog::log('create', 'TCHC_HSSV', [
            'description' => "Tạo hồ sơ SV: {$student->full_name} ({$student->student_code})",
            'entity_type' => Student::class, 'entity_id' => $student->id,
        ]);

        return redirect()->route('tchc-hssv.hssv.students.show', $student)->with('success', "Tạo hồ sơ sinh viên \"{$student->full_name}\" thành công!");
    }

    public function show(Student $student)
    {
        $student->load(['contacts', 'documents', 'decisions', 'requests', 'conductScores', 'policyObjects', 'attachments', 'studentClass.batch', 'batch', 'classHistory.fromClass', 'classHistory.toClass']);
        return view('tchc-hssv.hssv.students.show', compact('student'));
    }

    public function edit(Student $student)
    {
        $ethnicities = Catalog::where('type', 'ethnicity')->active()->ordered()->get();
        $religions = Catalog::where('type', 'religion')->active()->ordered()->get();
        $batches = Batch::orderByDesc('start_year')->get();
        $classes = StudentClass::active()->with('batch')->orderBy('name')->get();
        return view('tchc-hssv.hssv.students.edit', compact('student', 'ethnicities', 'religions', 'batches', 'classes'));
    }

    public function update(Request $request, Student $student)
    {
        $validated = $request->validate([
            'first_name'   => 'required|string|max:50',
            'last_name'    => 'required|string|max:50',
            'gender'       => 'nullable|in:male,female,other',
            'birth_date'   => 'nullable|date',
            'birth_place'  => 'nullable|string|max:200',
            'id_number'    => 'nullable|string|max:20',
            'phone'        => 'nullable|string|max:20',
            'email'        => 'nullable|email|max:100',
            'address'      => 'nullable|string',
            'permanent_address' => 'nullable|string',
            'ethnicity'    => 'nullable|string|max:50',
            'religion'     => 'nullable|string|max:50',
            'status'       => 'required|in:dang_hoc,bao_luu,thoi_hoc,dinh_chi,tot_nghiep,chuyen_truong',
            'photo'        => 'nullable|image|max:2048',
        ]);
        $validated['full_name'] = trim($validated['last_name'] . ' ' . $validated['first_name']);
        $validated['updated_by'] = auth()->id();

        if ($request->hasFile('photo')) {
            $svc = app(FileUploadService::class);
            $att = $svc->upload($request->file('photo'), 'students/photos');
            $validated['photo'] = $att->stored_path;
        }

        $student->update($validated);
        return redirect()->route('tchc-hssv.hssv.students.show', $student)->with('success', 'Cập nhật hồ sơ thành công!');
    }

    public function destroy(Student $student)
    {
        $name = $student->full_name;
        $student->delete();
        return redirect()->route('tchc-hssv.hssv.students.index')->with('success', "Đã lưu trữ hồ sơ \"{$name}\".");
    }
}
