@extends('layouts.admin')
@section('title', 'Danh sách hồ sơ học sinh - sinh viên')
@section('page-title', 'Hồ sơ sinh viên')

@section('breadcrumb')
    <a href="{{ route('dashboard') }}">Dashboard</a><span class="separator">/</span>
    <span>TCHC-HSSV</span><span class="separator">/</span>
    <span>Sinh viên</span>
@endsection

@section('content')
<div class="page-header d-flex justify-between align-center">
    <div>
        <h1 class="page-title">Hồ sơ học sinh - sinh viên</h1>
        <p class="page-subtitle">Quản lý hồ sơ theo chuẩn Phòng Công tác HSSV (K26)</p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('tchc-hssv.hssv.students.template') }}" class="btn btn-outline-secondary btn-sm" title="Tải file CSV mẫu chuẩn K26">
            <i class="fa-solid fa-file-excel"></i> Mẫu CSV K26
        </a>
        <button type="button" class="btn btn-outline-primary btn-sm" onclick="document.getElementById('importStudentModal').style.display='flex'">
            <i class="fa-solid fa-file-import"></i> Import DS K26
        </button>
        <a href="{{ route('tchc-hssv.hssv.students.create') }}" class="btn btn-primary btn-sm">
            <i class="fa-solid fa-plus"></i> Thêm hồ sơ mới
        </a>
    </div>
</div>

{{-- Import Modal --}}
<div id="importStudentModal" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,0.5);z-index:9999;align-items:center;justify-content:center;">
    <div class="card" style="padding:24px;max-width:550px;width:90%;position:relative;">
        <button type="button" onclick="document.getElementById('importStudentModal').style.display='none'" style="position:absolute;top:12px;right:16px;background:none;border:none;font-size:20px;cursor:pointer;color:var(--text-muted);">✕</button>
        <h3 style="font-size:16px;font-weight:600;margin-bottom:12px;">
            <i class="fa-solid fa-file-import text-primary me-2"></i>Import danh sách hồ sơ HSSV K26
        </h3>
        <form method="POST" action="{{ route('tchc-hssv.hssv.students.import') }}" enctype="multipart/form-data">
            @csrf
            <div class="form-group mb-3">
                <label class="form-label font-weight-bold">Chọn file CSV / Excel đính kèm <span class="text-danger">*</span></label>
                <input type="file" name="file" class="form-control" accept=".csv,text/csv,text/plain" required>
                <small class="text-muted d-block mt-1">Hỗ trợ định dạng bảng dữ liệu thực tế của Phòng CT HSSV (gồm 29 cột: STT, Mã HS, Họ đệm, Tên, Ngày sinh, Hộ khẩu, Trường THPT, Điểm thi, Phụ huynh...). Tải <a href="{{ route('tchc-hssv.hssv.students.template') }}" class="text-primary font-weight-bold">File mẫu chuẩn tại đây</a>.</small>
            </div>

            <div class="row g-2 mb-3">
                <div class="col-6">
                    <label class="form-label">Khóa học</label>
                    <select name="batch_id" class="form-select">
                        @foreach($batches as $b)
                        <option value="{{ $b->id }}" {{ $b->code == 'K26' ? 'selected' : '' }}>{{ $b->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-6">
                    <label class="form-label">Gán vào lớp (nếu có)</label>
                    <select name="class_id" class="form-select">
                        <option value="">— Để trống hoặc chọn lớp —</option>
                        @foreach($classes as $c)
                        <option value="{{ $c->id }}">{{ $c->name }} ({{ $c->code }})</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="d-flex justify-content-end gap-2">
                <button type="button" class="btn btn-secondary btn-sm" onclick="document.getElementById('importStudentModal').style.display='none'">Hủy</button>
                <button type="submit" class="btn btn-primary btn-sm"><i class="fa-solid fa-upload me-1"></i> Bắt đầu Import</button>
            </div>
        </form>
    </div>
</div>

{{-- Thống kê nhanh --}}
<div class="d-flex gap-4 flex-wrap" style="margin-bottom:20px;">
    <div class="card" style="flex:1;min-width:140px;padding:16px;">
        <div style="font-size:12px;color:var(--text-muted);">Tổng số hồ sơ</div>
        <div style="font-size:24px;font-weight:700;color:var(--primary);">{{ $stats['total'] }}</div>
    </div>
    <div class="card" style="flex:1;min-width:140px;padding:16px;">
        <div style="font-size:12px;color:var(--text-muted);">Đang theo học</div>
        <div style="font-size:24px;font-weight:700;color:var(--success);">{{ $stats['dang_hoc'] }}</div>
    </div>
    <div class="card" style="flex:1;min-width:140px;padding:16px;">
        <div style="font-size:12px;color:var(--text-muted);">Bảo lưu</div>
        <div style="font-size:24px;font-weight:700;color:#FF9500;">{{ $stats['bao_luu'] }}</div>
    </div>
    <div class="card" style="flex:1;min-width:140px;padding:16px;">
        <div style="font-size:12px;color:var(--text-muted);">Đã tốt nghiệp</div>
        <div style="font-size:24px;font-weight:700;color:#5856D6;">{{ $stats['tot_nghiep'] }}</div>
    </div>
</div>

{{-- Bộ lọc đa tiêu chí chuẩn HSSV --}}
<div class="card" style="padding:16px;margin-bottom:20px;">
    <form method="GET" class="d-flex gap-3 align-center flex-wrap">
        <input type="text" name="search" class="form-input" style="min-width:240px;flex:2;" placeholder="🔍 Tìm Mã HS, Họ tên, SĐT, THPT, Phụ huynh..." value="{{ request('search') }}">
        
        <select name="batch_id" class="form-select" style="max-width:150px;flex:1;">
            <option value="">— Khóa học —</option>
            @foreach($batches as $b)
            <option value="{{ $b->id }}" {{ request('batch_id') == $b->id ? 'selected' : '' }}>{{ $b->code }}</option>
            @endforeach
        </select>

        <select name="class_id" class="form-select" style="max-width:170px;flex:1;">
            <option value="">— Lớp học —</option>
            @foreach($classes as $c)
            <option value="{{ $c->id }}" {{ request('class_id') == $c->id ? 'selected' : '' }}>{{ $c->code }}</option>
            @endforeach
        </select>

        <select name="admission_exam_group" class="form-select" style="max-width:130px;flex:1;">
            <option value="">— Khối thi —</option>
            @foreach(['B00', 'C03', 'D01', 'A00', 'A01'] as $g)
            <option value="{{ $g }}" {{ request('admission_exam_group') == $g ? 'selected' : '' }}>{{ $g }}</option>
            @endforeach
        </select>

        <select name="admission_area" class="form-select" style="max-width:130px;flex:1;">
            <option value="">— Khu vực —</option>
            @foreach(['KV1', 'KV2', 'KV2-NT', 'KV3'] as $kv)
            <option value="{{ $kv }}" {{ request('admission_area') == $kv ? 'selected' : '' }}>{{ $kv }}</option>
            @endforeach
        </select>

        <select name="status" class="form-select" style="max-width:140px;flex:1;">
            <option value="">— Trạng thái —</option>
            @foreach(['dang_hoc' => 'Đang học', 'bao_luu' => 'Bảo lưu', 'thoi_hoc' => 'Thôi học', 'dinh_chi' => 'Đình chỉ', 'tot_nghiep' => 'Tốt nghiệp'] as $val => $label)
            <option value="{{ $val }}" {{ request('status') == $val ? 'selected' : '' }}>{{ $label }}</option>
            @endforeach
        </select>

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-primary btn-sm"><i class="fa-solid fa-filter"></i> Lọc</button>
            @if(request()->hasAny(['search','status','batch_id','class_id','admission_exam_group','admission_area']))
            <a href="{{ route('tchc-hssv.hssv.students.index') }}" class="btn btn-secondary btn-sm"><i class="fa-solid fa-xmark"></i> Xóa lọc</a>
            @endif
        </div>
    </form>
</div>

{{-- Bảng dữ liệu chuẩn HSSV --}}
<div class="card p-0" style="overflow:hidden;">
    <div style="overflow-x:auto;">
        <table class="data-table" style="min-width:1250px;">
            <thead>
                <tr>
                    <th style="width:90px;">Mã HS</th>
                    <th style="width:180px;">Họ và tên</th>
                    <th style="width:130px;">Số CCCD</th>
                    <th style="width:70px;">Giới tính</th>
                    <th style="width:95px;">Ngày sinh</th>
                    <th>Hộ khẩu thường trú (Xóm, Xã, Tỉnh)</th>
                    <th style="width:160px;">Trường THPT</th>
                    <th style="width:110px;">Khối & Điểm</th>
                    <th style="width:110px;">SĐT HS</th>
                    <th style="width:180px;">Phụ huynh</th>
                    <th style="width:100px;">Trạng thái</th>
                    <th style="width:90px;text-align:right;">Thao tác</th>
                </tr>
            </thead>
            <tbody>
                @forelse($students as $s)
                <tr>
                    <td style="font-family:var(--font-mono);font-size:13px;font-weight:700;color:var(--primary);">
                        {{ $s->student_code }}
                    </td>
                    <td>
                        <div style="font-weight:600;color:var(--text-main);">
                            <a href="{{ route('tchc-hssv.hssv.students.show', $s) }}" style="text-decoration:none;color:inherit;">{{ $s->full_name }}</a>
                        </div>
                        <div style="font-size:11px;color:var(--text-muted);">
                            Dân tộc: {{ $s->ethnicity ?: 'Kinh' }} 
                            @if($s->priority_object)
                            · <span class="badge bg-light text-dark" style="font-size:10px;padding:2px 5px;">{{ $s->priority_object }}</span>
                            @endif
                        </div>
                    </td>
                    <td>
                        @if($s->id_number)
                            <div style="font-family:var(--font-mono);font-size:12px;font-weight:700;color:var(--primary);">
                                <i class="fa-solid fa-id-card me-1 text-primary"></i>{{ $s->id_number }}
                            </div>
                        @elseif($s->doc_id_card == '1')
                            <span class="badge" style="background:#E8F5E9;color:#2E7D32;font-size:10px;padding:3px 6px;" title="Đã nộp bản photo CCCD trong hồ sơ">
                                <i class="fa-solid fa-check me-1"></i>Đã nộp bản sao
                            </span>
                        @else
                            <span style="color:var(--text-muted);font-size:12px;">—</span>
                        @endif
                    </td>
                    <td>
                        @if($s->gender === 'male')
                            <span class="badge" style="background:#E3F2FD;color:#1976D2;font-size:11px;">Nam</span>
                        @elseif($s->gender === 'female')
                            <span class="badge" style="background:#FCE4EC;color:#C2185B;font-size:11px;">Nữ</span>
                        @else
                            <span class="badge" style="background:#F5F5F5;color:#616161;font-size:11px;">—</span>
                        @endif
                    </td>
                    <td style="font-size:13px;">{{ $s->birth_date?->format('d/m/Y') ?? '—' }}</td>
                    <td style="font-size:12px;line-height:1.4;">
                        @if($s->hamlet || $s->ward || $s->province)
                            <div style="font-weight:500;">{{ $s->hamlet ?: '' }}</div>
                            <div style="color:var(--text-muted);">{{ implode(', ', array_filter([$s->ward, $s->province])) }}</div>
                        @else
                            {{ $s->permanent_address ?: ($s->address ?: '—') }}
                        @endif
                    </td>
                    <td style="font-size:12px;">
                        <div style="font-weight:500;">{{ $s->high_school ?: '—' }}</div>
                        @if($s->admission_area)
                        <span class="badge" style="background:#E8F5E9;color:#2E7D32;font-size:10px;padding:2px 4px;">{{ $s->admission_area }}</span>
                        @endif
                    </td>
                    <td>
                        @if($s->admission_exam_group || $s->exam_total_score)
                            <div style="font-weight:700;color:#007AFF;">
                                {{ $s->admission_exam_group ?: 'Xét tuyển' }}: {{ $s->exam_total_score ?? '—' }}
                            </div>
                            @if($s->exam_score_1 !== null || $s->exam_score_2 !== null || $s->exam_score_3 !== null)
                            <div style="font-size:11px;color:var(--text-muted);">
                                ({{ $s->exam_score_1 ?? '-' }} · {{ $s->exam_score_2 ?? '-' }} · {{ $s->exam_score_3 ?? '-' }})
                            </div>
                            @endif
                        @else
                            <span style="color:var(--text-muted);font-size:12px;">—</span>
                        @endif
                    </td>
                    <td style="font-size:12px;font-family:var(--font-mono);">
                        @if($s->phone)
                            <a href="tel:{{ $s->phone }}" style="text-decoration:none;color:var(--primary);">{{ $s->phone }}</a>
                        @else
                            <span style="color:var(--text-muted);">—</span>
                        @endif
                    </td>
                    <td style="font-size:12px;line-height:1.4;">
                        @if($s->father_name || $s->mother_name)
                            @if($s->father_name)
                            <div><strong>Bố:</strong> {{ $s->father_name }} @if($s->father_phone) <small class="text-muted">({{ $s->father_phone }})</small>@endif</div>
                            @endif
                            @if($s->mother_name)
                            <div><strong>Mẹ:</strong> {{ $s->mother_name }} @if($s->mother_phone) <small class="text-muted">({{ $s->mother_phone }})</small>@endif</div>
                            @endif
                        @else
                            <span style="color:var(--text-muted);">—</span>
                        @endif
                    </td>
                    <td><span class="status-badge {{ $s->status_color }}">● {{ $s->status_label }}</span></td>
                    <td style="text-align:right;">
                        <div class="d-flex gap-1 justify-end">
                            <a href="{{ route('tchc-hssv.hssv.students.show', $s) }}" class="btn btn-sm btn-info" title="Xem chi tiết hồ sơ"><i class="fa-solid fa-eye"></i></a>
                            <a href="{{ route('tchc-hssv.hssv.students.edit', $s) }}" class="btn btn-sm btn-primary" title="Sửa hồ sơ"><i class="fa-solid fa-pen"></i></a>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="11" class="empty-state"><div class="empty-icon">🎓</div><div class="empty-text">Chưa có hồ sơ học sinh - sinh viên nào</div></td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
<div style="margin-top:16px;display:flex;justify-content:center;">{{ $students->links() }}</div>
@endsection
