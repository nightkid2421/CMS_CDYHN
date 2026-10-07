@extends('layouts.admin')
@section('title', $student->full_name)
@section('page-title', 'Hồ sơ sinh viên')
@section('breadcrumb')
    <a href="{{ route('dashboard') }}">Dashboard</a><span class="separator">/</span>
    <a href="{{ route('tchc-hssv.hssv.students.index') }}">Sinh viên</a><span class="separator">/</span>
    <span>{{ $student->full_name }}</span>
@endsection
@section('content')
<div class="page-header d-flex justify-between align-center">
    <div>
        <h1 class="page-title">{{ $student->full_name }}</h1>
        <p class="page-subtitle">{{ $student->student_code }} · <span class="status-badge {{ $student->status_color }}">{{ $student->status_label }}</span></p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ $student->google_drive_folder_url ?: route('attachments.drive-folder', ['type' => 'student', 'id' => $student->id]) }}" target="_blank" class="btn btn-outline-success" title="Mở thư mục lưu trữ mềm trên Google Drive">
            <i class="fa-brands fa-google-drive"></i> Thư mục Drive
        </a>
        <a href="{{ route('tchc-hssv.hssv.students.edit', $student) }}" class="btn btn-primary"><i class="fa-solid fa-pen"></i> Sửa</a>
        <a href="{{ route('tchc-hssv.hssv.students.index') }}" class="btn btn-secondary"><i class="fa-solid fa-arrow-left"></i> Quay lại</a>
    </div>
</div>

<div class="d-flex gap-4 flex-wrap">
    <div style="flex:1;min-width:320px;">
        <div class="card" style="padding:24px;margin-bottom:20px;">
            <h3 style="font-size:15px;font-weight:600;margin-bottom:16px;"><i class="fa-solid fa-id-card" style="margin-right:8px;color:var(--primary);"></i> Thông tin cá nhân</h3>
            <table style="width:100%;font-size:14px;">
                <tr><td style="padding:6px 0;color:var(--text-muted);width:140px;">MSSV</td><td style="font-weight:600;font-family:var(--font-mono);">{{ $student->student_code }}</td></tr>
                <tr><td style="padding:6px 0;color:var(--text-muted);">Họ tên</td><td style="font-weight:600;">{{ $student->full_name }}</td></tr>
                <tr><td style="padding:6px 0;color:var(--text-muted);">Giới tính</td><td>{{ $student->gender_label }}</td></tr>
                <tr><td style="padding:6px 0;color:var(--text-muted);">Ngày sinh</td><td>{{ $student->birth_date?->format('d/m/Y') ?? '—' }}</td></tr>
                <tr><td style="padding:6px 0;color:var(--text-muted);">Dân tộc</td><td>{{ $student->ethnicity ?? '—' }}</td></tr>
                <tr><td style="padding:6px 0;color:var(--text-muted);">CCCD</td><td>{{ $student->id_number ?? '—' }}</td></tr>
                <tr><td style="padding:6px 0;color:var(--text-muted);">SĐT SV</td><td>{{ $student->phone ?? '—' }}</td></tr>
                <tr><td style="padding:6px 0;color:var(--text-muted);">Email</td><td>{{ $student->email ?? '—' }}</td></tr>
            </table>
        </div>

        {{-- Hộ khẩu thường trú --}}
        <div class="card" style="padding:24px;margin-bottom:20px;">
            <h3 style="font-size:15px;font-weight:600;margin-bottom:16px;"><i class="fa-solid fa-house" style="margin-right:8px;color:#FF9500;"></i> Hộ khẩu thường trú</h3>
            <table style="width:100%;font-size:14px;">
                <tr><td style="padding:6px 0;color:var(--text-muted);width:140px;">Xóm/Thôn/TDP</td><td>{{ $student->hamlet ?? '—' }}</td></tr>
                <tr><td style="padding:6px 0;color:var(--text-muted);">Xã/Phường</td><td>{{ $student->ward ?? '—' }}</td></tr>
                <tr><td style="padding:6px 0;color:var(--text-muted);">Tỉnh/TP</td><td style="font-weight:600;">{{ $student->province ?? '—' }}</td></tr>
                <tr><td style="padding:6px 0;color:var(--text-muted);">Địa chỉ đầy đủ</td><td>{{ $student->permanent_address ?? '—' }}</td></tr>
            </table>
        </div>

        {{-- Trường THPT & Tuyển sinh --}}
        <div class="card" style="padding:24px;margin-bottom:20px;">
            <h3 style="font-size:15px;font-weight:600;margin-bottom:16px;"><i class="fa-solid fa-school" style="margin-right:8px;color:#5856D6;"></i> Trường THPT & Tuyển sinh</h3>
            <table style="width:100%;font-size:14px;">
                <tr><td style="padding:6px 0;color:var(--text-muted);width:140px;">Trường THPT</td><td style="font-weight:600;">{{ $student->high_school ?? '—' }}</td></tr>
                <tr><td style="padding:6px 0;color:var(--text-muted);">Khu vực TS</td><td><span class="badge bg-primary-subtle text-primary px-2 py-1">{{ $student->admission_area ?? '—' }}</span></td></tr>
                <tr><td style="padding:6px 0;color:var(--text-muted);">Đối tượng ưu tiên</td><td>{{ $student->priority_object ?? 'Không' }}</td></tr>
                <tr><td style="padding:6px 0;color:var(--text-muted);">Khóa / Lớp</td><td style="font-weight:600;color:var(--primary);">
                    {{ $student->batch?->name ?? '—' }} /
                    @if($student->studentClass)
                    <a href="{{ route('tchc-hssv.hssv.classes.show', $student->studentClass) }}" style="color:var(--primary);text-decoration:none;">{{ $student->studentClass->code }}</a>
                    @else — Chưa xếp lớp — @endif
                </td></tr>
                <tr><td style="padding:6px 0;color:var(--text-muted);">Nhập học</td><td>{{ $student->enrollment_date?->format('d/m/Y') ?? '—' }}</td></tr>
            </table>
        </div>

        {{-- Điểm xét tuyển --}}
        @if($student->admission_exam_group || $student->exam_total_score)
        <div class="card" style="padding:24px;margin-bottom:20px;">
            <h3 style="font-size:15px;font-weight:600;margin-bottom:16px;"><i class="fa-solid fa-chart-bar" style="margin-right:8px;color:#34C759;"></i> Điểm xét tuyển</h3>
            <div class="d-flex gap-3 flex-wrap mb-3">
                <div class="card p-3 text-center" style="flex:1;min-width:80px;background:#f0fdf4;">
                    <div style="font-size:11px;color:var(--text-muted);">Khối XT</div>
                    <div style="font-size:18px;font-weight:700;color:var(--primary);">{{ $student->admission_exam_group ?? '—' }}</div>
                </div>
                <div class="card p-3 text-center" style="flex:1;min-width:80px;">
                    <div style="font-size:11px;color:var(--text-muted);">Môn 1</div>
                    <div style="font-size:18px;font-weight:700;">{{ $student->exam_score_1 ?? '—' }}</div>
                </div>
                <div class="card p-3 text-center" style="flex:1;min-width:80px;">
                    <div style="font-size:11px;color:var(--text-muted);">Môn 2</div>
                    <div style="font-size:18px;font-weight:700;">{{ $student->exam_score_2 ?? '—' }}</div>
                </div>
                <div class="card p-3 text-center" style="flex:1;min-width:80px;">
                    <div style="font-size:11px;color:var(--text-muted);">Môn 3</div>
                    <div style="font-size:18px;font-weight:700;">{{ $student->exam_score_3 ?? '—' }}</div>
                </div>
                <div class="card p-3 text-center" style="flex:1;min-width:80px;background:#fef3c7;">
                    <div style="font-size:11px;color:#92400e;">Tổng</div>
                    <div style="font-size:18px;font-weight:700;color:#b45309;">{{ $student->exam_total_score ?? '—' }}</div>
                </div>
            </div>
        </div>
        @endif

        @if($student->note)
        <div class="card" style="padding:16px;margin-bottom:20px;background:#fffbeb;border-color:#fde68a;">
            <strong style="color:#92400e;"><i class="fa-solid fa-note-sticky me-1"></i> Ghi chú:</strong>
            <span>{{ $student->note }}</span>
        </div>
        @endif

        <div style="margin-bottom:12px;">
            <a href="{{ route('tchc-hssv.hssv.classes.transfer-form', $student) }}" class="btn btn-sm btn-warning"><i class="fa-solid fa-right-left"></i> Chuyển lớp/khóa</a>
        </div>

        {{-- Lịch sử chuyển lớp --}}
        @if($student->classHistory && $student->classHistory->isNotEmpty())
        <div class="card" style="padding:24px;margin-bottom:20px;">
            <h3 style="font-size:15px;font-weight:600;margin-bottom:12px;"><i class="fa-solid fa-clock-rotate-left" style="margin-right:8px;color:#5856D6;"></i> Lịch sử chuyển lớp/khóa</h3>
            @foreach($student->classHistory as $h)
            <div style="padding:8px;background:var(--glass-bg-hover,#f8f9fa);border-radius:6px;margin-bottom:4px;font-size:13px;">
                <div class="d-flex justify-between"><span style="font-weight:600;">{{ $h->transfer_type_label }}</span><span style="color:var(--text-muted);">{{ $h->effective_date?->format('d/m/Y') }}</span></div>
                <div>{{ $h->fromClass?->display_name ?? '—' }} → <strong>{{ $h->toClass?->display_name ?? '—' }}</strong></div>
                @if($h->reason)<div style="color:var(--text-muted);margin-top:2px;">{{ $h->reason }}</div>@endif
            </div>
            @endforeach
        </div>
        @endif

        {{-- Người liên hệ --}}
        <div class="card" style="padding:24px;margin-bottom:20px;">
            <h3 style="font-size:15px;font-weight:600;margin-bottom:12px;"><i class="fa-solid fa-address-book" style="margin-right:8px;color:#FF9500;"></i> Người liên hệ</h3>
            @forelse($student->contacts as $c)
            <div style="padding:8px;background:var(--glass-bg-hover,#f8f9fa);border-radius:6px;margin-bottom:4px;">
                <strong>{{ $c->name }}</strong> ({{ $c->relationship }}) {{ $c->is_primary ? '⭐' : '' }}<br>
                <span style="font-size:13px;color:var(--text-muted);">{{ $c->phone ?? '' }} {{ $c->address ?? '' }}</span>
            </div>
            @empty
            <div style="text-align:center;color:var(--text-muted);font-size:13px;">Chưa có</div>
            @endforelse
        </div>

        {{-- Chính sách --}}
        <div class="card" style="padding:24px;margin-bottom:20px;">
            <h3 style="font-size:15px;font-weight:600;margin-bottom:12px;"><i class="fa-solid fa-hand-holding-heart" style="margin-right:8px;color:#34C759;"></i> Đối tượng chính sách</h3>
            @if($student->exemption_rate > 0)
            <div style="font-size:20px;font-weight:700;color:var(--primary);margin-bottom:8px;">Miễn giảm: {{ $student->exemption_rate }}%</div>
            @endif
            @forelse($student->policyObjects as $po)
            <div style="padding:8px;background:var(--glass-bg-hover,#f8f9fa);border-radius:6px;margin-bottom:4px;">
                {{ $po->policy_name }} — {{ $po->exemption_rate ?? 0 }}%
                @if($po->verified) <span style="color:var(--success);">✅ Đã xác minh</span> @else <span style="color:var(--warning);">⏳ Chờ xác minh</span> @endif
            </div>
            @empty
            <div style="text-align:center;color:var(--text-muted);font-size:13px;">Không có</div>
            @endforelse
        </div>
    </div>

    <div style="flex:1;min-width:320px;">
        {{-- Hồ sơ nhập học --}}
        <div class="card" style="padding:24px;margin-bottom:20px;">
            <div class="d-flex justify-between align-center" style="margin-bottom:12px;">
                <h3 style="font-size:15px;font-weight:600;"><i class="fa-solid fa-folder-open" style="margin-right:8px;color:#007AFF;"></i> Hồ sơ nhập học ({{ $student->document_completion }}%)</h3>
                <a href="{{ route('tchc-hssv.hssv.documents.checklist', $student) }}" class="btn btn-sm btn-primary"><i class="fa-solid fa-pen"></i></a>
            </div>
            <div style="height:6px;background:var(--border);border-radius:3px;margin-bottom:12px;"><div style="height:100%;background:var(--success);border-radius:3px;width:{{ $student->document_completion }}%;transition:width 0.3s;"></div></div>
            @forelse($student->documents as $doc)
            <div style="padding:6px 0;font-size:13px;border-bottom:1px solid var(--border);display:flex;justify-content:space-between;">
                <span>{{ $doc->document_name }}</span>
                <span>@if($doc->submitted) <span style="color:var(--success);">✅</span> @else <span style="color:var(--danger);">❌</span> @endif</span>
            </div>
            @empty
            <div style="text-align:center;color:var(--text-muted);font-size:13px;">Chưa thiết lập</div>
            @endforelse
        </div>

        {{-- Quyết định --}}
        <div class="card" style="padding:24px;margin-bottom:20px;">
            <h3 style="font-size:15px;font-weight:600;margin-bottom:12px;"><i class="fa-solid fa-gavel" style="margin-right:8px;color:#FF3B30;"></i> Quyết định hành chính</h3>
            @forelse($student->decisions as $d)
            <div style="padding:10px;background:var(--glass-bg-hover,#f8f9fa);border-radius:6px;margin-bottom:6px;">
                <div class="d-flex justify-between"><span style="font-weight:600;">{{ $d->decision_type_name }}</span><span class="status-badge">{{ $d->status_label }}</span></div>
                <div style="font-size:12px;color:var(--text-muted);">{{ $d->decision_number ?? '—' }} · {{ $d->decision_date?->format('d/m/Y') }}</div>
            </div>
            @empty
            <div style="text-align:center;color:var(--text-muted);font-size:13px;">Không có</div>
            @endforelse
        </div>

        {{-- Điểm rèn luyện --}}
        <div class="card" style="padding:24px;margin-bottom:20px;">
            <h3 style="font-size:15px;font-weight:600;margin-bottom:12px;"><i class="fa-solid fa-star" style="margin-right:8px;color:#FF9500;"></i> Điểm rèn luyện</h3>
            @forelse($student->conductScores as $cs)
            <div style="padding:6px 0;font-size:13px;border-bottom:1px solid var(--border);display:flex;justify-content:space-between;">
                <span>HK{{ $cs->semester_id ?? '—' }}</span>
                <span style="font-weight:600;">{{ $cs->score }} điểm — {{ $cs->grade_label }}</span>
            </div>
            @empty
            <div style="text-align:center;color:var(--text-muted);font-size:13px;">Chưa có</div>
            @endforelse
        </div>

        {{-- Khen thưởng --}}
        <div class="card" style="padding:24px;margin-bottom:20px;">
            <div class="d-flex justify-between align-center" style="margin-bottom:12px;">
                <h3 style="font-size:15px;font-weight:600;color:#059669;"><i class="fa-solid fa-award" style="margin-right:8px;"></i> Khen thưởng / Học bổng ({{ $student->rewards->count() }})</h3>
                <a href="{{ route('tchc-hssv.hssv.rewards.create', ['student_id' => $student->id]) }}" class="btn btn-xs btn-outline-success"><i class="fa-solid fa-plus"></i></a>
            </div>
            @forelse($student->rewards as $rw)
            <div style="padding:10px;background:var(--glass-bg-hover,#f8f9fa);border-radius:6px;margin-bottom:6px;border-left:3px solid #10b981;">
                <div class="d-flex justify-between"><span class="badge {{ $rw->type_badge_color }}">{{ $rw->type_label }}</span><span style="font-weight:700;color:#059669;">{{ $rw->amount ? number_format($rw->amount).' đ' : '' }}</span></div>
                <div style="font-size:13px;margin-top:4px;">{{ $rw->content ?? 'Khen thưởng theo quyết định' }}</div>
                <div style="font-size:12px;color:var(--text-muted);margin-top:2px;">{{ $rw->decision_number ?? '—' }} · {{ $rw->decision_date?->format('d/m/Y') }}</div>
            </div>
            @empty
            <div style="text-align:center;color:var(--text-muted);font-size:13px;">Chưa có khen thưởng</div>
            @endforelse
        </div>

        {{-- Kỷ luật --}}
        <div class="card" style="padding:24px;margin-bottom:20px;">
            <div class="d-flex justify-between align-center" style="margin-bottom:12px;">
                <h3 style="font-size:15px;font-weight:600;color:#dc2626;"><i class="fa-solid fa-gavel" style="margin-right:8px;"></i> Kỷ luật sinh viên ({{ $student->disciplineRecords->count() }})</h3>
                <a href="{{ route('tchc-hssv.hssv.discipline.create', ['student_id' => $student->id]) }}" class="btn btn-xs btn-outline-danger"><i class="fa-solid fa-plus"></i></a>
            </div>
            @forelse($student->disciplineRecords as $dr)
            <div style="padding:10px;background:var(--glass-bg-hover,#f8f9fa);border-radius:6px;margin-bottom:6px;border-left:3px solid #ef4444;">
                <div class="d-flex justify-between"><span class="badge {{ $dr->type_badge_color }}">{{ $dr->type_label }}</span><span class="status-badge {{ $dr->status === 'hieu_luc' ? 'status-danger' : 'status-disabled' }}">{{ $dr->status_label }}</span></div>
                <div style="font-size:13px;margin-top:4px;">{{ $dr->reason }}</div>
                <div style="font-size:12px;color:var(--text-muted);margin-top:2px;">{{ $dr->decision_number ?? '—' }} · {{ $dr->decision_date?->format('d/m/Y') }}</div>
            </div>
            @empty
            <div style="text-align:center;color:var(--text-muted);font-size:13px;">Không có kỷ luật</div>
            @endforelse
        </div>

        {{-- Yêu cầu --}}
        <div class="card" style="padding:24px;margin-bottom:20px;">
            <h3 style="font-size:15px;font-weight:600;margin-bottom:12px;"><i class="fa-solid fa-file-pen" style="margin-right:8px;color:#5856D6;"></i> Đơn / Yêu cầu</h3>
            @forelse($student->requests as $r)
            <div style="padding:10px;background:var(--glass-bg-hover,#f8f9fa);border-radius:6px;margin-bottom:6px;">
                <div class="d-flex justify-between"><span style="font-weight:600;">{{ $r->subject }}</span><span class="status-badge">{{ $r->status_label }}</span></div>
                <div style="font-size:12px;color:var(--text-muted);">{{ $r->request_type }} · {{ $r->created_at->format('d/m/Y') }}</div>
            </div>
            @empty
            <div style="text-align:center;color:var(--text-muted);font-size:13px;">Không có</div>
            @endforelse
        </div>
    </div>
</div>

{{-- ============================================================ --}}
{{-- HỒ SƠ SCAN / BẢN MỀM ĐÍNH KÈM (GOOGLE DRIVE) --}}
{{-- ============================================================ --}}
<div class="card" style="padding:24px;margin-top:20px;">
    <div class="d-flex justify-between align-center" style="margin-bottom:16px;">
        <h3 style="font-size:15px;font-weight:600;color:var(--text-primary);">
            <i class="fa-solid fa-folder-open" style="margin-right:8px;color:#007AFF;"></i>
            Hồ sơ scan & Bản mềm lưu trữ
            <span style="font-size:12px;color:var(--text-muted);font-weight:400;margin-left:8px;">
                ({{ $student->attachments->count() }} file)
            </span>
        </h3>
        <div class="d-flex gap-2">
            <a href="{{ $student->google_drive_folder_url ?: route('attachments.drive-folder', ['type' => 'student', 'id' => $student->id]) }}" target="_blank" class="btn btn-outline-success btn-sm" title="Mở thư mục cá nhân trên Google Drive">
                <i class="fa-brands fa-google-drive"></i> Mở Drive cá nhân
            </a>
            <button type="button" class="btn btn-primary btn-sm" onclick="document.getElementById('uploadStudentModal').style.display='flex'">
                <i class="fa-solid fa-cloud-upload"></i> Upload bản scan
            </button>
        </div>
    </div>

    {{-- Upload Modal --}}
    <div id="uploadStudentModal" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,0.5);z-index:9999;align-items:center;justify-content:center;">
        <div class="card" style="padding:24px;max-width:500px;width:90%;position:relative;">
            <button type="button" onclick="document.getElementById('uploadStudentModal').style.display='none'" style="position:absolute;top:12px;right:16px;background:none;border:none;font-size:20px;cursor:pointer;color:var(--text-muted);">✕</button>
            <h3 style="font-size:15px;font-weight:600;margin-bottom:12px;">
                <i class="fa-solid fa-upload" style="color:var(--primary);margin-right:8px;"></i> Upload hồ sơ scan sinh viên
            </h3>
            <div style="font-size:12px;color:#059669;background:#ecfdf5;border:1px solid #a7f3d0;padding:8px 12px;border-radius:6px;margin-bottom:14px;">
                <i class="fa-brands fa-google-drive me-1"></i> File scan sẽ được lưu trữ tự động vào thư mục riêng của sinh viên trên Google Drive.
            </div>
            <form method="POST" action="{{ route('attachments.upload') }}" enctype="multipart/form-data" id="uploadStudentForm">
                @csrf
                <input type="hidden" name="attachable_type" value="App\Models\Student">
                <input type="hidden" name="attachable_id" value="{{ $student->id }}">
                <input type="hidden" name="directory" value="documents/students/{{ $student->id }}">

                <div class="form-group" style="margin-bottom:14px;">
                    <label class="form-label" style="display:block;margin-bottom:6px;font-weight:600;font-size:13px;">Loại giấy tờ scan <span class="required" style="color:red;">*</span></label>
                    <select name="category" class="form-select" required style="width:100%;padding:8px;border-radius:6px;border:1px solid var(--border);">
                        <option value="">— Chọn loại giấy tờ —</option>
                        <option value="hoc_ba">📖 Học bạ THPT</option>
                        <option value="giay_khai_sinh">👶 Giấy khai sinh</option>
                        <option value="bang_tot_nghiep_thpt">🎓 Bằng TN THPT / Giấy CNTN tạm thời</option>
                        <option value="giay_bao_trung_tuyen">📩 Giấy báo trúng tuyển</option>
                        <option value="cccd_scan">🪪 CCCD / CMND scan</option>
                        <option value="phieu_dkxt">📝 Phiếu đăng ký xét tuyển</option>
                        <option value="giay_to_chinh_sach">🏛️ Giấy tờ diện chính sách / Miễn giảm</option>
                        <option value="anh_the">🖼️ Ảnh thẻ (3x4 / 4x6)</option>
                        <option value="giay_to_khac">📄 Giấy tờ khác</option>
                    </select>
                </div>
                <div class="form-group" style="margin-bottom:14px;">
                    <label class="form-label" style="display:block;margin-bottom:6px;font-weight:600;font-size:13px;">Chọn file scan (PDF, ảnh, Word) <span class="required" style="color:red;">*</span></label>
                    <input type="file" name="file" class="form-input" required accept=".pdf,.jpg,.jpeg,.png,.doc,.docx" style="width:100%;padding:8px;border-radius:6px;border:1px solid var(--border);">
                    <small style="color:var(--text-muted);font-size:11px;">Chấp nhận file PDF, JPG, PNG, DOC, DOCX. Tối đa 20MB</small>
                </div>
                <div class="form-group" style="margin-bottom:18px;">
                    <label class="form-label" style="display:block;margin-bottom:6px;font-weight:600;font-size:13px;">Ghi chú / Mô tả</label>
                    <input type="text" name="description" class="form-input" placeholder="VD: Bản sao công chứng, Học bạ THPT gốc..." style="width:100%;padding:8px;border-radius:6px;border:1px solid var(--border);">
                </div>
                <button type="submit" class="btn btn-primary" style="width:100%;"><i class="fa-solid fa-cloud-upload me-1"></i> Tải lên Google Drive</button>
            </form>
        </div>
    </div>

    {{-- File Categories --}}
    @php
        $stdCategories = [
            'hoc_ba' => ['label' => '📖 Học bạ THPT', 'color' => '#007AFF'],
            'giay_khai_sinh' => ['label' => '👶 Giấy khai sinh', 'color' => '#FF9500'],
            'bang_tot_nghiep_thpt' => ['label' => '🎓 Bằng TN THPT / Giấy CNTN', 'color' => '#5856D6'],
            'giay_bao_trung_tuyen' => ['label' => '📩 Giấy báo trúng tuyển', 'color' => '#34C759'],
            'cccd_scan' => ['label' => '🪪 CCCD scan', 'color' => '#0284c7'],
            'phieu_dkxt' => ['label' => '📝 Phiếu ĐKXT', 'color' => '#8E8E93'],
            'giay_to_chinh_sach' => ['label' => '🏛️ Giấy tờ chính sách', 'color' => '#b45309'],
            'anh_the' => ['label' => '🖼️ Ảnh thẻ', 'color' => '#10b981'],
            'giay_to_khac' => ['label' => '📄 Giấy tờ khác', 'color' => '#64748b'],
        ];
        $groupedStdFiles = $student->attachments->groupBy('category');
    @endphp

    @if($student->attachments->isEmpty())
    <div style="text-align:center;padding:40px;color:var(--text-muted);">
        <div style="font-size:48px;margin-bottom:12px;">📂</div>
        <p>Chưa có file scan bản mềm nào. Bấm <strong>Upload bản scan</strong> để lưu trữ vào Google Drive của sinh viên.</p>
    </div>
    @else
    <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(300px,1fr));gap:16px;">
        @foreach($stdCategories as $catKey => $catInfo)
            @if(isset($groupedStdFiles[$catKey]) && $groupedStdFiles[$catKey]->count() > 0)
            <div style="border:1px solid var(--border);border-radius:10px;overflow:hidden;">
                <div style="padding:10px 14px;background:var(--glass-bg);border-bottom:1px solid var(--border);font-weight:600;font-size:13px;">
                    {{ $catInfo['label'] }} <span style="color:var(--text-muted);font-weight:400;">({{ $groupedStdFiles[$catKey]->count() }})</span>
                </div>
                @foreach($groupedStdFiles[$catKey] as $file)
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
