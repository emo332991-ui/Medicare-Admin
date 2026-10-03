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
  .form-control{height:52px;border-radius:13px;border:1.5px solid rgba(255,255,255,.12);background:rgba(255,255,255,.1);color:#fff;padding-left:44px;transition:.2s;font-size:14.5px;width:100%;}
  .form-control:focus{background:rgba(255,255,255,.16);border-color:#f59e0b;box-shadow:0 0 0 3px rgba(245,158,11,.2);outline:none;color:#fff;}
  .form-control::placeholder{color:#94a3b8;}
  .form-control.is-invalid{border-color:#f87171!important;}
  .input-icon{position:absolute;left:14px;top:50%;transform:translateY(-50%);color:#94a3b8;font-size:15px;pointer-events:none;}
  .submit-btn{height:52px;border:none;border-radius:13px;background:linear-gradient(135deg,#f59e0b,#d97706);color:#fff;font-size:16px;font-weight:600;transition:.3s;width:100%;}
  .submit-btn:hover{transform:translateY(-2px);box-shadow:0 10px 20px rgba(245,158,11,.35);}
  .bottom-text{text-align:center;margin-top:22px;color:#94a3b8;font-size:13px;}
  .bottom-text a{color:#f59e0b;text-decoration:none;font-weight:600;}
  .bottom-text a:hover{text-decoration:underline;}
  .alert{border-radius:12px;font-size:14px;}
  @keyframes fadeIn{from{opacity:0;transform:translateY(28px)}to{opacity:1;transform:translateY(0)}}
  @media(max-width:576px){.forgot-card{padding:32px 20px;}.auth-title{font-size:24px;}}
</style>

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

    @if(session('error'))
      <div class="alert alert-danger text-center auto-hide">{{ session('error') }}</div>
    @endif
    @if(session('success'))
      <div class="alert alert-success text-center auto-hide">{{ session('success') }}</div>
    @endif

    <form method="POST" action="{{ route('password.email') }}" id="forgotForm" novalidate>
      @csrf

      <div class="form-group">
        <i class="fas fa-envelope input-icon"></i>
        <input type="email" name="email" id="emailInput"
               value="{{ old('email') }}"
               placeholder="Enter your email address"
               class="form-control" autocomplete="email" required>
        <div class="invalid-feedback" id="emailError" style="color:#f87171;font-size:12px;margin-top:5px;display:none;"></div>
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
setTimeout(()=>{ document.querySelectorAll('.auto-hide').forEach(el=>el.style.display='none'); },4000);

document.getElementById('forgotForm').addEventListener('submit', function(e) {
  const email    = document.getElementById('emailInput');
  const emailErr = document.getElementById('emailError');
  email.classList.remove('is-invalid');
  emailErr.style.display = 'none';

  if (!email.value.trim()) {
    email.classList.add('is-invalid');
    emailErr.textContent = 'Email is required.';
    emailErr.style.display = 'block';
    e.preventDefault();
  } else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email.value.trim())) {
    email.classList.add('is-invalid');
    emailErr.textContent = 'Enter a valid email address.';
    emailErr.style.display = 'block';
    e.preventDefault();
  }
});
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
