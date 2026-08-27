<?php
namespace App\Http\Controllers\TchcHssv;

use App\Http\Controllers\Controller;
use App\Models\Organization;
use App\Models\Position;
use App\Models\Staff;
use App\Models\StaffAssignment;
use Illuminate\Http\Request;

class StaffAssignmentController extends Controller
{
    public function index(Request $request)
    {
        $query = StaffAssignment::with(['staff', 'organization', 'position'])->orderByDesc('effective_from');
        if ($staffId = $request->input('staff_id')) { $query->where('staff_id', $staffId); }
        $assignments = $query->paginate(20)->withQueryString();
        return view('tchc-hssv.to-chuc.assignments.index', compact('assignments'));
    }

    public function create(Request $request)
    {
        $staffList = Staff::active()->orderBy('full_name')->get();
        $organizations = Organization::active()->orderBy('sort_order')->get();
        $positions = Position::active()->orderBy('sort_order')->get();
        $selectedStaff = $request->input('staff_id');
        return view('tchc-hssv.to-chuc.assignments.create', compact('staffList', 'organizations', 'positions', 'selectedStaff'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'staff_id'        => 'required|exists:staff,id',
            'organization_id' => 'nullable|exists:organizations,id',
            'position_id'     => 'nullable|exists:positions,id',
            'assignment_type' => 'required|in:dieu_dong,bo_nhiem,kiem_nhiem,luan_chuyen,mien_nhiem',
            'decision_number' => 'nullable|string|max:50',
            'decision_date'   => 'nullable|date',
            'effective_from'  => 'nullable|date',
            'effective_to'    => 'nullable|date',
            'note'            => 'nullable|string',
        ]);
        $validated['created_by'] = auth()->id();
        StaffAssignment::create($validated);
        $staff = Staff::find($validated['staff_id']);

        // Cập nhật đơn vị/chức vụ hiện tại trên staff nếu là bổ nhiệm/điều động
        if (in_array($validated['assignment_type'], ['bo_nhiem', 'dieu_dong'])) {
            $staff->update([
                'organization_id' => $validated['organization_id'],
                'position_id'     => $validated['position_id'],
            ]);
        }

        return redirect()->route('tchc-hssv.tchc.staff.show', $staff)->with('success', 'Thêm quá trình công tác thành công!');
    }

    public function destroy(StaffAssignment $assignment)
    {
        $staff = $assignment->staff;
        $assignment->delete();
        return redirect()->route('tchc-hssv.tchc.staff.show', $staff)->with('success', 'Đã xóa.');
    }
}
