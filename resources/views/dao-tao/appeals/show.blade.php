@extends('layouts.admin')
@section('title', 'Chi tiết phúc khảo')
@section('content')
<div class="page-header"><h1 class="page-title">Đơn phúc khảo #{{ $gradeAppeal->id }}</h1></div>
<div class="d-flex gap-4 flex-wrap">
    <div class="card" style="flex:2;padding:24px;">
        <h3 style="font-size:15px;font-weight:600;margin-bottom:12px;">Thông tin</h3>
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;">
            <div><span style="font-size:12px;color:var(--text-muted);">Sinh viên</span><div style="font-weight:600;">{{ $gradeAppeal->student?->full_name }}</div></div>
            <div><span style="font-size:12px;color:var(--text-muted);">Môn</span><div>{{ $gradeAppeal->grade?->classSubject?->subject?->name }}</div></div>
            <div><span style="font-size:12px;color:var(--text-muted);">Điểm cũ</span><div style="font-size:20px;font-weight:700;">{{ $gradeAppeal->old_score ?? $gradeAppeal->grade?->average_score ?? '—' }}</div></div>
            <div><span style="font-size:12px;color:var(--text-muted);">Điểm mới</span><div style="font-size:20px;font-weight:700;color:var(--success);">{{ $gradeAppeal->new_score ?? '—' }}</div></div>
            <div style="grid-column:1/-1;"><span style="font-size:12px;color:var(--text-muted);">Lý do</span><div style="background:var(--glass-bg-hover);padding:12px;border-radius:8px;margin-top:4px;">{{ $gradeAppeal->reason }}</div></div>
        </div>
    </div>
    @if($gradeAppeal->status === 'cho_xu_ly' || $gradeAppeal->status === 'dang_xu_ly')
    <div class="card" style="flex:1;padding:24px;">
        <h3 style="font-size:15px;font-weight:600;margin-bottom:12px;">Xử lý</h3>
        <form method="POST" action="{{ route('dao-tao.dt.appeals.resolve', $gradeAppeal) }}">@csrf
            <div class="form-group"><label class="form-label">Kết quả *</label><select name="status" class="form-select" required><option value="chap_nhan">Chấp nhận</option><option value="tu_choi">Từ chối</option></select></div>
            <div class="form-group"><label class="form-label">Điểm mới</label><input type="number" name="new_score" class="form-input" min="0" max="10" step="0.5"></div>
            <div class="form-group"><label class="form-label">Ghi chú</label><textarea name="resolution_note" class="form-input" rows="2"></textarea></div>
            <button type="submit" class="btn btn-primary" onclick="return confirm('Xác nhận?')"><i class="fa-solid fa-gavel"></i> Xử lý</button>
        </form>
    </div>
    @endif
</div>
@endsection
