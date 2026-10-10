@extends('layouts.admin')
@section('content')
@include('admin.partials.admin-style')
<div class="container py-5"><div class="main-box">
  <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
    <h2 class="page-title"><i class="fa-solid fa-circle-info"></i> Researcher Details</h2>
    <div class="d-flex gap-2">
      <a href="{{ route('admin.researchers.edit', $researcher->id) }}" class="btn btn-primary px-4 py-2"><i class="fas fa-edit me-2"></i>Edit</a>
      <a href="{{ route('admin.researchers.index') }}" class="btn btn-secondary px-4 py-2"><i class="fas fa-arrow-left me-2"></i>Back</a>
    </div>
  </div>
  <div class="table-box p-4">
    {{-- Profile Avatar --}}
    <div class="text-center mb-4">
      @if($researcher->profile_picture)
        <img src="{{ asset('storage/' . $researcher->profile_picture) }}"
             alt="{{ $researcher->name }}"
             style="width:110px;height:110px;border-radius:50%;object-fit:cover;border:3px solid rgba(20,184,166,.5);box-shadow:0 4px 20px rgba(0,0,0,.3);">
      @else
        <div style="width:110px;height:110px;border-radius:50%;background:linear-gradient(135deg,#14b8a6,#0f766e);display:inline-flex;align-items:center;justify-content:center;font-size:40px;font-weight:800;color:#fff;border:3px solid rgba(20,184,166,.5);box-shadow:0 4px 20px rgba(0,0,0,.3);">
          {{ strtoupper(substr($researcher->name, 0, 1)) }}
        </div>
      @endif
      <div class="mt-2" style="font-size:18px;font-weight:700;color:var(--text-main);">{{ $researcher->name }}</div>
      <div style="font-size:13px;color:#94a3b8;">{{ $researcher->email }}</div>
    </div>
    <table class="table details-table table-borderless">
      <tr><th>ID</th><td>{{ $researcher->id }}</td></tr>
      <tr><th>Name</th><td>{{ $researcher->name }}</td></tr>
      <tr><th>Email</th><td>{{ $researcher->email }}</td></tr>
      <tr><th>Role</th><td>
        <span style="background:{{ $researcher->role==='admin'?'rgba(239,68,68,.15)':'rgba(20,184,166,.15)' }};color:{{ $researcher->role==='admin'?'#f87171':'#2dd4bf' }};padding:3px 14px;border-radius:20px;font-size:12px;font-weight:700;">
          {{ ucfirst($researcher->role) }}
        </span>
      </td></tr>
      <tr><th>Phone</th><td>
        @if($researcher->phone)
          <a href="tel:{{ $researcher->phone }}" style="color:#38bdf8;text-decoration:none;">{{ $researcher->phone }}</a>
        @else
          <span style="color:#64748b;">—</span>
        @endif
      </td></tr>
      <tr><th>Address</th><td>
        @if($researcher->address)
          {!! nl2br(e($researcher->address)) !!}
        @else
          <span style="color:#64748b;">—</span>
        @endif
      </td></tr>
      <tr><th>Profile Picture</th><td>
        @if($researcher->profile_picture)
          <a href="{{ asset('storage/' . $researcher->profile_picture) }}" target="_blank">
            <img src="{{ asset('storage/' . $researcher->profile_picture) }}"
                 style="max-height:80px;border-radius:10px;border:1px solid rgba(255,255,255,.1);"
                 alt="Profile">
          </a>
        @else
          <span style="color:#64748b;">—</span>
        @endif
      </td></tr>
      <tr><th>Created At</th><td>{{ $researcher->created_at }}</td></tr>
    </table>
  </div>
</div></div>
@endsection
