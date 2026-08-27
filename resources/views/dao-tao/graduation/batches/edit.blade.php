@extends('layouts.admin')
@section('title', 'Sửa đợt xét TN')
@section('content')
<div class="page-header"><h1 class="page-title">Sửa: {{ $graduationBatch->name }}</h1></div>
<div class="card" style="max-width:560px;padding:24px;">
    <form method="POST" action="{{ route('dao-tao.tn.batches.update', $graduationBatch) }}">@csrf @method('PUT')
        <div class="form-group"><label class="form-label">Tên *</label><input type="text" name="name" class="form-input" value="{{ old('name', $graduationBatch->name) }}" required></div>
        <div class="d-flex gap-4">
            <div class="form-group" style="flex:1;"><label class="form-label">Số QĐ</label><input type="text" name="decision_number" class="form-input" value="{{ old('decision_number', $graduationBatch->decision_number) }}"></div>
            <div class="form-group" style="flex:1;"><label class="form-label">Ngày QĐ</label><input type="date" name="decision_date" class="form-input" value="{{ old('decision_date', $graduationBatch->decision_date?->format('Y-m-d')) }}"></div>
        </div>
        <div class="form-group"><label class="form-label">Ghi chú</label><textarea name="note" class="form-input" rows="2">{{ old('note', $graduationBatch->note) }}</textarea></div>
        <div class="d-flex gap-3" style="margin-top:20px;"><button type="submit" class="btn btn-primary"><i class="fa-solid fa-check"></i> Cập nhật</button><a href="{{ route('dao-tao.tn.batches.show', $graduationBatch) }}" class="btn btn-secondary"><i class="fa-solid fa-arrow-left"></i></a></div>
    </form>
</div>
@endsection
