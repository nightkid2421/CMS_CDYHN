@extends('layouts.admin')

@section('title', 'Hồ sơ tuyển sinh (Tầng 2)')
@section('page-title', 'Tuyển sinh — Hồ sơ tuyển sinh')
@section('breadcrumb')
    <a href="{{ route('dashboard') }}" class="text-decoration-none text-muted">Dashboard</a> / <a href="{{ route('tuyen-sinh.dashboard') }}" class="text-decoration-none text-muted">Tuyển sinh</a> / <span class="text-dark">Hồ sơ tuyển sinh</span>
@endsection

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
    <div>
        <h3 class="fw-bold mb-1 text-dark" style="font-size: 22px;">Hồ sơ xét tuyển & Điểm học bạ (Tầng 2)</h3>
        <p class="text-muted small mb-0">Thẩm định 8 loại giấy tờ hồ sơ và chấm điểm học bạ theo tổ hợp xét tuyển Y Dược</p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('tuyen-sinh.candidates.index') }}" class="btn btn-outline-secondary btn-sm px-3 bg-white" style="border-radius:6px; height: 36px; border-color:#cbd5e1;">
            <i class="fa-solid fa-arrow-left me-1"></i> Danh sách dự tuyển
        </a>
        <a href="{{ route('tuyen-sinh.notices.index') }}" class="btn btn-success fw-bold btn-sm px-3" style="background:#10b981; border:none; border-radius:6px; height: 36px;">
            <i class="fa-solid fa-certificate me-1"></i> Giấy báo trúng tuyển
        </a>
    </div>
</div>

{{-- Bộ lọc hồ sơ --}}
<div class="card p-2 px-3 shadow-sm border bg-white mb-3" style="border-radius: 10px; border-color: #e2e8f0 !important;">
    <form method="GET" action="{{ route('tuyen-sinh.profiles.index') }}" class="d-flex align-items-center gap-2 flex-wrap">
        <div class="input-group input-group-sm" style="max-width: 250px;">
            <span class="input-group-text bg-white border-end-0 text-muted" style="border-color: #cbd5e1;"><i class="fa-solid fa-magnifying-glass"></i></span>
            <input type="text" name="search" class="form-control border-start-0 ps-1" placeholder="Tìm tên, SĐT, mã hồ sơ..." value="{{ request('search') }}" style="border-color: #cbd5e1; font-size: 13px;">
        </div>

        <div style="min-width: 160px;">
            <select name="crm_status" class="form-select form-select-sm" style="border-color: #cbd5e1; font-size: 13px;">
                <option value="">-- Tất cả trạng thái --</option>
                <option value="da_nop_ho_so" {{ request('crm_status') === 'da_nop_ho_so' ? 'selected' : '' }}>📑 Đã nộp hồ sơ</option>
                <option value="hen_nop_ho_so" {{ request('crm_status') === 'hen_nop_ho_so' ? 'selected' : '' }}>📅 Hẹn nộp hồ sơ</option>
                <option value="da_trung_tuyen" {{ request('crm_status') === 'da_trung_tuyen' ? 'selected' : '' }}>🎓 Đã trúng tuyển</option>
            </select>
        </div>

        <div style="min-width: 150px;">
            <select name="major_name" class="form-select form-select-sm" style="border-color: #cbd5e1; font-size: 13px;">
                <option value="">-- Tất cả ngành --</option>
                @foreach($majors as $m)
                <option value="{{ $m }}" {{ request('major_name') === $m ? 'selected' : '' }}>{{ $m }}</option>
                @endforeach
            </select>
        </div>

        <button type="submit" class="btn btn-primary btn-sm px-3 fw-bold" style="background:#0284c7; border:none; border-radius: 6px;">
            <i class="fa-solid fa-filter me-1"></i> Lọc hồ sơ
        </button>
        <a href="{{ route('tuyen-sinh.profiles.index') }}" class="btn btn-outline-secondary btn-sm px-2" style="border-radius: 6px;">
            <i class="fa-solid fa-rotate-left"></i>
        </a>
    </form>
</div>

{{-- Bảng danh sách Hồ sơ xét tuyển --}}
<div class="card shadow-sm border bg-white mb-3" style="border-radius: 10px; border-color: #e2e8f0 !important; overflow: hidden;">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 text-nowrap" style="font-size: 13px;">
            <thead style="background: #f8fafc; border-bottom: 2px solid #e2e8f0; color: #475569; font-size: 12.5px; font-weight: 600;">
                <tr>
                    <th>Mã HS</th>
                    <th>Họ và tên thí sinh</th>
                    <th>Điện thoại</th>
                    <th>Ngành xét tuyển</th>
                    <th>Tư vấn viên</th>
                    <th class="text-center">Tổ hợp môn</th>
                    <th class="text-center">Tổng điểm</th>
                    <th class="text-center">Kết quả xét</th>
                    <th style="width: 170px;">Tiến độ giấy tờ</th>
                    <th class="text-end pe-3">Thao tác</th>
                </tr>
            </thead>
            <tbody>
                @forelse($candidates as $c)
                @php
                    $score = $c->score;
                    $totalDocs = $c->documents->count();
                    $submittedDocs = $c->documents->where('submitted', true)->count();
                    $docPct = $totalDocs > 0 ? round(($submittedDocs / $totalDocs) * 100) : 0;
                @endphp
                <tr>
                    <td>
                        <a href="{{ route('tuyen-sinh.profiles.show', $c->id) }}" class="fw-bold text-decoration-none" style="color: #0284c7;">
                            {{ $c->candidate_code }}
                        </a>
                    </td>
                    <td>
                        <strong class="text-dark">{{ $c->full_name }}</strong>
                        <small class="text-muted d-block">{{ $c->high_school ?: ($c->address ?: $c->province) }}</small>
                    </td>
                    <td>
                        <a href="tel:{{ $c->phone }}" class="text-dark text-decoration-none fw-bold">
                            {{ $c->phone }}
                        </a>
                    </td>
                    <td>
                        <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-2 py-1 fw-bold">{{ $c->major_name }}</span>
                    </td>
                    <td>
                        @if($c->assignedUser)
                            <span class="badge bg-info-subtle text-primary border border-info-subtle px-2 py-1 fw-bold" title="{{ $c->assignedUser->full_name ?: $c->assignedUser->username }}">
                                <i class="fa-solid fa-headset me-1"></i>{{ $c->assignedUser->username }}
                            </span>
                        @else
                            <span class="badge bg-light text-muted border border-secondary-subtle px-2 py-1">
                                Chưa chia
                            </span>
                        @endif
                    </td>
                    <td class="text-center">
                        @if($score && $score->combination_code)
                            <span class="badge bg-info-subtle text-info border border-info-subtle px-2 py-0 fw-bold">{{ $score->combination_code }}</span>
                            <small class="text-muted d-block">
                                {{ $score->subject_1_score }} - {{ $score->subject_2_score }} - {{ $score->subject_3_score }}
                            </small>
                        @else
                            <span class="text-muted small">—</span>
                        @endif
                    </td>
                    <td class="text-center">
                        @if($score && $score->final_score > 0)
                            <span class="fs-6 fw-bold text-primary">{{ $score->final_score }}</span>
                            @if($score->priority_score > 0)
                                <small class="text-muted d-block">(+{{ $score->priority_score }} UT)</small>
                            @endif
                        @else
                            <span class="text-muted small">—</span>
                        @endif
                    </td>
                    <td class="text-center">
                        @if($score && $score->evaluation_result === 'dat')
                            <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1"><i class="fa-solid fa-check me-1"></i>Trúng tuyển</span>
                        @elseif($score && $score->evaluation_result === 'khong_dat')
                            <span class="badge bg-danger-subtle text-danger border border-danger-subtle px-2 py-1"><i class="fa-solid fa-xmark me-1"></i>Chưa đạt</span>
                        @else
                            <span class="badge bg-warning-subtle text-warning border border-warning-subtle px-2 py-1 text-dark"><i class="fa-solid fa-hourglass-half me-1"></i>Chờ chấm</span>
                        @endif
                    </td>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <div class="progress flex-grow-1" style="height: 8px; border-radius: 4px;">
                                <div class="progress-bar {{ $docPct == 100 ? 'bg-success' : 'bg-primary' }}" style="width: {{ $docPct }}%"></div>
                            </div>
                            <span class="small fw-bold {{ $docPct == 100 ? 'text-success' : 'text-muted' }}">{{ $submittedDocs }}/{{ $totalDocs }}</span>
                        </div>
                    </td>
                    <td class="text-end pe-3">
                        <a href="{{ route('tuyen-sinh.profiles.show', $c->id) }}" class="btn btn-sm btn-outline-primary fw-bold py-0 px-2" style="font-size: 12px;">
                            <i class="fa-solid fa-pen-to-square me-1"></i> Thẩm định & Chấm điểm
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="10" class="text-center text-muted py-5">
                        <i class="fa-solid fa-file-circle-question fa-2x text-muted mb-2"></i>
                        <p class="mb-0">Chưa có hồ sơ tuyển sinh nào theo điều kiện tìm kiếm.</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4 d-flex justify-content-between align-items-center">
        <span class="text-muted small">Hiển thị {{ $candidates->count() }} / {{ $candidates->total() }} hồ sơ</span>
        {{ $candidates->links('pagination::bootstrap-5') }}
    </div>
</div>
@endsection
