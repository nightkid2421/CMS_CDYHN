@extends('layouts.admin')
@section('title', 'Đợt xét tốt nghiệp')
@section('page-title', 'Xét TN')
@section('breadcrumb')<a href="{{ route('dashboard') }}">Dashboard</a><span class="separator">/</span><span>Tốt nghiệp</span><span class="separator">/</span><span>Đợt xét</span>@endsection
@section('content')
<div class="page-header d-flex justify-between align-center">
    <div><h1 class="page-title">Đợt xét tốt nghiệp</h1></div>
    <a href="{{ route('dao-tao.tn.batches.create') }}" class="btn btn-primary"><i class="fa-solid fa-plus"></i> Tạo đợt xét</a>
</div>
<div class="card p-0" style="overflow:hidden;">
    <table class="data-table">
        <thead><tr><th>Tên đợt</th><th>Khóa</th><th>CTĐT</th><th>Số QĐ</th><th style="text-align:center;">Tổng SV</th><th style="text-align:center;">Đủ ĐK</th><th style="text-align:center;">Không đủ</th><th>TT</th><th style="text-align:right;">Thao tác</th></tr></thead>
        <tbody>
            @forelse($graduationBatches as $gb)
            @php $ineligibleCount = $gb->results_count - $gb->eligible_results_count; @endphp
            <tr>
                <td style="font-weight:600;">{{ $gb->name }}</td>
                <td style="font-size:13px;">{{ $gb->batch?->name ?? '—' }}</td>
                <td style="font-size:13px;">{{ $gb->trainingProgram?->name ?? '—' }}</td>
                <td style="font-family:var(--font-mono);font-size:12px;">{{ $gb->decision_number ?? '—' }}</td>
                <td style="text-align:center;font-weight:600;">{{ $gb->results_count }}</td>
                <td style="text-align:center;font-weight:700;color:var(--success);">{{ $gb->eligible_results_count }}</td>
                <td style="text-align:center;font-weight:700;color:{{ $ineligibleCount > 0 ? 'var(--danger)' : 'var(--text-muted)' }};">{{ $ineligibleCount }}</td>
                <td><span class="status-badge {{ $gb->status === 'da_cap_bang' ? 'status-active' : ($gb->status === 'da_duyet' ? 'status-info' : 'status-warning') }}">{{ $gb->status_label }}</span></td>
                <td style="text-align:right;">
                    <div class="d-flex gap-2 justify-end">
                        <a href="{{ route('dao-tao.tn.batches.show', $gb) }}" class="btn btn-sm btn-info"><i class="fa-solid fa-eye"></i></a>
                        <a href="{{ route('dao-tao.tn.batches.edit', $gb) }}" class="btn btn-sm btn-primary"><i class="fa-solid fa-pen"></i></a>
                    </div>
                </td>
            </tr>
            @empty
            <tr><td colspan="9" class="empty-state"><div class="empty-icon">🎓</div><div class="empty-text">Chưa có đợt xét TN</div></td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div style="margin-top:16px;display:flex;justify-content:center;">{{ $graduationBatches->links() }}</div>
@endsection
