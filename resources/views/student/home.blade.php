@extends('layouts.student')
@section('title','اختباراتي')
@section('content')

{{-- شعب الطالب --}}
@if($myGroups->isNotEmpty())
<div class="mb-3 d-flex flex-wrap align-items-center gap-2">
  <span class="text-muted" style="font-size:13px;"><i class="bi bi-people me-1"></i>شعبك:</span>
  @foreach($myGroups as $g)
    <span class="badge"
          style="background:rgba(79,70,229,.1);color:#4f46e5;font-size:12px;padding:4px 11px;border-radius:20px;">
      {{ $g->group_name }}
    </span>
  @endforeach
</div>
@endif

<div class="d-flex align-items-center justify-content-between mb-4">
  <div>
    <h5 class="fw-bold mb-0">اختباراتي</h5>
    <div class="text-muted" style="font-size:13px;">{{ $quiz->count() }} اختبار متاح</div>
  </div>
</div>

@if($quiz->isEmpty())
  <div class="text-center text-muted py-5">
    <i class="bi bi-journal-x" style="font-size:52px;opacity:.25;display:block;margin-bottom:14px;"></i>
    <p class="fw-semibold mb-1">لا توجد اختبارات متاحة حالياً</p>
    <p style="font-size:13px;color:#94a3b8;">ستظهر هنا الاختبارات المرتبطة بشعبتك</p>
  </div>
@else
<div class="row g-3">
  @foreach($quiz as $q)
  <div class="col-md-6 col-xl-4">
    <div class="card h-100">
      <div class="card-body d-flex flex-column p-4">

        {{-- اسم المادة — فوق كل اختبار --}}
        @if($q->subject)
        <div class="mb-2">
          <span class="badge"
                style="background:rgba(79,70,229,.1);color:#4f46e5;font-size:11.5px;font-weight:600;padding:4px 10px;border-radius:6px;">
            <i class="bi bi-book me-1"></i>{{ $q->subject->category_name }}
          </span>
        </div>
        @endif

        {{-- أيقونة + اسم الاختبار --}}
        <div class="d-flex align-items-start gap-3 mb-3">
          <div style="width:44px;height:44px;border-radius:11px;background:rgba(79,70,229,.1);
                      display:flex;align-items:center;justify-content:center;
                      font-size:20px;color:#4f46e5;flex-shrink:0;">
            <i class="bi bi-journal-check"></i>
          </div>
          <div style="min-width:0;">
            <h6 class="fw-bold mb-1" style="line-height:1.3;">{{ $q->quiz_name }}</h6>
            @if($q->description)
              <div class="text-muted" style="font-size:12px;line-height:1.4;">
                {{ \Illuminate\Support\Str::limit(strip_tags($q->description), 65) }}
              </div>
            @endif
          </div>
        </div>

        {{-- تفاصيل --}}
        <div class="row g-2 mb-3" style="font-size:12.5px;">
          <div class="col-6">
            <div class="text-muted"><i class="bi bi-clock me-1 text-primary"></i>{{ $q->duration }} دقيقة</div>
          </div>
          <div class="col-6">
            <div class="text-muted"><i class="bi bi-question-circle me-1 text-primary"></i>{{ $q->noq }} سؤال</div>
          </div>
          <div class="col-6">
            <div class="text-muted"><i class="bi bi-trophy me-1 text-warning"></i>نجاح {{ $q->pass_percentage }}%</div>
          </div>
          <div class="col-6">
            <div class="text-muted"><i class="bi bi-arrow-repeat me-1"></i>{{ $q->maximum_attempts }} محاولة</div>
          </div>
        </div>

        <div class="mt-auto">
          <a href="{{ route('take.start', $q->quid) }}" class="btn btn-primary w-100">
            <i class="bi bi-play-circle me-1"></i> بدء الاختبار
          </a>
        </div>

      </div>
    </div>
  </div>
  @endforeach
</div>
@endif

@endsection
