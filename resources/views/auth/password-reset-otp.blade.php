<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>MediCare - {{ $step === 'otp' ? 'Verify Reset Code' : 'Set New Password' }}</title>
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

  /* OTP digits */
  .otp-inputs{display:flex;gap:12px;justify-content:center;margin-bottom:28px;}
  .otp-digit{width:54px;height:64px;text-align:center;font-size:28px;font-weight:700;color:#fff;background:rgba(255,255,255,.1);border:2px solid rgba(255,255,255,.15);border-radius:14px;outline:none;transition:.2s;caret-color:#a855f7;}
  .otp-digit:focus{border-color:#a855f7;background:rgba(255,255,255,.16);box-shadow:0 0 0 3px rgba(168,85,247,.25);}
  .otp-digit.filled{border-color:#a855f7;}
  .otp-digit.is-invalid{border-color:#f87171!important;animation:shake .3s ease;}

  /* Password inputs */
  .form-group{margin-bottom:18px;position:relative;}
  .form-control{height:52px;border-radius:13px;border:1.5px solid rgba(255,255,255,.12);background:rgba(255,255,255,.1);color:#fff;padding-left:44px;transition:.2s;font-size:14.5px;width:100%;}
  .form-control:focus{background:rgba(255,255,255,.16);border-color:#a855f7;box-shadow:0 0 0 3px rgba(168,85,247,.2);outline:none;color:#fff;}
  .form-control::placeholder{color:#94a3b8;}
  .form-control.is-invalid{border-color:#f87171!important;}
  .invalid-feedback{color:#f87171;font-size:12px;margin-top:5px;display:none;}
  .form-control.is-invalid~.invalid-feedback{display:block;}
  .input-icon{position:absolute;left:14px;top:50%;transform:translateY(-50%);color:#94a3b8;font-size:15px;pointer-events:none;}
  .toggle-pwd{position:absolute;right:12px;top:50%;transform:translateY(-50%);background:none;border:none;color:#94a3b8;cursor:pointer;font-size:14px;padding:4px;transition:.2s;}
  .toggle-pwd:hover{color:#a855f7;}
  input[type="password"]::-ms-reveal,
  input[type="password"]::-ms-clear,
  input[type="password"]::-webkit-contacts-auto-fill-button,
  input[type="password"]::-webkit-credentials-auto-fill-button{ display:none!important; }
  .strength-bar{height:4px;border-radius:4px;background:rgba(255,255,255,.1);margin-top:6px;overflow:hidden;}
  .strength-fill{height:100%;width:0%;border-radius:4px;transition:.3s;}
  .strength-label{font-size:11px;color:#94a3b8;margin-top:4px;}

  /* Buttons */
  .action-btn{height:52px;border:none;border-radius:14px;background:linear-gradient(135deg,#a855f7,#7c3aed);color:#fff;font-size:16px;font-weight:600;transition:.3s;width:100%;}
  .action-btn:hover{transform:translateY(-2px);box-shadow:0 12px 25px rgba(168,85,247,.35);}

  /* Resend & misc */
  .resend-area{text-align:center;margin-top:20px;color:#94a3b8;font-size:14px;}
  .resend-btn{background:none;border:none;color:#38bdf8;font-weight:600;cursor:pointer;padding:0;font-size:14px;}
  .resend-btn:hover{text-decoration:underline;}
  .back-link{display:block;text-align:center;margin-top:14px;color:#64748b;font-size:13px;text-decoration:none;}
  .back-link:hover{color:#94a3b8;}
  .timer{color:#f59e0b;font-size:13px;margin-top:6px;}
  .alert{border-radius:12px;font-size:14px;}

  @keyframes fadeIn{from{opacity:0;transform:translateY(28px)}to{opacity:1;transform:translateY(0)}}
  @keyframes shake{0%,100%{transform:translateX(0)}20%,60%{transform:translateX(-5px)}40%,80%{transform:translateX(5px)}}
  @media(max-width:480px){.otp-digit{width:44px;height:56px;font-size:22px;}.otp-inputs{gap:8px;}.reset-card{padding:32px 20px;}}
</style>

<div class="reset-wrapper">
  <div class="reset-card">

    @if($step === 'otp')
      {{-- ── STEP 2: Enter OTP ── --}}
      <div class="icon-box"><i class="fas fa-envelope-open-text"></i></div>
      <h2 class="auth-title">Enter Reset Code</h2>
      <p class="auth-subtitle">
        Enter the 6-digit code sent to your email.<br>
        <span style="color:#a855f7;font-weight:600;">The code expires in 10 minutes.</span>
      </p>

      @if(session('error'))
        <div class="alert alert-danger text-center auto-hide">{{ session('error') }}</div>
      @endif
      @if(session('success'))
        <div class="alert alert-success text-center auto-hide">{{ session('success') }}</div>
      @endif

      <form method="POST" action="{{ route('password.otp.verify') }}" id="otpForm">
        @csrf
        <div class="otp-inputs">
          @for($i = 0; $i < 6; $i++)
            <input type="text" name="digits[]" class="otp-digit"
                   maxlength="1" inputmode="numeric" pattern="[0-9]"
                   id="digit{{ $i }}" autocomplete="off">
          @endfor
        </div>
        <button type="submit" class="action-btn">
          <i class="fas fa-check-circle me-2"></i> Verify Code
        </button>
      </form>

      <div class="resend-area">
        Didn't receive the code?
        <form method="POST" action="{{ route('password.otp.resend') }}" class="d-inline">
          @csrf
          <button type="submit" class="resend-btn">Resend Code</button>
        </form>
        <div class="timer" id="timerDisplay"></div>
      </div>

      <a href="{{ route('password.request') }}" class="back-link">
        <i class="fas fa-arrow-left me-1"></i> Back
      </a>

    @else
      {{-- ── STEP 3: Set new password ── --}}
      <div class="icon-box"><i class="fas fa-lock-open"></i></div>
      <h2 class="auth-title">Set New Password</h2>
      <p class="auth-subtitle">Your code was verified. Choose a strong new password.</p>

      @if(session('error'))
        <div class="alert alert-danger text-center auto-hide">{{ session('error') }}</div>
      @endif
      @if(session('success'))
        <div class="alert alert-success text-center auto-hide">{{ session('success') }}</div>
      @endif

      <form method="POST" action="{{ route('password.update') }}" id="resetForm" novalidate>
        @csrf

        <div class="form-group">
          <i class="fas fa-lock input-icon"></i>
          <input type="password" name="password" id="passInput"
                 placeholder="New password (min 6 chars)"
                 class="form-control" autocomplete="new-password"
                 oninput="checkStrength(this.value)" required>
          <button type="button" class="toggle-pwd" onclick="togglePass('passInput',this)">
            <i class="fas fa-eye"></i>
          </button>
          <div class="strength-bar"><div class="strength-fill" id="strengthFill"></div></div>
          <div class="strength-label" id="strengthLabel"></div>
          <div class="invalid-feedback" id="passError"></div>
        </div>

        <div class="form-group">
          <i class="fas fa-lock input-icon"></i>
          <input type="password" name="password_confirmation" id="cpassInput"
                 placeholder="Confirm new password"
                 class="form-control" autocomplete="new-password" required>
          <button type="button" class="toggle-pwd" onclick="togglePass('cpassInput',this)">
            <i class="fas fa-eye"></i>
          </button>
          <div class="invalid-feedback" id="cpassError"></div>
        </div>

        <button type="submit" class="action-btn mt-1">
          <i class="fas fa-save me-2"></i> Save New Password
        </button>
      </form>

      <a href="{{ route('login') }}" class="back-link">
        <i class="fas fa-arrow-left me-1"></i> Back to Login
      </a>
    @endif

  </div>
</div>

<script>
setTimeout(()=>{
  document.querySelectorAll('.auto-hide').forEach(el=>{
    el.style.transition='opacity .35s ease';
    el.style.opacity='0';
    setTimeout(()=>{ if(el.parentNode) el.remove(); }, 400);
  });
},4000);

@if($step === 'otp')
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
@endif

@if($step === 'password')
function togglePass(id, btn) {
  const f = document.getElementById(id), i = btn.querySelector('i');
  if (f.type === 'password') { f.type = 'text'; i.classList.replace('fa-eye', 'fa-eye-slash'); }
  else { f.type = 'password'; i.classList.replace('fa-eye-slash', 'fa-eye'); }
}

function checkStrength(val) {
  const fill = document.getElementById('strengthFill'), label = document.getElementById('strengthLabel');
  let score = 0;
  if (val.length >= 5) score++; if (val.length >= 8) score++;
  if (/[A-Z]/.test(val)) score++; if (/[0-9]/.test(val)) score++; if (/[^A-Za-z0-9]/.test(val)) score++;
  const map = [
    {pct:'0%', color:'', text:''},
    {pct:'25%', color:'#ef4444', text:'Weak'},
    {pct:'50%', color:'#f59e0b', text:'Fair'},
    {pct:'75%', color:'#3b82f6', text:'Good'},
    {pct:'90%', color:'#10b981', text:'Strong'},
    {pct:'100%', color:'#22c55e', text:'Very Strong'},
  ];
  const s = map[Math.min(score, 5)];
  fill.style.width = s.pct; fill.style.background = s.color;
  label.textContent = s.text; label.style.color = s.color;
}

document.getElementById('resetForm').addEventListener('submit', function(e) {
  let valid = true;
  const pass = document.getElementById('passInput'), cpass = document.getElementById('cpassInput');
  const passErr = document.getElementById('passError'), cpassErr = document.getElementById('cpassError');
  [pass, cpass].forEach(f => f.classList.remove('is-invalid'));

  if (!pass.value.trim()) {
    pass.classList.add('is-invalid'); passErr.textContent = 'Password is required.'; valid = false;
  } else if (pass.value.trim().length < 6) {
    pass.classList.add('is-invalid'); passErr.textContent = 'Minimum 6 characters.'; valid = false;
  }
  if (!cpass.value.trim()) {
    cpass.classList.add('is-invalid'); cpassErr.textContent = 'Please confirm your password.'; valid = false;
  } else if (cpass.value !== pass.value) {
    cpass.classList.add('is-invalid'); cpassErr.textContent = 'Passwords do not match.'; valid = false;
  }
  if (!valid) e.preventDefault();
});
@endif
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
