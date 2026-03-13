@extends('layouts.student')
@section('title','سؤال #{{ $n }}')
@section('content')

@if(isset($remaining) && $remaining > 0)
<div class="mb-4">
  <div class="d-flex justify-content-between align-items-center mb-2">
    <span style="font-size:13px;color:#64748b;">الوقت المتبقي</span>
    <span id="timerBadge" class="badge bg-primary" style="font-size:14px;padding:6px 14px;">
      <i class="bi bi-clock me-1"></i><span id="timer">--:--</span>
    </span>
  </div>
  <div class="progress" style="height:6px;border-radius:10px;">
    <div id="timerBar" class="progress-bar bg-primary" style="width:100%;transition:width 1s linear;"></div>
  </div>
</div>
@endif

<div class="d-flex align-items-center gap-2 mb-4">
  <div style="width:38px;height:38px;border-radius:10px;background:rgba(79,70,229,.1);display:flex;align-items:center;justify-content:center;font-weight:700;color:#4f46e5;flex-shrink:0;">
    {{ $n }}
  </div>
  <div style="font-size:13px;color:#64748b;">السؤال رقم {{ $n }}</div>
</div>

<div class="mb-4" style="font-size:17px;font-weight:600;line-height:1.7;color:#1e293b;">
  {{ strip_tags($question->question) }}
</div>

<form method="POST" action="{{ route('take.submit',['quid'=>$quid,'n'=>$n]) }}" id="answerForm">
@csrf
<div class="d-flex flex-column gap-3 mb-4">
  @foreach($options as $op)
  @php $oid = $op->oid; $isSelected = (int)$selectedOid === (int)$oid; @endphp
  <label class="option-card" style="display:flex;align-items:center;gap:14px;padding:14px 18px;border:2px solid {{ $isSelected?'#4f46e5':'#e2e8f0' }};border-radius:12px;cursor:pointer;background:{{ $isSelected?'rgba(79,70,229,.05)':'#fff' }};transition:all .18s;">
    <input type="radio" name="oid" value="{{ $oid }}" {{ $isSelected?'checked':'' }}
           style="accent-color:#4f46e5;width:18px;height:18px;flex-shrink:0;"
           onchange="highlightOption(this)">
    <span style="font-size:15px;">{{ strip_tags($op->q_option ?? $op->q_option1) }}</span>
  </label>
  @endforeach
</div>

<div class="d-flex justify-content-between align-items-center">
  <button type="submit" class="btn btn-primary px-5" style="border-radius:10px;">
    التالي <i class="bi bi-arrow-left ms-1"></i>
  </button>
  <span style="font-size:12px;color:#94a3b8;">اختر إجابة ثم اضغط التالي</span>
</div>
</form>

@endsection

@push('scripts')
<script>
@if(isset($remaining) && $remaining > 0)
(function(){
  let remaining = @json($remaining ?? 0);
  const total = remaining;
  function fmt(sec){ sec=Math.max(0,sec); return String(Math.floor(sec/60)).padStart(2,'0')+':'+String(sec%60).padStart(2,'0'); }
  const el = document.getElementById('timer');
  const bar = document.getElementById('timerBar');
  const badge = document.getElementById('timerBadge');
  el.textContent = fmt(remaining);
  const t = setInterval(function(){
    remaining--;
    el.textContent = fmt(remaining);
    if(bar) bar.style.width = Math.max(0,(remaining/total*100))+'%';
    if(remaining <= 30 && badge){ badge.className='badge bg-danger'; if(bar) bar.className='progress-bar bg-danger'; }
    if(remaining <= 0){ clearInterval(t); window.location.href="{{ route('take.finish',['quid'=>$quid]) }}"; }
  }, 1000);
})();
@endif
function highlightOption(radio){
  document.querySelectorAll('.option-card').forEach(c=>{ c.style.borderColor='#e2e8f0'; c.style.background='#fff'; });
  const card = radio.closest('.option-card');
  card.style.borderColor='#4f46e5';
  card.style.background='rgba(79,70,229,.05)';
}
</script>
@endpush
