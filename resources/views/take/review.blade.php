@extends('layouts.student')
@section('title','مراجعة الإجابات')
@section('content')

<div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-2">
  <div>
    <h5 class="fw-bold mb-1">مراجعة الإجابات</h5>
    <span style="font-size:12px;color:#94a3b8;">نتيجة #{{ $result->rid }}</span>
  </div>
  <a href="{{ route('student.home') }}" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-right me-1"></i> رجوع</a>
</div>

@php
  $correctCount = $rows->filter(fn($r) => ((float)$r->score_u) > 0)->count();
  $total = $rows->count();
@endphp

<div class="row g-3 mb-4">
  <div class="col-4">
    <div class="card p-3 text-center">
      <div style="font-size:20px;font-weight:700;">{{ $total }}</div>
      <div style="font-size:11px;color:#64748b;">إجمالي الأسئلة</div>
    </div>
  </div>
  <div class="col-4">
    <div class="card p-3 text-center">
      <div style="font-size:20px;font-weight:700;color:#16a34a;">{{ $correctCount }}</div>
      <div style="font-size:11px;color:#64748b;">صحيحة</div>
    </div>
  </div>
  <div class="col-4">
    <div class="card p-3 text-center">
      <div style="font-size:20px;font-weight:700;color:#ef4444;">{{ $total - $correctCount }}</div>
      <div style="font-size:11px;color:#64748b;">خاطئة</div>
    </div>
  </div>
</div>

<div class="d-flex flex-column gap-3">
  @foreach($rows as $r)
  @php $isCorrect = ((float)$r->score_u) > 0; @endphp
  <div class="card" style="border-right:4px solid {{ $isCorrect?'#16a34a':'#ef4444' }};">
    <div class="card-body">
      <div class="d-flex align-items-start gap-3">
        <div style="width:32px;height:32px;border-radius:8px;background:{{ $isCorrect?'rgba(22,163,74,.1)':'rgba(239,68,68,.1)' }};display:flex;align-items:center;justify-content:center;flex-shrink:0;font-size:15px;">
          {{ $isCorrect ? '✓' : '✗' }}
        </div>
        <div style="flex:1;">
          <div class="fw-semibold mb-2" style="font-size:14px;">{{ strip_tags($r->question) }}</div>
          <div class="d-flex flex-column gap-1" style="font-size:13px;">
            <div>
              <span class="text-muted">إجابتك: </span>
              <span class="{{ $isCorrect?'text-success':'text-danger' }} fw-semibold">{{ strip_tags($r->user_answer) ?: '(لم تُجب)' }}</span>
            </div>
            @if(!$isCorrect)
            <div>
              <span class="text-muted">الإجابة الصحيحة: </span>
              <span class="text-success fw-semibold">{{ strip_tags($r->correct_answer) }}</span>
            </div>
            @endif
          </div>
        </div>
      </div>
    </div>
  </div>
  @endforeach
</div>

@endsection
