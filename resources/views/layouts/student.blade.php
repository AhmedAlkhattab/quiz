<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>@yield('title', 'اختباراتي') — SavsoftQuiz</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
  <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Sans+Arabic:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <style>
    :root{--accent:#4f46e5;--bg:#f1f5f9;--card:#fff;--border:#e2e8f0;}
    *{box-sizing:border-box;margin:0;padding:0;}
    body{font-family:'IBM Plex Sans Arabic',sans-serif;background:var(--bg);color:#1e293b;min-height:100vh;display:flex;flex-direction:column;}
    .topbar{background:#111827;color:#fff;padding:0 24px;height:58px;display:flex;align-items:center;justify-content:space-between;position:sticky;top:0;z-index:100;}
    .tb-brand{display:flex;align-items:center;gap:10px;font-size:15px;font-weight:700;}
    .tb-logo{width:32px;height:32px;background:#4f46e5;border-radius:8px;display:flex;align-items:center;justify-content:center;font-size:15px;}
    .tb-nav{display:flex;align-items:center;gap:6px;}
    .tb-link{color:rgba(255,255,255,.7);text-decoration:none;font-size:13.5px;padding:7px 14px;border-radius:8px;transition:all .18s;}
    .tb-link:hover,.tb-link.active{background:rgba(255,255,255,.1);color:#fff;}
    .tb-logout{background:transparent;border:1px solid rgba(255,255,255,.2);color:rgba(255,255,255,.7);font-family:inherit;font-size:13px;padding:6px 14px;border-radius:8px;cursor:pointer;transition:all .18s;}
    .tb-logout:hover{background:rgba(255,255,255,.1);color:#fff;}
    .main{flex:1;padding:28px 24px;max-width:1100px;width:100%;margin:0 auto;}
    .card{background:var(--card);border:1px solid var(--border);border-radius:14px;box-shadow:0 1px 3px rgba(0,0,0,.04);}
    .alert{border-radius:10px;font-size:13.5px;}
    .table{font-size:13.5px;}
    .table th{font-weight:600;color:#475569;background:#f8fafc;font-size:12px;text-transform:uppercase;letter-spacing:.5px;}
    .table td{vertical-align:middle;}
    .btn-primary{background:var(--accent);border-color:var(--accent);}
    .btn-primary:hover{background:#4338ca;border-color:#4338ca;}
    footer{padding:14px 24px;border-top:1px solid var(--border);background:var(--card);font-size:12px;color:#94a3b8;text-align:center;}
    .main{animation:fu .25s ease;}
    @keyframes fu{from{opacity:0;transform:translateY(8px);}to{opacity:1;transform:translateY(0);}}
    @media(max-width:576px){.main{padding:16px 12px;}.tb-nav .tb-link{display:none;}}
  </style>
  @stack('styles')
</head>
<body>

<header class="topbar">
  <div class="tb-brand">
    <div class="tb-logo"><i class="bi bi-mortarboard-fill"></i></div>
    SavsoftQuiz
  </div>
  <nav class="tb-nav">
    <a href="{{ route('student.home') }}" class="tb-link {{ request()->routeIs('student.home') ? 'active' : '' }}">
      <i class="bi bi-journal-check"></i> اختباراتي
    </a>
    <a href="{{ route('student.results') }}" class="tb-link {{ request()->routeIs('student.results') ? 'active' : '' }}">
      <i class="bi bi-bar-chart-line"></i> نتائجي
    </a>
    <form action="{{ route('logout') }}" method="POST">
      @csrf
      <button type="submit" class="tb-logout"><i class="bi bi-box-arrow-left"></i> خروج</button>
    </form>
  </nav>
</header>

<main class="main">
  @if(session('success'))
    <div class="alert alert-success d-flex align-items-center gap-2 mb-4">
      <i class="bi bi-check-circle-fill"></i> {{ session('success') }}
    </div>
  @endif
  @if(session('error'))
    <div class="alert alert-danger d-flex align-items-center gap-2 mb-4">
      <i class="bi bi-exclamation-circle-fill"></i> {{ session('error') }}
    </div>
  @endif

  @yield('content')
</main>

<footer>© {{ date('Y') }} SavsoftQuiz</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
