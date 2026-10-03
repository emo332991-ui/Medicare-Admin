@extends('layouts.admin')
@section('content')
@include('admin.partials.admin-style')
<div class="container py-5"><div class="main-box">
  <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
    <h2 class="page-title"><i class="fa-solid fa-eye"></i> Study Details</h2>
    <div class="d-flex gap-2">
      <a href="{{ route('admin.studies.edit', $study->id) }}" class="btn btn-primary px-4 py-2"><i class="fas fa-edit me-2"></i>Edit</a>
      <a href="{{ route('admin.studies.index') }}" class="btn btn-secondary px-4 py-2"><i class="fas fa-arrow-left me-2"></i>Back</a>
    </div>
  </div>
  <div class="table-box p-4">
    <table class="table details-table table-borderless">
      <tr><th>ID</th><td>{{ $study->id }}</td></tr>
      <tr><th>Title</th><td>{{ $study->title }}</td></tr>
      <tr><th>Description</th><td>{!! nl2br(e($study->description)) !!}</td></tr>
      <tr><th>Created By</th><td>{{ $study->created_by }}</td></tr>
      <tr><th>Date</th><td>{{ $study->created_at }}</td></tr>
    </table>
  </div>
</div></div>
@endsection
