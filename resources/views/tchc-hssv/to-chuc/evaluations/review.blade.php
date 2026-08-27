@extends('layouts.admin')
@section('title', 'Duyệt đánh giá — ' . $evaluation->staff->full_name)
@section('content')
<div class="page-header"><h1 class="page-title">Duyệt đánh giá — {{ $evaluation->staff->full_name }}</h1>
<p class="page-subtitle">{{ $evaluation->staff->staff_code }} · Tháng {{ $evaluation->month }}/{{ $evaluation->year }} · {{ $evaluation->criteriaSet->name }}</p></div>

<div class="card" style="padding:24px;max-width:1000px;">
    <form method="POST" action="{{ route('tchc-hssv.tchc.evaluations.save-review', $evaluation) }}">@csrf
        <table class="data-table" style="margin-bottom:16px;">
            <thead><tr><th style="width:35px;">STT</th><th>Tiêu chí</th><th style="width:70px;">Max</th><th style="width:90px;">CB chấm</th><th style="width:100px;">TP chấm</th><th style="width:180px;">Ghi chú CB</th></tr></thead>
            <tbody>
                @foreach($evaluation->details as $i => $d)
                <tr>
                    <td style="text-align:center;">{{ $i+1 }}</td>
                    <td><strong>{{ $d->criteria->title }}</strong>
                    @if($d->criteria->description)<br><span style="font-size:11px;color:var(--text-muted);">{{ $d->criteria->description }}</span>@endif
                    <input type="hidden" name="scores[{{ $i }}][criteria_id]" value="{{ $d->criteria_id }}"></td>
                    <td style="text-align:center;font-weight:600;color:var(--primary);">{{ $d->criteria->max_score }}</td>
                    <td style="text-align:center;font-weight:600;color:var(--info);">{{ number_format($d->self_score, 1) }}</td>
                    <td>
                        @if($evaluation->status === 'approved')
                        <span style="font-weight:700;text-align:center;display:block;">{{ number_format($d->reviewer_score, 1) }}</span>
                        @else
                        <input type="number" name="scores[{{ $i }}][reviewer_score]" class="form-input reviewer-input" value="{{ $d->reviewer_score ?? $d->self_score }}" min="0" max="{{ $d->criteria->max_score }}" step="0.5" required style="text-align:center;" onchange="calcReview()">
                        @endif
                    </td>
                    <td style="font-size:12px;color:var(--text-muted);">{{ $d->note ?? '—' }}</td>
                </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr style="background:var(--glass-bg);font-weight:700;">
                    <td colspan="3" style="text-align:right;">TỔNG:</td>
                    <td style="text-align:center;color:var(--info);">{{ number_format($evaluation->self_total_score, 1) }}</td>
                    <td style="text-align:center;font-size:18px;color:var(--success);" id="totalReview">{{ number_format($evaluation->reviewer_total_score ?? 0, 1) }}</td>
                    <td>/ {{ $evaluation->criteriaSet->total_max_score }}</td>
                </tr>
            </tfoot>
        </table>

        @if($evaluation->status !== 'approved')
        <div class="form-group"><label class="form-label">Ghi chú trưởng phòng</label><textarea name="note" class="form-input" rows="2" placeholder="Nhận xét chung...">{{ $evaluation->note }}</textarea></div>
        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-success" onclick="return confirm('Xác nhận duyệt?')"><i class="fa-solid fa-check-double"></i> Duyệt & Xếp loại</button>
            <a href="{{ route('tchc-hssv.tchc.evaluations.index') }}" class="btn btn-secondary">Quay lại</a>
        </div>
        @else
        <div style="padding:16px;background:var(--success-bg, #d4edda);border-radius:10px;text-align:center;">
            <div style="font-size:24px;font-weight:700;color:var(--success);">{{ $evaluation->grade_label }}</div>
            <div style="font-size:13px;color:var(--text-muted);">Duyệt bởi {{ $evaluation->reviewer->name ?? '—' }} · {{ $evaluation->reviewed_at?->format('d/m/Y H:i') }}</div>
            @if($evaluation->note)<div style="margin-top:8px;font-size:13px;">{{ $evaluation->note }}</div>@endif
        </div>
        <a href="{{ route('tchc-hssv.tchc.evaluations.index') }}" class="btn btn-secondary" style="margin-top:16px;"><i class="fa-solid fa-arrow-left"></i> Quay lại</a>
        @endif
    </form>
</div>
@endsection
@push('scripts')
<script>
function calcReview(){let t=0;document.querySelectorAll('.reviewer-input').forEach(i=>t+=parseFloat(i.value)||0);document.getElementById('totalReview').textContent=t.toFixed(1);}
calcReview();
</script>
@endpush
