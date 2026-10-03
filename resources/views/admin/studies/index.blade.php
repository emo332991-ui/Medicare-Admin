@extends('layouts.admin')
@section('content')
@include('admin.partials.admin-style')
<div class="container py-5"><div class="main-box">
  @if(session('message'))<div class="alert alert-success text-center auto-hide mb-4">{{ session('message') }}</div>@endif
  <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
    <h2 class="page-title"><i class="fa-solid fa-flask"></i> Studies Management</h2>
    <a href="{{ route('admin.studies.create') }}" class="btn btn-teal px-4 py-2"><i class="fa-solid fa-plus me-2"></i>Add Study</a>
  </div>
  <div class="table-box p-3 mb-3">
    <form method="GET" action="{{ request()->url() }}" class="row g-2 align-items-center">
      <div class="col-md-9">
        <input type="text" name="search" class="form-control" value="{{ $search }}" placeholder="Search studies...">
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
      <thead><tr><th>#</th><th>Title</th><th>Created By</th><th>Date</th><th>Actions</th></tr></thead>
      <tbody>
        @forelse($studies as $s)
        <tr>
          <td>{{ $s->id }}</td>
          <td>{{ $s->title }}</td>
          <td>{{ $s->created_by }}</td>
          <td style="color:#94a3b8;font-size:13px">{{ $s->created_at ? \Carbon\Carbon::parse($s->created_at)->format('d M Y') : '—' }}</td>
          <td>
            <a href="{{ route('admin.studies.show', $s->id) }}" class="btn btn-success btn-sm"><i class="fas fa-eye"></i></a>
            <a href="{{ route('admin.studies.edit', $s->id) }}" class="btn btn-primary btn-sm"><i class="fas fa-edit"></i></a>
            <button type="button" class="btn btn-danger btn-sm"
              onclick="openDelModal({{ $s->id }},'{{ addslashes($s->title) }}','{{ route('admin.studies.destroy',$s->id) }}')">
              <i class="fas fa-trash"></i>
            </button>
          </td>
        </tr>
        @empty
        <tr><td colspan="5" class="text-center py-4" style="color:#94a3b8">No studies found.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
  @if($studies->lastPage()>1)
  <div class="pagination-wrap">
    <span class="pagination-info">Showing {{ $studies->firstItem() }}–{{ $studies->lastItem() }} of {{ $studies->total() }}</span>
    <div class="pagination-nav">
      <a href="{{ $studies->previousPageUrl()??'#' }}" class="page-btn {{ $studies->onFirstPage()?'disabled':'' }}"><i class="fas fa-chevron-left"></i></a>
      @for($pg=1;$pg<=$studies->lastPage();$pg++)<a href="{{ $studies->url($pg) }}" class="page-btn {{ $pg==$studies->currentPage()?'page-active':'' }}">{{ $pg }}</a>@endfor
      <a href="{{ $studies->nextPageUrl()??'#' }}" class="page-btn {{ !$studies->hasMorePages()?'disabled':'' }}"><i class="fas fa-chevron-right"></i></a>
    </div>
  </div>
  @endif
</div></div>
<div class="del-overlay" id="delOverlay">
  <div class="del-modal">
    <div class="del-icon"><i class="fas fa-trash"></i></div>
    <h5 class="fw-bold mb-2">Delete Study</h5>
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
