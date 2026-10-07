<?php

namespace App\Http\Controllers\DaoTao;

use App\Http\Controllers\Controller;
use App\Models\Semester;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SemesterController extends Controller
{
    public function index()
    {
        $semesters = Semester::orderByDesc('id')->paginate(15);
        return view('dao-tao.semesters.index', compact('semesters'));
    }

    public function create()
    {
        $academicYears = DB::table('academic_years')->orderByDesc('id')->get();

        // Tự động gợi ý năm học nếu chưa có
        $currentYear = (int) date('Y');
        $suggestedYear = $currentYear . '-' . ($currentYear + 1);

        return view('dao-tao.semesters.create', compact('academicYears', 'suggestedYear'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'code' => 'required|string|max:20|unique:semesters,code',
            'academic_year_code' => 'required|string|max:20|regex:/^\d{4}-\d{4}$/',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
        ]);

        // Tự tạo năm học nếu chưa tồn tại
        $yearCode = $validated['academic_year_code'];
        $academicYear = DB::table('academic_years')->where('code', $yearCode)->first();
        if (!$academicYear) {
            $parts = explode('-', $yearCode);
            $id = DB::table('academic_years')->insertGetId([
                'code' => $yearCode,
                'name' => 'Năm học ' . $yearCode,
                'start_date' => $parts[0] . '-09-01',
                'end_date' => $parts[1] . '-08-31',
                'is_current' => true,
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        } else {
            $id = $academicYear->id;
        }

        Semester::create([
            'name' => $validated['name'],
            'code' => $validated['code'],
            'academic_year_id' => $id,
            'start_date' => $validated['start_date'],
            'end_date' => $validated['end_date'],
        ]);

        return redirect()->route('dao-tao.dt.semesters.index')
            ->with('success', 'Đã tạo học kỳ thành công.');
    }

    public function edit(Semester $semester)
    {
        $academicYears = DB::table('academic_years')->orderByDesc('id')->get();
        $currentYearCode = DB::table('academic_years')->where('id', $semester->academic_year_id)->value('code');
        return view('dao-tao.semesters.edit', compact('semester', 'academicYears', 'currentYearCode'));
    }

    public function update(Request $request, Semester $semester)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'academic_year_code' => 'required|string|max:20|regex:/^\d{4}-\d{4}$/',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'status' => 'required|in:active,closed',
        ]);

        // Tự tạo năm học nếu chưa tồn tại
        $yearCode = $validated['academic_year_code'];
        $academicYear = DB::table('academic_years')->where('code', $yearCode)->first();
        if (!$academicYear) {
            $parts = explode('-', $yearCode);
            $id = DB::table('academic_years')->insertGetId([
                'code' => $yearCode,
                'name' => 'Năm học ' . $yearCode,
                'start_date' => $parts[0] . '-09-01',
                'end_date' => $parts[1] . '-08-31',
                'is_current' => false,
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        } else {
            $id = $academicYear->id;
        }

        $semester->update([
            'name' => $validated['name'],
            'academic_year_id' => $id,
            'start_date' => $validated['start_date'],
            'end_date' => $validated['end_date'],
            'status' => $validated['status'],
        ]);

        return redirect()->route('dao-tao.dt.semesters.index')
            ->with('success', 'Đã cập nhật học kỳ.');
    }

    public function destroy(Semester $semester)
    {
        if ($semester->classSubjects()->exists()) {
            return back()->with('error', 'Không thể xóa: HK đã có phân công giảng dạy.');
        }
        $semester->delete();
        return redirect()->route('dao-tao.dt.semesters.index')
            ->with('success', 'Đã xóa học kỳ.');
    }

    public function show(Semester $semester)
    {
        return redirect()->route('dao-tao.dt.semesters.edit', $semester);
    }
}
