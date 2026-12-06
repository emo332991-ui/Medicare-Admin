@extends('layouts.admin')
@section('content')
@include('admin.partials.admin-style')
@include('admin.partials.form-style')

<div class="container py-5">
  <div class="main-box">

    <div class="form-page-header">
      <div class="form-page-title">
        <div class="form-page-icon" style="background:linear-gradient(135deg,#2563eb,#1e40af);">
          <i class="fa-solid fa-user-plus"></i>
        </div>
        <div>
          <h2>Add New Patient</h2>
          <p>Register a new patient in the system</p>
        </div>
      </div>
      <a href="{{ route('admin.patients.index') }}" class="btn-back">
        <i class="fa-solid fa-arrow-left"></i> Back to List
      </a>
    </div>

    <form method="POST" action="{{ route('admin.patients.store') }}"
          enctype="multipart/form-data" novalidate>
      @csrf
      @include('admin.patients._form', ['patient' => null])
    </form>

  </div>
</div>
@endsection
