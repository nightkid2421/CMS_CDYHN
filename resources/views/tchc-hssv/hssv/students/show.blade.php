@extends('layouts.admin')
@section('title', $student->full_name)
@section('page-title', 'Hồ sơ sinh viên')
@section('breadcrumb')
    <a href="{{ route('dashboard') }}">Dashboard</a><span class="separator">/</span>
    <a href="{{ route('tchc-hssv.hssv.students.index') }}">Sinh viên</a><span class="separator">/</span>
    <span>{{ $student->full_name }}</span>
@endsection
@section('content')
<div class="page-header d-flex justify-between align-center">
    <div>
        <h1 class="page-title">{{ $student->full_name }}</h1>
        <p class="page-subtitle">{{ $student->student_code }} · <span class="status-badge {{ $student->status_color }}">{{ $student->status_label }}</span></p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('tchc-hssv.hssv.students.edit', $student) }}" class="btn btn-primary"><i class="fa-solid fa-pen"></i> Sửa</a>
        <a href="{{ route('tchc-hssv.hssv.students.index') }}" class="btn btn-secondary"><i class="fa-solid fa-arrow-left"></i> Quay lại</a>
    </div>
</div>

<div class="d-flex gap-4 flex-wrap">
    <div style="flex:1;min-width:320px;">
        <div class="card" style="padding:24px;margin-bottom:20px;">
            <h3 style="font-size:15px;font-weight:600;margin-bottom:16px;"><i class="fa-solid fa-id-card" style="margin-right:8px;color:var(--primary);"></i> Thông tin cá nhân</h3>
            <table style="width:100%;font-size:14px;">
                <tr><td style="padding:6px 0;color:var(--text-muted);width:130px;">MSSV</td><td style="font-weight:600;font-family:var(--font-mono);">{{ $student->student_code }}</td></tr>
                <tr><td style="padding:6px 0;color:var(--text-muted);">Họ tên</td><td style="font-weight:600;">{{ $student->full_name }}</td></tr>
                <tr><td style="padding:6px 0;color:var(--text-muted);">Giới tính</td><td>{{ $student->gender_label }}</td></tr>
                <tr><td style="padding:6px 0;color:var(--text-muted);">Ngày sinh</td><td>{{ $student->birth_date?->format('d/m/Y') ?? '—' }}</td></tr>
                <tr><td style="padding:6px 0;color:var(--text-muted);">Nơi sinh</td><td>{{ $student->birth_place ?? '—' }}</td></tr>
                <tr><td style="padding:6px 0;color:var(--text-muted);">CCCD</td><td>{{ $student->id_number ?? '—' }}</td></tr>
                <tr><td style="padding:6px 0;color:var(--text-muted);">Dân tộc</td><td>{{ $student->ethnicity ?? '—' }}</td></tr>
                <tr><td style="padding:6px 0;color:var(--text-muted);">Tôn giáo</td><td>{{ $student->religion ?? '—' }}</td></tr>
                <tr><td style="padding:6px 0;color:var(--text-muted);">SĐT</td><td>{{ $student->phone ?? '—' }}</td></tr>
                <tr><td style="padding:6px 0;color:var(--text-muted);">Email</td><td>{{ $student->email ?? '—' }}</td></tr>
                <tr><td style="padding:6px 0;color:var(--text-muted);">Nhập học</td><td>{{ $student->enrollment_date?->format('d/m/Y') ?? '—' }}</td></tr>
                <tr><td style="padding:6px 0;color:var(--text-muted);">Khóa</td><td style="font-weight:600;">{{ $student->batch?->name ?? '— Chưa gán —' }}</td></tr>
                <tr><td style="padding:6px 0;color:var(--text-muted);">Lớp</td><td style="font-weight:600;color:var(--primary);">
                    @if($student->studentClass)
                    <a href="{{ route('tchc-hssv.hssv.classes.show', $student->studentClass) }}" style="color:var(--primary);text-decoration:none;">{{ $student->studentClass->display_name }}</a>
                    @else — Chưa xếp lớp — @endif
                </td></tr>
            </table>
            <div style="margin-top:12px;">
                <a href="{{ route('tchc-hssv.hssv.classes.transfer-form', $student) }}" class="btn btn-sm btn-warning"><i class="fa-solid fa-right-left"></i> Chuyển lớp/khóa</a>
            </div>
        </div>

        {{-- Lịch sử chuyển lớp --}}
        @if($student->classHistory && $student->classHistory->isNotEmpty())
        <div class="card" style="padding:24px;margin-bottom:20px;">
            <h3 style="font-size:15px;font-weight:600;margin-bottom:12px;"><i class="fa-solid fa-clock-rotate-left" style="margin-right:8px;color:#5856D6;"></i> Lịch sử chuyển lớp/khóa</h3>
            @foreach($student->classHistory as $h)
            <div style="padding:8px;background:var(--glass-bg-hover,#f8f9fa);border-radius:6px;margin-bottom:4px;font-size:13px;">
                <div class="d-flex justify-between"><span style="font-weight:600;">{{ $h->transfer_type_label }}</span><span style="color:var(--text-muted);">{{ $h->effective_date?->format('d/m/Y') }}</span></div>
                <div>{{ $h->fromClass?->display_name ?? '—' }} → <strong>{{ $h->toClass?->display_name ?? '—' }}</strong></div>
                @if($h->reason)<div style="color:var(--text-muted);margin-top:2px;">{{ $h->reason }}</div>@endif
            </div>
            @endforeach
        </div>
        @endif

        {{-- Người liên hệ --}}
        <div class="card" style="padding:24px;margin-bottom:20px;">
            <h3 style="font-size:15px;font-weight:600;margin-bottom:12px;"><i class="fa-solid fa-address-book" style="margin-right:8px;color:#FF9500;"></i> Người liên hệ</h3>
            @forelse($student->contacts as $c)
            <div style="padding:8px;background:var(--glass-bg-hover,#f8f9fa);border-radius:6px;margin-bottom:4px;">
                <strong>{{ $c->name }}</strong> ({{ $c->relationship }}) {{ $c->is_primary ? '⭐' : '' }}<br>
                <span style="font-size:13px;color:var(--text-muted);">{{ $c->phone ?? '' }} {{ $c->address ?? '' }}</span>
            </div>
            @empty
            <div style="text-align:center;color:var(--text-muted);font-size:13px;">Chưa có</div>
            @endforelse
        </div>

        {{-- Chính sách --}}
        <div class="card" style="padding:24px;margin-bottom:20px;">
            <h3 style="font-size:15px;font-weight:600;margin-bottom:12px;"><i class="fa-solid fa-hand-holding-heart" style="margin-right:8px;color:#34C759;"></i> Đối tượng chính sách</h3>
            @if($student->exemption_rate > 0)
            <div style="font-size:20px;font-weight:700;color:var(--primary);margin-bottom:8px;">Miễn giảm: {{ $student->exemption_rate }}%</div>
            @endif
            @forelse($student->policyObjects as $po)
            <div style="padding:8px;background:var(--glass-bg-hover,#f8f9fa);border-radius:6px;margin-bottom:4px;">
                {{ $po->policy_name }} — {{ $po->exemption_rate ?? 0 }}%
                @if($po->verified) <span style="color:var(--success);">✅ Đã xác minh</span> @else <span style="color:var(--warning);">⏳ Chờ xác minh</span> @endif
            </div>
            @empty
            <div style="text-align:center;color:var(--text-muted);font-size:13px;">Không có</div>
            @endforelse
        </div>
    </div>

    <div style="flex:1;min-width:320px;">
        {{-- Hồ sơ nhập học --}}
        <div class="card" style="padding:24px;margin-bottom:20px;">
            <div class="d-flex justify-between align-center" style="margin-bottom:12px;">
                <h3 style="font-size:15px;font-weight:600;"><i class="fa-solid fa-folder-open" style="margin-right:8px;color:#007AFF;"></i> Hồ sơ nhập học ({{ $student->document_completion }}%)</h3>
                <a href="{{ route('tchc-hssv.hssv.documents.checklist', $student) }}" class="btn btn-sm btn-primary"><i class="fa-solid fa-pen"></i></a>
            </div>
            <div style="height:6px;background:var(--border);border-radius:3px;margin-bottom:12px;"><div style="height:100%;background:var(--success);border-radius:3px;width:{{ $student->document_completion }}%;transition:width 0.3s;"></div></div>
            @forelse($student->documents as $doc)
            <div style="padding:6px 0;font-size:13px;border-bottom:1px solid var(--border);display:flex;justify-content:space-between;">
                <span>{{ $doc->document_name }}</span>
                <span>@if($doc->submitted) <span style="color:var(--success);">✅</span> @else <span style="color:var(--danger);">❌</span> @endif</span>
            </div>
            @empty
            <div style="text-align:center;color:var(--text-muted);font-size:13px;">Chưa thiết lập</div>
            @endforelse
        </div>

        {{-- Quyết định --}}
        <div class="card" style="padding:24px;margin-bottom:20px;">
            <h3 style="font-size:15px;font-weight:600;margin-bottom:12px;"><i class="fa-solid fa-gavel" style="margin-right:8px;color:#FF3B30;"></i> Quyết định hành chính</h3>
            @forelse($student->decisions as $d)
            <div style="padding:10px;background:var(--glass-bg-hover,#f8f9fa);border-radius:6px;margin-bottom:6px;">
                <div class="d-flex justify-between"><span style="font-weight:600;">{{ $d->decision_type_name }}</span><span class="status-badge">{{ $d->status_label }}</span></div>
                <div style="font-size:12px;color:var(--text-muted);">{{ $d->decision_number ?? '—' }} · {{ $d->decision_date?->format('d/m/Y') }}</div>
            </div>
            @empty
            <div style="text-align:center;color:var(--text-muted);font-size:13px;">Không có</div>
            @endforelse
        </div>

        {{-- Điểm rèn luyện --}}
        <div class="card" style="padding:24px;margin-bottom:20px;">
            <h3 style="font-size:15px;font-weight:600;margin-bottom:12px;"><i class="fa-solid fa-star" style="margin-right:8px;color:#FF9500;"></i> Điểm rèn luyện</h3>
            @forelse($student->conductScores as $cs)
            <div style="padding:6px 0;font-size:13px;border-bottom:1px solid var(--border);display:flex;justify-content:space-between;">
                <span>HK{{ $cs->semester_id ?? '—' }}</span>
                <span style="font-weight:600;">{{ $cs->score }} điểm — {{ $cs->grade_label }}</span>
            </div>
            @empty
            <div style="text-align:center;color:var(--text-muted);font-size:13px;">Chưa có</div>
            @endforelse
        </div>

        {{-- Yêu cầu --}}
        <div class="card" style="padding:24px;margin-bottom:20px;">
            <h3 style="font-size:15px;font-weight:600;margin-bottom:12px;"><i class="fa-solid fa-file-pen" style="margin-right:8px;color:#5856D6;"></i> Đơn / Yêu cầu</h3>
            @forelse($student->requests as $r)
            <div style="padding:10px;background:var(--glass-bg-hover,#f8f9fa);border-radius:6px;margin-bottom:6px;">
                <div class="d-flex justify-between"><span style="font-weight:600;">{{ $r->subject }}</span><span class="status-badge">{{ $r->status_label }}</span></div>
                <div style="font-size:12px;color:var(--text-muted);">{{ $r->request_type }} · {{ $r->created_at->format('d/m/Y') }}</div>
            </div>
            @empty
            <div style="text-align:center;color:var(--text-muted);font-size:13px;">Không có</div>
            @endforelse
        </div>
    </div>
</div>
@endsection
