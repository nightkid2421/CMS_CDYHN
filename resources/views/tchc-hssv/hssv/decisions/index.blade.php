@extends('layouts.admin')
@section('title', 'Quyết định hành chính')
@section('page-title', 'Quyết định')
@section('breadcrumb')
    <a href="{{ route('dashboard') }}">Dashboard</a><span class="separator">/</span><span>HSSV</span><span class="separator">/</span><span>Quyết định</span>
@endsection
@section('content')
<div class="page-header d-flex justify-between align-center">
    <div><h1 class="page-title">Quyết định hành chính</h1><p class="page-subtitle">Bảo lưu, thôi học, đình chỉ, chuyển trường (HSSV-04)</p></div>
    <a href="{{ route('tchc-hssv.hssv.decisions.create') }}" class="btn btn-primary"><i class="fa-solid fa-plus"></i> Tạo QĐ</a>
</div>
<div class="card" style="padding:16px;margin-bottom:20px;">
    <form method="GET" class="d-flex gap-4 align-center flex-wrap">
        <select name="status" class="form-select" style="max-width:160px;"><option value="">— Trạng thái —</option>
            @foreach(['du_thao'=>'Dự thảo','cho_duyet'=>'Chờ duyệt','da_duyet'=>'Đã duyệt','huy'=>'Đã hủy'] as $v=>$l)<option value="{{ $v }}" {{ request('status')==$v?'selected':'' }}>{{ $l }}</option>@endforeach
        </select>
        <button type="submit" class="btn btn-primary btn-sm"><i class="fa-solid fa-filter"></i> Lọc</button>
    </form>
</div>
<div class="card p-0" style="overflow:hidden;">
    <table class="data-table">
        <thead><tr><th>Số QĐ</th><th>Loại</th><th>Sinh viên</th><th>Ngày QĐ</th><th>Hiệu lực</th><th>TT</th><th style="text-align:right;">Thao tác</th></tr></thead>
        <tbody>
            @forelse($decisions as $d)
            <tr>
                <td style="font-family:var(--font-mono);font-size:13px;">{{ $d->decision_number ?? '—' }}</td>
                <td style="font-weight:600;">{{ $d->decision_type_name }}</td>
                <td>{{ $d->student?->full_name ?? '—' }}</td>
                <td style="font-size:13px;">{{ $d->decision_date?->format('d/m/Y') ?? '—' }}</td>
                <td style="font-size:13px;">{{ $d->effective_from?->format('d/m/Y') ?? '—' }}</td>
                <td><span class="status-badge {{ $d->status === 'da_duyet' ? 'status-active' : ($d->status === 'cho_duyet' ? 'status-warning' : ($d->status === 'huy' ? 'status-danger' : '')) }}">{{ $d->status_label }}</span></td>
                <td style="text-align:right;">
                    <div class="d-flex gap-2 justify-end">
                        <a href="{{ route('tchc-hssv.hssv.decisions.show', $d) }}" class="btn btn-sm btn-info"><i class="fa-solid fa-eye"></i></a>
                        <a href="{{ route('tchc-hssv.hssv.decisions.edit', $d) }}" class="btn btn-sm btn-primary"><i class="fa-solid fa-pen"></i></a>
                        @if($d->status === 'cho_duyet')
                        <form method="POST" action="{{ route('tchc-hssv.hssv.decisions.approve', $d) }}" style="display:inline;">@csrf<button type="submit" class="btn btn-sm btn-success" onclick="return confirm('Duyệt?')"><i class="fa-solid fa-check"></i></button></form>
                        @endif
                    </div>
                </td>
            </tr>
            @empty
            <tr><td colspan="7" class="empty-state"><div class="empty-icon">⚖️</div><div class="empty-text">Chưa có quyết định nào</div></td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div style="margin-top:16px;display:flex;justify-content:center;">{{ $decisions->links() }}</div>
@endsection
