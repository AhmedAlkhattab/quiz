@extends('layouts.student')
@section('title','نتائجي')
@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
  <h5 class="fw-bold mb-0">نتائجي</h5>
  <a href="{{ route('student.home') }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-arrow-right me-1"></i> رجوع</a>
</div>

@if($results->isEmpty())
  <div class="text-center text-muted py-5">
    <i class="bi bi-bar-chart fs-1 d-block mb-2"></i>
    <p>لا توجد نتائج بعد</p>
  </div>
@else
<div class="card"><div class="card-body">
  <div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
      <thead><tr><th>#</th><th>الاختبار</th><th>الحالة</th><th>الدرجة</th><th>النسبة</th><th>التاريخ</th><th></th></tr></thead>
      <tbody>
        @foreach($results as $r)
        <tr>
          <td class="text-muted" style="font-size:12px;">{{ $r->rid }}</td>
          <td class="fw-semibold">{{ $r->quiz_name ?? 'اختبار #'.$r->quid }}</td>
          <td>
            @if($r->result_status==='Completed')
              <span class="badge bg-success">مكتمل</span>
            @else
              <span class="badge bg-warning text-dark">{{ $r->result_status }}</span>
            @endif
          </td>
          <td>{{ $r->score_obtained }}</td>
          <td>
            <span class="{{ $r->percentage_obtained >= 50 ? 'text-success' : 'text-danger' }} fw-semibold">
              {{ $r->percentage_obtained }}%
            </span>
          </td>
          <td style="font-size:12px;">{{ $r->start_time ? date('Y/m/d H:i',(int)$r->start_time) : '' }}</td>
          <td><a href="{{ route('take.review',$r->rid) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-eye"></i></a></td>
        </tr>
        @endforeach
      </tbody>
    </table>
  </div>
  <div class="mt-3">{{ $results->links() }}</div>
</div></div>
@endif

@endsection
