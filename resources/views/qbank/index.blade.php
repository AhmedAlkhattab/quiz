@extends('layouts.admin')
@section('title','بنك الأسئلة')
@section('page-title','بنك الأسئلة')
@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
  <h5 class="fw-bold mb-0">بنك الأسئلة</h5>
  <a href="{{ route('qbank.create') }}" class="btn btn-primary btn-sm"><i class="bi bi-plus-circle me-1"></i> إضافة سؤال</a>
</div>

<div class="card mb-3"><div class="card-body py-2">
  <form method="GET" action="{{ route('qbank.index') }}" class="d-flex flex-wrap gap-2 align-items-center">
    <input name="q" value="{{ $q }}" class="form-control form-control-sm" placeholder="بحث..." style="max-width:220px;">
    <select name="cid" class="form-select form-select-sm" style="max-width:160px;">
      <option value="0" @selected($cid==0)>كل المواد</option>
      @foreach($categories as $c)
        <option value="{{ $c->cid }}" @selected($cid==$c->cid)>{{ $c->category_name ?? 'CID '.$c->cid }}</option>
      @endforeach
    </select>
    <select name="lid" class="form-select form-select-sm" style="max-width:160px;">
      <option value="0" @selected($lid==0)>كل المستويات</option>
      @foreach($levels as $l)
        <option value="{{ $l->lid }}" @selected($lid==$l->lid)>{{ $l->level_name ?? 'LID '.$l->lid }}</option>
      @endforeach
    </select>
    <button class="btn btn-sm btn-primary"><i class="bi bi-search"></i> بحث</button>
    @if($q || $cid || $lid)<a href="{{ route('qbank.index') }}" class="btn btn-sm btn-outline-secondary">مسح</a>@endif
  </form>
</div></div>

<div class="card"><div class="card-body">
  @if($questions->isEmpty())
    <div class="text-center text-muted py-5"><i class="bi bi-question-circle fs-1 d-block mb-2"></i> لا توجد أسئلة</div>
  @else
   
   @php
    $catMap = $categories->keyBy('cid');
    $levelMap = $levels->keyBy('lid');
@endphp
  <div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
      <thead><tr><th>#</th><th>السؤال</th><th>المادة</th><th>المستوى</th><th>النوع</th><th></th></tr></thead>
      <tbody>
        @foreach($questions as $qq)
        <tr>
          <td class="text-muted" style="font-size:12px;">{{ $qq->qid }}</td>
          <td>{{ \Illuminate\Support\Str::limit(strip_tags($qq->question),100) }}</td>
          <td><span class="badge bg-secondary">{{ $catMap[$qq->cid]->category_name ?? '—' }}</span></td>
          <td><span class="badge bg-info text-dark"> {{ $levelMap[$qq->lid]->level_name ?? '—' }}</span></td>
          <td style="font-size:12px;">{{ $qq->question_type }}</td>
          <td>
            <form method="POST" action="{{ route('qbank.destroy',$qq->qid) }}" onsubmit="return confirm('حذف السؤال؟')">
              @csrf
              <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
            </form>
          </td>
        </tr>
        @endforeach
      </tbody>
    </table>
  </div>
  <div class="mt-3">{{ $questions->links() }}</div>
  @endif
</div></div>

@endsection
oreach
</table>

{{ $questions->links() }}
oreach
</table>

{{ $questions->links() }}
oreach
</table>

{{ $questions->links() }}
