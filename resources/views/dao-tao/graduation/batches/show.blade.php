@extends('layouts.admin')
@section('title', $graduationBatch->name)
@section('page-title', 'Đợt xét TN')
@section('breadcrumb')<a href="{{ route('dashboard') }}">Dashboard</a><span class="separator">/</span><a href="{{ route('dao-tao.tn.batches.index') }}">Đợt xét</a><span class="separator">/</span><span>Chi tiết</span>@endsection
@section('content')
{{-- HEADER --}}
<div class="page-header d-flex justify-between align-center">
    <div>
        <h1 class="page-title">{{ $graduationBatch->name }}</h1>
        <p class="page-subtitle">
            <span class="status-badge {{ $graduationBatch->status === 'da_cap_bang' ? 'status-active' : ($graduationBatch->status === 'da_duyet' ? 'status-info' : 'status-warning') }}">{{ $graduationBatch->status_label }}</span>
            · {{ $graduationBatch->trainingProgram?->name ?? 'Tất cả ngành' }}
            · {{ $graduationBatch->batch?->name ?? '' }}
        </p>
    </div>
    <div class="d-flex gap-2">
        @if($graduationBatch->status === 'du_thao')
        <form method="POST" action="{{ route('dao-tao.tn.batches.generate-results', $graduationBatch) }}" style="display:inline;">@csrf<button type="submit" class="btn btn-success" onclick="return confirm('Xét TN cho tất cả SV thuộc khóa này?')"><i class="fa-solid fa-gears"></i> Xét TN</button></form>
        <form method="POST" action="{{ route('dao-tao.tn.batches.approve', $graduationBatch) }}" style="display:inline;">@csrf<button type="submit" class="btn btn-primary" onclick="return confirm('Duyệt đợt xét?')"><i class="fa-solid fa-check-double"></i> Duyệt</button></form>
        @endif
        @if($results->count() > 0)
        <a href="{{ route('dao-tao.tn.batches.export-results', $graduationBatch) }}" class="btn btn-success"><i class="fa-solid fa-file-csv"></i> Export</a>
        @endif
        <a href="{{ route('dao-tao.tn.batches.edit', $graduationBatch) }}" class="btn btn-secondary"><i class="fa-solid fa-pen"></i></a>
        <a href="{{ route('dao-tao.tn.batches.index') }}" class="btn btn-secondary"><i class="fa-solid fa-arrow-left"></i></a>
    </div>
</div>

@if($results->count() > 0)
{{-- ═══════════════════════════════════════════════════════════════ --}}
{{-- PHẦN A: TỔNG HỢP SLIDES --}}
{{-- ═══════════════════════════════════════════════════════════════ --}}
<div class="d-flex gap-4 flex-wrap" style="margin-bottom:20px;">
    <div class="card" style="flex:1;min-width:100px;padding:16px;text-align:center;">
        <div style="font-size:11px;color:var(--text-muted);text-transform:uppercase;">Tổng SV xét</div>
        <div style="font-size:32px;font-weight:700;">{{ $results->count() }}</div>
    </div>
    <div class="card" style="flex:1;min-width:100px;padding:16px;text-align:center;border-left:3px solid var(--success);">
        <div style="font-size:11px;color:var(--text-muted);text-transform:uppercase;">Đủ ĐK dự thi</div>
        <div style="font-size:32px;font-weight:700;color:var(--success);">{{ $eligible->count() }}</div>
        <div style="font-size:11px;color:var(--success);">{{ $results->count() > 0 ? round($eligible->count() / $results->count() * 100, 1) : 0 }}%</div>
    </div>
    <div class="card" style="flex:1;min-width:100px;padding:16px;text-align:center;border-left:3px solid var(--danger);">
        <div style="font-size:11px;color:var(--text-muted);text-transform:uppercase;">Không đủ ĐK</div>
        <div style="font-size:32px;font-weight:700;color:var(--danger);">{{ $ineligible->count() }}</div>
        <div style="font-size:11px;color:var(--danger);">{{ $results->count() > 0 ? round($ineligible->count() / $results->count() * 100, 1) : 0 }}%</div>
    </div>
    <div class="card" style="flex:1;min-width:100px;padding:16px;text-align:center;border-left:3px solid var(--primary);">
        <div style="font-size:11px;color:var(--text-muted);text-transform:uppercase;">GPA TB</div>
        <div style="font-size:32px;font-weight:700;color:var(--primary);">{{ $eligible->count() > 0 ? number_format($eligible->avg('gpa'), 2) : '—' }}</div>
    </div>
</div>

{{-- Phân bố xếp loại --}}
<div class="card" style="padding:16px;margin-bottom:20px;">
    <h3 style="font-size:14px;font-weight:600;margin-bottom:12px;"><i class="fa-solid fa-chart-pie" style="margin-right:8px;color:var(--primary);"></i> Phân bố xếp loại (SV đủ ĐK)</h3>
    <div class="d-flex gap-4 flex-wrap">
        @php $xlColors = ['xuat_sac'=>'#FFD700','gioi'=>'#4CAF50','kha'=>'#2196F3','trung_binh'=>'#FF9800']; $xlLabels = ['xuat_sac'=>'Xuất sắc','gioi'=>'Giỏi','kha'=>'Khá','trung_binh'=>'TB']; @endphp
        @foreach($classificationStats as $key => $count)
        <div style="text-align:center;min-width:80px;">
            <div style="width:48px;height:48px;border-radius:50%;background:{{ $xlColors[$key] }};display:flex;align-items:center;justify-content:center;margin:0 auto 6px;color:#fff;font-weight:700;font-size:16px;">{{ $count }}</div>
            <div style="font-size:12px;color:var(--text-muted);">{{ $xlLabels[$key] }}</div>
        </div>
        @endforeach
    </div>
</div>

{{-- Bảng tổng hợp theo lớp (giống sheet TỔNG HỢP) --}}
@if(count($classSummary) > 0)
<div class="card p-0" style="overflow:hidden;margin-bottom:20px;">
    <div style="padding:12px 20px;background:var(--glass-bg-hover);border-bottom:1px solid var(--border);">
        <h3 style="font-size:14px;font-weight:600;margin:0;"><i class="fa-solid fa-table" style="margin-right:8px;color:var(--primary);"></i> Tổng hợp xét điều kiện theo lớp</h3>
    </div>
    <table class="data-table">
        <thead><tr>
            <th>STT</th><th>Lớp</th><th>Ngành</th>
            <th style="text-align:center;">Sỹ số xét</th>
            <th style="text-align:center;color:var(--success);">Đủ ĐKT</th>
            <th style="text-align:center;color:var(--danger);">Không đủ</th>
            <th style="text-align:center;">Nợ môn</th>
            <th style="text-align:center;">Nợ HP</th>
        </tr></thead>
        <tbody>
            @php $stt = 0; $totals = ['total'=>0,'eligible'=>0,'ineligible'=>0,'no_mon'=>0,'no_hp'=>0]; @endphp
            @foreach($classSummary as $cs)
            @php $stt++; $totals['total']+=$cs['total']; $totals['eligible']+=$cs['eligible']; $totals['ineligible']+=$cs['ineligible']; $totals['no_mon']+=$cs['reasons']['no_mon']; $totals['no_hp']+=$cs['reasons']['no_hp']; @endphp
            <tr>
                <td>{{ $stt }}</td>
                <td style="font-weight:600;">{{ $cs['class_name'] }}</td>
                <td style="font-size:12px;">{{ $cs['org_name'] }}</td>
                <td style="text-align:center;font-weight:600;">{{ $cs['total'] }}</td>
                <td style="text-align:center;color:var(--success);font-weight:700;">{{ $cs['eligible'] }}</td>
                <td style="text-align:center;color:{{ $cs['ineligible'] > 0 ? 'var(--danger)' : 'var(--text-muted)' }};font-weight:{{ $cs['ineligible'] > 0 ? '700' : '400' }};">{{ $cs['ineligible'] }}</td>
                <td style="text-align:center;">{{ $cs['reasons']['no_mon'] > 0 ? $cs['reasons']['no_mon'] : '—' }}</td>
                <td style="text-align:center;">{{ $cs['reasons']['no_hp'] > 0 ? $cs['reasons']['no_hp'] : '—' }}</td>
            </tr>
            @endforeach
            <tr style="font-weight:700;background:var(--glass-bg-hover);">
                <td colspan="3">TỔNG CỘNG</td>
                <td style="text-align:center;">{{ $totals['total'] }}</td>
                <td style="text-align:center;color:var(--success);">{{ $totals['eligible'] }}</td>
                <td style="text-align:center;color:var(--danger);">{{ $totals['ineligible'] }}</td>
                <td style="text-align:center;">{{ $totals['no_mon'] }}</td>
                <td style="text-align:center;">{{ $totals['no_hp'] }}</td>
            </tr>
        </tbody>
    </table>
</div>
@endif

{{-- ═══════════════════════════════════════════════════════════════ --}}
{{-- PHẦN B: DS KHÔNG ĐỦ ĐIỀU KIỆN --}}
{{-- ═══════════════════════════════════════════════════════════════ --}}
@if($ineligible->count() > 0)
<div class="card p-0" style="overflow:hidden;margin-bottom:20px;">
    <div style="padding:12px 20px;background:rgba(255,59,48,0.06);border-bottom:1px solid var(--border);">
        <h3 style="font-size:14px;font-weight:600;margin:0;color:var(--danger);"><i class="fa-solid fa-circle-xmark" style="margin-right:8px;"></i> Danh sách KHÔNG đủ điều kiện dự thi TN ({{ $ineligible->count() }} SV)</h3>
    </div>
    <div style="overflow-x:auto;">
    <table class="data-table" style="min-width:900px;">
        <thead><tr><th>#</th><th>MSSV</th><th>Họ tên</th><th>Lớp</th><th style="text-align:center;">GPA</th><th>Nợ môn</th><th>Học phí</th><th>Hồ sơ</th><th>Lý do chi tiết</th>
        @if($graduationBatch->status === 'du_thao')<th>Đánh dấu</th>@endif
        </tr></thead>
        <tbody>
            @foreach($ineligible->values() as $i => $r)
            @php
                $failedList = $r->failed_subjects_json ?? [];
                $failedCount = is_array($failedList) ? count($failedList) : 0;
                $flags = $r->manual_flags ?? [];
            @endphp
            <tr style="{{ $failedCount >= 3 ? 'background:rgba(255,59,48,0.08);' : '' }}">
                <td>{{ $i + 1 }}</td>
                <td style="font-family:var(--font-mono);font-size:12px;">{{ $r->student?->student_code }}</td>
                <td style="font-weight:600;">{{ $r->student?->full_name }}</td>
                <td style="font-size:12px;">{{ $r->student?->studentClass?->code ?? '—' }}</td>
                <td style="text-align:center;font-weight:700;color:{{ $r->gpa >= 5 ? 'var(--primary)' : 'var(--danger)' }};">{{ number_format($r->gpa, 2) }}</td>
                <td style="font-size:11px;">
                    @if($failedCount > 0)
                    <span class="status-badge status-danger" style="font-size:10px;">Nợ {{ $failedCount }} môn</span>
                    @else — @endif
                </td>
                <td style="text-align:center;">@if(!empty($flags['no_hoc_phi']))<span class="status-badge status-danger" style="font-size:9px;">Nợ HP</span>@else — @endif</td>
                <td style="text-align:center;">@if(!empty($flags['thieu_ho_so']))<span class="status-badge status-warning" style="font-size:9px;">Thiếu</span>@else — @endif</td>
                <td style="font-size:11px;color:var(--text-muted);max-width:250px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;" title="{{ $r->reason_ineligible }}">{{ $r->reason_ineligible }}</td>
                @if($graduationBatch->status === 'du_thao')
                <td>
                    <button type="button" class="btn btn-sm btn-secondary" onclick="openMarkModal({{ $r->id }}, {{ json_encode($flags) }})" title="Đánh dấu thủ công"><i class="fa-solid fa-flag"></i></button>
                </td>
                @endif
            </tr>
            @endforeach
        </tbody>
    </table>
    </div>
</div>
@endif

{{-- ═══════════════════════════════════════════════════════════════ --}}
{{-- PHẦN C: DS ĐỦ ĐIỀU KIỆN (theo ngành) --}}
{{-- ═══════════════════════════════════════════════════════════════ --}}
@if($eligible->count() > 0)
<div class="card p-0" style="overflow:hidden;margin-bottom:20px;">
    <div style="padding:12px 20px;background:rgba(52,199,89,0.06);border-bottom:1px solid var(--border);">
        <h3 style="font-size:14px;font-weight:600;margin:0;color:var(--success);"><i class="fa-solid fa-circle-check" style="margin-right:8px;"></i> Danh sách ĐỦ điều kiện dự thi TN ({{ $eligible->count() }} SV)</h3>
    </div>
    {{-- Tabs theo ngành --}}
    @if($byOrg->count() > 1)
    <div style="padding:8px 20px;border-bottom:1px solid var(--border);display:flex;gap:8px;flex-wrap:wrap;">
        <button class="btn btn-sm btn-primary org-tab active" data-org="all" onclick="filterOrg('all', this)">Tất cả ({{ $eligible->count() }})</button>
        @foreach($byOrg as $orgName => $orgResults)
        <button class="btn btn-sm btn-secondary org-tab" data-org="{{ Str::slug($orgName) }}" onclick="filterOrg('{{ Str::slug($orgName) }}', this)">{{ $orgName }} ({{ $orgResults->count() }})</button>
        @endforeach
    </div>
    @endif
    <div style="overflow-x:auto;">
    <table class="data-table" style="min-width:800px;">
        <thead><tr><th>#</th><th>SBD</th><th>MSSV</th><th>Họ tên</th><th>Ngày sinh</th><th>Lớp</th><th>Ngành</th><th style="text-align:center;">GPA</th><th>Xếp loại</th></tr></thead>
        <tbody>
            @foreach($eligible->values() as $i => $r)
            @php $orgSlug = Str::slug($r->student?->studentClass?->organization?->name ?? '—'); @endphp
            <tr class="org-row" data-org="{{ $orgSlug }}">
                <td>{{ $i + 1 }}</td>
                <td style="font-family:var(--font-mono);font-weight:700;color:var(--primary);">{{ $r->exam_number ?? '—' }}</td>
                <td style="font-family:var(--font-mono);font-size:12px;">{{ $r->student?->student_code }}</td>
                <td style="font-weight:600;">{{ $r->student?->full_name }}</td>
                <td style="font-size:12px;">{{ $r->student?->birth_date?->format('d/m/Y') ?? '—' }}</td>
                <td style="font-size:12px;">{{ $r->student?->studentClass?->code ?? '—' }}</td>
                <td style="font-size:12px;">{{ $r->student?->studentClass?->organization?->name ?? '—' }}</td>
                <td style="text-align:center;font-weight:700;font-size:16px;color:{{ $r->gpa >= 8 ? 'var(--success)' : 'var(--primary)' }};">{{ number_format($r->gpa, 2) }}</td>
                <td><span class="status-badge {{ $r->classification === 'xuat_sac' ? 'status-active' : ($r->classification === 'gioi' ? 'status-info' : ($r->classification === 'kha' ? 'status-warning' : '')) }}">{{ $r->classification_label }}</span></td>
            </tr>
            @endforeach
        </tbody>
    </table>
    </div>
</div>
@endif

{{-- SV đã đủ ĐK có thể đánh dấu thủ công nợ HP --}}
@if($graduationBatch->status === 'du_thao' && $eligible->count() > 0)
<div class="card" style="padding:16px;margin-bottom:20px;border-left:3px solid var(--warning);">
    <p style="font-size:13px;color:var(--text-secondary);margin:0;">
        <i class="fa-solid fa-info-circle" style="color:var(--warning);margin-right:6px;"></i>
        Để đánh dấu SV <strong>đủ ĐK điểm</strong> nhưng <strong>nợ học phí / thiếu hồ sơ</strong> → vào tab "Không đủ ĐK" hoặc nhấn nút <i class="fa-solid fa-flag"></i> bên dưới:
    </p>
    <div class="d-flex gap-2 flex-wrap" style="margin-top:8px;">
        @foreach($eligible->values() as $r)
        <button type="button" class="btn btn-sm btn-secondary" onclick="openMarkModal({{ $r->id }}, {})" style="font-size:11px;">
            {{ $r->student?->student_code }} - {{ $r->student?->full_name }}
        </button>
        @endforeach
    </div>
</div>
@endif

@else
<div class="card" style="padding:40px;text-align:center;">
    <div style="font-size:48px;margin-bottom:12px;">🎓</div>
    <div style="color:var(--text-muted);">Chưa xét. Nhấn <strong>"Xét TN"</strong> để hệ thống tự động kiểm tra điều kiện cho tất cả SV.</div>
    <div style="font-size:12px;color:var(--text-muted);margin-top:8px;">
        Điều kiện: Hoàn thành CT | Điểm TK ≥ 5.0 | Đủ tín chỉ | GPA ≥ 5.0 | Không bị kỷ luật
    </div>
</div>
@endif

{{-- MODAL đánh dấu thủ công --}}
<div id="markModal" style="display:none;position:fixed;top:0;left:0;right:0;bottom:0;background:rgba(0,0,0,0.5);z-index:1000;justify-content:center;align-items:center;">
    <div class="card" style="padding:24px;max-width:420px;width:90%;">
        <h3 style="font-size:16px;font-weight:600;margin-bottom:16px;"><i class="fa-solid fa-flag" style="margin-right:8px;color:var(--warning);"></i> Đánh dấu thủ công</h3>
        <form method="POST" id="markForm">@csrf
            <label style="display:flex;align-items:center;gap:8px;padding:8px 0;cursor:pointer;">
                <input type="checkbox" name="no_hoc_phi" value="1" id="flag_hp"> Nợ học phí / lệ phí
            </label>
            <label style="display:flex;align-items:center;gap:8px;padding:8px 0;cursor:pointer;">
                <input type="checkbox" name="thieu_ho_so" value="1" id="flag_hs"> Thiếu hồ sơ thực tập
            </label>
            <label style="display:flex;align-items:center;gap:8px;padding:8px 0;cursor:pointer;">
                <input type="checkbox" name="ky_luat" value="1" id="flag_kl"> Đang bị kỷ luật
            </label>
            <div class="form-group" style="margin-top:8px;">
                <label class="form-label">Ghi chú khác</label>
                <input type="text" name="ghi_chu" id="flag_gc" class="form-input" placeholder="VD: Chưa nộp báo cáo TT">
            </div>
            <div class="d-flex gap-3" style="margin-top:16px;">
                <button type="submit" class="btn btn-primary"><i class="fa-solid fa-check"></i> Lưu</button>
                <button type="button" class="btn btn-secondary" onclick="closeMarkModal()">Hủy</button>
            </div>
        </form>
    </div>
</div>

<script>
function openMarkModal(resultId, flags) {
    document.getElementById('markForm').action = '{{ url("dao-tao/tot-nghiep/mark-ineligible") }}/' + resultId;
    document.getElementById('flag_hp').checked = !!(flags && flags.no_hoc_phi);
    document.getElementById('flag_hs').checked = !!(flags && flags.thieu_ho_so);
    document.getElementById('flag_kl').checked = !!(flags && flags.ky_luat);
    document.getElementById('flag_gc').value = (flags && flags.ghi_chu) || '';
    document.getElementById('markModal').style.display = 'flex';
}
function closeMarkModal() {
    document.getElementById('markModal').style.display = 'none';
}
function filterOrg(org, btn) {
    document.querySelectorAll('.org-tab').forEach(b => b.classList.remove('btn-primary'));
    document.querySelectorAll('.org-tab').forEach(b => b.classList.add('btn-secondary'));
    btn.classList.remove('btn-secondary');
    btn.classList.add('btn-primary');
    document.querySelectorAll('.org-row').forEach(row => {
        row.style.display = (org === 'all' || row.dataset.org === org) ? '' : 'none';
    });
}
</script>
@endsection
