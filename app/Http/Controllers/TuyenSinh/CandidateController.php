<?php

namespace App\Http\Controllers\TuyenSinh;

use App\Http\Controllers\Controller;
use App\Models\AdmissionCandidate;
use App\Models\AdmissionDocument;
use App\Models\AdmissionInteraction;
use App\Models\AdmissionScore;
use App\Models\Notification;
use App\Models\User;
use Illuminate\Http\Request;

class CandidateController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();
        $isManager = $user->isSuperAdmin() || $user->hasRole('admin_tuyen_sinh') || $user->username === 'tuyensinh.tp';

        $query = AdmissionCandidate::forUser()->with(['assignedUser', 'score']);

        // Bộ lọc
        if ($request->filled('crm_status')) {
            $query->where('crm_status', $request->input('crm_status'));
        }

        if ($request->filled('major_name')) {
            $query->where('major_name', $request->input('major_name'));
        }

        if ($request->filled('channel_source')) {
            $query->where('channel_source', $request->input('channel_source'));
        }

        if ($request->filled('fee_status')) {
            if ($request->input('fee_status') === 'paid') {
                $query->where('application_fee_paid', true);
            } elseif ($request->input('fee_status') === 'unpaid') {
                $query->where('application_fee_paid', false);
            }
        }

        if ($isManager && $request->filled('assigned_user_id')) {
            if ($request->input('assigned_user_id') === 'unassigned') {
                $query->whereNull('assigned_user_id');
            } else {
                $query->where('assigned_user_id', $request->input('assigned_user_id'));
            }
        }

        if ($request->filled('search')) {
            $search = trim($request->input('search'));
            $query->where(function ($q) use ($search) {
                $q->where('full_name', 'LIKE', "%{$search}%")
                  ->orWhere('phone', 'LIKE', "%{$search}%")
                  ->orWhere('email', 'LIKE', "%{$search}%")
                  ->orWhere('candidate_code', 'LIKE', "%{$search}%")
                  ->orWhere('id_number', 'LIKE', "%{$search}%")
                  ->orWhere('high_school', 'LIKE', "%{$search}%");
            });
        }

        $candidates = $query->orderBy('id', 'asc')->paginate(20)->withQueryString();

        // 20 Tư vấn viên (TV01 -> TV20)
        $consultants = User::where('status', 'active')
            ->where(function ($q) {
                $q->where('username', 'LIKE', 'tv%');
            })
            ->where('username', '!=', 'tuyensinh.tp')
            ->orderBy('id')
            ->get();

        foreach ($consultants as $c) {
            $c->total_leads = AdmissionCandidate::where('assigned_user_id', $c->id)->count();
            $c->uncontacted_leads = AdmissionCandidate::where('assigned_user_id', $c->id)->where('crm_status', AdmissionCandidate::STATUS_MOI_TIEP_NHAN)->count();
            $c->profile_leads = AdmissionCandidate::where('assigned_user_id', $c->id)->whereIn('crm_status', [AdmissionCandidate::STATUS_DA_NOP_HO_SO, AdmissionCandidate::STATUS_DA_TRUNG_TUYEN])->count();
        }

        // Số lead chưa phân bổ
        $unassignedCount = AdmissionCandidate::whereNull('assigned_user_id')->count();

        // Cấu hình Google Sheet
        $sheetSetting = \App\Models\AdmissionSheetSetting::firstOrCreate(
            ['id' => 1],
            [
                'sheet_name' => 'File Google Sheet Tổng hợp Tuyển sinh 2026 - CDYHN',
                'sheet_url' => 'https://docs.google.com/spreadsheets/d/1BxiMVs0XRA5nFMdKvBdBZjgmUUqptlbs74OgvE2upms/edit#gid=0',
                'sheet_gid' => '0',
                'status' => 'active',
            ]
        );

        // 4 Thẻ KPI thống kê nhanh trên đầu trang (Chỉ tính trong danh sách được phân công của User)
        $baseScope = AdmissionCandidate::forUser();
        $stats = [
            'total' => (clone $baseScope)->count(),
            'new' => (clone $baseScope)->where('crm_status', AdmissionCandidate::STATUS_MOI_TIEP_NHAN)->count(),
            'contacted' => (clone $baseScope)->whereIn('crm_status', [AdmissionCandidate::STATUS_DANG_TU_VAN, AdmissionCandidate::STATUS_HEN_NOP_HO_SO])->count(),
            'submitted' => (clone $baseScope)->whereIn('crm_status', [AdmissionCandidate::STATUS_DA_NOP_HO_SO, AdmissionCandidate::STATUS_DA_TRUNG_TUYEN])->count(),
        ];

        // Danh sách 5 ngành đào tạo chính quy chuẩn của Nhà trường
        $majors = \App\Models\AdmissionFee::getAllMajors();

        return view('tuyen-sinh.candidates.index', compact('candidates', 'consultants', 'majors', 'isManager', 'unassignedCount', 'sheetSetting', 'stats'));
    }

    public function show($id)
    {
        $candidate = AdmissionCandidate::forUser()->with([
            'assignedUser',
            'interactions.user',
            'score',
            'documents',
            'notice',
            'fee',
        ])->findOrFail($id);

        $consultants = User::where('status', 'active')
            ->where(function ($q) {
                $q->where('username', 'LIKE', 'tv%');
            })
            ->where('username', '!=', 'tuyensinh.tp')
            ->orderBy('id')
            ->get();

        return view('tuyen-sinh.candidates.show', compact('candidate', 'consultants'));
    }

    public function create()
    {
        $consultants = User::where('status', 'active')
            ->where(function ($q) {
                $q->where('username', 'LIKE', 'tv%');
            })
            ->where('username', '!=', 'tuyensinh.tp')
            ->orderBy('id')
            ->get();

        $majors = ['Dược', 'Điều dưỡng', 'Hộ sinh', 'Kỹ thuật Xét nghiệm y học', 'Kỹ thuật Phục hồi chức năng'];

        return view('tuyen-sinh.candidates.create', compact('consultants', 'majors'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'full_name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'major_name' => 'required|string',
        ]);

        $phone = AdmissionCandidate::normalizePhone($request->input('phone'));
        $existing = AdmissionCandidate::where('phone', $phone)->first();
        if ($existing) {
            return back()->withInput()->with('error', "Số điện thoại {$phone} đã tồn tại trong hệ thống (Mã hồ sơ: {$existing->candidate_code} - Thí sinh: {$existing->full_name})!");
        }

        $user = auth()->user();
        $isConsultant = !$user->isSuperAdmin() && !$user->hasRole('admin_tuyen_sinh') && $user->username !== 'tuyensinh.tp';

        $candidate = new AdmissionCandidate();
        $candidate->candidate_code = AdmissionCandidate::generateCandidateCode();
        $candidate->assigned_user_id = $isConsultant ? $user->id : ($request->input('assigned_user_id') ?: null);
        if ($candidate->assigned_user_id) {
            $candidate->assigned_at = now();
            $candidate->assigned_by = $user->id;
        }
        $candidate->full_name = AdmissionCandidate::normalizeName($request->input('full_name'));
        $candidate->gender = $request->input('gender', 'Nam');
        $candidate->birth_date = $request->input('birth_date');
        $candidate->id_number = $request->input('id_number');
        $candidate->phone = $phone;
        $candidate->email = $request->input('email');
        $candidate->province = $request->input('province');
        $candidate->district = $request->input('district');
        $candidate->address = $request->input('address');
        $candidate->permanent_address = $request->input('permanent_address');
        $candidate->high_school = $request->input('high_school');
        $candidate->graduation_year = $request->input('graduation_year', date('Y'));
        $candidate->major_name = $request->input('major_name');
        $candidate->campus_name = $request->input('campus_name', 'Cơ sở Hà Nội');
        $candidate->training_system = $request->input('training_system', 'Cao đẳng chính quy');
        $candidate->admission_type = $request->input('admission_type', 'xet_hoc_ba');
        $candidate->crm_status = $request->input('crm_status', AdmissionCandidate::STATUS_MOI_TIEP_NHAN);
        $candidate->channel_source = $request->input('channel_source', 'Nhập tay');
        $candidate->notes = $request->input('notes');
        $candidate->created_by = $user->id;
        $candidate->save();

        // Tạo checklist hồ sơ
        $defaultDocs = AdmissionDocument::getDefaultDocumentTypes();
        foreach ($defaultDocs as $docCode => $docName) {
            AdmissionDocument::create([
                'candidate_id' => $candidate->id,
                'document_code' => $docCode,
                'document_name' => $docName,
                'submitted' => false,
            ]);
        }

        // Tạo bản ghi điểm
        AdmissionScore::create([
            'candidate_id' => $candidate->id,
            'combination_code' => 'B00',
            'subject_1_name' => 'Toán',
            'subject_1_score' => 0,
            'subject_2_name' => 'Hóa',
            'subject_2_score' => 0,
            'subject_3_name' => 'Sinh',
            'subject_3_score' => 0,
            'cutoff_score' => 15.0,
            'evaluation_result' => 'cho_xet',
        ]);

        return redirect()->route('tuyen-sinh.candidates.show', $candidate->id)->with('success', 'Đã thêm mới Lead thí sinh thành công!');
    }

    public function edit($id)
    {
        $candidate = AdmissionCandidate::forUser()->findOrFail($id);
        $consultants = User::where('status', 'active')
            ->where(function ($q) {
                $q->where('username', 'LIKE', 'tv%');
            })
            ->where('username', '!=', 'tuyensinh.tp')
            ->orderBy('id')
            ->get();

        $majors = ['Dược', 'Điều dưỡng', 'Hộ sinh', 'Kỹ thuật Xét nghiệm y học', 'Kỹ thuật Phục hồi chức năng'];

        return view('tuyen-sinh.candidates.edit', compact('candidate', 'consultants', 'majors'));
    }

    public function update(Request $request, $id)
    {
        $candidate = AdmissionCandidate::forUser()->findOrFail($id);

        $request->validate([
            'full_name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'major_name' => 'required|string',
        ]);

        $phone = AdmissionCandidate::normalizePhone($request->input('phone'));
        $existing = AdmissionCandidate::where('phone', $phone)->where('id', '!=', $candidate->id)->first();
        if ($existing) {
            return back()->withInput()->with('error', "Số điện thoại {$phone} đã thuộc về hồ sơ khác (Mã: {$existing->candidate_code})!");
        }

        $candidate->full_name = AdmissionCandidate::normalizeName($request->input('full_name'));
        $candidate->gender = $request->input('gender', $candidate->gender);
        $candidate->birth_date = $request->input('birth_date');
        $candidate->id_number = $request->input('id_number');
        $candidate->phone = $phone;
        $candidate->email = $request->input('email');
        $candidate->province = $request->input('province');
        $candidate->district = $request->input('district');
        $candidate->address = $request->input('address');
        $candidate->permanent_address = $request->input('permanent_address');
        $candidate->high_school = $request->input('high_school');
        $candidate->graduation_year = $request->input('graduation_year');
        $candidate->major_name = $request->input('major_name');
        $candidate->campus_name = $request->input('campus_name');
        $candidate->training_system = $request->input('training_system');
        $candidate->admission_type = $request->input('admission_type');
        $candidate->crm_status = $request->input('crm_status');
        $candidate->channel_source = $request->input('channel_source');
        $candidate->notes = $request->input('notes');

        // Phân công lại (nếu có quyền)
        if ($request->filled('assigned_user_id') && $request->input('assigned_user_id') != $candidate->assigned_user_id) {
            $candidate->assigned_user_id = $request->input('assigned_user_id');
            $candidate->assigned_at = now();
            $candidate->assigned_by = auth()->id();
        }

        $candidate->save();

        return redirect()->route('tuyen-sinh.candidates.show', $candidate->id)->with('success', 'Đã cập nhật thông tin thí sinh thành công!');
    }

    /**
     * Ghi nhận tương tác Telesale (Cuộc gọi, Zalo, Ghi chú, Đặt lịch gọi lại)
     */
    public function addInteraction(Request $request, $id)
    {
        $candidate = AdmissionCandidate::forUser()->findOrFail($id);

        $request->validate([
            'content' => 'required|string',
            'interaction_type' => 'required|string',
        ]);

        $interaction = AdmissionInteraction::create([
            'candidate_id' => $candidate->id,
            'user_id' => auth()->id(),
            'interaction_type' => $request->input('interaction_type', 'call'),
            'call_status' => $request->input('call_status'),
            'content' => $request->input('content'),
            'next_followup_at' => $request->input('next_followup_at'),
        ]);

        // Cập nhật trạng thái CRM của Candidate nếu có thay đổi
        if ($request->filled('crm_status')) {
            $candidate->crm_status = $request->input('crm_status');
        }

        if ($request->input('interaction_type') === 'call') {
            $candidate->call_attempts_count += 1;
        }

        if ($request->filled('next_followup_at')) {
            $candidate->next_followup_at = $request->input('next_followup_at');
        }

        $candidate->save();

        return redirect()->route('tuyen-sinh.candidates.show', $candidate->id)->with('success', 'Đã lưu nhật ký tương tác thành công!');
    }

    /**
     * Chuyển Lead cho TVV khác
     */
    public function reassign(Request $request, $id)
    {
        $candidate = AdmissionCandidate::findOrFail($id);
        $targetUserId = $request->input('assigned_user_id');
        $targetUser = User::findOrFail($targetUserId);

        $candidate->update([
            'assigned_user_id' => $targetUser->id,
            'assigned_at' => now(),
            'assigned_by' => auth()->id(),
        ]);

        AdmissionInteraction::create([
            'candidate_id' => $candidate->id,
            'user_id' => auth()->id(),
            'interaction_type' => 'note',
            'content' => "Chuyển giao Lead cho TVV {$targetUser->full_name} ({$targetUser->username}) phụ trách.",
        ]);

        $notif = Notification::create([
            'title' => '🎯 Bạn nhận được 1 Lead chuyển giao: ' . $candidate->full_name,
            'body' => "Lead {$candidate->full_name} ({$candidate->phone}) vừa được điều phối cho bạn chăm sóc.",
            'type' => 'info',
            'link' => route('tuyen-sinh.candidates.show', $candidate->id),
            'module_source' => 'TUYEN_SINH',
            'module_target' => 'TUYEN_SINH',
            'event_type' => 'lead_reassigned',
        ]);
        $notif->recipients()->create(['user_id' => $targetUser->id]);

        return redirect()->route('tuyen-sinh.candidates.show', $candidate->id)->with('success', "Đã chuyển giao Lead cho TVV {$targetUser->full_name} thành công!");
    }

    /**
     * Xác nhận nộp hồ sơ cho 1 thí sinh và chuyển sang Hồ sơ tuyển sinh
     */
    public function markSubmitted($id)
    {
        $candidate = AdmissionCandidate::forUser()->findOrFail($id);

        $candidate->crm_status = AdmissionCandidate::STATUS_DA_NOP_HO_SO;
        if (empty($candidate->candidate_code)) {
            $candidate->candidate_code = AdmissionCandidate::generateCandidateCode();
        }
        $candidate->save();

        AdmissionInteraction::create([
            'candidate_id' => $candidate->id,
            'user_id' => auth()->id(),
            'interaction_type' => 'document_submitted',
            'call_status' => 'da_nop_ho_so',
            'content' => 'Đã tiếp nhận và xác nhận nộp hồ sơ tuyển sinh. Chuyển hồ sơ sang Tầng 2 (Hồ sơ tuyển sinh).',
        ]);

        return redirect()->route('tuyen-sinh.profiles.show', $candidate->id)
            ->with('success', "Đã xác nhận nộp hồ sơ thành công cho thí sinh {$candidate->full_name} ({$candidate->candidate_code}) và chuyển sang Hồ sơ tuyển sinh!");
    }

    /**
     * Xác nhận nộp hồ sơ hàng loạt và chuyển sang Hồ sơ tuyển sinh
     */
    public function batchMarkSubmitted(Request $request)
    {
        $ids = $request->input('candidate_ids', []);
        if (empty($ids) || !is_array($ids)) {
            return back()->with('error', 'Vui lòng tích chọn ít nhất 1 thí sinh để xác nhận nộp hồ sơ!');
        }

        $candidates = AdmissionCandidate::forUser()->whereIn('id', $ids)->get();
        $count = 0;

        foreach ($candidates as $candidate) {
            $candidate->crm_status = AdmissionCandidate::STATUS_DA_NOP_HO_SO;
            if (empty($candidate->candidate_code)) {
                $candidate->candidate_code = AdmissionCandidate::generateCandidateCode();
            }
            $candidate->save();

            AdmissionInteraction::create([
                'candidate_id' => $candidate->id,
                'user_id' => auth()->id(),
                'interaction_type' => 'document_submitted',
                'call_status' => 'da_nop_ho_so',
                'content' => 'Đã xác nhận nộp hồ sơ xét tuyển hàng loạt và chuyển sang Tầng 2.',
            ]);

            $count++;
        }

        return redirect()->route('tuyen-sinh.profiles.index')
            ->with('success', "Đã xác nhận nộp hồ sơ thành công cho {$count} thí sinh đã chọn và chuyển sang danh sách Hồ sơ tuyển sinh!");
    }

    public function destroy($id)
    {
        $candidate = AdmissionCandidate::forUser()->findOrFail($id);
        $candidate->delete();

        return redirect()->route('tuyen-sinh.candidates.index')->with('success', 'Đã xóa Lead thí sinh thành công!');
    }

    /**
     * Thu lệ phí xét tuyển 30.000đ (Dành cho Tư vấn viên & Trưởng phòng)
     */
    public function collectApplicationFee(Request $request, $id)
    {
        $candidate = AdmissionCandidate::forUser()->findOrFail($id);

        $method = $request->input('payment_method', 'tien_mat'); // tien_mat | chuyen_khoan
        $amount = floatval($request->input('amount', 30000));
        $note = $request->input('note', 'Thu lệ phí xét tuyển học bạ 30.000đ');

        $receiptNo = $candidate->application_fee_receipt_no ?: AdmissionCandidate::generateAppFeeReceiptNumber();

        $candidate->application_fee_paid = true;
        $candidate->application_fee_amount = $amount;
        $candidate->application_fee_paid_at = now();
        $candidate->application_fee_method = $method;
        $candidate->application_fee_receipt_no = $receiptNo;
        $candidate->application_fee_collector_id = auth()->id();
        $candidate->application_fee_note = $note;
        $candidate->save();

        $methodLabel = $method === 'chuyen_khoan' ? 'Chuyển khoản' : 'Tiền mặt';
        AdmissionInteraction::create([
            'candidate_id' => $candidate->id,
            'user_id' => auth()->id(),
            'interaction_type' => 'fee_collected',
            'call_status' => 'da_thu_lpxt',
            'content' => "Đã thu Lệ phí xét tuyển 30.000đ ({$methodLabel}) - Số BL: {$receiptNo}.",
        ]);

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => "Đã thu lệ phí xét tuyển 30.000đ cho thí sinh {$candidate->full_name} thành công!",
                'receipt_no' => $receiptNo,
                'receipt_url' => route('tuyen-sinh.candidates.app-fee-receipt', $candidate->id),
            ]);
        }

        return back()->with('success', "Đã thu lệ phí xét tuyển 30.000đ ({$receiptNo}) cho thí sinh {$candidate->full_name} thành công!");
    }

    /**
     * Thu lệ phí xét tuyển 30.000đ hàng loạt
     */
    public function batchCollectApplicationFee(Request $request)
    {
        $ids = $request->input('candidate_ids', []);
        if (empty($ids) || !is_array($ids)) {
            return back()->with('error', 'Vui lòng chọn ít nhất 1 thí sinh để thu lệ phí xét tuyển!');
        }

        $method = $request->input('payment_method', 'tien_mat');
        $candidates = AdmissionCandidate::forUser()->whereIn('id', $ids)->get();
        $count = 0;

        foreach ($candidates as $candidate) {
            $receiptNo = $candidate->application_fee_receipt_no ?: AdmissionCandidate::generateAppFeeReceiptNumber();
            $candidate->application_fee_paid = true;
            $candidate->application_fee_amount = 30000;
            $candidate->application_fee_paid_at = now();
            $candidate->application_fee_method = $method;
            $candidate->application_fee_receipt_no = $receiptNo;
            $candidate->application_fee_collector_id = auth()->id();
            $candidate->save();

            $count++;
        }

        return back()->with('success', "Đã thu Lệ phí xét tuyển 30.000đ cho {$count} thí sinh thành công!");
    }

    /**
     * Mẫu in Biên lai thu Lệ phí xét tuyển 30.000đ
     */
    public function applicationFeeReceipt($id)
    {
        $candidate = AdmissionCandidate::forUser()->with(['applicationFeeCollector', 'assignedUser'])->findOrFail($id);
        return view('tuyen-sinh.candidates.app-fee-receipt', compact('candidate'));
    }
}
