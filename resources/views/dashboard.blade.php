@extends('layouts.admin')
@section('title', 'الرئيسية')
@section('page-title', 'لوحة التحكم')

@section('content')

<div class="row g-3 mb-4">
  <div class="col-sm-6 col-xl-4">
    <div class="card p-3 d-flex flex-row align-items-center gap-3">
      <div style="width:48px;height:48px;border-radius:12px;background:rgba(79,70,229,.1);display:flex;align-items:center;justify-content:center;font-size:22px;color:#4f46e5;flex-shrink:0;">
        <i class="bi bi-journal-check"></i>
      </div>
      <div>
        <div style="font-size:24px;font-weight:700;">{{ $totalQuiz }}</div>
        <div style="font-size:12px;color:#64748b;">إجمالي الاختبارات</div>
      </div>
    </div>
  </div>
  <div class="col-sm-6 col-xl-4">
    <div class="card p-3 d-flex flex-row align-items-center gap-3">
      <div style="width:48px;height:48px;border-radius:12px;background:rgba(8,145,178,.1);display:flex;align-items:center;justify-content:center;font-size:22px;color:#0891b2;flex-shrink:0;">
        <i class="bi bi-people"></i>
      </div>
      <div>
        <div style="font-size:24px;font-weight:700;">{{ $totalUsers }}</div>
        <div style="font-size:12px;color:#64748b;">إجمالي المستخدمين</div>
      </div>
    </div>
  </div>
  <div class="col-sm-6 col-xl-4">
    <div class="card p-3 d-flex flex-row align-items-center gap-3">
      <div style="width:48px;height:48px;border-radius:12px;background:rgba(245,158,11,.1);display:flex;align-items:center;justify-content:center;font-size:22px;color:#f59e0b;flex-shrink:0;">
        <i class="bi bi-bar-chart-line"></i>
      </div>
      <div>
        <div style="font-size:24px;font-weight:700;">{{ $totalResult }}</div>
        <div style="font-size:12px;color:#64748b;">إجمالي النتائج</div>
      </div>
    </div>
  </div>
</div>

<div class="row g-3">
  <div class="col-md-6">
    <div class="card p-4">
      <h6 class="fw-bold mb-3"><i class="bi bi-lightning-charge text-warning me-1"></i> روابط سريعة</h6>
      <div class="d-flex flex-column gap-2">
        <a href="{{ route('quiz.create') }}" class="btn btn-outline-primary btn-sm text-start">
          <i class="bi bi-plus-circle me-1"></i> إضافة اختبار جديد
        </a>
        <a href="{{ route('qbank.create') }}" class="btn btn-outline-secondary btn-sm text-start">
          <i class="bi bi-plus-circle me-1"></i> إضافة سؤال جديد
        </a>
        @if(session('auth.su') === 0)
        <a href="{{ route('users.create') }}" class="btn btn-outline-success btn-sm text-start">
          <i class="bi bi-person-plus me-1"></i> إضافة مستخدم
        </a>
        @endif
        <a href="{{ route('admin.results') }}" class="btn btn-outline-info btn-sm text-start">
          <i class="bi bi-bar-chart-line me-1"></i> عرض النتائج
        </a>
      </div>
    </div>
  </div>
  <div class="col-md-6">
    <div class="card p-4">
      <h6 class="fw-bold mb-3"><i class="bi bi-person-circle text-primary me-1"></i> معلومات حسابك</h6>
      <table class="table table-sm mb-0">
        <tr>
          <td class="text-muted">البريد</td>
          <td class="fw-semibold">{{ $user->email ?? session('auth.email') }}</td>
        </tr>
        <tr>
          <td class="text-muted">الصلاحية</td>
          <td>
            @if(session('auth.su') === 0)
              <span class="badge bg-primary">مدير النظام</span>
            @else
              <span class="badge bg-info">مدرب</span>
            @endif
          </td>
        </tr>
      </table>
    </div>
  </div>
</div>

@endsection
