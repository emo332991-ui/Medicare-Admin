<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>MediCare Admin</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <style>
    .medical-navbar{background:linear-gradient(135deg,#0f172a,#1e293b)!important;border-bottom:1px solid rgba(255,255,255,.08);padding:14px 0;}
    .medical-navbar .navbar-brand{font-size:22px;font-weight:700;color:white!important;}
    .medical-navbar .navbar-brand i{color:#14b8a6;}
    .medical-navbar .nav-link{color:#cbd5e1!important;font-weight:500;padding:8px 14px!important;border-radius:8px;transition:.2s;margin:0 2px;}
    .medical-navbar .nav-link:hover,.medical-navbar .nav-link.active{color:white!important;background:rgba(255,255,255,.08);}
    .medical-navbar .nav-link i{margin-right:6px;}
    .medical-navbar .logout{color:#f87171!important;}
    .medical-navbar .logout:hover{background:rgba(239,68,68,.15)!important;color:#f87171!important;}
    .navbar-toggler{border:none!important;box-shadow:none!important;}
    .navbar-toggler-icon{filter:invert(1);}
  </style>
</head>
<body class="d-flex flex-column min-vh-100">

<nav class="navbar navbar-expand-lg medical-navbar">
  <div class="container">
    <a class="navbar-brand fw-bold" href="{{ route('admin.dashboard') }}">
      <i class="fa-solid fa-heart-pulse"></i> MediCare Admin
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="nav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="{{ route('admin.dashboard') }}"><i class="fa-solid fa-chart-line"></i> Dashboard</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ route('admin.patients.index') }}"><i class="fa-solid fa-user-injured"></i> Patients</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ route('admin.researchers.index') }}"><i class="fa-solid fa-user-doctor"></i> Researchers</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ route('admin.studies.index') }}"><i class="fa-solid fa-notes-medical"></i> Studies</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ route('admin.study-patients.index') }}"><i class="fa-solid fa-bed-pulse"></i> Study Patients</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ route('admin.uploads.index') }}"><i class="fa-solid fa-file-medical"></i> Uploads</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ route('admin.csv.index') }}"><i class="fa-solid fa-chart-pie"></i> AI Dashboard</a></li>
        <li class="nav-item">
          <form method="POST" action="{{ route('logout') }}" class="d-inline">
            @csrf
            <button type="submit" class="nav-link logout border-0 bg-transparent"><i class="fa-solid fa-right-from-bracket"></i> Logout</button>
          </form>
        </li>
      </ul>
    </div>
  </div>
</nav>

<div class="flex-grow-1">
  @yield('content')
</div>

<footer class="text-center py-4 mt-5" style="border-top:1px solid rgba(255,255,255,.05);">
  <p class="text-muted mb-0">© 2026 MediCare System - All Rights Reserved</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
