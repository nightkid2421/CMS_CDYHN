@extends('layouts.admin')
@section('title', 'Tạo đợt xét TN')
@section('page-title', 'Tạo đợt xét')
@section('breadcrumb')<a href="{{ route('dashboard') }}">Dashboard</a><span class="separator">/</span><a href="{{ route('dao-tao.tn.batches.index') }}">Đợt xét</a><span class="separator">/</span><span>Tạo</span>@endsection
@section('content')
<div class="page-header"><h1 class="page-title">Tạo đợt xét tốt nghiệp</h1></div>
<div class="card" style="max-width:560px;padding:24px;">
    <form method="POST" action="{{ route('dao-tao.tn.batches.store') }}">@csrf
        <div class="form-group"><label class="form-label">Tên đợt xét *</label><input type="text" name="name" class="form-input" value="{{ old('name') }}" required placeholder="VD: Đợt xét TN tháng 6/2027"></div>
        <div class="d-flex gap-4">
            <div class="form-group" style="flex:1;"><label class="form-label">Khóa</label><select name="batch_id" class="form-select"><option value="">—</option>@foreach($batches as $b)<option value="{{ $b->id }}" {{ old('batch_id')==$b->id?'selected':'' }}>{{ $b->name }}</option>@endforeach</select></div>
            <div class="form-group" style="flex:1;"><label class="form-label">CTĐT</label><select name="training_program_id" class="form-select"><option value="">—</option>@foreach($programs as $p)<option value="{{ $p->id }}" {{ old('training_program_id')==$p->id?'selected':'' }}>{{ $p->name }}</option>@endforeach</select></div>
        </div>
        <div class="d-flex gap-4">
            <div class="form-group" style="flex:1;"><label class="form-label">Số QĐ</label><input type="text" name="decision_number" class="form-input" value="{{ old('decision_number') }}"></div>
            <div class="form-group" style="flex:1;"><label class="form-label">Ngày QĐ</label><input type="date" name="decision_date" class="form-input" value="{{ old('decision_date') }}"></div>
        </div>
        <div class="form-group"><label class="form-label">Ghi chú</label><textarea name="note" class="form-input" rows="2">{{ old('note') }}</textarea></div>
        <div class="d-flex gap-3" style="margin-top:20px;">
            <button type="submit" class="btn btn-primary"><i class="fa-solid fa-check"></i> Tạo đợt xét</button>
            <a href="{{ route('dao-tao.tn.batches.index') }}" class="btn btn-secondary"><i class="fa-solid fa-arrow-left"></i> Quay lại</a>
        </div>
    </form>
</div>
@endsection
