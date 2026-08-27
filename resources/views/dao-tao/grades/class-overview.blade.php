@extends('layouts.admin')

@section('title', 'Điểm lớp — ' . $studentClass->name)
@section('page-title', 'Điểm lớp')

@section('breadcrumb')
    <a href="{{ route('dao-tao.dt.grades.index') }}" style="color:var(--primary);text-decoration:none;font-size:13px;">Dashboard</a>
    <span style="color:var(--text-muted);font-size:13px;"> / Điểm / {{ $studentClass->name }}</span>
@endsection

@section('content')
<div style="display:flex;flex-direction:column;gap:16px;">

    {{-- Header --}}
    <div class="card" style="padding:16px 22px;">
        <div class="d-flex justify-between align-center">
            <div>
                <h2 style="margin:0;font-size:18px;font-weight:700;">{{ $studentClass->name }}</h2>
                <div style="color:var(--text-muted);font-size:13px;margin-top:4px;">
                    {{ $studentClass->batch->name ?? '' }} · {{ $studentClass->organization->short_name ?? '' }} ·
                    DVĐT: {{ $studentClass->organization->name ?? '' }} —
                    {{ $students->count() }} sinh viên
                </div>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('dao-tao.dt.grades.index') }}" class="btn btn-secondary" style="font-size:13px;">
                    <i class="fa-solid fa-arrow-left"></i> DS lớp
                </a>
            </div>
        </div>
    </div>

    {{-- Legend --}}
    <div style="display:flex;gap:16px;font-size:12px;color:var(--text-muted);padding:0 4px;">
        <span><span style="display:inline-block;width:10px;height:10px;background:#e74c3c;border-radius:2px;"></span> Nợ môn (KĐ / VT / KĐĐ)</span>
        <span><span style="display:inline-block;width:10px;height:10px;background:#f39c12;border-radius:2px;"></span> Chưa có điểm (HK đã qua)</span>
        <span><span style="display:inline-block;width:10px;height:10px;background:#27ae60;border-radius:2px;"></span> Đạt</span>
        <span>VT = Vắng thi · KĐĐ = Không đủ ĐK · KĐ = Không đạt</span>
    </div>

    {{-- Excel Table --}}
    <div class="card p-0" style="overflow-x:auto;">
        <table class="data-table" style="min-width:100%;border-collapse:collapse;font-size:13px;">
            <thead>
                <tr style="background:var(--bg-secondary);">
                    <th style="padding:10px 12px;position:sticky;left:0;background:var(--bg-secondary);z-index:3;min-width:40px;text-align:center;">#</th>
                    <th style="padding:10px 12px;position:sticky;left:40px;background:var(--bg-secondary);z-index:3;min-width:100px;">MSSV</th>
                    <th style="padding:10px 12px;position:sticky;left:140px;background:var(--bg-secondary);z-index:3;min-width:140px;">Họ tên</th>
                    <th style="padding:10px 8px;position:sticky;left:280px;background:var(--bg-secondary);z-index:3;min-width:80px;">Ngày sinh</th>
                    <th style="padding:10px 8px;position:sticky;left:360px;background:var(--bg-secondary);z-index:3;min-width:50px;text-align:center;color:#e74c3c;font-weight:700;">Nợ</th>
                    @foreach($classSubjects as $cs)
                    <th style="padding:10px 8px;min-width:90px;max-width:120px;text-align:center;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;{{ in_array($cs->id, $overdueSubjectIds) ? 'background:rgba(231,76,60,0.08);' : '' }}" title="{{ $cs->subject->name ?? '' }}">
                        {{ \Illuminate\Support\Str::limit($cs->subject->name ?? $cs->subject->code ?? '', 15) }}
                    </th>
                    @endforeach
                </tr>
            </thead>
            <tbody>
                @forelse($students as $i => $student)
                @php
                    $debt = $debtCounts[$student->id] ?? 0;
                    $rowBg = $debt >= 2 ? 'rgba(231,76,60,0.04)' : ($debt == 1 ? 'rgba(243,156,18,0.04)' : '');
                @endphp
                <tr style="{{ $rowBg ? "background:{$rowBg};" : '' }}">
                    <td style="padding:8px 12px;text-align:center;position:sticky;left:0;background:var(--bg-primary);font-size:12px;color:var(--text-muted);z-index:2;">{{ $i + 1 }}</td>
                    <td style="padding:8px 12px;position:sticky;left:40px;background:var(--bg-primary);z-index:2;font-weight:600;font-size:12px;">{{ $student->student_code }}</td>
                    <td style="padding:8px 12px;position:sticky;left:140px;background:var(--bg-primary);z-index:2;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;max-width:140px;" title="{{ $student->full_name }}">{{ $student->full_name }}</td>
                    <td style="padding:8px 8px;position:sticky;left:280px;background:var(--bg-primary);z-index:2;font-size:12px;color:var(--text-muted);">{{ $student->date_of_birth ? \Carbon\Carbon::parse($student->date_of_birth)->format('d/m/Y') : '' }}</td>
                    <td style="padding:8px 8px;position:sticky;left:360px;background:var(--bg-primary);z-index:2;text-align:center;font-weight:700;font-size:14px;{{ $debt >= 2 ? 'color:#e74c3c;' : ($debt == 1 ? 'color:#f39c12;' : 'color:var(--text-muted);') }}">
                        {{ $debt > 0 ? $debt : '—' }}
                    </td>
                    @foreach($classSubjects as $cs)
                    @php $info = $gradeMatrix[$student->id][$cs->id] ?? ['score' => null, 'status' => null, 'status_label' => null, 'is_debt' => false]; @endphp
                    <td style="padding:8px 8px;text-align:center;font-size:13px;{{ $info['is_debt'] ? 'background:rgba(231,76,60,0.08);color:#e74c3c;font-weight:600;' : '' }}{{ in_array($cs->id, $overdueSubjectIds) ? 'background:rgba(243,156,18,0.06);' : '' }}">
                        @if($info['status_label'])
                            <span title="{{ match($info['status_label']) { 'VT' => 'Vắng thi', 'KĐĐ' => 'Không đủ điều kiện thi', 'KĐ' => 'Không đạt', default => $info['status_label'] } }}">
                                {{ $info['status_label'] }}
                            </span>
                        @elseif($info['score'] !== null)
                            <a href="{{ route('dao-tao.dt.grades.student-detail', [$studentClass, $student]) }}" style="text-decoration:none;color:{{ $info['score'] >= 5 ? '#27ae60' : '#e74c3c' }};font-weight:{{ $info['score'] >= 5 ? '500' : '700' }};" title="Click xem chi tiết">
                                {{ number_format($info['score'], 1) }}
                            </a>
                        @else
                            <span style="color:var(--text-muted);font-size:11px;">—</span>
                        @endif
                    </td>
                    @endforeach
                </tr>
                @empty
                <tr>
                    <td colspan="{{ 5 + $classSubjects->count() }}" style="text-align:center;padding:40px;color:var(--text-muted);">
                        Chưa có sinh viên trong lớp
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Summary --}}
    <div style="display:flex;gap:12px;font-size:12px;color:var(--text-muted);padding:0 4px;">
        <span>Tổng: {{ $students->count() }} SV</span>
        <span>·</span>
        <span>{{ $classSubjects->count() }} môn</span>
        @php $totalDebt = collect($debtCounts)->filter(fn($d) => $d > 0)->count(); @endphp
        @if($totalDebt > 0)
        <span>·</span>
        <span style="color:#e74c3c;font-weight:600;">{{ $totalDebt }} SV nợ môn</span>
        @endif
    </div>

</div>
@endsection
