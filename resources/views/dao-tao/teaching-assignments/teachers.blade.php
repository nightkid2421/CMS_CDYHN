@extends('layouts.admin')

@section('title', 'Danh sách Giảng viên')
@section('page-title', 'Giảng viên')

@section('content')
<div style="display:flex;flex-direction:column;gap:16px;">

    <div class="card" style="padding:16px 22px;">
        <div class="d-flex justify-between align-center">
            <div>
                <h2 style="margin:0;font-size:18px;font-weight:700;">Danh sách Giảng viên</h2>
                <div style="color:var(--text-muted);font-size:13px;margin-top:4px;">
                    Dữ liệu lấy từ <b>Tổ chức Hành chính</b> — loại "GV cơ hữu" và "GV thỉnh giảng"
                </div>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('dao-tao.dt.teaching.index') }}" class="btn btn-secondary" style="font-size:13px;">
                    <i class="fa-solid fa-arrow-left"></i> Phân công GD
                </a>
                <a href="{{ route('tchc-hssv.tchc.staff.index') }}" class="btn btn-primary" style="font-size:13px;">
                    <i class="fa-solid fa-user-plus"></i> Quản lý qua TCHC
                </a>
            </div>
        </div>
    </div>

    <div class="card p-0">
        <table class="data-table">
            <thead>
                <tr>
                    <th style="width:40px;text-align:center;">#</th>
                    <th>Mã CB</th>
                    <th>Họ tên</th>
                    <th>Loại</th>
                    <th>SĐT</th>
                    <th>Email</th>
                    <th>Đơn vị</th>
                    <th>Chuyên môn</th>
                    <th style="text-align:center;">Buổi/tuần</th>
                    <th>Trạng thái</th>
                </tr>
            </thead>
            <tbody>
                @forelse($teachers as $i => $t)
                <tr>
                    <td style="text-align:center;">{{ $teachers->firstItem() + $i }}</td>
                    <td style="font-weight:600;font-family:var(--font-mono);font-size:11px;">{{ $t->staff_code }}</td>
                    <td style="font-weight:600;">{{ $t->full_name }}</td>
                    <td>
                        <span class="status-badge {{ $t->staff_type === 'co_huu' ? 'status-active' : 'status-warning' }}">
                            {{ $t->staff_type_label }}
                        </span>
                    </td>
                    <td>{{ $t->phone }}</td>
                    <td style="font-size:12px;">{{ $t->email }}</td>
                    <td style="font-size:12px;">{{ $t->organization->short_name ?? $t->organization->name ?? '—' }}</td>
                    <td style="font-size:12px;">{{ Str::limit($t->specialization, 30) }}</td>
                    <td style="text-align:center;font-weight:600;">{{ $t->weekly_schedules_count }}</td>
                    <td>
                        <span class="status-badge {{ $t->status === 'dang_lam' ? 'status-active' : 'status-inactive' }}">
                            {{ $t->status_label }}
                        </span>
                    </td>
                </tr>
                @empty
                <tr><td colspan="10" style="text-align:center;padding:40px;color:var(--text-muted);">
                    Chưa có GV. Thêm nhân viên loại "GV cơ hữu" hoặc "GV thỉnh giảng" qua
                    <a href="{{ route('tchc-hssv.tchc.staff.index') }}" style="color:var(--primary);">Tổ chức HC → Nhân viên</a>
                </td></tr>
                @endforelse
            </tbody>
        </table>
        @if($teachers->hasPages())
        <div style="padding:12px 22px;">{{ $teachers->links() }}</div>
        @endif
    </div>
</div>
@endsection
