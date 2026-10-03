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
  .resend-btn:hover{text-decoration:underline;color:#38bdf8;}
  .back-link{display:block;text-align:center;margin-top:14px;color:#64748b;font-size:13px;text-decoration:none;}
  .back-link:hover{color:#94a3b8;}
  .timer{color:#f59e0b;font-size:13px;margin-top:6px;}
  @keyframes fadeIn{from{opacity:0;transform:translateY(28px)}to{opacity:1;transform:translateY(0)}}
  @keyframes shake{0%,100%{transform:translateX(0)}20%,60%{transform:translateX(-5px)}40%,80%{transform:translateX(5px)}}
  @media(max-width:480px){.otp-digit{width:44px;height:56px;font-size:22px;}.otp-inputs{gap:8px;}.otp-card{padding:32px 20px;}.auth-title{font-size:24px;}}

  /* ── Toast Notification ── */
  .toast-notify{position:fixed;top:22px;right:22px;z-index:9999;display:flex;align-items:flex-start;gap:14px;
    padding:16px 20px;border-radius:16px;min-width:300px;max-width:380px;
    backdrop-filter:blur(18px);border:1px solid rgba(255,255,255,.15);
    box-shadow:0 12px 35px rgba(0,0,0,.4);
    transform:translateX(120%);opacity:0;transition:transform .35s cubic-bezier(.34,1.56,.64,1),opacity .35s ease;pointer-events:none;}
  .toast-notify.show{transform:translateX(0);opacity:1;pointer-events:auto;}
  .toast-notify.toast-error  {background:rgba(30,10,10,.82);}
  .toast-notify.toast-success{background:rgba(5,30,20,.82);}
  .toast-notify.toast-info   {background:rgba(10,20,40,.82);}
  .toast-badge{min-width:32px;height:32px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-weight:700;font-size:14px;flex-shrink:0;}
  .toast-error   .toast-badge{background:#ef4444;color:#fff;}
  .toast-success .toast-badge{background:#22c55e;color:#fff;}
  .toast-info    .toast-badge{background:#3b82f6;color:#fff;}
  .toast-body{flex:1;}
  .toast-title{font-weight:700;font-size:14px;margin-bottom:3px;}
  .toast-error   .toast-title{color:#fca5a5;}
  .toast-success .toast-title{color:#86efac;}
  .toast-info    .toast-title{color:#93c5fd;}
  .toast-msg{font-size:13px;color:#cbd5e1;line-height:1.45;}
  .toast-close{background:none;border:none;color:#64748b;cursor:pointer;font-size:15px;padding:2px 4px;line-height:1;transition:.2s;flex-shrink:0;}
  .toast-close:hover{color:#fff;}
  .toast-progress{position:absolute;bottom:0;left:0;height:3px;border-radius:0 0 16px 16px;width:100%;background:rgba(255,255,255,.08);}
  .toast-progress-fill{height:100%;border-radius:inherit;transition:width linear;}
  .toast-error   .toast-progress-fill{background:#ef4444;}
  .toast-success .toast-progress-fill{background:#22c55e;}
  .toast-info    .toast-progress-fill{background:#3b82f6;}
</style>

<!-- Toast Notification -->
<div class="toast-notify" id="toastNotify" role="alert" aria-live="assertive">
  <div class="toast-badge" id="toastBadge">!</div>
  <div class="toast-body">
    <div class="toast-title" id="toastTitle"></div>
    <div class="toast-msg"   id="toastMsg"></div>
  </div>
  <button class="toast-close" onclick="hideToast()" aria-label="Close">✕</button>
  <div class="toast-progress"><div class="toast-progress-fill" id="toastProgressFill"></div></div>
</div>

<div class="otp-wrapper">
  <div class="otp-card">
    <div class="icon-box"><i class="fa-solid fa-shield-halved"></i></div>
    <h2 class="auth-title">Verify Your Identity</h2>
    <p class="auth-subtitle">Enter the 6-digit code sent to your email address.<br>The code expires in <strong style="color:#22c55e">10 minutes</strong>.</p>

    @if(session('error'))
      <script>
        document.addEventListener('DOMContentLoaded',function(){
          showToast('error',1,'Verification Failed','{{ addslashes(session('error')) }}');
        });
      </script>
    @endif
    @if(session('success'))
      <script>
        document.addEventListener('DOMContentLoaded',function(){
          showToast('success',1,'Success','{{ addslashes(session('success')) }}');
        });
      </script>
    @endif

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
/* ── Toast engine ── */
let toastTimer = null;
function showToast(type, count, title, msg, duration = 4000) {
  const el    = document.getElementById('toastNotify');
  const badge = document.getElementById('toastBadge');
  const ttl   = document.getElementById('toastTitle');
  const tmsg  = document.getElementById('toastMsg');
  const fill  = document.getElementById('toastProgressFill');

  el.className      = 'toast-notify toast-' + type;
  badge.textContent = count;
  ttl.textContent   = title;
  tmsg.textContent  = msg;

  fill.style.transition = 'none';
  fill.style.width = '100%';
  requestAnimationFrame(() => requestAnimationFrame(() => {
    fill.style.transition = `width ${duration}ms linear`;
    fill.style.width = '0%';
  }));

  el.classList.add('show');
  clearTimeout(toastTimer);
  toastTimer = setTimeout(hideToast, duration);
}
function hideToast() {
  document.getElementById('toastNotify').classList.remove('show');
  clearTimeout(toastTimer);
}

/* ── OTP digit boxes ── */
const digits = document.querySelectorAll('.otp-digit');
digits.forEach((input, idx) => {
  input.addEventListener('input', function() {
    this.value = this.value.replace(/[^0-9]/g, '').slice(-1);
    if (this.value && idx < digits.length - 1) digits[idx + 1].focus();
    this.classList.toggle('filled', !!this.value);
    this.classList.remove('is-invalid');
  });
  input.addEventListener('keydown', function(e) {
    if (e.key === 'Backspace' && !this.value && idx > 0) digits[idx - 1].focus();
  });
  input.addEventListener('paste', function(e) {
    e.preventDefault();
    const text = (e.clipboardData || window.clipboardData).getData('text').replace(/[^0-9]/g, '');
    text.split('').slice(0, 6).forEach((ch, i) => {
      if (digits[idx + i]) { digits[idx + i].value = ch; digits[idx + i].classList.add('filled'); }
    });
    const next = idx + text.length;
    if (next < digits.length) digits[next].focus();
  });
});

if (digits[0]) digits[0].focus();

/* ── Form validation ── */
document.getElementById('otpForm').addEventListener('submit', function(e) {
  const code = Array.from(digits).map(d => d.value).join('');
  digits.forEach(d => d.classList.remove('is-invalid'));

  if (code.length !== 6 || !/^\d{6}$/.test(code)) {
    e.preventDefault();
    const missing = 6 - code.replace(/\D/g, '').length;
    digits.forEach(d => { if (!d.value) d.classList.add('is-invalid'); });
    showToast('error', missing || 1, 'Incomplete Code',
      `Please fill all 6 digits. ${missing > 0 ? missing + ' digit(s) missing.' : 'Only numbers are allowed.'}`);
  }
});

/* ── Countdown timer (10 min) ── */
let seconds = 600;
const timerEl = document.getElementById('timerDisplay');
const tick = () => {
  const m = Math.floor(seconds / 60).toString().padStart(2, '0');
  const s = (seconds % 60).toString().padStart(2, '0');
  timerEl.textContent = `Code expires in ${m}:${s}`;
  if (seconds > 0) { seconds--; setTimeout(tick, 1000); }
  else {
    timerEl.textContent = 'Code has expired. Please resend.';
    timerEl.style.color = '#f87171';
    showToast('error', 1, 'Code Expired', 'Your OTP has expired. Please request a new one.');
  }
};
tick();
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
