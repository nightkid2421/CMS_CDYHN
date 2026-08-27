<?php
namespace App\Http\Controllers\TchcHssv;
use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\DocumentOutgoing;
use App\Models\Organization;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DocumentOutgoingController extends Controller
{
    public function index(Request $request)
    {
        $query = DocumentOutgoing::with(['drafter', 'approver', 'department']);
        if ($search = $request->input('search')) {
            $query->where(fn($q) => $q->where('subject', 'like', "%{$search}%")->orWhere('document_number', 'like', "%{$search}%")->orWhere('recipient', 'like', "%{$search}%"));
        }
        if ($status = $request->input('status')) { $query->where('status', $status); }
        $documents = $query->orderByDesc('issued_date')->paginate(20)->withQueryString();

        $stats = [
            'total'     => DocumentOutgoing::count(),
            'cho_duyet' => DocumentOutgoing::where('status', 'cho_duyet')->count(),
            'da_gui'    => DocumentOutgoing::where('status', 'da_gui')->count(),
        ];

        return view('tchc-hssv.cong-van.outgoing.index', compact('documents', 'stats'));
    }

    public function create()
    {
        $departments = Organization::active()->orderBy('sort_order')->get();
        return view('tchc-hssv.cong-van.outgoing.create', compact('departments'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'issued_date'    => 'required|date',
            'recipient'      => 'required|string|max:300',
            'subject'        => 'required|string|max:500',
            'urgency'        => 'required|in:thuong,khan,thuong_khan,hoa_toc',
            'category'       => 'required|in:chung,chuyen_mon_dt',
            'department_id'  => 'nullable|exists:organizations,id',
        ]);

        // Auto-generate document number
        $validated['document_number'] = DB::transaction(fn() => DocumentOutgoing::generateNumber());
        $validated['status'] = 'du_thao';
        $validated['drafter_id'] = auth()->id();
        $validated['created_by'] = auth()->id();
        $doc = DocumentOutgoing::create($validated);

        AuditLog::log('create', 'TCHC_HSSV', [
            'description' => "Soạn CV đi #{$doc->document_number}: {$doc->subject}",
            'entity_type' => DocumentOutgoing::class, 'entity_id' => $doc->id,
        ]);

        return redirect()->route('tchc-hssv.congvan.outgoing.show', $doc)->with('success', "Tạo CV đi #{$doc->document_number} thành công!");
    }

    public function show(DocumentOutgoing $documentOutgoing)
    {
        $documentOutgoing->load(['drafter', 'approver', 'department', 'creator', 'attachments']);
        return view('tchc-hssv.cong-van.outgoing.show', compact('documentOutgoing'));
    }

    public function edit(DocumentOutgoing $documentOutgoing)
    {
        if ($documentOutgoing->status === 'da_gui') {
            return back()->with('error', 'Không thể sửa công văn đã gửi.');
        }
        $departments = Organization::active()->orderBy('sort_order')->get();
        return view('tchc-hssv.cong-van.outgoing.edit', compact('documentOutgoing', 'departments'));
    }

    public function update(Request $request, DocumentOutgoing $documentOutgoing)
    {
        $validated = $request->validate([
            'issued_date'    => 'required|date',
            'recipient'      => 'required|string|max:300',
            'subject'        => 'required|string|max:500',
            'urgency'        => 'required|in:thuong,khan,thuong_khan,hoa_toc',
            'category'       => 'required|in:chung,chuyen_mon_dt',
            'department_id'  => 'nullable|exists:organizations,id',
            'status'         => 'required|in:du_thao,cho_duyet,da_gui,huy',
        ]);
        $documentOutgoing->update($validated);
        return redirect()->route('tchc-hssv.congvan.outgoing.show', $documentOutgoing)->with('success', 'Cập nhật thành công!');
    }

    public function approve(DocumentOutgoing $documentOutgoing)
    {
        $documentOutgoing->update([
            'status' => 'da_duyet',
            'approver_id' => auth()->id(),
        ]);
        return redirect()->route('tchc-hssv.congvan.outgoing.show', $documentOutgoing)->with('success', 'Đã duyệt công văn!');
    }

    public function destroy(DocumentOutgoing $documentOutgoing)
    {
        $documentOutgoing->delete();
        return redirect()->route('tchc-hssv.congvan.outgoing.index')->with('success', 'Đã xóa công văn.');
    }
}
