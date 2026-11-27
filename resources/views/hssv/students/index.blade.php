@extends('layouts.admin')
@section('title', 'Quản lý Hồ sơ Học sinh Sinh viên')
@section('page-title', 'Hồ sơ Sinh viên')

@section('breadcrumb')
    <a href="{{ route('dashboard') }}">Dashboard</a><span class="separator">/</span>
    <a href="{{ route('tchc-hssv.hssv.dashboard') }}">HSSV</a><span class="separator">/</span>
    <span>Danh sách Sinh viên</span>
@endsection

@section('content')
<div class="page-header d-flex justify-between align-center flex-wrap gap-2 mb-4">
    <div>
        <h1 class="page-title"><i class="fa-solid fa-user-graduate text-primary me-2"></i>Quản lý Hồ sơ Sinh viên (HSSV-01)</h1>
        <p class="page-subtitle">Quản lý phân cấp: Khóa học ➔ Ngành ➔ Lớp học & Danh sách K26 chung chưa phân lớp</p>
    </div>
    <div class="d-flex gap-2 flex-wrap">
        <a href="{{ route('tchc-hssv.hssv.students.template') }}" class="btn btn-outline-success">
            <i class="fa-solid fa-file-excel me-1"></i> Tải mẫu Excel
        </a>
        <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#importExcelModal" onclick="document.getElementById('importModal').style.display='flex'">
            <i class="fa-solid fa-file-import me-1"></i> Nhập Excel hàng loạt
        </button>
        <a href="{{ route('tchc-hssv.hssv.students.create') }}" class="btn btn-primary">
            <i class="fa-solid fa-plus me-1"></i> Thêm Sinh viên
        </a>
    </div>
</div>

<div class="d-flex gap-3 flex-wrap mb-4">
    <div class="card" style="flex:1;min-width:140px;padding:16px;">
        <div style="font-size:12px;color:var(--text-muted);">Tổng cộng</div>
        <div style="font-size:24px;font-weight:700;color:var(--primary);">{{ $stats['total'] }}</div>
    </div>
    <div class="card" style="flex:1;min-width:140px;padding:16px;">
        <div style="font-size:12px;color:var(--text-muted);">Đang học</div>
        <div style="font-size:24px;font-weight:700;color:var(--success);">{{ $stats['dang_hoc'] }}</div>
    </div>
    <div class="card" style="flex:1;min-width:140px;padding:16px;background:#fef3c7;border-color:#fde68a;">
        <div style="font-size:12px;color:#92400e;font-weight:600;">Chưa phân lớp (K26 chung)</div>
        <div style="font-size:24px;font-weight:700;color:#b45309;">{{ $stats['unassigned'] }}</div>
    </div>
    <div class="card" style="flex:1;min-width:140px;padding:16px;">
        <div style="font-size:12px;color:var(--text-muted);">Bảo lưu</div>
        <div style="font-size:24px;font-weight:700;color:#FF9500;">{{ $stats['bao_luu'] }}</div>
    </div>
    <div class="card" style="flex:1;min-width:140px;padding:16px;">
        <div style="font-size:12px;color:var(--text-muted);">Tốt nghiệp</div>
        <div style="font-size:24px;font-weight:700;color:#5856D6;">{{ $stats['tot_nghiep'] }}</div>
    </div>
</div>

<div class="card p-3 mb-4">
    <form method="GET" class="d-flex gap-3 align-center flex-wrap">
        <input type="text" name="search" class="form-input" style="max-width:240px;" placeholder="🔍 Tìm MSSV, tên, SĐT..." value="{{ request('search') }}">
        
        <select name="batch_id" class="form-select" style="max-width:170px;" onchange="this.form.submit()">
            <option value="">— Tất cả Khóa —</option>
            @foreach($batches as $b)
            <option value="{{ $b->id }}" {{ request('batch_id') == $b->id ? 'selected' : '' }}>{{ $b->name }}</option>
            @endforeach
        </select>

        <select name="class_id" class="form-select" style="max-width:180px;" onchange="this.form.submit()">
            <option value="">— Tất cả Lớp học —</option>
            @foreach($classes as $cl)
            <option value="{{ $cl->id }}" {{ request('class_id') == $cl->id ? 'selected' : '' }}>{{ $cl->code }}</option>
            @endforeach
        </select>

        <select name="status" class="form-select" style="max-width:150px;">
            <option value="">— Trạng thái —</option>
            @foreach(['dang_hoc' => 'Đang học', 'bao_luu' => 'Bảo lưu', 'thoi_hoc' => 'Thôi học', 'dinh_chi' => 'Đình chỉ', 'tot_nghiep' => 'Tốt nghiệp'] as $val => $label)
            <option value="{{ $val }}" {{ request('status') == $val ? 'selected' : '' }}>{{ $label }}</option>
            @endforeach
        </select>

        <button type="submit" class="btn btn-primary btn-sm"><i class="fa-solid fa-filter"></i> Lọc</button>
        
        @if(request()->hasAny(['search','status','batch_id','class_id','class_filter']))
        <a href="{{ route('tchc-hssv.hssv.students.index') }}" class="btn btn-secondary btn-sm"><i class="fa-solid fa-xmark"></i> Xóa lọc</a>
        @endif

        @if($stats['unassigned'] > 0)
        <a href="{{ route('tchc-hssv.hssv.students.index', ['class_filter' => 'unassigned']) }}" class="btn btn-sm btn-outline-warning text-dark fw-bold ms-auto">
            <i class="fa-solid fa-user-clock me-1"></i> Xem SV chưa phân lớp ({{ $stats['unassigned'] }})
        </a>
        @endif
    </form>
</div>

<div class="card p-0" style="overflow:hidden;">
    <div style="overflow-x:auto;">
        <table class="data-table">
            <thead>
                <tr>
                    <th>MSSV</th>
                    <th>Họ và tên</th>
                    <th>Số CCCD</th>
                    <th>Lớp</th>
                    <th>Khóa</th>
                    <th>Giới tính</th>
                    <th>Ngày sinh</th>
                    <th>SĐT</th>
                    <th>Trạng thái</th>
                    <th style="text-align:right;">Thao tác</th>
                </tr>
            </thead>
            <tbody>
                @forelse($students as $s)
                <tr>
                    <td style="font-family:var(--font-mono);font-size:13px;font-weight:600;color:var(--primary);">
                        {{ $s->student_code }}
                    </td>
                    <td style="font-weight:600;">
                        <a href="{{ route('tchc-hssv.hssv.students.show', $s) }}" style="text-decoration:none;color:inherit;">
                            {{ $s->full_name }}
                        </a>
                    </td>
                    <td>
                        @if($s->id_number)
                            <span class="font-monospace fw-bold text-primary" style="font-size:12px;">{{ $s->id_number }}</span>
                        @elseif($s->doc_id_card == '1')
                            <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1" style="font-size:10px;">
                                <i class="fa-solid fa-check me-1"></i>Đã nộp bản sao
                            </span>
                        @else
                            <span class="text-muted">—</span>
                        @endif
                    </td>
                    <td>
                        @if($s->studentClass)
                            <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-2 py-1 fw-bold font-monospace">
                                {{ $s->studentClass->code }}
                            </span>
                        @else
                            <span class="badge bg-warning-subtle text-dark border border-warning-subtle px-2 py-1 fw-bold">
                                <i class="fa-solid fa-clock text-warning me-1"></i>Chưa phân lớp
                            </span>
                        @endif
                    </td>
                    <td>
                        <span class="badge bg-light text-dark border">{{ $s->batch?->code }}</span>
                    </td>
                    <td>{{ $s->gender_label }}</td>
                    <td style="font-size:13px;">{{ $s->birth_date?->format('d/m/Y') ?? '—' }}</td>
                    <td style="font-size:13px;">{{ $s->phone ?? '—' }}</td>
                    <td>
                        <span class="status-badge {{ $s->status_color }}">{{ $s->status_label }}</span>
                    </td>
                    <td style="text-align:right;">
                        <div class="d-flex gap-1 justify-end">
                            <a href="{{ route('tchc-hssv.hssv.students.show', $s) }}" class="btn btn-sm btn-info" title="Xem chi tiết"><i class="fa-solid fa-eye"></i></a>
                            <a href="{{ route('tchc-hssv.hssv.students.edit', $s) }}" class="btn btn-sm btn-primary" title="Sửa"><i class="fa-solid fa-pen"></i></a>
                            <form method="POST" action="{{ route('tchc-hssv.hssv.students.destroy', $s) }}" style="display:inline;" onsubmit="return confirm('Bạn có chắc muốn xóa hồ sơ sinh viên {{ $s->full_name }}?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger" title="Xóa"><i class="fa-solid fa-trash"></i></button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="9" class="empty-state py-5">
                        <div class="empty-icon"><i class="fa-solid fa-user-graduate fa-2x text-muted"></i></div>
                        <div class="empty-text mt-2">Chưa có hồ sơ sinh viên nào</div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($students->hasPages())
    <div style="padding:12px 16px;border-top:1px solid var(--glass-border,#e5e7eb);">
        {{ $students->links('pagination::bootstrap-5') }}
    </div>
    @endif
</div>

{{-- MODAL NHẬP EXCEL HÀNG LOẠT --}}
<div id="importModal" style="display:none;position:fixed;top:0;left:0;width:100%;height:100%;background:rgba(0,0,0,0.5);z-index:9999;align-items:center;justify-content:center;">
    <div class="card p-4" style="max-width:550px;width:90%;margin:auto;box-shadow:0 10px 25px rgba(0,0,0,0.2);">
        <div class="d-flex justify-between align-center mb-3 pb-2 border-bottom">
            <h3 style="font-size:16px;font-weight:700;margin:0;color:var(--primary);">
                <i class="fa-solid fa-file-excel me-2 text-success"></i>Nhập Sinh viên Hàng loạt từ Excel
            </h3>
            <button type="button" onclick="document.getElementById('importModal').style.display='none'" style="background:none;border:none;font-size:20px;cursor:pointer;">&times;</button>
        </div>

        <p class="text-muted small mb-3">
            Hỗ trợ nhập nhanh hàng trăm sinh viên cùng lúc vào các lớp (K26T1, K26C1, K26N1...). Hệ thống sẽ tự động đối chiếu lớp, chia họ tên và khởi tạo danh mục giấy tờ.
        </p>

        <div class="card p-3 bg-light border mb-3">
            <div class="d-flex justify-between align-center">
                <div>
                    <div class="fw-bold" style="font-size:13px;">Chưa có file mẫu chuẩn?</div>
                    <small class="text-muted">Tải mẫu Excel đã được định dạng sẵn cột chuẩn</small>
                </div>
                <a href="{{ route('tchc-hssv.hssv.students.template') }}" class="btn btn-sm btn-success">
                    <i class="fa-solid fa-download me-1"></i> Tải file mẫu (.xlsx)
                </a>
            </div>
        </div>

        <form method="POST" action="{{ route('tchc-hssv.hssv.students.import') }}" enctype="multipart/form-data">
            @csrf
            <div class="mb-4">
                <label class="form-label fw-bold">Chọn file Excel / CSV (.xlsx, .xls, .csv) <span class="text-danger">*</span></label>
                <input type="file" name="excel_file" class="form-input" accept=".xlsx,.xls,.csv" required>
            </div>

            <div class="d-flex justify-end gap-2">
                <button type="button" class="btn btn-secondary" onclick="document.getElementById('importModal').style.display='none'">Hủy bỏ</button>
                <button type="submit" class="btn btn-primary fw-bold px-4">
                    <i class="fa-solid fa-upload me-1"></i> Tiến hành Nhập dữ liệu
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
