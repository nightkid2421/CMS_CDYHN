<?php
namespace App\Http\Controllers\TchcHssv;
use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\DocumentIncoming;
use App\Models\Organization;
use Illuminate\Http\Request;

class DocumentIncomingController extends Controller
{
    public function index(Request $request)
    {
        $query = DocumentIncoming::with(['department', 'assignee', 'creator']);
        if ($search = $request->input('search')) {
            $query->where(fn($q) => $q->where('subject', 'like', "%{$search}%")->orWhere('reference_number', 'like', "%{$search}%")->orWhere('sender', 'like', "%{$search}%"));
        }
        if ($status = $request->input('status')) { $query->where('status', $status); }
        if ($urgency = $request->input('urgency')) { $query->where('urgency', $urgency); }
        $documents = $query->orderByDesc('received_date')->paginate(20)->withQueryString();

        $stats = [
            'total'      => DocumentIncoming::count(),
            'chua_xu_ly' => DocumentIncoming::where('status', 'chua_xu_ly')->count(),
            'dang_xu_ly' => DocumentIncoming::where('status', 'dang_xu_ly')->count(),
        ];

        return view('tchc-hssv.cong-van.incoming.index', compact('documents', 'stats'));
    }

    public function create()
    {
        $departments = Organization::active()->orderBy('sort_order')->get();
        return view('tchc-hssv.cong-van.incoming.create', compact('departments'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'reference_number'       => 'nullable|string|max:100',
            'issued_date'            => 'nullable|date',
            'received_date'          => 'required|date',
            'sender'                 => 'required|string|max:300',
            'subject'                => 'required|string|max:500',
            'urgency'                => 'required|in:thuong,khan,thuong_khan,hoa_toc',
            'category'               => 'required|in:chung,chuyen_mon_dt',
            'assigned_department_id' => 'nullable|exists:organizations,id',
            'assigned_to'            => 'nullable|exists:users,id',
            'note'                   => 'nullable|string',
        ]);
        $validated['status'] = 'chua_xu_ly';
        $validated['created_by'] = auth()->id();
        $doc = DocumentIncoming::create($validated);

        AuditLog::log('create', 'TCHC_HSSV', [
            'description' => "Tiếp nhận CV đến: {$doc->subject}",
            'entity_type' => DocumentIncoming::class, 'entity_id' => $doc->id,
        ]);

        return redirect()->route('tchc-hssv.congvan.incoming.show', $doc)->with('success', 'Tiếp nhận công văn đến thành công!');
    }

    public function show(DocumentIncoming $documentIncoming)
    {
        $documentIncoming->load(['department', 'assignee', 'creator', 'attachments']);
        return view('tchc-hssv.cong-van.incoming.show', compact('documentIncoming'));
    }

    public function edit(DocumentIncoming $documentIncoming)
    {
        $departments = Organization::active()->orderBy('sort_order')->get();
        return view('tchc-hssv.cong-van.incoming.edit', compact('documentIncoming', 'departments'));
    }

    public function update(Request $request, DocumentIncoming $documentIncoming)
    {
        $validated = $request->validate([
            'reference_number'       => 'nullable|string|max:100',
            'issued_date'            => 'nullable|date',
            'received_date'          => 'required|date',
            'sender'                 => 'required|string|max:300',
            'subject'                => 'required|string|max:500',
            'urgency'                => 'required|in:thuong,khan,thuong_khan,hoa_toc',
            'category'               => 'required|in:chung,chuyen_mon_dt',
            'assigned_department_id' => 'nullable|exists:organizations,id',
            'assigned_to'            => 'nullable|exists:users,id',
            'status'                 => 'required|in:chua_xu_ly,dang_xu_ly,da_xu_ly',
            'note'                   => 'nullable|string',
        ]);
        $documentIncoming->update($validated);
        return redirect()->route('tchc-hssv.congvan.incoming.show', $documentIncoming)->with('success', 'Cập nhật công văn thành công!');
    }

    public function destroy(DocumentIncoming $documentIncoming)
    {
        $documentIncoming->delete();
        return redirect()->route('tchc-hssv.congvan.incoming.index')->with('success', 'Đã xóa công văn.');
    }
}
