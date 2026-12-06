<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>MediCare — Sign In</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<style>
  *{box-sizing:border-box;margin:0;padding:0;}
  body{background:linear-gradient(135deg,#0f172a,#1e293b,#0f172a);height:100vh;overflow:hidden;font-family:'Segoe UI',sans-serif;}

  /* ── Page wrapper ── */
  .page{height:100vh;display:flex;align-items:center;justify-content:center;padding:0 16px;}

  /* ── Card ── */
  .login-card{width:100%;max-width:780px;background:rgba(255,255,255,.08);backdrop-filter:blur(18px);border:1px solid rgba(255,255,255,.13);border-radius:28px;overflow:hidden;box-shadow:0 20px 60px rgba(0,0,0,.4);animation:fadeIn .55s ease;display:flex;flex-direction:row;}

  /* ── LEFT: brand panel ── */
  .brand-panel{width:260px;flex-shrink:0;background:linear-gradient(160deg,rgba(34,197,94,.22),rgba(59,130,246,.12));border-right:1px solid rgba(255,255,255,.1);display:flex;flex-direction:column;align-items:center;justify-content:center;padding:40px 24px;gap:18px;text-align:center;}
  .brand-icon{width:80px;height:80px;border-radius:50%;background:linear-gradient(135deg,#22c55e,#16a34a);display:flex;align-items:center;justify-content:center;color:#fff;font-size:34px;box-shadow:0 10px 30px rgba(34,197,94,.4);}
  .brand-name{color:#fff;font-size:24px;font-weight:800;letter-spacing:-.3px;margin:0;}
  .brand-sub{color:#94a3b8;font-size:13px;line-height:1.5;}
  .brand-divider{width:40px;height:2px;background:linear-gradient(90deg,#22c55e,#3b82f6);border-radius:2px;}
  .brand-features{display:flex;flex-direction:column;gap:10px;width:100%;}
  .brand-feat{display:flex;align-items:center;gap:10px;color:#cbd5e1;font-size:12.5px;text-align:left;}
  .brand-feat i{width:28px;height:28px;border-radius:8px;background:rgba(34,197,94,.15);border:1px solid rgba(34,197,94,.25);color:#22c55e;display:flex;align-items:center;justify-content:center;font-size:12px;flex-shrink:0;}

  /* ── RIGHT: form panel ── */
  .form-panel{flex:1;padding:40px 36px;display:flex;flex-direction:column;justify-content:center;min-width:0;}

  .form-title{color:#fff;font-size:24px;font-weight:700;margin-bottom:4px;}
  .form-sub{color:#94a3b8;font-size:13px;margin-bottom:28px;}

  /* fields */
  .f-group{margin-bottom:16px;}
  .f-label{display:block;font-size:12px;font-weight:600;color:#94a3b8;margin-bottom:6px;display:flex;align-items:center;gap:5px;}
  .f-label i{color:#22c55e;font-size:11px;}
  .f-wrap{position:relative;}
  .f-ctrl{height:48px;border:1.5px solid rgba(255,255,255,.22);border-radius:12px;background:rgba(255,255,255,.08);color:#fff;padding-left:42px;padding-right:12px;font-size:14px;width:100%;transition:.2s;outline:none;}
  .f-ctrl:focus{background:rgba(255,255,255,.14);border-color:#22c55e;box-shadow:0 0 0 3px rgba(34,197,94,.2);color:#fff;}
  .f-ctrl::placeholder{color:#475569;}
  .f-ctrl.err{border-color:#f87171;box-shadow:0 0 0 3px rgba(248,113,113,.18);}
  .f-ico{position:absolute;left:13px;top:50%;transform:translateY(-50%);color:#64748b;font-size:13px;pointer-events:none;z-index:1;}
  .f-wrap:focus-within .f-ico{color:#22c55e;}
  .toggle-pwd{position:absolute;right:11px;top:50%;transform:translateY(-50%);background:none;border:none;color:#64748b;cursor:pointer;font-size:13px;z-index:2;padding:4px;transition:.2s;}
  .toggle-pwd:hover{color:#22c55e;}
  input[type="password"]::-ms-reveal,input[type="password"]::-ms-clear{display:none!important;}

  /* extras */
  .extras-row{display:flex;align-items:center;justify-content:space-between;margin-bottom:20px;gap:8px;flex-wrap:wrap;}
  .rem-label{display:flex;align-items:center;gap:7px;color:#94a3b8;font-size:13px;cursor:pointer;user-select:none;}
  .rem-label input{width:14px;height:14px;accent-color:#22c55e;cursor:pointer;}
  .forgot-a{font-size:13px;font-weight:600;color:#22c55e;text-decoration:none;}
  .forgot-a:hover{text-decoration:underline;}

  /* button */
  .login-btn{height:48px;width:100%;border:none;border-radius:12px;background:linear-gradient(135deg,#22c55e,#16a34a);color:#fff;font-size:15px;font-weight:700;transition:.3s;display:flex;align-items:center;justify-content:center;gap:8px;}
  .login-btn:hover:not(:disabled){transform:translateY(-2px);box-shadow:0 12px 28px rgba(34,197,94,.38);}
  .login-btn:disabled{opacity:.7;cursor:not-allowed;}
  .spin{width:16px;height:16px;border:2px solid rgba(255,255,255,.3);border-top-color:#fff;border-radius:50%;animation:spin .7s linear infinite;display:none;}
  @keyframes spin{to{transform:rotate(360deg)}}

  .reg-cta{text-align:center;margin-top:14px;color:#64748b;font-size:13px;}
  .reg-cta a{color:#22c55e;font-weight:700;text-decoration:none;}
  .reg-cta a:hover{text-decoration:underline;}

  @keyframes fadeIn{from{opacity:0;transform:translateY(22px)}to{opacity:1;transform:translateY(0)}}

  /* ── Alerts ── */
  .custom-alert{position:fixed;top:22px;right:22px;min-width:290px;max-width:380px;background:#fff;border-radius:14px;box-shadow:0 12px 36px rgba(0,0,0,.18);display:flex;align-items:center;padding:14px 16px;z-index:99999;animation:slideIn .4s ease;overflow:hidden;}
  .success-alert{border-left:4px solid #22c55e;}
  .error-alert{border-left:4px solid #ef4444;}
  .alert-icon{width:38px;height:38px;border-radius:50%;display:flex;align-items:center;justify-content:center;margin-right:11px;font-size:17px;flex-shrink:0;}
  .success-alert .alert-icon{background:#dcfce7;color:#16a34a;}
  .error-alert   .alert-icon{background:#fee2e2;color:#dc2626;}
  .alert-content{flex:1;font-size:13.5px;font-weight:500;color:#1e293b;line-height:1.4;}
  .alert-close{background:none;border:none;color:#94a3b8;font-size:16px;cursor:pointer;flex-shrink:0;padding:2px 4px;}
  .hide-alert{animation:slideOut .3s forwards;}
  .toast-progress{position:absolute;bottom:0;left:0;height:3px;width:100%;animation:progress 4s linear forwards;}
  .success-alert .toast-progress{background:#22c55e;}
  .error-alert   .toast-progress{background:#ef4444;}
  @keyframes progress{from{width:100%}to{width:0%}}
  @keyframes slideIn{from{opacity:0;transform:translateX(110%)}to{opacity:1;transform:translateX(0)}}
  @keyframes slideOut{to{opacity:0;transform:translateX(110%)}}

  /* ── Responsive ── */
  @media(max-width:600px){
    body{overflow-y:auto;height:auto;}
    .page{height:auto;padding:24px 12px;align-items:flex-start;}
    .login-card{flex-direction:column;max-width:100%;}
    .brand-panel{width:100%;border-right:none;border-bottom:1px solid rgba(255,255,255,.1);flex-direction:row;padding:20px;gap:16px;text-align:left;justify-content:flex-start;}
    .brand-divider,.brand-features{display:none;}
    .form-panel{padding:24px 20px;}
  }
</style>

{{-- Alerts --}}
@if(session('error'))
<div class="custom-alert error-alert">
  <div class="alert-icon"><i class="fas fa-circle-xmark"></i></div>
  <div class="alert-content">{{ session('error') }}</div>
  <button class="alert-close" onclick="closeAlert(this)"><i class="fas fa-xmark"></i></button>
  <div class="toast-progress"></div>
</div>
@endif
@if(session('success'))
<div class="custom-alert success-alert">
  <div class="alert-icon"><i class="fas fa-circle-check"></i></div>
  <div class="alert-content">{{ session('success') }}</div>
  <button class="alert-close" onclick="closeAlert(this)"><i class="fas fa-xmark"></i></button>
  <div class="toast-progress"></div>
</div>
@endif

<div class="page">
  <div class="login-card">

    {{-- ── LEFT: Brand panel ── --}}
    <div class="brand-panel">
      <div class="brand-icon"><i class="fa-solid fa-heart-pulse"></i></div>
      <h1 class="brand-name">MediCare</h1>
      <p class="brand-sub">Your smart healthcare dashboard</p>
      <div class="brand-divider"></div>
      <div class="brand-features">
        <div class="brand-feat">
          <i class="fas fa-shield-halved"></i>
          Secure & private
        </div>
        <div class="brand-feat">
          <i class="fas fa-chart-line"></i>
          Research insights
        </div>
        <div class="brand-feat">
          <i class="fas fa-users"></i>
          Patient management
        </div>
        <div class="brand-feat">
          <i class="fas fa-file-medical"></i>
          Medical records
        </div>
      </div>
    </div>

    {{-- ── RIGHT: Form panel ── --}}
    <div class="form-panel">
      <div class="form-title">Welcome back</div>
      <div class="form-sub">Sign in to continue to your dashboard</div>

      <form method="POST" action="{{ route('login') }}" id="loginForm" novalidate>
        @csrf

        <div class="f-group">
          <label class="f-label" for="emailInput"><i class="fas fa-envelope"></i> Email Address</label>
          <div class="f-wrap">
            <i class="fas fa-envelope f-ico"></i>
            <input type="email" name="email" id="emailInput"
                   class="f-ctrl {{ session('error') ? 'err' : '' }}"
                   value="{{ old('email') }}"
                   placeholder="you@example.com"
                   autocomplete="username" inputmode="email">
          </div>
        </div>

        <div class="f-group">
          <label class="f-label" for="passInput"><i class="fas fa-lock"></i> Password</label>
          <div class="f-wrap">
            <i class="fas fa-lock f-ico"></i>
            <input type="password" name="pass" id="passInput"
                   class="f-ctrl"
                   placeholder="Your password"
                   autocomplete="current-password">
            <button type="button" class="toggle-pwd" onclick="togglePass('passInput',this)" aria-label="Toggle password">
              <i class="fas fa-eye"></i>
            </button>
          </div>
        </div>

        <div class="extras-row">
          <label class="rem-label">
            <input type="checkbox" name="remember"> Remember me
          </label>
          <a href="{{ route('password.request') }}" class="forgot-a">Forgot password?</a>
        </div>

        <button type="submit" class="login-btn" id="loginBtn">
          <span id="btnLabel"><i class="fa-solid fa-right-to-bracket"></i> Sign In</span>
          <span class="spin" id="btnSpin"></span>
        </button>
      </form>

      <div class="reg-cta">
        New here? <a href="{{ route('register') }}">Create an account →</a>
      </div>
    </div>

  </div>
</div>

<script>
function closeAlert(btn){
  var a=btn.closest('.custom-alert');
  if(!a)return;
  a.classList.add('hide-alert');
  setTimeout(function(){if(a.parentNode)a.remove();},320);
}
window.addEventListener('load',function(){
  document.querySelectorAll('.custom-alert').forEach(function(a){
    setTimeout(function(){a.classList.add('hide-alert');setTimeout(function(){if(a.parentNode)a.remove();},320);},4000);
  });
});

function showAlert(type,msg){
  document.querySelectorAll('.custom-alert.js-alert').forEach(function(a){a.remove();});
  var el=document.createElement('div');
  el.className='custom-alert '+(type==='error'?'error-alert':'success-alert')+' js-alert';
  el.innerHTML='<div class="alert-icon"><i class="fas '+(type==='error'?'fa-circle-xmark':'fa-circle-check')+'"></i></div>'+
    '<div class="alert-content">'+msg+'</div>'+
    '<button class="alert-close" onclick="closeAlert(this)"><i class="fas fa-xmark"></i></button>'+
    '<div class="toast-progress"></div>';
  document.body.appendChild(el);
  setTimeout(function(){el.classList.add('hide-alert');setTimeout(function(){if(el.parentNode)el.remove();},320);},4000);
}

function togglePass(id,btn){
  var f=document.getElementById(id),i=btn.querySelector('i');
  if(f.type==='password'){f.type='text';i.classList.replace('fa-eye','fa-eye-slash');}
  else{f.type='password';i.classList.replace('fa-eye-slash','fa-eye');}
  f.focus();
}

document.getElementById('loginForm').addEventListener('submit',function(e){
  var email=document.getElementById('emailInput');
  var pass=document.getElementById('passInput');
  email.classList.remove('err');pass.classList.remove('err');

  if(!email.value.trim()){e.preventDefault();email.classList.add('err');showAlert('error','Email address is required.');email.focus();return;}
  if(!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email.value.trim())){e.preventDefault();email.classList.add('err');showAlert('error','Please enter a valid email address.');email.focus();return;}
  if(!pass.value){e.preventDefault();pass.classList.add('err');showAlert('error','Password is required.');pass.focus();return;}
  if(pass.value.length<6){e.preventDefault();pass.classList.add('err');showAlert('error','Password must be at least 6 characters.');pass.focus();return;}

  var btn=document.getElementById('loginBtn');
  document.getElementById('btnLabel').style.display='none';
  document.getElementById('btnSpin').style.display='inline-block';
  btn.disabled=true;
});
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
