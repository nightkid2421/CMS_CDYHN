@extends('layouts.admin')
@section('title', 'Hồ sơ giấy tờ CB')
@section('page-title', 'Giấy tờ CB')
@section('breadcrumb')
    <a href="{{ route('dashboard') }}">Dashboard</a><span class="separator">/</span><span>TCHC</span><span class="separator">/</span><span>Giấy tờ CB</span>
@endsection
@section('content')
<div class="page-header d-flex justify-between align-center">
    <div><h1 class="page-title">Hồ sơ giấy tờ cán bộ</h1><p class="page-subtitle">Bằng cấp, chứng chỉ, quyết định (TCHC-04)</p></div>
    <a href="{{ route('tchc-hssv.tchc.staff-docs.create') }}" class="btn btn-primary"><i class="fa-solid fa-plus"></i> Thêm giấy tờ</a>
</div>
<div class="card p-0" style="overflow:hidden;">
    <table class="data-table">
        <thead><tr><th>Cán bộ</th><th>Loại</th><th>Tên giấy tờ</th><th>Số hiệu</th><th>Ngày cấp</th><th>Nơi cấp</th><th style="text-align:right;">Thao tác</th></tr></thead>
        <tbody>
            @forelse($staffDocs as $doc)
            <tr>
                <td style="font-weight:600;">{{ $doc->staff?->full_name }}</td>
                <td>{{ $doc->document_type_name }}</td>
                <td>{{ $doc->name }}</td>
                <td style="font-family:var(--font-mono);font-size:13px;">{{ $doc->number ?? '—' }}</td>
                <td style="font-size:13px;">{{ $doc->issued_date?->format('d/m/Y') ?? '—' }}</td>
                <td style="font-size:13px;">{{ $doc->issued_by ?? '—' }}</td>
                <td style="text-align:right;">
                    <a href="{{ route('tchc-hssv.tchc.staff-docs.edit', $doc) }}" class="btn btn-sm btn-primary"><i class="fa-solid fa-pen"></i></a>
                </td>
            </tr>
            @empty
            <tr><td colspan="7" class="empty-state"><div class="empty-icon">📁</div><div class="empty-text">Chưa có giấy tờ nào</div></td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div style="margin-top:16px;display:flex;justify-content:center;">{{ $staffDocs->links() }}</div>
@endsection
