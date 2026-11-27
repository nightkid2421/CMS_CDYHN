@extends('layouts.admin')
@section('title', $student->full_name . ' (' . $student->student_code . ')')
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
        <p class="page-subtitle">
            <span style="font-family:var(--font-mono);font-weight:700;color:var(--primary);margin-right:8px;">{{ $student->student_code }}</span>
            · <span class="status-badge {{ $student->status_color }}">{{ $student->status_label }}</span>
            @if($student->batch) · Khóa: <strong>{{ $student->batch->code }}</strong> @endif
            @if($student->studentClass) · Lớp: <strong>{{ $student->studentClass->name }}</strong> @endif
        </p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ $student->google_drive_folder_url ?: route('attachments.drive-folder', ['type' => 'student', 'id' => $student->id]) }}" target="_blank" class="btn btn-outline-success" title="Mở thư mục lưu trữ mềm trên Google Drive">
            <i class="fa-brands fa-google-drive"></i> Thư mục Drive
        </a>
        <a href="{{ route('tchc-hssv.hssv.students.edit', $student) }}" class="btn btn-primary"><i class="fa-solid fa-pen"></i> Sửa hồ sơ</a>
        <a href="{{ route('tchc-hssv.hssv.students.index') }}" class="btn btn-secondary"><i class="fa-solid fa-arrow-left"></i> Quay lại</a>
    </div>
</div>

<div class="d-flex gap-4 flex-wrap">
    {{-- CỘT TRÁI: THÔNG TIN HỌC SINH, HỘ KHẨU, ĐIỂM THI, PHỤ HUYNH --}}
    <div style="flex:1.2;min-width:340px;">
        {{-- Card 1: Thông tin cá nhân --}}
        <div class="card" style="padding:24px;margin-bottom:20px;">
            <h3 style="font-size:15px;font-weight:600;margin-bottom:16px;color:var(--primary);">
                <i class="fa-solid fa-id-card me-2"></i> 1. Thông tin cá nhân & Định danh
            </h3>
            <table style="width:100%;font-size:14px;">
                <tr><td style="padding:6px 0;color:var(--text-muted);width:140px;">Mã HS / MSSV</td><td style="font-weight:700;font-family:var(--font-mono);color:var(--primary);">{{ $student->student_code }}</td></tr>
                <tr><td style="padding:6px 0;color:var(--text-muted);">Họ và tên</td><td style="font-weight:700;">{{ $student->full_name }}</td></tr>
                <tr><td style="padding:6px 0;color:var(--text-muted);">Giới tính</td><td>{{ $student->gender_label }}</td></tr>
                <tr>
                    <td style="padding:6px 0;color:var(--text-muted);">Số CCCD</td>
                    <td>
                        @if($student->id_number)
                            <strong style="font-family:var(--font-mono);color:var(--primary);font-size:15px;"><i class="fa-solid fa-id-card me-1"></i>{{ $student->id_number }}</strong>
                        @else
                            <span class="text-muted" style="font-style:italic;">Chưa có số định danh 12 số</span>
                        @endif
                        @if($student->doc_id_card == '1')
                            <span class="badge" style="background:#E8F5E9;color:#2E7D32;font-size:11px;margin-left:8px;vertical-align:middle;">
                                <i class="fa-solid fa-check me-1"></i>Đã thu bản sao CCCD
                            </span>
                        @endif
                    </td>
                </tr>
                <tr><td style="padding:6px 0;color:var(--text-muted);">Số điện thoại</td><td>
                    @if($student->phone)
                        <a href="tel:{{ $student->phone }}" style="text-decoration:none;font-weight:600;color:var(--primary);"><i class="fa-solid fa-phone me-1"></i>{{ $student->phone }}</a>
                    @else — @endif
                </td></tr>
                <tr><td style="padding:6px 0;color:var(--text-muted);">Email</td><td>{{ $student->email ?? '—' }}</td></tr>
                <tr><td style="padding:6px 0;color:var(--text-muted);">Khóa học</td><td style="font-weight:600;">{{ $student->batch?->name ?? '— Chưa gán —' }}</td></tr>
                <tr><td style="padding:6px 0;color:var(--text-muted);">Lớp biên chế</td><td style="font-weight:600;color:var(--primary);">
                    @if($student->studentClass)
                    <a href="{{ route('tchc-hssv.hssv.classes.show', $student->studentClass) }}" style="color:var(--primary);text-decoration:none;">{{ $student->studentClass->display_name }}</a>
                    @else — Chưa xếp lớp — @endif
                </td></tr>
            </table>
            <div style="margin-top:12px;">
                <a href="{{ route('tchc-hssv.hssv.classes.transfer-form', $student) }}" class="btn btn-sm btn-warning"><i class="fa-solid fa-right-left"></i> Chuyển lớp/khóa</a>
            </div>
        </div>

        {{-- Card 2: Hộ khẩu thường trú 3 cấp --}}
        <div class="card" style="padding:24px;margin-bottom:20px;">
            <h3 style="font-size:15px;font-weight:600;margin-bottom:16px;color:#5856D6;">
                <i class="fa-solid fa-map-location-dot me-2"></i> 2. Hộ khẩu thường trú (3 cấp)
            </h3>
            <table style="width:100%;font-size:14px;">
                <tr><td style="padding:6px 0;color:var(--text-muted);width:140px;">Xóm / Thôn / TDP</td><td style="font-weight:600;">{{ $student->hamlet ?: '—' }}</td></tr>
                <tr><td style="padding:6px 0;color:var(--text-muted);">Xã / Phường</td><td style="font-weight:600;">{{ $student->ward ?: '—' }}</td></tr>
                <tr><td style="padding:6px 0;color:var(--text-muted);">Tỉnh / Thành phố</td><td style="font-weight:600;">{{ $student->province ?: '—' }}</td></tr>
                <tr><td style="padding:6px 0;color:var(--text-muted);">Hộ khẩu gộp</td><td>{{ $student->permanent_address ?: '—' }}</td></tr>
                @if($student->address)
                <tr><td style="padding:6px 0;color:var(--text-muted);">Nơi ở hiện nay</td><td>{{ $student->address }}</td></tr>
                @endif
            </table>
        </div>

        {{-- Card 3: Học vấn THPT & Điểm xét tuyển --}}
        <div class="card" style="padding:24px;margin-bottom:20px;">
            <h3 style="font-size:15px;font-weight:600;margin-bottom:16px;color:#007AFF;">
                <i class="fa-solid fa-graduation-cap me-2"></i> 3. Học vấn THPT & Kết quả xét tuyển
            </h3>
            <table style="width:100%;font-size:14px;">
                <tr><td style="padding:6px 0;color:var(--text-muted);width:140px;">Trường THPT</td><td style="font-weight:600;">{{ $student->high_school ?: '—' }}</td></tr>
                <tr><td style="padding:6px 0;color:var(--text-muted);">Khu vực ưu tiên</td><td>
                    @if($student->admission_area)
                        <span class="badge" style="background:#E8F5E9;color:#2E7D32;font-weight:600;font-size:12px;">{{ $student->admission_area }}</span>
                    @else — @endif
                </td></tr>
                <tr><td style="padding:6px 0;color:var(--text-muted);">Đối tượng ưu tiên</td><td>
                    @if($student->priority_object)
                        <span class="badge" style="background:#FFF3E0;color:#E65100;font-weight:600;font-size:12px;">{{ $student->priority_object }}</span>
                    @else — @endif
                </td></tr>
                <tr><td style="padding:6px 0;color:var(--text-muted);">Khối xét tuyển</td><td style="font-weight:700;color:var(--primary);">{{ $student->admission_exam_group ?: '—' }}</td></tr>
                <tr><td style="padding:6px 0;color:var(--text-muted);">Điểm 3 môn</td><td>
                    @if($student->exam_score_1 !== null || $student->exam_score_2 !== null || $student->exam_score_3 !== null)
                        Môn 1: <strong>{{ $student->exam_score_1 ?? '-' }}</strong> &nbsp;|&nbsp;
                        Môn 2: <strong>{{ $student->exam_score_2 ?? '-' }}</strong> &nbsp;|&nbsp;
                        Môn 3: <strong>{{ $student->exam_score_3 ?? '-' }}</strong>
                    @else — @endif
                </td></tr>
                <tr><td style="padding:6px 0;color:var(--text-muted);">Tổng điểm XT</td><td>
                    @if($student->exam_total_score !== null)
                        <span style="font-size:18px;font-weight:800;color:#007AFF;">{{ $student->exam_total_score }}</span> điểm
                    @else — @endif
                </td></tr>
            </table>
        </div>

        {{-- Card 4: Thông tin Phụ huynh / Gia đình --}}
        <div class="card" style="padding:24px;margin-bottom:20px;">
            <h3 style="font-size:15px;font-weight:600;margin-bottom:16px;color:#FF9500;">
                <i class="fa-solid fa-people-roof me-2"></i> 4. Thông tin Phụ huynh / Người liên hệ
            </h3>
            <div class="row g-3">
                <div class="col-6">
                    <div style="padding:12px;background:var(--glass-bg-hover,#f8f9fa);border-radius:8px;border:1px solid var(--border);">
                        <div style="font-size:12px;color:var(--text-muted);font-weight:600;margin-bottom:4px;"><i class="fa-solid fa-user-tie text-primary me-1"></i> BỐ</div>
                        <div style="font-weight:700;font-size:14px;">{{ $student->father_name ?: 'Chưa cập nhật' }}</div>
                        @if($student->father_phone)
                        <div style="font-size:13px;margin-top:4px;">
                            <a href="tel:{{ $student->father_phone }}" style="color:var(--primary);text-decoration:none;">
                                <i class="fa-solid fa-phone me-1"></i>{{ $student->father_phone }}
                            </a>
                        </div>
                        @endif
                    </div>
                </div>
                <div class="col-6">
                    <div style="padding:12px;background:var(--glass-bg-hover,#f8f9fa);border-radius:8px;border:1px solid var(--border);">
                        <div style="font-size:12px;color:var(--text-muted);font-weight:600;margin-bottom:4px;"><i class="fa-solid fa-person-dress text-danger me-1"></i> MẸ</div>
                        <div style="font-weight:700;font-size:14px;">{{ $student->mother_name ?: 'Chưa cập nhật' }}</div>
                        @if($student->mother_phone)
                        <div style="font-size:13px;margin-top:4px;">
                            <a href="tel:{{ $student->mother_phone }}" style="color:var(--primary);text-decoration:none;">
                                <i class="fa-solid fa-phone me-1"></i>{{ $student->mother_phone }}
                            </a>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- CỘT PHẢI: HỒ SƠ GIẤY TỜ NHẬP HỌC, QUYẾT ĐỊNH, KHEN THƯỞNG, CHÍNH SÁCH --}}
    <div style="flex:1;min-width:320px;">
        {{-- Card 5: Hồ sơ giấy tờ nhập học --}}
        <div class="card" style="padding:24px;margin-bottom:20px;">
            <div class="d-flex justify-between align-center" style="margin-bottom:12px;">
                <h3 style="font-size:15px;font-weight:600;color:#34C759;">
                    <i class="fa-solid fa-folder-check me-2"></i> Hồ sơ nhập học (Chuẩn K26)
                </h3>
                <a href="{{ route('tchc-hssv.hssv.documents.checklist', $student) }}" class="btn btn-sm btn-outline-primary" title="Cập nhật checklist chi tiết">
                    <i class="fa-solid fa-pen"></i> Checklist
                </a>
            </div>

            <div style="display:grid;gap:8px;">
                <div style="padding:8px 12px;background:var(--glass-bg-hover,#f8f9fa);border-radius:6px;display:flex;justify-content:space-between;align-items:center;">
                    <span style="font-size:13px;">1. Giấy báo nhập học</span>
                    <span>
                        @if($student->doc_admission_notice && $student->doc_admission_notice != '0')
                            <span class="badge" style="background:#E8F5E9;color:#2E7D32;">✅ Đã nộp ({{ $student->doc_admission_notice }})</span>
                        @else
                            <span class="badge" style="background:#FFEBEE;color:#C62828;">❌ Chưa nộp</span>
                        @endif
                    </span>
                </div>

                <div style="padding:8px 12px;background:var(--glass-bg-hover,#f8f9fa);border-radius:6px;display:flex;justify-content:space-between;align-items:center;">
                    <span style="font-size:13px;">2. Sơ yếu lý lịch</span>
                    <span>
                        @if($student->doc_curriculum_vitae && $student->doc_curriculum_vitae != '0')
                            <span class="badge" style="background:#E8F5E9;color:#2E7D32;">✅ Đã nộp ({{ $student->doc_curriculum_vitae }})</span>
                        @else
                            <span class="badge" style="background:#FFEBEE;color:#C62828;">❌ Chưa nộp</span>
                        @endif
                    </span>
                </div>

                <div style="padding:8px 12px;background:var(--glass-bg-hover,#f8f9fa);border-radius:6px;display:flex;justify-content:space-between;align-items:center;">
                    <span style="font-size:13px;">3. Phiếu đăng ký dự thi (ĐKDT)</span>
                    <span>
                        @if($student->doc_exam_registration && $student->doc_exam_registration != '0')
                            <span class="badge" style="background:#E8F5E9;color:#2E7D32;">✅ Đã nộp ({{ $student->doc_exam_registration }})</span>
                        @else
                            <span class="badge" style="background:#FFEBEE;color:#C62828;">❌ Chưa nộp</span>
                        @endif
                    </span>
                </div>

                <div style="padding:8px 12px;background:var(--glass-bg-hover,#f8f9fa);border-radius:6px;display:flex;justify-content:space-between;align-items:center;">
                    <span style="font-size:13px;">4. Bản sao CCCD</span>
                    <span>
                        @if($student->doc_id_card && $student->doc_id_card != '0')
                            <span class="badge" style="background:#E8F5E9;color:#2E7D32;">✅ Đã nộp ({{ $student->doc_id_card }})</span>
                        @else
                            <span class="badge" style="background:#FFEBEE;color:#C62828;">❌ Chưa nộp</span>
                        @endif
                    </span>
                </div>

                <div style="padding:8px 12px;background:var(--glass-bg-hover,#f8f9fa);border-radius:6px;display:flex;justify-content:space-between;align-items:center;">
                    <span style="font-size:13px;">5. Bằng TN THPT (CNTN)</span>
                    <span>
                        @if($student->doc_high_school_diploma && $student->doc_high_school_diploma != '0')
                            <span class="badge" style="background:#E8F5E9;color:#2E7D32;">✅ Đã nộp ({{ $student->doc_high_school_diploma }})</span>
                        @else
                            <span class="badge" style="background:#FFEBEE;color:#C62828;">❌ Chưa nộp</span>
                        @endif
                    </span>
                </div>

                <div style="padding:8px 12px;background:var(--glass-bg-hover,#f8f9fa);border-radius:6px;display:flex;justify-content:space-between;align-items:center;">
                    <span style="font-size:13px;">6. Học bạ THPT</span>
                    <span>
                        @if($student->doc_high_school_transcript && $student->doc_high_school_transcript != '0')
                            <span class="badge" style="background:#E8F5E9;color:#2E7D32;">✅ Đã nộp</span>
                        @else
                            <span class="badge" style="background:#FFEBEE;color:#C62828;">❌ Chưa nộp</span>
                        @endif
                    </span>
                </div>
            </div>
        </div>

        {{-- Card: Lịch sử chuyển lớp --}}
        @if($student->classHistory && $student->classHistory->isNotEmpty())
        <div class="card" style="padding:24px;margin-bottom:20px;">
            <h3 style="font-size:15px;font-weight:600;margin-bottom:12px;color:#5856D6;">
                <i class="fa-solid fa-clock-rotate-left me-2"></i> Lịch sử chuyển lớp/khóa
            </h3>
            @foreach($student->classHistory as $h)
            <div style="padding:8px;background:var(--glass-bg-hover,#f8f9fa);border-radius:6px;margin-bottom:4px;font-size:13px;">
                <div class="d-flex justify-between"><span style="font-weight:600;">{{ $h->transfer_type_label }}</span><span style="color:var(--text-muted);">{{ $h->effective_date?->format('d/m/Y') }}</span></div>
                <div>{{ $h->fromClass?->display_name ?? '—' }} → <strong>{{ $h->toClass?->display_name ?? '—' }}</strong></div>
            </div>
            @endforeach
        </div>
        @endif

        {{-- Card: Quyết định hành chính --}}
        <div class="card" style="padding:24px;margin-bottom:20px;">
            <h3 style="font-size:15px;font-weight:600;margin-bottom:12px;color:#FF3B30;">
                <i class="fa-solid fa-gavel me-2"></i> Quyết định hành chính
            </h3>
            @forelse($student->decisions as $d)
            <div style="padding:10px;background:var(--glass-bg-hover,#f8f9fa);border-radius:6px;margin-bottom:6px;">
                <div class="d-flex justify-between"><span style="font-weight:600;">{{ $d->decision_type_name }}</span><span class="status-badge">{{ $d->status_label }}</span></div>
                <div style="font-size:12px;color:var(--text-muted);">{{ $d->decision_number ?? '—' }} · {{ $d->decision_date?->format('d/m/Y') }}</div>
            </div>
            @empty
            <div style="text-align:center;color:var(--text-muted);font-size:13px;">Không có quyết định kỷ luật nào</div>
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
