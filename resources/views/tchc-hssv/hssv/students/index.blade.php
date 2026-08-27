@extends('layouts.admin')
@section('title', 'Danh sách sinh viên')
@section('page-title', 'Hồ sơ sinh viên')

@section('breadcrumb')
    <a href="{{ route('dashboard') }}">Dashboard</a><span class="separator">/</span>
    <span>TCHC-HSSV</span><span class="separator">/</span>
    <span>Sinh viên</span>
@endsection

@section('content')
<div class="page-header d-flex justify-between align-center">
    <div>
        <h1 class="page-title">Hồ sơ sinh viên</h1>
        <p class="page-subtitle">Quản lý hồ sơ sinh viên, học viên (HSSV-01)</p>
    </div>
    <a href="{{ route('tchc-hssv.hssv.students.create') }}" class="btn btn-primary"><i class="fa-solid fa-plus"></i> Thêm SV</a>
</div>

<div class="d-flex gap-4 flex-wrap" style="margin-bottom:24px;">
    <div class="card" style="flex:1;min-width:140px;padding:16px;">
        <div style="font-size:12px;color:var(--text-muted);">Tổng cộng</div>
        <div style="font-size:24px;font-weight:700;color:var(--primary);">{{ $stats['total'] }}</div>
    </div>
    <div class="card" style="flex:1;min-width:140px;padding:16px;">
        <div style="font-size:12px;color:var(--text-muted);">Đang học</div>
        <div style="font-size:24px;font-weight:700;color:var(--success);">{{ $stats['dang_hoc'] }}</div>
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

<div class="card" style="padding:16px;margin-bottom:20px;">
    <form method="GET" class="d-flex gap-4 align-center flex-wrap">
        <input type="text" name="search" class="form-input" style="max-width:280px;" placeholder="🔍 Tìm MSSV, tên, SĐT, email..." value="{{ request('search') }}">
        <select name="status" class="form-select" style="max-width:160px;">
            <option value="">— Trạng thái —</option>
            @foreach(['dang_hoc' => 'Đang học', 'bao_luu' => 'Bảo lưu', 'thoi_hoc' => 'Thôi học', 'dinh_chi' => 'Đình chỉ', 'tot_nghiep' => 'Tốt nghiệp'] as $val => $label)
            <option value="{{ $val }}" {{ request('status') == $val ? 'selected' : '' }}>{{ $label }}</option>
            @endforeach
        </select>
        <button type="submit" class="btn btn-primary btn-sm"><i class="fa-solid fa-filter"></i> Lọc</button>
        @if(request()->hasAny(['search','status']))
        <a href="{{ route('tchc-hssv.hssv.students.index') }}" class="btn btn-secondary btn-sm"><i class="fa-solid fa-xmark"></i> Xóa lọc</a>
        @endif
    </form>
</div>

<div class="card p-0" style="overflow:hidden;">
    <div style="overflow-x:auto;">
        <table class="data-table">
            <thead><tr><th>MSSV</th><th>Họ tên</th><th>Giới tính</th><th>Ngày sinh</th><th>SĐT</th><th>Trạng thái</th><th style="text-align:right;">Thao tác</th></tr></thead>
            <tbody>
                @forelse($students as $s)
                <tr>
                    <td style="font-family:var(--font-mono);font-size:13px;font-weight:600;">{{ $s->student_code }}</td>
                    <td style="font-weight:600;">{{ $s->full_name }}</td>
                    <td>{{ $s->gender_label }}</td>
                    <td style="font-size:13px;">{{ $s->birth_date?->format('d/m/Y') ?? '—' }}</td>
                    <td style="font-size:13px;">{{ $s->phone ?? '—' }}</td>
                    <td><span class="status-badge {{ $s->status_color }}">● {{ $s->status_label }}</span></td>
                    <td style="text-align:right;">
                        <div class="d-flex gap-2 justify-end">
                            <a href="{{ route('tchc-hssv.hssv.students.show', $s) }}" class="btn btn-sm btn-info"><i class="fa-solid fa-eye"></i></a>
                            <a href="{{ route('tchc-hssv.hssv.students.edit', $s) }}" class="btn btn-sm btn-primary"><i class="fa-solid fa-pen"></i></a>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="empty-state"><div class="empty-icon">🎓</div><div class="empty-text">Chưa có sinh viên nào</div></td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
<div style="margin-top:16px;display:flex;justify-content:center;">{{ $students->links() }}</div>
@endsection
