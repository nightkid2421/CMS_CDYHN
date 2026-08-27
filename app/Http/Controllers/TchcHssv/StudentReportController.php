<?php
namespace App\Http\Controllers\TchcHssv;
use App\Http\Controllers\Controller;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StudentReportController extends Controller
{
    public function index()
    {
        $stats = [
            'total'      => Student::count(),
            'by_status'  => Student::select('status', DB::raw('count(*) as total'))->groupBy('status')->pluck('total', 'status'),
            'by_gender'  => Student::where('status', 'dang_hoc')->select('gender', DB::raw('count(*) as total'))->groupBy('gender')->pluck('total', 'gender'),
            'enrollment_trend' => Student::select(DB::raw("DATE_FORMAT(enrollment_date, '%Y-%m') as month"), DB::raw('count(*) as total'))
                ->whereNotNull('enrollment_date')->groupBy('month')->orderBy('month', 'desc')->limit(12)->pluck('total', 'month'),
        ];
        return view('tchc-hssv.hssv.reports.index', compact('stats'));
    }

    public function export() { return back()->with('info', 'Chức năng xuất Excel sẽ được bổ sung.'); }
}
