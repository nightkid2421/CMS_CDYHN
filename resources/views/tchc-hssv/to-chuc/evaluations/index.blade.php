@extends('layouts.admin')
@section('title', 'Đánh giá cán bộ')
@section('content')
<div class="page-header d-flex justify-between align-center">
    <div><h1 class="page-title">Đánh giá cán bộ hàng tháng</h1></div>
    <div class="d-flex gap-2">
        <a href="{{ route('tchc-hssv.tchc.evaluations.criteria') }}" class="btn btn-secondary"><i class="fa-solid fa-cog"></i> Tiêu chí</a>
    </div>
</div>

{{-- Generate form --}}
<div class="card" style="padding:20px;margin-bottom:20px;">
    <h3 style="font-size:14px;font-weight:600;margin-bottom:12px;"><i class="fa-solid fa-wand-magic-sparkles" style="color:var(--primary);margin-right:6px;"></i> Tạo phiếu đánh giá hàng loạt</h3>
    <form method="POST" action="{{ route('tchc-hssv.tchc.evaluations.generate') }}" class="d-flex gap-3 align-end flex-wrap">@csrf
        <div class="form-group" style="margin:0;">
            <label class="form-label" style="font-size:12px;">Bộ tiêu chí</label>
            <select name="criteria_set_id" class="form-select" required>
                <option value="">— Chọn —</option>
                @foreach(\App\Models\EvaluationCriteriaSet::active()->get() as $cs)
                <option value="{{ $cs->id }}">{{ $cs->name }} ({{ $cs->total_max_score }}đ)</option>
                @endforeach
            </select>
        </div>
        <div class="form-group" style="margin:0;"><label class="form-label" style="font-size:12px;">Tháng</label><input type="number" name="month" class="form-input" value="{{ date('m') }}" min="1" max="12" required style="width:80px;"></div>
        <div class="form-group" style="margin:0;"><label class="form-label" style="font-size:12px;">Năm</label><input type="number" name="year" class="form-input" value="{{ date('Y') }}" required style="width:100px;"></div>
        <button type="submit" class="btn btn-primary" onclick="return confirm('Tạo phiếu cho TẤT CẢ cán bộ đang làm?')"><i class="fa-solid fa-paper-plane"></i> Tạo phiếu</button>
    </form>
</div>

{{-- Filter --}}
<div class="card" style="padding:16px;margin-bottom:16px;">
    <form class="d-flex gap-3 flex-wrap align-end">
        <div class="form-group" style="margin:0;"><label class="form-label" style="font-size:12px;">Tháng</label>
        <select name="month" class="form-select" style="width:90px;"><option value="">Tất cả</option>@for($m=1;$m<=12;$m++)<option value="{{ $m }}" {{ request('month')==$m?'selected':'' }}>{{ $m }}</option>@endfor</select></div>
        <div class="form-group" style="margin:0;"><label class="form-label" style="font-size:12px;">Năm</label>
        <select name="year" class="form-select" style="width:110px;"><option value="">Tất cả</option>@foreach($years as $y)<option value="{{ $y }}" {{ request('year')==$y?'selected':'' }}>{{ $y }}</option>@endforeach</select></div>
        <div class="form-group" style="margin:0;"><label class="form-label" style="font-size:12px;">Trạng thái</label>
        <select name="status" class="form-select" style="width:130px;"><option value="">Tất cả</option>
        <option value="draft" {{ request('status')=='draft'?'selected':'' }}>Nháp</option>
        <option value="submitted" {{ request('status')=='submitted'?'selected':'' }}>Đã nộp</option>
        <option value="approved" {{ request('status')=='approved'?'selected':'' }}>Đã duyệt</option>
        </select></div>
        <button type="submit" class="btn btn-primary btn-sm"><i class="fa-solid fa-filter"></i> Lọc</button>
    </form>
</div>

{{-- List --}}
<div class="card p-0" style="overflow:hidden;">
    <table class="data-table">
        <thead><tr><th>Cán bộ</th><th>Tháng/Năm</th><th>Tự chấm</th><th>Trưởng phòng</th><th>Xếp loại</th><th>Trạng thái</th><th style="text-align:right;">Thao tác</th></tr></thead>
        <tbody>
            @forelse($evaluations as $e)
            <tr>
                <td><span style="font-weight:600;">{{ $e->staff->full_name ?? '—' }}</span><br><span style="font-size:11px;color:var(--text-muted);">{{ $e->staff->staff_code ?? '' }}</span></td>
                <td>{{ $e->month }}/{{ $e->year }}</td>
                <td style="text-align:center;font-weight:600;">{{ $e->self_total_score ?? '—' }}</td>
                <td style="text-align:center;font-weight:600;">{{ $e->reviewer_total_score ?? '—' }}</td>
                <td>
                    @if($e->final_grade)
                    @php $gc = match($e->final_grade){ 'xuat_sac'=>'#34C759', 'tot'=>'#007AFF', 'kha'=>'#FF9500', 'trung_binh'=>'#8E8E93', default=>'#FF3B30' }; @endphp
                    <span style="display:inline-block;padding:2px 10px;border-radius:12px;background:{{ $gc }}20;color:{{ $gc }};font-weight:600;font-size:12px;">{{ $e->grade_label }}</span>
                    @else — @endif
                </td>
                <td>
                    @php $sc = match($e->status){ 'draft'=>'status-disabled', 'submitted'=>'status-info', 'approved'=>'status-active', default=>'status-disabled' }; @endphp
                    <span class="status-badge {{ $sc }}">{{ $e->status_label }}</span>
                </td>
                <td style="text-align:right;">
                    @if($e->status === 'draft')
                    <a href="{{ route('tchc-hssv.tchc.evaluations.self-score', $e) }}" class="btn btn-sm btn-primary" title="Tự chấm"><i class="fa-solid fa-pen"></i></a>
                    @elseif($e->status === 'submitted')
                    <a href="{{ route('tchc-hssv.tchc.evaluations.review', $e) }}" class="btn btn-sm btn-success" title="Duyệt"><i class="fa-solid fa-check"></i></a>
                    @else
                    <a href="{{ route('tchc-hssv.tchc.evaluations.review', $e) }}" class="btn btn-sm btn-secondary" title="Xem"><i class="fa-solid fa-eye"></i></a>
                    @endif
                </td>
            </tr>
            @empty
            <tr><td colspan="7" class="empty-state"><div class="empty-icon">📋</div><div class="empty-text">Chưa có phiếu đánh giá nào</div></td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div style="margin-top:16px;display:flex;justify-content:center;">{{ $evaluations->links() }}</div>
@endsection
