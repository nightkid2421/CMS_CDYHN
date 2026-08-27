@extends('layouts.admin')
@section('title', 'Phúc khảo')
@section('page-title', 'Phúc khảo')
@section('breadcrumb')<a href="{{ route('dashboard') }}">Dashboard</a><span class="separator">/</span><span>Đào tạo</span><span class="separator">/</span><span>Phúc khảo</span>@endsection
@section('content')
<div class="page-header"><h1 class="page-title">Đơn phúc khảo</h1></div>
<div class="card" style="padding:16px;margin-bottom:20px;">
    <form method="GET" class="d-flex gap-4 align-center">
        <select name="status" class="form-select" style="max-width:160px;"><option value="">— TT —</option>@foreach(['cho_xu_ly'=>'Chờ xử lý','dang_xu_ly'=>'Đang xử lý','chap_nhan'=>'Chấp nhận','tu_choi'=>'Từ chối'] as $v=>$l)<option value="{{ $v }}" {{ request('status')==$v?'selected':'' }}>{{ $l }}</option>@endforeach</select>
        <button type="submit" class="btn btn-primary btn-sm"><i class="fa-solid fa-filter"></i></button>
    </form>
</div>
<div class="card p-0" style="overflow:hidden;">
    <table class="data-table">
        <thead><tr><th>SV</th><th>Môn</th><th>Lý do</th><th>Điểm cũ</th><th>Điểm mới</th><th>TT</th><th style="text-align:right;">Thao tác</th></tr></thead>
        <tbody>
            @forelse($appeals as $a)
            <tr>
                <td style="font-weight:600;">{{ $a->student?->full_name }}</td>
                <td>{{ $a->grade?->classSubject?->subject?->name }}</td>
                <td style="max-width:200px;font-size:13px;overflow:hidden;text-overflow:ellipsis;">{{ Str::limit($a->reason, 80) }}</td>
                <td style="text-align:center;">{{ $a->old_score ?? '—' }}</td>
                <td style="text-align:center;font-weight:700;">{{ $a->new_score ?? '—' }}</td>
                <td><span class="status-badge {{ $a->status === 'chap_nhan' ? 'status-active' : ($a->status === 'tu_choi' ? 'status-danger' : 'status-warning') }}">{{ $a->status_label }}</span></td>
                <td style="text-align:right;"><a href="{{ route('dao-tao.dt.appeals.show', $a) }}" class="btn btn-sm btn-info"><i class="fa-solid fa-eye"></i></a></td>
            </tr>
            @empty
            <tr><td colspan="7" class="empty-state"><div class="empty-icon">📮</div><div class="empty-text">Không có đơn phúc khảo</div></td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div style="margin-top:16px;display:flex;justify-content:center;">{{ $appeals->links() }}</div>
@endsection
