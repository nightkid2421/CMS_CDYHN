@extends('layouts.admin')

@section('title', 'Phân công giảng dạy')
@section('page-title', 'Phân công giảng dạy')

@push('styles')
<style>
/* ═══ BẢNG PHÂN CÔNG GD — kiểu Excel lịch trực ═══ */
.pcgd-wrap { overflow-x:auto; border-radius:10px; border:1px solid #d0d5dd; }
.pcgd { width:100%; border-collapse:collapse; font-size:13px; }

/* Header vàng */
.pcgd thead th {
    background:#f9c835; color:#333; font-weight:700; text-align:center;
    padding:10px 8px; border:1px solid #ddb21e;
}
.pcgd thead th.th-stt { width:32px; }
.pcgd thead th.th-gv { min-width:180px; text-align:left; padding-left:12px; position:sticky; left:0; z-index:6; background:#f9c835; }
.pcgd thead th.th-s { width:22px; background:#f9c835; }
.pcgd thead th.th-day { min-width:110px; }
.pcgd thead th.th-today { background:#2980b9 !important; color:#fff !important; border-color:#1a6da0 !important; }

/* Body */
.pcgd td { border:1px solid #dde1e6; vertical-align:middle; }

/* STT */
.td-stt { text-align:center; font-weight:700; font-size:13px; color:#555; background:#f7f8fa; width:32px; padding:0 4px; }

/* GV info — sát lại */
.td-gv {
    padding:6px 10px; position:sticky; left:0; z-index:3; background:#fff;
    border-right:2px solid #c8cdd3 !important; min-width:180px; max-width:200px;
}
.gv-name { font-weight:800; font-size:12px; text-transform:uppercase; color:#1a1a2e; line-height:1.3; }
.gv-email { font-size:10.5px; color:#6b7280; line-height:1.3; }
.gv-phone { font-size:10.5px; color:#6b7280; line-height:1.3; }

/* Cột S/C/T */
.td-session {
    width:22px; text-align:center; font-weight:700; font-style:italic; font-size:13px;
    padding:0; background:#f7f8fa;
}
.td-session.ss { color:#2563eb; }
.td-session.sc { color:#d97706; }
.td-session.st { color:#7c3aed; }

/* Ô data — cao hơn */
.td-data {
    padding:4px 5px; cursor:pointer; transition:background .12s;
    min-height:42px; height:42px; text-align:center;
}
.td-data:hover { background:#eef4ff; }
.td-today { background:#f0f7ff !important; }
.td-data:hover.td-today { background:#dbeafe !important; }

/* Entry badge — kín ô */
.eb { display:block; padding:3px 6px; border-radius:5px; font-size:11px; line-height:1.3; text-align:left; width:100%; box-sizing:border-box; }
.eb-lt { background:#dbeafe; color:#1e40af; border:1px solid #93c5fd; }
.eb-th { background:#d1fae5; color:#065f46; border:1px solid #6ee7b7; }
.eb-thi { background:#fee2e2; color:#991b1b; border:1px solid #fca5a5; }
.eb-note { background:#fef3c7; color:#92400e; border:1px solid #fcd34d; }
.eb-name { font-weight:700; font-size:11px; overflow:hidden; text-overflow:ellipsis; white-space:nowrap; }
.eb-sub { font-size:10px; opacity:.8; overflow:hidden; text-overflow:ellipsis; white-space:nowrap; }

/* Dấu + khi hover */
.add-plus { opacity:0; font-size:18px; color:#94a3b8; transition:opacity .12s; line-height:1; }
.td-data:hover .add-plus { opacity:.7; }

/* Hàng cuối mỗi GV - border dày */
.row-last td { border-bottom:2px solid #c8cdd3 !important; }

/* ═══ LEGEND ═══ */
.legend { display:flex; gap:20px; font-size:12px; color:#6b7280; padding:8px 8px 0; flex-wrap:wrap; align-items:center; }
.legend-item { display:flex; align-items:center; gap:5px; }
.lg-lt { display:inline-block; width:28px; height:16px; border-radius:4px; background:#dbeafe; border:1px solid #93c5fd; }
.lg-th { display:inline-block; width:28px; height:16px; border-radius:4px; background:#d1fae5; border:1px solid #6ee7b7; }
.lg-thi { display:inline-block; width:28px; height:16px; border-radius:4px; background:#fee2e2; border:1px solid #fca5a5; }

/* ═══ MODAL ═══ */
.mo-bg { display:none; position:fixed; inset:0; background:rgba(15,23,42,0.55); backdrop-filter:blur(4px); z-index:1000; align-items:center; justify-content:center; }
.mo-bg.show { display:flex; }
.mo-box {
    background:#fff; border-radius:16px; padding:28px 30px; width:440px; max-width:92vw;
    box-shadow:0 25px 50px rgba(0,0,0,0.2); animation:moIn .2s ease;
}
[data-theme="dark"] .mo-box { background:var(--bg-primary); }
@keyframes moIn { from{opacity:0;transform:translateY(-16px) scale(.97)} to{opacity:1;transform:none} }
.mo-title { margin:0 0 20px; font-size:17px; font-weight:800; display:flex; align-items:center; gap:10px; }
.mo-badge { font-size:11px; font-weight:600; padding:4px 12px; border-radius:20px; background:linear-gradient(135deg,#3b82f6,#2563eb); color:#fff; }
.mo-label { display:block; font-size:11px; font-weight:700; color:#6b7280; text-transform:uppercase; letter-spacing:.5px; margin-bottom:5px; }
.mo-input, .mo-select {
    width:100%; padding:10px 14px; border:1.5px solid #d1d5db; border-radius:10px;
    font-size:13px; background:#f9fafb; color:#1a1a2e; outline:none; transition:border-color .2s, box-shadow .2s;
}
[data-theme="dark"] .mo-input, [data-theme="dark"] .mo-select { background:var(--bg-secondary); color:var(--text-primary); border-color:var(--border-light); }
.mo-input:focus, .mo-select:focus { border-color:#3b82f6; box-shadow:0 0 0 3px rgba(59,130,246,0.12); }
.mo-field { margin-bottom:16px; }
.mo-row { display:grid; grid-template-columns:1fr 1fr; gap:14px; }
.mo-btns { display:flex; gap:10px; justify-content:flex-end; margin-top:22px; padding-top:16px; border-top:1px solid #e5e7eb; }
.mo-btn-del { margin-right:auto; background:none; border:1.5px solid #ef4444; color:#ef4444; padding:9px 16px; border-radius:10px; font-size:13px; font-weight:600; cursor:pointer; transition:all .15s; }
.mo-btn-del:hover { background:#ef4444; color:#fff; }
.mo-btn-cancel { background:#f3f4f6; border:1px solid #d1d5db; color:#374151; padding:9px 20px; border-radius:10px; font-size:13px; font-weight:600; cursor:pointer; }
.mo-btn-ok { background:linear-gradient(135deg,#3b82f6,#2563eb); border:none; color:#fff; padding:9px 24px; border-radius:10px; font-size:13px; font-weight:700; cursor:pointer; box-shadow:0 4px 12px rgba(37,99,235,0.25); transition:all .15s; }
.mo-btn-ok:hover { box-shadow:0 6px 20px rgba(37,99,235,0.35); transform:translateY(-1px); }
</style>
@endpush

@section('content')
<div style="display:flex;flex-direction:column;gap:16px;">

    {{-- Flash messages --}}
    @if(session('success'))
    <div style="padding:12px 18px;border-radius:8px;background:#d1fae5;color:#065f46;border:1px solid #6ee7b7;font-size:13px;">
        <i class="fa-solid fa-check-circle"></i> {{ session('success') }}
    </div>
    @endif
    @if(session('error'))
    <div style="padding:12px 18px;border-radius:8px;background:#fee2e2;color:#991b1b;border:1px solid #fca5a5;font-size:13px;">
        <i class="fa-solid fa-exclamation-circle"></i> {{ session('error') }}
    </div>
    @endif
    @if(session('warning'))
    <div style="padding:12px 18px;border-radius:8px;background:#fef3c7;color:#92400e;border:1px solid #fcd34d;font-size:13px;">
        <i class="fa-solid fa-triangle-exclamation"></i> {{ session('warning') }}
    </div>
    @endif
    @if($errors->any())
    <div style="padding:12px 18px;border-radius:8px;background:#fee2e2;color:#991b1b;border:1px solid #fca5a5;font-size:13px;">
        <i class="fa-solid fa-exclamation-circle"></i>
        @foreach($errors->all() as $err) {{ $err }}<br>@endforeach
    </div>
    @endif

    {{-- Header --}}
    <div class="card" style="padding:16px 22px;">
        <div class="d-flex justify-between align-center">
            <div>
                <h2 style="margin:0;font-size:18px;font-weight:700;">Phân công giảng dạy</h2>
                <div style="color:var(--text-muted);font-size:13px;margin-top:4px;">
                    Tuần {{ $weekStart->format('d/m') }} — {{ $weekEnd->format('d/m/Y') }} ·
                    {{ $teachers->count() }} giảng viên ·
                    {{ $schedules->count() }} buổi dạy ·
                    {{ $matrixFilled ?? 0 }} hiển thị
                </div>
            </div>
            <div class="d-flex gap-2">
                <a href="?week={{ $prevWeek }}" class="btn btn-secondary" style="font-size:13px;"><i class="fa-solid fa-chevron-left"></i></a>
                <a href="?week={{ now()->startOfWeek(\Carbon\Carbon::MONDAY)->format('Y-m-d') }}" class="btn btn-secondary" style="font-size:13px;">Tuần này</a>
                <a href="?week={{ $nextWeek }}" class="btn btn-secondary" style="font-size:13px;"><i class="fa-solid fa-chevron-right"></i></a>
                <a href="{{ route('dao-tao.dt.teaching.teachers') }}" class="btn btn-primary" style="font-size:13px;">
                    <i class="fa-solid fa-user-plus"></i> DS Giảng viên
                </a>
            </div>
        </div>
    </div>

    @if($teachers->isEmpty())
    <div class="card" style="text-align:center;padding:48px;">
        <div style="font-size:40px;margin-bottom:16px;">📋</div>
        <div style="font-size:16px;font-weight:700;margin-bottom:8px;">Chưa có giảng viên nào</div>
        <div style="color:var(--text-muted);font-size:13px;margin-bottom:20px;">
            Bấm <b>"DS Giảng viên"</b> để chọn giảng viên từ TCHC vào bảng phân công.
        </div>
        <a href="{{ route('dao-tao.dt.teaching.teachers') }}" class="btn btn-primary">
            <i class="fa-solid fa-user-plus"></i> Chọn Giảng viên
        </a>
    </div>
    @else
    {{-- DEBUG: hiện dữ liệu lịch đã lưu --}}
    @if($schedules->count() > 0 && ($matrixFilled ?? 0) == 0)
    <div style="padding:12px 18px;border-radius:8px;background:#fef3c7;color:#92400e;border:1px solid #fcd34d;font-size:12px;">
        <b>⚠ Debug:</b> Có {{ $schedules->count() }} lịch trong DB nhưng {{ $matrixFilled ?? 0 }} hiển thị. Chi tiết:
        <table style="width:100%;font-size:11px;margin-top:6px;border-collapse:collapse;">
            <tr style="background:#fcd34d;"><th>ID</th><th>teacher_id</th><th>day</th><th>session</th><th>subject_id</th><th>note</th></tr>
            @foreach($schedules as $s)
            <tr><td>{{ $s->id }}</td><td>{{ $s->teacher_id }}</td><td>{{ $s->day_of_week }} ({{ gettype($s->day_of_week) }})</td><td>{{ $s->session }}</td><td>{{ $s->subject_id ?? 'NULL' }}</td><td>{{ $s->note ?? '-' }}</td></tr>
            @endforeach
        </table>
        <div style="margin-top:4px;">Teacher IDs trong matrix: {{ implode(', ', array_keys($matrix)) }}</div>
    </div>
    @endif
    <div class="pcgd-wrap">
        <table class="pcgd">
            <thead>
                <tr>
                    <th class="th-stt">#</th>
                    <th class="th-gv">Họ và tên</th>
                    <th class="th-s"></th>
                    @foreach($weekDays as $d => $day)
                    <th class="th-day {{ $day['isToday'] ? 'th-today' : '' }}">
                        {{ $day['label'] }}<br><span style="font-size:11px;font-weight:500;">{{ $day['date'] }}</span>
                    </th>
                    @endforeach
                </tr>
            </thead>
            <tbody>
                @foreach($teachers as $idx => $t)
                    @foreach(['sang' => 'S', 'chieu' => 'C', 'toi' => 'T'] as $sKey => $sLabel)
                    <tr class="{{ $sKey === 'toi' ? 'row-last' : '' }}">
                        @if($sKey === 'sang')
                        <td class="td-stt" rowspan="3">{{ $idx + 1 }}</td>
                        <td class="td-gv" rowspan="3">
                            <div class="gv-name">{{ $t->full_name }}</div>
                            <div class="gv-email">{{ $t->email ?: '' }}</div>
                            <div class="gv-phone">{{ $t->phone ?: '' }}</div>
                        </td>
                        @endif
                        <td class="td-session {{ $sKey === 'sang' ? 'ss' : ($sKey === 'chieu' ? 'sc' : 'st') }}">{{ $sLabel }}</td>
                        @foreach($weekDays as $d => $day)
                        @php $ws = $matrix[$t->id][$d][$sKey] ?? null; @endphp
                        <td class="td-data {{ $day['isToday'] ? 'td-today' : '' }}"
                            onclick="openSlot({{ $t->id }},{{ $d }},'{{ $sKey }}',{{ $ws ? $ws->id : 'null' }})"
                            title="{{ $t->full_name }} · {{ $day['label'] }} {{ $day['date'] }} · {{ match($sKey){'sang'=>'Sáng','chieu'=>'Chiều','toi'=>'Tối'} }}">
                            @if($ws)
                            @if($ws->subject_id)
                            <div class="eb {{ $ws->lesson_type==='thuc_hanh'?'eb-th':($ws->lesson_type==='thi'?'eb-thi':'eb-lt') }}"
                                 title="{{ $ws->subject->name ?? '' }} — {{ $ws->studentClass->name ?? '' }}{{ $ws->room ? ' | '.$ws->room : '' }}{{ $ws->note ? ' | '.$ws->note : '' }}">
                                <div class="eb-name">{{ $ws->subject->name ?? '' }}</div>
                                <div class="eb-sub">{{ $ws->studentClass->name ?? '' }}{{ $ws->room ? ' · '.$ws->room : '' }}</div>
                            </div>
                            @else
                            <div class="eb eb-note" title="{{ $ws->note }}">
                                <div class="eb-name">📝 {{ $ws->note ?? '' }}</div>
                            </div>
                            @endif
                            @else
                            <span class="add-plus">+</span>
                            @endif
                        </td>
                        @endforeach
                    </tr>
                    @endforeach
                @endforeach
            </tbody>
        </table>
    </div>

    {{-- Chú thích --}}
    <div class="legend">
        <div class="legend-item"><span class="lg-lt"></span> Lý thuyết</div>
        <div class="legend-item"><span class="lg-th"></span> Thực hành</div>
        <div class="legend-item"><span class="lg-thi"></span> Thi</div>
        <div style="margin-left:auto;font-size:11px;">S = Sáng · C = Chiều · T = Tối · <b>Bấm ô để thêm/sửa</b></div>
    </div>
    @endif
</div>

{{-- ═══ MODAL ═══ --}}
<div class="mo-bg" id="slotModal">
    <div class="mo-box">
        <div class="mo-title">
            <span id="modalTitle">Thêm buổi dạy</span>
            <span class="mo-badge" id="modalBadge">T2 Sáng</span>
        </div>
        <form id="slotForm" method="POST" action="/dao-tao/dao-tao/phan-cong-gd/them-lich">
            @csrf
            <input type="hidden" name="_method" id="formMethod" value="POST">
            <input type="hidden" name="teacher_id" id="fTeacherId">
            <input type="hidden" name="week_start_date" value="{{ $weekStart->format('Y-m-d') }}">
            <input type="hidden" name="day_of_week" id="fDayOfWeek">
            <input type="hidden" name="session" id="fSession">

            <div class="mo-field">
                <label class="mo-label"><i class="fa-solid fa-users-rectangle"></i> Lớp</label>
                <select name="student_class_id" id="fClassId" class="mo-select">
                    <option value="">— Chọn lớp —</option>
                    @foreach($classes as $c)
                    <option value="{{ $c->id }}">{{ $c->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="mo-field">
                <label class="mo-label"><i class="fa-solid fa-book"></i> Môn học</label>
                <select name="subject_id" id="fSubjectId" class="mo-select">
                    <option value="">— Chọn môn —</option>
                    @foreach($subjects as $s)
                    <option value="{{ $s->id }}">{{ $s->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="mo-field mo-row">
                <div>
                    <label class="mo-label"><i class="fa-solid fa-door-open"></i> Phòng</label>
                    <input type="text" name="room" id="fRoom" class="mo-input" placeholder="VD: P201">
                </div>
                <div>
                    <label class="mo-label"><i class="fa-solid fa-tag"></i> Loại</label>
                    <select name="lesson_type" id="fLessonType" class="mo-select">
                        <option value="ly_thuyet">Lý thuyết</option>
                        <option value="thuc_hanh">Thực hành</option>
                        <option value="thi">Thi</option>
                    </select>
                </div>
            </div>
            <div class="mo-field">
                <label class="mo-label"><i class="fa-solid fa-pen"></i> Ghi chú</label>
                <input type="text" name="note" id="fNote" class="mo-input" placeholder="Tùy chọn">
            </div>
            <div class="mo-btns">
                <button type="button" id="btnDelete" class="mo-btn-del" style="display:none;" onclick="deleteSlot()"><i class="fa-solid fa-trash"></i> Xóa</button>
                <button type="button" onclick="closeModal()" class="mo-btn-cancel">Hủy</button>
                <button type="submit" class="mo-btn-ok"><i class="fa-solid fa-check"></i> <span id="btnSubmitText">Thêm</span></button>
            </div>
        </form>
        <form id="deleteForm" method="POST" style="display:none;">@csrf @method('DELETE')</form>
    </div>
</div>

<script>
const existingSchedules=@json($schedules->keyBy('id'));
const DL={2:'T2',3:'T3',4:'T4',5:'T5',6:'T6',7:'T7'};
const SL={sang:'Sáng',chieu:'Chiều',toi:'Tối'};
const storeUrl='/dao-tao/dao-tao/phan-cong-gd/them-lich';
function openSlot(tid,dow,ses,sid){
    document.getElementById('fTeacherId').value=tid;
    document.getElementById('fDayOfWeek').value=dow;
    document.getElementById('fSession').value=ses;
    document.getElementById('modalBadge').textContent=DL[dow]+' '+SL[ses];
    if(sid&&existingSchedules[sid]){
        const w=existingSchedules[sid];
        document.getElementById('modalTitle').textContent='Sửa buổi dạy';
        document.getElementById('btnSubmitText').textContent='Cập nhật';
        document.getElementById('formMethod').value='PUT';
        document.getElementById('slotForm').action='/dao-tao/dao-tao/tkb/buoi/'+sid;
        document.getElementById('fSubjectId').value=w.subject_id||'';
        document.getElementById('fRoom').value=w.room||'';
        document.getElementById('fLessonType').value=w.lesson_type||'ly_thuyet';
        document.getElementById('fNote').value=w.note||'';
        document.getElementById('fClassId').value=w.student_class_id||'';
        document.getElementById('btnDelete').style.display='block';
        document.getElementById('deleteForm').action='/dao-tao/dao-tao/tkb/buoi/'+sid;
    }else{
        document.getElementById('modalTitle').textContent='Thêm buổi dạy';
        document.getElementById('btnSubmitText').textContent='Thêm';
        document.getElementById('formMethod').value='POST';
        document.getElementById('slotForm').action=storeUrl;
        document.getElementById('fSubjectId').value='';document.getElementById('fRoom').value='';
        document.getElementById('fLessonType').value='ly_thuyet';document.getElementById('fNote').value='';
        document.getElementById('fClassId').value='';document.getElementById('btnDelete').style.display='none';
    }
    document.getElementById('slotModal').classList.add('show');
}
function closeModal(){document.getElementById('slotModal').classList.remove('show');}
function deleteSlot(){if(confirm('Xóa buổi dạy này?'))document.getElementById('deleteForm').submit();}
document.getElementById('slotModal').addEventListener('click',function(e){if(e.target===this)closeModal();});
document.addEventListener('keydown',function(e){if(e.key==='Escape')closeModal();});
</script>
@endsection
