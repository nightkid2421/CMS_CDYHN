@extends('layouts.admin')

@section('title', 'Nhắc nợ & Thông báo học phí')
@section('page-title', 'Kế toán — Nhắc nợ & Thông báo học phí')
@section('breadcrumb')
    <a href="{{ route('dashboard') }}" class="text-decoration-none text-muted">Dashboard</a> / <span class="text-muted">Kế toán - Tài chính</span> / <span class="text-dark fw-semibold">Nhắc nợ học phí</span>
@endsection

@section('content')
<div class="container-fluid px-0">
    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
        <div>
            <h3 class="fw-bold mb-1 text-dark" style="font-size: 22px;">Nhắc Nợ & Gửi Thông Báo Học Phí</h3>
            <p class="text-muted small mb-0">Gửi thông báo học phí kèm mã VietQR MB Bank tới App sinh viên</p>
        </div>
        <button type="button" class="btn btn-warning text-dark btn-sm px-3 fw-bold shadow-sm" data-bs-toggle="modal" data-bs-target="#sendReminderModal">
            <i class="fa-solid fa-paper-plane me-1"></i> Gửi thông báo nhắc nợ mới
        </button>
    </div>

    {{-- 2 Thẻ cảnh báo --}}
    <div class="row g-3 mb-4">
        <div class="col-md-6">
            <div class="card p-3 shadow-sm border bg-white" style="border-radius: 8px;">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-muted small fw-semibold">SINH VIÊN CHƯA HOÀN THÀNH HỌC PHÍ</div>
                        <div class="fs-4 fw-bold text-primary mt-1">{{ number_format($unpaidDebtsCount) }} sinh viên</div>
                    </div>
                    <div class="rounded-circle p-2 bg-primary-subtle text-primary">
                        <i class="fa-solid fa-user-clock fa-lg"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card p-3 shadow-sm border bg-white" style="border-radius: 8px;">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-muted small fw-semibold">KHOẢN NỢ ĐÃ QUÁ HẠN NỘP</div>
                        <div class="fs-4 fw-bold text-danger mt-1">{{ number_format($overdueDebtsCount) }} khoản nợ</div>
                    </div>
                    <div class="rounded-circle p-2 bg-danger-subtle text-danger">
                        <i class="fa-solid fa-triangle-exclamation fa-lg"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Lịch sử nhắc nợ --}}
    <div class="card shadow-sm border bg-white mb-4" style="border-radius: 10px;">
        <div class="card-header bg-white py-3 border-bottom">
            <h6 class="fw-bold mb-0 text-dark"><i class="fa-solid fa-clock-rotate-left text-muted me-2"></i>Lịch sử Gửi Thông Báo Nhắc Nợ Gần Đây</h6>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 text-nowrap" style="font-size: 13px;">
                <thead style="background: #f8fafc; border-bottom: 2px solid #e2e8f0;">
                    <tr>
                        <th class="text-center" style="width: 45px;">STT</th>
                        <th>Thời gian gửi</th>
                        <th>Sinh viên nhận</th>
                        <th>Tiêu đề thông báo</th>
                        <th>Nội dung gửi</th>
                        <th>Kênh gửi</th>
                        <th>Người gửi</th>
                        <th class="text-center">Trạng thái</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($reminders as $rem)
                    <tr>
                        <td class="text-center text-muted">{{ $loop->iteration }}</td>
                        <td class="text-muted small">{{ $rem->sent_at ? $rem->sent_at->format('H:i d/m/Y') : '—' }}</td>
                        <td>
                            <strong class="text-dark">{{ $rem->student ? $rem->student->full_name : '—' }}</strong>
                            @if($rem->student)
                            <small class="text-muted">({{ $rem->student->student_code }})</small>
                            @endif
                        </td>
                        <td><strong class="text-primary">{{ $rem->title }}</strong></td>
                        <td>{{ \Illuminate\Support\Str::limit($rem->content, 45) }}</td>
                        <td><span class="badge bg-light text-dark border"><i class="fa-solid fa-mobile-screen me-1"></i>App Sinh viên</span></td>
                        <td><small>{{ $rem->sender ? ($rem->sender->full_name ?: $rem->sender->username) : 'Hệ thống' }}</small></td>
                        <td class="text-center"><span class="badge bg-success-subtle text-success border border-success-subtle">✓ Đã gửi</span></td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center py-4 text-muted">Chưa có lịch sử nhắc nợ nào.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($reminders->hasPages())
        <div class="card-footer bg-white py-2 border-top d-flex justify-content-end">
            {{ $reminders->links('pagination::bootstrap-5') }}
        </div>
        @endif
    </div>
</div>

{{-- Modal gửi thông báo --}}
<div class="modal fade" id="sendReminderModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" action="{{ route('ke-toan.notifications.send-batch') }}">
                @csrf
                <div class="modal-header">
                    <h6 class="modal-title fw-bold">Gửi Thông Báo Nhắc Nợ Học Phí</h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-bold small">Đối tượng nhận thông báo:</label>
                        <select name="target_type" id="target_type" class="form-select form-select-sm" required>
                            <option value="class">Theo Lớp học cụ thể</option>
                            <option value="all_overdue">Toàn bộ sinh viên nợ Quá hạn</option>
                        </select>
                    </div>

                    <div class="mb-3" id="class_select_box">
                        <label class="form-label fw-bold small">Chọn Lớp học:</label>
                        <select name="class_id" class="form-select form-select-sm">
                            <option value="">-- Chọn Lớp --</option>
                            @foreach($classes as $cl)
                            <option value="{{ $cl->id }}">{{ $cl->name }} ({{ $cl->code }})</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold small">Tiêu đề thông báo:</label>
                        <input type="text" name="title" class="form-control form-control-sm" value="[THÔNG BÁO] Nhắc nộp học phí học kỳ - Trường Cao đẳng Y Dược Hà Nội" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold small">Nội dung gửi:</label>
                        <textarea name="content" class="form-control form-control-sm" rows="4" required>Nhà trường thông báo sinh viên vui lòng hoàn thành học phí học kỳ đúng thời hạn để đảm bảo điều kiện thi kết thúc học phần.</textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Đóng</button>
                    <button type="submit" class="btn btn-warning btn-sm fw-bold text-dark">
                        <i class="fa-solid fa-paper-plane me-1"></i> Gửi thông báo ngay
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.getElementById('target_type').addEventListener('change', function() {
    if (this.value === 'all_overdue') {
        document.getElementById('class_select_box').style.display = 'none';
    } else {
        document.getElementById('class_select_box').style.display = 'block';
    }
});
</script>
@endsection
