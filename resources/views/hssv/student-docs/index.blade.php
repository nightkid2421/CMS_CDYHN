@extends('layouts.admin')
@section('title', 'Giấy tờ hồ sơ SV')
@section('page-title', 'Giấy tờ SV')
@section('breadcrumb')
    <a href="{{ route('dashboard') }}">Dashboard</a><span class="separator">/</span><span>HSSV</span><span class="separator">/</span><span>Giấy tờ SV</span>
@endsection
@section('content')
<div class="page-header d-flex justify-between align-center">
    <div><h1 class="page-title">Giấy tờ hồ sơ sinh viên</h1><p class="page-subtitle">Quản lý giấy tờ nộp khi nhập học (HSSV-02)</p></div>
    <a href="{{ route('tchc-hssv.hssv.documents.checklist') }}" class="btn btn-primary"><i class="fa-solid fa-plus"></i> Thêm giấy tờ</a>
</div>
<div class="card p-0" style="overflow:hidden;">
    <table class="data-table">
        <thead><tr><th>Sinh viên</th><th>Loại</th><th>Tên giấy tờ</th><th>Nộp bản gốc</th><th>Ngày nộp</th><th style="text-align:right;">Thao tác</th></tr></thead>
        <tbody>
            @forelse($studentDocs as $doc)
            <tr>
                <td style="font-weight:600;">{{ $doc->student?->full_name }}</td>
                <td>{{ $doc->document_type_name }}</td>
                <td>{{ $doc->name }}</td>
                <td>@if($doc->is_original)<span class="status-badge status-active">Bản gốc</span>@else <span class="status-badge">Bản sao</span> @endif</td>
                <td style="font-size:13px;">{{ $doc->submitted_date?->format('d/m/Y') ?? '—' }}</td>
                <td style="text-align:right;"><a href="{{ route('tchc-hssv.hssv.documents.update-checklist', $doc) }}" class="btn btn-sm btn-primary"><i class="fa-solid fa-pen"></i></a></td>
            </tr>
            @empty
            <tr><td colspan="6" class="empty-state"><div class="empty-icon">📂</div><div class="empty-text">Chưa có giấy tờ nào</div></td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div style="margin-top:16px;display:flex;justify-content:center;">{{ $studentDocs->links() }}</div>
@endsection
