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
  .strength-bar{height:4px;border-radius:4px;background:rgba(255,255,255,.1);margin-top:6px;overflow:hidden;}
  .strength-fill{height:100%;width:0%;border-radius:4px;transition:.3s;}
  .strength-label{font-size:11px;color:#94a3b8;margin-top:4px;}
  .action-btn{height:52px;border:none;border-radius:14px;background:linear-gradient(135deg,#a855f7,#7c3aed);color:#fff;font-size:16px;font-weight:600;transition:.3s;width:100%;}
  .action-btn:hover{transform:translateY(-2px);box-shadow:0 12px 25px rgba(168,85,247,.35);}
  .back-link{display:block;text-align:center;margin-top:14px;color:#64748b;font-size:13px;text-decoration:none;}
  .back-link:hover{color:#94a3b8;}
  .alert{border-radius:12px;font-size:14px;}
  @keyframes fadeIn{from{opacity:0;transform:translateY(28px)}to{opacity:1;transform:translateY(0)}}
  @media(max-width:480px){.reset-card{padding:32px 20px;}}
</style>

<div class="reset-wrapper">
  <div class="reset-card">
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
               placeholder="New password (min 8 chars)"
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
  </div>
</div>

<script>
setTimeout(()=>{ document.querySelectorAll('.auto-hide').forEach(el=>el.style.display='none'); },4000);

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
  } else if (pass.value.trim().length < 8) {
    pass.classList.add('is-invalid'); passErr.textContent = 'Minimum 8 characters.'; valid = false;
  }
  if (!cpass.value.trim()) {
    cpass.classList.add('is-invalid'); cpassErr.textContent = 'Please confirm your password.'; valid = false;
  } else if (cpass.value !== pass.value) {
    cpass.classList.add('is-invalid'); cpassErr.textContent = 'Passwords do not match.'; valid = false;
  }
  if (!valid) e.preventDefault();
});
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
