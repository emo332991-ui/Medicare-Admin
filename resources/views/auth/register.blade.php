<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>MediCare - Register</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<style>
  body{background:linear-gradient(135deg,#0f172a,#1e293b,#0f172a);min-height:100vh;font-family:'Segoe UI',sans-serif;overflow-x:hidden;}
  .register-wrapper{min-height:100vh;display:flex;justify-content:center;align-items:center;padding:40px 15px;}
  .register-card{width:100%;max-width:520px;background:rgba(255,255,255,.08);backdrop-filter:blur(15px);border:1px solid rgba(255,255,255,.12);border-radius:28px;padding:45px 35px;position:relative;overflow:hidden;box-shadow:0 15px 40px rgba(0,0,0,.35);animation:fadeIn .6s ease;}
  .register-card::before{content:'';position:absolute;width:220px;height:220px;border-radius:50%;background:#22c55e;top:-90px;right:-90px;opacity:.1;}
  .register-card::after{content:'';position:absolute;width:200px;height:200px;border-radius:50%;background:#3b82f6;bottom:-90px;left:-90px;opacity:.1;}
  .icon-box{width:90px;height:90px;margin:0 auto 18px;border-radius:50%;background:linear-gradient(135deg,#3b82f6,#2563eb);display:flex;justify-content:center;align-items:center;color:#fff;font-size:36px;box-shadow:0 10px 30px rgba(59,130,246,.4);}
  .auth-title{text-align:center;color:#fff;font-size:32px;font-weight:700;margin-bottom:8px;}
  .auth-subtitle{text-align:center;color:#cbd5e1;margin-bottom:30px;font-size:14.5px;}
  .form-group{margin-bottom:18px;position:relative;}
  .form-control{height:52px;border:1.5px solid rgba(255,255,255,.12);border-radius:14px;background:rgba(255,255,255,.09);color:#fff;padding-left:44px;transition:.2s;font-size:14.5px;width:100%;}
  .form-control:focus{background:rgba(255,255,255,.14);border-color:#3b82f6;box-shadow:0 0 0 3px rgba(59,130,246,.2);outline:none;color:#fff;}
  .form-control::placeholder{color:#94a3b8;}
  .form-control.is-invalid{border-color:#f87171!important;}
  .invalid-feedback{color:#f87171;font-size:12px;margin-top:5px;display:none;}
  .form-control.is-invalid~.invalid-feedback{display:block;}
  .input-icon{position:absolute;left:14px;top:50%;transform:translateY(-50%);color:#94a3b8;font-size:14px;pointer-events:none;}
  .strength-bar{height:4px;border-radius:4px;background:#1e293b;margin-top:6px;overflow:hidden;}
  .strength-fill{height:100%;width:0%;border-radius:4px;transition:.3s;}
  .strength-label{font-size:11px;color:#94a3b8;margin-top:4px;}
  .toggle-pwd{position:absolute;right:12px;top:50%;transform:translateY(-50%);background:none;border:none;color:#94a3b8;cursor:pointer;font-size:14px;padding:4px;transition:.2s;}
  .toggle-pwd:hover{color:#3b82f6;}
  .register-btn{height:52px;border:none;border-radius:14px;background:linear-gradient(135deg,#3b82f6,#2563eb);color:#fff;font-size:16px;font-weight:600;transition:.3s;width:100%;}
  .register-btn:hover{transform:translateY(-2px);box-shadow:0 12px 25px rgba(59,130,246,.35);}
  .bottom-text{text-align:center;margin-top:22px;color:#e2e8f0;font-size:14px;}
  .bottom-text a{color:#38bdf8;text-decoration:none;font-weight:600;}
  .bottom-text a:hover{text-decoration:underline;}
  .alert{border-radius:12px;font-size:14px;}
  @keyframes fadeIn{from{opacity:0;transform:translateY(28px)}to{opacity:1;transform:translateY(0)}}
  @media(max-width:576px){.register-card{padding:32px 20px;}.auth-title{font-size:26px;}}
</style>

<div class="register-wrapper">
  <div class="register-card">
    <div class="icon-box"><i class="fa-solid fa-user-plus"></i></div>
    <h2 class="auth-title">Create Account</h2>
    <p class="auth-subtitle">Join MediCare and start your smart healthcare journey.</p>

    @if(session('error'))
      <div class="alert alert-danger text-center auto-hide">{{ session('error') }}</div>
    @endif

    <form method="POST" action="{{ route('register') }}" id="registerForm" novalidate>
      @csrf

      <div class="form-group">
        <i class="fas fa-user input-icon"></i>
        <input type="text" name="name" id="nameInput"
               value="{{ old('name') }}"
               placeholder="Full Name"
               class="form-control" autocomplete="name">
        <div class="invalid-feedback" id="nameError"></div>
      </div>

      <div class="form-group">
        <i class="fas fa-envelope input-icon"></i>
        <input type="email" name="email" id="emailInput"
               value="{{ old('email') }}"
               placeholder="Email Address"
               class="form-control" autocomplete="email">
        <div class="invalid-feedback" id="emailError"></div>
      </div>

      <div class="form-group">
        <i class="fas fa-lock input-icon"></i>
        <input type="password" name="pass" id="passInput"
               placeholder="Password (min 8 chars)"
               class="form-control" autocomplete="new-password"
               oninput="checkStrength(this.value)">
        <button type="button" class="toggle-pwd" onclick="togglePass('passInput',this)">
          <i class="fas fa-eye"></i>
        </button>
        <div class="strength-bar"><div class="strength-fill" id="strengthFill"></div></div>
        <div class="strength-label" id="strengthLabel"></div>
        <div class="invalid-feedback" id="passError"></div>
      </div>

      <div class="form-group">
        <i class="fas fa-lock input-icon"></i>
        <input type="password" name="cpass" id="cpassInput"
               placeholder="Confirm Password"
               class="form-control" autocomplete="new-password">
        <button type="button" class="toggle-pwd" onclick="togglePass('cpassInput',this)">
          <i class="fas fa-eye"></i>
        </button>
        <div class="invalid-feedback" id="cpassError"></div>
      </div>

      <button type="submit" class="register-btn">
        <i class="fa-solid fa-user-check me-2"></i> Register
      </button>
    </form>

    <div class="bottom-text">
      Already have an account? <a href="{{ route('login') }}">Login here</a>
    </div>
  </div>
</div>

<script>
setTimeout(()=>{ document.querySelectorAll('.auto-hide').forEach(el=>el.style.display='none'); },3500);

function togglePass(id,btn){
  const f=document.getElementById(id),i=btn.querySelector('i');
  if(f.type==='password'){f.type='text';i.classList.replace('fa-eye','fa-eye-slash');}
  else{f.type='password';i.classList.replace('fa-eye-slash','fa-eye');}
}

function checkStrength(val){
  const fill=document.getElementById('strengthFill'), label=document.getElementById('strengthLabel');
  let score=0;
  if(val.length>=5)score++;if(val.length>=8)score++;
  if(/[A-Z]/.test(val))score++;if(/[0-9]/.test(val))score++;if(/[^A-Za-z0-9]/.test(val))score++;
  const map=[
    {pct:'0%',color:'',text:''},
    {pct:'25%',color:'#ef4444',text:'Weak'},
    {pct:'50%',color:'#f59e0b',text:'Fair'},
    {pct:'75%',color:'#3b82f6',text:'Good'},
    {pct:'90%',color:'#10b981',text:'Strong'},
    {pct:'100%',color:'#22c55e',text:'Very Strong'},
  ];
  const s=map[Math.min(score,5)];
  fill.style.width=s.pct;fill.style.background=s.color;
  label.textContent=s.text;label.style.color=s.color;
}

document.getElementById('registerForm').addEventListener('submit',function(e){
  let valid=true;
  const name=document.getElementById('nameInput'),email=document.getElementById('emailInput'),
        pass=document.getElementById('passInput'),cpass=document.getElementById('cpassInput');
  [name,email,pass,cpass].forEach(f=>f.classList.remove('is-invalid'));

  if(!name.value.trim()){name.classList.add('is-invalid');document.getElementById('nameError').textContent='Name is required.';valid=false;}
  else if(name.value.trim().length<2){name.classList.add('is-invalid');document.getElementById('nameError').textContent='Name must be at least 2 characters.';valid=false;}

  if(!email.value.trim()){email.classList.add('is-invalid');document.getElementById('emailError').textContent='Email is required.';valid=false;}
  else if(!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email.value.trim())){email.classList.add('is-invalid');document.getElementById('emailError').textContent='Enter a valid email.';valid=false;}

  if(!pass.value.trim()){pass.classList.add('is-invalid');document.getElementById('passError').textContent='Password is required.';valid=false;}
  else if(pass.value.trim().length<8){pass.classList.add('is-invalid');document.getElementById('passError').textContent='Minimum 8 characters.';valid=false;}

  if(!cpass.value.trim()){cpass.classList.add('is-invalid');document.getElementById('cpassError').textContent='Please confirm your password.';valid=false;}
  else if(cpass.value!==pass.value){cpass.classList.add('is-invalid');document.getElementById('cpassError').textContent='Passwords do not match.';valid=false;}

  if(!valid)e.preventDefault();
});
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
