@extends('layouts.admin')
@section('title', 'Sửa VB: ' . $diploma->diploma_number)
@section('content')
<div class="page-header"><h1 class="page-title">Sửa: {{ $diploma->diploma_number }}</h1></div>
<div class="card" style="max-width:500px;padding:24px;">
    <form method="POST" action="{{ route('dao-tao.tn.diplomas.update', $diploma) }}">@csrf @method('PUT')
        <div class="form-group"><label class="form-label">Số vào sổ</label><input type="text" name="diploma_book_number" class="form-input" value="{{ old('diploma_book_number', $diploma->diploma_book_number) }}"></div>
        <div class="d-flex gap-4">
            <div class="form-group" style="flex:1;"><label class="form-label">Người ký</label><input type="text" name="signer_name" class="form-input" value="{{ old('signer_name', $diploma->signer_name) }}"></div>
            <div class="form-group" style="flex:1;"><label class="form-label">Chức danh</label><input type="text" name="signer_title" class="form-input" value="{{ old('signer_title', $diploma->signer_title) }}"></div>
        </div>
        <div class="form-group"><label class="form-label">Trạng thái</label><select name="status" class="form-select">@foreach(['da_cap'=>'Đã cấp','chua_nhan'=>'Chưa nhận','da_nhan'=>'Đã nhận','huy'=>'Đã hủy'] as $v=>$l)<option value="{{ $v }}" {{ old('status',$diploma->status)==$v?'selected':'' }}>{{ $l }}</option>@endforeach</select></div>
        <div class="form-group"><label class="form-label">Ghi chú</label><textarea name="note" class="form-input" rows="2">{{ old('note', $diploma->note) }}</textarea></div>
        <div class="d-flex gap-3" style="margin-top:20px;"><button type="submit" class="btn btn-primary"><i class="fa-solid fa-check"></i> Cập nhật</button><a href="{{ route('dao-tao.tn.diplomas.show', $diploma) }}" class="btn btn-secondary"><i class="fa-solid fa-arrow-left"></i></a></div>
    </form>
</div>
@endsection
