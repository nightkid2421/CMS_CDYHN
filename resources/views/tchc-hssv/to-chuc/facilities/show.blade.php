@extends('layouts.admin')
@section('title', $facility->name)
@section('content')
<div class="page-header d-flex justify-between align-center">
    <div><h1 class="page-title">{{ $facility->name }}</h1><p class="page-subtitle">{{ $facility->code }} · {{ $facility->category_label }}</p></div>
    <div class="d-flex gap-2">
        <a href="{{ route('tchc-hssv.tchc.facilities.edit', $facility) }}" class="btn btn-primary"><i class="fa-solid fa-pen"></i> Sửa</a>
        <a href="{{ route('tchc-hssv.tchc.facilities.index') }}" class="btn btn-secondary"><i class="fa-solid fa-arrow-left"></i></a>
    </div>
</div>

<div class="d-flex gap-4 flex-wrap">
    {{-- Info --}}
    <div style="flex:1;min-width:320px;">
        <div class="card" style="padding:24px;margin-bottom:20px;">
            <h3 style="font-size:15px;font-weight:600;margin-bottom:16px;"><i class="fa-solid fa-info-circle" style="color:var(--primary);margin-right:8px;"></i> Thông tin</h3>
            <table style="width:100%;font-size:14px;">
                <tr><td style="padding:6px 0;color:var(--text-muted);width:120px;">Mã</td><td style="font-weight:600;font-family:var(--font-mono);">{{ $facility->code }}</td></tr>
                <tr><td style="padding:6px 0;color:var(--text-muted);">Loại</td><td>{{ $facility->category_label }}</td></tr>
                <tr><td style="padding:6px 0;color:var(--text-muted);">Vị trí</td><td>{{ $facility->location ?? '—' }}</td></tr>
                <tr><td style="padding:6px 0;color:var(--text-muted);">Sức chứa</td><td>{{ $facility->capacity ?? '—' }} người</td></tr>
                <tr><td style="padding:6px 0;color:var(--text-muted);">Trạng thái</td><td>
                    @php $sc = match($facility->status){ 'available'=>'status-active', 'in_use'=>'status-info', 'maintenance'=>'status-warning', default=>'status-danger' }; @endphp
                    <span class="status-badge {{ $sc }}">{{ $facility->status_label }}</span>
                </td></tr>
                <tr><td style="padding:6px 0;color:var(--text-muted);">Tình trạng</td><td>{{ $facility->current_condition ?? '—' }}</td></tr>
                <tr><td style="padding:6px 0;color:var(--text-muted);">Ngày mua</td><td>{{ $facility->purchase_date?->format('d/m/Y') ?? '—' }}</td></tr>
                <tr><td style="padding:6px 0;color:var(--text-muted);">Giá mua</td><td>{{ $facility->purchase_price ? number_format($facility->purchase_price, 0, ',', '.') . ' VNĐ' : '—' }}</td></tr>
                <tr><td style="padding:6px 0;color:var(--text-muted);">Đơn vị QL</td><td>{{ $facility->assignedOrg?->name ?? '—' }}</td></tr>
                @if($facility->note)<tr><td style="padding:6px 0;color:var(--text-muted);">Ghi chú</td><td>{{ $facility->note }}</td></tr>@endif
            </table>
        </div>
    </div>

    {{-- Maintenance --}}
    <div style="flex:1;min-width:320px;">
        <div class="card" style="padding:24px;">
            <div class="d-flex justify-between align-center" style="margin-bottom:12px;">
                <h3 style="font-size:15px;font-weight:600;"><i class="fa-solid fa-wrench" style="color:#FF9500;margin-right:8px;"></i> Lịch sử bảo trì</h3>
                <button type="button" class="btn btn-sm btn-primary" onclick="document.getElementById('maintenanceForm').style.display=document.getElementById('maintenanceForm').style.display==='none'?'block':'none'"><i class="fa-solid fa-plus"></i> Thêm</button>
            </div>

            {{-- Add maintenance form --}}
            <div id="maintenanceForm" style="display:none;padding:16px;background:var(--glass-bg);border-radius:10px;margin-bottom:16px;">
                <form method="POST" action="{{ route('tchc-hssv.tchc.facilities.maintenance', $facility) }}">@csrf
                    <div class="d-flex gap-3">
                        <div class="form-group" style="margin:0;flex:1;"><label class="form-label" style="font-size:12px;">Loại</label>
                        <select name="type" class="form-select" required>
                        @foreach(\App\Models\FacilityMaintenance::TYPES as $k=>$v)<option value="{{ $k }}">{{ $v }}</option>@endforeach
                        </select></div>
                        <div class="form-group" style="margin:0;flex:1;"><label class="form-label" style="font-size:12px;">TT</label>
                        <select name="status" class="form-select">
                        @foreach(\App\Models\FacilityMaintenance::STATUSES as $k=>$v)<option value="{{ $k }}">{{ $v }}</option>@endforeach
                        </select></div>
                    </div>
                    <div class="form-group" style="margin-top:8px;"><label class="form-label" style="font-size:12px;">Mô tả *</label><textarea name="description" class="form-input" rows="2" required></textarea></div>
                    <div class="d-flex gap-3">
                        <div class="form-group" style="margin:0;flex:1;"><label class="form-label" style="font-size:12px;">Từ ngày</label><input type="date" name="start_date" class="form-input" required></div>
                        <div class="form-group" style="margin:0;flex:1;"><label class="form-label" style="font-size:12px;">Đến ngày</label><input type="date" name="end_date" class="form-input"></div>
                        <div class="form-group" style="margin:0;flex:1;"><label class="form-label" style="font-size:12px;">Chi phí (VNĐ)</label><input type="number" name="cost" class="form-input" min="0"></div>
                    </div>
                    <div class="form-group" style="margin-top:8px;"><label class="form-label" style="font-size:12px;">Người/ĐV thực hiện</label><input type="text" name="performed_by" class="form-input"></div>
                    <button type="submit" class="btn btn-primary btn-sm" style="margin-top:8px;"><i class="fa-solid fa-save"></i> Lưu</button>
                </form>
            </div>

            @forelse($facility->maintenances as $m)
            <div style="padding:10px;background:var(--glass-bg-hover,#f8f9fa);border-radius:8px;margin-bottom:8px;">
                <div class="d-flex justify-between">
                    <span style="font-weight:600;">{{ $m->type_label }}</span>
                    <span class="status-badge {{ $m->status==='completed'?'status-active':($m->status==='in_progress'?'status-info':'status-disabled') }}">{{ $m->status_label }}</span>
                </div>
                <div style="font-size:13px;color:var(--text-secondary);margin-top:4px;">{{ $m->description }}</div>
                <div style="font-size:11px;color:var(--text-muted);margin-top:4px;">
                    {{ $m->start_date->format('d/m/Y') }}{{ $m->end_date ? ' → '.$m->end_date->format('d/m/Y') : '' }}
                    @if($m->cost) · {{ number_format($m->cost, 0, ',', '.') }} VNĐ @endif
                    @if($m->performed_by) · {{ $m->performed_by }} @endif
                </div>
            </div>
            @empty
            <div style="text-align:center;color:var(--text-muted);font-size:13px;padding:16px;">Chưa có lịch sử bảo trì</div>
            @endforelse
        </div>
    </div>
</div>
@endsection
