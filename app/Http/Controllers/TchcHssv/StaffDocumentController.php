<?php
namespace App\Http\Controllers\TchcHssv;

use App\Http\Controllers\Controller;
use App\Models\Staff;
use App\Models\StaffDocument;
use Illuminate\Http\Request;

class StaffDocumentController extends Controller
{
    public function index(Request $request)
    {
        $query = StaffDocument::with(['staff', 'creator'])->orderByDesc('issue_date');
        if ($staffId = $request->input('staff_id')) { $query->where('staff_id', $staffId); }
        $staffDocs = $query->paginate(20)->withQueryString();
        return view('tchc-hssv.to-chuc.documents.index', compact('staffDocs'));
    }

    public function create(Request $request)
    {
        $staffList = Staff::active()->orderBy('full_name')->get();
        $selectedStaff = $request->input('staff_id');
        return view('tchc-hssv.to-chuc.documents.create', compact('staffList', 'selectedStaff'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'staff_id'        => 'required|exists:staff,id',
            'document_type'   => 'required|string|max:50',
            'name'            => 'required|string|max:200',
            'issuer'          => 'nullable|string|max:200',
            'issue_date'      => 'nullable|date',
            'expiry_date'     => 'nullable|date',
            'document_number' => 'nullable|string|max:50',
        ]);
        $validated['status'] = 'active';
        $validated['created_by'] = auth()->id();
        StaffDocument::create($validated);
        return redirect()->route('tchc-hssv.tchc.staff.show', $validated['staff_id'])->with('success', 'Thêm bằng cấp/chứng chỉ thành công!');
    }

    public function edit(StaffDocument $staffDocument)
    {
        $staffDocument->load('staff');
        return view('tchc-hssv.to-chuc.documents.edit', compact('staffDocument'));
    }

    public function update(Request $request, StaffDocument $staffDocument)
    {
        $validated = $request->validate([
            'document_type'   => 'required|string|max:50',
            'name'            => 'required|string|max:200',
            'issuer'          => 'nullable|string|max:200',
            'issue_date'      => 'nullable|date',
            'expiry_date'     => 'nullable|date',
            'document_number' => 'nullable|string|max:50',
            'status'          => 'required|in:active,expired,revoked',
        ]);
        $staffDocument->update($validated);
        return redirect()->route('tchc-hssv.tchc.staff.show', $staffDocument->staff_id)->with('success', 'Cập nhật thành công!');
    }

    public function destroy(StaffDocument $staffDocument)
    {
        $staffId = $staffDocument->staff_id;
        $staffDocument->delete();
        return redirect()->route('tchc-hssv.tchc.staff.show', $staffId)->with('success', 'Đã xóa.');
    }
}
