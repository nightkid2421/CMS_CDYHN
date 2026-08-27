@extends('layouts.admin')
@section('title', 'Cấu hình hệ thống')
@section('page-title', 'Cấu hình hệ thống')

@section('breadcrumb')
    <a href="{{ route('dashboard') }}">Dashboard</a>
    <span class="separator">/</span>
    <span>Cấu hình hệ thống</span>
@endsection

@section('content')
<div style="max-width:800px;">
    <div class="page-header">
        <h1 class="page-title"><i class="fa-solid fa-gear" style="color:var(--primary);"></i> Cấu hình hệ thống</h1>
        <p class="page-subtitle">Chỉ Admin tổng mới có quyền thay đổi (CORE-15)</p>
    </div>

    <form method="POST" action="{{ route('admin.settings.update') }}">
        @csrf
        @method('PUT')

        @foreach($settings as $group => $items)
        <div class="card" style="margin-bottom:20px;">
            <h3 class="section-title" style="margin-top:0;">
                @switch($group)
                    @case('general') <i class="fa-solid fa-school"></i> Thông tin chung @break
                    @case('security') <i class="fa-solid fa-lock"></i> Bảo mật @break
                    @case('format') <i class="fa-solid fa-list-ol"></i> Định dạng mã @break
                    @default {{ $group }}
                @endswitch
            </h3>

            <div style="display:flex;flex-direction:column;gap:16px;">
                @foreach($items as $setting)
                <div class="form-group" style="margin:0;">
                    <label class="form-label" for="setting_{{ $setting->key }}">{{ $setting->label ?? $setting->key }}</label>
                    @if($setting->description)
                    <span class="form-hint" style="display:block;margin-bottom:4px;">{{ $setting->description }}</span>
                    @endif

                    @if($setting->type === 'boolean')
                    <select name="{{ $setting->key }}" id="setting_{{ $setting->key }}" class="form-select" style="max-width:200px;">
                        <option value="1" {{ $setting->value == '1' ? 'selected' : '' }}>Bật</option>
                        <option value="0" {{ $setting->value == '0' ? 'selected' : '' }}>Tắt</option>
                    </select>
                    @elseif($setting->type === 'text')
                    <textarea name="{{ $setting->key }}" id="setting_{{ $setting->key }}" class="form-textarea" rows="3">{{ $setting->value }}</textarea>
                    @elseif($setting->type === 'integer')
                    <input type="number" name="{{ $setting->key }}" id="setting_{{ $setting->key }}" class="form-input" value="{{ $setting->value }}" style="max-width:200px;">
                    @else
                    <input type="text" name="{{ $setting->key }}" id="setting_{{ $setting->key }}" class="form-input" value="{{ $setting->value }}">
                    @endif
                </div>
                @endforeach
            </div>
        </div>
        @endforeach

        <button type="submit" class="btn btn-primary"><i class="fa-solid fa-save"></i> Lưu cấu hình</button>
    </form>
</div>
@endsection
