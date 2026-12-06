<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>MediCare - Verify OTP</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<style>
  body{background:linear-gradient(135deg,#0f172a,#1e293b,#0f172a);min-height:100vh;font-family:'Segoe UI',sans-serif;overflow-x:hidden;}
  .otp-wrapper{min-height:100vh;display:flex;justify-content:center;align-items:center;padding:40px 15px;}
  .otp-card{width:100%;max-width:480px;background:rgba(255,255,255,.08);backdrop-filter:blur(15px);border:1px solid rgba(255,255,255,.12);border-radius:28px;padding:45px 35px;position:relative;overflow:hidden;box-shadow:0 15px 40px rgba(0,0,0,.35);animation:fadeIn .6s ease;}
  .otp-card::before{content:'';position:absolute;width:200px;height:200px;border-radius:50%;background:#22c55e;top:-80px;right:-80px;opacity:.1;}
  .otp-card::after{content:'';position:absolute;width:180px;height:180px;border-radius:50%;background:#3b82f6;bottom:-80px;left:-80px;opacity:.1;}
  .icon-box{width:90px;height:90px;margin:0 auto 18px;border-radius:50%;background:linear-gradient(135deg,#22c55e,#16a34a);display:flex;justify-content:center;align-items:center;color:#fff;font-size:36px;box-shadow:0 10px 30px rgba(34,197,94,.4);}
  .auth-title{text-align:center;color:#fff;font-size:30px;font-weight:700;margin-bottom:8px;}
  .auth-subtitle{text-align:center;color:#cbd5e1;margin-bottom:30px;font-size:14px;line-height:1.6;}
  .otp-inputs{display:flex;gap:12px;justify-content:center;margin-bottom:28px;}
  .otp-digit{width:54px;height:64px;text-align:center;font-size:28px;font-weight:700;color:#fff;background:rgba(255,255,255,.1);border:2px solid rgba(255,255,255,.15);border-radius:14px;outline:none;transition:.2s;caret-color:#22c55e;}
  .otp-digit:focus{border-color:#22c55e;background:rgba(255,255,255,.16);box-shadow:0 0 0 3px rgba(34,197,94,.25);}
  .otp-digit.filled{border-color:#22c55e;}
  .otp-digit.is-invalid{border-color:#f87171!important;animation:shake .3s ease;}
  .verify-btn{height:52px;border:none;border-radius:14px;background:linear-gradient(135deg,#22c55e,#16a34a);color:#fff;font-size:16px;font-weight:600;transition:.3s;width:100%;}
  .verify-btn:hover{transform:translateY(-2px);box-shadow:0 12px 25px rgba(34,197,94,.35);}
  .resend-area{text-align:center;margin-top:20px;color:#94a3b8;font-size:14px;}
  .resend-btn{background:none;border:none;color:#38bdf8;font-weight:600;cursor:pointer;padding:0;font-size:14px;text-decoration:none;}
  .resend-btn:hover{text-decoration:underline;}
  .back-link{display:block;text-align:center;margin-top:14px;color:#64748b;font-size:13px;text-decoration:none;}
  .back-link:hover{color:#94a3b8;}
  .timer{color:#f59e0b;font-size:13px;margin-top:6px;}
  @keyframes fadeIn{from{opacity:0;transform:translateY(28px)}to{opacity:1;transform:translateY(0)}}
  @keyframes shake{0%,100%{transform:translateX(0)}20%,60%{transform:translateX(-5px)}40%,80%{transform:translateX(5px)}}
  @media(max-width:480px){.otp-digit{width:44px;height:56px;font-size:22px;}.otp-inputs{gap:8px;}.otp-card{padding:32px 20px;}.auth-title{font-size:24px;}}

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
  if($errMsg)     { $tType='error';   $tTitle='Verification Failed'; $tMsg=$errMsg; $tIcon='fa-circle-xmark'; }
  elseif($sucMsg) { $tType='success'; $tTitle='Done';                $tMsg=$sucMsg; $tIcon='fa-circle-check'; }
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

<div class="otp-wrapper">
  <div class="otp-card">
    <div class="icon-box"><i class="fa-solid fa-shield-halved"></i></div>
    <h2 class="auth-title">Verify Your Identity</h2>
    <p class="auth-subtitle">Enter the 6-digit code sent to your email address.<br>The code expires in <strong style="color:#22c55e">10 minutes</strong>.</p>

    <form method="POST" action="{{ route('otp.verify.post') }}" id="otpForm">
      @csrf
      <div class="otp-inputs">
        @for($i = 0; $i < 6; $i++)
          <input type="text" name="digits[]" class="otp-digit"
                 maxlength="1" inputmode="numeric" pattern="[0-9]"
                 id="digit{{ $i }}" autocomplete="off">
        @endfor
      </div>
      <button type="submit" class="verify-btn">
        <i class="fa-solid fa-circle-check me-2"></i> Verify Code
      </button>
    </form>

    <div class="resend-area">
      Didn't receive the code?
      <form method="POST" action="{{ route('otp.resend') }}" class="d-inline">
        @csrf
        <button type="submit" class="resend-btn">Resend OTP</button>
      </form>
      <div class="timer" id="timerDisplay"></div>
    </div>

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

/* ── OTP digit boxes ── */
const digits=document.querySelectorAll('.otp-digit');
digits.forEach((input,idx)=>{
  input.addEventListener('input',function(){
    this.value=this.value.replace(/[^0-9]/g,'').slice(-1);
    if(this.value&&idx<digits.length-1)digits[idx+1].focus();
    this.classList.toggle('filled',!!this.value);
    this.classList.remove('is-invalid');
  });
  input.addEventListener('keydown',function(e){
    if(e.key==='Backspace'&&!this.value&&idx>0)digits[idx-1].focus();
  });
  input.addEventListener('paste',function(e){
    e.preventDefault();
    const text=(e.clipboardData||window.clipboardData).getData('text').replace(/[^0-9]/g,'');
    text.split('').slice(0,6).forEach((ch,i)=>{
      if(digits[idx+i]){digits[idx+i].value=ch;digits[idx+i].classList.add('filled');}
    });
    const next=idx+text.length;
    if(next<digits.length)digits[next].focus();
  });
});
if(digits[0])digits[0].focus();

/* ── Form validation ── */
document.getElementById('otpForm').addEventListener('submit',function(e){
  const code=Array.from(digits).map(d=>d.value).join('');
  digits.forEach(d=>d.classList.remove('is-invalid'));
  if(code.length!==6||!/^\d{6}$/.test(code)){
    e.preventDefault();
    digits.forEach(d=>{if(!d.value)d.classList.add('is-invalid');});
    showToast('error','Incomplete Code','Please fill all 6 digits before submitting.');
  }
});

/* ── Countdown timer ── */
let seconds=600;
const timerEl=document.getElementById('timerDisplay');
const tick=()=>{
  const m=Math.floor(seconds/60).toString().padStart(2,'0');
  const s=(seconds%60).toString().padStart(2,'0');
  timerEl.textContent=`Code expires in ${m}:${s}`;
  if(seconds>0){seconds--;setTimeout(tick,1000);}
  else{
    timerEl.textContent='Code has expired. Please resend.';
    timerEl.style.color='#f87171';
    showToast('error','Code Expired','Your OTP has expired. Please request a new one.');
  }
};
tick();
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
