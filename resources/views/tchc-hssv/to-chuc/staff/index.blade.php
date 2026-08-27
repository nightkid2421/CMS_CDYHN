@extends('layouts.admin')
@section('title', 'Danh sách cán bộ')
@section('page-title', 'Hồ sơ cán bộ')

@section('breadcrumb')
    <a href="{{ route('dashboard') }}">Dashboard</a>
    <span class="separator">/</span>
    <span>Hành chính</span>
    <span class="separator">/</span>
    <span>Nhân viên</span>
@endsection

@section('content')
<div class="page-header d-flex justify-between align-center">
    <div>
        <h1 class="page-title">Quản lý Nhân viên</h1>
        <p class="page-subtitle">Tổng quan nhân sự, giảng viên, cán bộ trường</p>
    </div>
    <a href="{{ route('tchc-hssv.tchc.staff.create') }}" class="btn btn-primary">
        <i class="fa-solid fa-plus"></i> Thêm cán bộ
    </a>
</div>

{{-- ── STATS CARDS ── --}}
<div class="d-flex gap-4 flex-wrap" style="margin-bottom:20px;">
    <div class="card" style="flex:1;min-width:110px;padding:16px;text-align:center;">
        <div style="font-size:11px;color:var(--text-muted);">Tổng nhân sự</div>
        <div style="font-size:28px;font-weight:700;color:var(--primary);">{{ $stats['total'] }}</div>
    </div>
    <div class="card" style="flex:1;min-width:110px;padding:16px;text-align:center;">
        <div style="font-size:11px;color:var(--text-muted);">Đang làm</div>
        <div style="font-size:28px;font-weight:700;color:var(--success);">{{ $stats['active'] }}</div>
    </div>
    <div class="card" style="flex:1;min-width:110px;padding:16px;text-align:center;">
        <div style="font-size:11px;color:var(--text-muted);">GV cơ hữu</div>
        <div style="font-size:28px;font-weight:700;color:#5856D6;">{{ $stats['co_huu'] }}</div>
    </div>
    <div class="card" style="flex:1;min-width:110px;padding:16px;text-align:center;">
        <div style="font-size:11px;color:var(--text-muted);">GV thỉnh giảng</div>
        <div style="font-size:28px;font-weight:700;color:#FF9500;">{{ $stats['thinh_giang'] }}</div>
    </div>
    <div class="card" style="flex:1;min-width:110px;padding:16px;text-align:center;">
        <div style="font-size:11px;color:var(--text-muted);">CB nhân viên</div>
        <div style="font-size:28px;font-weight:700;color:#007AFF;">{{ $stats['nhan_vien'] }}</div>
    </div>
    <div class="card" style="flex:1;min-width:110px;padding:16px;text-align:center;">
        <div style="font-size:11px;color:var(--text-muted);">Nghỉ việc</div>
        <div style="font-size:28px;font-weight:700;color:var(--danger);">{{ $stats['nghi_viec'] }}</div>
    </div>
</div>

{{-- ── TỔNG QUAN CHI TIẾT ── --}}
<div class="d-flex gap-4 flex-wrap" style="margin-bottom:20px;">
    {{-- Phân bố theo Đơn vị --}}
    <div class="card" style="flex:1;min-width:280px;padding:20px;">
        <h3 style="font-size:14px;font-weight:600;margin-bottom:14px;">
            <i class="fa-solid fa-sitemap" style="color:var(--primary);margin-right:6px;"></i>Phân bố theo Đơn vị
        </h3>
        @forelse($byOrganization as $org)
        @php $pct = $stats['active'] > 0 ? round($org['total'] / $stats['active'] * 100, 1) : 0; @endphp
        <div style="display:flex;align-items:center;gap:8px;margin-bottom:5px;">
            <span style="width:130px;font-size:12px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;" title="{{ $org['name'] }}">{{ $org['name'] }}</span>
            <div style="flex:1;background:var(--glass-bg);border-radius:20px;height:18px;overflow:hidden;">
                <div style="background:linear-gradient(90deg,#007AFF,#5AC8FA);height:100%;width:{{ $pct }}%;border-radius:20px;min-width:2px;"></div>
            </div>
            <span style="font-size:11px;width:55px;text-align:right;font-weight:600;">{{ $org['total'] }} ({{ $pct }}%)</span>
        </div>
        @empty
        <p style="color:var(--text-muted);font-size:13px;text-align:center;">Chưa có dữ liệu</p>
        @endforelse
    </div>

    {{-- Phân bố Giới tính & Trình độ --}}
    <div class="card" style="flex:1;min-width:280px;padding:20px;">
        <h3 style="font-size:14px;font-weight:600;margin-bottom:14px;">
            <i class="fa-solid fa-chart-pie" style="color:#AF52DE;margin-right:6px;"></i>Giới tính & Trình độ
        </h3>
        {{-- Giới tính --}}
        <div style="margin-bottom:14px;">
            <div style="font-size:12px;color:var(--text-muted);margin-bottom:6px;">Giới tính</div>
            @php $totalGender = $byGender['male'] + $byGender['female']; @endphp
            @if($totalGender > 0)
            <div style="display:flex;gap:12px;align-items:center;">
                <div style="flex:1;display:flex;border-radius:20px;overflow:hidden;height:24px;">
                    <div style="background:#007AFF;width:{{ round($byGender['male']/$totalGender*100) }}%;display:flex;align-items:center;justify-content:center;color:white;font-size:11px;font-weight:600;">
                        {{ $byGender['male'] > 0 ? $byGender['male'] : '' }}
                    </div>
                    <div style="background:#FF2D55;width:{{ round($byGender['female']/$totalGender*100) }}%;display:flex;align-items:center;justify-content:center;color:white;font-size:11px;font-weight:600;">
                        {{ $byGender['female'] > 0 ? $byGender['female'] : '' }}
                    </div>
                </div>
            </div>
            <div style="display:flex;gap:16px;margin-top:4px;font-size:11px;color:var(--text-muted);">
                <span><span style="display:inline-block;width:8px;height:8px;border-radius:50%;background:#007AFF;margin-right:4px;"></span>Nam: {{ $byGender['male'] }}</span>
                <span><span style="display:inline-block;width:8px;height:8px;border-radius:50%;background:#FF2D55;margin-right:4px;"></span>Nữ: {{ $byGender['female'] }}</span>
            </div>
            @else
            <p style="color:var(--text-muted);font-size:12px;">Chưa có dữ liệu</p>
            @endif
        </div>
        {{-- Trình độ --}}
        <div>
            <div style="font-size:12px;color:var(--text-muted);margin-bottom:6px;">Trình độ học vấn</div>
            @forelse($byEducation as $edu)
            <div style="display:flex;justify-content:space-between;align-items:center;padding:3px 0;font-size:13px;">
                <span>{{ $edu->education_level }}</span>
                <span style="font-weight:600;color:var(--primary);">{{ $edu->total }}</span>
            </div>
            @empty
            <p style="color:var(--text-muted);font-size:12px;">Chưa cập nhật</p>
            @endforelse
        </div>
    </div>

    {{-- HĐ sắp hết hạn --}}
    <div class="card" style="flex:1;min-width:280px;padding:20px;">
        <h3 style="font-size:14px;font-weight:600;margin-bottom:14px;">
            <i class="fa-solid fa-triangle-exclamation" style="color:var(--danger);margin-right:6px;"></i>HĐ sắp hết hạn (30 ngày)
        </h3>
        @forelse($expiringContracts as $ec)
        <div style="padding:8px 10px;background:var(--glass-bg-hover,#f8f9fa);border-radius:8px;margin-bottom:6px;border-left:3px solid var(--danger);">
            <div style="font-weight:600;font-size:13px;">{{ $ec->staff?->full_name ?? '—' }}</div>
            <div style="font-size:11px;color:var(--text-muted);">
                {{ $ec->type_label ?? $ec->type }} · HH: <strong style="color:var(--danger);">{{ $ec->end_date?->format('d/m/Y') }}</strong>
                · còn {{ $ec->end_date?->diffInDays(now()) }} ngày
            </div>
        </div>
        @empty
        <div style="text-align:center;padding:20px;">
            <div style="font-size:32px;margin-bottom:6px;">✅</div>
            <p style="color:var(--text-muted);font-size:12px;">Không có HĐ sắp hết hạn</p>
        </div>
        @endforelse
    </div>
</div>

{{-- ── FILTERS ── --}}
<div class="card" style="padding:16px;margin-bottom:20px;">
    <form method="GET" class="d-flex gap-4 align-center flex-wrap">
        <input type="text" name="search" class="form-input" style="max-width:280px;"
               placeholder="🔍 Tìm theo tên, mã CB, SĐT, email..."
               value="{{ request('search') }}">
        <select name="status" class="form-select" style="max-width:160px;">
            <option value="">— Trạng thái —</option>
            <option value="dang_lam" {{ request('status') == 'dang_lam' ? 'selected' : '' }}>Đang làm</option>
            <option value="nghi_viec" {{ request('status') == 'nghi_viec' ? 'selected' : '' }}>Nghỉ việc</option>
            <option value="nghi_huu" {{ request('status') == 'nghi_huu' ? 'selected' : '' }}>Nghỉ hưu</option>
            <option value="luu_tru" {{ request('status') == 'luu_tru' ? 'selected' : '' }}>Lưu trữ</option>
        </select>
        <select name="staff_type" class="form-select" style="max-width:160px;">
            <option value="">— Loại nhân sự —</option>
            <option value="co_huu" {{ request('staff_type') == 'co_huu' ? 'selected' : '' }}>GV cơ hữu</option>
            <option value="thinh_giang" {{ request('staff_type') == 'thinh_giang' ? 'selected' : '' }}>GV thỉnh giảng</option>
            <option value="nhan_vien" {{ request('staff_type') == 'nhan_vien' ? 'selected' : '' }}>CB nhân viên</option>
        </select>
        <select name="organization_id" class="form-select" style="max-width:220px;">
            <option value="">— Đơn vị —</option>
            @foreach($organizations as $org)
            <option value="{{ $org->id }}" {{ request('organization_id') == $org->id ? 'selected' : '' }}>
                {{ $org->name }}
            </option>
            @endforeach
        </select>
        <button type="submit" class="btn btn-primary btn-sm"><i class="fa-solid fa-filter"></i> Lọc</button>
        @if(request()->hasAny(['search','status','staff_type','organization_id']))
        <a href="{{ route('tchc-hssv.tchc.staff.index') }}" class="btn btn-secondary btn-sm">
            <i class="fa-solid fa-xmark"></i> Xóa lọc
        </a>
        @endif
    </form>
</div>

{{-- ── STAFF TABLE ── --}}
<div class="card p-0" style="overflow:hidden;">
    <div style="overflow-x:auto;">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Mã CB</th>
                    <th>Họ tên</th>
                    <th>Loại</th>
                    <th>Đơn vị</th>
                    <th>Chức vụ</th>
                    <th>SĐT</th>
                    <th>Trạng thái</th>
                    <th style="text-align:right;">Thao tác</th>
                </tr>
            </thead>
            <tbody>
                @forelse($staff as $s)
                <tr>
                    <td style="font-family:var(--font-mono);font-size:13px;font-weight:600;">{{ $s->staff_code }}</td>
                    <td style="font-weight:600;">{{ $s->full_name }}</td>
                    <td>
                        @if($s->staff_type === 'co_huu')
                            <span class="status-badge" style="background:#5856D620;color:#5856D6;">GV cơ hữu</span>
                        @elseif($s->staff_type === 'thinh_giang')
                            <span class="status-badge" style="background:#FF950020;color:#FF9500;">GV thỉnh giảng</span>
                        @else
                            <span class="status-badge" style="background:#007AFF20;color:#007AFF;">CB nhân viên</span>
                        @endif
                    </td>
                    <td>{{ $s->organization?->name ?? '—' }}</td>
                    <td>{{ $s->position?->name ?? '—' }}</td>
                    <td style="font-size:13px;">{{ $s->phone ?? '—' }}</td>
                    <td>
                        @if($s->status === 'dang_lam')
                            <span class="status-badge status-active">● Đang làm</span>
                        @elseif($s->status === 'nghi_viec')
                            <span class="status-badge status-danger">● Nghỉ việc</span>
                        @elseif($s->status === 'nghi_huu')
                            <span class="status-badge status-warning">● Nghỉ hưu</span>
                        @else
                            <span class="status-badge status-disabled">● Lưu trữ</span>
                        @endif
                    </td>
                    <td style="text-align:right;">
                        <div class="d-flex gap-2 justify-end">
                            <a href="{{ route('tchc-hssv.tchc.staff.show', $s) }}" class="btn btn-sm btn-info" title="Xem">
                                <i class="fa-solid fa-eye"></i>
                            </a>
                            <a href="{{ route('tchc-hssv.tchc.staff.edit', $s) }}" class="btn btn-sm btn-primary" title="Sửa">
                                <i class="fa-solid fa-pen"></i>
                            </a>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="empty-state">
                        <div class="empty-icon">👤</div>
                        <div class="empty-text">Chưa có cán bộ nào</div>
                        <a href="{{ route('tchc-hssv.tchc.staff.create') }}" class="btn btn-primary btn-sm" style="margin-top:12px;">
                            <i class="fa-solid fa-plus"></i> Thêm cán bộ đầu tiên
                        </a>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- Pagination --}}
<div style="margin-top:16px;display:flex;justify-content:center;">
    {{ $staff->links() }}
</div>
@endsection
