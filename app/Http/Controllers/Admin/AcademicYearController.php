<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AcademicYearController extends Controller
{
    /**
     * CORE-19: Danh sách năm học
     */
    public function index()
    {
        $academicYears = DB::table('academic_years')
            ->orderByDesc('start_date')
            ->get();

        // Lấy học kỳ cho mỗi năm học
        $semesters = DB::table('semesters')
            ->orderBy('start_date')
            ->get()
            ->groupBy('academic_year_id');

        return view('admin.academic-years.index', compact('academicYears', 'semesters'));
    }

    /**
     * CORE-19: Form tạo năm học
     */
    public function create()
    {
        return view('admin.academic-years.create');
    }

    /**
     * CORE-19: Lưu năm học mới
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'code' => 'required|string|max:20|unique:academic_years',
            'name' => 'required|string|max:100',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'semesters' => 'nullable|array',
            'semesters.*.code' => 'required_with:semesters|string|max:20',
            'semesters.*.name' => 'required_with:semesters|string|max:100',
            'semesters.*.start_date' => 'required_with:semesters|date',
            'semesters.*.end_date' => 'required_with:semesters|date',
        ], [
            'code.required' => 'Mã năm học là bắt buộc',
            'code.unique' => 'Mã năm học đã tồn tại',
            'name.required' => 'Tên năm học là bắt buộc',
        ]);

        $yearId = DB::table('academic_years')->insertGetId([
            'code' => $validated['code'],
            'name' => $validated['name'],
            'start_date' => $validated['start_date'],
            'end_date' => $validated['end_date'],
            'is_current' => false,
            'status' => 'active',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Tạo học kỳ
        if (!empty($validated['semesters'])) {
            foreach ($validated['semesters'] as $sem) {
                DB::table('semesters')->insert([
                    'academic_year_id' => $yearId,
                    'code' => $sem['code'],
                    'name' => $sem['name'],
                    'start_date' => $sem['start_date'],
                    'end_date' => $sem['end_date'],
                    'is_current' => false,
                    'status' => 'active',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }

        AuditLog::log('create', 'CORE', [
            'description' => "Tạo năm học: {$validated['code']}",
            'entity_type' => 'AcademicYear',
            'entity_id' => $yearId,
        ]);

        return redirect()->route('admin.academic-years.index')
            ->with('success', "Tạo năm học {$validated['name']} thành công!");
    }

    /**
     * CORE-19: Form sửa năm học
     */
    public function edit($id)
    {
        $academicYear = DB::table('academic_years')->find($id);
        if (!$academicYear) abort(404);

        $semesters = DB::table('semesters')
            ->where('academic_year_id', $id)
            ->orderBy('start_date')
            ->get();

        return view('admin.academic-years.edit', compact('academicYear', 'semesters'));
    }

    /**
     * CORE-19: Cập nhật năm học
     */
    public function update(Request $request, $id)
    {
        $academicYear = DB::table('academic_years')->find($id);
        if (!$academicYear) abort(404);

        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
        ]);

        DB::table('academic_years')->where('id', $id)->update([
            'name' => $validated['name'],
            'start_date' => $validated['start_date'],
            'end_date' => $validated['end_date'],
            'updated_at' => now(),
        ]);

        AuditLog::log('update', 'CORE', [
            'description' => "Cập nhật năm học: {$academicYear->code}",
            'entity_type' => 'AcademicYear',
            'entity_id' => $id,
        ]);

        return redirect()->route('admin.academic-years.index')
            ->with('success', "Cập nhật năm học thành công!");
    }

    /**
     * CORE-19: Đặt năm học hiện hành
     */
    public function setCurrent($id)
    {
        // Bỏ current cũ
        DB::table('academic_years')->update(['is_current' => false]);
        DB::table('semesters')->update(['is_current' => false]);

        // Set current mới
        DB::table('academic_years')->where('id', $id)->update(['is_current' => true]);

        // Set học kỳ đầu tiên đang active làm current
        $firstSemester = DB::table('semesters')
            ->where('academic_year_id', $id)
            ->where('status', 'active')
            ->orderBy('start_date')
            ->first();

        if ($firstSemester) {
            DB::table('semesters')->where('id', $firstSemester->id)->update(['is_current' => true]);
        }

        // Xóa cache
        cache()->forget('current_academic_year');
        cache()->forget('current_semester');

        $year = DB::table('academic_years')->find($id);

        AuditLog::log('set_current', 'CORE', [
            'description' => "Đặt năm học hiện hành: {$year->code}",
            'entity_type' => 'AcademicYear',
            'entity_id' => $id,
        ]);

        return back()->with('success', "Đã đặt {$year->name} làm năm học hiện hành.");
    }

    /**
     * CORE-19: Xóa năm học (chỉ khi chưa phát sinh dữ liệu)
     */
    public function destroy($id)
    {
        $academicYear = DB::table('academic_years')->find($id);
        if (!$academicYear) abort(404);

        if ($academicYear->is_current) {
            return back()->with('error', 'Không thể xóa năm học đang hiện hành.');
        }

        DB::table('semesters')->where('academic_year_id', $id)->delete();
        DB::table('academic_years')->where('id', $id)->delete();

        AuditLog::log('delete', 'CORE', [
            'description' => "Xóa năm học: {$academicYear->code}",
            'entity_type' => 'AcademicYear',
            'entity_id' => $id,
        ]);

        return redirect()->route('admin.academic-years.index')
            ->with('success', 'Đã xóa năm học.');
    }

    public function show($id)
    {
        return redirect()->route('admin.academic-years.edit', $id);
    }
}
