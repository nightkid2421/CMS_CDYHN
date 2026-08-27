@extends('layouts.admin')
@section('title', 'Cấp văn bằng')
@section('page-title', 'Cấp VB')
@section('breadcrumb')<a href="{{ route('dashboard') }}">Dashboard</a><span class="separator">/</span><a href="{{ route('dao-tao.tn.diplomas.index') }}">Văn bằng</a><span class="separator">/</span><span>Cấp</span>@endsection
@section('content')
<div class="page-header"><h1 class="page-title">Cấp văn bằng / Chứng chỉ</h1></div>
<div class="card" style="max-width:600px;padding:24px;">
    <form method="POST" action="{{ route('dao-tao.tn.diplomas.store') }}">@csrf
        <div class="form-group"><label class="form-label">Sinh viên (đã đủ ĐK TN) *</label>
            <select name="graduation_result_id" class="form-select" required>
                <option value="">— Chọn SV —</option>
                @foreach($eligibleResults as $r)
                <option value="{{ $r->id }}" {{ old('graduation_result_id')==$r->id?'selected':'' }}>{{ $r->student?->student_code }} — {{ $r->student?->full_name }} (GPA: {{ number_format($r->gpa, 2) }}, {{ $r->classification_label }})</option>
                @endforeach
            </select>
            @if($eligibleResults->isEmpty())<div style="font-size:12px;color:var(--warning);margin-top:4px;">⚠️ Không có SV nào đủ ĐK chưa cấp VB</div>@endif
        </div>
        <div class="d-flex gap-4">
            <div class="form-group" style="flex:1;"><label class="form-label">Số hiệu VB *</label><input type="text" name="diploma_number" class="form-input" value="{{ old('diploma_number') }}" required placeholder="VD: CD-YHN-0001"></div>
            <div class="form-group" style="flex:1;"><label class="form-label">Số vào sổ</label><input type="text" name="diploma_book_number" class="form-input" value="{{ old('diploma_book_number') }}"></div>
        </div>
        <div class="d-flex gap-4">
            <div class="form-group" style="flex:1;"><label class="form-label">Ngày cấp *</label><input type="date" name="issued_date" class="form-input" value="{{ old('issued_date', date('Y-m-d')) }}" required></div>
            <div class="form-group" style="flex:1;"><label class="form-label">Xếp loại</label><select name="classification" class="form-select"><option value="">— Tự lấy từ KQ —</option>@foreach(['xuat_sac'=>'Xuất sắc','gioi'=>'Giỏi','kha'=>'Khá','trung_binh'=>'Trung bình'] as $v=>$l)<option value="{{ $v }}">{{ $l }}</option>@endforeach</select></div>
        </div>
        <div class="form-group"><label class="form-label">Tên CTĐT (ghi trên VB) *</label><input type="text" name="training_program_name" class="form-input" value="{{ old('training_program_name') }}" required placeholder="VD: Cao đẳng Điều dưỡng"></div>
        <div class="d-flex gap-4">
            <div class="form-group" style="flex:1;"><label class="form-label">Người ký</label><input type="text" name="signer_name" class="form-input" value="{{ old('signer_name') }}"></div>
            <div class="form-group" style="flex:1;"><label class="form-label">Chức danh</label><input type="text" name="signer_title" class="form-input" value="{{ old('signer_title', 'Hiệu trưởng') }}"></div>
        </div>
        <div class="d-flex gap-3" style="margin-top:20px;">
            <button type="submit" class="btn btn-primary"><i class="fa-solid fa-certificate"></i> Cấp VB</button>
            <a href="{{ route('dao-tao.tn.diplomas.index') }}" class="btn btn-secondary"><i class="fa-solid fa-arrow-left"></i> Quay lại</a>
        </div>
    </form>
</div>
@endsection
