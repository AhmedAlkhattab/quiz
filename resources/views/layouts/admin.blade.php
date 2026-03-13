<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>@yield('title', 'لوحة التحكم') — SavsoftQuiz</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
  <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Sans+Arabic:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <style>
    :root {
      --sb-w: 250px;
      --sb-bg: #111827;
      --sb-hover: #1f2937;
      --accent: #4f46e5;
      --accent-light: rgba(79,70,229,.12);
      --topbar-h: 60px;
      --text-sb: #9ca3af;
      --text-sb-active: #fff;
      --bg: #f1f5f9;
      --card: #fff;
      --border: #e2e8f0;
    }
    *{box-sizing:border-box;margin:0;padding:0;}
    body{font-family:'IBM Plex Sans Arabic',sans-serif;background:var(--bg);color:#1e293b;min-height:100vh;}

    /* SIDEBAR */
    .sidebar{position:fixed;top:0;right:0;width:var(--sb-w);height:100vh;background:var(--sb-bg);display:flex;flex-direction:column;z-index:1000;transition:transform .3s;}
    .sb-brand{display:flex;align-items:center;gap:10px;padding:0 20px;height:var(--topbar-h);border-bottom:1px solid rgba(255,255,255,.07);text-decoration:none;flex-shrink:0;}
    .sb-logo{width:34px;height:34px;background:var(--accent);border-radius:9px;display:flex;align-items:center;justify-content:center;font-size:16px;color:#fff;}
    .sb-name{font-size:15px;font-weight:700;color:#fff;}
    .sb-nav{flex:1;overflow-y:auto;padding:12px 0;scrollbar-width:none;}
    .sb-nav::-webkit-scrollbar{display:none;}
    .nav-section{font-size:10px;font-weight:600;letter-spacing:1px;text-transform:uppercase;color:rgba(156,163,175,.45);padding:14px 20px 5px;}
    .nav-item{display:flex;align-items:center;gap:10px;padding:10px 20px;color:var(--text-sb);text-decoration:none;font-size:13.5px;font-weight:500;transition:all .18s;position:relative;}
    .nav-item:hover{background:var(--sb-hover);color:#fff;}
    .nav-item.active{background:var(--accent-light);color:var(--text-sb-active);}
    .nav-item.active::before{content:'';position:absolute;left:0;top:0;bottom:0;width:3px;background:var(--accent);border-radius:0 3px 3px 0;}
    .nav-item i{font-size:16px;width:18px;text-align:center;flex-shrink:0;}

    /* collapsible submenu */
    .nav-group{}
    .nav-toggle{display:flex;align-items:center;gap:10px;padding:10px 20px;color:var(--text-sb);font-size:13.5px;font-weight:500;cursor:pointer;transition:all .18s;user-select:none;list-style:none;width:100%;background:none;border:none;text-align:right;}
    .nav-toggle:hover{background:var(--sb-hover);color:#fff;}
    .nav-toggle .arrow{margin-right:auto;font-size:11px;transition:transform .25s;}
    .nav-toggle.open .arrow{transform:rotate(180deg);}
    .nav-sub{display:none;background:rgba(0,0,0,.2);}
    .nav-sub.show{display:block;}
    .nav-sub .nav-item{padding-right:48px;font-size:13px;}

    /* user card */
    .sb-footer{padding:12px 16px;border-top:1px solid rgba(255,255,255,.06);}
    .user-card{display:flex;align-items:center;gap:10px;padding:9px 12px;border-radius:10px;background:rgba(255,255,255,.04);text-decoration:none;transition:background .2s;}
    .user-card:hover{background:rgba(255,255,255,.08);}
    .user-ava{width:34px;height:34px;border-radius:50%;background:var(--accent);display:flex;align-items:center;justify-content:center;font-size:13px;font-weight:700;color:#fff;flex-shrink:0;}
    .user-name{font-size:13px;font-weight:600;color:#fff;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;}
    .user-role{font-size:11px;color:var(--text-sb);}

    /* TOPBAR */
    .topbar{position:fixed;top:0;right:var(--sb-w);left:0;height:var(--topbar-h);background:var(--card);border-bottom:1px solid var(--border);display:flex;align-items:center;padding:0 24px;gap:12px;z-index:999;}
    .topbar-title{font-size:16px;font-weight:700;flex:1;}
    .tb-btn{width:36px;height:36px;border-radius:9px;border:1px solid var(--border);background:transparent;color:#64748b;display:flex;align-items:center;justify-content:center;cursor:pointer;font-size:16px;transition:all .18s;text-decoration:none;}
    .tb-btn:hover{background:var(--accent-light);color:var(--accent);border-color:var(--accent);}
    .sb-toggle{display:none;width:36px;height:36px;border:none;background:transparent;font-size:20px;cursor:pointer;border-radius:8px;align-items:center;justify-content:center;color:#1e293b;}

    /* CONTENT */
    .main-wrap{margin-right:var(--sb-w);padding-top:var(--topbar-h);min-height:100vh;display:flex;flex-direction:column;}
    .main-body{flex:1;padding:28px 24px;}
    .page-head{display:flex;align-items:center;justify-content:space-between;margin-bottom:22px;flex-wrap:wrap;gap:10px;}
    .page-title{font-size:20px;font-weight:700;}
    .page-sub{font-size:13px;color:#64748b;margin-top:2px;}

    /* Cards */
    .card{background:var(--card);border:1px solid var(--border);border-radius:14px;box-shadow:0 1px 3px rgba(0,0,0,.04);}
    .card-body{padding:20px;}

    /* Table */
    .table{font-size:13.5px;}
    .table th{font-weight:600;color:#475569;background:#f8fafc;font-size:12px;text-transform:uppercase;letter-spacing:.5px;}
    .table td{vertical-align:middle;color:#334155;}
    .badge-role{font-size:11px;padding:3px 10px;border-radius:20px;font-weight:600;}

    /* Buttons */
    .btn-primary{background:var(--accent);border-color:var(--accent);}
    .btn-primary:hover{background:#4338ca;border-color:#4338ca;}
    .btn-sm{font-size:12px;padding:4px 10px;border-radius:7px;}

    /* Form */
    .form-control,.form-select{border-radius:9px;border:1.5px solid var(--border);font-family:inherit;font-size:14px;padding:10px 14px;}
    .form-control:focus,.form-select:focus{border-color:var(--accent);box-shadow:0 0 0 3px rgba(79,70,229,.1);}
    .form-label{font-size:13px;font-weight:600;margin-bottom:6px;}
    .invalid-feedback{font-size:12px;}

    /* Alerts */
    .alert{border-radius:10px;font-size:13.5px;}

    /* FOOTER */
    .main-footer{padding:16px 24px;border-top:1px solid var(--border);background:var(--card);font-size:12px;color:#94a3b8;display:flex;justify-content:space-between;}

    /* Overlay (mobile) */
    .sb-overlay{display:none;position:fixed;inset:0;background:rgba(0,0,0,.5);z-index:999;}

    @media(max-width:991px){
      .sidebar{transform:translateX(100%);}
      .sidebar.open{transform:translateX(0);}
      .sb-overlay.show{display:block;}
      .topbar{right:0;}
      .main-wrap{margin-right:0;}
      .sb-toggle{display:flex;}
    }
    @media(max-width:576px){.main-body{padding:18px 14px;}.topbar{padding:0 14px;}}

    .main-body{animation:fu .25s ease;}
    @keyframes fu{from{opacity:0;transform:translateY(8px);}to{opacity:1;transform:translateY(0);}}
  </style>
  @stack('styles')
</head>
<body>

@php $su = session('auth.su'); @endphp

<div class="sb-overlay" id="sbOverlay" onclick="sbClose()"></div>

{{-- SIDEBAR --}}
<aside class="sidebar" id="sidebar">
  <a href="{{ $su === 0 ? route('dashboard') : route('quiz.index') }}" class="sb-brand">
    <div class="sb-logo"><i class="bi bi-mortarboard-fill"></i></div>
    <span class="sb-name">SavsoftQuiz</span>
  </a>

  <nav class="sb-nav">

    {{-- Admin only: Users section --}}
    @if($su === 0)
    <div class="nav-section">المستخدمون</div>
    <div class="nav-group">
      <button class="nav-toggle {{ request()->routeIs('users.*') ? 'open' : '' }}" onclick="toggleNav(this)">
        <i class="bi bi-people"></i>
        <span>المستخدمون</span>
        <i class="bi bi-chevron-down arrow"></i>
      </button>
      <div class="nav-sub {{ request()->routeIs('users.*') ? 'show' : '' }}">
        <a href="{{ route('users.index') }}" class="nav-item {{ request()->routeIs('users.index') ? 'active' : '' }}">
          <i class="bi bi-list-ul"></i> عرض المستخدمين
        </a>
        <a href="{{ route('users.create') }}" class="nav-item {{ request()->routeIs('users.create') ? 'active' : '' }}">
          <i class="bi bi-person-plus"></i> إضافة مستخدم
        </a>
      </div>
    </div>
    @endif

    <div class="nav-section">الاختبارات</div>

    {{-- Quiz --}}
    <div class="nav-group">
      <button class="nav-toggle {{ request()->routeIs('quiz.*') ? 'open' : '' }}" onclick="toggleNav(this)">
        <i class="bi bi-journal-check"></i>
        <span>الاختبارات</span>
        <i class="bi bi-chevron-down arrow"></i>
      </button>
      <div class="nav-sub {{ request()->routeIs('quiz.*') ? 'show' : '' }}">
        <a href="{{ route('quiz.index') }}" class="nav-item {{ request()->routeIs('quiz.index') ? 'active' : '' }}">
          <i class="bi bi-list-ul"></i> عرض الاختبارات
        </a>
        <a href="{{ route('quiz.create') }}" class="nav-item {{ request()->routeIs('quiz.create') ? 'active' : '' }}">
          <i class="bi bi-plus-circle"></i> إضافة اختبار
        </a>
      </div>
    </div>

    {{-- Qbank --}}
    <div class="nav-group">
      <button class="nav-toggle {{ request()->routeIs('qbank.*') ? 'open' : '' }}" onclick="toggleNav(this)">
        <i class="bi bi-question-circle"></i>
        <span>بنك الأسئلة</span>
        <i class="bi bi-chevron-down arrow"></i>
      </button>
      <div class="nav-sub {{ request()->routeIs('qbank.*') ? 'show' : '' }}">
        <a href="{{ route('qbank.index') }}" class="nav-item {{ request()->routeIs('qbank.index') ? 'active' : '' }}">
          <i class="bi bi-list-ul"></i> عرض الأسئلة
        </a>
        <a href="{{ route('qbank.create') }}" class="nav-item {{ request()->routeIs('qbank.create') ? 'active' : '' }}">
          <i class="bi bi-plus-circle"></i> إضافة سؤال
        </a>
      </div>
    </div>

    {{-- Results --}}
    <div class="nav-section">التقارير</div>
    <a href="{{ route('admin.results') }}" class="nav-item {{ request()->routeIs('admin.results') ? 'active' : '' }}">
      <i class="bi bi-bar-chart-line"></i> النتائج
    </a>

    {{-- المواد والشعب — أدمن + مدرب --}}
    <div class="nav-section">المواد والشعب</div>

    <div class="nav-group">
      <button class="nav-toggle {{ request()->routeIs('subjects.*') ? 'open' : '' }}" onclick="toggleNav(this)">
        <i class="bi bi-book"></i>
        <span>المواد</span>
        <i class="bi bi-chevron-down arrow"></i>
      </button>
      <div class="nav-sub {{ request()->routeIs('subjects.*') ? 'show' : '' }}">
        <a href="{{ route('subjects.index') }}" class="nav-item {{ request()->routeIs('subjects.index') ? 'active' : '' }}">
          <i class="bi bi-list-ul"></i> عرض المواد
        </a>
        <a href="{{ route('subjects.create') }}" class="nav-item {{ request()->routeIs('subjects.create') ? 'active' : '' }}">
          <i class="bi bi-plus-circle"></i> إضافة مادة
        </a>
      </div>
    </div>

    <div class="nav-group">
      <button class="nav-toggle {{ request()->routeIs('groups.*') ? 'open' : '' }}" onclick="toggleNav(this)">
        <i class="bi bi-collection"></i>
        <span>الشعب</span>
        <i class="bi bi-chevron-down arrow"></i>
      </button>
      <div class="nav-sub {{ request()->routeIs('groups.*') ? 'show' : '' }}">
        <a href="{{ route('groups.index') }}" class="nav-item {{ request()->routeIs('groups.index') ? 'active' : '' }}">
          <i class="bi bi-list-ul"></i> عرض الشعب
        </a>
        <a href="{{ route('groups.create') }}" class="nav-item {{ request()->routeIs('groups.create') ? 'active' : '' }}">
          <i class="bi bi-plus-circle"></i> إضافة شعبة
        </a>
      </div>
    </div>

  </nav>

  <div class="sb-footer">
    <div class="user-card">
      <div class="user-ava">
        {{ strtoupper(substr(session('auth.email', 'U'), 0, 1)) }}
      </div>
      <div style="flex:1;min-width:0;">
        <div class="user-name">{{ session('auth.email', 'مستخدم') }}</div>
        <div class="user-role">{{ $su === 0 ? 'مدير النظام' : 'مدرب' }}</div>
      </div>
    </div>
  </div>
</aside>

{{-- TOPBAR --}}
<header class="topbar">
  <button class="sb-toggle" onclick="sbToggle()"><i class="bi bi-list"></i></button>
  <div class="topbar-title">@yield('page-title', 'لوحة التحكم')</div>

  <form action="{{ route('logout') }}" method="POST" class="d-flex">
    @csrf
    <button type="submit" class="tb-btn" title="تسجيل الخروج">
      <i class="bi bi-box-arrow-left"></i>
    </button>
  </form>
</header>

{{-- MAIN --}}
<div class="main-wrap">
  <main class="main-body">

    @if(session('success'))
      <div class="alert alert-success d-flex align-items-center gap-2 mb-4">
        <i class="bi bi-check-circle-fill fs-5"></i>
        <span>{{ session('success') }}</span>
      </div>
    @endif
    @if(session('error'))
      <div class="alert alert-danger d-flex align-items-center gap-2 mb-4">
        <i class="bi bi-exclamation-circle-fill fs-5"></i>
        <span>{{ session('error') }}</span>
      </div>
    @endif

    @yield('content')
  </main>

  <footer class="main-footer">
    <span>© {{ date('Y') }} SavsoftQuiz — جميع الحقوق محفوظة</span>
    <span>v1.0</span>
  </footer>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
  function toggleNav(btn){
    btn.classList.toggle('open');
    btn.nextElementSibling.classList.toggle('show');
  }
  function sbToggle(){
    document.getElementById('sidebar').classList.toggle('open');
    document.getElementById('sbOverlay').classList.toggle('show');
  }
  function sbClose(){
    document.getElementById('sidebar').classList.remove('open');
    document.getElementById('sbOverlay').classList.remove('show');
  }
  // auto-hide alerts
  document.querySelectorAll('.alert').forEach(el=>{
    setTimeout(()=>{el.style.transition='opacity .4s';el.style.opacity='0';setTimeout(()=>el.remove(),400);},4500);
  });
</script>
@stack('scripts')
</body>
</html>
