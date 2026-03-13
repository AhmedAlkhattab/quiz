@extends('layouts.admin')
@section('title','الشعب')
@section('page-title','إدارة الشعب')
@section('content')
@include('partials.flash')

<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
  <h5 class="fw-bold mb-0">الشعب</h5>
  <a href="{{ route('groups.create') }}" class="btn btn-primary btn-sm">
    <i class="bi bi-plus-circle me-1"></i> إضافة شعبة
  </a>
</div>

@if($groups->isEmpty())
  <div class="text-center text-muted py-5">
    <i class="bi bi-collection" style="font-size:48px;opacity:.25;display:block;margin-bottom:12px;"></i>
    <p class="fw-semibold">لا توجد شعب</p>
    <a href="{{ route('groups.create') }}" class="btn btn-primary btn-sm mt-2">إضافة شعبة</a>
  </div>
@else
<div class="row g-3">
  @foreach($groups as $g)
  <div class="col-md-6 col-xl-4">
    <div class="card h-100">
      <div class="card-body p-4">
        <div class="d-flex align-items-start justify-content-between mb-3">
          <div class="d-flex align-items-center gap-2">
            <div style="width:40px;height:40px;border-radius:10px;background:rgba(79,70,229,.1);
                        display:flex;align-items:center;justify-content:center;color:#4f46e5;font-size:18px;">
              <i class="bi bi-collection"></i>
            </div>
            <div>
              <div class="fw-bold" style="font-size:15px;">{{ $g->group_name }}</div>
              <div class="text-muted" style="font-size:12px;">#{{ $g->gid }}</div>
            </div>
          </div>
        </div>

        <div class="d-flex gap-3 mb-3" style="font-size:13px;color:#475569;">
          <span><i class="bi bi-people me-1"></i>{{ $traineeCounts[$g->gid] ?? 0 }} طالب</span>
          <span><i class="bi bi-book me-1"></i>{{ $g->subjects_count ?? 0 }} مادة</span>
        </div>

        @if($g->description)
          <div class="text-muted mb-3" style="font-size:12.5px;">
            {{ \Illuminate\Support\Str::limit($g->description, 70) }}
          </div>
        @endif

        <div class="d-flex gap-2 mt-auto">
          <a href="{{ route('groups.edit', $g->gid) }}" class="btn btn-sm btn-outline-secondary flex-fill">
            <i class="bi bi-pencil me-1"></i>تعديل
          </a>
          <form method="POST" action="{{ route('groups.destroy', $g->gid) }}"
                onsubmit="return confirm('حذف الشعبة؟')">
            @csrf
            <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
          </form>
        </div>
      </div>
    </div>
  </div>
  @endforeach
</div>
@endif
@endsection
