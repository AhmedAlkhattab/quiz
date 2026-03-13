@extends('layouts.admin')
@section('title','إضافة مادة')
@section('page-title','إضافة مادة جديدة')
@section('content')
@include('partials.flash')

<div class="card" style="max-width:500px;"><div class="card-body p-4">
<form method="POST" action="{{ route('subjects.store') }}">
@csrf

<div class="mb-3">
  <label class="form-label fw-semibold">اسم المادة *</label>
  <input name="category_name" value="{{ old('category_name') }}"
         class="form-control @error('category_name') is-invalid @enderror"
         placeholder="مثال: رياضيات، فيزياء، برمجة..." required autofocus>
  @error('category_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>

<div class="mb-4">
  <label class="form-label fw-semibold">
    الشعب *
    <small class="fw-normal text-muted">(اختر واحدة أو أكثر)</small>
  </label>

  @if($groups->isEmpty())
    <div class="alert alert-warning py-2" style="font-size:13px;">
      <i class="bi bi-exclamation-triangle me-1"></i>
      لا توجد شعب. <a href="{{ route('groups.create') }}" target="_blank">أضف شعبة أولاً</a>
    </div>
  @else
    <div class="border rounded p-3" style="background:#f8fafc;">
      <div class="row g-2">
        @foreach($groups as $g)
        <div class="col-md-6">
          <div class="form-check">
            <input class="form-check-input" type="checkbox"
                   name="group_ids[]" value="{{ $g->gid }}" id="grp{{ $g->gid }}"
                   {{ in_array($g->gid, (array)old('group_ids', [$defaultGid])) ? 'checked' : '' }}>
            <label class="form-check-label" for="grp{{ $g->gid }}" style="font-size:13.5px;">
              {{ $g->group_name }}
            </label>
          </div>
        </div>
        @endforeach
      </div>
    </div>
    @error('group_ids')
      <div class="text-danger mt-1" style="font-size:12px;">{{ $message }}</div>
    @enderror
  @endif
</div>

<div class="d-flex gap-2">
  <button type="submit" class="btn btn-primary px-4">حفظ</button>
  <a href="{{ route('subjects.index') }}" class="btn btn-outline-secondary">رجوع</a>
</div>
</form>
</div></div>
@endsection
