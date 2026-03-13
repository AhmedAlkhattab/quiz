@extends('layouts.admin')
@section('title','تفاصيل الشعبة')
@section('page-title','تفاصيل الشعبة')
@section('content')

{{-- Header --}}
<div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-2">
  <div>
    <h5 class="fw-bold mb-1">{{ $group->group_name }}</h5>
    <span class="text-muted" style="font-size:13px;">#{{ $group->gid }}
      @if($group->description)
        — {{ \Illuminate\Support\Str::limit(strip_tags($group->description), 60) }}
      @endif
    </span>
  </div>
  <div class="d-flex gap-2">
    <a href="{{ route('groups.edit', $group->gid) }}" class="btn btn-sm btn-outline-secondary">
      <i class="bi bi-pencil me-1"></i>تعديل
    </a>
    <a href="{{ route('groups.index') }}" class="btn btn-sm btn-outline-secondary">
      <i class="bi bi-arrow-right me-1"></i>رجوع
    </a>
  </div>
</div>

{{-- Stats Cards --}}
<div class="row g-3 mb-4">
  <div class="col-sm-4">
    <div class="card p-3 text-center">
      <div class="fw-bold" style="font-size:28px;color:#4f46e5;">{{ $trainees->count() }}</div>
      <div class="text-muted" style="font-size:12px;"><i class="bi bi-person me-1"></i>طالب مسجّل</div>
    </div>
  </div>
  <div class="col-sm-4">
    <div class="card p-3 text-center">
      <div class="fw-bold" style="font-size:28px;color:#16a34a;">{{ $quizzes->count() }}</div>
      <div class="text-muted" style="font-size:12px;"><i class="bi bi-journal-check me-1"></i>اختبار مرتبط</div>
    </div>
  </div>
  <div class="col-sm-4">
    <div class="card p-3 text-center">
      @php $active = $quizzes->filter(fn($q) => $q->start_date <= $now && $q->end_date >= $now)->count(); @endphp
      <div class="fw-bold" style="font-size:28px;color:#f59e0b;">{{ $active }}</div>
      <div class="text-muted" style="font-size:12px;"><i class="bi bi-lightning me-1"></i>اختبار نشط</div>
    </div>
  </div>
</div>

<div class="row g-4">

  {{-- Trainees --}}
  <div class="col-lg-6">
    <div class="card h-100">
      <div class="card-body">
        <div class="d-flex align-items-center justify-content-between mb-3">
          <h6 class="fw-bold mb-0"><i class="bi bi-people text-primary me-2"></i>الطلاب</h6>
          <a href="{{ route('users.create', ['type'=>'trainee']) }}" class="btn btn-sm btn-outline-primary">
            <i class="bi bi-plus"></i> إضافة طالب
          </a>
        </div>

        @if($trainees->isEmpty())
          <div class="text-center text-muted py-4">
            <i class="bi bi-person-x fs-2 d-block mb-2"></i>لا يوجد طلاب في هذه الشعبة
          </div>
        @else
        <div class="table-responsive">
          <table class="table table-hover align-middle mb-0" style="font-size:13px;">
            <thead>
              <tr><th>الاسم</th><th>البريد</th><th>الرقم التدريبي</th><th></th></tr>
            </thead>
            <tbody>
              @foreach($trainees as $t)
              <tr>
                <td class="fw-semibold">{{ trim(($t->first_name??'').' '.($t->last_name??'')) }}</td>
                <td class="text-muted">{{ $t->email }}</td>
                <td><span class="badge bg-secondary">{{ $t->training_no }}</span></td>
                <td>
                  <a href="{{ route('users.edit', $t->id) }}?type=trainee" class="btn btn-xs btn-outline-secondary" style="padding:2px 8px;font-size:11px;">
                    <i class="bi bi-pencil"></i>
                  </a>
                </td>
              </tr>
              @endforeach
            </tbody>
          </table>
        </div>
        @endif
      </div>
    </div>
  </div>

  {{-- Quizzes --}}
  <div class="col-lg-6">
    <div class="card h-100">
      <div class="card-body">
        <div class="d-flex align-items-center justify-content-between mb-3">
          <h6 class="fw-bold mb-0"><i class="bi bi-journal-check text-success me-2"></i>الاختبارات</h6>
          <a href="{{ route('quiz.create') }}" class="btn btn-sm btn-outline-success">
            <i class="bi bi-plus"></i> إضافة اختبار
          </a>
        </div>

        @if($quizzes->isEmpty())
          <div class="text-center text-muted py-4">
            <i class="bi bi-journal-x fs-2 d-block mb-2"></i>لا توجد اختبارات مرتبطة بهذه الشعبة
          </div>
        @else
        <div class="d-flex flex-column gap-2">
          @foreach($quizzes as $q)
          @php
            $isActive = $q->start_date <= $now && $q->end_date >= $now;
            $isExpired = $q->end_date < $now;
          @endphp
          <div class="d-flex align-items-center gap-3 p-2" style="background:#f8fafc;border-radius:10px;">
            <div style="width:36px;height:36px;border-radius:8px;background:{{ $isActive?'rgba(22,163,74,.1)':($isExpired?'rgba(239,68,68,.1)':'rgba(245,158,11,.1)') }};display:flex;align-items:center;justify-content:center;flex-shrink:0;">
              <i class="bi bi-journal-check" style="color:{{ $isActive?'#16a34a':($isExpired?'#ef4444':'#f59e0b') }};"></i>
            </div>
            <div style="flex:1;min-width:0;">
              <div class="fw-semibold" style="font-size:13px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">
                {{ $q->quiz_name }}
              </div>
              <div class="text-muted" style="font-size:11px;">
                {{ $q->noq }} سؤال · {{ $q->duration }} د
                @if($isActive) <span class="badge bg-success ms-1" style="font-size:10px;">نشط</span>
                @elseif($isExpired) <span class="badge bg-danger ms-1" style="font-size:10px;">منتهي</span>
                @else <span class="badge bg-warning text-dark ms-1" style="font-size:10px;">قادم</span>
                @endif
              </div>
            </div>
            <a href="{{ route('quiz.edit', $q->quid) }}" class="btn btn-xs btn-outline-secondary" style="padding:2px 8px;font-size:11px;">
              <i class="bi bi-pencil"></i>
            </a>
          </div>
          @endforeach
        </div>
        @endif
      </div>
    </div>
  </div>

</div>

@endsection
