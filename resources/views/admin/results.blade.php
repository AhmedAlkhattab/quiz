@extends('layouts.admin')
@section('title','النتائج')
@section('page-title','جميع النتائج')
@section('content')

<div class="card mb-3"><div class="card-body py-2">
  <form method="GET" action="{{ route('admin.results') }}" class="d-flex gap-2 align-items-center">
    <input name="q" value="{{ $q }}" class="form-control form-control-sm" placeholder="بحث باسم الاختبار أو المستخدم..." style="max-width:300px;">
    <button class="btn btn-sm btn-primary"><i class="bi bi-search"></i></button>
    @if($q)<a href="{{ route('admin.results') }}" class="btn btn-sm btn-outline-secondary">مسح</a>@endif
  </form>
</div></div>

<div class="card"><div class="card-body">
  @if($results->isEmpty())
    <div class="text-center text-muted py-5"><i class="bi bi-bar-chart fs-1 d-block mb-2"></i> لا توجد نتائج</div>
  @else
  <div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
      <thead><tr><th>#</th><th>الاختبار</th><th>المستخدم</th><th>الحالة</th><th>الدرجة</th><th>النسبة</th><th>التاريخ</th><th></th></tr></thead>
      <tbody>
        @foreach($results as $r)
        <tr>
          <td class="text-muted" style="font-size:12px;">{{ $r->rid }}</td>
          <td class="fw-semibold" style="font-size:13px;">{{ $r->quiz_name ?? 'اختبار #'.$r->quid }}</td>
          <td style="font-size:13px;">
            {{ $r->email ?? 'UID '.$r->uid }}<br>
            <small class="text-muted">{{ trim(($r->first_name??'').' '.($r->last_name??'')) }}</small>
          </td>
          <td>
            @if($r->result_status === 'Completed')
              <span class="badge bg-success">مكتمل</span>
            @elseif($r->result_status === 'Open')
              <span class="badge bg-warning text-dark">مفتوح</span>
            @else
              <span class="badge bg-secondary">{{ $r->result_status }}</span>
            @endif
          </td>
          <td>{{ $r->score_obtained }}</td>
          <td>
            <span class="{{ $r->percentage_obtained >= 50 ? 'text-success' : 'text-danger' }} fw-semibold">
              {{ $r->percentage_obtained }}%
            </span>
          </td>
          <td style="font-size:12px;">{{ $r->start_time ? date('Y/m/d H:i',(int)$r->start_time) : '' }}</td>
          <td>
            <a href="{{ route('take.review',$r->rid) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-eye"></i></a>
          </td>
        </tr>
        @endforeach
      </tbody>
    </table>
  </div>
  <div class="mt-3">{{ $results->links() }}</div>
  @endif
</div></div>

@endsection
