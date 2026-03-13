@extends('layouts.admin')
@section('title','المواد')
@section('page-title','إدارة المواد')
@section('content')
@include('partials.flash')

<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
  <div>
    <h5 class="fw-bold mb-1">المواد</h5>
    <div class="text-muted" style="font-size:13px;">كل مادة ممكن تكون في أكثر من شعبة</div>
  </div>
  <a href="{{ route('subjects.create') }}" class="btn btn-primary btn-sm">
    <i class="bi bi-plus-circle me-1"></i> إضافة مادة
  </a>
</div>

<div class="card mb-4">
  <div class="card-body p-3">
    <form method="GET" action="{{ route('subjects.index') }}" class="d-flex gap-2 flex-wrap align-items-end">
      <div>
        <label class="form-label fw-semibold mb-1" style="font-size:12px;">فلتر بالشعبة</label>
        <select name="gid" class="form-select form-select-sm" style="min-width:170px;" onchange="this.form.submit()">
          <option value="0">كل الشعب</option>
          @foreach($groups as $g)
            <option value="{{ $g->gid }}" @selected($gidFilter==$g->gid)>{{ $g->group_name }}</option>
          @endforeach
        </select>
      </div>
      <div>
        <label class="form-label fw-semibold mb-1" style="font-size:12px;">بحث</label>
        <input name="q" value="{{ $q }}" class="form-control form-control-sm"
               placeholder="اسم المادة..." style="min-width:200px;">
      </div>
      <button class="btn btn-sm btn-outline-primary">بحث</button>
      @if($gidFilter||$q)
        <a href="{{ route('subjects.index') }}" class="btn btn-sm btn-outline-secondary">مسح</a>
      @endif
    </form>
  </div>
</div>

@if($subjects->isEmpty())
  <div class="text-center text-muted py-5">
    <i class="bi bi-book" style="font-size:48px;opacity:.25;display:block;margin-bottom:12px;"></i>
    <p class="fw-semibold">لا توجد مواد</p>
    <a href="{{ route('subjects.create') }}" class="btn btn-primary btn-sm mt-2">إضافة مادة</a>
  </div>
@else
<div class="card">
  <div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
      <thead>
        <tr>
          <th>#</th>
          <th>اسم المادة</th>
          <th>الشعب</th>
          <th>الاختبارات</th>
          <th></th>
        </tr>
      </thead>
      <tbody>
        @foreach($subjects as $s)
        <tr>
          <td class="text-muted" style="font-size:12px;">{{ $s->cid }}</td>
          <td class="fw-semibold">{{ $s->category_name }}</td>
          <td>
            @forelse($s->groups as $g)
              <span class="badge me-1"
                    style="background:rgba(79,70,229,.1);color:#4f46e5;font-weight:500;">
                {{ $g->group_name }}
              </span>
            @empty
              <span class="text-muted" style="font-size:12px;">—</span>
            @endforelse
          </td>
          <td>
            <span class="badge bg-light text-dark border">
              {{ $quizCounts[$s->cid] ?? 0 }} اختبار
            </span>
          </td>
          <td class="text-end">
            <div class="d-flex gap-1 justify-content-end">
              <a href="{{ route('subjects.edit', $s->cid) }}" class="btn btn-sm btn-outline-secondary">
                <i class="bi bi-pencil"></i>
              </a>
              <form method="POST" action="{{ route('subjects.destroy', $s->cid) }}"
                    onsubmit="return confirm('حذف هذه المادة؟')">
                @csrf
                <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
              </form>
            </div>
          </td>
        </tr>
        @endforeach
      </tbody>
    </table>
  </div>
</div>
@endif
@endsection
