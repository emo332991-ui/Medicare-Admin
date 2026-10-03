<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>MediCare - Login</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<style>
  body{background:linear-gradient(135deg,#0f172a,#1e293b,#0f172a);min-height:100vh;overflow-x:hidden;font-family:'Segoe UI',sans-serif;}
  .login-wrapper{min-height:100vh;display:flex;justify-content:center;align-items:center;padding:40px 15px;}
  .login-card{width:100%;max-width:500px;background:rgba(255,255,255,.08);backdrop-filter:blur(15px);border:1px solid rgba(255,255,255,.15);border-radius:25px;padding:45px 35px;box-shadow:0 15px 40px rgba(0,0,0,.35);animation:fadeIn .6s ease;position:relative;overflow:hidden;}
  .login-card::before{content:'';position:absolute;width:200px;height:200px;background:#22c55e;border-radius:50%;top:-80px;right:-80px;opacity:.12;}
  .login-card::after{content:'';position:absolute;width:180px;height:180px;background:#06b6d4;border-radius:50%;bottom:-80px;left:-80px;opacity:.12;}
  .auth-title{color:#fff;text-align:center;font-size:32px;font-weight:700;margin-bottom:8px;}
  .auth-subtitle{text-align:center;color:#cbd5e1;margin-bottom:30px;font-size:14.5px;}
  .icon-box{width:86px;height:86px;margin:0 auto 18px;border-radius:50%;background:linear-gradient(135deg,#22c55e,#16a34a);display:flex;align-items:center;justify-content:center;color:#fff;font-size:36px;box-shadow:0 10px 25px rgba(34,197,94,.4);}
  .form-group{margin-bottom:18px;position:relative;}
  .form-control{height:52px;border-radius:13px;border:1.5px solid rgba(255,255,255,.12);background:rgba(255,255,255,.1);color:#fff;padding-left:44px;transition:.2s;font-size:14.5px;width:100%;}
  .form-control:focus{background:rgba(255,255,255,.16);border-color:#22c55e;box-shadow:0 0 0 3px rgba(34,197,94,.2);outline:none;color:#fff;}
  .form-control::placeholder{color:#94a3b8;}
  .form-control.is-invalid{border-color:#f87171!important;}
  .invalid-feedback{color:#f87171;font-size:12px;margin-top:5px;display:none;}
  .form-control.is-invalid~.invalid-feedback{display:block;}
  .input-icon{position:absolute;left:14px;top:50%;transform:translateY(-50%);color:#94a3b8;font-size:15px;pointer-events:none;}
  .toggle-pwd{position:absolute;right:12px;top:50%;transform:translateY(-50%);background:none;border:none;color:#94a3b8;cursor:pointer;font-size:14px;padding:4px;transition:.2s;}
  .toggle-pwd:hover{color:#22c55e;}
  .remember-row{display:flex;align-items:center;justify-content:space-between;margin-bottom:22px;}
  .remember-label{display:flex;align-items:center;gap:8px;color:#cbd5e1;font-size:13.5px;cursor:pointer;}
  .remember-label input{accent-color:#22c55e;width:15px;height:15px;cursor:pointer;}
  .login-btn{height:52px;border:none;border-radius:13px;background:linear-gradient(135deg,#22c55e,#16a34a);color:#fff;font-size:16px;font-weight:600;transition:.3s;width:100%;}
  .login-btn:hover{transform:translateY(-2px);box-shadow:0 10px 20px rgba(34,197,94,.35);}
  .bottom-text{text-align:center;margin-top:22px;color:#e2e8f0;font-size:14px;}
  .bottom-text a{color:#22c55e;text-decoration:none;font-weight:600;}
  .bottom-text a:hover{text-decoration:underline;}
  .alert{border-radius:12px;font-size:14px;}
  @keyframes fadeIn{from{opacity:0;transform:translateY(28px)}to{opacity:1;transform:translateY(0)}}
  @media(max-width:576px){.login-card{padding:32px 20px;}.auth-title{font-size:26px;}}
</style>

<div class="login-wrapper">
  <div class="login-card">
    <div class="icon-box"><i class="fa-solid fa-heart-pulse"></i></div>
    <h2 class="auth-title">MediCare Login</h2>
    <p class="auth-subtitle">Welcome back! Login to continue your healthcare journey.</p>

    @if(session('error'))
      <div class="alert alert-danger text-center auto-hide">{{ session('error') }}</div>
    @endif
    @if(session('message_login'))
      <div class="alert alert-danger text-center auto-hide">{{ session('message_login') }}</div>
    @endif
    @if(session('success'))
      <div class="alert alert-success text-center auto-hide">{{ session('success') }}</div>
    @endif

    <form method="POST" action="{{ route('login') }}" id="loginForm" novalidate>
      @csrf

      <div class="form-group">
        <i class="fas fa-envelope input-icon"></i>
        <input type="email" name="email" id="emailInput"
               value="{{ old('email') }}"
               placeholder="Enter your email"
               class="form-control" autocomplete="email">
        <div class="invalid-feedback" id="emailError"></div>
      </div>

      <div class="form-group">
        <i class="fas fa-lock input-icon"></i>
        <input type="password" name="pass" id="passInput"
               placeholder="Enter your password"
               class="form-control" autocomplete="current-password">
        <button type="button" class="toggle-pwd" onclick="togglePass('passInput',this)">
          <i class="fas fa-eye"></i>
        </button>
        <div class="invalid-feedback" id="passError"></div>
      </div>

      <div class="remember-row">
        <label class="remember-label">
          <input type="checkbox" name="remember"> Remember me
        </label>
        <a href="{{ route('password.request') }}" style="color:#22c55e;text-decoration:none;font-size:13.5px;font-weight:500;">
          Forgot password?
        </a>
      </div>

      <button type="submit" class="login-btn">
        <i class="fa-solid fa-right-to-bracket me-2"></i> Login
      </button>
    </form>

    <div class="bottom-text">
      Don't have an account? <a href="{{ route('register') }}">Register here</a>
    </div>
  </div>
</div>

<script>
setTimeout(()=>{ document.querySelectorAll('.auto-hide').forEach(el=>el.style.display='none'); },3500);

function togglePass(id,btn){
  const f=document.getElementById(id), i=btn.querySelector('i');
  if(f.type==='password'){f.type='text';i.classList.replace('fa-eye','fa-eye-slash');}
  else{f.type='password';i.classList.replace('fa-eye-slash','fa-eye');}
}

document.getElementById('loginForm').addEventListener('submit',function(e){
  let valid=true;
  const email=document.getElementById('emailInput'), pass=document.getElementById('passInput');
  const emailErr=document.getElementById('emailError'), passErr=document.getElementById('passError');
  [email,pass].forEach(f=>f.classList.remove('is-invalid'));

  if(!email.value.trim()){email.classList.add('is-invalid');emailErr.textContent='Email is required.';valid=false;}
  else if(!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email.value.trim())){email.classList.add('is-invalid');emailErr.textContent='Enter a valid email.';valid=false;}

  if(!pass.value.trim()){pass.classList.add('is-invalid');passErr.textContent='Password is required.';valid=false;}
  else if(pass.value.trim().length<8){pass.classList.add('is-invalid');passErr.textContent='Password must be at least 8 characters.';valid=false;}

  if(!valid)e.preventDefault();
});
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
