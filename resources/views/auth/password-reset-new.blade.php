<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>MediCare - Set New Password</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<style>
  body{background:linear-gradient(135deg,#0f172a,#1e293b,#0f172a);min-height:100vh;font-family:'Segoe UI',sans-serif;overflow-x:hidden;}
  .reset-wrapper{min-height:100vh;display:flex;justify-content:center;align-items:center;padding:40px 15px;}
  .reset-card{width:100%;max-width:480px;background:rgba(255,255,255,.08);backdrop-filter:blur(15px);border:1px solid rgba(255,255,255,.12);border-radius:28px;padding:45px 35px;position:relative;overflow:hidden;box-shadow:0 15px 40px rgba(0,0,0,.35);animation:fadeIn .6s ease;}
  .reset-card::before{content:'';position:absolute;width:200px;height:200px;border-radius:50%;background:#a855f7;top:-80px;right:-80px;opacity:.1;}
  .reset-card::after{content:'';position:absolute;width:180px;height:180px;border-radius:50%;background:#22c55e;bottom:-80px;left:-80px;opacity:.1;}
  .icon-box{width:90px;height:90px;margin:0 auto 18px;border-radius:50%;background:linear-gradient(135deg,#a855f7,#7c3aed);display:flex;justify-content:center;align-items:center;color:#fff;font-size:36px;box-shadow:0 10px 30px rgba(168,85,247,.4);}
  .auth-title{text-align:center;color:#fff;font-size:28px;font-weight:700;margin-bottom:8px;}
  .auth-subtitle{text-align:center;color:#cbd5e1;margin-bottom:30px;font-size:14px;line-height:1.6;}
  .form-group{margin-bottom:18px;}
  .f-input-wrap{position:relative;}
  .form-control{height:52px;border-radius:13px;border:1.5px solid rgba(255,255,255,.12);background:rgba(255,255,255,.1);color:#fff;padding-left:44px;padding-right:44px;transition:.2s;font-size:14.5px;width:100%;}
  .form-control:focus{background:rgba(255,255,255,.16);border-color:#a855f7;box-shadow:0 0 0 3px rgba(168,85,247,.2);outline:none;color:#fff;}
  .form-control::placeholder{color:#94a3b8;}
  .form-control.err{border-color:#f87171;box-shadow:0 0 0 3px rgba(248,113,113,.15);}
  .input-icon{position:absolute;left:14px;top:50%;transform:translateY(-50%);color:#94a3b8;font-size:15px;pointer-events:none;z-index:1;}
  .toggle-pwd{position:absolute;right:12px;top:50%;transform:translateY(-50%);background:none;border:none;color:#94a3b8;cursor:pointer;font-size:14px;padding:4px;transition:.2s;z-index:2;}
  .toggle-pwd:hover{color:#a855f7;}
  input[type="password"]::-ms-reveal,input[type="password"]::-ms-clear,
  input[type="password"]::-webkit-contacts-auto-fill-button,
  input[type="password"]::-webkit-credentials-auto-fill-button{display:none!important;}
  .action-btn{height:52px;border:none;border-radius:14px;background:linear-gradient(135deg,#a855f7,#7c3aed);color:#fff;font-size:16px;font-weight:600;transition:.3s;width:100%;}
  .action-btn:hover{transform:translateY(-2px);box-shadow:0 12px 25px rgba(168,85,247,.35);}
  .back-link{display:block;text-align:center;margin-top:14px;color:#64748b;font-size:13px;text-decoration:none;}
  .back-link:hover{color:#94a3b8;}
  @keyframes fadeIn{from{opacity:0;transform:translateY(28px)}to{opacity:1;transform:translateY(0)}}
  @media(max-width:480px){.reset-card{padding:32px 20px;}}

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
  elseif($sucMsg) { $tType='success'; $tTitle='Done';                 $tMsg=$sucMsg; $tIcon='fa-circle-check'; }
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

<div class="reset-wrapper">
  <div class="reset-card">
    <div class="icon-box"><i class="fas fa-lock-open"></i></div>
    <h2 class="auth-title">Set New Password</h2>
    <p class="auth-subtitle">Your code was verified. Choose a strong new password.</p>

    <form method="POST" action="{{ route('password.update') }}" id="resetForm" novalidate>
      @csrf

      <div class="form-group">
        <div class="f-input-wrap">
          <i class="fas fa-lock input-icon"></i>
          <input type="password" name="password" id="passInput"
                 placeholder="New password"
                 class="form-control" autocomplete="new-password">
          <button type="button" class="toggle-pwd" onclick="togglePass('passInput',this)">
            <i class="fas fa-eye"></i>
          </button>
        </div>
      </div>

      <div class="form-group">
        <div class="f-input-wrap">
          <i class="fas fa-lock input-icon"></i>
          <input type="password" name="password_confirmation" id="cpassInput"
                 placeholder="Confirm new password"
                 class="form-control" autocomplete="new-password">
          <button type="button" class="toggle-pwd" onclick="togglePass('cpassInput',this)">
            <i class="fas fa-eye"></i>
          </button>
        </div>
      </div>

      <button type="submit" class="action-btn mt-1">
        <i class="fas fa-save me-2"></i> Save New Password
      </button>
    </form>

    <a href="{{ route('login') }}" class="back-link">
      <i class="fas fa-arrow-left me-1"></i> Back to Login
    </a>
  </div>
</div>

<script>
/* ── mc-toast engine ── */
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

/* ── Password toggle ── */
function togglePass(id,btn){
  var f=document.getElementById(id),i=btn.querySelector('i');
  if(f.type==='password'){f.type='text';i.classList.replace('fa-eye','fa-eye-slash');}
  else{f.type='password';i.classList.replace('fa-eye-slash','fa-eye');}
}

/* ── Form validation ── */
document.getElementById('resetForm').addEventListener('submit',function(e){
  var pass  = document.getElementById('passInput');
  var cpass = document.getElementById('cpassInput');
  [pass,cpass].forEach(function(f){f.classList.remove('err');});

  if(!pass.value.trim()){
    e.preventDefault();pass.classList.add('err');
    showToast('error','Check your input','Please enter a new password.');pass.focus();return;
  }
  if(pass.value.trim().length<6){
    e.preventDefault();pass.classList.add('err');
    showToast('error','Check your input','Password must be at least 6 characters.');pass.focus();return;
  }
  if(!cpass.value.trim()){
    e.preventDefault();cpass.classList.add('err');
    showToast('error','Check your input','Please confirm your new password.');cpass.focus();return;
  }
  if(cpass.value!==pass.value){
    e.preventDefault();cpass.classList.add('err');
    showToast('error','Check your input','Passwords do not match.');cpass.focus();return;
  }
});
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
