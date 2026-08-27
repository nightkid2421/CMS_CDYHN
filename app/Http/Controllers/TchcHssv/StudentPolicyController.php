<?php
namespace App\Http\Controllers\TchcHssv;
use App\Http\Controllers\Controller;
use App\Models\Catalog;
use App\Models\Student;
use App\Models\StudentPolicyObject;
use Illuminate\Http\Request;

class StudentPolicyController extends Controller
{
    public function index()
    {
        $policyStudents = StudentPolicyObject::with(['student', 'verifier'])->orderByDesc('created_at')->paginate(20);
        $policyObjects = Catalog::where('type', 'policy_object')->active()->ordered()->get();
        return view('tchc-hssv.hssv.policy.index', compact('policyStudents', 'policyObjects'));
    }

    public function assign(Request $request)
    {
        $validated = $request->validate([
            'student_id'       => 'required|exists:students,id',
            'policy_object_id' => 'required|integer',
            'policy_name'      => 'required|string|max:200',
            'exemption_rate'   => 'nullable|integer|min:0|max:100',
        ]);
        $validated['verified'] = false;
        StudentPolicyObject::firstOrCreate(
            ['student_id' => $validated['student_id'], 'policy_object_id' => $validated['policy_object_id']],
            $validated
        );
        return back()->with('success', 'Gán đối tượng chính sách thành công!');
    }

    public function remove(StudentPolicyObject $studentPolicyObject)
    {
        $studentPolicyObject->delete();
        return back()->with('success', 'Đã gỡ đối tượng chính sách.');
    }
}
