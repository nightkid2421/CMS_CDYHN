<?php
namespace App\Http\Controllers\TchcHssv;
use App\Http\Controllers\Controller;
use App\Models\Student;
use App\Models\StudentRequest;
use Illuminate\Http\Request;

class StudentRequestController extends Controller
{
    public function index(Request $req)
    {
        $query = StudentRequest::with(['student', 'assignee']);
        if ($status = $req->input('status')) { $query->where('status', $status); }
        $requests = $query->orderByDesc('created_at')->paginate(20)->withQueryString();
        return view('tchc-hssv.hssv.requests.index', compact('requests'));
    }

    public function create()
    {
        $students = Student::active()->orderBy('full_name')->get();
        return view('tchc-hssv.hssv.requests.create', compact('students'));
    }

    public function store(Request $req)
    {
        $validated = $req->validate([
            'student_id'   => 'required|exists:students,id',
            'request_type' => 'required|string|max:50',
            'subject'      => 'required|string|max:200',
            'content'      => 'nullable|string',
            'deadline'     => 'nullable|date',
        ]);
        $validated['status'] = 'tiep_nhan';
        $validated['created_by'] = auth()->id();
        $studentRequest = StudentRequest::create($validated);
        return redirect()->route('tchc-hssv.hssv.requests.show', $studentRequest)->with('success', 'Tiếp nhận yêu cầu thành công!');
    }

    public function show(StudentRequest $studentRequest)
    {
        $studentRequest->load(['student', 'assignee', 'creator']);
        return view('tchc-hssv.hssv.requests.show', compact('studentRequest'));
    }

    public function edit(StudentRequest $studentRequest)
    {
        return view('tchc-hssv.hssv.requests.edit', compact('studentRequest'));
    }

    public function update(Request $req, StudentRequest $studentRequest)
    {
        $validated = $req->validate([
            'status'      => 'required|in:tiep_nhan,dang_xu_ly,hoan_thanh,tu_choi',
            'assigned_to' => 'nullable|exists:users,id',
            'resolution'  => 'nullable|string',
        ]);
        if ($validated['status'] === 'hoan_thanh') { $validated['resolved_at'] = now(); }
        $studentRequest->update($validated);
        return redirect()->route('tchc-hssv.hssv.requests.show', $studentRequest)->with('success', 'Cập nhật yêu cầu thành công!');
    }

    public function destroy(StudentRequest $studentRequest)
    {
        $studentRequest->delete();
        return redirect()->route('tchc-hssv.hssv.requests.index')->with('success', 'Đã xóa.');
    }
}
