@extends('layouts.admin')
@section('title','إضافة سؤال')
@section('page-title','إضافة سؤال جديد')
@section('content')
@include('partials.flash')

<div class="card" style="max-width:750px;"><div class="card-body p-4">
<form method="POST" action="{{ route('qbank.store') }}">
@csrf

<div class="row g-3 mb-3">
  <div class="col-md-6">
    <label class="form-label fw-semibold">المواد *</label>
    <select name="cid" class="form-select @error('cid') is-invalid @enderror" required>
      @foreach($categories as $c)
        <option value="{{ $c->cid }}" @selected(old('cid')==$c->cid)>{{ $c->category_name ?? 'CID '.$c->cid }}</option>
      @endforeach
    </select>
    @error('cid')<div class="invalid-feedback">{{ $message }}</div>@enderror
  </div>
  <div class="col-md-6">
    <label class="form-label fw-semibold">المستوى *</label>
    <select name="lid" class="form-select @error('lid') is-invalid @enderror" required>
      @foreach($levels as $l)
        <option value="{{ $l->lid }}" @selected(old('lid')==$l->lid)>{{ $l->level_name ?? 'LID '.$l->lid }}</option>
      @endforeach
    </select>
    @error('lid')<div class="invalid-feedback">{{ $message }}</div>@enderror
  </div>
</div>

<div class="mb-3">
  <label class="form-label fw-semibold">نص السؤال *</label>
  <textarea name="question" class="form-control @error('question') is-invalid @enderror" rows="4" required>{{ old('question') }}</textarea>
  @error('question')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>

<div class="mb-3">
  <label class="form-label fw-semibold">الوصف (اختياري)</label>
  <textarea name="description" class="form-control" rows="2">{{ old('description') }}</textarea>
</div>

<div class="mb-3">
  <label class="form-label fw-semibold">الخيارات * <small class="text-muted">(اختر الإجابة الصحيحة بالضغط على زر الاختيار)</small></label>
  <div id="optionsContainer" class="d-flex flex-column gap-2">
    @for($i=0;$i<4;$i++)
    <div class="input-group option-row">
      <div class="input-group-text">
        <input type="radio" name="correct" value="{{ $i }}" {{ $i==0?'checked':'' }} class="form-check-input mt-0" title="الإجابة الصحيحة">
      </div>
      <input type="text" name="options[]" value="{{ old('options.'.$i) }}" class="form-control" placeholder="الخيار {{ $i+1 }}" required>
      @if($i>=2)
      <button type="button" class="btn btn-outline-danger" onclick="removeOption(this)"><i class="bi bi-x"></i></button>
      @endif
    </div>
    @endfor
  </div>
  <button type="button" class="btn btn-outline-secondary btn-sm mt-2" onclick="addOption()"><i class="bi bi-plus me-1"></i> إضافة خيار</button>
</div>

<div class="d-flex gap-2">
  <button type="submit" class="btn btn-primary px-4">حفظ السؤال</button>
  <a href="{{ route('qbank.index') }}" class="btn btn-outline-secondary">رجوع</a>
</div>

</form>
</div></div>

@push('scripts')
<script>
let optCount = 4;
function addOption(){
  optCount++;
  const container = document.getElementById('optionsContainer');
  const div = document.createElement('div');
  div.className = 'input-group option-row';
  div.innerHTML = `<div class="input-group-text"><input type="radio" name="correct" value="${optCount-1}" class="form-check-input mt-0"></div><input type="text" name="options[]" class="form-control" placeholder="الخيار ${optCount}" required><button type="button" class="btn btn-outline-danger" onclick="removeOption(this)"><i class="bi bi-x"></i></button>`;
  container.appendChild(div);
}
function removeOption(btn){
  btn.closest('.option-row').remove();
}
</script>
@endpush

@endsection
