<?php
namespace App\Http\Controllers\TchcHssv;
use App\Http\Controllers\Controller;
use App\Models\DocumentIncoming;
use App\Models\DocumentOutgoing;
use Illuminate\Support\Facades\DB;

class DocumentReportController extends Controller
{
    public function index()
    {
        $stats = [
            'incoming_total' => DocumentIncoming::count(),
            'incoming_by_status' => DocumentIncoming::select('status', DB::raw('count(*) as total'))->groupBy('status')->pluck('total', 'status'),
            'incoming_by_urgency' => DocumentIncoming::select('urgency', DB::raw('count(*) as total'))->groupBy('urgency')->pluck('total', 'urgency'),
            'outgoing_total' => DocumentOutgoing::count(),
            'outgoing_by_status' => DocumentOutgoing::select('status', DB::raw('count(*) as total'))->groupBy('status')->pluck('total', 'status'),
        ];
        return view('tchc-hssv.cong-van.reports.index', compact('stats'));
    }

    public function export() { return back()->with('info', 'Chức năng xuất Excel sẽ được bổ sung.'); }
}
