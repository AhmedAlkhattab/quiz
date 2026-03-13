@extends('layouts.admin')
@section('title','إضافة اختبار')
@section('page-title','إضافة اختبار جديد')
@section('content')
@include('partials.flash')

<div class="card" style="max-width:700px;"><div class="card-body p-4">
<form method="POST" action="{{ route('quiz.store') }}">
@csrf

<div class="mb-3">
  <label class="form-label fw-semibold">اسم الاختبار *</label>
  <input name="quiz_name" value="{{ old('quiz_name') }}"
         class="form-control @error('quiz_name') is-invalid @enderror" required>
  @error('quiz_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>

<div class="mb-3">
  <label class="form-label fw-semibold">الوصف</label>
  <textarea name="description" class="form-control" rows="3">{{ old('description') }}</textarea>
</div>

{{-- المادة — تحدد الشعب تلقائياً --}}
<div class="mb-3">
  <label class="form-label fw-semibold">
    المادة *
    <small class="fw-normal text-muted">(تملأ الشعب تلقائياً)</small>
  </label>
  <select name="cid" id="cidSelect" class="form-select @error('cid') is-invalid @enderror"
          required onchange="autoFillGroups(this)">
    <option value="">— اختر المادة —</option>
    @foreach($subjects as $s)
      <option value="{{ $s->cid }}"
              data-gids="{{ $s->groups->pluck('gid')->implode(',') }}"
              {{ old('cid') == $s->cid ? 'selected' : '' }}>
        {{ $s->category_name }}
        @if($s->groups->isNotEmpty())
          — {{ $s->groups->pluck('group_name')->implode(' / ') }}
        @endif
      </option>
    @endforeach
  </select>
  @error('cid')<div class="invalid-feedback">{{ $message }}</div>@enderror
  @if($subjects->isEmpty())
    <div class="mt-1 text-warning" style="font-size:12px;">
      <i class="bi bi-exclamation-triangle me-1"></i>
      لا توجد مواد. <a href="{{ route('subjects.create') }}" target="_blank">أضف مادة أولاً</a>
    </div>
  @endif
</div>

{{-- الشعب — تتملأ تلقائياً من المادة، قابلة للتعديل --}}
<div class="mb-3">
  <label class="form-label fw-semibold">
    الشعب المستهدفة
    <small class="fw-normal text-muted">(تتملأ تلقائياً — يمكن التعديل)</small>
  </label>
  <div class="border rounded p-3" style="background:#f8fafc;">
    <div class="row g-2">
      @foreach($groups as $g)
      <div class="col-md-6 col-lg-4">
        <div class="form-check">
          <input class="form-check-input grp-cb" type="checkbox"
                 name="gids[]" value="{{ $g->gid }}" id="gid{{ $g->gid }}"
                 {{ in_array($g->gid, (array)old('gids', [])) ? 'checked' : '' }}>
          <label class="form-check-label" for="gid{{ $g->gid }}" style="font-size:13.5px;">
            {{ $g->group_name }}
          </label>
        </div>
      </div>
      @endforeach
    </div>
    <div class="text-muted mt-2" style="font-size:11.5px;">
      <i class="bi bi-info-circle me-1"></i>
      إذا لم تحدد شعبة، تُستخدم شعب المادة تلقائياً عند الحفظ.
    </div>
  </div>
</div>

<div class="row g-3 mb-3">
  <div class="col-md-6">
    <label class="form-label fw-semibold">تاريخ البداية *</label>
    <input type="date" name="start_date"
           value="{{ old('start_date', date('Y-m-d')) }}" class="form-control" required>
  </div>
  <div class="col-md-6">
    <label class="form-label fw-semibold">تاريخ النهاية *</label>
    <input type="date" name="end_date"
           value="{{ old('end_date', date('Y-m-d', strtotime('+30 days'))) }}" class="form-control" required>
  </div>
</div>

<div class="row g-3 mb-3">
  <div class="col-md-4">
    <label class="form-label fw-semibold">عدد الأسئلة *</label>
    <input name="noq" type="number" value="{{ old('noq',10) }}" class="form-control" required min="1">
  </div>
  <div class="col-md-4">
    <label class="form-label fw-semibold">المدة (دقيقة) *</label>
    <input name="duration" type="number" value="{{ old('duration',10) }}" class="form-control" required min="1">
  </div>
  <div class="col-md-4">
    <label class="form-label fw-semibold">نسبة النجاح %</label>
    <input name="pass_percentage" type="number" step="0.1"
           value="{{ old('pass_percentage',50) }}" class="form-control" required min="0" max="100">
  </div>
</div>

<div class="row g-3 mb-3">
  <div class="col-md-4">
    <label class="form-label fw-semibold">عدد المحاولات</label>
    <input name="maximum_attempts" type="number"
           value="{{ old('maximum_attempts',1) }}" class="form-control" required min="1">
  </div>
  <div class="col-md-4">
    <label class="form-label fw-semibold">يتطلب دخول</label>
    <select name="with_login" class="form-select">
      <option value="1" @selected(old('with_login',1)==1)>نعم</option>
      <option value="0" @selected(old('with_login')==0)>لا</option>
    </select>
  </div>
  <div class="col-md-4">
    <label class="form-label fw-semibold">عرض الإجابات</label>
    <select name="view_answer" class="form-select">
      <option value="1" @selected(old('view_answer',1)==1)>نعم</option>
      <option value="0" @selected(old('view_answer')==0)>لا</option>
    </select>
  </div>
</div>

<div class="mb-4">
  <label class="form-label fw-semibold">السعر</label>
  <input name="quiz_price" type="number" step="0.01"
         value="{{ old('quiz_price',0) }}" class="form-control" style="max-width:180px;">
</div>

<div class="d-flex gap-2">
  <button type="submit" class="btn btn-primary px-4">حفظ</button>
  <a href="{{ route('quiz.index') }}" class="btn btn-outline-secondary">رجوع</a>
</div>
</form>
</div></div>

@push('scripts')
<script>
function autoFillGroups(sel) {
  const gids = (sel.options[sel.selectedIndex].dataset.gids || '')
    .split(',').map(Number).filter(Boolean);
  document.querySelectorAll('.grp-cb').forEach(cb => {
    cb.checked = gids.includes(parseInt(cb.value));
  });
}
// تطبيق عند تحميل الصفحة إذا في قيمة محددة
document.addEventListener('DOMContentLoaded', function() {
  const sel = document.getElementById('cidSelect');
  if (sel && sel.value && !document.querySelector('.grp-cb:checked')) {
    autoFillGroups(sel);
  }
});
</script>
@endpush
@endsection
