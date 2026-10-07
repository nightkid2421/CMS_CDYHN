@extends('layouts.admin')
@section('title', 'Thêm mới Hồ sơ Sinh viên')
@section('page-title', 'Thêm Sinh viên')

@section('breadcrumb')
    <a href="{{ route('dashboard') }}">Dashboard</a><span class="separator">/</span>
    <a href="{{ route('tchc-hssv.hssv.students.index') }}">Hồ sơ Sinh viên</a><span class="separator">/</span>
    <span>Thêm mới</span>
@endsection

@section('content')
<div class="card p-4 mx-auto" style="max-width:900px;">
    <div class="d-flex justify-between align-center mb-4 pb-2 border-bottom flex-wrap gap-2">
        <div>
            <h2 style="font-size:18px;font-weight:700;margin:0;color:var(--primary);">
                <i class="fa-solid fa-user-plus me-2"></i>Thêm Hồ sơ Sinh viên mới
            </h2>
            <p class="text-muted small mb-0 mt-1">Nhập đầy đủ thông tin lý lịch, hộ khẩu, trường THPT, điểm xét tuyển và phụ huynh</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('tchc-hssv.hssv.students.template') }}" class="btn btn-sm btn-outline-success">
                <i class="fa-solid fa-file-excel me-1"></i> Tải mẫu Excel
            </a>
            <a href="{{ route('tchc-hssv.hssv.students.index') }}" class="btn btn-sm btn-outline-secondary">
                <i class="fa-solid fa-arrow-left me-1"></i> Quay lại
            </a>
        </div>
    </div>

    @if ($errors->any())
    <div class="alert alert-danger mb-4">
        <h5 class="fw-bold mb-2"><i class="fa-solid fa-triangle-exclamation me-1"></i> Vui lòng kiểm tra lại:</h5>
        <ul class="mb-0 ps-3">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
    </div>
    @endif

    <form method="POST" action="{{ route('tchc-hssv.hssv.students.store') }}" enctype="multipart/form-data">
        @csrf

        {{-- 1. THÔNG TIN CÁ NHÂN --}}
        <div class="card p-3 mb-4 bg-light border">
            <h3 style="font-size:15px;font-weight:700;margin-bottom:14px;color:var(--primary);">
                <i class="fa-solid fa-id-card me-1"></i> 1. Thông tin cá nhân
            </h3>
            <div class="row g-3 mb-3">
                <div class="col-md-3">
                    <label class="form-label fw-bold">MSSV</label>
                    <input type="text" name="student_code" class="form-input font-monospace" value="{{ old('student_code', $nextCode) }}">
                    <small class="text-muted">Tự sinh nếu để trống</small>
                </div>
                <div class="col-md-5">
                    <label class="form-label fw-bold">Họ và tên đệm <span class="text-danger">*</span></label>
                    <input type="text" name="last_name" class="form-input" placeholder="VD: Nguyễn Thị Ngọc" value="{{ old('last_name') }}" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-bold">Tên <span class="text-danger">*</span></label>
                    <input type="text" name="first_name" class="form-input" placeholder="VD: Ánh" value="{{ old('first_name') }}" required>
                </div>
            </div>
            <div class="row g-3 mb-3">
                <div class="col-md-3">
                    <label class="form-label fw-bold">Ngày sinh</label>
                    <input type="date" name="birth_date" class="form-input" value="{{ old('birth_date') }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-bold">Giới tính</label>
                    <select name="gender" class="form-select">
                        <option value="">—</option>
                        <option value="male" {{ old('gender') == 'male' ? 'selected' : '' }}>Nam</option>
                        <option value="female" {{ old('gender') == 'female' ? 'selected' : '' }}>Nữ</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-bold">Dân tộc</label>
                    <select name="ethnicity" class="form-select">
                        <option value="Kinh">Kinh</option>
                        @foreach($ethnicities as $e)
                            @if($e->name !== 'Kinh')
                            <option value="{{ $e->name }}" {{ old('ethnicity') == $e->name ? 'selected' : '' }}>{{ $e->name }}</option>
                            @endif
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-bold">Số CCCD</label>
                    <input type="text" name="id_number" class="form-input" value="{{ old('id_number') }}">
                </div>
            </div>
        </div>

        {{-- 2. HỘ KHẨU THƯỜNG TRÚ --}}
        <div class="card p-3 mb-4 bg-light border">
            <h3 style="font-size:15px;font-weight:700;margin-bottom:14px;color:var(--primary);">
                <i class="fa-solid fa-house me-1"></i> 2. Hộ khẩu thường trú
            </h3>
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label fw-bold">Xóm / Thôn / TDP</label>
                    <input type="text" name="hamlet" class="form-input" placeholder="VD: Hà Lâm 1, Thôn 2, Tổ 40..." value="{{ old('hamlet') }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-bold">Xã / Phường</label>
                    <input type="text" name="ward" class="form-input" placeholder="VD: Xã Thư Lâm, Phường Vĩnh Hưng..." value="{{ old('ward') }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-bold">Tỉnh / Thành phố</label>
                    <input type="text" name="province" class="form-input" placeholder="VD: Thành Phố Hà Nội, Tỉnh Ninh Bình..." value="{{ old('province') }}">
                </div>
            </div>
        </div>

        {{-- 3. PHÂN LỚP & TRƯỜNG THPT --}}
        <div class="card p-3 mb-4 bg-light border">
            <h3 style="font-size:15px;font-weight:700;margin-bottom:14px;color:var(--primary);">
                <i class="fa-solid fa-school me-1"></i> 3. Trường THPT & Phân lớp
            </h3>
            <div class="row g-3 mb-3">
                <div class="col-md-6">
                    <label class="form-label fw-bold">Trường THPT đã tốt nghiệp</label>
                    <input type="text" name="high_school" class="form-input" placeholder="VD: THPT Lý Thường Kiệt, GDNN-GDTX Quận Thanh Xuân..." value="{{ old('high_school') }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-bold">Khu vực tuyển sinh</label>
                    <select name="admission_area" class="form-select">
                        <option value="">—</option>
                        @foreach(['KV1', 'KV2', 'KV2-NT', 'KV3'] as $kv)
                        <option value="{{ $kv }}" {{ old('admission_area') == $kv ? 'selected' : '' }}>{{ $kv }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-bold">Đối tượng ưu tiên</label>
                    <select name="priority_object" class="form-select">
                        <option value="">Không</option>
                        <option value="1" {{ old('priority_object') == '1' ? 'selected' : '' }}>ĐT 1</option>
                        <option value="2" {{ old('priority_object') == '2' ? 'selected' : '' }}>ĐT 2</option>
                    </select>
                </div>
            </div>
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label fw-bold">Lớp chuyên ngành</label>
                    <select name="class_id" class="form-select">
                        <option value="">— Chưa phân lớp —</option>
                        @foreach($classes as $c)
                        <option value="{{ $c->id }}" {{ old('class_id') == $c->id ? 'selected' : '' }}>
                            {{ $c->code }} ({{ $c->batch?->code }})
                        </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-bold">Khóa đào tạo</label>
                    <select name="batch_id" class="form-select">
                        @foreach($batches as $b)
                        <option value="{{ $b->id }}" {{ (old('batch_id') == $b->id || $b->code == 'K26') ? 'selected' : '' }}>
                            {{ $b->name }}
                        </option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>

        {{-- 4. ĐIỂM XÉT TUYỂN --}}
        <div class="card p-3 mb-4 bg-light border">
            <h3 style="font-size:15px;font-weight:700;margin-bottom:14px;color:var(--primary);">
                <i class="fa-solid fa-chart-bar me-1"></i> 4. Điểm xét tuyển
            </h3>
            <div class="row g-3">
                <div class="col-md-2">
                    <label class="form-label fw-bold">Khối XT</label>
                    <select name="admission_exam_group" class="form-select">
                        <option value="">—</option>
                        @foreach(['B00', 'C03', 'D01', 'A00', 'A01'] as $g)
                        <option value="{{ $g }}" {{ old('admission_exam_group') == $g ? 'selected' : '' }}>{{ $g }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label fw-bold">Điểm Môn 1</label>
                    <input type="number" name="exam_score_1" class="form-input" step="0.1" min="0" max="10" value="{{ old('exam_score_1') }}" onchange="calcTotal()">
                </div>
                <div class="col-md-2">
                    <label class="form-label fw-bold">Điểm Môn 2</label>
                    <input type="number" name="exam_score_2" class="form-input" step="0.1" min="0" max="10" value="{{ old('exam_score_2') }}" onchange="calcTotal()">
                </div>
                <div class="col-md-2">
                    <label class="form-label fw-bold">Điểm Môn 3</label>
                    <input type="number" name="exam_score_3" class="form-input" step="0.1" min="0" max="10" value="{{ old('exam_score_3') }}" onchange="calcTotal()">
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-bold">Tổng điểm</label>
                    <input type="number" name="exam_total_score" id="totalScore" class="form-input fw-bold text-success" step="0.1" min="0" max="40" value="{{ old('exam_total_score') }}" readonly style="font-size:16px;">
                </div>
            </div>
        </div>

        {{-- 5. THÔNG TIN PHỤ HUYNH --}}
        <div class="card p-3 mb-4 bg-light border">
            <h3 style="font-size:15px;font-weight:700;margin-bottom:14px;color:var(--primary);">
                <i class="fa-solid fa-people-roof me-1"></i> 5. Thông tin Phụ huynh
            </h3>
            <div class="row g-3 mb-3">
                <div class="col-md-6">
                    <label class="form-label fw-bold">Họ tên Bố</label>
                    <input type="text" name="father_name" class="form-input" value="{{ old('father_name') }}">
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-bold">SĐT Bố</label>
                    <input type="text" name="father_phone" class="form-input" value="{{ old('father_phone') }}">
                </div>
            </div>
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label fw-bold">Họ tên Mẹ</label>
                    <input type="text" name="mother_name" class="form-input" value="{{ old('mother_name') }}">
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-bold">SĐT Mẹ</label>
                    <input type="text" name="mother_phone" class="form-input" value="{{ old('mother_phone') }}">
                </div>
            </div>
        </div>

        {{-- 6. LIÊN HỆ & BỔ SUNG --}}
        <div class="card p-3 mb-4 bg-light border">
            <h3 style="font-size:15px;font-weight:700;margin-bottom:14px;color:var(--primary);">
                <i class="fa-solid fa-phone me-1"></i> 6. Liên hệ & Bổ sung
            </h3>
            <div class="row g-3 mb-3">
                <div class="col-md-4">
                    <label class="form-label fw-bold">SĐT Sinh viên</label>
                    <input type="text" name="phone" class="form-input" value="{{ old('phone') }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-bold">Email</label>
                    <input type="email" name="email" class="form-input" value="{{ old('email') }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-bold">Ngày nhập học</label>
                    <input type="date" name="enrollment_date" class="form-input" value="{{ old('enrollment_date', date('Y-m-d')) }}">
                </div>
            </div>
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label fw-bold">Ảnh thẻ</label>
                    <input type="file" name="photo" class="form-input" accept="image/*">
                    <small class="text-muted">JPG, PNG. Tối đa 2MB.</small>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-bold">Ghi chú</label>
                    <input type="text" name="note" class="form-input" value="{{ old('note') }}">
                </div>
            </div>
        </div>

        <div class="d-flex justify-end gap-2">
            <a href="{{ route('tchc-hssv.hssv.students.index') }}" class="btn btn-secondary px-4">Hủy bỏ</a>
            <button type="submit" class="btn btn-primary px-4 fw-bold">
                <i class="fa-solid fa-check me-1"></i> Lưu Hồ sơ Sinh viên
            </button>
        </div>
    </form>
</div>

<script>
function calcTotal() {
    const s1 = parseFloat(document.querySelector('[name=exam_score_1]').value) || 0;
    const s2 = parseFloat(document.querySelector('[name=exam_score_2]').value) || 0;
    const s3 = parseFloat(document.querySelector('[name=exam_score_3]').value) || 0;
    document.getElementById('totalScore').value = (s1 + s2 + s3).toFixed(1);
}
</script>
@endsection
