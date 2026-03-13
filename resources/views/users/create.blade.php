@extends('layouts.admin')
@section('title','إضافة مستخدم')
@section('page-title','إضافة مستخدم جديد')
@section('content')
@include('partials.flash')

<div class="card" style="max-width:650px;"><div class="card-body p-4">
<form method="POST" action="{{ route('users.store') }}">
@csrf

{{-- نوع الحساب --}}
<div class="mb-3">
  <label class="form-label fw-semibold">نوع الحساب</label>
  <select name="type" id="typeSelect" class="form-select" onchange="toggleFields()">
    <option value="trainee" @selected(old('type',$type)=='trainee')>متدرب</option>
    <option value="trainer" @selected(old('type',$type)=='trainer')>مدرب</option>
  </select>
</div>

{{-- بيانات مشتركة --}}
<div class="mb-3">
  <label class="form-label fw-semibold">البريد الإلكتروني *</label>
  <input name="email" type="email" value="{{ old('email') }}"
         class="form-control @error('email') is-invalid @enderror" required>
  @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>

<div class="mb-3">
  <label class="form-label fw-semibold">كلمة المرور *</label>
  <input name="password" type="password"
         class="form-control @error('password') is-invalid @enderror" required>
  @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>

<div class="row g-3 mb-3">
  <div class="col-md-6">
    <label class="form-label fw-semibold">الاسم الأول *</label>
    <input name="first_name" value="{{ old('first_name') }}"
           class="form-control @error('first_name') is-invalid @enderror" required>
    @error('first_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
  </div>
  <div class="col-md-6">
    <label class="form-label fw-semibold">الاسم الأخير *</label>
    <input name="last_name" value="{{ old('last_name') }}"
           class="form-control @error('last_name') is-invalid @enderror" required>
    @error('last_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
  </div>
</div>

<div class="mb-3">
  <label class="form-label fw-semibold">القسم *</label>
  <input name="department_name" value="{{ old('department_name') }}"
         class="form-control @error('department_name') is-invalid @enderror" required>
  @error('department_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>

{{-- حقول المتدرب --}}
<div id="traineeFields">
  <div class="mb-3">
    <label class="form-label fw-semibold">الرقم التدريبي *</label>
    <input name="training_no" value="{{ old('training_no') }}"
           class="form-control @error('training_no') is-invalid @enderror">
    @error('training_no')<div class="invalid-feedback">{{ $message }}</div>@enderror
  </div>
  <div class="mb-3">
    <label class="form-label fw-semibold">التخصص *</label>
    <input name="specialty_name" value="{{ old('specialty_name') }}"
           class="form-control @error('specialty_name') is-invalid @enderror">
    @error('specialty_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
  </div>

  {{-- =================== الشعب =================== --}}
  <div class="mb-3">
    <label class="form-label fw-semibold">الشعب</label>
    @if($groups->isEmpty())
      <div class="alert alert-warning py-2" style="font-size:13px;">
        لا توجد شعب. <a href="{{ route('groups.create') }}" target="_blank">أضف شعبة أولاً</a>
      </div>
    @else
      <div class="border rounded p-3" style="background:#f8fafc;max-height:180px;overflow-y:auto;">
        <div class="row g-2">
          @foreach($groups as $g)
          <div class="col-md-6">
            <div class="form-check">
              <input class="form-check-input" type="checkbox" name="gids[]"
                     value="{{ $g->gid }}" id="g{{ $g->gid }}"
                     {{ in_array($g->gid, (array)old('gids', [])) ? 'checked' : '' }}>
              <label class="form-check-label" for="g{{ $g->gid }}" style="font-size:13.5px;">
                {{ $g->group_name }}
              </label>
            </div>
          </div>
          @endforeach
        </div>
      </div>
      <div class="text-muted mt-1" style="font-size:12px;">
        <i class="bi bi-info-circle me-1"></i>يمكن اختيار شعبة واحدة أو أكثر.
      </div>
    @endif
  </div>
  {{-- ============================================== --}}
</div>

{{-- حقول المدرب --}}
<div id="trainerFields" style="display:none;">
  <div class="mb-3">
    <label class="form-label fw-semibold">الرقم الأكاديمي *</label>
    <input name="academic_no" value="{{ old('academic_no') }}"
           class="form-control @error('academic_no') is-invalid @enderror">
    @error('academic_no')<div class="invalid-feedback">{{ $message }}</div>@enderror
  </div>
</div>

<div class="d-flex gap-2 mt-4">
  <button type="submit" class="btn btn-primary px-4">حفظ</button>
  <a href="{{ route('users.index') }}" class="btn btn-outline-secondary">رجوع</a>
</div>
</form>
</div></div>

@push('scripts')
<script>
function toggleFields(){
  const t = document.getElementById('typeSelect').value;
  document.getElementById('traineeFields').style.display = t==='trainee' ? 'block' : 'none';
  document.getElementById('trainerFields').style.display = t==='trainer' ? 'block' : 'none';
}
document.addEventListener('DOMContentLoaded', toggleFields);
</script>
@endpush
@endsection
