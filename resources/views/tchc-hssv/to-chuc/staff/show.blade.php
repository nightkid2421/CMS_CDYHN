@extends('layouts.admin')
@section('title', $staff->full_name)
@section('page-title', 'Hồ sơ cán bộ')

@section('breadcrumb')
    <a href="{{ route('dashboard') }}">Dashboard</a>
    <span class="separator">/</span>
    <a href="{{ route('tchc-hssv.tchc.staff.index') }}">Hồ sơ cán bộ</a>
    <span class="separator">/</span>
    <span>{{ $staff->full_name }}</span>
@endsection

@section('content')
<div class="page-header d-flex justify-between align-center">
    <div>
        <h1 class="page-title">{{ $staff->full_name }}</h1>
        <p class="page-subtitle">{{ $staff->staff_code }} · {{ $staff->staff_type_label }} · {{ $staff->organization?->name ?? '—' }}</p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ $staff->google_drive_folder_url ?: route('attachments.drive-folder', ['type' => 'staff', 'id' => $staff->id]) }}" target="_blank" class="btn btn-outline-success" title="Mở thư mục lưu trữ mềm trên Google Drive">
            <i class="fa-brands fa-google-drive"></i> Thư mục Drive
        </a>
        <a href="{{ route('tchc-hssv.tchc.staff.edit', $staff) }}" class="btn btn-primary">
            <i class="fa-solid fa-pen"></i> Sửa hồ sơ
        </a>
        <a href="{{ route('tchc-hssv.tchc.staff.index') }}" class="btn btn-secondary">
            <i class="fa-solid fa-arrow-left"></i> Quay lại
        </a>
    </div>
</div>

<div class="d-flex gap-4 flex-wrap">
    {{-- LEFT COLUMN: Profile Info --}}
    <div style="flex:1;min-width:320px;">
        {{-- Personal Info Card --}}
        <div class="card" style="padding:24px;margin-bottom:20px;">
            <h3 style="font-size:15px;font-weight:600;margin-bottom:16px;color:var(--text-primary);">
                <i class="fa-solid fa-id-card" style="margin-right:8px;color:var(--primary);"></i>
                Thông tin cá nhân
            </h3>
            <table style="width:100%;font-size:14px;">
                <tr><td style="padding:6px 0;color:var(--text-muted);width:140px;">Mã cán bộ</td><td style="font-weight:600;font-family:var(--font-mono);">{{ $staff->staff_code }}</td></tr>
                <tr><td style="padding:6px 0;color:var(--text-muted);">Họ tên</td><td style="font-weight:600;">{{ $staff->full_name }}</td></tr>
                <tr><td style="padding:6px 0;color:var(--text-muted);">Giới tính</td><td>{{ $staff->gender_label }}</td></tr>
                <tr><td style="padding:6px 0;color:var(--text-muted);">Ngày sinh</td><td>{{ $staff->birth_date?->format('d/m/Y') ?? '—' }}</td></tr>
                <tr><td style="padding:6px 0;color:var(--text-muted);">Nơi sinh</td><td>{{ $staff->birth_place ?? '—' }}</td></tr>
                <tr><td style="padding:6px 0;color:var(--text-muted);">CCCD/CMND</td><td>{{ $staff->id_number ?? '—' }}</td></tr>
                <tr><td style="padding:6px 0;color:var(--text-muted);">SĐT</td><td>{{ $staff->phone ?? '—' }}</td></tr>
                <tr><td style="padding:6px 0;color:var(--text-muted);">Email</td><td>{{ $staff->email ?? '—' }}</td></tr>
                <tr><td style="padding:6px 0;color:var(--text-muted);">Địa chỉ</td><td>{{ $staff->address ?? '—' }}</td></tr>
                <tr><td style="padding:6px 0;color:var(--text-muted);">Hộ khẩu</td><td>{{ $staff->permanent_address ?? '—' }}</td></tr>
            </table>
        </div>

        {{-- Position & Qualification --}}
        <div class="card" style="padding:24px;margin-bottom:20px;">
            <h3 style="font-size:15px;font-weight:600;margin-bottom:16px;color:var(--text-primary);">
                <i class="fa-solid fa-graduation-cap" style="margin-right:8px;color:var(--primary);"></i>
                Vị trí & Trình độ
            </h3>
            <table style="width:100%;font-size:14px;">
                <tr><td style="padding:6px 0;color:var(--text-muted);width:140px;">Loại nhân sự</td><td><span class="status-badge status-active">{{ $staff->staff_type_label }}</span></td></tr>
                <tr><td style="padding:6px 0;color:var(--text-muted);">Đơn vị</td><td style="font-weight:600;">{{ $staff->organization?->name ?? '—' }}</td></tr>
                <tr><td style="padding:6px 0;color:var(--text-muted);">Chức vụ</td><td>{{ $staff->position?->name ?? '—' }}</td></tr>
                <tr><td style="padding:6px 0;color:var(--text-muted);">Trình độ</td><td>{{ $staff->education_level ?? '—' }}</td></tr>
                <tr><td style="padding:6px 0;color:var(--text-muted);">Học hàm</td><td>{{ $staff->academic_rank ?? '—' }}</td></tr>
                <tr><td style="padding:6px 0;color:var(--text-muted);">Chuyên ngành</td><td>{{ $staff->specialization ?? '—' }}</td></tr>
                <tr><td style="padding:6px 0;color:var(--text-muted);">Ngày vào trường</td><td>{{ $staff->joined_date?->format('d/m/Y') ?? '—' }}</td></tr>
                <tr><td style="padding:6px 0;color:var(--text-muted);">Trạng thái</td>
                    <td>
                        @if($staff->status === 'dang_lam') <span class="status-badge status-active">● Đang làm</span>
                        @elseif($staff->status === 'nghi_viec') <span class="status-badge status-danger">● Nghỉ việc</span>
                        @else <span class="status-badge status-disabled">● {{ $staff->status_label }}</span>
                        @endif
                    </td>
                </tr>
            </table>
        </div>
    </div>

    {{-- RIGHT COLUMN: Contracts, Assignments, Documents, Rewards --}}
    <div style="flex:1;min-width:320px;">
        {{-- Contracts --}}
        <div class="card" style="padding:24px;margin-bottom:20px;">
            <div class="d-flex justify-between align-center" style="margin-bottom:12px;">
                <h3 style="font-size:15px;font-weight:600;color:var(--text-primary);">
                    <i class="fa-solid fa-file-contract" style="margin-right:8px;color:#FF9500;"></i>
                    Hợp đồng lao động
                </h3>
                <a href="{{ route('tchc-hssv.tchc.contracts.create', ['staff_id' => $staff->id]) }}" class="btn btn-sm btn-primary">
                    <i class="fa-solid fa-plus"></i> Thêm
                </a>
            </div>
            @forelse($staff->contracts as $contract)
            <div style="padding:10px;background:var(--glass-bg-hover,#f8f9fa);border-radius:8px;margin-bottom:8px;">
                <div class="d-flex justify-between">
                    <span style="font-weight:600;">{{ $contract->type_label }}</span>
                    @if($contract->status === 'active')
                        <span class="status-badge status-active">{{ $contract->status_label }}</span>
                    @else
                        <span class="status-badge status-disabled">{{ $contract->status_label }}</span>
                    @endif
                </div>
                <div style="font-size:12px;color:var(--text-muted);margin-top:4px;">
                    {{ $contract->contract_number ?? '—' }} ·
                    {{ $contract->start_date->format('d/m/Y') }}
                    {{ $contract->end_date ? '→ ' . $contract->end_date->format('d/m/Y') : '→ Không thời hạn' }}
                    @if($contract->isExpiringSoon())
                        <span style="color:var(--danger);font-weight:600;"> ⚠ Sắp hết hạn!</span>
                    @endif
                </div>
            </div>
            @empty
            <div style="text-align:center;color:var(--text-muted);font-size:13px;padding:16px;">Chưa có hợp đồng</div>
            @endforelse
        </div>

        {{-- Career History --}}
        <div class="card" style="padding:24px;margin-bottom:20px;">
            <div class="d-flex justify-between align-center" style="margin-bottom:12px;">
                <h3 style="font-size:15px;font-weight:600;color:var(--text-primary);">
                    <i class="fa-solid fa-route" style="margin-right:8px;color:#5856D6;"></i>
                    Quá trình công tác
                </h3>
                <a href="{{ route('tchc-hssv.tchc.assignments.create', ['staff_id' => $staff->id]) }}" class="btn btn-sm btn-primary">
                    <i class="fa-solid fa-plus"></i> Thêm
                </a>
            </div>
            @forelse($staff->assignments as $assignment)
            <div style="padding:10px;background:var(--glass-bg-hover,#f8f9fa);border-radius:8px;margin-bottom:8px;">
                <div style="font-weight:600;">{{ $assignment->type_label }}</div>
                <div style="font-size:13px;color:var(--text-secondary);">
                    {{ $assignment->organization?->name ?? '—' }} · {{ $assignment->position?->name ?? '—' }}
                </div>
                <div style="font-size:12px;color:var(--text-muted);margin-top:2px;">
                    {{ $assignment->effective_from?->format('d/m/Y') ?? '—' }}
                    {{ $assignment->effective_to ? '→ ' . $assignment->effective_to->format('d/m/Y') : '→ Nay' }}
                    @if($assignment->decision_number) · QĐ: {{ $assignment->decision_number }} @endif
                </div>
            </div>
            @empty
            <div style="text-align:center;color:var(--text-muted);font-size:13px;padding:16px;">Chưa có lịch sử</div>
            @endforelse
        </div>

        {{-- Documents/Certificates --}}
        <div class="card" style="padding:24px;margin-bottom:20px;">
            <div class="d-flex justify-between align-center" style="margin-bottom:12px;">
                <h3 style="font-size:15px;font-weight:600;color:var(--text-primary);">
                    <i class="fa-solid fa-certificate" style="margin-right:8px;color:#34C759;"></i>
                    Bằng cấp / Chứng chỉ
                </h3>
                <a href="{{ route('tchc-hssv.tchc.documents.create', ['staff_id' => $staff->id]) }}" class="btn btn-sm btn-primary">
                    <i class="fa-solid fa-plus"></i> Thêm
                </a>
            </div>
            @forelse($staff->documents as $doc)
            <div style="padding:10px;background:var(--glass-bg-hover,#f8f9fa);border-radius:8px;margin-bottom:8px;">
                <div class="d-flex justify-between">
                    <span style="font-weight:600;">{{ $doc->name }}</span>
                    <span class="status-badge {{ $doc->isExpired() ? 'status-danger' : 'status-active' }}">
                        {{ $doc->type_label }}
                    </span>
                </div>
                <div style="font-size:12px;color:var(--text-muted);margin-top:4px;">
                    {{ $doc->issuer ?? '—' }} · {{ $doc->issue_date?->format('d/m/Y') ?? '—' }}
                    @if($doc->expiry_date) · HH: {{ $doc->expiry_date->format('d/m/Y') }} @endif
                    @if($doc->isExpiringSoon()) <span style="color:var(--danger);">⚠ Sắp hết hạn!</span> @endif
                    @if($doc->isExpired()) <span style="color:var(--danger);font-weight:600;">❌ Đã hết hạn</span> @endif
                </div>
            </div>
            @empty
            <div style="text-align:center;color:var(--text-muted);font-size:13px;padding:16px;">Chưa có bằng cấp/chứng chỉ</div>
            @endforelse
        </div>

        {{-- Rewards/Disciplines --}}
        <div class="card" style="padding:24px;margin-bottom:20px;">
            <h3 style="font-size:15px;font-weight:600;margin-bottom:12px;color:var(--text-primary);">
                <i class="fa-solid fa-award" style="margin-right:8px;color:#FF3B30;"></i>
                Khen thưởng / Kỷ luật
            </h3>
            @forelse($staff->rewardsDisciplines as $rd)
            <div style="padding:10px;background:var(--glass-bg-hover,#f8f9fa);border-radius:8px;margin-bottom:8px;">
                <div class="d-flex justify-between">
                    <span style="font-weight:600;">{{ $rd->type_label }}</span>
                    <span style="font-size:12px;color:var(--text-muted);">
                        {{ $rd->decision_date?->format('d/m/Y') }}
                    </span>
                </div>
                <div style="font-size:13px;color:var(--text-secondary);margin-top:4px;">{{ $rd->content }}</div>
            </div>
            @empty
            <div style="text-align:center;color:var(--text-muted);font-size:13px;padding:16px;">Chưa có</div>
            @endforelse
        </div>
    </div>
</div>

{{-- ============================================================ --}}
{{-- HỒ SƠ ĐÍNH KÈM — Full width --}}
{{-- ============================================================ --}}
<div class="card" style="padding:24px;margin-top:20px;">
    <div class="d-flex justify-between align-center" style="margin-bottom:16px;">
        <h3 style="font-size:15px;font-weight:600;color:var(--text-primary);">
            <i class="fa-solid fa-folder-open" style="margin-right:8px;color:#007AFF;"></i>
            Hồ sơ đính kèm
            <span style="font-size:12px;color:var(--text-muted);font-weight:400;margin-left:8px;">
                ({{ $staff->attachments->count() }} file)
            </span>
        </h3>
        <div class="d-flex gap-2">
            <a href="{{ $staff->google_drive_folder_url ?: route('attachments.drive-folder', ['type' => 'staff', 'id' => $staff->id]) }}" target="_blank" class="btn btn-outline-success btn-sm" title="Mở thư mục cá nhân trên Google Drive">
                <i class="fa-brands fa-google-drive"></i> Mở Drive cá nhân
            </a>
            <button type="button" class="btn btn-primary btn-sm" onclick="document.getElementById('uploadModal').style.display='flex'">
                <i class="fa-solid fa-cloud-upload"></i> Upload file
            </button>
        </div>
    </div>

    {{-- Upload Modal --}}
    <div id="uploadModal" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,0.5);z-index:9999;align-items:center;justify-content:center;">
        <div class="card" style="padding:24px;max-width:500px;width:90%;position:relative;">
            <button type="button" onclick="document.getElementById('uploadModal').style.display='none'" style="position:absolute;top:12px;right:16px;background:none;border:none;font-size:20px;cursor:pointer;color:var(--text-muted);">✕</button>
            <h3 style="font-size:15px;font-weight:600;margin-bottom:12px;">
                <i class="fa-solid fa-upload" style="color:var(--primary);margin-right:8px;"></i> Upload hồ sơ cán bộ
            </h3>
            <div style="font-size:12px;color:#059669;background:#ecfdf5;border:1px solid #a7f3d0;padding:8px 12px;border-radius:6px;margin-bottom:14px;">
                <i class="fa-brands fa-google-drive me-1"></i> File sẽ được lưu trữ tự động vào thư mục Google Drive của cán bộ.
            </div>
            <form method="POST" action="{{ route('attachments.upload') }}" enctype="multipart/form-data" id="uploadForm">
                @csrf
                <input type="hidden" name="attachable_type" value="App\Models\Staff">
                <input type="hidden" name="attachable_id" value="{{ $staff->id }}">
                <input type="hidden" name="directory" value="documents/staff/{{ $staff->id }}">

                <div class="form-group">
                    <label class="form-label">Phân loại <span class="required">*</span></label>
                    <select name="category" class="form-select" required>
                        <option value="">— Chọn loại giấy tờ —</option>
                        <optgroup label="📋 Hồ sơ cá nhân">
                            <option value="hop_dong">Hợp đồng lao động</option>
                            <option value="qd_tuyen_dung">Quyết định tuyển dụng</option>
                            <option value="so_yeu_ly_lich">Sơ yếu lý lịch</option>
                            <option value="cccd">Căn cước công dân</option>
                            <option value="cam_ket">Cam kết</option>
                        </optgroup>
                        <optgroup label="🎓 Bằng cấp">
                            <option value="bang_trung_cap">Bằng TN Trung cấp</option>
                            <option value="bang_cao_dang">Bằng TN Cao đẳng</option>
                            <option value="bang_dai_hoc">Bằng TN Đại học</option>
                            <option value="bang_thac_si">Bằng TN Thạc sĩ</option>
                            <option value="bang_tien_si">Bằng TN Tiến sĩ</option>
                        </optgroup>
                        <optgroup label="📜 Chứng chỉ">
                            <option value="cc_su_pham">CC Nghiệp vụ sư phạm</option>
                            <option value="cc_tin_hoc">CC Tin học</option>
                            <option value="cc_ngoai_ngu">CC Ngoại ngữ</option>
                            <option value="cc_hanh_nghe">CC Hành nghề</option>
                            <option value="cc_ky_nang">CC Kỹ năng nghề</option>
                        </optgroup>
                        <optgroup label="📄 Khác">
                            <option value="giay_to_khac">Giấy tờ khác</option>
                        </optgroup>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Chọn file (PDF, ảnh, Word, Excel) <span class="required">*</span></label>
                    <input type="file" name="file" class="form-input" required accept=".pdf,.jpg,.jpeg,.png,.doc,.docx,.xls,.xlsx" style="padding:8px;">
                    <small style="color:var(--text-muted);">Tối đa 10MB</small>
                </div>
                <div class="form-group">
                    <label class="form-label">Mô tả</label>
                    <input type="text" name="description" class="form-input" placeholder="VD: Bằng Thạc sĩ, CCHN Điều dưỡng...">
                </div>
                <button type="submit" class="btn btn-primary"><i class="fa-solid fa-cloud-upload"></i> Upload</button>
            </form>
        </div>
    </div>

    {{-- File Categories --}}
    @php
        $categories = [
            'hop_dong' => ['label' => '📋 Hợp đồng lao động', 'color' => '#FF9500'],
            'qd_tuyen_dung' => ['label' => '📋 QĐ Tuyển dụng', 'color' => '#FF9500'],
            'so_yeu_ly_lich' => ['label' => '📄 Sơ yếu lý lịch', 'color' => '#8E8E93'],
            'cccd' => ['label' => '🪪 CCCD', 'color' => '#007AFF'],
            'cam_ket' => ['label' => '📝 Cam kết', 'color' => '#8E8E93'],
            'bang_trung_cap' => ['label' => '🎓 Bằng Trung cấp', 'color' => '#5856D6'],
            'bang_cao_dang' => ['label' => '🎓 Bằng Cao đẳng', 'color' => '#5856D6'],
            'bang_dai_hoc' => ['label' => '🎓 Bằng Đại học', 'color' => '#5856D6'],
            'bang_thac_si' => ['label' => '🎓 Bằng Thạc sĩ', 'color' => '#AF52DE'],
            'bang_tien_si' => ['label' => '🎓 Bằng Tiến sĩ', 'color' => '#AF52DE'],
            'cc_su_pham' => ['label' => '📜 CC Sư phạm', 'color' => '#34C759'],
            'cc_tin_hoc' => ['label' => '📜 CC Tin học', 'color' => '#34C759'],
            'cc_ngoai_ngu' => ['label' => '📜 CC Ngoại ngữ', 'color' => '#34C759'],
            'cc_hanh_nghe' => ['label' => '📜 CC Hành nghề', 'color' => '#34C759'],
            'cc_ky_nang' => ['label' => '📜 CC Kỹ năng nghề', 'color' => '#34C759'],
            'giay_to_khac' => ['label' => '📄 Giấy tờ khác', 'color' => '#8E8E93'],
        ];
        $groupedFiles = $staff->attachments->groupBy('category');
    @endphp

    @if($staff->attachments->isEmpty())
    <div style="text-align:center;padding:40px;color:var(--text-muted);">
        <div style="font-size:48px;margin-bottom:12px;">📂</div>
        <p>Chưa có file nào. Bấm <strong>Upload file</strong> để thêm.</p>
    </div>
    @else
    <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(300px,1fr));gap:16px;">
        @foreach($categories as $catKey => $catInfo)
            @if(isset($groupedFiles[$catKey]) && $groupedFiles[$catKey]->count() > 0)
            <div style="border:1px solid var(--border);border-radius:10px;overflow:hidden;">
                <div style="padding:10px 14px;background:var(--glass-bg);border-bottom:1px solid var(--border);font-weight:600;font-size:13px;">
                    {{ $catInfo['label'] }} <span style="color:var(--text-muted);font-weight:400;">({{ $groupedFiles[$catKey]->count() }})</span>
                </div>
                @foreach($groupedFiles[$catKey] as $file)
                <div style="padding:10px 14px;border-bottom:1px solid var(--border);display:flex;align-items:center;gap:10px;" class="file-row">
                    <i class="fa-solid {{ $file->icon }}" style="font-size:20px;color:{{ $catInfo['color'] }};min-width:24px;text-align:center;"></i>
                    <div style="flex:1;min-width:0;">
                        <div style="font-size:13px;font-weight:600;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;" title="{{ $file->original_name }}">
                            {{ $file->original_name }}
                            @if($file->isGoogleDrive())
                                <span style="font-size:10px;font-weight:600;color:#059669;background:#ecfdf5;padding:1px 6px;border-radius:4px;margin-left:4px;" title="Lưu trên Google Drive">
                                    <i class="fa-brands fa-google-drive"></i> Drive
                                </span>
                            @endif
                        </div>
                        <div style="font-size:11px;color:var(--text-muted);">
                            {{ $file->human_size }} · {{ $file->created_at->format('d/m/Y') }}
                            @if($file->description) · {{ $file->description }} @endif
                        </div>
                    </div>
                    <div class="d-flex gap-1">
                        @if($file->drive_view_url)
                        <a href="{{ $file->drive_view_url }}" target="_blank" class="btn btn-sm btn-info" title="Xem trực tuyến trên Google Drive" style="padding:4px 8px;font-size:11px;">
                            <i class="fa-solid fa-eye"></i>
                        </a>
                        @elseif($file->isPdf())
                        <a href="{{ route('attachments.download', $file) }}" target="_blank" class="btn btn-sm btn-info" title="Xem PDF" style="padding:4px 8px;font-size:11px;">
                            <i class="fa-solid fa-eye"></i>
                        </a>
                        @endif
                        <a href="{{ route('attachments.download', $file) }}" class="btn btn-sm btn-secondary" title="Tải về" style="padding:4px 8px;font-size:11px;">
                            <i class="fa-solid fa-download"></i>
                        </a>
                        <form method="POST" action="{{ route('attachments.destroy', $file) }}" onsubmit="return confirm('Xóa file {{ $file->original_name }}?')" style="display:inline;">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-danger" title="Xóa" style="padding:4px 8px;font-size:11px;">
                                <i class="fa-solid fa-trash"></i>
                            </button>
                        </form>
                    </div>
                </div>
                @endforeach
            </div>
            @endif
        @endforeach
    </div>
    @endif
</div>
@endsection
