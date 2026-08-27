@extends('layouts.admin')
@section('title', 'Kết quả tốt nghiệp')
@section('page-title', 'KQ TN')
@section('content')
<div class="page-header d-flex justify-between align-center">
    <div><h1 class="page-title">Kết quả tốt nghiệp</h1></div>
    <form method="GET" class="d-flex gap-3 align-center">
        <select name="batch_id" class="form-select" style="max-width:220px;"><option value="">— Đợt xét —</option>@foreach($batches as $b)<option value="{{ $b->id }}" {{ request('batch_id')==$b->id?'selected':'' }}>{{ $b->name }}</option>@endforeach</select>
        <select name="eligible" class="form-select" style="max-width:120px;"><option value="">— ĐK —</option><option value="1" {{ request('eligible')=='1'?'selected':'' }}>Đủ ĐK</option><option value="0" {{ request('eligible')=='0'?'selected':'' }}>Không đủ</option></select>
        <button type="submit" class="btn btn-primary btn-sm"><i class="fa-solid fa-filter"></i></button>
    </form>
</div>
<div class="card p-0" style="overflow:hidden;">
    <table class="data-table">
        <thead><tr><th>MSSV</th><th>Họ tên</th><th>Đợt</th><th style="text-align:center;">GPA</th><th style="text-align:center;">TC</th><th>XL</th><th>Đủ ĐK</th><th>Lý do</th></tr></thead>
        <tbody>
            @forelse($results as $r)
            <tr><td style="font-family:var(--font-mono);font-size:13px;">{{ $r->student?->student_code }}</td><td style="font-weight:600;">{{ $r->student?->full_name }}</td><td style="font-size:12px;">{{ $r->graduationBatch?->name }}</td><td style="text-align:center;font-weight:700;">{{ number_format($r->gpa, 2) }}</td><td style="text-align:center;">{{ $r->total_credits_earned }}</td><td>{{ $r->classification_label }}</td><td style="text-align:center;">@if($r->is_eligible)<i class="fa-solid fa-check" style="color:var(--success);"></i>@else<i class="fa-solid fa-xmark" style="color:var(--danger);"></i>@endif</td><td style="font-size:12px;">{{ $r->reason_ineligible }}</td></tr>
            @empty
            <tr><td colspan="8" class="empty-state"><div class="empty-icon">🎓</div><div class="empty-text">Chưa có kết quả</div></td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div style="margin-top:16px;display:flex;justify-content:center;">{{ $results->links() }}</div>
@endsection
