@extends('layouts.admin')

@section('title', 'Điều phối & Chia Lead Tuyển sinh')

@section('content')
<div class="content-header d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="page-title text-gradient"><i class="fa-solid fa-users-gear text-warning me-2"></i>Điều phối & Chia Lead Tuyển sinh</h1>
        <p class="text-muted mb-0">Phân bổ Lead mới cho 20 Tư vấn viên (TV01 ➔ TV20) theo 2 phương thức: Điền số lượng thủ công hoặc Chia đều tự động</p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('tuyen-sinh.candidates.index') }}" class="btn btn-outline-primary">
            <i class="fa-solid fa-list me-1"></i> Danh sách Lead
        </a>
    </div>
</div>

{{-- Thẻ số lượng Lead trong kho chưa phân bổ --}}
<div class="card p-4 shadow-sm mb-4" style="background: linear-gradient(135deg, #1e3a8a 0%, #3b82f6 100%); color: white; border-radius: 16px;">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
        <div>
            <span class="text-white-50 text-uppercase tracking-wider small fw-bold">Kho Lead mới từ Google Sheet</span>
            <div class="d-flex align-items-baseline gap-3 mt-1">
                <h1 class="display-5 fw-bold mb-0 text-white">{{ number_format($unassignedCount) }}</h1>
                <span class="fs-5 text-white-50">Lead đang chờ phân bổ</span>
            </div>
            <p class="mb-0 text-white-50 small mt-2">
                <i class="fa-solid fa-circle-info me-1"></i> Các Tư vấn viên (TV01 ➔ TV20) sẽ chỉ nhìn thấy và chăm sóc các Lead sau khi được phân bổ.
            </p>
        </div>
        
        @if($unassignedCount > 0)
        <div class="d-flex flex-column gap-2 text-end">
            <form action="{{ route('tuyen-sinh.distribution.auto') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-warning btn-lg fw-bold px-4 shadow py-3" style="border-radius: 12px;" onclick="return confirm('Bạn có chắc chắn muốn chia đều toàn bộ {{ $unassignedCount }} Lead này cho 20 Tư vấn viên không?');">
                    <i class="fa-solid fa-bolt me-2"></i> ⚡ Bấm nút Chia tự động (Round-Robin)
                </button>
            </form>
            <small class="text-white-50 text-center">Chia đều xoay vòng lần lượt cho toàn bộ TVV</small>
        </div>
        @else
        <div class="badge bg-success bg-opacity-25 text-white p-3 fs-6 rounded-3">
            <i class="fa-solid fa-circle-check me-1"></i> Kho Lead đã được chia hết!
        </div>
        @endif
    </div>
</div>

{{-- Bảng phân bổ thủ công theo số lượng điền tay --}}
<div class="card p-4 shadow-sm">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h5 class="fw-bold mb-1"><i class="fa-solid fa-sliders text-primary me-2"></i>Phương thức 1: Điền số lượng phân bổ cho từng TVV (1 ➔ 20)</h5>
            <p class="text-muted small mb-0">Nhập số lượng Lead muốn chuyển giao cho từng Tư vấn viên và bấm [Xác nhận phân bổ]</p>
        </div>
    </div>

    <form action="{{ route('tuyen-sinh.distribution.manual') }}" method="POST" id="manualDistForm">
        @csrf
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th style="width: 50px;">STT</th>
                        <th>Tư vấn viên</th>
                        <th>Tài khoản</th>
                        <th class="text-center">Tổng Lead hiện có</th>
                        <th class="text-center">Lead chưa gọi</th>
                        <th class="text-center">Hồ sơ đã thu</th>
                        <th style="width: 220px;" class="text-center bg-primary-light">Số lượng chia thêm</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($consultants as $index => $c)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <div class="avatar-circle bg-primary-light text-primary fw-bold" style="width:36px;height:36px;border-radius:50%;display:flex;align-items:center;justify-content:center;">
                                    {{ strtoupper(substr($c->username, 0, 2)) }}
                                </div>
                                <div>
                                    <span class="fw-bold text-dark">{{ $c->full_name ?: $c->username }}</span>
                                    <span class="d-block small text-muted">{{ $c->phone ?: 'Chưa cập nhật SĐT' }}</span>
                                </div>
                            </div>
                        </td>
                        <td><code>{{ $c->username }}</code></td>
                        <td class="text-center">
                            <span class="badge badge-info">{{ $c->total_leads }}</span>
                        </td>
                        <td class="text-center">
                            <span class="badge badge-warning">{{ $c->uncontacted_leads }}</span>
                        </td>
                        <td class="text-center">
                            <span class="badge badge-success">{{ $c->profile_leads }}</span>
                        </td>
                        <td class="bg-primary-light text-center">
                            <div class="input-group input-group-sm">
                                <input type="number" 
                                       name="distribution[{{ $c->id }}]" 
                                       class="form-control text-center fw-bold dist-input" 
                                       placeholder="0" 
                                       min="0" 
                                       max="{{ $unassignedCount }}"
                                       style="border-radius: 8px 0 0 8px;">
                                <span class="input-group-text bg-white small">Lead</span>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">Chưa tìm thấy danh sách Tư vấn viên tuyển sinh trong hệ thống.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="d-flex justify-content-between align-items-center border-top pt-4 mt-3">
            <div class="d-flex align-items-center gap-3">
                <button type="button" class="btn btn-outline-secondary btn-sm" onclick="quickFill(5)">
                    + Điền 5 cho mỗi TVV
                </button>
                <button type="button" class="btn btn-outline-secondary btn-sm" onclick="quickFill(10)">
                    + Điền 10 cho mỗi TVV
                </button>
                <button type="button" class="btn btn-outline-danger btn-sm" onclick="clearFill()">
                    Xóa nhập
                </button>
            </div>
            
            <div class="d-flex align-items-center gap-3">
                <span class="fw-bold text-dark">Tổng số chia: <span id="totalInputDisplay" class="text-primary fs-5">0</span> / {{ $unassignedCount }} Lead</span>
                <button type="submit" class="btn btn-primary px-4 fw-bold" {{ $unassignedCount == 0 ? 'disabled' : '' }}>
                    <i class="fa-solid fa-check me-1"></i> Xác nhận phân bổ
                </button>
            </div>
        </div>
    </form>
</div>

<script>
function updateTotal() {
    let total = 0;
    document.querySelectorAll('.dist-input').forEach(inp => {
        let val = parseInt(inp.value) || 0;
        total += val;
    });
    document.getElementById('totalInputDisplay').innerText = total;
}

document.querySelectorAll('.dist-input').forEach(inp => {
    inp.addEventListener('input', updateTotal);
});

function quickFill(val) {
    document.querySelectorAll('.dist-input').forEach(inp => {
        inp.value = val;
    });
    updateTotal();
}

function clearFill() {
    document.querySelectorAll('.dist-input').forEach(inp => {
        inp.value = '';
    });
    updateTotal();
}
</script>
@endsection
