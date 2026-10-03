<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>MediCare - Verify Email</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<style>
  body{background:linear-gradient(135deg,#0f172a,#1e293b,#0f172a);min-height:100vh;font-family:'Segoe UI',sans-serif;overflow-x:hidden;}
  .otp-wrapper{min-height:100vh;display:flex;justify-content:center;align-items:center;padding:40px 15px;}
  .otp-card{width:100%;max-width:480px;background:rgba(255,255,255,.08);backdrop-filter:blur(15px);border:1px solid rgba(255,255,255,.12);border-radius:28px;padding:45px 35px;position:relative;overflow:hidden;box-shadow:0 15px 40px rgba(0,0,0,.35);animation:fadeIn .6s ease;}
  .otp-card::before{content:'';position:absolute;width:200px;height:200px;border-radius:50%;background:#3b82f6;top:-80px;right:-80px;opacity:.1;}
  .otp-card::after{content:'';position:absolute;width:180px;height:180px;border-radius:50%;background:#22c55e;bottom:-80px;left:-80px;opacity:.1;}
  .icon-box{width:90px;height:90px;margin:0 auto 18px;border-radius:50%;background:linear-gradient(135deg,#3b82f6,#2563eb);display:flex;justify-content:center;align-items:center;color:#fff;font-size:36px;box-shadow:0 10px 30px rgba(59,130,246,.4);}
  .auth-title{text-align:center;color:#fff;font-size:28px;font-weight:700;margin-bottom:8px;}
  .auth-subtitle{text-align:center;color:#cbd5e1;margin-bottom:30px;font-size:14px;line-height:1.6;}
  .otp-inputs{display:flex;gap:12px;justify-content:center;margin-bottom:28px;}
  .otp-digit{width:54px;height:64px;text-align:center;font-size:28px;font-weight:700;color:#fff;background:rgba(255,255,255,.1);border:2px solid rgba(255,255,255,.15);border-radius:14px;outline:none;transition:.2s;caret-color:#3b82f6;}
  .otp-digit:focus{border-color:#3b82f6;background:rgba(255,255,255,.16);box-shadow:0 0 0 3px rgba(59,130,246,.25);}
  .otp-digit.filled{border-color:#3b82f6;}
  .otp-digit.is-invalid{border-color:#f87171!important;animation:shake .3s ease;}
  .verify-btn{height:52px;border:none;border-radius:14px;background:linear-gradient(135deg,#3b82f6,#2563eb);color:#fff;font-size:16px;font-weight:600;transition:.3s;width:100%;}
  .verify-btn:hover{transform:translateY(-2px);box-shadow:0 12px 25px rgba(59,130,246,.35);}
  .resend-area{text-align:center;margin-top:20px;color:#94a3b8;font-size:14px;}
  .resend-btn{background:none;border:none;color:#38bdf8;font-weight:600;cursor:pointer;padding:0;font-size:14px;}
  .resend-btn:hover{text-decoration:underline;}
  .back-link{display:block;text-align:center;margin-top:14px;color:#64748b;font-size:13px;text-decoration:none;}
  .back-link:hover{color:#94a3b8;}
  .timer{color:#f59e0b;font-size:13px;margin-top:6px;}
  .alert{border-radius:12px;font-size:14px;}
  @keyframes fadeIn{from{opacity:0;transform:translateY(28px)}to{opacity:1;transform:translateY(0)}}
  @keyframes shake{0%,100%{transform:translateX(0)}20%,60%{transform:translateX(-5px)}40%,80%{transform:translateX(5px)}}
  @media(max-width:480px){.otp-digit{width:44px;height:56px;font-size:22px;}.otp-inputs{gap:8px;}.otp-card{padding:32px 20px;}}
</style>

<div class="otp-wrapper">
  <div class="otp-card">
    <div class="icon-box"><i class="fas fa-envelope-circle-check"></i></div>
    <h2 class="auth-title">Verify Your Email</h2>
    <p class="auth-subtitle">
      We sent a 6-digit code to your email address.<br>
      Enter it below to complete your registration.<br>
      <span style="color:#22c55e;font-weight:600;">The code expires in 10 minutes.</span>
    </p>

    @if(session('error'))
      <div class="alert alert-danger text-center auto-hide">{{ session('error') }}</div>
    @endif
    @if(session('success'))
      <div class="alert alert-success text-center auto-hide">{{ session('success') }}</div>
    @endif

    <form method="POST" action="{{ route('register.otp.verify') }}" id="otpForm">
      @csrf
      <div class="otp-inputs">
        @for($i = 0; $i < 6; $i++)
          <input type="text" name="digits[]" class="otp-digit"
                 maxlength="1" inputmode="numeric" pattern="[0-9]"
                 id="digit{{ $i }}" autocomplete="off">
        @endfor
      </div>
      <button type="submit" class="verify-btn">
        <i class="fas fa-circle-check me-2"></i> Verify &amp; Create Account
      </button>
    </form>

    <div class="resend-area">
      Didn't receive the code?
      <form method="POST" action="{{ route('register.otp.resend') }}" class="d-inline">
        @csrf
        <button type="submit" class="resend-btn">Resend Code</button>
      </form>
      <div class="timer" id="timerDisplay"></div>
    </div>

    <a href="{{ route('register') }}" class="back-link">
      <i class="fas fa-arrow-left me-1"></i> Back to Register
    </a>
  </div>
</div>

<script>
setTimeout(()=>{ document.querySelectorAll('.auto-hide').forEach(el=>el.style.display='none'); },3500);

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
      if (digits[i]) { digits[i].value = ch; digits[i].classList.add('filled'); }
    });
    const next = text.length;
    if (next < digits.length) digits[next].focus();
  });
});

if (digits[0]) digits[0].focus();

document.getElementById('otpForm').addEventListener('submit', function(e) {
  const code = Array.from(digits).map(d => d.value).join('');
  if (code.length !== 6 || !/^\d{6}$/.test(code)) {
    e.preventDefault();
    digits.forEach(d => { if (!d.value) d.classList.add('is-invalid'); });
  }
});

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
  }
};
tick();
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
