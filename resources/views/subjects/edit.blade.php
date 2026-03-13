@extends('layouts.admin')
@section('title','تعديل مادة')
@section('page-title','تعديل المادة')
@section('content')
@include('partials.flash')

<div class="card" style="max-width:500px;"><div class="card-body p-4">
<form method="POST" action="{{ route('subjects.update', $subject->cid) }}">
@csrf

<div class="mb-3">
  <label class="form-label fw-semibold">اسم المادة *</label>
  <input name="category_name" value="{{ old('category_name', $subject->category_name) }}"
         class="form-control @error('category_name') is-invalid @enderror" required>
  @error('category_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>

<div class="mb-4">
  <label class="form-label fw-semibold">
    الشعب *
    <small class="fw-normal text-muted">(اختر واحدة أو أكثر)</small>
  </label>

  @php
    $currentGids = old('group_ids') !== null
        ? array_map('intval', (array)old('group_ids'))
        : $selectedGids;
  @endphp

  <div class="border rounded p-3" style="background:#f8fafc;">
    <div class="row g-2">
      @foreach($groups as $g)
      <div class="col-md-6">
        <div class="form-check">
          <input class="form-check-input" type="checkbox"
                 name="group_ids[]" value="{{ $g->gid }}" id="grp{{ $g->gid }}"
                 {{ in_array((int)$g->gid, $currentGids) ? 'checked' : '' }}>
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

  @if(!empty($currentGids))
  <div class="mt-2 d-flex flex-wrap gap-1">
    @foreach($groups->whereIn('gid', $currentGids) as $sg)
      <span class="badge" style="background:rgba(79,70,229,.1);color:#4f46e5;font-weight:500;">
        <i class="bi bi-people me-1"></i>{{ $sg->group_name }}
      </span>
    @endforeach
  </div>
  @endif
</div>

<div class="d-flex gap-2">
  <button type="submit" class="btn btn-primary px-4">تحديث</button>
  <a href="{{ route('subjects.index') }}" class="btn btn-outline-secondary">رجوع</a>
</div>
</form>
</div></div>
@endsection
