{{-- THẺ THÔNG TIN CHUYỂN KHOẢN & MÃ VIETQR MB BANK THU LỆ PHÍ XÉT TUYỂN 30K --}}
<div class="vietqr-payment-card p-3 rounded-3" style="background: #f0f7ff; border: 1.5px solid #bfdbfe; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;">
    {{-- Header --}}
    <div class="d-flex align-items-center gap-2 mb-3 pb-2 border-bottom" style="border-color: #dbeafe !important;">
        <span class="fs-5">📱</span>
        <h6 class="mb-0 fw-bold" style="color: #1e40af; letter-spacing: 0.3px;">THÔNG TIN CHUYỂN KHOẢN</h6>
    </div>

    {{-- Bảng thông tin chuyển khoản --}}
    <div class="mb-3" style="font-size: 13.5px;">
        <div class="d-flex justify-content-between py-1 border-bottom" style="border-color: #e0f2fe !important;">
            <span class="text-muted">Ngân hàng</span>
            <strong class="text-dark">MB Bank</strong>
        </div>
        <div class="d-flex justify-content-between py-1 border-bottom align-items-center" style="border-color: #e0f2fe !important;">
            <span class="text-muted">Số TK</span>
            <div class="d-flex align-items-center gap-1">
                <strong class="text-dark fs-6" id="qrCardAccNo" style="letter-spacing: 0.5px;">8381668888</strong>
                <button type="button" class="btn btn-sm btn-link p-0 text-primary text-decoration-none" onclick="navigator.clipboard.writeText('8381668888'); alert('Đã sao chép Số TK: 8381668888');" title="Sao chép số tài khoản">
                    <i class="fa-regular fa-copy"></i>
                </button>
            </div>
        </div>
        <div class="d-flex justify-content-between py-1 border-bottom" style="border-color: #e0f2fe !important;">
            <span class="text-muted">Chủ TK</span>
            <strong class="text-dark text-end">TRUONG CAO DANG Y HA NOI</strong>
        </div>
        <div class="d-flex justify-content-between py-1 border-bottom align-items-center" style="border-color: #e0f2fe !important;">
            <span class="text-muted">Số tiền</span>
            <strong class="text-danger fs-6 fw-bold">30.000 VNĐ</strong>
        </div>
        <div class="d-flex justify-content-between py-1 align-items-start gap-2">
            <span class="text-muted text-nowrap">Nội dung CK</span>
            <div class="text-end">
                <strong class="text-dark d-inline-block text-break" id="qrCardTransferContent" style="font-size: 12.5px; font-family: monospace; background: #e0f2fe; padding: 2px 6px; border-radius: 4px;">
                    {{ isset($candidate) ? $candidate->getApplicationFeeTransferContent() : 'NGUYEN VAN A NOP LPXT' }}
                </strong>
                <button type="button" class="btn btn-sm btn-link p-0 text-primary text-decoration-none ms-1" onclick="copyTransferContent()" title="Sao chép nội dung chuyển khoản">
                    <i class="fa-regular fa-copy"></i>
                </button>
            </div>
        </div>
    </div>

    {{-- Phần Quét mã QR --}}
    <div class="text-center pt-2">
        <div class="small text-muted fw-bold mb-2">
            <span>📷 Quét mã QR để thanh toán</span>
        </div>
        <div class="d-inline-block bg-white p-2 rounded-3 shadow-sm border" style="border-color: #cbd5e1 !important;">
            <img id="qrCardImg" 
                 src="{{ isset($candidate) ? $candidate->getVietQrUrl() : 'https://img.vietqr.io/image/MB-8381668888-compact2.png?amount=30000&addInfo=NOP%20LPXT&accountName=TRUONG%20CAO%20DANG%20Y%20HA%20NOI' }}" 
                 alt="Mã VietQR MB Bank thanh toán LPXT 30k" 
                 class="img-fluid rounded" 
                 style="max-width: 220px; height: auto;" />
        </div>
        <div class="mt-2 text-danger fw-bold" style="font-size: 12px;">
            ⚠️ Vui lòng nhập đúng nội dung chuyển khoản
        </div>
    </div>
</div>

<script>
function copyTransferContent() {
    const el = document.getElementById('qrCardTransferContent');
    if (el) {
        const text = el.innerText.trim();
        navigator.clipboard.writeText(text);
        alert('Đã sao chép nội dung chuyển khoản: ' + text);
    }
}
</script>
