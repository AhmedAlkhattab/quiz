@extends('layouts.admin')
@section('title','تعديل مستخدم')
@section('page-title','تعديل بيانات المستخدم')
@section('content')
@include('partials.flash')

<div class="card" style="max-width:650px;"><div class="card-body p-4">
<form method="POST" action="{{ route('users.update', $record->id) }}?type={{ $type }}">
@csrf
<input type="hidden" name="type" value="{{ $type }}">

<div class="mb-3">
  <label class="form-label fw-semibold">البريد الإلكتروني *</label>
  <input name="email" type="email" value="{{ old('email', $record->email) }}"
         class="form-control @error('email') is-invalid @enderror" required>
  @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>

<div class="mb-3">
  <label class="form-label fw-semibold">كلمة مرور جديدة <small class="text-muted fw-normal">(اتركها فارغة إذا لا تريد تغييرها)</small></label>
  <input name="password" type="password"
         class="form-control @error('password') is-invalid @enderror">
  @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>

<div class="row g-3 mb-3">
  <div class="col-md-6">
    <label class="form-label fw-semibold">الاسم الأول *</label>
    <input name="first_name" value="{{ old('first_name', $record->first_name) }}" class="form-control" required>
  </div>
  <div class="col-md-6">
    <label class="form-label fw-semibold">الاسم الأخير *</label>
    <input name="last_name" value="{{ old('last_name', $record->last_name) }}" class="form-control" required>
  </div>
</div>

<div class="mb-3">
  <label class="form-label fw-semibold">القسم *</label>
  <input name="department_name" value="{{ old('department_name', $record->department_name) }}" class="form-control" required>
</div>

@if($type === 'trainee')
  <div class="mb-3">
    <label class="form-label fw-semibold">الرقم التدريبي *</label>
    <input name="training_no" value="{{ old('training_no', $record->training_no) }}" class="form-control">
  </div>
  <div class="mb-3">
    <label class="form-label fw-semibold">التخصص *</label>
    <input name="specialty_name" value="{{ old('specialty_name', $record->specialty_name) }}" class="form-control">
  </div>

  {{-- =================== الشعب =================== --}}
  <div class="mb-3">
    <label class="form-label fw-semibold">الشعب</label>

    @php
      $currentGids = old('gids') !== null
        ? array_map('intval', (array)old('gids'))
        : $selectedGids;
    @endphp

    @if($groups->isEmpty())
      <div class="alert alert-warning py-2" style="font-size:13px;">
        لا توجد شعب. <a href="{{ route('groups.create') }}" target="_blank">أضف شعبة</a>
      </div>
    @else
      <div class="border rounded p-3" style="background:#f8fafc;max-height:180px;overflow-y:auto;">
        <div class="row g-2">
          @foreach($groups as $g)
          <div class="col-md-6">
            <div class="form-check">
              <input class="form-check-input" type="checkbox" name="gids[]"
                     value="{{ $g->gid }}" id="ge{{ $g->gid }}"
                     {{ in_array((int)$g->gid, $currentGids) ? 'checked' : '' }}>
              <label class="form-check-label" for="ge{{ $g->gid }}" style="font-size:13.5px;">
                {{ $g->group_name }}
              </label>
            </div>
          </div>
          @endforeach
        </div>
      </div>
      <div class="text-muted mt-1" style="font-size:12px;">
        <i class="bi bi-info-circle me-1"></i>يمكن اختيار أكثر من شعبة.
      </div>

      {{-- شعب الطالب الحالية كـ badges --}}
      @if(!empty($currentGids))
      <div class="mt-2 d-flex flex-wrap gap-1">
        @foreach($groups->whereIn('gid', $currentGids) as $sg)
          <span class="badge" style="background:rgba(79,70,229,.12);color:#4f46e5;font-weight:500;">
            <i class="bi bi-people me-1"></i>{{ $sg->group_name }}
          </span>
        @endforeach
      </div>
      @endif
    @endif
  </div>
  {{-- ============================================== --}}
@endif

@if($type === 'trainer')
  <div class="mb-3">
    <label class="form-label fw-semibold">الرقم الأكاديمي *</label>
    <input name="academic_no" value="{{ old('academic_no', $record->academic_no) }}" class="form-control">
  </div>
@endif

<div class="mb-4">
  <label class="form-label fw-semibold">الحالة</label>
  <select name="is_active" class="form-select" style="max-width:200px;">
    <option value="1" @selected((int)($record->is_active??1)===1)>نشط</option>
    <option value="0" @selected((int)($record->is_active??1)===0)>موقوف</option>
  </select>
</div>

<div class="d-flex gap-2">
  <button type="submit" class="btn btn-primary px-4">تحديث</button>
  <a href="{{ route('users.index', ['type'=>$type]) }}" class="btn btn-outline-secondary">رجوع</a>
</div>
</form>
</div></div>
@endsection
