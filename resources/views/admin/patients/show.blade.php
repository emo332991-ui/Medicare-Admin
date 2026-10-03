@extends('layouts.admin')
@section('content')
@include('admin.partials.admin-style')
<div class="container py-5"><div class="main-box">
  <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
    <h2 class="page-title"><i class="fa-solid fa-circle-info"></i> Patient Details</h2>
    <div class="d-flex gap-2">
      <a href="{{ route('admin.patients.edit', $patient->id) }}" class="btn btn-primary px-4 py-2"><i class="fas fa-edit me-2"></i>Edit</a>
      <a href="{{ route('admin.patients.index') }}" class="btn btn-secondary px-4 py-2"><i class="fas fa-arrow-left me-2"></i>Back</a>
    </div>
  </div>
  <div class="table-box p-4">
    <table class="table details-table table-borderless">
      <tr><th>ID</th><td>{{ $patient->id }}</td></tr>
      <tr><th>Name</th><td>{{ $patient->name }}</td></tr>
      <tr><th>Age</th><td>{{ $patient->age }}</td></tr>
      <tr><th>Gender</th><td>{{ $patient->gender }}</td></tr>
      <tr><th>Disease Type</th><td>{{ $patient->disease_type }}</td></tr>
      <tr><th>Blood Pressure</th><td>{{ $patient->blood_pressure }}</td></tr>
      <tr><th>Sugar Level</th><td>{{ $patient->sugar_level }}</td></tr>
      <tr><th>BMI</th><td>{{ $patient->bmi }}</td></tr>
      <tr><th>Created At</th><td>{{ $patient->created_at }}</td></tr>
    </table>
  </div>
</div></div>
@endsection
