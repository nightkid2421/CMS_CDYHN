@extends('layouts.admin')

@section('title', 'Phân công giảng dạy')
@section('page-title', 'Phân công giảng dạy')

@section('breadcrumb')
    <span style="color:var(--text-muted);font-size:13px;">Tuần {{ $weekStart->format('d/m') }} — {{ $weekEnd->format('d/m/Y') }}</span>
@endsection

@section('content')
<div style="display:flex;flex-direction:column;gap:16px;">

    {{-- Header --}}
    <div class="card" style="padding:16px 22px;">
        <div class="d-flex justify-between align-center">
            <div>
                <h2 style="margin:0;font-size:18px;font-weight:700;">Phân công giảng dạy</h2>
                <div style="color:var(--text-muted);font-size:13px;margin-top:4px;">
                    Tuần {{ $weekStart->format('d/m') }} — {{ $weekEnd->format('d/m/Y') }} ·
                    {{ $teachers->count() }} giảng viên ·
                    {{ $schedules->count() }} buổi dạy
                </div>
            </div>
            <div class="d-flex gap-2">
                <a href="?week={{ $prevWeek }}" class="btn btn-secondary" style="font-size:13px;"><i class="fa-solid fa-chevron-left"></i></a>
                <a href="?week={{ now()->startOfWeek(\Carbon\Carbon::MONDAY)->format('Y-m-d') }}" class="btn btn-secondary" style="font-size:13px;">Tuần này</a>
                <a href="?week={{ $nextWeek }}" class="btn btn-secondary" style="font-size:13px;"><i class="fa-solid fa-chevron-right"></i></a>
                <a href="{{ route('dao-tao.dt.teaching.teachers') }}" class="btn btn-primary" style="font-size:13px;">
                    <i class="fa-solid fa-users"></i> DS Giảng viên
                </a>
            </div>
        </div>
    </div>

    {{-- Excel Grid: Cột = GV, Hàng = Thứ + Buổi --}}
    <div class="card p-0" style="overflow-x:auto;">
        <table style="width:100%;border-collapse:collapse;font-size:12px;">
            <thead>
                <tr style="background:var(--bg-secondary);">
                    <th style="padding:10px 12px;position:sticky;left:0;background:var(--bg-secondary);z-index:3;min-width:70px;text-align:center;border-right:var(--border);">Thứ</th>
                    <th style="padding:10px 8px;position:sticky;left:70px;background:var(--bg-secondary);z-index:3;min-width:50px;text-align:center;border-right:var(--border);">Buổi</th>
                    @foreach($teachers as $t)
                    <th style="padding:10px 8px;min-width:130px;max-width:160px;text-align:center;border-right:var(--border);white-space:nowrap;overflow:hidden;text-overflow:ellipsis;" title="{{ $t->full_name }} ({{ $t->staff_code }})&#10;{{ $t->organization->short_name ?? '' }} · {{ $t->staff_type_label }}">
                        <div style="font-weight:700;font-size:12px;">{{ $t->full_name }}</div>
                        <div style="font-size:10px;color:var(--text-muted);">{{ $t->staff_code }}</div>
                    </th>
                    @endforeach
                </tr>
            </thead>
            <tbody>
                @for($d = 2; $d <= 7; $d++)
                    @foreach(['sang' => 'S', 'chieu' => 'C', 'toi' => 'T'] as $sKey => $sLabel)
                    <tr style="border-top:{{ $sKey === 'sang' ? '2px solid var(--border-light)' : '1px solid var(--border-light)' }};">
                        @if($sKey === 'sang')
                        <td rowspan="3" style="padding:8px 12px;text-align:center;font-weight:700;position:sticky;left:0;background:var(--bg-secondary);z-index:2;border-right:var(--border);vertical-align:middle;">
                            {{ match($d) { 2=>'T2', 3=>'T3', 4=>'T4', 5=>'T5', 6=>'T6', 7=>'T7' } }}
                            <div style="font-size:10px;font-weight:400;color:var(--text-muted);">{{ $weekDays[$d] ?? '' }}</div>
                        </td>
                        @endif
                        <td style="padding:6px 8px;text-align:center;position:sticky;left:70px;background:var(--bg-primary);z-index:2;border-right:var(--border);font-weight:600;font-size:11px;{{ $sKey == 'toi' ? 'color:#8e44ad;' : '' }}">
                            {{ match($sKey) { 'sang' => 'Sáng', 'chieu' => 'Chiều', 'toi' => 'Tối' } }}
                        </td>
                        @foreach($teachers as $t)
                        @php $ws = $matrix[$t->id][$d][$sKey] ?? null; @endphp
                        <td style="padding:4px 6px;border-right:var(--border);vertical-align:top;{{ $ws ? 'background:rgba(52,152,219,0.04);' : '' }}">
                            @if($ws)
                            <div style="padding:4px 6px;border-radius:4px;border-left:2px solid {{ $ws->lesson_type === 'thuc_hanh' ? '#27ae60' : ($ws->lesson_type === 'thi' ? '#e74c3c' : '#3498db') }};background:{{ $ws->lesson_type === 'thuc_hanh' ? 'rgba(46,204,113,0.08)' : ($ws->lesson_type === 'thi' ? 'rgba(231,76,60,0.08)' : 'rgba(52,152,219,0.08)') }};">
                                <div style="font-weight:600;font-size:11px;" title="{{ $ws->subject->name ?? '' }}">{{ \Illuminate\Support\Str::limit($ws->subject->name ?? '', 18) }}</div>
                                <div style="font-size:10px;color:var(--text-muted);">{{ $ws->studentClass->name ?? '' }}</div>
                                @if($ws->room)<div style="font-size:10px;color:var(--text-muted);">{{ $ws->room }}</div>@endif
                            </div>
                            @endif
                        </td>
                        @endforeach
                    </tr>
                    @endforeach
                @endfor
            </tbody>
        </table>
    </div>

    @if($teachers->isEmpty())
    <div class="card" style="text-align:center;padding:40px;">
        <div style="font-size:32px;margin-bottom:12px;">👨‍🏫</div>
        <div style="font-size:15px;font-weight:600;margin-bottom:8px;">Chưa có giảng viên</div>
        <div style="color:var(--text-muted);font-size:13px;margin-bottom:16px;">Thêm giảng viên qua module <b>Tổ chức Hành chính → Nhân viên</b> với loại "GV cơ hữu" hoặc "GV thỉnh giảng".</div>
        <a href="{{ route('tchc-hssv.tchc.staff.index') }}" class="btn btn-primary">
            <i class="fa-solid fa-arrow-right"></i> Tổ chức HC → Nhân viên
        </a>
    </div>
    @endif

</div>
@endsection
