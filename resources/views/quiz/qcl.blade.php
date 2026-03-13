@extends('layouts.admin')
@section('title','QCL')
@section('page-title','ضبط أسئلة الاختبار')
@section('content')
@include('partials.flash')

<div class="mb-3">
  <h6 class="fw-bold">{{ $quiz->quiz_name }}</h6>
  <a href="{{ route('quiz.edit',$quiz->quid) }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-arrow-right me-1"></i> رجوع للتعديل</a>
</div>

<div class="row g-4">
  <div class="col-md-5">
    <div class="card"><div class="card-body">
      <h6 class="fw-bold mb-3">إضافة قاعدة جديدة</h6>
      <form method="POST" action="{{ route('quiz.qcl.save',$quiz->quid) }}">
        @csrf
        <div class="mb-3">
          <label class="form-label">الفئة</label>
          <select name="cid" class="form-select" required>
            @foreach($categories as $c)
              <option value="{{ $c->cid }}">{{ $c->category_name ?? 'CID '.$c->cid }}</option>
            @endforeach
          </select>
        </div>
        <div class="mb-3">
          <label class="form-label">المستوى</label>
          <select name="lid" class="form-select" required>
            @foreach($levels as $l)
              <option value="{{ $l->lid }}">{{ $l->level_name ?? 'LID '.$l->lid }}</option>
            @endforeach
          </select>
        </div>
        <div class="mb-3">
          <label class="form-label">عدد الأسئلة</label>
          <input type="number" name="noq" value="1" min="1" class="form-control" required>
        </div>
        <div class="row g-2 mb-3">
          <div class="col-6">
            <label class="form-label">درجة الصح</label>
            <input type="number" step="0.01" name="i_correct" value="1" class="form-control" required>
          </div>
          <div class="col-6">
            <label class="form-label">درجة الخطأ</label>
            <input type="number" step="0.01" name="i_incorrect" value="0" class="form-control" required>
          </div>
        </div>
        <button type="submit" class="btn btn-primary w-100">إضافة</button>
      </form>
    </div></div>
  </div>

  <div class="col-md-7">
    <div class="card"><div class="card-body">
      <h6 class="fw-bold mb-3">القواعد الحالية</h6>
      @if($rows->isEmpty())
        <p class="text-muted text-center py-3">لا توجد قواعد بعد</p>
      @else
      <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
          <thead><tr><th>الفئة</th><th>المستوى</th><th>أسئلة</th><th>صح</th><th>خطأ</th><th></th></tr></thead>
          <tbody>
            @foreach($rows as $r)
            <tr>
              <td>{{ $r->cid }}</td>
              <td>{{ $r->lid }}</td>
              <td>{{ $r->noq }}</td>
              <td>{{ $r->i_correct }}</td>
              <td>{{ $r->i_incorrect }}</td>
              <td>
                <form method="POST" action="{{ route('quiz.qcl.delete',[$quiz->quid,$r->qcl_id]) }}" onsubmit="return confirm('حذف؟')">
                  @csrf
                  <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                </form>
              </td>
            </tr>
            @endforeach
          </tbody>
        </table>
      </div>
      @endif
    </div></div>
  </div>
</div>

@endsection
