@extends('layouts.admin')
@section('title', 'Tự đánh giá — ' . $evaluation->staff->full_name)
@section('content')
<div class="page-header"><h1 class="page-title">Phiếu tự đánh giá — {{ $evaluation->staff->full_name }}</h1>
<p class="page-subtitle">Tháng {{ $evaluation->month }}/{{ $evaluation->year }} · Bộ tiêu chí: {{ $evaluation->criteriaSet->name }} ({{ $evaluation->criteriaSet->total_max_score }}đ)</p></div>

<div class="card" style="padding:24px;max-width:900px;">
    <form method="POST" action="{{ route('tchc-hssv.tchc.evaluations.save-self-score', $evaluation) }}">@csrf
        <table class="data-table" style="margin-bottom:16px;">
            <thead><tr><th style="width:40px;">STT</th><th>Tiêu chí</th><th style="width:80px;">Tối đa</th><th style="width:100px;">Tự chấm</th><th style="width:200px;">Ghi chú</th></tr></thead>
            <tbody>
                @foreach($evaluation->details as $i => $d)
                <tr>
                    <td style="text-align:center;">{{ $i+1 }}</td>
                    <td>
                        <strong>{{ $d->criteria->title }}</strong>
                        @if($d->criteria->description)<br><span style="font-size:12px;color:var(--text-muted);">{{ $d->criteria->description }}</span>@endif
                        <input type="hidden" name="scores[{{ $i }}][criteria_id]" value="{{ $d->criteria_id }}">
                    </td>
                    <td style="text-align:center;font-weight:600;color:var(--primary);">{{ $d->criteria->max_score }}</td>
                    <td><input type="number" name="scores[{{ $i }}][self_score]" class="form-input score-input" value="{{ $d->self_score }}" min="0" max="{{ $d->criteria->max_score }}" step="0.5" required style="text-align:center;" onchange="calcTotal()"></td>
                    <td><input type="text" name="scores[{{ $i }}][note]" class="form-input" value="{{ $d->note }}" placeholder="Ghi chú..." style="font-size:12px;"></td>
                </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr style="background:var(--glass-bg);font-weight:700;">
                    <td colspan="3" style="text-align:right;">TỔNG:</td>
                    <td style="text-align:center;font-size:18px;color:var(--primary);" id="totalSelf">0</td>
                    <td>/ {{ $evaluation->criteriaSet->total_max_score }}</td>
                </tr>
            </tfoot>
        </table>
        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-primary" onclick="return confirm('Nộp phiếu tự đánh giá?')"><i class="fa-solid fa-paper-plane"></i> Nộp phiếu</button>
            <a href="{{ route('tchc-hssv.tchc.evaluations.index') }}" class="btn btn-secondary">Hủy</a>
        </div>
    </form>
</div>
@endsection
@push('scripts')
<script>
function calcTotal(){let t=0;document.querySelectorAll('.score-input').forEach(i=>t+=parseFloat(i.value)||0);document.getElementById('totalSelf').textContent=t;}
calcTotal();
</script>
@endpush
