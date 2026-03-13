<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>تسجيل الدخول — SavsoftQuiz</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
  <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Sans+Arabic:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <style>
    :root{--accent:#4f46e5;--accent-h:#4338ca;}
    *{box-sizing:border-box;}
    body{font-family:'IBM Plex Sans Arabic',sans-serif;min-height:100vh;display:flex;background:#0f172a;}

    /* Left: decorative */
    .side-deco{flex:1;position:relative;display:flex;flex-direction:column;align-items:center;justify-content:center;padding:60px;overflow:hidden;}
    .deco-bg{position:absolute;inset:0;
      background:radial-gradient(ellipse at 30% 40%,rgba(79,70,229,.4) 0%,transparent 55%),
                radial-gradient(ellipse at 75% 70%,rgba(99,210,255,.2) 0%,transparent 50%),
                #0f172a;}
    .deco-bg::before{content:'';position:absolute;inset:0;
      background-image:linear-gradient(rgba(79,70,229,.07) 1px,transparent 1px),
                       linear-gradient(90deg,rgba(79,70,229,.07) 1px,transparent 1px);
      background-size:48px 48px;}
    .orb{position:absolute;border-radius:50%;filter:blur(60px);animation:fl 8s ease-in-out infinite;}
    .o1{width:260px;height:260px;background:rgba(79,70,229,.45);top:-60px;right:-60px;}
    .o2{width:180px;height:180px;background:rgba(99,210,255,.3);bottom:40px;left:40px;animation-delay:-4s;}
    @keyframes fl{0%,100%{transform:translate(0,0);}50%{transform:translate(15px,-18px);}}
    .deco-content{position:relative;z-index:1;text-align:center;}
    .deco-logo{width:68px;height:68px;background:var(--accent);border-radius:18px;display:flex;align-items:center;justify-content:center;font-size:30px;color:#fff;margin:0 auto 28px;box-shadow:0 0 40px rgba(79,70,229,.5);}
    .deco-title{font-size:30px;font-weight:700;color:#fff;line-height:1.4;margin-bottom:14px;}
    .deco-sub{font-size:14px;color:rgba(255,255,255,.5);line-height:1.8;max-width:320px;}
    .deco-pills{display:flex;flex-wrap:wrap;gap:8px;justify-content:center;margin-top:36px;}
    .pill{padding:6px 16px;border-radius:20px;border:1px solid rgba(255,255,255,.12);color:rgba(255,255,255,.6);font-size:12.5px;background:rgba(255,255,255,.04);}

    /* Right: form */
    .side-form{width:440px;flex-shrink:0;background:#fff;display:flex;align-items:center;justify-content:center;padding:48px 40px;overflow-y:auto;}
    .form-wrap{width:100%;max-width:340px;animation:si .35s ease;}
    @keyframes si{from{opacity:0;transform:translateX(-20px);}to{opacity:1;transform:translateX(0);}}
    .form-head{margin-bottom:30px;}
    .form-badge{font-size:12.5px;font-weight:600;color:var(--accent);background:rgba(79,70,229,.09);display:inline-block;padding:4px 12px;border-radius:20px;margin-bottom:10px;}
    .form-title{font-size:24px;font-weight:700;color:#0f172a;margin-bottom:5px;}
    .form-desc{font-size:13px;color:#64748b;}

    /* Fields */
    .fl{margin-bottom:18px;}
    .fl label{display:block;font-size:13px;font-weight:600;color:#0f172a;margin-bottom:7px;}
    .fi-wrap{position:relative;}
    .fi-icon{position:absolute;right:13px;top:50%;transform:translateY(-50%);color:#94a3b8;font-size:15px;pointer-events:none;}
    .fi{width:100%;padding:11px 40px 11px 14px;border:1.5px solid #e2e8f0;border-radius:10px;background:#f8fafc;font-family:inherit;font-size:14px;color:#0f172a;outline:none;transition:border-color .2s,box-shadow .2s;}
    .fi:focus{border-color:var(--accent);box-shadow:0 0 0 3px rgba(79,70,229,.1);background:#fff;}
    .fi.is-invalid{border-color:#ef4444;}
    .inv-msg{font-size:12px;color:#ef4444;margin-top:4px;display:flex;align-items:center;gap:4px;}
    .eye-btn{position:absolute;left:12px;top:50%;transform:translateY(-50%);background:none;border:none;color:#94a3b8;cursor:pointer;font-size:15px;padding:0;transition:color .2s;}
    .eye-btn:hover{color:var(--accent);}

    .auth-error{padding:11px 15px;border-radius:9px;font-size:13px;margin-bottom:20px;display:flex;align-items:center;gap:8px;background:rgba(239,68,68,.08);border:1px solid rgba(239,68,68,.2);color:#b91c1c;}

    .btn-submit{width:100%;padding:12px;border:none;border-radius:10px;background:var(--accent);color:#fff;font-family:inherit;font-size:15px;font-weight:600;cursor:pointer;transition:all .2s;box-shadow:0 4px 14px rgba(79,70,229,.3);display:flex;align-items:center;justify-content:center;gap:8px;}
    .btn-submit:hover{background:var(--accent-h);transform:translateY(-1px);box-shadow:0 6px 18px rgba(79,70,229,.4);}
    .spin{display:none;width:17px;height:17px;border:2px solid rgba(255,255,255,.3);border-top-color:#fff;border-radius:50%;animation:sp .6s linear infinite;}
    @keyframes sp{to{transform:rotate(360deg);}}

    .roles-hint{margin-top:24px;padding:14px;border-radius:10px;background:#f8fafc;border:1px solid #e2e8f0;}
    .roles-hint-title{font-size:12px;font-weight:600;color:#475569;margin-bottom:8px;}
    .role-item{display:flex;align-items:center;gap:8px;font-size:12px;color:#64748b;margin-bottom:4px;}
    .role-dot{width:7px;height:7px;border-radius:50%;flex-shrink:0;}

    @media(max-width:768px){.side-deco{display:none;}.side-form{width:100%;padding:36px 20px;}}
  </style>
</head>
<body>

{{-- Decorative left --}}
<div class="side-deco">
  <div class="deco-bg">
    <div class="orb o1"></div>
    <div class="orb o2"></div>
  </div>
  <div class="deco-content">
    <div class="deco-logo"><i class="bi bi-mortarboard-fill"></i></div>
    <h1 class="deco-title">منصة الاختبارات<br>الإلكترونية</h1>
    <p class="deco-sub">إدارة الاختبارات وبنك الأسئلة ومتابعة نتائج المتدربين بكفاءة عالية.</p>
    <div class="deco-pills">
      <span class="pill"><i class="bi bi-shield-check"></i> آمن ومشفر</span>
      <span class="pill"><i class="bi bi-lightning-charge"></i> سريع وسلس</span>
      <span class="pill"><i class="bi bi-bar-chart-line"></i> تقارير فورية</span>
    </div>
  </div>
</div>

{{-- Form right --}}
<div class="side-form">
  <div class="form-wrap">
    <div class="form-head">
      <span class="form-badge">👋 أهلاً بك</span>
      <h2 class="form-title">تسجيل الدخول</h2>
      <p class="form-desc">أدخل بريدك وكلمة مرورك للدخول</p>
    </div>

    @if($errors->any())
      <div class="auth-error">
        <i class="bi bi-exclamation-circle-fill"></i>
        <span>{{ $errors->first() }}</span>
      </div>
    @endif

    <form action="{{ route('login.do') }}" method="POST" id="loginForm">
      @csrf

      <div class="fl">
        <label for="identity">البريد الإلكتروني</label>
        <div class="fi-wrap">
          <i class="bi bi-envelope fi-icon"></i>
          <input type="text" id="identity" name="identity"
            class="fi {{ $errors->has('identity') ? 'is-invalid' : '' }}"
            value="{{ old('identity') }}"
            placeholder="example@domain.com"
            autocomplete="username" required>
        </div>
        @error('identity')
          <div class="inv-msg"><i class="bi bi-exclamation-circle"></i> {{ $message }}</div>
        @enderror
      </div>

      <div class="fl">
        <label for="password">كلمة المرور</label>
        <div class="fi-wrap">
          <i class="bi bi-lock fi-icon"></i>
          <input type="password" id="password" name="password"
            class="fi {{ $errors->has('password') ? 'is-invalid' : '' }}"
            placeholder="••••••••"
            autocomplete="current-password" required>
          <button type="button" class="eye-btn" onclick="toggleEye('password',this)">
            <i class="bi bi-eye-slash"></i>
          </button>
        </div>
        @error('password')
          <div class="inv-msg"><i class="bi bi-exclamation-circle"></i> {{ $message }}</div>
        @enderror
      </div>

      <button type="submit" class="btn-submit" id="loginBtn">
        <span class="spin" id="loginSpin"></span>
        <span id="loginTxt">دخول</span>
        <i class="bi bi-arrow-left" id="loginArrow"></i>
      </button>
    </form>

    {{-- Role hints --}}
    <div class="roles-hint" style="margin-top:24px;">
      <div class="roles-hint-title">أنواع الحسابات</div>
      <div class="role-item">
        <div class="role-dot" style="background:#4f46e5;"></div>
        <span>مدير النظام — صلاحيات كاملة</span>
      </div>
      <div class="role-item">
        <div class="role-dot" style="background:#0891b2;"></div>
        <span>مدرب — إدارة الاختبارات والأسئلة</span>
      </div>
      <div class="role-item">
        <div class="role-dot" style="background:#16a34a;"></div>
        <span>متدرب — تأدية الاختبارات فقط</span>
      </div>
    </div>
  </div>
</div>

<script>
  function toggleEye(id, btn){
    const inp = document.getElementById(id);
    const ic = btn.querySelector('i');
    inp.type = inp.type === 'password' ? 'text' : 'password';
    ic.className = inp.type === 'password' ? 'bi bi-eye-slash' : 'bi bi-eye';
  }
  document.getElementById('loginForm').addEventListener('submit', function(){
    document.getElementById('loginBtn').disabled = true;
    document.getElementById('loginSpin').style.display = 'block';
    document.getElementById('loginTxt').textContent = 'جارٍ التحقق...';
    document.getElementById('loginArrow').style.display = 'none';
  });
</script>
</body>
</html>
