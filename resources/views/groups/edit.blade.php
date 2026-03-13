@extends('layouts.admin')
@section('title','تعديل شعبة')
@section('page-title','تعديل الشعبة')
@section('content')
@include('partials.flash')

<div class="card" style="max-width:480px;"><div class="card-body p-4">
<form method="POST" action="{{ route('groups.update', $group->gid) }}">
@csrf

<div class="mb-3">
  <label class="form-label fw-semibold">اسم الشعبة *</label>
  <input name="group_name" value="{{ old('group_name', $group->group_name) }}"
         class="form-control @error('group_name') is-invalid @enderror" required>
  @error('group_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>

<div class="mb-3">
  <label class="form-label fw-semibold">الوصف</label>
  <textarea name="description" class="form-control" rows="3">{{ old('description', $group->description) }}</textarea>
</div>

<div class="row g-3 mb-4">
  <div class="col-md-6">
    <label class="form-label fw-semibold">السعر</label>
    <input name="price" type="number" step="0.01"
           value="{{ old('price', $group->price) }}" class="form-control" min="0">
  </div>
  <div class="col-md-6">
    <label class="form-label fw-semibold">مدة الصلاحية (يوم)</label>
    <input name="valid_for_days" type="number"
           value="{{ old('valid_for_days', $group->valid_for_days) }}" class="form-control" min="0">
  </div>
</div>

<div class="d-flex gap-2">
  <button type="submit" class="btn btn-primary px-4">تحديث</button>
  <a href="{{ route('groups.index') }}" class="btn btn-outline-secondary">رجوع</a>
</div>
</form>
</div></div>
@endsection
