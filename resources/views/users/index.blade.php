@extends('layouts.admin')
@section('title','المستخدمون')
@section('page-title','إدارة المستخدمين')
@section('content')
@include('partials.flash')

<form method="GET" action="{{ route('users.index') }}" class="card mb-3">
  <div class="card-body py-2 d-flex flex-wrap gap-2 align-items-center">
    <input name="q" value="{{ $q }}" class="form-control form-control-sm" placeholder="بحث بالاسم أو الإيميل..." style="max-width:240px;">
    <select name="type" class="form-select form-select-sm" style="max-width:150px;">
      <option value="" @selected($type=='')>الكل</option>
      <option value="trainer" @selected($type=='trainer')>المدربون</option>
      <option value="trainee" @selected($type=='trainee')>المتدربون</option>
    </select>
    <button class="btn btn-sm btn-primary"><i class="bi bi-search"></i> بحث</button>
    <a href="{{ route('users.create',['type'=>'trainer']) }}" class="btn btn-sm btn-outline-primary me-auto"><i class="bi bi-person-plus me-1"></i> إضافة مدرب</a>
    <a href="{{ route('users.create',['type'=>'trainee']) }}" class="btn btn-sm btn-outline-success"><i class="bi bi-person-plus me-1"></i> إضافة متدرب</a>
  </div>
</form>

@if($trainers)
<div class="card mb-4"><div class="card-body">
  <h6 class="fw-bold mb-3"><i class="bi bi-person-badge me-1 text-primary"></i> المدربون</h6>
  <div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
      <thead><tr><th>#</th><th>البريد</th><th>الاسم</th><th>الرقم الأكاديمي</th><th>القسم</th><th></th></tr></thead>
      <tbody>
        @forelse($trainers as $t)
        <tr>
          <td class="text-muted" style="font-size:12px;">{{ $t->id }}</td>
          <td>{{ $t->email }}</td>
          <td>{{ trim(($t->first_name??'').' '.($t->last_name??'')) }}</td>
          <td>{{ $t->academic_no ?? '' }}</td>
          <td>{{ $t->department_name ?? '' }}</td>
          <td>
            <div class="d-flex gap-1">
              <a href="{{ route('users.edit',$t->id) }}?type=trainer" class="btn btn-sm btn-outline-secondary"><i class="bi bi-pencil"></i></a>
              <form method="POST" action="{{ route('users.destroy',$t->id) }}" onsubmit="return confirm('حذف؟')">
                @csrf <input type="hidden" name="type" value="trainer">
                <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
              </form>
            </div>
          </td>
        </tr>
        @empty
        <tr><td colspan="6" class="text-center text-muted py-3">لا يوجد مدربون</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
  <div class="mt-2">{{ $trainers->links() }}</div>
</div></div>
@endif

@if($trainees)
<div class="card"><div class="card-body">
  <h6 class="fw-bold mb-3"><i class="bi bi-people me-1 text-success"></i> المتدربون</h6>
  <div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
      <thead><tr><th>#</th><th>البريد</th><th>الاسم</th><th>الرقم التدريبي</th><th>التخصص</th><th>القسم</th><th></th></tr></thead>
      <tbody>
        @forelse($trainees as $t)
        <tr>
          <td class="text-muted" style="font-size:12px;">{{ $t->id }}</td>
          <td>{{ $t->email }}</td>
          <td>{{ trim(($t->first_name??'').' '.($t->last_name??'')) }}</td>
          <td>{{ $t->training_no ?? '' }}</td>
          <td>{{ $t->specialty_name ?? '' }}</td>
          <td>{{ $t->department_name ?? '' }}</td>
          <td>
            <div class="d-flex gap-1">
              <a href="{{ route('users.edit',$t->id) }}?type=trainee" class="btn btn-sm btn-outline-secondary"><i class="bi bi-pencil"></i></a>
              <form method="POST" action="{{ route('users.destroy',$t->id) }}" onsubmit="return confirm('حذف؟')">
                @csrf <input type="hidden" name="type" value="trainee">
                <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
              </form>
            </div>
          </td>
        </tr>
        @empty
        <tr><td colspan="7" class="text-center text-muted py-3">لا يوجد متدربون</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
  <div class="mt-2">{{ $trainees->links() }}</div>
</div></div>
@endif

@endsection
