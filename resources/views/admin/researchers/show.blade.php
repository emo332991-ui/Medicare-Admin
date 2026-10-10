@extends('layouts.admin')
@section('content')
@include('admin.partials.admin-style')
<style>
/* ══════════════════════════════════════
   SHOW PAGE — Shared Professional Style
══════════════════════════════════════ */

/* ── Hero header ── */
.show-hero{background:linear-gradient(135deg,rgba(20,184,166,.13),rgba(59,130,246,.08));border:1px solid rgba(20,184,166,.18);border-radius:24px;padding:28px 32px;margin-bottom:28px;position:relative;overflow:hidden;}
.show-hero::before{content:'';position:absolute;width:220px;height:220px;border-radius:50%;background:radial-gradient(circle,rgba(20,184,166,.09),transparent 70%);top:-70px;right:-50px;pointer-events:none;}
.show-hero::after{content:'';position:absolute;width:160px;height:160px;border-radius:50%;background:radial-gradient(circle,rgba(59,130,246,.07),transparent 70%);bottom:-50px;left:15%;pointer-events:none;}

/* ── Avatar ring ── */
.show-avatar-ring{width:88px;height:88px;border-radius:50%;border:3px solid rgba(20,184,166,.45);padding:3px;background:rgba(255,255,255,.05);flex-shrink:0;}
.show-avatar-ring img{width:100%;height:100%;border-radius:50%;object-fit:cover;display:block;}
.show-avatar-initials{width:100%;height:100%;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:26px;font-weight:800;color:#fff;}

/* ── Hero info ── */
.show-name{font-size:26px;font-weight:800;color:var(--text-main);margin:0 0 5px;line-height:1.2;}
.show-sub{font-size:13.5px;color:#94a3b8;margin:0;}
.show-badges{display:flex;flex-wrap:wrap;gap:8px;margin-top:10px;}

/* ── Action buttons ── */
.btn-show-edit{display:inline-flex;align-items:center;gap:7px;background:linear-gradient(135deg,#2563eb,#1e40af);color:#fff!important;border:none;border-radius:12px;padding:10px 20px;font-size:13.5px;font-weight:700;text-decoration:none;transition:.2s;box-shadow:0 4px 14px rgba(37,99,235,.3);}
.btn-show-edit:hover{transform:translateY(-2px);box-shadow:0 8px 22px rgba(37,99,235,.42);color:#fff;}
.btn-show-back{display:inline-flex;align-items:center;gap:7px;background:rgba(255,255,255,.07);color:var(--text-main)!important;border:1px solid var(--border-color);border-radius:12px;padding:10px 20px;font-size:13.5px;font-weight:600;text-decoration:none;transition:.2s;}
.btn-show-back:hover{background:rgba(255,255,255,.12);}

/* ── Section cards ── */
.show-section{background:var(--bg-stats);border:1px solid var(--border-color);border-radius:20px;padding:0;overflow:hidden;margin-bottom:20px;box-shadow:0 3px 14px rgba(0,0,0,.1);}
.show-section-head{display:flex;align-items:center;gap:10px;padding:16px 22px;border-bottom:1px solid var(--border-color);background:rgba(255,255,255,.03);}
.show-section-icon{width:32px;height:32px;border-radius:9px;display:flex;align-items:center;justify-content:center;font-size:14px;color:#fff;flex-shrink:0;}
.show-section-title{font-size:14px;font-weight:700;color:var(--text-main);}

/* ── Info rows ── */
.show-info-grid{display:grid;grid-template-columns:1fr 1fr;gap:0;}
.show-info-item{padding:16px 22px;border-bottom:1px solid var(--border-color);border-right:1px solid var(--border-color);}
.show-info-item:nth-child(even){border-right:none;}
.show-info-item:last-child,.show-info-item:nth-last-child(2):nth-child(odd){border-bottom:none;}
.show-info-item.full{grid-column:1/-1;border-right:none;}
.show-info-item.full:last-child{border-bottom:none;}
.info-label{font-size:10.5px;text-transform:uppercase;letter-spacing:.6px;color:#64748b;font-weight:700;margin-bottom:5px;display:flex;align-items:center;gap:5px;}
.info-label i{font-size:10px;color:#14b8a6;}
.info-value{font-size:14px;color:var(--text-main);font-weight:500;line-height:1.5;}
.info-null{color:#475569;font-style:italic;}

/* ── Role / status pills ── */
.pill{display:inline-block;padding:3px 12px;border-radius:20px;font-size:12px;font-weight:700;}
.pill-admin{background:rgba(239,68,68,.15);color:#f87171;border:1px solid rgba(239,68,68,.25);}
.pill-researcher{background:rgba(20,184,166,.15);color:#2dd4bf;border:1px solid rgba(20,184,166,.25);}
.pill-active{background:rgba(16,185,129,.15);color:#10b981;border:1px solid rgba(16,185,129,.25);}
.pill-inactive{background:rgba(100,116,139,.15);color:#94a3b8;border:1px solid rgba(100,116,139,.25);}

/* ── Related list ── */
.show-related-item{display:flex;align-items:center;gap:12px;padding:12px 22px;border-bottom:1px solid var(--border-color);transition:.15s;}
.show-related-item:last-child{border-bottom:none;}
.show-related-item:hover{background:rgba(255,255,255,.03);}
.rel-avatar{width:36px;height:36px;border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:13px;font-weight:800;color:#fff;flex-shrink:0;}
.rel-name{font-size:13.5px;font-weight:700;color:var(--text-main);}
.rel-sub{font-size:11.5px;color:#94a3b8;margin-top:1px;}

/* ── Empty state ── */
.show-empty{text-align:center;padding:36px 20px;color:#475569;}
.show-empty i{font-size:30px;display:block;margin-bottom:8px;opacity:.35;}
.show-empty p{font-size:13px;margin:0;}

@media(max-width:640px){
  .show-hero{padding:20px 18px;}
  .show-name{font-size:20px;}
  .show-info-grid{grid-template-columns:1fr;}
  .show-info-item{border-right:none!important;}
  .show-info-item:last-child{border-bottom:none;}
}
</style>

<div class="container py-5">

  {{-- ── Hero ── --}}
  <div class="show-hero d-flex justify-content-between align-items-start flex-wrap gap-4">
    <div class="d-flex align-items-center gap-4 flex-wrap" style="position:relative;z-index:1;">

      {{-- Avatar --}}
      <div class="show-avatar-ring">
        @if($researcher->profile_picture)
          <img src="{{ asset('storage/' . $researcher->profile_picture) }}" alt="{{ $researcher->name }}">
        @else
          <div class="show-avatar-initials" style="background:linear-gradient(135deg,#14b8a6,#0f766e);">
            {{ strtoupper(substr($researcher->name,0,2)) }}
          </div>
        @endif
      </div>

      <div>
        <h1 class="show-name">{{ $researcher->name }}</h1>
        <p class="show-sub"><i class="fas fa-envelope me-1"></i>{{ $researcher->email }}</p>
        <div class="show-badges">
          <span class="pill {{ $researcher->role==='admin' ? 'pill-admin' : 'pill-researcher' }}">
            <i class="fas fa-{{ $researcher->role==='admin' ? 'shield-halved' : 'microscope' }} me-1"></i>
            {{ ucfirst($researcher->role) }}
          </span>
          <span class="pill pill-active">
            <i class="fas fa-circle-check me-1"></i>Active
          </span>
          <span style="font-size:12px;color:#64748b;">
            <i class="fa-regular fa-calendar me-1"></i>Joined {{ $researcher->created_at?->format('d M Y') ?? '—' }}
          </span>
        </div>
      </div>
    </div>

    <div class="d-flex gap-2 flex-wrap" style="position:relative;z-index:1;">
      <a href="{{ route('admin.researchers.edit', $researcher->id) }}" class="btn-show-edit">
        <i class="fas fa-edit"></i> Edit
      </a>
      <a href="{{ route('admin.researchers.index') }}" class="btn-show-back">
        <i class="fas fa-arrow-left"></i> Back
      </a>
    </div>
  </div>

  <div class="row g-4">

    {{-- ── Left column ── --}}
    <div class="col-12 col-lg-7">

      {{-- Account Info --}}
      <div class="show-section">
        <div class="show-section-head">
          <div class="show-section-icon" style="background:linear-gradient(135deg,#2563eb,#1e40af);">
            <i class="fas fa-id-card"></i>
          </div>
          <span class="show-section-title">Account Information</span>
        </div>
        <div class="show-info-grid">
          <div class="show-info-item">
            <div class="info-label"><i class="fas fa-hashtag"></i> Researcher ID</div>
            <div class="info-value" style="color:#38bdf8;font-weight:700;">#{{ $researcher->id }}</div>
          </div>
          <div class="show-info-item">
            <div class="info-label"><i class="fas fa-user-shield"></i> Role</div>
            <div class="info-value">
              <span class="pill {{ $researcher->role==='admin' ? 'pill-admin' : 'pill-researcher' }}">
                {{ ucfirst($researcher->role) }}
              </span>
            </div>
          </div>
          <div class="show-info-item full">
            <div class="info-label"><i class="fas fa-envelope"></i> Email Address</div>
            <div class="info-value">
              <a href="mailto:{{ $researcher->email }}" style="color:#38bdf8;text-decoration:none;">
                {{ $researcher->email }}
              </a>
            </div>
          </div>
          <div class="show-info-item">
            <div class="info-label"><i class="fas fa-calendar-plus"></i> Created At</div>
            <div class="info-value">{{ $researcher->created_at?->format('d M Y, h:i A') ?? '—' }}</div>
          </div>
          <div class="show-info-item">
            <div class="info-label"><i class="fas fa-calendar-check"></i> Last Updated</div>
            <div class="info-value">{{ $researcher->updated_at?->format('d M Y, h:i A') ?? '—' }}</div>
          </div>
        </div>
      </div>

      {{-- Contact Info --}}
      <div class="show-section">
        <div class="show-section-head">
          <div class="show-section-icon" style="background:linear-gradient(135deg,#059669,#047857);">
            <i class="fas fa-address-book"></i>
          </div>
          <span class="show-section-title">Contact Information</span>
        </div>
        <div class="show-info-grid">
          <div class="show-info-item">
            <div class="info-label"><i class="fas fa-phone"></i> Phone Number</div>
            <div class="info-value">
              @if($researcher->phone)
                <a href="tel:{{ $researcher->phone }}" style="color:#38bdf8;text-decoration:none;">
                  <i class="fas fa-phone-flip me-1" style="color:#14b8a6;"></i>{{ $researcher->phone }}
                </a>
              @else
                <span class="info-null">Not provided</span>
              @endif
            </div>
          </div>
          <div class="show-info-item">
            <div class="info-label"><i class="fas fa-location-dot"></i> Address</div>
            <div class="info-value">
              @if($researcher->address)
                {!! nl2br(e($researcher->address)) !!}
              @else
                <span class="info-null">Not provided</span>
              @endif
            </div>
          </div>
        </div>
      </div>

    </div>

    {{-- ── Right column ── --}}
    <div class="col-12 col-lg-5">

      {{-- Profile Picture --}}
      <div class="show-section mb-4">
        <div class="show-section-head">
          <div class="show-section-icon" style="background:linear-gradient(135deg,#7c3aed,#5b21b6);">
            <i class="fas fa-image"></i>
          </div>
          <span class="show-section-title">Profile Picture</span>
        </div>
        <div style="padding:22px;text-align:center;">
          @if($researcher->profile_picture)
            <a href="{{ asset('storage/' . $researcher->profile_picture) }}" target="_blank">
              <img src="{{ asset('storage/' . $researcher->profile_picture) }}"
                   alt="Profile"
                   style="width:140px;height:140px;border-radius:50%;object-fit:cover;border:4px solid rgba(20,184,166,.35);box-shadow:0 8px 28px rgba(0,0,0,.3);transition:.2s;"
                   onmouseover="this.style.transform='scale(1.05)'" onmouseout="this.style.transform='scale(1)'">
            </a>
            <div style="margin-top:10px;font-size:12px;color:#64748b;">Click to view full size</div>
          @else
            <img src="{{ asset('images/default-avatar.svg') }}"
                 alt="Default"
                 style="width:120px;height:120px;border-radius:50%;object-fit:cover;border:3px solid rgba(255,255,255,.1);opacity:.6;">
            <div style="margin-top:10px;font-size:12px;color:#64748b;">No profile picture set</div>
          @endif
        </div>
      </div>

      {{-- Quick Stats --}}
      <div class="show-section">
        <div class="show-section-head">
          <div class="show-section-icon" style="background:linear-gradient(135deg,#d97706,#92400e);">
            <i class="fas fa-chart-simple"></i>
          </div>
          <span class="show-section-title">Quick Stats</span>
        </div>
        <div class="show-info-grid">
          <div class="show-info-item">
            <div class="info-label"><i class="fas fa-notes-medical"></i> Notes Added</div>
            <div class="info-value" style="font-size:22px;font-weight:800;color:#14b8a6;">
              {{ $researcher->patientNotes()->count() }}
            </div>
          </div>
          <div class="show-info-item">
            <div class="info-label"><i class="fas fa-calendar-check"></i> Visits Recorded</div>
            <div class="info-value" style="font-size:22px;font-weight:800;color:#3b82f6;">
              {{ $researcher->patientVisits()->count() }}
            </div>
          </div>
          <div class="show-info-item full">
            <div class="info-label"><i class="fas fa-x-ray"></i> Scans Uploaded</div>
            <div class="info-value" style="font-size:22px;font-weight:800;color:#7c3aed;">
              {{ $researcher->patientScans()->count() }}
            </div>
          </div>
        </div>
      </div>

    </div>
  </div>
</div>
@endsection
