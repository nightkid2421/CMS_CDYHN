@extends('layouts.admin')

@section('title', 'Điểm lớp — ' . $studentClass->name)
@section('page-title', 'Điểm lớp')

@section('breadcrumb')
    <a href="{{ route('dao-tao.dt.grades.index') }}" style="color:var(--primary);text-decoration:none;font-size:13px;">Dashboard</a>
    <span style="color:var(--text-muted);font-size:13px;"> / Điểm / {{ $studentClass->name }}</span>
@endsection

@section('content')
<style>
.grade-cell { cursor:pointer; transition:all .15s; border-radius:4px; padding:4px 6px; text-decoration:none; }
.grade-cell:hover { background:rgba(59,130,246,0.08); transform:scale(1.05); }
.grade-good { color:#059669; font-weight:600; }
.grade-avg { color:#d97706; font-weight:600; }
.grade-bad { color:#dc2626; font-weight:700; }
.debt-badge { display:inline-block;min-width:22px;text-align:center;padding:2px 6px;border-radius:10px;font-size:12px;font-weight:700; }
.debt-high { background:#fee2e2;color:#dc2626; }
.debt-low { background:#fef3c7;color:#d97706; }
.debt-none { color:var(--text-muted);font-size:12px; }
.cls-badge { display:inline-block;padding:2px 8px;border-radius:4px;font-size:10px;font-weight:600; }
.cls-gioi { background:#d1fae5;color:#065f46; }
.cls-kha { background:#dbeafe;color:#1e40af; }
.cls-tb { background:#fef3c7;color:#92400e; }
.cls-yeu { background:#fee2e2;color:#991b1b; }
</style>

<div style="display:flex;flex-direction:column;gap:16px;">

    {{-- Header --}}
    <div class="card" style="padding:16px 22px;">
        <div class="d-flex justify-between align-center">
            <div>
                <h2 style="margin:0;font-size:18px;font-weight:700;">{{ $studentClass->name }}</h2>
                <div style="color:var(--text-muted);font-size:13px;margin-top:4px;">
                    {{ $studentClass->batch->name ?? '' }} ·
                    {{ $studentClass->organization->short_name ?? '' }} —
                    {{ $students->count() }} sinh viên
                    @if($studentClass->trainingProgramModel)
                    · CTĐT: {{ $studentClass->trainingProgramModel->name }}
                    @endif
                </div>
            </div>
            <div class="d-flex gap-2">
                <button type="button" onclick="document.getElementById('excelPanel').style.display = document.getElementById('excelPanel').style.display === 'none' ? 'block' : 'none'" class="btn btn-primary" style="font-size:13px;">
                    <i class="fa-solid fa-file-excel"></i> Nhập/Xuất Excel
                </button>
                <a href="{{ route('dao-tao.dt.grades.index') }}" class="btn btn-secondary" style="font-size:13px;">
                    <i class="fa-solid fa-arrow-left"></i> DS lớp
                </a>
            </div>
        </div>
    </div>

    {{-- Panel Nhập/Xuất Excel (ẩn mặc định) --}}
    <div id="excelPanel" class="card" style="display:none;padding:20px 22px;border:2px solid #3b82f6;">
        <h3 style="margin:0 0 16px;font-size:15px;font-weight:700;">
            <i class="fa-solid fa-file-excel" style="color:#059669;"></i> Nhập / Xuất điểm bằng Excel
        </h3>
        <div style="display:flex;gap:24px;flex-wrap:wrap;">
            {{-- Bước 1: Tải mẫu --}}
            <div style="flex:1;min-width:280px;">
                <h4 style="margin:0 0 8px;font-size:13px;font-weight:600;color:#3b82f6;">📥 Bước 1: Tải file mẫu</h4>
                <form method="GET" action="/dao-tao/dao-tao/diem/lop/{{ $studentClass->id }}/import/template" style="display:flex;gap:8px;align-items:end;">
                    <select name="subject_id" class="form-select" required style="flex:1;font-size:12px;padding:8px 10px;">
                        <option value="">— Chọn môn —</option>
                        @if(!empty($hasNoSubjects))
                        @else
                        @php
                            $uniqueSubjects = $semesters->isNotEmpty() ? \App\Models\ClassSubject::where('student_class_id', $studentClass->id)->with('subject')->get()->unique('subject_id') : collect();
                        @endphp
                        @foreach($uniqueSubjects as $cs)
                        <option value="{{ $cs->subject_id }}">{{ $cs->subject->code ?? '' }} — {{ $cs->subject->name ?? '' }}</option>
                        @endforeach
                        @endif
                    </select>
                    <button type="submit" class="btn btn-secondary" style="font-size:12px;white-space:nowrap;">
                        <i class="fa-solid fa-download"></i> Tải mẫu
                    </button>
                </form>
                <p style="font-size:11px;color:var(--text-muted);margin:6px 0 0;">Tải file .xlsx có mã môn + MSSV + tên SV. Điền điểm vào → Save lại.</p>
            </div>

            {{-- Bước 2: Upload --}}
            <div style="flex:1;min-width:280px;">
                <h4 style="margin:0 0 8px;font-size:13px;font-weight:600;color:#059669;">📤 Bước 2: Upload file điểm</h4>
                <form method="POST" action="/dao-tao/dao-tao/diem/lop/{{ $studentClass->id }}/import" enctype="multipart/form-data" style="display:flex;gap:8px;align-items:end;">
                    @csrf
                    <input type="file" name="file" accept=".xlsx,.xls,.csv" required style="flex:1;font-size:12px;padding:6px;border:1px solid #d1d5db;border-radius:6px;">
                    <input type="hidden" name="auto_detect" value="1">
                    <button type="submit" class="btn btn-primary" style="font-size:12px;white-space:nowrap;">
                        <i class="fa-solid fa-upload"></i> Nhập điểm
                    </button>
                </form>
                <p style="font-size:11px;color:var(--text-muted);margin:6px 0 0;">Hệ thống tự nhận diện môn từ mã môn trong file. Không cần chọn lại.</p>
            </div>
        </div>
    </div>

    @if(!empty($hasNoSubjects))
    {{-- Chưa xếp lịch HK --}}
    <div class="card" style="padding:40px;text-align:center;">
        <div style="font-size:48px;margin-bottom:16px;">📋</div>
        <h3 style="margin:0 0 8px;font-size:16px;">Lớp chưa có phân công môn học</h3>
        <p style="color:var(--text-muted);font-size:13px;margin:0 0 16px;">
            Cần xếp môn vào từng học kỳ trước khi nhập điểm.
        </p>
        <a href="/dao-tao/dao-tao/phan-cong/xep-lich/{{ $studentClass->id }}" class="btn btn-primary">
            <i class="fa-solid fa-calendar-plus"></i> Xếp lịch HK cho lớp
        </a>
    </div>
    @else

    {{-- Legend --}}
    <div style="display:flex;gap:16px;font-size:12px;color:var(--text-muted);padding:0 4px;flex-wrap:wrap;">
        <span><span class="cls-badge cls-gioi">Giỏi</span> ≥ 8.0</span>
        <span><span class="cls-badge cls-kha">Khá</span> ≥ 7.0</span>
        <span><span class="cls-badge cls-tb">TB</span> ≥ 5.0</span>
        <span><span class="cls-badge cls-yeu">Yếu</span> < 5.0</span>
        <span>🔴 Nợ môn</span>
        <span style="margin-left:auto;">💡 Bấm vào tên SV để xem chi tiết toàn bộ điểm</span>
    </div>

    {{-- Bảng tổng quan --}}
    <div class="card p-0" style="overflow-x:auto;">
        <table class="data-table" style="min-width:100%;border-collapse:collapse;font-size:13px;">
            <thead>
                <tr style="background:#f8c944;color:#333;">
                    <th style="padding:10px 12px;min-width:40px;text-align:center;position:sticky;left:0;background:#f8c944;z-index:3;">#</th>
                    <th style="padding:10px 12px;min-width:100px;position:sticky;left:40px;background:#f8c944;z-index:3;">MSSV</th>
                    <th style="padding:10px 12px;min-width:160px;position:sticky;left:140px;background:#f8c944;z-index:3;">Họ tên</th>
                    <th style="padding:10px 8px;min-width:80px;position:sticky;left:300px;background:#f8c944;z-index:3;">Ngày sinh</th>
                    @foreach($semesters as $sem)
                    <th style="padding:10px 8px;min-width:90px;text-align:center;" title="{{ $sem->display_name }}">
                        {{ $sem->name }}
                    </th>
                    @endforeach
                    <th style="padding:10px 8px;min-width:70px;text-align:center;background:#fef3c7;">Tổng TB</th>
                    <th style="padding:10px 8px;min-width:70px;text-align:center;">Xếp loại</th>
                    <th style="padding:10px 8px;min-width:50px;text-align:center;color:#dc2626;font-weight:700;">Nợ</th>
                </tr>
            </thead>
            <tbody>
                @forelse($students as $i => $student)
                @php
                    $overall = $overallData[$student->id] ?? ['gpa' => null, 'totalDebt' => 0, 'classification' => '—'];
                @endphp
                <tr>
                    <td style="padding:8px 12px;text-align:center;position:sticky;left:0;background:var(--bg-primary);z-index:2;color:var(--text-muted);font-size:12px;">{{ $i + 1 }}</td>
                    <td style="padding:8px 12px;position:sticky;left:40px;background:var(--bg-primary);z-index:2;font-weight:600;font-size:12px;">{{ $student->student_code }}</td>
                    <td style="padding:8px 12px;position:sticky;left:140px;background:var(--bg-primary);z-index:2;white-space:nowrap;" title="{{ $student->full_name }}">
                        <a href="/dao-tao/dao-tao/diem/lop/{{ $studentClass->id }}/sv/{{ $student->id }}" style="text-decoration:none;color:var(--primary);font-weight:600;">
                            {{ $student->full_name }}
                        </a>
                    </td>
                    <td style="padding:8px 8px;position:sticky;left:300px;background:var(--bg-primary);z-index:2;font-size:12px;color:var(--text-muted);">
                        {{ $student->date_of_birth ? \Carbon\Carbon::parse($student->date_of_birth)->format('d/m/Y') : '' }}
                    </td>

                    @foreach($semesters as $sem)
                    @php
                        $sd = $semesterData[$student->id][$sem->id] ?? ['gpa' => null, 'debt' => 0, 'classification' => '—'];
                    @endphp
                    <td style="padding:8px 8px;text-align:center;">
                        @if($sd['gpa'] !== null)
                        <span class="grade-cell {{ $sd['gpa'] >= 8 ? 'grade-good' : ($sd['gpa'] >= 5 ? 'grade-avg' : 'grade-bad') }}" title="{{ $sem->display_name }}: {{ number_format($sd['gpa'], 1) }}">
                            {{ number_format($sd['gpa'], 1) }}
                        </span>
                        @if($sd['debt'] > 0)
                        <sup style="color:#dc2626;font-size:10px;font-weight:700;">{{ $sd['debt'] }}</sup>
                        @endif
                        @else
                        <span class="grade-cell grade-bad" style="opacity:0.4;">0.0</span>
                        @endif
                    </td>
                    @endforeach

                    <td style="padding:8px 8px;text-align:center;background:rgba(254,243,199,0.3);font-weight:700;font-size:14px;{{ $overall['gpa'] !== null ? ($overall['gpa'] >= 5 ? 'color:#059669;' : 'color:#dc2626;') : 'color:#dc2626;opacity:0.4;' }}">
                        {{ $overall['gpa'] !== null ? number_format($overall['gpa'], 1) : '0.0' }}
                    </td>
                    <td style="padding:8px 8px;text-align:center;">
                        @php $cls = $overall['classification']; @endphp
                        <span class="cls-badge {{ $cls === 'Giỏi' ? 'cls-gioi' : ($cls === 'Khá' ? 'cls-kha' : (str_contains($cls, 'TB') ? 'cls-tb' : ($cls === 'Yếu' ? 'cls-yeu' : ''))) }}">
                            {{ $cls }}
                        </span>
                    </td>
                    <td style="padding:8px 8px;text-align:center;">
                        @if($overall['totalDebt'] >= 2)
                        <span class="debt-badge debt-high">{{ $overall['totalDebt'] }}</span>
                        @elseif($overall['totalDebt'] == 1)
                        <span class="debt-badge debt-low">{{ $overall['totalDebt'] }}</span>
                        @else
                        <span class="debt-none">—</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="{{ 7 + $semesters->count() }}" style="text-align:center;padding:40px;color:var(--text-muted);">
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
        <span>{{ $semesters->count() }} học kỳ</span>
        @php $totalDebtStudents = collect($overallData)->filter(fn($d) => $d['totalDebt'] > 0)->count(); @endphp
        @if($totalDebtStudents > 0)
        <span>·</span>
        <span style="color:#dc2626;font-weight:600;">{{ $totalDebtStudents }} SV nợ môn</span>
        @endif
    </div>
    @endif

</div>
@endsection
