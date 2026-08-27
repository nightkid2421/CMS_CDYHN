@extends('layouts.admin')
@section('title', 'Quản lý năm học')
@section('page-title', 'Năm học & Học kỳ')

@section('breadcrumb')
    <a href="{{ route('dashboard') }}">Dashboard</a>
    <span class="separator">/</span>
    <span>Năm học & Học kỳ</span>
@endsection

@section('content')
<div class="page-header d-flex justify-between align-center">
    <div>
        <h1 class="page-title">Năm học & Học kỳ</h1>
        <p class="page-subtitle">Quản lý năm học, học kỳ hiện hành (CORE-19)</p>
    </div>
    <a href="{{ route('admin.academic-years.create') }}" class="btn btn-primary"><i class="fa-solid fa-plus"></i> Tạo năm học</a>
</div>

<div style="display:flex;flex-direction:column;gap:16px;">
    @forelse($academicYears as $year)
    <div class="card" style="{{ $year->is_current ? 'border-left:4px solid var(--primary);' : '' }}">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:12px;">
            <div>
                <h3 style="font-size:16px;font-weight:700;margin:0;display:flex;align-items:center;gap:8px;">
                    <i class="fa-solid fa-calendar-days" style="color:var(--primary);"></i>
                    {{ $year->name }}
                    @if($year->is_current)
                    <span class="status-badge status-active">★ Hiện hành</span>
                    @endif
                    <span class="status-badge {{ $year->status === 'active' ? 'status-active' : 'status-locked' }}">
                        {{ $year->status === 'active' ? 'Đang mở' : 'Đã đóng' }}
                    </span>
                </h3>
                <div style="font-size:13px;color:var(--text-muted);margin-top:4px;">
                    Mã: <span style="font-family:var(--font-mono);">{{ $year->code }}</span> —
                    {{ \Carbon\Carbon::parse($year->start_date)->format('d/m/Y') }} → {{ \Carbon\Carbon::parse($year->end_date)->format('d/m/Y') }}
                </div>
            </div>
            <div class="d-flex gap-2">
                @if(!$year->is_current)
                <form method="POST" action="{{ route('admin.academic-years.set-current', $year->id) }}" onsubmit="return confirm('Đặt {{ $year->name }} làm năm học hiện hành?')">
                    @csrf
                    <button type="submit" class="btn btn-sm btn-primary"><i class="fa-solid fa-star"></i> Đặt hiện hành</button>
                </form>
                @endif
                <a href="{{ route('admin.academic-years.edit', $year->id) }}" class="btn btn-sm btn-info"><i class="fa-solid fa-pen"></i></a>
                @if(!$year->is_current)
                <form method="POST" action="{{ route('admin.academic-years.destroy', $year->id) }}" onsubmit="return confirm('Xóa năm học {{ $year->name }}?')">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-danger"><i class="fa-solid fa-trash"></i></button>
                </form>
                @endif
            </div>
        </div>

        {{-- Semesters --}}
        @if(isset($semesters[$year->id]))
        <div style="display:grid;grid-template-columns:repeat(auto-fill, minmax(240px, 1fr));gap:10px;">
            @foreach($semesters[$year->id] as $sem)
            <div style="padding:12px;border-radius:8px;background:var(--bg-body);border:var(--border);{{ $sem->is_current ? 'border-color:var(--primary);' : '' }}">
                <div style="font-size:14px;font-weight:600;display:flex;align-items:center;gap:6px;">
                    {{ $sem->name }}
                    @if($sem->is_current) <span class="status-badge status-active" style="font-size:10px;">Hiện hành</span> @endif
                </div>
                <div style="font-size:12px;color:var(--text-muted);margin-top:4px;">
                    {{ \Carbon\Carbon::parse($sem->start_date)->format('d/m/Y') }} → {{ \Carbon\Carbon::parse($sem->end_date)->format('d/m/Y') }}
                </div>
            </div>
            @endforeach
        </div>
        @else
        <div style="font-size:13px;color:var(--text-muted);">Chưa có học kỳ</div>
        @endif
    </div>
    @empty
    <div class="card empty-state" style="padding:40px;">
        <div class="empty-icon">📅</div>
        <div class="empty-text">Chưa có năm học nào. Tạo năm học đầu tiên để bắt đầu.</div>
    </div>
    @endforelse
</div>
@endsection
