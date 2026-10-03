@extends('layouts.admin')
@section('content')
@include('admin.partials.admin-style')
<div class="container py-5"><div class="main-box">
  @if(session('message'))<div class="alert alert-success text-center auto-hide mb-4">{{ session('message') }}</div>@endif
  <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
    <h2 class="page-title"><i class="fa-solid fa-procedures"></i> Study Patients</h2>
    <a href="{{ route('admin.study-patients.create') }}" class="btn btn-teal px-4 py-2"><i class="fa-solid fa-plus me-2"></i>Add Record</a>
  </div>
  <div class="table-box">
    <table class="table table-dark align-middle text-center">
      <thead><tr><th>#</th><th>Patient</th><th>Study</th><th>Actions</th></tr></thead>
      <tbody>
        @forelse($records as $r)
        <tr>
          <td>{{ $r->id }}</td>
          <td>
            @if($r->patient)
              <span style="color:#2dd4bf;font-weight:600">{{ $r->patient->name }}</span>
              <small style="color:#64748b;display:block">ID: {{ $r->patient_id }}</small>
            @else
              <span style="color:#64748b">ID: {{ $r->patient_id }}</span>
            @endif
          </td>
          <td>
            @if($r->study)
              <span style="font-weight:600">{{ $r->study->title }}</span>
              <small style="color:#64748b;display:block">ID: {{ $r->study_id }}</small>
            @else
              <span style="color:#64748b">ID: {{ $r->study_id }}</span>
            @endif
          </td>
          <td>
            <a href="{{ route('admin.study-patients.show', $r->id) }}" class="btn btn-success btn-sm"><i class="fas fa-eye"></i></a>
            <a href="{{ route('admin.study-patients.edit', $r->id) }}" class="btn btn-primary btn-sm"><i class="fas fa-edit"></i></a>
            <button type="button" class="btn btn-danger btn-sm"
              onclick="openDelModal({{ $r->id }},'Record #{{ $r->id }}','{{ route('admin.study-patients.destroy',$r->id) }}')">
              <i class="fas fa-trash"></i>
            </button>
          </td>
        </tr>
        @empty
        <tr><td colspan="4" class="text-center py-4" style="color:#94a3b8">No records found.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
  @if($records->lastPage()>1)
  <div class="pagination-wrap">
    <span class="pagination-info">Showing {{ $records->firstItem() }}–{{ $records->lastItem() }} of {{ $records->total() }}</span>
    <div class="pagination-nav">
      <a href="{{ $records->previousPageUrl()??'#' }}" class="page-btn {{ $records->onFirstPage()?'disabled':'' }}"><i class="fas fa-chevron-left"></i></a>
      @for($pg=1;$pg<=$records->lastPage();$pg++)<a href="{{ $records->url($pg) }}" class="page-btn {{ $pg==$records->currentPage()?'page-active':'' }}">{{ $pg }}</a>@endfor
      <a href="{{ $records->nextPageUrl()??'#' }}" class="page-btn {{ !$records->hasMorePages()?'disabled':'' }}"><i class="fas fa-chevron-right"></i></a>
    </div>
  </div>
  @endif
</div></div>
<div class="del-overlay" id="delOverlay">
  <div class="del-modal">
    <div class="del-icon"><i class="fas fa-trash"></i></div>
    <h5 class="fw-bold mb-2">Delete Record</h5>
    <p style="color:#94a3b8;font-size:14px;margin-bottom:8px">Are you sure you want to delete<br><span class="del-name" id="delName"></span>?</p>
    <p style="color:#f87171;font-size:12px;margin-bottom:24px">This action cannot be undone.</p>
    <div class="d-flex gap-2 justify-content-center">
      <a href="#" class="btn-del-confirm" onclick="submitDelete(event)"><i class="fas fa-trash me-2"></i>Delete</a>
      <button onclick="closeDelModal()" class="btn-del-cancel">Cancel</button>
    </div>
  </div>
</div>
<form id="deleteForm" method="POST" style="display:none">@csrf @method('DELETE')</form>
@push('scripts')
<script>
function openDelModal(id,name,url){document.getElementById('delName').textContent=name;document.getElementById('deleteForm').action=url;document.getElementById('delOverlay').classList.add('active');}
function submitDelete(e){e.preventDefault();document.getElementById('deleteForm').submit();}
</script>
@endpush
@endsection
