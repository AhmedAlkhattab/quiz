@extends('layouts.admin')
@section('title','الاختبارات')
@section('page-title','الاختبارات')
@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
  <h5 class="fw-bold mb-0">الاختبارات</h5>
  <a href="{{ route('quiz.create') }}" class="btn btn-primary btn-sm"><i class="bi bi-plus-circle me-1"></i> إضافة</a>
</div>

<div class="card mb-3"><div class="card-body py-2">
  <form method="GET" action="{{ route('quiz.index') }}" class="d-flex gap-2 align-items-center">
    <input name="q" value="{{ $q }}" class="form-control form-control-sm" placeholder="ابحث..." style="max-width:280px;">
    <button class="btn btn-sm btn-primary"><i class="bi bi-search"></i></button>
    @if($q)<a href="{{ route('quiz.index') }}" class="btn btn-sm btn-outline-secondary">مسح</a>@endif
  </form>
</div></div>

<div class="card"><div class="card-body">
  @if($quiz->isEmpty())
    <div class="text-center text-muted py-5"><i class="bi bi-journal-x fs-1 d-block mb-2"></i> لا توجد اختبارات</div>
  @else
  <div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
      <thead><tr><th>#</th><th>الاسم</th><th>البداية</th><th>النهاية</th><th>أسئلة</th><th>مدة</th><th></th></tr></thead>
      <tbody>
        @foreach($quiz as $qq)
        <tr>
          <td class="text-muted" style="font-size:12px;">{{ $qq->quid }}</td>
          <td class="fw-semibold">{{ \Illuminate\Support\Str::limit($qq->quiz_name,60) }}</td>
          <td style="font-size:12.5px;">{{ $qq->start_date ? date('Y/m/d',(int)$qq->start_date) : '' }}</td>
          <td style="font-size:12.5px;">{{ $qq->end_date ? date('Y/m/d',(int)$qq->end_date) : '' }}</td>
          <td>{{ $qq->noq }}</td>
          <td>{{ $qq->duration }} د</td>
          <td>
            <div class="d-flex gap-1">
              <a href="{{ route('quiz.edit',$qq->quid) }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-pencil"></i></a>
              <a href="{{ route('quiz.qcl',$qq->quid) }}" class="btn btn-sm btn-outline-info"><i class="bi bi-link-45deg"></i></a>
              <form method="POST" action="{{ route('quiz.destroy',$qq->quid) }}" style="display:inline" onsubmit="return confirm('حذف؟')">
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
  <div class="mt-3">{{ $quiz->links() }}</div>
  @endif
</div></div>

@endsection
