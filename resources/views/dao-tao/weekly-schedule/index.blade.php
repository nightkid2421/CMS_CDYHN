@extends('layouts.admin')

@section('title', 'TKB — ' . $studentClass->name)
@section('page-title', 'Thời khóa biểu')

@section('breadcrumb')
    <a href="{{ route('dao-tao.dt.grades.index') }}" style="color:var(--primary);text-decoration:none;font-size:13px;">Dashboard</a>
    <span style="color:var(--text-muted);font-size:13px;"> / TKB / {{ $studentClass->name }}</span>
@endsection

@section('content')
<div style="display:flex;flex-direction:column;gap:16px;">

    {{-- Header --}}
    <div class="card" style="padding:16px 22px;">
        <div class="d-flex justify-between align-center">
            <div>
                <h2 style="margin:0;font-size:18px;font-weight:700;">{{ $studentClass->name }}</h2>
                <div style="color:var(--text-muted);font-size:13px;margin-top:4px;">
                    Tuần {{ $weekStart->format('d/m') }} — {{ $weekStart->copy()->addDays(5)->format('d/m/Y') }}
                </div>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('dao-tao.dt.weekly-schedule.index', [$studentClass, 'week' => $prevWeek]) }}" class="btn btn-secondary" style="font-size:13px;" title="Tuần trước">
                    <i class="fa-solid fa-chevron-left"></i>
                </a>
                <a href="{{ route('dao-tao.dt.weekly-schedule.index', [$studentClass, 'week' => now()->startOfWeek(\Carbon\Carbon::MONDAY)->format('Y-m-d')]) }}" class="btn btn-secondary" style="font-size:13px;">Hôm nay</a>
                <a href="{{ route('dao-tao.dt.weekly-schedule.index', [$studentClass, 'week' => $nextWeek]) }}" class="btn btn-secondary" style="font-size:13px;" title="Tuần sau">
                    <i class="fa-solid fa-chevron-right"></i>
                </a>
                @if($prevWeekHasData)
                <form method="POST" action="{{ route('dao-tao.dt.weekly-schedule.copy-week', $studentClass) }}" style="display:inline;" onsubmit="return confirm('Copy tất cả lịch tuần trước sang tuần này?')">
                    @csrf
                    <input type="hidden" name="from_week" value="{{ $prevWeek }}">
                    <input type="hidden" name="to_week" value="{{ $weekStart->format('Y-m-d') }}">
                    <button type="submit" class="btn btn-primary" style="font-size:13px;">
                        <i class="fa-solid fa-copy"></i> Copy tuần trước
                    </button>
                </form>
                @endif
            </div>
        </div>
    </div>

    @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('warning'))
    <div class="alert alert-warning">⚠️ {{ session('warning') }}</div>
    @endif
    @if(session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    {{-- TKB Grid --}}
    <div class="card p-0" style="overflow-x:auto;">
        <table style="width:100%;border-collapse:collapse;font-size:13px;">
            <thead>
                <tr style="background:var(--bg-secondary);">
                    <th style="padding:12px 16px;width:80px;text-align:center;border-right:var(--border);font-weight:700;">Buổi</th>
                    @foreach($weekDays as $d => $info)
                    <th style="padding:12px 8px;text-align:center;min-width:140px;border-right:var(--border);">
                        <div style="font-weight:700;">{{ $info['label'] }}</div>
                        <div style="font-size:11px;color:var(--text-muted);">{{ $info['date'] }}</div>
                    </th>
                    @endforeach
                </tr>
            </thead>
            <tbody>
                @foreach(['sang' => 'Sáng', 'chieu' => 'Chiều', 'toi' => 'Tối'] as $sessionKey => $sessionLabel)
                <tr style="border-top:var(--border);">
                    <td style="padding:16px 12px;text-align:center;font-weight:700;border-right:var(--border);background:var(--bg-secondary);vertical-align:top;{{ $sessionKey == 'toi' ? 'color:#8e44ad;' : '' }}">
                        {{ $sessionLabel }}
                        @if($sessionKey == 'toi')
                        <div style="font-size:10px;color:var(--text-muted);font-weight:400;">Online</div>
                        @endif
                    </td>
                    @foreach($weekDays as $d => $info)
                    @php $ws = $grid[$sessionKey][$d] ?? null; @endphp
                    <td style="padding:8px;border-right:var(--border);vertical-align:top;min-height:80px;cursor:pointer;transition:background 0.15s;{{ $ws ? '' : 'background:var(--bg-primary);' }}" onclick="{{ $ws ? "openEditModal({$ws->id})" : "openAddModal({$d}, '{$sessionKey}')"}}" title="{{ $ws ? 'Click để sửa/dời' : 'Click để thêm buổi dạy' }}">
                        @if($ws)
                        <div style="background:{{ $ws->lesson_type === 'thuc_hanh' ? 'rgba(46,204,113,0.1)' : ($ws->lesson_type === 'thi' ? 'rgba(231,76,60,0.1)' : 'rgba(52,152,219,0.1)') }};border-radius:8px;padding:10px;border-left:3px solid {{ $ws->lesson_type === 'thuc_hanh' ? '#27ae60' : ($ws->lesson_type === 'thi' ? '#e74c3c' : '#3498db') }};">
                            <div style="font-weight:700;font-size:13px;margin-bottom:4px;">{{ Str::limit($ws->subject->name ?? '', 20) }}</div>
                            @if($ws->teacher)
                            <div style="font-size:12px;color:var(--text-secondary);"><i class="fa-solid fa-user" style="font-size:10px;"></i> {{ $ws->teacher->full_name }}</div>
                            @endif
                            @if($ws->room)
                            <div style="font-size:11px;color:var(--text-muted);"><i class="fa-solid fa-location-dot" style="font-size:10px;"></i> {{ $ws->room }}</div>
                            @endif
                            <div style="font-size:10px;color:var(--text-muted);margin-top:4px;">{{ $ws->lesson_type_label }}</div>
                            @if($ws->external_conflict)
                            <div style="font-size:11px;color:#e67e22;font-weight:600;margin-top:4px;">⚠️ Trùng lịch</div>
                            @endif
                        </div>
                        @else
                        <div style="height:70px;display:flex;align-items:center;justify-content:center;color:var(--text-muted);font-size:24px;opacity:0.3;">
                            <i class="fa-solid fa-plus"></i>
                        </div>
                        @endif
                    </td>
                    @endforeach
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

{{-- Modal: Thêm buổi dạy --}}
<div id="addModal" style="display:none;position:fixed;top:0;left:0;right:0;bottom:0;background:rgba(0,0,0,0.5);z-index:1000;align-items:center;justify-content:center;">
    <div class="card" style="width:420px;max-width:90%;padding:24px;">
        <h3 style="margin:0 0 16px;font-size:16px;font-weight:700;">Thêm buổi dạy</h3>
        <form method="POST" action="{{ route('dao-tao.dt.weekly-schedule.store', $studentClass) }}">
            @csrf
            <input type="hidden" name="week_start_date" value="{{ $weekStart->format('Y-m-d') }}">
            <input type="hidden" name="day_of_week" id="add_day_of_week">
            <input type="hidden" name="session" id="add_session">

            <div style="margin-bottom:12px;">
                <label style="font-size:13px;font-weight:600;">Môn học *</label>
                <select name="subject_id" required style="width:100%;padding:8px;border:var(--border);border-radius:6px;font-size:13px;">
                    <option value="">— Chọn môn —</option>
                    @foreach($subjects as $sub)
                    <option value="{{ $sub->id }}">{{ $sub->name }} ({{ $sub->code }})</option>
                    @endforeach
                </select>
            </div>

            <div style="margin-bottom:12px;">
                <label style="font-size:13px;font-weight:600;">Giảng viên</label>
                <select name="teacher_id" style="width:100%;padding:8px;border:var(--border);border-radius:6px;font-size:13px;">
                    <option value="">— Chưa phân công —</option>
                    @foreach($teachers as $t)
                    <option value="{{ $t->id }}">{{ $t->full_name }} ({{ $t->staff_code }})</option>
                    @endforeach
                </select>
            </div>

            <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;margin-bottom:12px;">
                <div>
                    <label style="font-size:13px;font-weight:600;">Phòng</label>
                    <input type="text" name="room" style="width:100%;padding:8px;border:var(--border);border-radius:6px;font-size:13px;" placeholder="VD: P.201">
                </div>
                <div>
                    <label style="font-size:13px;font-weight:600;">Loại</label>
                    <select name="lesson_type" style="width:100%;padding:8px;border:var(--border);border-radius:6px;font-size:13px;">
                        <option value="ly_thuyet">Lý thuyết</option>
                        <option value="thuc_hanh">Thực hành</option>
                        <option value="thi">Thi</option>
                    </select>
                </div>
            </div>

            <div style="margin-bottom:16px;">
                <label style="font-size:13px;font-weight:600;">Ghi chú</label>
                <input type="text" name="note" style="width:100%;padding:8px;border:var(--border);border-radius:6px;font-size:13px;" placeholder="">
            </div>

            <div class="d-flex gap-2" style="justify-content:flex-end;">
                <button type="button" onclick="closeModal('addModal')" class="btn btn-secondary">Hủy</button>
                <button type="submit" class="btn btn-primary">Thêm</button>
            </div>
        </form>
    </div>
</div>

{{-- Modal: Sửa / Dời / Xóa --}}
@foreach($schedules as $ws)
<div id="editModal{{ $ws->id }}" style="display:none;position:fixed;top:0;left:0;right:0;bottom:0;background:rgba(0,0,0,0.5);z-index:1000;align-items:center;justify-content:center;">
    <div class="card" style="width:440px;max-width:90%;padding:24px;">
        <h3 style="margin:0 0 16px;font-size:16px;font-weight:700;">
            {{ $ws->subject->name ?? '' }} — {{ $ws->day_label }} {{ $ws->session_label }}
        </h3>

        {{-- Tab: Sửa --}}
        <form method="POST" action="{{ route('dao-tao.dt.weekly-schedule.update', $ws) }}">
            @csrf @method('PUT')
            <div style="margin-bottom:12px;">
                <label style="font-size:13px;font-weight:600;">Môn học</label>
                <select name="subject_id" required style="width:100%;padding:8px;border:var(--border);border-radius:6px;font-size:13px;">
                    @foreach($subjects as $sub)
                    <option value="{{ $sub->id }}" {{ $ws->subject_id == $sub->id ? 'selected' : '' }}>{{ $sub->name }}</option>
                    @endforeach
                </select>
            </div>
            <div style="margin-bottom:12px;">
                <label style="font-size:13px;font-weight:600;">Giảng viên</label>
                <select name="teacher_id" style="width:100%;padding:8px;border:var(--border);border-radius:6px;font-size:13px;">
                    <option value="">— Chưa phân công —</option>
                    @foreach($teachers as $t)
                    <option value="{{ $t->id }}" {{ $ws->teacher_id == $t->id ? 'selected' : '' }}>{{ $t->full_name }}</option>
                    @endforeach
                </select>
            </div>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;margin-bottom:12px;">
                <div>
                    <label style="font-size:13px;font-weight:600;">Phòng</label>
                    <input type="text" name="room" value="{{ $ws->room }}" style="width:100%;padding:8px;border:var(--border);border-radius:6px;font-size:13px;">
                </div>
                <div>
                    <label style="font-size:13px;font-weight:600;">Loại</label>
                    <select name="lesson_type" style="width:100%;padding:8px;border:var(--border);border-radius:6px;font-size:13px;">
                        <option value="ly_thuyet" {{ $ws->lesson_type == 'ly_thuyet' ? 'selected' : '' }}>Lý thuyết</option>
                        <option value="thuc_hanh" {{ $ws->lesson_type == 'thuc_hanh' ? 'selected' : '' }}>Thực hành</option>
                        <option value="thi" {{ $ws->lesson_type == 'thi' ? 'selected' : '' }}>Thi</option>
                    </select>
                </div>
            </div>
            <div style="margin-bottom:12px;">
                <label style="font-size:13px;font-weight:600;">Ghi chú</label>
                <input type="text" name="note" value="{{ $ws->note }}" style="width:100%;padding:8px;border:var(--border);border-radius:6px;font-size:13px;">
            </div>
            <button type="submit" class="btn btn-primary" style="width:100%;margin-bottom:8px;">Lưu thay đổi</button>
        </form>

        <hr style="margin:12px 0;border:none;border-top:var(--border);">

        {{-- Dời lịch --}}
        <form method="POST" action="{{ route('dao-tao.dt.weekly-schedule.move', $ws) }}" style="margin-bottom:8px;">
            @csrf
            <label style="font-size:13px;font-weight:600;margin-bottom:6px;display:block;">Dời sang:</label>
            <div class="d-flex gap-2">
                <select name="new_day_of_week" style="flex:1;padding:8px;border:var(--border);border-radius:6px;font-size:13px;">
                    @for($d = 2; $d <= 7; $d++)
                    <option value="{{ $d }}" {{ $ws->day_of_week == $d ? 'selected' : '' }}>{{ match($d) { 2=>'T2', 3=>'T3', 4=>'T4', 5=>'T5', 6=>'T6', 7=>'T7' } }}</option>
                    @endfor
                </select>
                <select name="new_session" style="flex:1;padding:8px;border:var(--border);border-radius:6px;font-size:13px;">
                    <option value="sang" {{ $ws->session == 'sang' ? 'selected' : '' }}>Sáng</option>
                    <option value="chieu" {{ $ws->session == 'chieu' ? 'selected' : '' }}>Chiều</option>
                    <option value="toi" {{ $ws->session == 'toi' ? 'selected' : '' }}>Tối</option>
                </select>
                <button type="submit" class="btn btn-warning" style="font-size:13px;">Dời</button>
            </div>
        </form>

        {{-- Xóa --}}
        <div class="d-flex gap-2" style="justify-content:space-between;margin-top:12px;">
            <form method="POST" action="{{ route('dao-tao.dt.weekly-schedule.destroy', $ws) }}" onsubmit="return confirm('Xóa buổi dạy này?')">
                @csrf @method('DELETE')
                <button type="submit" class="btn btn-danger" style="font-size:13px;"><i class="fa-solid fa-trash"></i> Xóa</button>
            </form>
            <button type="button" onclick="closeModal('editModal{{ $ws->id }}')" class="btn btn-secondary" style="font-size:13px;">Đóng</button>
        </div>
    </div>
</div>
@endforeach
@endsection

@push('scripts')
<script>
function openAddModal(day, session) {
    document.getElementById('add_day_of_week').value = day;
    document.getElementById('add_session').value = session;
    document.getElementById('addModal').style.display = 'flex';
}
function openEditModal(id) {
    document.getElementById('editModal' + id).style.display = 'flex';
}
function closeModal(id) {
    document.getElementById(id).style.display = 'none';
}
// Close on backdrop click
document.addEventListener('click', function(e) {
    if (e.target.style && e.target.style.position === 'fixed' && e.target.style.zIndex === '1000') {
        e.target.style.display = 'none';
    }
});
</script>
@endpush
