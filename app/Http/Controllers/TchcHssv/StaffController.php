<?php

namespace App\Http\Controllers\TchcHssv;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Organization;
use App\Models\Position;
use App\Models\Staff;
use App\Services\FileUploadService;
use Illuminate\Http\Request;

class StaffController extends Controller
{
    /**
     * TCHC-02, TCHC-03: Danh sách cán bộ + phân loại nhân sự
     */
    public function index(Request $request)
    {
        $query = Staff::with(['organization', 'position']);

        // Tìm kiếm
        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('full_name', 'like', "%{$search}%")
                  ->orWhere('staff_code', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        // Lọc theo trạng thái
        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        // Lọc theo loại nhân sự
        if ($staffType = $request->input('staff_type')) {
            $query->where('staff_type', $staffType);
        }

        // Lọc theo đơn vị
        if ($orgId = $request->input('organization_id')) {
            $query->where('organization_id', $orgId);
        }

        $staff = $query->orderBy('full_name')->paginate(20)->withQueryString();
        $organizations = Organization::active()->orderBy('sort_order')->get();

        // Thống kê nhanh
        $stats = [
            'total'       => Staff::count(),
            'active'      => Staff::active()->count(),
            'co_huu'      => Staff::ofType('co_huu')->active()->count(),
            'thinh_giang' => Staff::ofType('thinh_giang')->active()->count(),
            'nhan_vien'   => Staff::ofType('nhan_vien')->active()->count(),
            'nghi_viec'   => Staff::where('status', 'nghi_viec')->count(),
        ];

        // Phân bố theo đơn vị
        $byOrganization = Staff::active()
            ->select('organization_id', \DB::raw('COUNT(*) as total'))
            ->groupBy('organization_id')
            ->with('organization')
            ->get()
            ->map(fn($s) => [
                'name' => $s->organization?->name ?? 'Chưa phân bổ',
                'total' => $s->total,
            ])
            ->sortByDesc('total')
            ->values();

        // Phân bố trình độ
        $byEducation = Staff::active()
            ->select('education_level', \DB::raw('COUNT(*) as total'))
            ->whereNotNull('education_level')
            ->groupBy('education_level')
            ->orderByDesc('total')
            ->get();

        // Phân bố giới tính
        $byGender = [
            'male' => Staff::active()->where('gender', 'male')->count(),
            'female' => Staff::active()->where('gender', 'female')->count(),
        ];

        // HĐ sắp hết hạn (30 ngày tới)
        $expiringContracts = \App\Models\Contract::where('status', 'active')
            ->whereNotNull('end_date')
            ->where('end_date', '<=', now()->addDays(30))
            ->where('end_date', '>=', now())
            ->with('staff')
            ->orderBy('end_date')
            ->get();

        return view('tchc-hssv.to-chuc.staff.index', compact(
            'staff', 'organizations', 'stats',
            'byOrganization', 'byEducation', 'byGender', 'expiringContracts'
        ));
    }

    /**
     * Form tạo mới cán bộ
     */
    public function create()
    {
        $organizations = Organization::active()->orderBy('sort_order')->get();
        $positions = Position::active()->orderBy('sort_order')->get();
        return view('tchc-hssv.to-chuc.staff.create', compact('organizations', 'positions'));
    }

    /**
     * Lưu hồ sơ cán bộ mới
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'staff_code'       => 'required|string|max:20|unique:staff',
            'first_name'       => 'required|string|max:50',
            'last_name'        => 'required|string|max:50',
            'gender'           => 'nullable|in:male,female,other',
            'birth_date'       => 'nullable|date',
            'birth_place'      => 'nullable|string|max:200',
            'id_number'        => 'nullable|string|max:20',
            'id_issue_date'    => 'nullable|date',
            'id_issue_place'   => 'nullable|string|max:200',
            'phone'            => 'nullable|string|max:20',
            'email'            => 'nullable|email|max:100',
            'address'          => 'nullable|string',
            'permanent_address'=> 'nullable|string',
            'staff_type'       => 'required|in:co_huu,thinh_giang,nhan_vien',
            'education_level'  => 'nullable|string|max:50',
            'academic_rank'    => 'nullable|string|max:50',
            'specialization'   => 'nullable|string|max:200',
            'organization_id'  => 'nullable|exists:organizations,id',
            'position_id'      => 'nullable|exists:positions,id',
            'joined_date'      => 'nullable|date',
            'note'             => 'nullable|string',
            'photo'            => 'nullable|image|max:2048',
        ], [
            'staff_code.required' => 'Mã cán bộ là bắt buộc',
            'staff_code.unique'   => 'Mã cán bộ đã tồn tại',
            'first_name.required' => 'Tên là bắt buộc',
            'last_name.required'  => 'Họ là bắt buộc',
        ]);

        $validated['full_name'] = trim($validated['last_name'] . ' ' . $validated['first_name']);
        $validated['status'] = 'dang_lam';
        $validated['created_by'] = auth()->id();

        // Upload ảnh đại diện
        if ($request->hasFile('photo')) {
            $uploadService = app(FileUploadService::class);
            $attachment = $uploadService->upload($request->file('photo'), 'staff/photos');
            $validated['photo'] = $attachment->stored_path;
        }

        $staff = Staff::create($validated);

        AuditLog::log('create', 'TCHC_HSSV', [
            'description' => "Tạo hồ sơ cán bộ: {$staff->full_name} ({$staff->staff_code})",
            'entity_type' => Staff::class,
            'entity_id'   => $staff->id,
            'new_values'  => $staff->only(['staff_code', 'full_name', 'staff_type']),
        ]);

        return redirect()->route('tchc-hssv.tchc.staff.show', $staff)
            ->with('success', "Tạo hồ sơ cán bộ \"{$staff->full_name}\" thành công!");
    }

    /**
     * Xem chi tiết hồ sơ cán bộ
     */
    public function show(Staff $staff)
    {
        $staff->load([
            'organization', 'position', 'user',
            'contracts' => fn($q) => $q->orderByDesc('start_date'),
            'assignments' => fn($q) => $q->with(['organization', 'position'])->orderByDesc('effective_from'),
            'documents' => fn($q) => $q->orderByDesc('issue_date'),
            'rewardsDisciplines' => fn($q) => $q->orderByDesc('decision_date'),
            'attachments' => fn($q) => $q->orderByDesc('created_at'),
        ]);

        return view('tchc-hssv.to-chuc.staff.show', compact('staff'));
    }

    /**
     * Form sửa hồ sơ cán bộ
     */
    public function edit(Staff $staff)
    {
        $organizations = Organization::active()->orderBy('sort_order')->get();
        $positions = Position::active()->orderBy('sort_order')->get();
        return view('tchc-hssv.to-chuc.staff.edit', compact('staff', 'organizations', 'positions'));
    }

    /**
     * Cập nhật hồ sơ cán bộ
     */
    public function update(Request $request, Staff $staff)
    {
        $validated = $request->validate([
            'first_name'       => 'required|string|max:50',
            'last_name'        => 'required|string|max:50',
            'gender'           => 'nullable|in:male,female,other',
            'birth_date'       => 'nullable|date',
            'birth_place'      => 'nullable|string|max:200',
            'id_number'        => 'nullable|string|max:20',
            'id_issue_date'    => 'nullable|date',
            'id_issue_place'   => 'nullable|string|max:200',
            'phone'            => 'nullable|string|max:20',
            'email'            => 'nullable|email|max:100',
            'address'          => 'nullable|string',
            'permanent_address'=> 'nullable|string',
            'staff_type'       => 'required|in:co_huu,thinh_giang,nhan_vien',
            'education_level'  => 'nullable|string|max:50',
            'academic_rank'    => 'nullable|string|max:50',
            'specialization'   => 'nullable|string|max:200',
            'organization_id'  => 'nullable|exists:organizations,id',
            'position_id'      => 'nullable|exists:positions,id',
            'status'           => 'required|in:dang_lam,nghi_viec,nghi_huu,luu_tru',
            'joined_date'      => 'nullable|date',
            'left_date'        => 'nullable|date',
            'note'             => 'nullable|string',
            'photo'            => 'nullable|image|max:2048',
        ]);

        $oldValues = $staff->only(['full_name', 'staff_type', 'status', 'organization_id', 'position_id']);

        $validated['full_name'] = trim($validated['last_name'] . ' ' . $validated['first_name']);
        $validated['updated_by'] = auth()->id();

        // Upload ảnh mới
        if ($request->hasFile('photo')) {
            $uploadService = app(FileUploadService::class);
            $attachment = $uploadService->upload($request->file('photo'), 'staff/photos');
            $validated['photo'] = $attachment->stored_path;
        }

        $staff->update($validated);

        AuditLog::log('update', 'TCHC_HSSV', [
            'description' => "Cập nhật hồ sơ: {$staff->full_name}",
            'entity_type' => Staff::class,
            'entity_id'   => $staff->id,
            'old_values'  => $oldValues,
            'new_values'  => $staff->only(['full_name', 'staff_type', 'status', 'organization_id', 'position_id']),
        ]);

        return redirect()->route('tchc-hssv.tchc.staff.show', $staff)
            ->with('success', "Cập nhật hồ sơ \"{$staff->full_name}\" thành công!");
    }

    /**
     * Xóa mềm hồ sơ cán bộ
     */
    public function destroy(Staff $staff)
    {
        $name = $staff->full_name;
        $staff->update(['status' => 'luu_tru']);
        $staff->delete();

        AuditLog::log('delete', 'TCHC_HSSV', [
            'description' => "Xóa hồ sơ: {$name}",
            'entity_type' => Staff::class,
            'entity_id'   => $staff->id,
        ]);

        return redirect()->route('tchc-hssv.tchc.staff.index')
            ->with('success', "Đã chuyển hồ sơ \"{$name}\" sang lưu trữ.");
    }
}
