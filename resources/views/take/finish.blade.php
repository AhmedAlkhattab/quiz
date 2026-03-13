@extends('layouts.student')
@section('title','نتيجة الاختبار')
@section('content')

<div class="text-center py-4">
  @php $passed = $percent >= 50; @endphp
  <div style="width:90px;height:90px;border-radius:50%;background:{{ $passed?'rgba(22,163,74,.1)':'rgba(239,68,68,.1)' }};display:flex;align-items:center;justify-content:center;margin:0 auto 20px;font-size:40px;">
    {{ $passed ? '🎉' : '😔' }}
  </div>
  <h4 class="fw-bold mb-1">{{ $passed ? 'أحسنت! اجتزت الاختبار' : 'لم تجتز الاختبار هذه المرة' }}</h4>
  <p class="text-muted mb-4" style="font-size:14px;">رقم النتيجة: #{{ $rid }}</p>

  <div style="display:inline-flex;align-items:center;justify-content:center;width:120px;height:120px;border-radius:50%;border:6px solid {{ $passed?'#16a34a':'#ef4444' }};margin-bottom:28px;">
    <div>
      <div style="font-size:28px;font-weight:800;color:{{ $passed?'#16a34a':'#ef4444' }};">{{ $percent }}%</div>
      <div style="font-size:11px;color:#94a3b8;">النسبة</div>
    </div>
  </div>

  <div class="row g-3 justify-content-center mb-4" style="max-width:400px;margin:0 auto 24px;">
    <div class="col-6">
      <div class="card p-3 text-center">
        <div style="font-size:22px;font-weight:700;color:#16a34a;">{{ $correct }}</div>
        <div style="font-size:12px;color:#64748b;">إجابات صحيحة</div>
      </div>
    </div>
    <div class="col-6">
      <div class="card p-3 text-center">
        <div style="font-size:22px;font-weight:700;color:#ef4444;">{{ $total - $correct }}</div>
        <div style="font-size:12px;color:#64748b;">إجابات خاطئة</div>
      </div>
    </div>
  </div>

  <div class="d-flex justify-content-center gap-3 flex-wrap">
    <a href="{{ route('take.review',$rid) }}" class="btn btn-outline-primary px-4"><i class="bi bi-eye me-1"></i> مراجعة الإجابات</a>
    <a href="{{ route('student.home') }}" class="btn btn-primary px-4"><i class="bi bi-house me-1"></i> الرئيسية</a>
  </div>
</div>

@endsection
