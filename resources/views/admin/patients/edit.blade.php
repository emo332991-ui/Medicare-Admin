@extends('layouts.admin')
@section('content')
@include('admin.partials.admin-style')
<div class="container py-5"><div class="main-box">
  @if(session('error'))<div class="alert alert-danger text-center mb-4">{{ session('error') }}</div>@endif
  <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
    <h2 class="page-title"><i class="fa-solid fa-notes-medical"></i> Edit Patient</h2>
    <a href="{{ route('admin.patients.index') }}" class="btn btn-secondary px-4 py-2"><i class="fas fa-arrow-left me-2"></i>Back</a>
  </div>
  <div class="table-box p-4">
    <form method="POST" action="{{ route('admin.patients.update', $patient->id) }}" id="patForm" novalidate>
      @csrf @method('PUT')
      @include('admin.patients._form', ['patient' => $patient])
    </form>
  </div>
</div></div>
@endsection
