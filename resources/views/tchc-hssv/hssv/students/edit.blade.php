@extends('layouts.admin')
@section('title', 'Cập nhật hồ sơ: ' . $student->full_name)
@section('page-title', 'Chỉnh sửa hồ sơ sinh viên')

@section('breadcrumb')
    <a href="{{ route('dashboard') }}">Dashboard</a><span class="separator">/</span>
    <a href="{{ route('tchc-hssv.hssv.students.index') }}">Sinh viên</a><span class="separator">/</span>
    <a href="{{ route('tchc-hssv.hssv.students.show', $student) }}">{{ $student->student_code }}</a><span class="separator">/</span>
    <span>Chỉnh sửa</span>
@endsection

@section('content')
<div class="page-header d-flex justify-between align-center">
    <div>
        <h1 class="page-title">Cập nhật hồ sơ: {{ $student->full_name }}</h1>
        <p class="page-subtitle">Mã HS: <strong>{{ $student->student_code }}</strong> · Phòng Công tác HSSV</p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('tchc-hssv.hssv.students.show', $student) }}" class="btn btn-info btn-sm">
            <i class="fa-solid fa-eye"></i> Xem hồ sơ
        </a>
        <a href="{{ route('tchc-hssv.hssv.students.index') }}" class="btn btn-secondary btn-sm">
            <i class="fa-solid fa-arrow-left"></i> Danh sách
        </a>
    </div>
</div>

<form method="POST" action="{{ route('tchc-hssv.hssv.students.update', $student) }}" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    {{-- Section 1: Thông tin định danh & cá nhân --}}
    <div class="card" style="padding:24px;margin-bottom:20px;">
        <h3 style="font-size:16px;font-weight:600;margin-bottom:16px;color:var(--primary);">
            <i class="fa-solid fa-id-card me-2"></i> 1. Thông tin cá nhân & định danh
        </h3>
        <div class="row g-3">
            <div class="col-md-3">
                <label class="form-label font-weight-bold">Mã HS / MSSV <span class="text-danger">*</span></label>
                <input type="text" name="student_code" class="form-input @error('student_code') is-invalid @enderror" value="{{ old('student_code', $student->student_code) }}" required>
                @error('student_code')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-4">
                <label class="form-label font-weight-bold">Họ và đệm <span class="text-danger">*</span></label>
                <input type="text" name="last_name" class="form-input @error('last_name') is-invalid @enderror" value="{{ old('last_name', $student->last_name) }}" required>
                @error('last_name')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-3">
                <label class="form-label font-weight-bold">Tên <span class="text-danger">*</span></label>
                <input type="text" name="first_name" class="form-input @error('first_name') is-invalid @enderror" value="{{ old('first_name', $student->first_name) }}" required>
                @error('first_name')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-2">
                <label class="form-label">Giới tính</label>
                <select name="gender" class="form-select">
                    <option value="">—</option>
                    <option value="male" {{ old('gender', $student->gender)=='male'?'selected':'' }}>Nam</option>
                    <option value="female" {{ old('gender', $student->gender)=='female'?'selected':'' }}>Nữ</option>
                    <option value="other" {{ old('gender', $student->gender)=='other'?'selected':'' }}>Khác</option>
                </select>
            </div>

            <div class="col-md-3">
                <label class="form-label">Ngày sinh</label>
                <input type="date" name="birth_date" class="form-input" value="{{ old('birth_date', $student->birth_date?->format('Y-m-d')) }}">
            </div>
            <div class="col-md-3">
                <label class="form-label">Số CCCD / CMND</label>
                <input type="text" name="id_number" class="form-input" value="{{ old('id_number', $student->id_number) }}">
            </div>
            <div class="col-md-3">
                <label class="form-label">Dân tộc</label>
                <input type="text" name="ethnicity" class="form-input" value="{{ old('ethnicity', $student->ethnicity ?? 'Kinh') }}" list="ethnicityList">
                <datalist id="ethnicityList">
                    <option value="Kinh">
                    <option value="Tày">
                    <option value="Mường">
                    <option value="Dao">
                    <option value="Sán Dìu">
                    <option value="Giáy">
                    <option value="Thái">
                    <option value="H'Mông">
                </datalist>
            </div>
            <div class="col-md-3">
                <label class="form-label">Số điện thoại SV</label>
                <input type="text" name="phone" class="form-input" value="{{ old('phone', $student->phone) }}">
            </div>
        </div>
    </div>

    {{-- Section 2: Hộ khẩu thường trú 3 cấp --}}
    <div class="card" style="padding:24px;margin-bottom:20px;">
        <h3 style="font-size:16px;font-weight:600;margin-bottom:16px;color:#5856D6;">
            <i class="fa-solid fa-map-location-dot me-2"></i> 2. Hộ khẩu thường trú (3 cấp theo chuẩn HSSV)
        </h3>
        <div class="row g-3">
            <div class="col-md-4">
                <label class="form-label">Xóm / Thôn / Tổ dân phố</label>
                <input type="text" name="hamlet" class="form-input" value="{{ old('hamlet', $student->hamlet) }}" placeholder="Ví dụ: Tổ Dân Phố Thôn Nộ / Xóm 3">
            </div>
            <div class="col-md-4">
                <label class="form-label">Xã / Phường</label>
                <input type="text" name="ward" class="form-input" value="{{ old('ward', $student->ward) }}" placeholder="Ví dụ: Phường Đồng Văn">
            </div>
            <div class="col-md-4">
                <label class="form-label">Tỉnh / Thành phố</label>
                <input type="text" name="province" class="form-input" value="{{ old('province', $student->province) }}" placeholder="Ví dụ: Ninh Bình / Hà Nội">
            </div>
            <div class="col-md-12">
                <label class="form-label">Địa chỉ hiện tại / Tạm trú</label>
                <input type="text" name="address" class="form-input" value="{{ old('address', $student->address) }}">
            </div>
        </div>
    </div>

    {{-- Section 3: Học vấn THPT & Tuyển sinh & Điểm thi --}}
    <div class="card" style="padding:24px;margin-bottom:20px;">
        <h3 style="font-size:16px;font-weight:600;margin-bottom:16px;color:#007AFF;">
            <i class="fa-solid fa-graduation-cap me-2"></i> 3. Học vấn THPT & Kết quả xét tuyển
        </h3>
        <div class="row g-3">
            <div class="col-md-5">
                <label class="form-label">Học trường THPT</label>
                <input type="text" name="high_school" class="form-input" value="{{ old('high_school', $student->high_school) }}" placeholder="Trường THPT tốt nghiệp">
            </div>
            <div class="col-md-4">
                <label class="form-label">Khu vực ưu tiên tuyển sinh</label>
                <select name="admission_area" class="form-select">
                    <option value="">— Chọn khu vực —</option>
                    <option value="KV1" {{ old('admission_area', $student->admission_area)=='KV1'?'selected':'' }}>KV1 (Khu vực 1)</option>
                    <option value="KV2" {{ old('admission_area', $student->admission_area)=='KV2'?'selected':'' }}>KV2 (Khu vực 2)</option>
                    <option value="KV2-NT" {{ old('admission_area', $student->admission_area)=='KV2-NT'?'selected':'' }}>KV2-NT (Khu vực 2 nông thôn)</option>
                    <option value="KV3" {{ old('admission_area', $student->admission_area)=='KV3'?'selected':'' }}>KV3 (Khu vực 3)</option>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Đối tượng ưu tiên</label>
                <input type="text" name="priority_object" class="form-input" value="{{ old('priority_object', $student->priority_object) }}" placeholder="UT1, UT2...">
            </div>

            <div class="col-12"><hr style="border-top:1px dashed var(--border);margin:8px 0;"></div>

            <div class="col-md-2">
                <label class="form-label font-weight-bold">Khối xét tuyển</label>
                <select name="admission_exam_group" class="form-select">
                    <option value="">— Khối —</option>
                    <option value="B00" {{ old('admission_exam_group', $student->admission_exam_group)=='B00'?'selected':'' }}>B00 (Toán-Hóa-Sinh)</option>
                    <option value="C03" {{ old('admission_exam_group', $student->admission_exam_group)=='C03'?'selected':'' }}>C03 (Toán-Văn-Sử)</option>
                    <option value="D01" {{ old('admission_exam_group', $student->admission_exam_group)=='D01'?'selected':'' }}>D01 (Toán-Văn-Anh)</option>
                    <option value="A00" {{ old('admission_exam_group', $student->admission_exam_group)=='A00'?'selected':'' }}>A00 (Toán-Lý-Hóa)</option>
                    <option value="A01" {{ old('admission_exam_group', $student->admission_exam_group)=='A01'?'selected':'' }}>A01 (Toán-Lý-Anh)</option>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label">Điểm môn 1</label>
                <input type="number" step="0.05" min="0" max="10" id="score1" name="exam_score_1" class="form-input" value="{{ old('exam_score_1', $student->exam_score_1) }}" onchange="calcTotal()">
            </div>
            <div class="col-md-2">
                <label class="form-label">Điểm môn 2</label>
                <input type="number" step="0.05" min="0" max="10" id="score2" name="exam_score_2" class="form-input" value="{{ old('exam_score_2', $student->exam_score_2) }}" onchange="calcTotal()">
            </div>
            <div class="col-md-2">
                <label class="form-label">Điểm môn 3</label>
                <input type="number" step="0.05" min="0" max="10" id="score3" name="exam_score_3" class="form-input" value="{{ old('exam_score_3', $student->exam_score_3) }}" onchange="calcTotal()">
            </div>
            <div class="col-md-3">
                <label class="form-label font-weight-bold text-primary">Tổng điểm xét tuyển</label>
                <input type="number" step="0.05" min="0" max="30" id="totalScore" name="exam_total_score" class="form-input" value="{{ old('exam_total_score', $student->exam_total_score) }}">
            </div>
        </div>
    </div>

    {{-- Section 4: Tình trạng hồ sơ giấy tờ nộp khi nhập học --}}
    <div class="card" style="padding:24px;margin-bottom:20px;">
        <h3 style="font-size:16px;font-weight:600;margin-bottom:16px;color:#34C759;">
            <i class="fa-solid fa-folder-check me-2"></i> 4. Hồ sơ giấy tờ nhập học đã nộp
        </h3>
        <div class="row g-3">
            <div class="col-md-4">
                <label class="form-label">1. Giấy báo nhập học</label>
                <input type="text" name="doc_admission_notice" class="form-input" value="{{ old('doc_admission_notice', $student->doc_admission_notice) }}" placeholder="1 = Đã nộp, 0 = Chưa nộp">
            </div>
            <div class="col-md-4">
                <label class="form-label">2. Sơ yếu lý lịch</label>
                <input type="text" name="doc_curriculum_vitae" class="form-input" value="{{ old('doc_curriculum_vitae', $student->doc_curriculum_vitae) }}" placeholder="1 = Đã nộp, 0 = Chưa nộp">
            </div>
            <div class="col-md-4">
                <label class="form-label">3. Phiếu đăng ký dự thi (ĐKDT)</label>
                <input type="text" name="doc_exam_registration" class="form-input" value="{{ old('doc_exam_registration', $student->doc_exam_registration) }}" placeholder="1 = Đã nộp, 0 = Chưa nộp">
            </div>
            <div class="col-md-4">
                <label class="form-label">4. Bản sao CCCD</label>
                <input type="text" name="doc_id_card" class="form-input" value="{{ old('doc_id_card', $student->doc_id_card) }}" placeholder="1 = Đã nộp, 1PT, 0 = Chưa">
            </div>
            <div class="col-md-4">
                <label class="form-label">5. Bằng TN THPT / Chứng nhận TN tạm thời</label>
                <input type="text" name="doc_high_school_diploma" class="form-input" value="{{ old('doc_high_school_diploma', $student->doc_high_school_diploma) }}" placeholder="2 bản, 1 photo 1 gốc...">
            </div>
            <div class="col-md-4">
                <label class="form-label">6. Học bạ THPT</label>
                <input type="text" name="doc_high_school_transcript" class="form-input" value="{{ old('doc_high_school_transcript', $student->doc_high_school_transcript) }}" placeholder="1 = Đã nộp">
            </div>
        </div>
    </div>

    {{-- Section 5: Thông tin Phụ huynh / Gia đình --}}
    <div class="card" style="padding:24px;margin-bottom:20px;">
        <h3 style="font-size:16px;font-weight:600;margin-bottom:16px;color:#FF9500;">
            <i class="fa-solid fa-people-roof me-2"></i> 5. Thông tin Phụ huynh / Người giám hộ
        </h3>
        <div class="row g-3">
            <div class="col-md-6">
                <div style="background:var(--glass-bg-hover, #f8f9fa);padding:16px;border-radius:8px;border:1px solid var(--border);">
                    <h4 style="font-size:14px;font-weight:600;margin-bottom:12px;color:var(--text-main);">
                        <i class="fa-solid fa-user-tie me-1 text-primary"></i> Thông tin Bố
                    </h4>
                    <div class="form-group mb-2">
                        <label class="form-label">Họ tên Bố</label>
                        <input type="text" name="father_name" class="form-input" value="{{ old('father_name', $student->father_name) }}">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Số điện thoại Bố</label>
                        <input type="text" name="father_phone" class="form-input" value="{{ old('father_phone', $student->father_phone) }}">
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div style="background:var(--glass-bg-hover, #f8f9fa);padding:16px;border-radius:8px;border:1px solid var(--border);">
                    <h4 style="font-size:14px;font-weight:600;margin-bottom:12px;color:var(--text-main);">
                        <i class="fa-solid fa-person-dress me-1 text-danger"></i> Thông tin Mẹ
                    </h4>
                    <div class="form-group mb-2">
                        <label class="form-label">Họ tên Mẹ</label>
                        <input type="text" name="mother_name" class="form-input" value="{{ old('mother_name', $student->mother_name) }}">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Số điện thoại Mẹ</label>
                        <input type="text" name="mother_phone" class="form-input" value="{{ old('mother_phone', $student->mother_phone) }}">
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Section 6: Khóa, Lớp & Quản lý đào tạo --}}
    <div class="card" style="padding:24px;margin-bottom:20px;">
        <h3 style="font-size:16px;font-weight:600;margin-bottom:16px;color:var(--text-main);">
            <i class="fa-solid fa-building-columns me-2"></i> 6. Khóa học, Lớp & Quản lý
        </h3>
        <div class="row g-3">
            <div class="col-md-4">
                <label class="form-label">Khóa học</label>
                <select name="batch_id" class="form-select">
                    <option value="">— Chọn khóa —</option>
                    @foreach($batches as $b)
                    <option value="{{ $b->id }}" {{ old('batch_id', $student->batch_id) == $b->id ? 'selected' : '' }}>{{ $b->name }} ({{ $b->code }})</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label">Lớp học</label>
                <select name="class_id" class="form-select">
                    <option value="">— Chưa phân lớp / Chọn lớp —</option>
                    @foreach($classes as $c)
                    <option value="{{ $c->id }}" {{ old('class_id', $student->class_id) == $c->id ? 'selected' : '' }}>{{ $c->display_name }} ({{ $c->code }})</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label">Trạng thái học tập</label>
                <select name="status" class="form-select">
                    <option value="dang_hoc" {{ old('status', $student->status)=='dang_hoc'?'selected':'' }}>Đang học</option>
                    <option value="bao_luu" {{ old('status', $student->status)=='bao_luu'?'selected':'' }}>Bảo lưu</option>
                    <option value="thoi_hoc" {{ old('status', $student->status)=='thoi_hoc'?'selected':'' }}>Thôi học</option>
                    <option value="dinh_chi" {{ old('status', $student->status)=='dinh_chi'?'selected':'' }}>Đình chỉ</option>
                    <option value="tot_nghiep" {{ old('status', $student->status)=='tot_nghiep'?'selected':'' }}>Tốt nghiệp</option>
                </select>
            </div>
            <div class="col-md-12">
                <label class="form-label">Ghi chú bổ sung</label>
                <textarea name="note" class="form-input" rows="2">{{ old('note', $student->note) }}</textarea>
            </div>
        </div>
    </div>

    <div class="d-flex gap-3 justify-content-end mb-4">
        <a href="{{ route('tchc-hssv.hssv.students.show', $student) }}" class="btn btn-secondary">Hủy bỏ</a>
        <button type="submit" class="btn btn-primary px-4"><i class="fa-solid fa-check me-1"></i> Lưu thay đổi</button>
    </div>
</form>

<script>
function calcTotal() {
    let s1 = parseFloat(document.getElementById('score1').value) || 0;
    let s2 = parseFloat(document.getElementById('score2').value) || 0;
    let s3 = parseFloat(document.getElementById('score3').value) || 0;
    let total = s1 + s2 + s3;
    if (total > 0) {
        document.getElementById('totalScore').value = total.toFixed(2);
    }
}
</script>
@endsection
