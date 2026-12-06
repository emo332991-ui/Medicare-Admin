@extends('layouts.admin')
@section('content')
@include('admin.partials.admin-style')
<style>
.badge-risk { padding:4px 12px; border-radius:20px; color:#fff; font-weight:700; font-size:11px; white-space:nowrap; }
.c-low      { background:#10b981; }
.c-medium   { background:#f59e0b; }
.c-high     { background:#3b82f6; }
.c-critical { background:#ef4444; }
</style>
<div class="container py-5">
  <div class="main-box">
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
      <h2 class="page-title"><i class="fa-solid fa-user-injured"></i> Patients Management</h2>
      <a href="{{ route('admin.patients.create') }}" class="btn btn-teal px-4 py-2"><i class="fa-solid fa-plus me-2"></i>Add Patient</a>
    </div>
    <div class="table-box p-3 mb-3">
      <form method="GET" action="{{ request()->url() }}" class="row g-2 align-items-center">
        <div class="col-md-9">
          <input type="text" name="search" class="form-control" value="{{ $search }}" placeholder="Search patients...">
        </div>
        <div class="col-md-2">
          <button class="btn btn-teal w-100 py-3"><i class="fas fa-search me-1"></i>Search</button>
        </div>
        @if($search)
        <div class="col-md-1">
          <a href="{{ request()->url() }}" class="btn btn-secondary w-100 py-3"><i class="fas fa-times"></i></a>
        </div>
        @endif
      </form>
    </div>
    <div class="table-box">
      <table class="table table-dark align-middle text-center">
        <thead><tr><th>#</th><th>Photo</th><th>Name</th><th>Age</th><th>Gender</th><th>Disease</th><th>Risk</th><th>Actions</th></tr></thead>
        <tbody>
          @forelse($patients as $p)
          @php
            $riskClass = match($p->risk_level ?? 'Low') {
              'Medium'   => 'c-medium',
              'High'     => 'c-high',
              'Critical' => 'c-critical',
              default    => 'c-low',
            };
            $riskIcon = match($p->risk_level ?? 'Low') {
              'Critical' => '⚠️',
              'High'     => '🔴',
              'Medium'   => '🟡',
              default    => '🟢',
            };
          @endphp
          <tr>
            <td>{{ $p->id }}</td>
            <td>
              <img src="{{ $p->profile_picture
                             ? asset('images/patients/' . $p->profile_picture)
                             : asset('images/patients/default.jpg') }}"
                   alt="{{ $p->name }}"
                   style="width:42px;height:42px;border-radius:50%;object-fit:cover;border:2px solid rgba(20,184,166,.4);">
            </td>
            <td>{{ $p->name }}</td>
            <td>{{ $p->age }}</td>
            <td>
              <span style="background:{{ $p->gender==='Male'?'rgba(59,130,246,.15)':'rgba(236,72,153,.15)' }};color:{{ $p->gender==='Male'?'#93c5fd':'#f9a8d4' }};padding:3px 10px;border-radius:20px;font-size:12px;font-weight:700;">
                {{ $p->gender }}
              </span>
            </td>
            <td>{{ $p->disease_type }}</td>
            <td><span class="badge-risk {{ $riskClass }}">{{ $riskIcon }} {{ $p->risk_level ?? 'Low' }}</span></td>
            <td>
              <a href="{{ route('admin.patients.show', $p->id) }}" class="btn btn-success btn-sm" title="View"><i class="fas fa-eye"></i></a>
              <a href="{{ route('admin.patients.edit', $p->id) }}" class="btn btn-primary btn-sm" title="Edit"><i class="fas fa-edit"></i></a>
              <button type="button" class="btn btn-danger btn-sm" title="Delete"
                onclick="openDelModal({{ $p->id }},'{{ addslashes($p->name) }}','{{ route('admin.patients.destroy', $p->id) }}')">
                <i class="fas fa-trash"></i>
              </button>
            </td>
          </tr>
          @empty
          <tr><td colspan="8" class="text-center py-4" style="color:#94a3b8">No patients found.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
    @if($patients->lastPage() > 1)
    <div class="pagination-wrap">
      <span class="pagination-info">Showing {{ $patients->firstItem() }}–{{ $patients->lastItem() }} of {{ $patients->total() }}</span>
      <div class="pagination-nav">
        <a href="{{ $patients->previousPageUrl() ?? '#' }}" class="page-btn {{ $patients->onFirstPage() ? 'disabled' : '' }}"><i class="fas fa-chevron-left"></i></a>
        @for($pg = 1; $pg <= $patients->lastPage(); $pg++)
          <a href="{{ $patients->url($pg) }}" class="page-btn {{ $pg == $patients->currentPage() ? 'page-active' : '' }}">{{ $pg }}</a>
        @endfor
        <a href="{{ $patients->nextPageUrl() ?? '#' }}" class="page-btn {{ !$patients->hasMorePages() ? 'disabled' : '' }}"><i class="fas fa-chevron-right"></i></a>
      </div>
    </div>
    @endif
  </div>
</div>

{{-- Delete Modal --}}
<div class="del-overlay" id="delOverlay">
  <div class="del-modal">
    <div class="del-icon"><i class="fas fa-trash"></i></div>
    <h5 class="fw-bold mb-2">Delete Patient</h5>
    <p style="color:#94a3b8;font-size:14px;margin-bottom:8px">Are you sure you want to delete<br><span class="del-name" id="delName"></span>?</p>
    <p style="color:#f87171;font-size:12px;margin-bottom:24px">This action cannot be undone.</p>
    <div class="d-flex gap-2 justify-content-center">
      <a id="delConfirmBtn" href="#" class="btn-del-confirm" onclick="submitDelete(event)"><i class="fas fa-trash me-2"></i>Delete</a>
      <button onclick="closeDelModal()" class="btn-del-cancel">Cancel</button>
    </div>
  </div>
</div>
<form id="deleteForm" method="POST" style="display:none">@csrf @method('DELETE')</form>
@push('scripts')
<script>
function openDelModal(id, name, url) {
  document.getElementById('delName').textContent = name;
  document.getElementById('deleteForm').action = url;
  document.getElementById('delOverlay').classList.add('active');
}
function submitDelete(e){ e.preventDefault(); document.getElementById('deleteForm').submit(); }
</script>
@endpush
@endsection
