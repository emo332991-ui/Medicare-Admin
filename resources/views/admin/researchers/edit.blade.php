@extends('layouts.admin')
@section('content')
@include('admin.partials.admin-style')
<div class="container py-5"><div class="main-box">
  @if(session('error'))<div class="alert alert-danger text-center mb-4">{{ session('error') }}</div>@endif
  <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
    <h2 class="page-title"><i class="fa-solid fa-user"></i> Edit Researcher</h2>
    <a href="{{ route('admin.researchers.index') }}" class="btn btn-secondary px-4 py-2"><i class="fas fa-arrow-left me-2"></i>Back</a>
  </div>
  <div class="table-box p-4">
    <form method="POST" action="{{ route('admin.researchers.update', $researcher->id) }}">
      @csrf @method('PUT')
      @include('admin.researchers._form', ['researcher' => $researcher])
    </form>
  </div>
</div></div>
@endsection
