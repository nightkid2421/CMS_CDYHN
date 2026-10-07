<?php

namespace App\Http\Controllers\TchcHssv;

use App\Http\Controllers\Controller;
use App\Models\Catalog;
use App\Models\Student;
use App\Models\StudentPolicyObject;
use Illuminate\Http\Request;

class StudentPolicyController extends Controller
{
    public function index(Request $request)
    {
        $query = StudentPolicyObject::with(['student.studentClass', 'student.batch', 'verifier']);

        if ($catalogId = $request->input('policy_object_id')) {
            $query->where('policy_object_id', $catalogId);
        }

        if ($verified = $request->input('verified')) {
            if ($verified === 'yes') {
                $query->where('verified', true);
            } elseif ($verified === 'no') {
                $query->where('verified', false);
            }
        }

        if ($search = $request->input('search')) {
            $query->whereHas('student', fn($q) => $q
                ->where('full_name', 'like', "%{$search}%")
                ->orWhere('student_code', 'like', "%{$search}%"));
        }

        $policyStudents = $query->orderByDesc('created_at')->paginate(20)->withQueryString();
        $policyObjects = Catalog::where('type', 'policy_object')->active()->ordered()->get();
        $students = Student::active()->with(['studentClass', 'batch'])->orderBy('full_name')->get();

        $stats = [
            'total'    => StudentPolicyObject::count(),
            'verified' => StudentPolicyObject::where('verified', true)->count(),
            'pending'  => StudentPolicyObject::where('verified', false)->count(),
        ];

        return view('hssv.policies.index', compact('policyStudents', 'policyObjects', 'students', 'stats'));
    }

    public function assign(Request $request)
    {
        $validated = $request->validate([
            'student_id'       => 'required|exists:students,id',
            'policy_object_id' => 'required|exists:catalogs,id',
            'exemption_rate'   => 'required|integer|min:0|max:100',
        ]);

        $catalog = Catalog::findOrFail($validated['policy_object_id']);
        $validated['policy_name'] = $catalog->name;
        $validated['verified'] = $request->has('verified') ? true : false;
        if ($validated['verified']) {
            $validated['verified_by'] = auth()->id();
            $validated['verified_at'] = now();
        }

        StudentPolicyObject::updateOrCreate(
            ['student_id' => $validated['student_id'], 'policy_object_id' => $validated['policy_object_id']],
            $validated
        );

        return redirect()->route('tchc-hssv.hssv.policy.index')->with('success', 'Gán đối tượng chính sách miễn giảm cho sinh viên thành công!');
    }

    public function verify(StudentPolicyObject $studentPolicyObject)
    {
        $studentPolicyObject->update([
            'verified'    => true,
            'verified_by' => auth()->id(),
            'verified_at' => now(),
        ]);

        return redirect()->route('tchc-hssv.hssv.policy.index')->with('success', 'Đã xác thực hồ sơ chính sách hợp lệ!');
    }

    public function remove(StudentPolicyObject $studentPolicyObject)
    {
        $studentPolicyObject->delete();
        return redirect()->route('tchc-hssv.hssv.policy.index')->with('success', 'Đã gỡ đối tượng chính sách.');
    }
}
