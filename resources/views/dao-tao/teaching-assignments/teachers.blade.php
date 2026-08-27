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
                    Dữ liệu từ <b>Tổ chức Hành chính</b> · Chọn GV để thêm vào bảng phân công giảng dạy
                </div>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('dao-tao.dt.teaching.index') }}" class="btn btn-secondary" style="font-size:13px;">
                    <i class="fa-solid fa-arrow-left"></i> Phân công GD
                </a>
                <a href="{{ route('tchc-hssv.tchc.staff.index') }}" class="btn btn-outline" style="font-size:13px;">
                    <i class="fa-solid fa-building"></i> Quản lý CB qua TCHC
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
                    <th>Đơn vị</th>
                    <th>Chuyên môn</th>
                    <th style="text-align:center;">Buổi/tuần</th>
                    <th style="width:100px;text-align:center;">Phân công</th>
                </tr>
            </thead>
            <tbody>
                @forelse($allTeachers as $i => $t)
                @php $isSelected = in_array($t->id, $selectedIds); @endphp
                <tr style="{{ $isSelected ? 'background:rgba(46,204,113,0.04);' : '' }}">
                    <td style="text-align:center;">{{ $allTeachers->firstItem() + $i }}</td>
                    <td style="font-weight:600;font-family:var(--font-mono);font-size:11px;">{{ $t->staff_code }}</td>
                    <td style="font-weight:600;">{{ $t->full_name }}</td>
                    <td>
                        <span class="status-badge {{ $t->staff_type === 'co_huu' ? 'status-active' : 'status-warning' }}">
                            {{ $t->staff_type_label }}
                        </span>
                    </td>
                    <td style="font-size:12px;">{{ $t->organization->short_name ?? $t->organization->name ?? '—' }}</td>
                    <td style="font-size:12px;" title="{{ $t->specialization }}">{{ Str::limit($t->specialization, 25) }}</td>
                    <td style="text-align:center;font-weight:600;">{{ $t->weekly_schedules_count }}</td>
                    <td style="text-align:center;">
                        @if($isSelected)
                        <form method="POST" action="{{ route('dao-tao.dt.teaching.remove-from-board') }}" style="display:inline;">
                            @csrf
                            <input type="hidden" name="staff_id" value="{{ $t->id }}">
                            <button type="submit" class="btn btn-danger" style="font-size:11px;padding:4px 10px;" onclick="return confirm('Bỏ GV {{ $t->full_name }} khỏi phân công?')">
                                <i class="fa-solid fa-minus"></i> Bỏ chọn
                            </button>
                        </form>
                        @else
                        <form method="POST" action="{{ route('dao-tao.dt.teaching.add-to-board') }}" style="display:inline;">
                            @csrf
                            <input type="hidden" name="staff_id" value="{{ $t->id }}">
                            <button type="submit" class="btn btn-primary" style="font-size:11px;padding:4px 10px;">
                                <i class="fa-solid fa-plus"></i> Thêm
                            </button>
                        </form>
                        @endif
                    </td>
                </tr>
                @empty
                <tr><td colspan="8" style="text-align:center;padding:40px;color:var(--text-muted);">
                    Chưa có GV. Thêm nhân viên loại "GV cơ hữu" hoặc "GV thỉnh giảng" qua
                    <a href="{{ route('tchc-hssv.tchc.staff.index') }}" style="color:var(--primary);">Tổ chức HC → Nhân viên</a>
                </td></tr>
                @endforelse
            </tbody>
        </table>
        @if($allTeachers->hasPages())
        <div style="padding:12px 22px;">{{ $allTeachers->links() }}</div>
        @endif
    </div>
</div>
@endsection
