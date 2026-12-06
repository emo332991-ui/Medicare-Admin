@extends('layouts.app')

@section('content')
@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
@endpush

<style>
  @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');
  *{margin:0;padding:0;box-sizing:border-box;}
  html{scroll-behavior:smooth;}
  body{font-family:'Poppins',sans-serif;background:#0f172a;color:white;overflow-x:hidden;}
  a{text-decoration:none;}
  .hero{min-height:100vh;background:linear-gradient(135deg,#0f172a 0%,#1e3a5f 50%,#0f172a 100%);display:flex;align-items:center;position:relative;}
  .hero::before{content:'';position:absolute;width:500px;height:500px;background:#06b6d4;border-radius:50%;filter:blur(180px);top:-120px;right:-120px;opacity:.35;}
  .hero-content{position:relative;z-index:2;}
  .hero small{color:#22d3ee;letter-spacing:3px;font-weight:600;}
  .hero h1{font-size:72px;font-weight:700;margin:20px 0;line-height:1.1;}
  .hero p{color:#cbd5e1;font-size:18px;max-width:650px;line-height:1.8;}
  .hero-buttons{margin-top:35px;display:flex;gap:15px;flex-wrap:wrap;}
  .btn-custom{padding:14px 35px;border-radius:60px;font-weight:600;transition:.3s;}
  .btn-primary-custom{background:linear-gradient(45deg,#06b6d4,#3b82f6);border:none;color:white;}
  .btn-primary-custom:hover{transform:translateY(-4px);box-shadow:0 15px 30px rgba(59,130,246,.3);}
  .btn-outline-custom{border:1px solid rgba(255,255,255,.2);color:white;backdrop-filter:blur(10px);}
  .btn-outline-custom:hover{background:white;color:#0f172a;}
  .section{padding:110px 0;position:relative;}
  .section-title{text-align:center;margin-bottom:70px;}
  .section-title span{color:#22d3ee;font-weight:600;letter-spacing:2px;}
  .section-title h2{font-size:48px;margin-top:15px;font-weight:700;}
  .section-title p{color:#94a3b8;margin-top:15px;}
  .feature-card{background:rgba(255,255,255,.05);border:1px solid rgba(255,255,255,.08);backdrop-filter:blur(14px);border-radius:28px;padding:40px 30px;transition:.4s;height:100%;}
  .feature-card:hover{transform:translateY(-10px);border-color:#22d3ee;box-shadow:0 20px 40px rgba(0,0,0,.3);}
  .feature-icon{width:75px;height:75px;display:flex;align-items:center;justify-content:center;border-radius:20px;font-size:30px;margin-bottom:25px;background:linear-gradient(45deg,#06b6d4,#3b82f6);}
  .feature-card h4{margin-bottom:15px;font-weight:600;}
  .feature-card p{color:#94a3b8;line-height:1.8;}
  .team-card{background:#111827;border:none;overflow:hidden;border-radius:30px;transition:.4s;}
  .team-card:hover{transform:translateY(-12px);}
  .team-card img{width:100%;height:380px;object-fit:cover;}
  .team-card .card-body{padding:30px;}
  .team-card h5{font-size:24px;margin-bottom:10px;}
  .team-card p{color:#22d3ee;}
  .stats{background:linear-gradient(45deg,#06b6d4,#3b82f6);border-radius:40px;padding:60px 40px;}
  .stat-box{text-align:center;}
  .stat-box h2{font-size:55px;font-weight:700;}
  .stat-box p{margin-top:10px;font-size:18px;}
  .cta{text-align:center;padding:120px 20px;}
  .cta h2{font-size:52px;font-weight:700;margin-bottom:20px;}
  .cta p{color:#94a3b8;max-width:700px;margin:auto;line-height:1.8;}
  @media(max-width:992px){.hero{text-align:center;padding:120px 0;}.hero h1{font-size:50px;}.section-title h2{font-size:38px;}.cta h2{font-size:40px;}}
  @media(max-width:768px){.hero h1{font-size:38px;}.hero p{font-size:16px;}.section{padding:80px 0;}.section-title h2{font-size:30px;}.stat-box h2{font-size:38px;}}
</style>

{{-- HERO --}}
<section class="hero">
  <div class="container">
    <div class="hero-content">
      <small>ADVANCED HEALTHCARE PLATFORM</small>
      <h1>Future Of <br>Medical Management</h1>
      <p>A modern healthcare platform designed for hospitals, clinics, doctors, and medical researchers with smart patient management and secure medical systems.</p>
      <div class="hero-buttons">
        @auth
          <button onclick="document.getElementById('addPatientModal').classList.add('active')"
                  class="btn btn-custom btn-primary-custom">
            <i class="fas fa-user-plus me-2"></i>Add Patient
          </button>
        @endauth
        <a href="#features" class="btn btn-custom btn-outline-custom">Learn More</a>
      </div>
    </div>
  </div>
</section>

{{-- FEATURES --}}
<section class="section" id="features">
  <div class="container">
    <div class="section-title">
      <span>CORE FEATURES</span>
      <h2>Smart Medical Services</h2>
      <p>Designed to simplify healthcare operations professionally</p>
    </div>
    <div class="row g-4">
      <div class="col-lg-3 col-md-6">
        <div class="feature-card">
          <div class="feature-icon"><i class="fa fa-user-injured"></i></div>
          <h4>Patients</h4>
          <p>Manage patient records, history, and healthcare information securely.</p>
        </div>
      </div>
      <div class="col-lg-3 col-md-6">
        <div class="feature-card">
          <div class="feature-icon"><i class="fa fa-user-doctor"></i></div>
          <h4>Doctors</h4>
          <p>Connect healthcare professionals and specialists inside one system.</p>
        </div>
      </div>
      <div class="col-lg-3 col-md-6">
        <div class="feature-card">
          <div class="feature-icon"><i class="fa fa-notes-medical"></i></div>
          <h4>Research</h4>
          <p>Clinical studies and advanced medical research management tools.</p>
        </div>
      </div>
      <div class="col-lg-3 col-md-6">
        <div class="feature-card">
          <div class="feature-icon"><i class="fa fa-shield"></i></div>
          <h4>Security</h4>
          <p>Advanced protection for sensitive medical data and patient privacy.</p>
        </div>
      </div>
    </div>
  </div>
</section>

{{-- TEAM --}}
<section class="section">
  <div class="container">
    <div class="section-title">
      <span>OUR TEAM</span>
      <h2>Medical Professionals</h2>
    </div>
    <div class="row g-4">
      <div class="col-lg-4 col-md-6">
        <div class="card team-card">
          <img src="https://placehold.co/400x380?text=Dr.+Ahmed" alt="Dr. Ahmed Hassan">
          <div class="card-body text-center">
            <h5>Dr. Ahmed Hassan</h5>
            <p>Cardiology Specialist</p>
          </div>
        </div>
      </div>
      <div class="col-lg-4 col-md-6">
        <div class="card team-card">
          <img src="https://placehold.co/400x380?text=Dr.+Sara" alt="Dr. Sara Ali">
          <div class="card-body text-center">
            <h5>Dr. Sara Ali</h5>
            <p>Neurology Expert</p>
          </div>
        </div>
      </div>
      <div class="col-lg-4 col-md-6">
        <div class="card team-card">
          <img src="https://placehold.co/400x380?text=Dr.+Mohamed" alt="Dr. Mohamed Adel">
          <div class="card-body text-center">
            <h5>Dr. Mohamed Adel</h5>
            <p>Research Scientist</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

{{-- STATS --}}
<section class="section">
  <div class="container">
    <div class="stats">
      <div class="row g-4">
        <div class="col-lg-3 col-md-6"><div class="stat-box"><h2>{{ $patientCount }}</h2><p>Patients</p></div></div>
        <div class="col-lg-3 col-md-6"><div class="stat-box"><h2>{{ $researcherCount }}</h2><p>Researchers</p></div></div>
        <div class="col-lg-3 col-md-6"><div class="stat-box"><h2>{{ $studyCount }}</h2><p>Medical Studies</p></div></div>
        <div class="col-lg-3 col-md-6"><div class="stat-box"><h2>24/7</h2><p>Medical Support</p></div></div>
      </div>
    </div>
  </div>
</section>

{{-- CTA --}}
<section class="cta">
  <div class="container">
    <h2>Revolutionizing Healthcare Technology</h2>
    <p>Build a smarter and more connected medical environment with modern healthcare solutions designed for the future.</p>
    <a href="{{route('register')}}" class="btn btn-custom btn-primary-custom mt-4">Start Now</a>
  </div>
</section>
@endsection

@auth
{{-- ══════════════════════════════════════
     ADD PATIENT MODAL
══════════════════════════════════════ --}}
<style>
  /* ── Overlay ── */
  .ap-overlay{display:none;position:fixed;inset:0;background:rgba(0,0,0,.65);backdrop-filter:blur(6px);z-index:99999;align-items:center;justify-content:center;padding:20px;}
  .ap-overlay.active{display:flex;}

  /* ── Modal card ── */
  .ap-modal{background:#0f1729;border:1px solid rgba(255,255,255,.1);border-radius:24px;width:100%;max-width:780px;max-height:90vh;display:flex;flex-direction:column;box-shadow:0 30px 80px rgba(0,0,0,.6);animation:apPop .3s cubic-bezier(.34,1.56,.64,1);}
  @keyframes apPop{from{opacity:0;transform:scale(.93) translateY(20px)}to{opacity:1;transform:none}}

  /* ── Modal header ── */
  .ap-head{display:flex;align-items:center;justify-content:space-between;padding:20px 26px;border-bottom:1px solid rgba(255,255,255,.08);flex-shrink:0;}
  .ap-head-title{display:flex;align-items:center;gap:12px;font-size:18px;font-weight:800;color:#f8fafc;}
  .ap-head-icon{width:40px;height:40px;border-radius:12px;background:linear-gradient(135deg,#06b6d4,#3b82f6);display:flex;align-items:center;justify-content:center;font-size:17px;color:#fff;}
  .ap-close{width:36px;height:36px;border-radius:50%;background:rgba(255,255,255,.07);border:1px solid rgba(255,255,255,.1);color:#94a3b8;cursor:pointer;display:flex;align-items:center;justify-content:center;font-size:16px;transition:.2s;}
  .ap-close:hover{background:rgba(239,68,68,.2);color:#f87171;border-color:rgba(239,68,68,.3);}

  /* ── Scrollable body ── */
  .ap-body{overflow-y:auto;padding:24px 26px;flex:1;scrollbar-width:thin;scrollbar-color:rgba(255,255,255,.15) transparent;}
  .ap-body::-webkit-scrollbar{width:4px;}
  .ap-body::-webkit-scrollbar-thumb{background:rgba(255,255,255,.15);border-radius:4px;}

  /* ── Section label ── */
  .ap-sec{font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.7px;color:#06b6d4;display:flex;align-items:center;gap:8px;margin:20px 0 12px;}
  .ap-sec::after{content:'';flex:1;height:1px;background:rgba(255,255,255,.08);}
  .ap-sec:first-child{margin-top:0;}

  /* ── Fields ── */
  .ap-label{font-size:12px;font-weight:600;color:#94a3b8;margin-bottom:6px;display:block;}
  .ap-label span{color:#f87171;}
  .ap-label .opt{color:#475569;font-weight:400;}
  .ap-input{height:46px;border:1.5px solid rgba(255,255,255,.12);border-radius:12px;background:rgba(255,255,255,.06);color:#f8fafc;padding:0 14px;font-size:14px;width:100%;outline:none;transition:.2s;}
  .ap-input:focus{border-color:#06b6d4;background:rgba(6,182,212,.06);box-shadow:0 0 0 3px rgba(6,182,212,.15);}
  .ap-input::placeholder{color:#475569;}
  .ap-input.err{border-color:#f87171;}
  textarea.ap-input{height:auto;padding:12px 14px;resize:none;}

  /* ── Avatar picker ── */
  .ap-avatar-wrap{display:flex;align-items:center;gap:16px;background:rgba(255,255,255,.04);border:1.5px dashed rgba(255,255,255,.15);border-radius:14px;padding:14px 16px;cursor:pointer;transition:.2s;}
  .ap-avatar-wrap:hover{border-color:#06b6d4;background:rgba(6,182,212,.05);}
  .ap-avatar-preview{width:52px;height:52px;border-radius:50%;object-fit:cover;border:2px solid rgba(255,255,255,.15);flex-shrink:0;}
  .ap-avatar-info strong{color:#f8fafc;font-size:13.5px;display:block;margin-bottom:2px;}
  .ap-avatar-info span{color:#475569;font-size:11.5px;}
  #apPhotoInput{display:none;}

  /* ── Alert in modal ── */
  .ap-alert{padding:12px 16px;border-radius:12px;font-size:13px;font-weight:600;margin-bottom:16px;display:flex;align-items:center;gap:10px;}
  .ap-alert-err{background:rgba(239,68,68,.12);border:1px solid rgba(239,68,68,.25);color:#f87171;}
  .ap-alert-ok{background:rgba(16,185,129,.12);border:1px solid rgba(16,185,129,.25);color:#10b981;}

  /* ── Footer ── */
  .ap-foot{padding:16px 26px;border-top:1px solid rgba(255,255,255,.08);display:flex;align-items:center;gap:12px;flex-shrink:0;}
  .ap-btn-save{height:46px;padding:0 28px;border:none;border-radius:12px;background:linear-gradient(135deg,#06b6d4,#3b82f6);color:#fff;font-size:14.5px;font-weight:700;cursor:pointer;transition:.2s;display:flex;align-items:center;gap:8px;}
  .ap-btn-save:hover{transform:translateY(-2px);box-shadow:0 8px 22px rgba(6,182,212,.35);}
  .ap-btn-cancel{height:46px;padding:0 22px;border:1px solid rgba(255,255,255,.12);border-radius:12px;background:rgba(255,255,255,.05);color:#94a3b8;font-size:14px;font-weight:600;cursor:pointer;transition:.2s;}
  .ap-btn-cancel:hover{background:rgba(255,255,255,.09);}
  .ap-note{font-size:12px;color:#475569;margin-left:auto;}<span style="color:#f87171;">*</span> Required

  @media(max-width:600px){.ap-modal{border-radius:16px;}.ap-head,.ap-body,.ap-foot{padding-left:16px;padding-right:16px;}}
</style>

{{-- Success / Error toast from redirect --}}
@if(session('add_success'))
<div id="apToast" style="position:fixed;top:24px;right:24px;z-index:999999;background:#065f46;border:1px solid rgba(16,185,129,.4);color:#6ee7b7;border-radius:14px;padding:14px 20px;font-size:13.5px;font-weight:600;display:flex;align-items:center;gap:10px;box-shadow:0 10px 30px rgba(0,0,0,.3);animation:slideIn .4s ease;">
  <i class="fas fa-circle-check"></i> {{ session('add_success') }}
  <button onclick="document.getElementById('apToast').remove()" style="background:none;border:none;color:#6ee7b7;cursor:pointer;font-size:16px;margin-left:8px;"><i class="fas fa-xmark"></i></button>
</div>
<style>@keyframes slideIn{from{opacity:0;transform:translateX(110%)}to{opacity:1;transform:translateX(0)}}</style>
<script>setTimeout(()=>{var t=document.getElementById('apToast');if(t)t.remove();},4500);</script>
@endif

<div class="ap-overlay" id="addPatientModal">
  <div class="ap-modal">

    {{-- Header --}}
    <div class="ap-head">
      <div class="ap-head-title">
        <div class="ap-head-icon"><i class="fas fa-user-plus"></i></div>
        Add New Patient
      </div>
      <button class="ap-close" onclick="closeApModal()" type="button"><i class="fas fa-xmark"></i></button>
    </div>

    {{-- Body --}}
    <div class="ap-body">

      @if(session('add_error'))
      <div class="ap-alert ap-alert-err">
        <i class="fas fa-circle-exclamation"></i> {{ session('add_error') }}
      </div>
      @endif

      <form method="POST" action="{{ route('patients.quick-add') }}"
            id="apForm" enctype="multipart/form-data" novalidate>
        @csrf

        {{-- ── Profile Picture ── --}}
        <div class="ap-sec"><i class="fas fa-image"></i> Profile Picture</div>
        <input type="file" name="profile_picture" id="apPhotoInput"
               accept="image/jpeg,image/png,image/gif,image/webp">
        <label for="apPhotoInput" class="ap-avatar-wrap">
          <img id="apAvatarPreview"
               src="{{ asset('images/default-avatar.svg') }}"
               alt="Preview" class="ap-avatar-preview"
               onerror="this.src='data:image/svg+xml,%3Csvg xmlns=\'http://www.w3.org/2000/svg\' viewBox=\'0 0 100 100\'%3E%3Ccircle cx=\'50\' cy=\'50\' r=\'50\' fill=\'%231e293b\'/%3E%3Ccircle cx=\'50\' cy=\'38\' r=\'18\' fill=\'%2394a3b8\'/%3E%3Cellipse cx=\'50\' cy=\'82\' rx=\'28\' ry=\'20\' fill=\'%2394a3b8\'/%3E%3C/svg%3E'">
          <div class="ap-avatar-info">
            <strong id="apAvatarName">Click to upload photo</strong>
            <span>Optional · JPG, PNG, GIF, WEBP · max 2MB</span>
          </div>
        </label>

        {{-- ── Basic Info ── --}}
        <div class="ap-sec"><i class="fas fa-user-injured"></i> Basic Information</div>
        <div class="row g-3">
          <div class="col-md-6">
            <label class="ap-label">Full Name <span>*</span></label>
            <input type="text" name="name" class="ap-input" placeholder="Patient full name"
                   value="{{ old('name') }}" required>
          </div>
          <div class="col-md-6">
            <label class="ap-label">Email <span class="opt">(optional)</span></label>
            <input type="email" name="email" class="ap-input" placeholder="patient@example.com"
                   value="{{ old('email') }}">
          </div>
          <div class="col-md-3">
            <label class="ap-label">Age <span>*</span></label>
            <input type="number" name="age" class="ap-input" placeholder="35" min="0" max="150"
                   value="{{ old('age') }}" required>
          </div>
          <div class="col-md-3">
            <label class="ap-label">Gender <span>*</span></label>
            <select name="gender" class="ap-input" required
                    style="background:rgba(255,255,255,.06);color:#f8fafc;">
              <option value="" style="background:#1e293b;">— Select —</option>
              <option value="Male"   style="background:#1e293b;" {{ old('gender')==='Male'   ? 'selected':'' }}>♂ Male</option>
              <option value="Female" style="background:#1e293b;" {{ old('gender')==='Female' ? 'selected':'' }}>♀ Female</option>
            </select>
          </div>
          <div class="col-md-6">
            <label class="ap-label">Disease Type <span>*</span></label>
            <input type="text" name="disease_type" class="ap-input"
                   placeholder="e.g. Diabetes, Hypertension"
                   value="{{ old('disease_type') }}" required>
          </div>
        </div>

        {{-- ── Vital Signs ── --}}
        <div class="ap-sec"><i class="fas fa-heart-pulse"></i> Vital Signs</div>
        <div class="row g-3">
          <div class="col-md-4">
            <label class="ap-label">Blood Pressure <span>*</span></label>
            <input type="text" name="blood_pressure" class="ap-input"
                   placeholder="e.g. 120 (mmHg)"
                   value="{{ old('blood_pressure') }}" required>
          </div>
          <div class="col-md-4">
            <label class="ap-label">Sugar Level <span>*</span></label>
            <input type="text" name="sugar_level" class="ap-input"
                   placeholder="e.g. 90 (mg/dL)"
                   value="{{ old('sugar_level') }}" required>
          </div>
          <div class="col-md-4">
            <label class="ap-label">BMI <span>*</span></label>
            <input type="text" name="bmi" class="ap-input"
                   placeholder="e.g. 24.5"
                   value="{{ old('bmi') }}" required>
          </div>
        </div>

        {{-- ── Contact & History ── --}}
        <div class="ap-sec"><i class="fas fa-address-card"></i> Contact & History <span class="opt" style="font-size:11px;text-transform:none;letter-spacing:0;color:#475569;font-weight:400;">(optional)</span></div>
        <div class="row g-3">
          <div class="col-md-6">
            <label class="ap-label">Phone</label>
            <input type="text" name="phone" class="ap-input"
                   placeholder="+20 100 000 0000"
                   value="{{ old('phone') }}">
          </div>
          <div class="col-md-6">
            <label class="ap-label">Address</label>
            <input type="text" name="address" class="ap-input"
                   placeholder="City, Country"
                   value="{{ old('address') }}">
          </div>
          <div class="col-12">
            <label class="ap-label">Medical History</label>
            <textarea name="medical_history" class="ap-input" rows="3"
                      placeholder="Chronic conditions, allergies, medications, surgeries...">{{ old('medical_history') }}</textarea>
          </div>
        </div>

      </form>
    </div>

    {{-- Footer --}}
    <div class="ap-foot">
      <button type="submit" form="apForm" class="ap-btn-save">
        <i class="fas fa-floppy-disk"></i> Save Patient
      </button>
      <button type="button" class="ap-btn-cancel" onclick="closeApModal()">Cancel</button>
      <div class="ap-note"></div>
    </div>

  </div>
</div>

<script>
// Open modal if there was a validation error (re-open on redirect back)
@if(session('add_error') || $errors->has('name'))
  document.addEventListener('DOMContentLoaded', function() {
    document.getElementById('addPatientModal').classList.add('active');
  });
@endif

function closeApModal() {
  document.getElementById('addPatientModal').classList.remove('active');
}

// Close on backdrop click
document.getElementById('addPatientModal').addEventListener('click', function(e) {
  if (e.target === this) closeApModal();
});

// Close on Escape key
document.addEventListener('keydown', function(e) {
  if (e.key === 'Escape') closeApModal();
});

// Avatar preview
document.getElementById('apPhotoInput').addEventListener('change', function() {
  var file = this.files[0];
  if (!file) return;
  var allowed = ['image/jpeg','image/png','image/gif','image/webp'];
  if (!allowed.includes(file.type)) { alert('Please choose a JPG, PNG, GIF or WEBP image.'); this.value=''; return; }
  if (file.size > 2 * 1024 * 1024) { alert('Image must not exceed 2MB.'); this.value=''; return; }
  var r = new FileReader();
  r.onload = function(e) { document.getElementById('apAvatarPreview').src = e.target.result; };
  r.readAsDataURL(file);
  var n = file.name; document.getElementById('apAvatarName').textContent = n.length > 28 ? n.substring(0,25)+'...' : n;
});
</script>
@endauth
