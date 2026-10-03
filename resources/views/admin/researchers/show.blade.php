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
    <table class="table details-table table-borderless">
      <tr><th>ID</th><td>{{ $researcher->id }}</td></tr>
      <tr><th>Name</th><td>{{ $researcher->name }}</td></tr>
      <tr><th>Email</th><td>{{ $researcher->email }}</td></tr>
      <tr><th>Role</th><td>{{ $researcher->role }}</td></tr>
      <tr><th>Created At</th><td>{{ $researcher->created_at }}</td></tr>
    </table>
  </div>
</div></div>
@endsection
