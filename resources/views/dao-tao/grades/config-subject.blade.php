@extends('layouts.admin')
@section('title', 'Hệ số điểm: ' . $subject->name)
@section('content')
<div class="page-header d-flex justify-between align-center">
    <div><h1 class="page-title">Cấu hình hệ số điểm: {{ $subject->name }}</h1><p class="page-subtitle">{{ $subject->code }} · {{ $subject->credits }} TC · Mỗi môn có thể có hệ số riêng</p></div>
    <a href="javascript:history.back()" class="btn btn-secondary"><i class="fa-solid fa-arrow-left"></i></a>
</div>

<div class="card" style="padding:24px;max-width:700px;">
    <form method="POST" action="{{ route('dao-tao.dt.grades.store-config', $subject) }}" id="configForm">
        @csrf
        <table class="data-table" id="configTable">
            <thead>
                <tr>
                    <th style="width:100px;">Mã</th>
                    <th>Tên thành phần</th>
                    <th style="width:80px;text-align:center;">Hệ số</th>
                    <th style="width:60px;text-align:center;">TT</th>
                    <th style="width:50px;"></th>
                </tr>
            </thead>
            <tbody id="configBody">
                @foreach($configs as $i => $cfg)
                <tr data-index="{{ $i }}">
                    <td><input type="text" name="configs[{{ $i }}][component_code]" value="{{ $cfg->component_code }}" class="form-input" style="width:80px;text-transform:uppercase;" required></td>
                    <td><input type="text" name="configs[{{ $i }}][component_name]" value="{{ $cfg->component_name }}" class="form-input" required></td>
                    <td><input type="number" name="configs[{{ $i }}][coefficient]" value="{{ $cfg->coefficient }}" class="form-input" style="width:60px;text-align:center;" min="1" max="10" required></td>
                    <td><input type="number" name="configs[{{ $i }}][display_order]" value="{{ $cfg->display_order }}" class="form-input" style="width:50px;text-align:center;" min="0" required></td>
                    <td><button type="button" class="btn btn-sm btn-danger" onclick="this.closest('tr').remove()"><i class="fa-solid fa-trash"></i></button></td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <div class="d-flex gap-3" style="margin-top:16px;">
            <button type="button" class="btn btn-sm btn-secondary" id="addBtn"><i class="fa-solid fa-plus"></i> Thêm thành phần</button>
            <button type="submit" class="btn btn-primary"><i class="fa-solid fa-save"></i> Lưu hệ số</button>
        </div>
    </form>
</div>

<div class="card" style="padding:16px;margin-top:16px;max-width:700px;font-size:13px;">
    <h4 style="font-size:14px;font-weight:600;margin-bottom:8px;">📌 Hướng dẫn</h4>
    <ul style="margin:0;padding-left:20px;color:var(--text-muted);line-height:1.8;">
        <li><strong>Mã:</strong> viết tắt KHÔNG DẤU (VD: CC, GK, TH, CK, TN). Mỗi mã phải duy nhất.</li>
        <li><strong>Hệ số:</strong> số nguyên 1-10. TB = Σ(điểm × hệ số) / Σ(hệ số)</li>
        <li><strong>TT:</strong> thứ tự hiển thị (0 = đầu tiên)</li>
        <li>VD: CC(×1) + GK(×2) + TH(×3) + CK(×4) → TB = (CC + GK×2 + TH×3 + CK×4) / 10</li>
    </ul>
</div>
@endsection

@push('scripts')
<script>
document.getElementById('addBtn').addEventListener('click', function() {
    const tbody = document.getElementById('configBody');
    const idx = tbody.rows.length;
    const tr = document.createElement('tr');
    tr.innerHTML = `
        <td><input type="text" name="configs[${idx}][component_code]" class="form-input" style="width:80px;text-transform:uppercase;" required></td>
        <td><input type="text" name="configs[${idx}][component_name]" class="form-input" required></td>
        <td><input type="number" name="configs[${idx}][coefficient]" value="1" class="form-input" style="width:60px;text-align:center;" min="1" max="10" required></td>
        <td><input type="number" name="configs[${idx}][display_order]" value="${idx}" class="form-input" style="width:50px;text-align:center;" min="0" required></td>
        <td><button type="button" class="btn btn-sm btn-danger" onclick="this.closest('tr').remove()"><i class="fa-solid fa-trash"></i></button></td>
    `;
    tbody.appendChild(tr);
});
</script>
@endpush
