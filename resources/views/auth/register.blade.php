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
  *{box-sizing:border-box;margin:0;padding:0;}
  body{background:linear-gradient(135deg,#0f172a,#1e293b,#0f172a);height:100vh;overflow:hidden;font-family:'Segoe UI',sans-serif;}

  /* ── Page wrapper ── */
  .page{height:100vh;display:flex;align-items:center;justify-content:center;padding:0 16px;}

  /* ── Card ── */
  .reg-card{width:100%;max-width:960px;background:rgba(255,255,255,.08);backdrop-filter:blur(18px);border:1px solid rgba(255,255,255,.13);border-radius:28px;overflow:hidden;box-shadow:0 20px 60px rgba(0,0,0,.4);animation:fadeIn .55s ease;display:flex;flex-direction:row;}

  /* ── LEFT: avatar panel ── */
  .avatar-panel{width:250px;flex-shrink:0;background:linear-gradient(160deg,rgba(59,130,246,.22),rgba(34,197,94,.12));border-right:1px solid rgba(255,255,255,.1);display:flex;flex-direction:column;align-items:center;justify-content:center;padding:32px 22px;gap:16px;}
  .av-ring{width:130px;height:130px;border-radius:50%;border:3px solid rgba(59,130,246,.5);padding:3px;background:rgba(255,255,255,.05);cursor:pointer;transition:.25s;position:relative;}
  .av-ring:hover{border-color:#3b82f6;box-shadow:0 0 0 8px rgba(59,130,246,.15);}
  .av-img{width:100%;height:100%;border-radius:50%;object-fit:cover;display:block;}
  .av-overlay{position:absolute;inset:0;border-radius:50%;background:rgba(15,23,42,.55);display:flex;align-items:center;justify-content:center;opacity:0;transition:.2s;}
  .av-ring:hover .av-overlay{opacity:1;}
  .av-overlay i{color:#fff;font-size:26px;}
  #profilePictureInput{display:none;}
  .av-label{color:#cbd5e1;font-size:12.5px;text-align:center;line-height:1.6;}
  .av-label strong{color:#fff;display:block;font-size:13.5px;margin-bottom:2px;}
  .av-badge{display:inline-block;background:rgba(99,102,241,.2);border:1px solid rgba(99,102,241,.4);color:#a5b4fc;font-size:10.5px;padding:2px 8px;border-radius:20px;margin-top:2px;}
  .av-filename{color:#38bdf8;font-size:11px;text-align:center;max-width:200px;word-break:break-all;min-height:16px;}

  /* brand icon + title inside panel */
  .av-brand{text-align:center;}
  .av-brand .icon-box{width:52px;height:52px;border-radius:50%;background:linear-gradient(135deg,#3b82f6,#2563eb);display:flex;align-items:center;justify-content:center;color:#fff;font-size:22px;margin:0 auto 8px;box-shadow:0 6px 20px rgba(59,130,246,.35);}
  .av-brand h2{color:#fff;font-size:17px;font-weight:700;margin:0;}
  .av-brand p{color:#94a3b8;font-size:12px;margin:3px 0 0;}

  /* ── RIGHT: form panel ── */
  .form-panel{flex:1;padding:32px 32px 26px;display:flex;flex-direction:column;justify-content:space-between;min-width:0;}

  .form-title{color:#fff;font-size:22px;font-weight:700;margin-bottom:4px;}
  .form-sub{color:#94a3b8;font-size:13px;margin-bottom:18px;}

  /* two-column grid */
  .fields-grid{display:grid;grid-template-columns:1fr 1fr;gap:12px 16px;}

  .f-group{position:relative;}
  .f-label{color:#94a3b8;font-size:11.5px;font-weight:500;margin-bottom:5px;display:flex;align-items:center;gap:5px;}
  .f-label i{color:#3b82f6;font-size:11px;}
  .f-wrap{position:relative;}
  .f-ctrl{height:46px;border:1.5px solid rgba(255,255,255,.22);border-radius:12px;background:rgba(255,255,255,.08);color:#fff;padding-left:42px;padding-right:12px;font-size:14px;width:100%;transition:.2s;outline:none;}
  .f-ctrl:focus{background:rgba(255,255,255,.14);border-color:#3b82f6;box-shadow:0 0 0 3px rgba(59,130,246,.2);color:#fff;}
  .f-ctrl::placeholder{color:#475569;}
  .f-ctrl.err{border-color:#f87171;box-shadow:0 0 0 3px rgba(248,113,113,.18);}
  .f-ico{position:absolute;left:13px;top:50%;transform:translateY(-50%);color:#64748b;font-size:13px;pointer-events:none;z-index:1;}
  .toggle-pwd{position:absolute;right:11px;top:50%;transform:translateY(-50%);background:none;border:none;color:#64748b;cursor:pointer;font-size:13px;z-index:2;padding:4px;transition:.2s;}
  .toggle-pwd:hover{color:#3b82f6;}
  input[type="password"]::-ms-reveal,input[type="password"]::-ms-clear{display:none!important;}

  /* submit row */
  .submit-row{margin-top:16px;}
  .reg-btn{height:46px;width:100%;display:block;border:none;border-radius:12px;background:linear-gradient(135deg,#3b82f6,#2563eb);color:#fff;font-size:15px;font-weight:600;transition:.3s;}
  .reg-btn:hover{transform:translateY(-2px);box-shadow:0 10px 22px rgba(59,130,246,.35);}
  .login-link{color:#94a3b8;font-size:13px;text-align:center;margin-top:10px;}
  .login-link a{color:#38bdf8;text-decoration:none;font-weight:600;}
  .login-link a:hover{text-decoration:underline;}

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

  /* ── Responsive: stack on small screens ── */
  @media(max-width:640px){
    body{overflow-y:auto;height:auto;}
    .page{height:auto;padding:20px 12px;align-items:flex-start;}
    .reg-card{flex-direction:column;max-width:100%;}
    .avatar-panel{width:100%;border-right:none;border-bottom:1px solid rgba(255,255,255,.1);flex-direction:row;padding:20px;justify-content:flex-start;gap:20px;}
    .av-brand{display:none;}
    .fields-grid{grid-template-columns:1fr;}
    .fields-grid .full{grid-column:1;}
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
  <div class="reg-card">

    {{-- ── LEFT: Avatar + brand ── --}}
    <div class="avatar-panel">
      <div class="av-brand">
        <div class="icon-box"><i class="fa-solid fa-heart-pulse"></i></div>
        <h2>MediCare</h2>
        <p>Smart Healthcare</p>
      </div>

      <input type="file" name="profile_picture" id="profilePictureInput"
             accept="image/jpeg,image/png,image/gif,image/webp" form="registerForm">

      <label for="profilePictureInput" style="cursor:pointer;">
        <div class="av-ring" title="Click to upload photo">
          <img id="avatarPreview"
               src="{{ asset('images/default-avatar.svg') }}"
               alt="Profile picture"
               class="av-img"
               onerror="this.src='data:image/svg+xml,%3Csvg xmlns=\'http://www.w3.org/2000/svg\' viewBox=\'0 0 100 100\'%3E%3Ccircle cx=\'50\' cy=\'50\' r=\'50\' fill=\'%231e293b\'/%3E%3Ccircle cx=\'50\' cy=\'38\' r=\'18\' fill=\'%2394a3b8\'/%3E%3Cellipse cx=\'50\' cy=\'82\' rx=\'28\' ry=\'20\' fill=\'%2394a3b8\'/%3E%3C/svg%3E'">
          <div class="av-overlay"><i class="fas fa-camera"></i></div>
        </div>
      </label>

      <div class="av-label">
        <strong>Profile Photo</strong>
        Click to upload
      </div>
      <div class="av-badge">Optional</div>
      <div class="av-filename" id="avFilename">No file chosen</div>
    </div>

    {{-- ── RIGHT: Form ── --}}
    <div class="form-panel">
      <div>
        <div class="form-title">Create Account</div>
        <div class="form-sub">Join MediCare and start your smart healthcare journey.</div>

        <form method="POST" action="{{ route('register') }}" id="registerForm" novalidate
              enctype="multipart/form-data">
          @csrf

          <div class="fields-grid">

            {{-- Name --}}
            <div class="f-group">
              <div class="f-label"><i class="fas fa-user"></i> Full Name</div>
              <div class="f-wrap">
                <i class="fas fa-user f-ico"></i>
                <input type="text" name="name" id="nameInput" value="{{ old('name') }}"
                       placeholder="Full Name" class="f-ctrl" autocomplete="name">
              </div>
            </div>

            {{-- Email --}}
            <div class="f-group">
              <div class="f-label"><i class="fas fa-envelope"></i> Email Address</div>
              <div class="f-wrap">
                <i class="fas fa-envelope f-ico"></i>
                <input type="email" name="email" id="emailInput" value="{{ old('email') }}"
                       placeholder="you@example.com" class="f-ctrl" autocomplete="email">
              </div>
            </div>

            {{-- Password --}}
            <div class="f-group">
              <div class="f-label"><i class="fas fa-lock"></i> Password</div>
              <div class="f-wrap">
                <i class="fas fa-lock f-ico"></i>
                <input type="password" name="pass" id="passInput"
                       placeholder="Min. 6 characters" class="f-ctrl" autocomplete="new-password">
                <button type="button" class="toggle-pwd" onclick="togglePass('passInput',this)">
                  <i class="fas fa-eye"></i>
                </button>
              </div>
            </div>

            {{-- Confirm Password --}}
            <div class="f-group">
              <div class="f-label"><i class="fas fa-lock"></i> Confirm Password</div>
              <div class="f-wrap">
                <i class="fas fa-lock f-ico"></i>
                <input type="password" name="cpass" id="cpassInput"
                       placeholder="Re-enter password" class="f-ctrl" autocomplete="new-password">
                <button type="button" class="toggle-pwd" onclick="togglePass('cpassInput',this)">
                  <i class="fas fa-eye"></i>
                </button>
              </div>
            </div>

            {{-- Phone --}}
            <div class="f-group">
              <div class="f-label"><i class="fas fa-phone"></i> Phone Number</div>
              <div class="f-wrap">
                <i class="fas fa-phone f-ico"></i>
                <input type="text" name="phone" id="phoneInput" value="{{ old('phone') }}"
                       placeholder="e.g. +20 10 0000 0000" class="f-ctrl" autocomplete="tel" maxlength="20">
              </div>
            </div>

            {{-- Address --}}
            <div class="f-group">
              <div class="f-label"><i class="fas fa-location-dot"></i> Address</div>
              <div class="f-wrap">
                <i class="fas fa-location-dot f-ico"></i>
                <input type="text" name="address" id="addressInput" value="{{ old('address') }}"
                       placeholder="City, Country" class="f-ctrl" autocomplete="street-address" maxlength="255">
              </div>
            </div>

          </div>{{-- /fields-grid --}}
        </form>
      </div>

      <div class="submit-row">
        <button type="submit" form="registerForm" class="reg-btn">
          <i class="fa-solid fa-user-check me-1"></i> Register
        </button>
        <div class="login-link">Already have an account? <a href="{{ route('login') }}">Login</a></div>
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
}

/* Avatar preview */
document.getElementById('profilePictureInput').addEventListener('change',function(){
  var file=this.files[0];
  if(!file)return;
  if(!['image/jpeg','image/png','image/gif','image/webp'].includes(file.type)){
    showAlert('error','Please choose a JPG, PNG, GIF or WEBP image.');
    this.value='';return;
  }
  if(file.size>2*1024*1024){
    showAlert('error','Image must not exceed 2MB.');
    this.value='';return;
  }
  var r=new FileReader();
  r.onload=function(e){document.getElementById('avatarPreview').src=e.target.result;};
  r.readAsDataURL(file);
  var n=file.name;
  document.getElementById('avFilename').textContent=n.length>22?n.substring(0,19)+'...':n;
});

/* Form validation */
document.getElementById('registerForm').addEventListener('submit',function(e){
  var name=document.getElementById('nameInput');
  var email=document.getElementById('emailInput');
  var pass=document.getElementById('passInput');
  var cpass=document.getElementById('cpassInput');
  [name,email,pass,cpass].forEach(function(f){f.classList.remove('err');});

  if(!name.value.trim()){e.preventDefault();name.classList.add('err');showAlert('error','Full name is required.');name.focus();return;}
  if(name.value.trim().length<2){e.preventDefault();name.classList.add('err');showAlert('error','Name must be at least 2 characters.');name.focus();return;}
  if(!email.value.trim()){e.preventDefault();email.classList.add('err');showAlert('error','Email address is required.');email.focus();return;}
  if(!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email.value.trim())){e.preventDefault();email.classList.add('err');showAlert('error','Please enter a valid email address.');email.focus();return;}
  if(!pass.value){e.preventDefault();pass.classList.add('err');showAlert('error','Password is required.');pass.focus();return;}
  if(pass.value.length<6){e.preventDefault();pass.classList.add('err');showAlert('error','Password must be at least 6 characters.');pass.focus();return;}
  if(!cpass.value){e.preventDefault();cpass.classList.add('err');showAlert('error','Please confirm your password.');cpass.focus();return;}
  if(cpass.value!==pass.value){e.preventDefault();cpass.classList.add('err');showAlert('error','Passwords do not match.');cpass.focus();return;}
});
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
