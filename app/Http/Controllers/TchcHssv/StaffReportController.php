<?php
namespace App\Http\Controllers\TchcHssv;

use App\Http\Controllers\Controller;
use App\Models\Staff;
use App\Models\Organization;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StaffReportController extends Controller
{
    public function index(Request $request)
    {
        $stats = [
            'total'        => Staff::count(),
            'active'       => Staff::active()->count(),
            'by_type'      => Staff::active()->select('staff_type', DB::raw('count(*) as total'))->groupBy('staff_type')->pluck('total', 'staff_type'),
            'by_education' => Staff::active()->whereNotNull('education_level')->select('education_level', DB::raw('count(*) as total'))->groupBy('education_level')->orderByDesc('total')->get(),
            'by_org'       => Organization::withCount(['staff' => fn($q) => $q->where('status', 'dang_lam')])->having('staff_count', '>', 0)->orderByDesc('staff_count')->get(),
        ];
        return view('tchc-hssv.to-chuc.reports.index', compact('stats'));
    }

    public function export(Request $request)
    {
        // Placeholder cho chức năng Export Excel (cần package maatwebsite/excel)
        return back()->with('info', 'Chức năng xuất Excel sẽ được bổ sung khi cài package maatwebsite/excel.');
    }
}
