@extends('layouts.admin')
@section('content')
@include('admin.partials.admin-style')
<style>
  .csv-zone{border:2px dashed rgba(20,184,166,.4);border-radius:18px;padding:28px;text-align:center;transition:.2s;}
  .csv-zone:hover{border-color:#14b8a6;background:rgba(20,184,166,.05);}
  .csv-zone label{color:#2dd4bf;cursor:pointer;font-size:15px;}
  .csv-zone small{color:#64748b;display:block;margin-top:6px;font-size:12px;}
</style>
<div class="container my-5"><div class="main-box">
  @if(session('message'))<div class="alert alert-success text-center auto-hide mb-4">{{ session('message') }}</div>@endif
  @if(session('error'))<div class="alert alert-danger text-center mb-4">{{ session('error') }}</div>@endif

  <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
    <h2 class="page-title"><i class="fa-solid fa-file-arrow-up"></i> Patients Import</h2>
    <button class="btn btn-primary px-4 py-2" data-bs-toggle="collapse" data-bs-target="#csvBox">
      <i class="fas fa-upload me-2"></i>Import CSV
    </button>
  </div>

  <div id="csvBox" class="collapse mb-4">
    <div class="table-box p-4">
      <form method="POST" action="{{ route('admin.uploads.import') }}" enctype="multipart/form-data">
        @csrf
        <div class="csv-zone">
          <label for="csv_file">
            <i class="fas fa-cloud-arrow-up" style="font-size:32px;display:block;margin-bottom:10px"></i>
            Click to choose a CSV file
          </label>
          <input type="file" name="csv_file" id="csv_file" accept=".csv" required
                 style="display:none" onchange="document.getElementById('csvFileName').textContent=this.files[0].name">
          <small id="csvFileName">name, disease_type, blood_pressure, sugar_level, bmi</small>
        </div>
        <div class="mt-3">
          <button class="btn btn-teal px-4 py-2"><i class="fas fa-file-import me-2"></i>Import</button>
        </div>
      </form>
    </div>
  </div>

  <div class="table-box">
    <table class="table table-dark align-middle text-center">
      <thead><tr><th>#</th><th>File Name</th><th>Uploaded By</th><th>Date</th><th>Actions</th></tr></thead>
      <tbody>
        @forelse($uploads as $u)
        <tr>
          <td>{{ $u->id }}</td>
          <td><i class="fas fa-file-csv me-2" style="color:#14b8a6"></i>{{ $u->file_name }}</td>
          <td>{{ $u->uploaded_by }}</td>
          <td style="color:#94a3b8;font-size:13px">{{ $u->created_at ? $u->created_at->format('d M Y, h:i A') : '—' }}</td>
          <td>
            <button type="button" class="btn btn-danger btn-sm"
              onclick="openDelModal({{ $u->id }},'{{ addslashes($u->file_name) }}','{{ route('admin.uploads.destroy',$u->id) }}')">
              <i class="fas fa-trash"></i>
            </button>
          </td>
        </tr>
        @empty
        <tr><td colspan="5" class="text-center py-4" style="color:#94a3b8">No uploads yet.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
  @if($uploads->lastPage()>1)
  <div class="pagination-wrap">
    <span class="pagination-info">Showing {{ $uploads->firstItem() }}–{{ $uploads->lastItem() }} of {{ $uploads->total() }}</span>
    <div class="pagination-nav">
      <a href="{{ $uploads->previousPageUrl()??'#' }}" class="page-btn {{ $uploads->onFirstPage()?'disabled':'' }}"><i class="fas fa-chevron-left"></i></a>
      @for($pg=1;$pg<=$uploads->lastPage();$pg++)<a href="{{ $uploads->url($pg) }}" class="page-btn {{ $pg==$uploads->currentPage()?'page-active':'' }}">{{ $pg }}</a>@endfor
      <a href="{{ $uploads->nextPageUrl()??'#' }}" class="page-btn {{ !$uploads->hasMorePages()?'disabled':'' }}"><i class="fas fa-chevron-right"></i></a>
    </div>
  </div>
  @endif
</div></div>

<div class="del-overlay" id="delOverlay">
  <div class="del-modal">
    <div class="del-icon"><i class="fas fa-trash"></i></div>
    <h5 class="fw-bold mb-2">Delete File Record</h5>
    <p style="color:#94a3b8;font-size:14px;margin-bottom:8px">Remove record for<br><span class="del-name" id="delName"></span>?</p>
    <p style="color:#f87171;font-size:12px;margin-bottom:24px">The imported patients will remain in the database.</p>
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
