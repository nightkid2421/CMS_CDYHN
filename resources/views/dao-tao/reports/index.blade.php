@extends('layouts.admin')
@section('title', 'Báo cáo đào tạo')
@section('page-title', 'Báo cáo ĐT')
@section('breadcrumb')<a href="{{ route('dashboard') }}">Dashboard</a><span class="separator">/</span><span>Đào tạo</span><span class="separator">/</span><span>Báo cáo</span>@endsection
@section('content')
<div class="page-header"><h1 class="page-title">Báo cáo đào tạo</h1><p class="page-subtitle">Thống kê tổng quan hoạt động đào tạo</p></div>

{{-- TỔNG QUAN --}}
<div class="d-flex gap-4 flex-wrap" style="margin-bottom:20px;">
    <div class="card" style="flex:1;min-width:120px;padding:20px;text-align:center;"><div style="font-size:11px;color:var(--text-muted);">SV đang học</div><div style="font-size:28px;font-weight:700;color:var(--primary);">{{ $stats['total_students'] }}</div></div>
    <div class="card" style="flex:1;min-width:120px;padding:20px;text-align:center;"><div style="font-size:11px;color:var(--text-muted);">CTĐT</div><div style="font-size:28px;font-weight:700;">{{ $stats['programs'] }}</div></div>
    <div class="card" style="flex:1;min-width:120px;padding:20px;text-align:center;"><div style="font-size:11px;color:var(--text-muted);">Môn học</div><div style="font-size:28px;font-weight:700;">{{ $stats['subjects'] }}</div></div>
    <div class="card" style="flex:1;min-width:120px;padding:20px;text-align:center;"><div style="font-size:11px;color:var(--text-muted);">Lớp-Môn đang dạy</div><div style="font-size:28px;font-weight:700;">{{ $stats['class_subjects'] }}</div></div>
    <div class="card" style="flex:1;min-width:120px;padding:20px;text-align:center;"><div style="font-size:11px;color:var(--text-muted);">Điểm đã nhập</div><div style="font-size:28px;font-weight:700;">{{ $stats['grades_entered'] }}</div></div>
    <div class="card" style="flex:1;min-width:120px;padding:20px;text-align:center;"><div style="font-size:11px;color:var(--text-muted);">Tỉ lệ đạt</div><div style="font-size:28px;font-weight:700;color:var(--success);">{{ $stats['pass_rate'] }}%</div></div>
    <div class="card" style="flex:1;min-width:120px;padding:20px;text-align:center;"><div style="font-size:11px;color:var(--text-muted);">SV nợ môn</div><div style="font-size:28px;font-weight:700;color:#e74c3c;">{{ $stats['students_with_debt'] }}</div></div>
    <div class="card" style="flex:1;min-width:120px;padding:20px;text-align:center;"><div style="font-size:11px;color:var(--text-muted);">Giảng viên</div><div style="font-size:28px;font-weight:700;">{{ $stats['teachers_count'] }}</div></div>
</div>

<div class="d-flex gap-4 flex-wrap" style="margin-bottom:20px;">
    {{-- PHÂN BỐ ĐIỂM --}}
    <div class="card" style="flex:1;min-width:300px;padding:24px;">
        <h3 style="font-size:15px;font-weight:600;margin-bottom:16px;">Phân bố xếp loại điểm</h3>
        @if($gradeDistribution && $gradeDistribution->total > 0)
        @php
            $dist = $gradeDistribution;
            $pGioi = round($dist->gioi / $dist->total * 100, 1);
            $pKha = round($dist->kha / $dist->total * 100, 1);
            $pTb = round($dist->tb / $dist->total * 100, 1);
            $pYeu = round($dist->yeu / $dist->total * 100, 1);
        @endphp
        <div style="margin-bottom:12px;">
            <div style="display:flex;align-items:center;gap:8px;margin-bottom:6px;"><span style="width:50px;font-size:13px;font-weight:600;">Giỏi</span><div style="flex:1;background:var(--glass-bg);border-radius:20px;height:22px;overflow:hidden;"><div style="background:linear-gradient(90deg,#34C759,#30D158);height:100%;width:{{ $pGioi }}%;border-radius:20px;min-width:2px;"></div></div><span style="font-size:12px;width:60px;text-align:right;">{{ $dist->gioi }} ({{ $pGioi }}%)</span></div>
            <div style="display:flex;align-items:center;gap:8px;margin-bottom:6px;"><span style="width:50px;font-size:13px;font-weight:600;">Khá</span><div style="flex:1;background:var(--glass-bg);border-radius:20px;height:22px;overflow:hidden;"><div style="background:linear-gradient(90deg,#007AFF,#5AC8FA);height:100%;width:{{ $pKha }}%;border-radius:20px;min-width:2px;"></div></div><span style="font-size:12px;width:60px;text-align:right;">{{ $dist->kha }} ({{ $pKha }}%)</span></div>
            <div style="display:flex;align-items:center;gap:8px;margin-bottom:6px;"><span style="width:50px;font-size:13px;font-weight:600;">TB</span><div style="flex:1;background:var(--glass-bg);border-radius:20px;height:22px;overflow:hidden;"><div style="background:linear-gradient(90deg,#FF9500,#FFCC00);height:100%;width:{{ $pTb }}%;border-radius:20px;min-width:2px;"></div></div><span style="font-size:12px;width:60px;text-align:right;">{{ $dist->tb }} ({{ $pTb }}%)</span></div>
            <div style="display:flex;align-items:center;gap:8px;"><span style="width:50px;font-size:13px;font-weight:600;">Yếu</span><div style="flex:1;background:var(--glass-bg);border-radius:20px;height:22px;overflow:hidden;"><div style="background:linear-gradient(90deg,#FF3B30,#FF6961);height:100%;width:{{ $pYeu }}%;border-radius:20px;min-width:2px;"></div></div><span style="font-size:12px;width:60px;text-align:right;">{{ $dist->yeu }} ({{ $pYeu }}%)</span></div>
        </div>
        @else
        <p style="color:var(--text-muted);text-align:center;">Chưa có dữ liệu điểm</p>
        @endif
    </div>

    {{-- TỈ LỆ ĐẠT THEO HK --}}
    <div class="card" style="flex:1;min-width:300px;padding:24px;">
        <h3 style="font-size:15px;font-weight:600;margin-bottom:16px;">Tỉ lệ đạt theo Học kỳ</h3>
        @forelse($semesterStats as $ss)
        @if($ss['total'] > 0)
        <div style="display:flex;align-items:center;gap:8px;margin-bottom:6px;">
            <span style="width:90px;font-size:12px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;" title="{{ $ss['name'] }}">{{ $ss['name'] }}</span>
            <div style="flex:1;background:var(--glass-bg);border-radius:20px;height:18px;overflow:hidden;">
                <div style="background:var(--primary);height:100%;width:{{ $ss['rate'] }}%;border-radius:20px;min-width:2px;"></div>
            </div>
            <span style="font-size:11px;width:70px;text-align:right;">{{ $ss['rate'] }}% ({{ $ss['passed'] }}/{{ $ss['total'] }})</span>
        </div>
        @endif
        @empty
        <p style="color:var(--text-muted);text-align:center;">Chưa có dữ liệu</p>
        @endforelse
    </div>
</div>

<div class="d-flex gap-4 flex-wrap" style="margin-bottom:20px;">
    {{-- TOP 10 SV NỢ NHIỀU MÔN --}}
    <div class="card" style="flex:1;min-width:300px;padding:24px;">
        <h3 style="font-size:15px;font-weight:600;margin-bottom:16px;"><i class="fa-solid fa-triangle-exclamation" style="color:#e74c3c;margin-right:6px;"></i>SV nợ nhiều môn nhất</h3>
        @if($topDebtStudents->count() > 0)
        <table class="data-table" style="font-size:13px;">
            <thead><tr><th>#</th><th>MSSV</th><th>Họ tên</th><th style="text-align:center;">Nợ</th><th>Môn nợ</th></tr></thead>
            <tbody>
                @foreach($topDebtStudents as $i => $ts)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td style="font-family:var(--font-mono);font-size:11px;">{{ $ts->student_code }}</td>
                    <td style="font-weight:600;">{{ $ts->full_name }}</td>
                    <td style="text-align:center;font-weight:700;color:#e74c3c;font-size:15px;">{{ $ts->debt_count }}</td>
                    <td style="font-size:11px;color:var(--text-muted);max-width:200px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;" title="{{ $ts->debt_subjects }}">{{ Str::limit($ts->debt_subjects, 40) }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @else
        <p style="color:var(--text-muted);text-align:center;">Không có SV nợ môn 🎉</p>
        @endif
    </div>

    {{-- LỚP TỈ LỆ RỚT CAO --}}
    <div class="card" style="flex:1;min-width:300px;padding:24px;">
        <h3 style="font-size:15px;font-weight:600;margin-bottom:16px;"><i class="fa-solid fa-chart-bar" style="color:var(--danger);margin-right:6px;"></i>Lớp-Môn tỉ lệ rớt cao nhất</h3>
        @if($weakClasses->count() > 0)
        <table class="data-table" style="font-size:13px;">
            <thead><tr><th>Lớp</th><th>Môn</th><th style="text-align:center;">Rớt</th><th style="text-align:center;">%</th></tr></thead>
            <tbody>
                @foreach($weakClasses as $wc)
                <tr>
                    <td style="font-size:12px;">{{ $wc->class_name }}</td>
                    <td style="font-size:12px;">{{ $wc->subject_name }}</td>
                    <td style="text-align:center;color:var(--danger);font-weight:600;">{{ $wc->failed }}/{{ $wc->total }}</td>
                    <td style="text-align:center;font-weight:700;color:var(--danger);">{{ $wc->fail_rate }}%</td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @else
        <p style="color:var(--text-muted);text-align:center;">Chưa có dữ liệu</p>
        @endif
    </div>
</div>

<div class="d-flex gap-4 flex-wrap" style="margin-bottom:20px;">
    {{-- NỢ MÔN THEO LỚP --}}
    <div class="card" style="flex:1;min-width:300px;padding:24px;">
        <h3 style="font-size:15px;font-weight:600;margin-bottom:16px;"><i class="fa-solid fa-users" style="color:#f39c12;margin-right:6px;"></i>SV nợ môn theo lớp</h3>
        @if($debtByClass->count() > 0)
        <table class="data-table" style="font-size:13px;">
            <thead><tr><th>Lớp</th><th style="text-align:center;">SV nợ</th><th style="text-align:center;">Tổng nợ</th></tr></thead>
            <tbody>
                @foreach($debtByClass as $dc)
                <tr>
                    <td style="font-weight:600;">{{ $dc->class_name }}</td>
                    <td style="text-align:center;color:#e74c3c;font-weight:700;">{{ $dc->students_with_debt }}</td>
                    <td style="text-align:center;">{{ $dc->total_debt_records }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @else
        <p style="color:var(--text-muted);text-align:center;">Không có SV nợ</p>
        @endif
    </div>

    {{-- TOP 5 GV DẠY NHIỀU --}}
    <div class="card" style="flex:1;min-width:300px;padding:24px;">
        <h3 style="font-size:15px;font-weight:600;margin-bottom:16px;"><i class="fa-solid fa-chalkboard-teacher" style="color:#3498db;margin-right:6px;"></i>GV dạy nhiều buổi nhất (tuần này)</h3>
        @if($topTeachers->count() > 0)
        <table class="data-table" style="font-size:13px;">
            <thead><tr><th>Mã GV</th><th>Họ tên</th><th style="text-align:center;">Buổi/tuần</th></tr></thead>
            <tbody>
                @foreach($topTeachers as $tt)
                <tr>
                    <td style="font-family:var(--font-mono);font-size:11px;">{{ $tt->code }}</td>
                    <td style="font-weight:600;">{{ $tt->full_name }}</td>
                    <td style="text-align:center;font-weight:700;font-size:15px;">{{ $tt->sessions_count }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @else
        <p style="color:var(--text-muted);text-align:center;">Chưa có dữ liệu TKB tuần này</p>
        @endif
    </div>
</div>

{{-- CTĐT --}}
<div class="card" style="padding:24px;">
    <h3 style="font-size:15px;font-weight:600;margin-bottom:16px;">Thống kê theo CTĐT</h3>
    <table class="data-table">
        <thead><tr><th>Mã</th><th>Tên CTĐT</th><th>Trình độ</th><th style="text-align:center;">Tổng TC</th><th style="text-align:center;">Số môn</th></tr></thead>
        <tbody>
            @foreach($byProgram as $p)
            <tr><td style="font-family:var(--font-mono);">{{ $p->code }}</td><td style="font-weight:600;">{{ $p->name }}</td><td>{{ $p->level_label }}</td><td style="text-align:center;font-weight:600;">{{ $p->total_credits ?? '—' }}</td><td style="text-align:center;">{{ $p->subjects_count }}</td></tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
