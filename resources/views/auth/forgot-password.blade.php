<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>MediCare - Forgot Password</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<style>
  body{background:linear-gradient(135deg,#0f172a,#1e293b,#0f172a);min-height:100vh;overflow-x:hidden;font-family:'Segoe UI',sans-serif;}
  .forgot-wrapper{min-height:100vh;display:flex;justify-content:center;align-items:center;padding:40px 15px;}
  .forgot-card{width:100%;max-width:460px;background:rgba(255,255,255,.08);backdrop-filter:blur(15px);border:1px solid rgba(255,255,255,.15);border-radius:25px;padding:45px 35px;box-shadow:0 15px 40px rgba(0,0,0,.35);animation:fadeIn .6s ease;position:relative;overflow:hidden;}
  .forgot-card::before{content:'';position:absolute;width:200px;height:200px;background:#f59e0b;border-radius:50%;top:-80px;right:-80px;opacity:.1;}
  .forgot-card::after{content:'';position:absolute;width:180px;height:180px;background:#22c55e;border-radius:50%;bottom:-80px;left:-80px;opacity:.1;}
  .icon-box{width:86px;height:86px;margin:0 auto 18px;border-radius:50%;background:linear-gradient(135deg,#f59e0b,#d97706);display:flex;align-items:center;justify-content:center;color:#fff;font-size:36px;box-shadow:0 10px 25px rgba(245,158,11,.4);}
  .auth-title{color:#fff;text-align:center;font-size:30px;font-weight:700;margin-bottom:8px;}
  .auth-subtitle{text-align:center;color:#cbd5e1;margin-bottom:30px;font-size:14.5px;line-height:1.6;}
  .steps-list{list-style:none;padding:0;margin:0 0 28px;display:flex;flex-direction:column;gap:8px;}
  .steps-list li{display:flex;align-items:center;gap:10px;color:#94a3b8;font-size:13px;}
  .steps-list li i{width:28px;height:28px;background:rgba(245,158,11,.15);border-radius:8px;display:flex;align-items:center;justify-content:center;color:#f59e0b;font-size:12px;flex-shrink:0;}
  .form-group{margin-bottom:18px;position:relative;}
  .f-input-wrap{position:relative;}
  .form-control{height:52px;border-radius:13px;border:1.5px solid rgba(255,255,255,.12);background:rgba(255,255,255,.1);color:#fff;padding-left:44px;transition:.2s;font-size:14.5px;width:100%;}
  .form-control:focus{background:rgba(255,255,255,.16);border-color:#f59e0b;box-shadow:0 0 0 3px rgba(245,158,11,.2);outline:none;color:#fff;}
  .form-control::placeholder{color:#94a3b8;}
  .form-control.err{border-color:#f87171;box-shadow:0 0 0 3px rgba(248,113,113,.15);}
  .input-icon{position:absolute;left:14px;top:50%;transform:translateY(-50%);color:#94a3b8;font-size:15px;pointer-events:none;z-index:1;}
  .submit-btn{height:52px;border:none;border-radius:13px;background:linear-gradient(135deg,#f59e0b,#d97706);color:#fff;font-size:16px;font-weight:600;transition:.3s;width:100%;}
  .submit-btn:hover{transform:translateY(-2px);box-shadow:0 10px 20px rgba(245,158,11,.35);}
  .bottom-text{text-align:center;margin-top:22px;color:#94a3b8;font-size:13px;}
  .bottom-text a{color:#f59e0b;text-decoration:none;font-weight:600;}
  .bottom-text a:hover{text-decoration:underline;}
  @keyframes fadeIn{from{opacity:0;transform:translateY(28px)}to{opacity:1;transform:translateY(0)}}
  @media(max-width:576px){.forgot-card{padding:32px 20px;}.auth-title{font-size:24px;}}

  /* ── mc-toast ── */
  .mc-toast{position:fixed;top:20px;right:20px;z-index:99999;display:flex;align-items:center;gap:0;border-radius:14px;min-width:300px;max-width:400px;background:#fff;box-shadow:0 12px 40px rgba(0,0,0,.18);overflow:hidden;transform:translateX(calc(100% + 24px));transition:transform .4s cubic-bezier(.34,1.56,.64,1);pointer-events:none;}
  .mc-toast.show{transform:translateX(0);pointer-events:auto;}
  .mc-toast.hide{transform:translateX(calc(100% + 24px));transition:transform .3s ease-in;}
  .mc-toast-stripe{width:5px;align-self:stretch;flex-shrink:0;}
  .t-error   .mc-toast-stripe{background:#ef4444;}
  .t-success .mc-toast-stripe{background:#22c55e;}
  .t-info    .mc-toast-stripe{background:#3b82f6;}
  .mc-toast-inner{display:flex;align-items:center;gap:12px;padding:14px 14px 14px 12px;flex:1;}
  .mc-toast-icon{width:36px;height:36px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:16px;flex-shrink:0;}
  .t-error   .mc-toast-icon{background:#fee2e2;color:#dc2626;}
  .t-success .mc-toast-icon{background:#dcfce7;color:#16a34a;}
  .t-info    .mc-toast-icon{background:#dbeafe;color:#2563eb;}
  .mc-toast-body{flex:1;}
  .mc-toast-title{font-size:14px;font-weight:700;margin-bottom:2px;}
  .t-error   .mc-toast-title{color:#dc2626;}
  .t-success .mc-toast-title{color:#16a34a;}
  .t-info    .mc-toast-title{color:#2563eb;}
  .mc-toast-msg{font-size:13.5px;color:#374151;line-height:1.4;}
  .mc-toast-x{background:none;border:none;color:#9ca3af;font-size:16px;cursor:pointer;padding:6px 10px 6px 0;transition:color .15s;align-self:center;flex-shrink:0;}
  .mc-toast-x:hover{color:#111;}
  .mc-toast-progress{position:absolute;bottom:0;left:0;height:3px;width:100%;}
  .t-error   .mc-toast-progress{background:#fecaca;}
  .t-success .mc-toast-progress{background:#bbf7d0;}
  .t-info    .mc-toast-progress{background:#bfdbfe;}
  .mc-toast-progress-bar{height:100%;background:inherit;animation:progBar var(--dur,5s) linear forwards;}
  .t-error   .mc-toast-progress-bar{background:#ef4444;}
  .t-success .mc-toast-progress-bar{background:#22c55e;}
  .t-info    .mc-toast-progress-bar{background:#3b82f6;}
  @keyframes progBar{from{width:100%}to{width:0%}}
  @media(max-width:500px){.mc-toast{min-width:260px;max-width:calc(100vw - 30px);top:12px;right:12px;}}
</style>

{{-- Server flash toast --}}
@php
  $errMsg=session('error'); $sucMsg=session('success');
  if($errMsg)     { $tType='error';   $tTitle='Something went wrong'; $tMsg=$errMsg; $tIcon='fa-circle-xmark'; }
  elseif($sucMsg) { $tType='success'; $tTitle='Email Sent';           $tMsg=$sucMsg; $tIcon='fa-circle-check'; }
  else            { $tType=null; }
@endphp
@if($tType)
<div class="mc-toast t-{{ $tType }}" id="mcToast" role="alert">
  <div class="mc-toast-stripe"></div>
  <div class="mc-toast-inner">
    <div class="mc-toast-icon"><i class="fas {{ $tIcon }}"></i></div>
    <div class="mc-toast-body">
      <div class="mc-toast-title">{{ $tTitle }}</div>
      <div class="mc-toast-msg">{{ $tMsg }}</div>
    </div>
  </div>
  <button class="mc-toast-x" onclick="closeToast()" aria-label="Close"><i class="fas fa-xmark"></i></button>
  <div class="mc-toast-progress"><div class="mc-toast-progress-bar" style="--dur:5s"></div></div>
</div>
@endif

<div class="forgot-wrapper">
  <div class="forgot-card">
    <div class="icon-box"><i class="fas fa-key"></i></div>
    <h2 class="auth-title">Forgot Password?</h2>
    <p class="auth-subtitle">No worries! Enter your email and we'll send you a reset code.</p>

    <ul class="steps-list">
      <li><i class="fas fa-envelope"></i> Enter your registered email</li>
      <li><i class="fas fa-hashtag"></i> Receive a 6-digit code</li>
      <li><i class="fas fa-lock"></i> Set a new password</li>
    </ul>

    <form method="POST" action="{{ route('password.email') }}" id="forgotForm" novalidate>
      @csrf
      <div class="form-group">
        <div class="f-input-wrap">
          <i class="fas fa-envelope input-icon"></i>
          <input type="email" name="email" id="emailInput"
                 value="{{ old('email') }}"
                 placeholder="Enter your email address"
                 class="form-control" autocomplete="email">
        </div>
      </div>
      <button type="submit" class="submit-btn">
        <i class="fas fa-paper-plane me-2"></i> Send Reset Code
      </button>
    </form>

    <div class="bottom-text">
      Remember your password? <a href="{{ route('login') }}"><i class="fas fa-arrow-left me-1"></i>Back to Login</a>
    </div>
  </div>
</div>

<script>
(function(){
  var t=document.getElementById('mcToast');
  if(!t)return;
  requestAnimationFrame(function(){requestAnimationFrame(function(){t.classList.add('show');});});
  var timer=setTimeout(closeToast,5000);
  window.closeToast=function(){clearTimeout(timer);t.classList.remove('show');t.classList.add('hide');setTimeout(function(){if(t.parentNode)t.parentNode.removeChild(t);},350);};
})();

function showToast(type,title,msg){
  var old=document.getElementById('mcToast');if(old)old.remove();
  var icons={error:'fa-circle-xmark',success:'fa-circle-check',info:'fa-circle-info'};
  var html='<div class="mc-toast t-'+type+'" id="mcToast" role="alert">'+
    '<div class="mc-toast-stripe"></div>'+
    '<div class="mc-toast-inner">'+
      '<div class="mc-toast-icon"><i class="fas '+icons[type]+'"></i></div>'+
      '<div class="mc-toast-body">'+
        '<div class="mc-toast-title">'+title+'</div>'+
        '<div class="mc-toast-msg">'+msg+'</div>'+
      '</div>'+
    '</div>'+
    '<button class="mc-toast-x" onclick="closeToast()" aria-label="Close"><i class="fas fa-xmark"></i></button>'+
    '<div class="mc-toast-progress"><div class="mc-toast-progress-bar" style="--dur:5s"></div></div>'+
  '</div>';
  document.body.insertAdjacentHTML('afterbegin',html);
  var t=document.getElementById('mcToast');
  requestAnimationFrame(function(){requestAnimationFrame(function(){t.classList.add('show');});});
  var timer=setTimeout(closeToast,5000);
  window.closeToast=function(){clearTimeout(timer);var el=document.getElementById('mcToast');if(!el)return;el.classList.remove('show');el.classList.add('hide');setTimeout(function(){if(el.parentNode)el.parentNode.removeChild(el);},350);};
}

document.getElementById('forgotForm').addEventListener('submit',function(e){
  var email=document.getElementById('emailInput');
  email.classList.remove('err');
  if(!email.value.trim()){
    e.preventDefault();email.classList.add('err');
    showToast('error','Check your input','Email address is required.');email.focus();return;
  }
  if(!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email.value.trim())){
    e.preventDefault();email.classList.add('err');
    showToast('error','Check your input','Please enter a valid email address.');email.focus();return;
  }
});
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
