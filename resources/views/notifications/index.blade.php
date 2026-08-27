@extends('layouts.admin')
@section('title', 'Lịch sử thông báo')
@section('page-title', 'Lịch sử thông báo')

@section('breadcrumb')
    <a href="{{ route('dashboard') }}">Dashboard</a>
    <span class="separator">/</span>
    <span>Lịch sử thông báo</span>
@endsection

@section('content')
<div class="page-header">
    <h1 class="page-title"><i class="fa-solid fa-bell" style="color:var(--primary);"></i> Lịch sử thông báo</h1>
    <p class="page-subtitle">Tất cả thông báo đã nhận (NTF-10)</p>
</div>

{{-- Filters --}}
<div class="card" style="padding:16px;margin-bottom:20px;">
    <form method="GET" class="d-flex gap-4 align-center flex-wrap">
        <select name="type" class="form-select" style="max-width:180px;">
            <option value="">— Loại thông báo —</option>
            <option value="action" {{ request('type') == 'action' ? 'selected' : '' }}>⚡ Hành động</option>
            <option value="update" {{ request('type') == 'update' ? 'selected' : '' }}>🔄 Cập nhật</option>
            <option value="warning" {{ request('type') == 'warning' ? 'selected' : '' }}>⚠️ Cảnh báo</option>
            <option value="info" {{ request('type') == 'info' ? 'selected' : '' }}>ℹ️ Thông tin</option>
        </select>
        <label class="form-check">
            <input type="checkbox" name="unread_only" value="1" {{ request('unread_only') ? 'checked' : '' }}>
            <span style="font-size:13px;">Chỉ chưa đọc</span>
        </label>
        <button type="submit" class="btn btn-primary btn-sm"><i class="fa-solid fa-filter"></i> Lọc</button>
        @if(request()->hasAny(['type','unread_only']))
        <a href="{{ route('notifications.index') }}" class="btn btn-secondary btn-sm"><i class="fa-solid fa-xmark"></i> Xóa bộ lọc</a>
        @endif
    </form>
</div>

{{-- Notification List --}}
<div class="card p-0">
    @forelse($notifications as $item)
    @php $n = $item->notification; @endphp
    <a href="{{ $n->link ?? '#' }}" class="notif-item" style="padding:16px 22px;text-decoration:none;color:inherit;{{ !$item->read_at ? 'background:rgba(52,152,219,0.04);' : '' }}">
        <div class="notif-icon" style="width:40px;height:40px;font-size:18px;background:{{ $n->type === 'action' ? 'rgba(231,76,60,0.12)' : ($n->type === 'warning' ? 'rgba(243,156,18,0.12)' : ($n->type === 'update' ? 'rgba(52,152,219,0.12)' : 'rgba(0,0,0,0.05)')) }};">
            @switch($n->type)
                @case('action') ⚡ @break
                @case('update') 🔄 @break
                @case('warning') ⚠️ @break
                @default ℹ️
            @endswitch
        </div>
        <div class="notif-content" style="flex:1;min-width:0;">
            <div style="display:flex;justify-content:space-between;align-items:center;">
                <div class="notif-title" style="font-weight:{{ $item->read_at ? '400' : '600' }};">{{ $n->title }}</div>
                @if(!$item->read_at) <span style="width:8px;height:8px;border-radius:50%;background:var(--primary);flex-shrink:0;"></span> @endif
            </div>
            <div class="notif-body" style="white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">{{ $n->body }}</div>
            <div class="notif-time" style="display:flex;gap:12px;">
                <span>🕐 {{ $n->created_at->diffForHumans() }}</span>
                @if($n->module_source) <span><i class="fa-solid fa-cube"></i> {{ $n->module_source }}</span> @endif
                @if($item->resolved_at) <span style="color:var(--success);">✅ Đã xử lý</span> @endif
            </div>
        </div>
    </a>
    @empty
    <div class="empty-state" style="padding:60px;">
        <div class="empty-icon">🔕</div>
        <div class="empty-text">Không có thông báo nào</div>
    </div>
    @endforelse
</div>

<div style="margin-top:16px;display:flex;justify-content:center;">
    {{ $notifications->links() }}
</div>
@endsection
