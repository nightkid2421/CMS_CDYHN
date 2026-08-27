<?php
namespace App\Http\Controllers\TchcHssv;
use App\Http\Controllers\Controller;
use App\Models\Student;
use App\Models\StudentDecision;
use Illuminate\Http\Request;

class StudentDecisionController extends Controller
{
    public function index(Request $request)
    {
        $query = StudentDecision::with(['student', 'creator']);
        if ($type = $request->input('type')) { $query->where('decision_type_name', $type); }
        if ($status = $request->input('status')) { $query->where('status', $status); }
        $decisions = $query->orderByDesc('decision_date')->paginate(20)->withQueryString();
        return view('tchc-hssv.hssv.decisions.index', compact('decisions'));
    }

    public function create()
    {
        $students = Student::active()->orderBy('full_name')->get();
        return view('tchc-hssv.hssv.decisions.create', compact('students'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'student_id'         => 'required|exists:students,id',
            'decision_type_name' => 'required|string|max:100',
            'decision_number'    => 'nullable|string|max:50',
            'decision_date'      => 'nullable|date',
            'effective_from'     => 'nullable|date',
            'effective_to'       => 'nullable|date',
            'content'            => 'nullable|string',
        ]);
        $validated['status'] = 'du_thao';
        $validated['created_by'] = auth()->id();
        $decision = StudentDecision::create($validated);
        return redirect()->route('tchc-hssv.hssv.decisions.show', $decision)->with('success', 'Tạo quyết định thành công!');
    }

    public function show(StudentDecision $decision)
    {
        $decision->load(['student', 'approver', 'creator']);
        return view('tchc-hssv.hssv.decisions.show', compact('decision'));
    }

    public function edit(StudentDecision $decision)
    {
        $students = Student::orderBy('full_name')->get();
        return view('tchc-hssv.hssv.decisions.edit', compact('decision', 'students'));
    }

    public function update(Request $request, StudentDecision $decision)
    {
        $validated = $request->validate([
            'decision_type_name' => 'required|string|max:100',
            'decision_number'    => 'nullable|string|max:50',
            'decision_date'      => 'nullable|date',
            'effective_from'     => 'nullable|date',
            'effective_to'       => 'nullable|date',
            'content'            => 'nullable|string',
            'status'             => 'required|in:du_thao,cho_duyet,da_duyet,huy',
        ]);
        $decision->update($validated);
        return redirect()->route('tchc-hssv.hssv.decisions.show', $decision)->with('success', 'Cập nhật quyết định thành công!');
    }

    public function approve(StudentDecision $decision)
    {
        $decision->update(['status' => 'da_duyet', 'approved_by' => auth()->id(), 'approved_at' => now()]);

        // Cập nhật trạng thái SV nếu cần
        $student = $decision->student;
        $statusMap = ['bao_luu' => 'bao_luu', 'thoi_hoc' => 'thoi_hoc', 'dinh_chi' => 'dinh_chi', 'chuyen_truong' => 'chuyen_truong'];
        if (isset($statusMap[$decision->decision_type_name])) {
            $student->update(['status' => $statusMap[$decision->decision_type_name]]);
        }

        return redirect()->route('tchc-hssv.hssv.decisions.show', $decision)->with('success', 'Đã duyệt quyết định!');
    }

    public function destroy(StudentDecision $decision)
    {
        $decision->delete();
        return redirect()->route('tchc-hssv.hssv.decisions.index')->with('success', 'Đã xóa quyết định.');
    }
}
