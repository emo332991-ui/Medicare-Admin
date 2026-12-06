<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>MediCare</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <style>
    * { box-sizing: border-box; margin: 0; padding: 0; }
    html, body { height: 100%; }

    /* ── Navbar ── */
    .navbar-custom {
      background: rgba(255,255,255,.08);
      backdrop-filter: blur(20px);
      -webkit-backdrop-filter: blur(20px);
      border-radius: 18px;
      margin: 14px auto;
      width: 95%;
      box-shadow: 0 8px 32px rgba(0,0,0,.2);
      border: 1px solid rgba(255,255,255,.1);
      position: relative;
      z-index: 1000;
    }

    .navbar-brand {
      font-size: 24px;
      font-weight: 800;
      color: #fff !important;
      letter-spacing: -.3px;
    }
    .navbar-brand i { color: #22d3ee; }

    /* user button */
    .user-btn {
      background: rgba(255,255,255,.12) !important;
      border: 1px solid rgba(255,255,255,.15) !important;
      color: #fff !important;
      border-radius: 50px;
      font-weight: 600;
      font-size: 14px;
      display: flex;
      align-items: center;
      gap: 9px;
      padding: 6px 14px 6px 6px;
      transition: .2s;
    }
    .user-btn:hover { background: rgba(255,255,255,.22) !important; }
    .user-btn::after { display: none; } /* hide bootstrap caret */

    .user-btn .caret {
      font-size: 11px;
      opacity: .6;
      margin-left: 2px;
    }

    .navbar-avatar {
      width: 30px;
      height: 30px;
      border-radius: 50%;
      object-fit: cover;
      border: 2px solid rgba(255,255,255,.45);
      flex-shrink: 0;
    }
    .navbar-avatar-init {
      width: 30px;
      height: 30px;
      border-radius: 50%;
      background: linear-gradient(135deg, #14b8a6, #0f766e);
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 11px;
      font-weight: 800;
      color: #fff;
      flex-shrink: 0;
      border: 2px solid rgba(255,255,255,.3);
    }

    /* dropdown */
    .navbar-custom .dropdown-menu {
      z-index: 2000;
      margin-top: 8px;
      border-radius: 16px;
      border: 1px solid rgba(255,255,255,.12) !important;
      box-shadow: 0 16px 40px rgba(0,0,0,.4);
      background: rgba(22,18,50,.97);
      backdrop-filter: blur(20px);
      min-width: 200px;
      padding: 8px;
    }

    /* dropdown header: avatar + name + role */
    .dd-header {
      display: flex;
      align-items: center;
      gap: 11px;
      padding: 8px 12px 12px;
      border-bottom: 1px solid rgba(255,255,255,.08);
      margin-bottom: 6px;
    }
    .dd-header-avatar {
      width: 42px; height: 42px;
      border-radius: 50%;
      object-fit: cover;
      border: 2px solid rgba(20,184,166,.45);
      flex-shrink: 0;
    }
    .dd-header-avatar-init {
      width: 42px; height: 42px;
      border-radius: 50%;
      background: linear-gradient(135deg, #14b8a6, #0f766e);
      display: flex; align-items: center; justify-content: center;
      font-size: 15px; font-weight: 800; color: #fff; flex-shrink: 0;
      border: 2px solid rgba(20,184,166,.3);
    }
    .dd-name { font-size: 14px; font-weight: 700; color: #f1f5f9; line-height: 1.2; }
    .dd-badge {
      display: inline-block;
      margin-top: 3px;
      font-size: 10px; font-weight: 700;
      padding: 2px 8px;
      border-radius: 20px;
      background: rgba(20,184,166,.15);
      color: #14b8a6;
      border: 1px solid rgba(20,184,166,.25);
      text-transform: uppercase;
      letter-spacing: .4px;
    }

    .navbar-custom .dropdown-item {
      color: rgba(255,255,255,.82);
      border-radius: 10px;
      padding: 9px 13px;
      font-size: 13.5px;
      font-weight: 500;
      transition: background .15s;
      display: flex;
      align-items: center;
      gap: 9px;
    }
    .navbar-custom .dropdown-item i {
      width: 16px;
      text-align: center;
      color: rgba(255,255,255,.45);
    }
    .navbar-custom .dropdown-item:hover {
      background: rgba(255,255,255,.09);
      color: #fff;
    }
    .navbar-custom .dropdown-item:hover i { color: #14b8a6; }
    .navbar-custom .dropdown-item.text-danger { color: #f87171 !important; }
    .navbar-custom .dropdown-item.text-danger i { color: #f87171 !important; }
    .navbar-custom .dropdown-item.text-danger:hover { background: rgba(239,68,68,.1) !important; }
    .navbar-custom .dropdown-divider { border-color: rgba(255,255,255,.08); margin: 4px 4px; }

    /* guest buttons */
    .btn-nav-login {
      border: 1px solid rgba(255,255,255,.2);
      color: #fff;
      border-radius: 50px;
      padding: 8px 20px;
      font-size: 14px;
      font-weight: 600;
      transition: .2s;
      text-decoration: none;
    }
    .btn-nav-login:hover { background: rgba(255,255,255,.1); color: #fff; }
    .btn-nav-register {
      background: linear-gradient(135deg, #06b6d4, #3b82f6);
      color: #fff;
      border: none;
      border-radius: 50px;
      padding: 8px 20px;
      font-size: 14px;
      font-weight: 600;
      transition: .2s;
      text-decoration: none;
      box-shadow: 0 4px 14px rgba(59,130,246,.3);
    }
    .btn-nav-register:hover { transform: translateY(-2px); box-shadow: 0 8px 22px rgba(59,130,246,.45); color: #fff; }

    /* ── Toast alerts ── */
    .custom-alert{position:fixed;top:22px;right:22px;min-width:300px;max-width:400px;background:#fff;border-radius:14px;box-shadow:0 12px 36px rgba(0,0,0,.18);display:flex;align-items:center;padding:14px 16px;z-index:99999;animation:slideIn .4s ease;overflow:hidden;}
    .success-alert{border-left:4px solid #22c55e;}
    .error-alert{border-left:4px solid #ef4444;}
    .alert-icon{width:38px;height:38px;border-radius:50%;display:flex;align-items:center;justify-content:center;margin-right:11px;font-size:17px;flex-shrink:0;}
    .success-alert .alert-icon{background:#dcfce7;color:#16a34a;}
    .error-alert   .alert-icon{background:#fee2e2;color:#dc2626;}
    .alert-content{flex:1;font-size:13.5px;font-weight:500;color:#1e293b;line-height:1.4;}
    .alert-close{background:none;border:none;color:#94a3b8;font-size:16px;cursor:pointer;padding:2px 4px;}
    .hide-alert{animation:slideOut .3s forwards;}
    .toast-progress{position:absolute;bottom:0;left:0;height:3px;width:100%;animation:progress 4s linear forwards;}
    .success-alert .toast-progress{background:#22c55e;}
    .error-alert   .toast-progress{background:#ef4444;}
    @keyframes progress{from{width:100%}to{width:0%}}
    @keyframes slideIn{from{opacity:0;transform:translateX(110%)}to{opacity:1;transform:translateX(0)}}
    @keyframes slideOut{to{opacity:0;transform:translateX(110%)}}
  </style>
</head>
<body>

{{-- ══ NAVBAR ══ --}}
<nav class="navbar navbar-expand-lg navbar-custom">
  <div class="container">
    <a class="navbar-brand" href="{{ route('home') }}">
      <i class="fa-solid fa-heart-pulse"></i> MediCare
    </a>

    <div class="ms-auto d-flex align-items-center gap-2">
      @auth
        <div class="dropdown">
          @php
            $u = auth()->user();
            $initials = strtoupper(substr($u->name, 0, 2));
            // Determine correct avatar URL
            $avatarUrl = null;
            if ($u->profile_picture) {
                $pic = $u->profile_picture;
                if (str_starts_with($pic, 'profiles/') || str_starts_with($pic, 'temp/')) {
                    $avatarUrl = asset('storage/' . $pic);
                } else {
                    $avatarUrl = asset('images/researchers/' . $pic);
                }
            }
          @endphp
          <button class="user-btn dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
            @if($avatarUrl)
              <img src="{{ $avatarUrl }}" alt="avatar" class="navbar-avatar">
            @else
              <div class="navbar-avatar-init">{{ $initials }}</div>
            @endif
            {{ $u->name }}
            <i class="fas fa-chevron-down caret"></i>
          </button>

          <ul class="dropdown-menu dropdown-menu-end">

            {{-- Header --}}
            <li>
              <div class="dd-header">
                @if($avatarUrl)
                  <img src="{{ $avatarUrl }}" alt="avatar" class="dd-header-avatar">
                @else
                  <div class="dd-header-avatar-init">{{ $initials }}</div>
                @endif
                <div>
                  <div class="dd-name">{{ $u->name }}</div>
                  <span class="dd-badge">{{ strtoupper($u->role) }}</span>
                </div>
              </div>
            </li>

            {{-- Admin-only: Admin Dashboard --}}
            @if($u->role === 'admin')
            <li>
              <a class="dropdown-item" href="{{ route('admin.dashboard') }}">
                <i class="fas fa-gauge-high"></i> Admin Dashboard
              </a>
            </li>
            <li><hr class="dropdown-divider"></li>
            @endif

            {{-- Sign Out --}}
            <li>
              <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="dropdown-item text-danger w-100 text-start border-0 bg-transparent">
                  <i class="fas fa-right-from-bracket"></i> Sign Out
                </button>
              </form>
            </li>

          </ul>
        </div>
      @else
        <a href="{{ route('login') }}" class="btn-nav-login">Login</a>
        <a href="{{ route('register') }}" class="btn-nav-register">Register</a>
      @endauth
    </div>
  </div>
</nav>

{{-- Toast alerts --}}
@if(session('success'))
<div class="custom-alert success-alert">
  <div class="alert-icon"><i class="fas fa-circle-check"></i></div>
  <div class="alert-content">{{ session('success') }}</div>
  <button class="alert-close" onclick="closeAlert(this)"><i class="fas fa-xmark"></i></button>
  <div class="toast-progress"></div>
</div>
@endif
@if(session('error'))
<div class="custom-alert error-alert">
  <div class="alert-icon"><i class="fas fa-circle-xmark"></i></div>
  <div class="alert-content">{{ session('error') }}</div>
  <button class="alert-close" onclick="closeAlert(this)"><i class="fas fa-xmark"></i></button>
  <div class="toast-progress"></div>
</div>
@endif

@yield('content')

<footer class="text-center py-4 mt-5" style="border-top:1px solid rgba(255,255,255,.05);">
  <p style="color:rgba(255,255,255,.3);font-size:13px;margin:0;">© 2026 MediCare System — All Rights Reserved</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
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
</script>
@stack('scripts')
</body>
</html>
