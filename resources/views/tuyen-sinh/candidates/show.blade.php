@extends('layouts.admin')

@section('title', 'Chi tiết Lead Thí sinh: ' . $candidate->full_name)

@section('content')
<div class="content-header d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <div>
        <div class="d-flex align-items-center gap-2">
            <h1 class="page-title text-dark fw-bold mb-0" style="font-size: 24px;">{{ $candidate->full_name }}</h1>
            {!! $candidate->crm_status_badge !!}
            @if($candidate->re_register_count > 0)
            <span class="badge bg-danger-subtle text-danger border border-danger-subtle"><i class="fa-solid fa-rotate me-1"></i>Đăng ký lại {{ $candidate->re_register_count }} lần</span>
            @endif
        </div>
        <p class="text-muted mb-0 small">Mã hồ sơ: <strong class="text-dark">{{ $candidate->candidate_code }}</strong> • Ngày tiếp nhận: {{ $candidate->created_at->format('d/m/Y H:i') }}</p>
    </div>
    <div class="d-flex gap-2 flex-wrap align-items-center">
        {{-- Nghiệp vụ TVV: Thu Lệ phí xét tuyển 30.000đ --}}
        @if(!$candidate->application_fee_paid)
        <button type="button" class="btn fw-bold shadow-sm" style="background: #f59e0b; color: #0f172a !important; border: 1px solid #d97706;" data-bs-toggle="modal" data-bs-target="#collectAppFeeModal">
            <i class="fa-solid fa-money-bill-wave me-1"></i> Thu LPXT (30.000đ)
        </button>
        @else
        <a href="{{ route('tuyen-sinh.candidates.app-fee-receipt', $candidate->id) }}" class="btn fw-bold text-white shadow-sm" style="background: #059669; border: 1px solid #047857;" target="_blank">
            <i class="fa-solid fa-receipt me-1"></i> Biên lai LPXT 30k
        </a>
        @endif

        <a href="{{ route('tuyen-sinh.profiles.show', $candidate->id) }}" class="btn fw-bold text-white shadow-sm" style="background: #0284c7; border: 1px solid #0369a1;">
            <i class="fa-solid fa-file-lines me-1"></i> Hồ sơ & Chấm điểm
        </a>

        @if(!$candidate->notice)
        <form action="{{ route('tuyen-sinh.notices.issue-single', $candidate->id) }}" method="POST" class="d-inline">
            @csrf
            <button type="submit" class="btn fw-bold text-white shadow-sm" style="background: #10b981; border: 1px solid #059669;">
                <i class="fa-solid fa-certificate me-1"></i> Cấp Giấy báo A4
            </button>
        </form>
        @else
        <a href="{{ route('tuyen-sinh.notices.print', $candidate->notice->id) }}" class="btn fw-bold text-white shadow-sm" style="background: #10b981; border: 1px solid #059669;" target="_blank">
            <i class="fa-solid fa-print me-1"></i> In Giấy báo ({{ $candidate->notice->notice_number }})
        </a>
        @endif

        {{-- Nghiệp vụ Trưởng phòng / Kế toán: Chuyển KT thu học phí nhập học & Cấp MSSV --}}
        @if(auth()->user()->isSuperAdmin() || auth()->user()->hasRole('admin_tuyen_sinh') || auth()->user()->username === 'tuyensinh.tp')
            @if(!$candidate->fee)
            <a href="{{ route('tuyen-sinh.fees.show', $candidate->id) }}" class="btn fw-bold text-white shadow-sm" style="background: #4f46e5; border: 1px solid #4338ca;">
                <i class="fa-solid fa-cash-register me-1"></i> Chuyển KT thu học phí nhập học
            </a>
            @else
            <a href="{{ route('tuyen-sinh.fees.receipt', $candidate->fee->id) }}" class="btn fw-bold text-white shadow-sm" style="background: #059669; border: 1px solid #047857;" target="_blank">
                <i class="fa-solid fa-receipt me-1"></i> Phiếu thu Học phí ({{ $candidate->fee->receipt_number }})
            </a>
            @endif
        @endif

        <a href="{{ route('tuyen-sinh.candidates.index') }}" class="btn fw-semibold shadow-sm" style="background: #ffffff; color: #334155 !important; border: 1.5px solid #94a3b8;">
            <i class="fa-solid fa-arrow-left me-1"></i> Quay lại
        </a>
    </div>
</div>

<div class="row g-4">
    {{-- Cột trái: Thông tin cá nhân & Nguyện vọng --}}
    <div class="col-lg-5">
        {{-- Thẻ thông tin cá nhân --}}
        <div class="card p-4 shadow-sm mb-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="fw-bold mb-0 text-primary"><i class="fa-solid fa-user-circle me-2"></i>Thông tin cá nhân</h5>
                <a href="{{ route('tuyen-sinh.candidates.edit', $candidate->id) }}" class="btn btn-sm btn-outline-primary">
                    <i class="fa-solid fa-pen-to-square"></i> Sửa
                </a>
            </div>

            <ul class="list-group list-group-flush">
                <li class="list-group-item d-flex justify-content-between px-0">
                    <span class="text-muted">Điện thoại:</span>
                    <a href="tel:{{ $candidate->phone }}" class="fw-bold text-success text-decoration-none">
                        <i class="fa-solid fa-phone me-1"></i>{{ $candidate->phone }}
                    </a>
                </li>
                <li class="list-group-item d-flex justify-content-between px-0">
                    <span class="text-muted">Email:</span>
                    <span class="text-dark">{{ $candidate->email ?: '—' }}</span>
                </li>
                <li class="list-group-item d-flex justify-content-between px-0">
                    <span class="text-muted">Số CCCD:</span>
                    <span class="text-dark fw-bold">{{ $candidate->id_number ?: '—' }}</span>
                </li>
                <li class="list-group-item d-flex justify-content-between px-0">
                    <span class="text-muted">Ngày sinh:</span>
                    <span class="text-dark">{{ $candidate->birth_date ? $candidate->birth_date->format('d/m/Y') : '—' }} ({{ $candidate->gender }})</span>
                </li>
                <li class="list-group-item d-flex justify-content-between px-0">
                    <span class="text-muted">Địa chỉ thường trú:</span>
                    <span class="text-dark text-end" style="max-width: 60%;">{{ $candidate->address ?: $candidate->province }}</span>
                </li>
                <li class="list-group-item d-flex justify-content-between px-0">
                    <span class="text-muted">Trường THPT:</span>
                    <span class="text-dark">{{ $candidate->high_school ?: '—' }} (Năm TN: {{ $candidate->graduation_year }})</span>
                </li>
            </ul>
        </div>

        {{-- Thẻ nguyện vọng & Tư vấn viên phụ trách --}}
        <div class="card p-4 shadow-sm mb-4">
            <h5 class="fw-bold mb-3 text-info"><i class="fa-solid fa-graduation-cap me-2"></i>Nguyện vọng & Điều phối</h5>
            <ul class="list-group list-group-flush">
                <li class="list-group-item d-flex justify-content-between px-0">
                    <span class="text-muted">Ngành đăng ký:</span>
                    <strong class="text-primary fs-6">{{ $candidate->major_name }}</strong>
                </li>
                <li class="list-group-item d-flex justify-content-between px-0">
                    <span class="text-muted">Hệ đào tạo:</span>
                    <span>{{ $candidate->training_system }}</span>
                </li>
                <li class="list-group-item d-flex justify-content-between px-0">
                    <span class="text-muted">Cơ sở học:</span>
                    <span>{{ $candidate->campus_name }}</span>
                </li>
                <li class="list-group-item d-flex justify-content-between px-0">
                    <span class="text-muted">Nguồn Lead:</span>
                    <span class="badge badge-light border">{{ $candidate->channel_source }}</span>
                </li>
                <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                    <span class="text-muted">Tư vấn viên phụ trách:</span>
                    <span class="fw-bold text-dark">
                        @if($candidate->assignedUser)
                            <i class="fa-solid fa-user-tie text-primary me-1"></i>{{ $candidate->assignedUser->full_name ?: $candidate->assignedUser->username }}
                        @else
                            <span class="badge badge-warning text-dark">Chưa phân bổ</span>
                        @endif
                    </span>
                </li>
            </ul>

            {{-- Form chuyển giao Lead cho Trưởng phòng --}}
            @if(auth()->user()->isSuperAdmin() || auth()->user()->hasRole('admin_tuyen_sinh') || auth()->user()->username === 'tuyensinh.tp')
            <div class="mt-3 pt-3 border-top">
                <form action="{{ route('tuyen-sinh.candidates.reassign', $candidate->id) }}" method="POST" class="d-flex gap-2">
                    @csrf
                    <select name="assigned_user_id" class="form-select form-select-sm" required>
                        <option value="">-- Chuyển giao TVV khác --</option>
                        @foreach($consultants as $c)
                        <option value="{{ $c->id }}" {{ $candidate->assigned_user_id == $c->id ? 'selected' : '' }}>
                            {{ $c->full_name ?: $c->username }} ({{ $c->username }})
                        </option>
                        @endforeach
                    </select>
                    <button type="submit" class="btn btn-sm btn-outline-primary text-nowrap">
                        <i class="fa-solid fa-share me-1"></i> Chuyển
                    </button>
                </form>
            </div>
            @endif
        </div>
    </div>

    {{-- Cột phải: CRM Telesale & Timeline tương tác --}}
    <div class="col-lg-7">
        {{-- Form ghi nhận cuộc gọi / Tương tác mới --}}
        <div class="card p-4 shadow-sm mb-4">
            <h5 class="fw-bold mb-3"><i class="fa-solid fa-headset text-success me-2"></i>Ghi nhận Tương tác / Cuộc gọi Telesale</h5>
            
            <form action="{{ route('tuyen-sinh.candidates.interactions.store', $candidate->id) }}" method="POST">
                @csrf
                <div class="row g-3 mb-3">
                    <div class="col-md-4">
                        <label class="form-label small fw-bold">Hình thức tương tác</label>
                        <select name="interaction_type" class="form-select form-select-sm">
                            <option value="call">📞 Cuộc gọi</option>
                            <option value="zalo">💬 Zalo</option>
                            <option value="sms">✉️ Tin nhắn SMS</option>
                            <option value="meeting">🤝 Gặp trực tiếp</option>
                            <option value="note">📝 Ghi chú nội bộ</option>
                        </select>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label small fw-bold">Kết quả cuộc gọi</label>
                        <select name="call_status" class="form-select form-select-sm">
                            <option value="nghe_may">Đã nghe máy / Tư vấn tốt</option>
                            <option value="ban_may">Máy bận</option>
                            <option value="khong_nghe">Không nghe máy (Lần 1, 2, 3)</option>
                            <option value="hen_goi_lai">Hẹn gọi lại</option>
                            <option value="sai_so">Sai số / Nhầm máy</option>
                        </select>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label small fw-bold">Cập nhật trạng thái CRM</label>
                        <select name="crm_status" class="form-select form-select-sm">
                            @foreach(\App\Models\AdmissionCandidate::getCrmStatusLabels() as $key => $lbl)
                            <option value="{{ $key }}" {{ $candidate->crm_status === $key ? 'selected' : '' }}>{{ $lbl }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-bold">Nội dung tư vấn / Lời dặn dò của thí sinh</label>
                    <textarea name="content" class="form-control form-control-sm" rows="3" placeholder="Nhập tóm tắt nội dung cuộc gọi hoặc ghi chú chăm sóc..." required></textarea>
                </div>

                <div class="row align-items-center">
                    <div class="col-md-6">
                        <div class="input-group input-group-sm">
                            <span class="input-group-text bg-light"><i class="fa-solid fa-calendar-plus text-muted"></i></span>
                            <input type="datetime-local" name="next_followup_at" class="form-control" placeholder="Đặt lịch gọi lại...">
                        </div>
                    </div>
                    <div class="col-md-6 text-end">
                        <button type="submit" class="btn btn-sm btn-primary px-4 fw-bold">
                            <i class="fa-solid fa-paper-plane me-1"></i> Lưu nhật ký tương tác
                        </button>
                    </div>
                </div>
            </form>
        </div>

        {{-- Dòng thời gian Timeline hoạt động chăm sóc --}}
        <div class="card p-4 shadow-sm">
            <h5 class="fw-bold mb-3"><i class="fa-solid fa-timeline text-primary me-2"></i>Lịch sử Chăm sóc (Timeline)</h5>

            <div class="timeline-container">
                @forelse($candidate->interactions as $act)
                <div class="timeline-item d-flex gap-3 mb-3 pb-3 border-bottom">
                    <div class="timeline-icon">
                        {!! $act->type_badge !!}
                    </div>
                    <div class="timeline-content flex-grow-1">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <span class="fw-bold text-dark">{{ $act->user ? ($act->user->full_name ?: $act->user->username) : 'Hệ thống' }}</span>
                            <span class="text-muted small">{{ $act->created_at->format('H:i d/m/Y') }}</span>
                        </div>
                        <p class="mb-1 text-dark">{{ $act->content }}</p>
                        @if($act->next_followup_at)
                        <span class="badge badge-light border text-danger small">
                            <i class="fa-solid fa-bell me-1"></i>Lịch hẹn: {{ $act->next_followup_at->format('H:i d/m/Y') }}
                        </span>
                        @endif
                    </div>
                </div>
                @empty
                <div class="text-center py-4 text-muted">
                    <i class="fa-solid fa-comments fa-2x text-muted mb-2"></i>
                    <p class="mb-0">Chưa có nhật ký tương tác nào cho Lead này.</p>
                </div>
                @endforelse
            </div>
        </div>
    </div>
</div>

{{-- MODAL THU LỆ PHÍ XÉT TUYỂN (30.000đ) --}}
<div class="modal fade" id="collectAppFeeModal" tabindex="-1" aria-labelledby="collectAppFeeModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 12px; overflow: hidden;">
            <div class="modal-header bg-warning text-dark py-3">
                <h5 class="modal-title fw-bold" id="collectAppFeeModalLabel">
                    <i class="fa-solid fa-money-bill-wave me-2"></i>Thu Lệ phí xét tuyển (30.000đ) & Quét mã VietQR
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('tuyen-sinh.candidates.collect-app-fee', $candidate->id) }}" method="POST">
                @csrf
                <div class="modal-body p-4">
                    <div class="row g-4">
                        {{-- Cột trái: Thông tin thí sinh & Xác nhận thu --}}
                        <div class="col-lg-6">
                            <div class="p-3 mb-3 rounded border" style="background: #f8fafc;">
                                <div class="d-flex justify-content-between mb-1">
                                    <span class="text-muted">Thí sinh:</span>
                                    <strong class="text-dark">{{ $candidate->full_name }}</strong>
                                </div>
                                <div class="d-flex justify-content-between mb-1">
                                    <span class="text-muted">Mã hồ sơ:</span>
                                    <span class="fw-bold text-primary">{{ $candidate->candidate_code }}</span>
                                </div>
                                <div class="d-flex justify-content-between mb-1">
                                    <span class="text-muted">Ngành đăng ký:</span>
                                    <span>{{ $candidate->major_name }}</span>
                                </div>
                                <div class="d-flex justify-content-between border-top pt-2 mt-2">
                                    <span class="fw-bold text-dark">Số tiền thu:</span>
                                    <strong class="fs-5 text-danger fw-bold">30.000 VNĐ</strong>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold">Hình thức thu tiền <span class="text-danger">*</span></label>
                                <div class="d-flex gap-3">
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="payment_method" id="pm_bank" value="chuyen_khoan" checked>
                                        <label class="form-check-label fw-semibold" for="pm_bank">
                                            <i class="fa-solid fa-building-columns text-primary me-1"></i> Chuyển khoản MB
                                        </label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="payment_method" id="pm_cash" value="tien_mat">
                                        <label class="form-check-label fw-semibold" for="pm_cash">
                                            <i class="fa-solid fa-money-bill-wave text-success me-1"></i> Tiền mặt
                                        </label>
                                    </div>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold">Ghi chú phiếu thu</label>
                                <input type="text" name="note" class="form-control" value="Thu lệ phí xét tuyển học bạ 30.000đ" placeholder="Nội dung ghi chú...">
                            </div>

                            <div class="alert alert-info py-2 px-3 small mb-0">
                                <i class="fa-solid fa-circle-info me-1"></i> Sau khi lưu, hệ thống tự động sinh Số biên lai và có thể in Phiếu thu kèm mã QR cho thí sinh.
                            </div>
                        </div>

                        {{-- Cột phải: Thẻ chuyển khoản MB Bank chuẩn ảnh mẫu --}}
                        <div class="col-lg-6">
                            @include('tuyen-sinh.partials.vietqr-card', ['candidate' => $candidate])
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light py-2">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Hủy bỏ</button>
                    <button type="submit" class="btn btn-warning fw-bold text-dark px-4">
                        <i class="fa-solid fa-check me-1"></i> Xác nhận đã thu 30.000đ
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
