<?php

namespace App\Http\Controllers\TchcHssv;

use App\Http\Controllers\Controller;
use App\Models\DisciplineRecord;
use App\Models\Reward;
use App\Models\Student;
use App\Models\StudentClass;
use App\Models\Batch;
use Illuminate\Http\Request;

class DisciplineRewardController extends Controller
{
    // ══════════════════════════════════════════════════
    // KỶ LUẬT
    // ══════════════════════════════════════════════════

    public function disciplineIndex(Request $request)
    {
        $query = DisciplineRecord::with(['student.studentClass', 'student.batch', 'creator']);

        if ($request->filled('type'))    $query->where('type', $request->type);
        if ($request->filled('status'))  $query->where('status', $request->status);
        if ($request->filled('batch_id')) {
            $query->whereHas('student', fn($q) => $q->where('batch_id', $request->batch_id));
        }
        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('student', fn($q) => $q
                ->where('full_name', 'like', "%{$search}%")
                ->orWhere('student_code', 'like', "%{$search}%"));
        }

        $records = $query->orderByDesc('decision_date')->paginate(20)->withQueryString();

        $stats = [
            'total'       => DisciplineRecord::count(),
            'hieu_luc'    => DisciplineRecord::where('status', DisciplineRecord::STATUS_HIEU_LUC)->count(),
            'canh_bao'    => DisciplineRecord::where('type', DisciplineRecord::TYPE_CANH_BAO)->count(),
            'dinh_chi'    => DisciplineRecord::where('type', DisciplineRecord::TYPE_DINH_CHI)->count(),
        ];

        $batches = Batch::orderByDesc('start_year')->get();

        return view('hssv.discipline.index', compact('records', 'stats', 'batches'));
    }

    public function disciplineCreate(Request $request)
    {
        $students = Student::with(['studentClass', 'batch'])
            ->where('status', 'dang_hoc')
            ->orderBy('full_name')
            ->get();

        $selectedStudent = null;
        if ($request->filled('student_id')) {
            $selectedStudent = Student::with(['studentClass', 'batch'])->find($request->student_id);
        }

        return view('hssv.discipline.create', compact('students', 'selectedStudent'));
    }

    public function disciplineStore(Request $request)
    {
        $validated = $request->validate([
            'student_id'      => 'required|exists:students,id',
            'type'            => 'required|in:canh_bao,khien_trach,canh_cao,dinh_chi,xoa_ten',
            'decision_number' => 'nullable|string|max:50',
            'decision_date'   => 'nullable|date',
            'effective_from'  => 'nullable|date',
            'effective_to'    => 'nullable|date',
            'reason'          => 'required|string|max:1000',
            'content'         => 'nullable|string',
        ]);

        $validated['created_by'] = auth()->id();
        $validated['status'] = DisciplineRecord::STATUS_HIEU_LUC;

        $record = DisciplineRecord::create($validated);

        // Nếu loại là đình chỉ/xóa tên → cập nhật status SV
        $student = Student::find($validated['student_id']);
        if ($validated['type'] === DisciplineRecord::TYPE_DINH_CHI) {
            $student->update(['status' => 'dinh_chi']);
        } elseif ($validated['type'] === DisciplineRecord::TYPE_XOA_TEN) {
            $student->update(['status' => 'thoi_hoc']);
        }

        return redirect()->route('hssv.discipline.index')
            ->with('success', "Đã tạo quyết định kỷ luật cho {$student->full_name} thành công!");
    }

    public function disciplineEdit(DisciplineRecord $disciplineRecord)
    {
        $disciplineRecord->load(['student.studentClass']);
        return view('hssv.discipline.edit', compact('disciplineRecord'));
    }

    public function disciplineUpdate(Request $request, DisciplineRecord $disciplineRecord)
    {
        $validated = $request->validate([
            'type'            => 'required|in:canh_bao,khien_trach,canh_cao,dinh_chi,xoa_ten',
            'decision_number' => 'nullable|string|max:50',
            'decision_date'   => 'nullable|date',
            'effective_from'  => 'nullable|date',
            'effective_to'    => 'nullable|date',
            'reason'          => 'required|string|max:1000',
            'content'         => 'nullable|string',
            'status'          => 'required|in:hieu_luc,het_hieu_luc,huy',
        ]);

        $disciplineRecord->update($validated);

        return redirect()->route('hssv.discipline.index')
            ->with('success', 'Đã cập nhật quyết định kỷ luật thành công!');
    }

    public function disciplineDestroy(DisciplineRecord $disciplineRecord)
    {
        $disciplineRecord->update(['status' => DisciplineRecord::STATUS_HUY]);
        return back()->with('success', 'Đã hủy quyết định kỷ luật.');
    }

    // ══════════════════════════════════════════════════
    // KHEN THƯỞNG
    // ══════════════════════════════════════════════════

    public function rewardIndex(Request $request)
    {
        $query = Reward::with(['student.studentClass', 'student.batch', 'creator']);

        if ($request->filled('type'))    $query->where('type', $request->type);
        if ($request->filled('batch_id')) {
            $query->whereHas('student', fn($q) => $q->where('batch_id', $request->batch_id));
        }
        if ($request->filled('academic_year')) {
            $query->where('academic_year', $request->academic_year);
        }
        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('student', fn($q) => $q
                ->where('full_name', 'like', "%{$search}%")
                ->orWhere('student_code', 'like', "%{$search}%"));
        }

        $rewards = $query->orderByDesc('decision_date')->paginate(20)->withQueryString();

        $stats = [
            'total'         => Reward::count(),
            'hoc_bong'      => Reward::where('type', Reward::TYPE_HOC_BONG)->count(),
            'thanh_tich'    => Reward::where('type', Reward::TYPE_THANH_TICH)->count(),
            'total_amount'  => Reward::whereNotNull('amount')->sum('amount'),
        ];

        $batches = Batch::orderByDesc('start_year')->get();

        return view('hssv.rewards.index', compact('rewards', 'stats', 'batches'));
    }

    public function rewardCreate(Request $request)
    {
        $students = Student::with(['studentClass', 'batch'])
            ->where('status', 'dang_hoc')
            ->orderBy('full_name')
            ->get();

        $selectedStudent = null;
        if ($request->filled('student_id')) {
            $selectedStudent = Student::with(['studentClass', 'batch'])->find($request->student_id);
        }

        return view('hssv.rewards.create', compact('students', 'selectedStudent'));
    }

    public function rewardStore(Request $request)
    {
        $validated = $request->validate([
            'student_id'      => 'required|exists:students,id',
            'type'            => 'required|in:hoc_bong_khuyen_hoc,thanh_tich_xuat_sac,chien_si_thi_dua,bang_khen,giay_khen',
            'decision_number' => 'nullable|string|max:50',
            'decision_date'   => 'nullable|date',
            'academic_year'   => 'nullable|string|max:20',
            'semester'        => 'nullable|string|max:20',
            'amount'          => 'nullable|numeric|min:0',
            'content'         => 'nullable|string',
        ]);

        $validated['created_by'] = auth()->id();
        $reward = Reward::create($validated);
        $student = Student::find($validated['student_id']);

        return redirect()->route('hssv.rewards.index')
            ->with('success', "Đã tạo khen thưởng cho {$student->full_name} thành công!");
    }

    public function rewardEdit(Reward $reward)
    {
        $reward->load(['student.studentClass']);
        return view('hssv.rewards.edit', compact('reward'));
    }

    public function rewardUpdate(Request $request, Reward $reward)
    {
        $validated = $request->validate([
            'type'            => 'required|in:hoc_bong_khuyen_hoc,thanh_tich_xuat_sac,chien_si_thi_dua,bang_khen,giay_khen',
            'decision_number' => 'nullable|string|max:50',
            'decision_date'   => 'nullable|date',
            'academic_year'   => 'nullable|string|max:20',
            'semester'        => 'nullable|string|max:20',
            'amount'          => 'nullable|numeric|min:0',
            'content'         => 'nullable|string',
        ]);

        $reward->update($validated);

        return redirect()->route('hssv.rewards.index')
            ->with('success', 'Đã cập nhật khen thưởng thành công!');
    }

    public function rewardDestroy(Reward $reward)
    {
        $reward->delete();
        return back()->with('success', 'Đã xóa khen thưởng.');
    }
}
