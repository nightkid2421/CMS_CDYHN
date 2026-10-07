<?php

namespace App\Http\Controllers\TchcHssv;

use App\Http\Controllers\Controller;
use App\Models\ConductScore;
use App\Models\DisciplineRecord;
use App\Models\Reward;
use App\Models\Student;
use App\Models\StudentRequest;
use Illuminate\Http\Request;

class StudentPortalController extends Controller
{
    /**
     * Trang tra cứu thông tin sinh viên công khai
     */
    public function index()
    {
        return view('hssv.portal.index');
    }

    /**
     * Xử lý tra cứu theo MSSV + SĐT/CMND
     */
    public function lookup(Request $request)
    {
        $request->validate([
            'student_code' => 'required|string',
            'verify_info'  => 'required|string', // SĐT hoặc CCCD
        ], [
            'student_code.required' => 'Vui lòng nhập Mã số sinh viên',
            'verify_info.required'  => 'Vui lòng nhập SĐT hoặc số CCCD/CMND để xác thực',
        ]);

        $code = trim($request->student_code);
        $verify = trim($request->verify_info);

        $student = Student::with([
            'studentClass.batch',
            'batch',
            'conductScores',
            'rewards',
            'disciplineRecords' => fn($q) => $q->where('status', DisciplineRecord::STATUS_HIEU_LUC),
            'requests',
            'documents',
        ])
        ->where('student_code', $code)
        ->where(function ($q) use ($verify) {
            $q->where('phone', $verify)
              ->orWhere('id_number', $verify);
        })
        ->first();

        if (!$student) {
            return back()
                ->withInput()
                ->with('error', 'Không tìm thấy hồ sơ sinh viên với MSSV và thông tin xác thực tương ứng. Vui lòng kiểm tra lại!');
        }

        return view('hssv.portal.index', compact('student'));
    }
}
