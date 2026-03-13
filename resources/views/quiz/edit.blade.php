@extends('layouts.admin')
@section('title','تعديل اختبار')
@section('page-title','تعديل الاختبار')
@section('content')
@include('partials.flash')

<div class="card" style="max-width:700px;"><div class="card-body p-4">
<form method="POST" action="{{ route('quiz.update',$quiz->quid) }}">
@csrf

<div class="mb-3">
  <label class="form-label fw-semibold">اسم الاختبار *</label>
  <input name="quiz_name" value="{{ old('quiz_name',$quiz->quiz_name) }}"
         class="form-control @error('quiz_name') is-invalid @enderror" required>
  @error('quiz_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>

<div class="mb-3">
  <label class="form-label fw-semibold">الوصف</label>
  <textarea name="description" class="form-control" rows="3">{{ old('description',$quiz->description) }}</textarea>
</div>

{{-- المادة --}}
<div class="mb-3">
  <label class="form-label fw-semibold">
    المادة *
    <small class="fw-normal text-muted">(تُحدِّث الشعب تلقائياً)</small>
  </label>
  <select name="cid" id="cidSelect" class="form-select @error('cid') is-invalid @enderror"
          required onchange="autoFillGroups(this)">
    <option value="">— اختر المادة —</option>
    @foreach($subjects as $s)
      <option value="{{ $s->cid }}"
              data-gids="{{ $s->groups->pluck('gid')->implode(',') }}"
              {{ old('cid', $quiz->cid) == $s->cid ? 'selected' : '' }}>
        {{ $s->category_name }}
        @if($s->groups->isNotEmpty())
          — {{ $s->groups->pluck('group_name')->implode(' / ') }}
        @endif
      </option>
    @endforeach
  </select>
  @error('cid')<div class="invalid-feedback">{{ $message }}</div>@enderror

  {{-- مؤشر المادة والشعب الحالية --}}
  @if($quiz->subject)
  <div class="mt-1 d-flex flex-wrap align-items-center gap-2" style="font-size:12px;color:#64748b;">
    <span><i class="bi bi-book me-1"></i>{{ $quiz->subject->category_name }}</span>
    @foreach($quiz->subject->groups as $sg)
      <span class="badge" style="background:rgba(79,70,229,.1);color:#4f46e5;font-weight:500;">
        <i class="bi bi-people me-1"></i>{{ $sg->group_name }}
      </span>
    @endforeach
  </div>
  @endif
</div>

{{-- الشعب --}}
<div class="mb-3">
  <label class="form-label fw-semibold">
    الشعب المستهدفة
    <small class="fw-normal text-muted">(تتحدث تلقائياً من المادة — قابلة للتعديل)</small>
  </label>
  <div class="border rounded p-3" style="background:#f8fafc;">
    <div class="row g-2">
      @foreach($groups as $g)
      <div class="col-md-6 col-lg-4">
        <div class="form-check">
          <input class="form-check-input grp-cb" type="checkbox"
                 name="gids[]" value="{{ $g->gid }}" id="gid{{ $g->gid }}"
                 {{ in_array((int)$g->gid,
                    old('gids') !== null
                      ? array_map('intval',(array)old('gids'))
                      : $selectedGids
                   ) ? 'checked' : '' }}>
          <label class="form-check-label" for="gid{{ $g->gid }}" style="font-size:13.5px;">
            {{ $g->group_name }}
          </label>
        </div>
      </div>
      @endforeach
    </div>
  </div>
</div>

<div class="row g-3 mb-3">
  <div class="col-md-6">
    <label class="form-label fw-semibold">تاريخ البداية *</label>
    <input type="date" name="start_date" value="{{ old('start_date',$start) }}" class="form-control" required>
  </div>
  <div class="col-md-6">
    <label class="form-label fw-semibold">تاريخ النهاية *</label>
    <input type="date" name="end_date" value="{{ old('end_date',$end) }}" class="form-control" required>
  </div>
</div>

<div class="row g-3 mb-3">
  <div class="col-md-4">
    <label class="form-label fw-semibold">عدد الأسئلة *</label>
    <input name="noq" type="number" value="{{ old('noq',$quiz->noq) }}" class="form-control" required min="1">
  </div>
  <div class="col-md-4">
    <label class="form-label fw-semibold">المدة (دقيقة) *</label>
    <input name="duration" type="number" value="{{ old('duration',$quiz->duration) }}" class="form-control" required min="1">
  </div>
  <div class="col-md-4">
    <label class="form-label fw-semibold">نسبة النجاح %</label>
    <input name="pass_percentage" type="number" step="0.1"
           value="{{ old('pass_percentage',$quiz->pass_percentage) }}" class="form-control" required>
  </div>
</div>

<div class="row g-3 mb-3">
  <div class="col-md-4">
    <label class="form-label fw-semibold">عدد المحاولات</label>
    <input name="maximum_attempts" type="number"
           value="{{ old('maximum_attempts',$quiz->maximum_attempts) }}" class="form-control" required min="1">
  </div>
  <div class="col-md-4">
    <label class="form-label fw-semibold">يتطلب دخول</label>
    <select name="with_login" class="form-select">
      <option value="1" @selected((int)$quiz->with_login===1)>نعم</option>
      <option value="0" @selected((int)$quiz->with_login===0)>لا</option>
    </select>
  </div>
  <div class="col-md-4">
    <label class="form-label fw-semibold">عرض الإجابات</label>
    <select name="view_answer" class="form-select">
      <option value="1" @selected((int)$quiz->view_answer===1)>نعم</option>
      <option value="0" @selected((int)$quiz->view_answer===0)>لا</option>
    </select>
  </div>
</div>

<div class="mb-4">
  <label class="form-label fw-semibold">السعر</label>
  <input name="quiz_price" type="number" step="0.01"
         value="{{ old('quiz_price',$quiz->quiz_price) }}"
         class="form-control" style="max-width:180px;">
</div>

<div class="d-flex gap-2 flex-wrap">
  <button type="submit" class="btn btn-primary px-4">تحديث</button>
  <a href="{{ route('quiz.qcl', $quiz->quid) }}" class="btn btn-outline-info">
    <i class="bi bi-sliders me-1"></i>ضبط QCL
  </a>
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
</script>
@endpush
@endsection
