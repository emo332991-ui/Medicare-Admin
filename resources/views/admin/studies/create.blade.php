@extends('layouts.admin')
@section('content')
@include('admin.partials.admin-style')
@include('admin.partials.form-style')

<div class="container py-5">
  <div class="main-box">

    <div class="form-page-header">
      <div class="form-page-title">
        <div class="form-page-icon" style="background:linear-gradient(135deg,#7c3aed,#5b21b6);">
          <i class="fa-solid fa-flask"></i>
        </div>
        <div>
          <h2>Add New Study</h2>
          <p>Create a new research study record</p>
        </div>
      </div>
      <a href="{{ route('admin.studies.index') }}" class="btn-back">
        <i class="fa-solid fa-arrow-left"></i> Back to List
      </a>
    </div>

    <form method="POST" action="{{ route('admin.studies.store') }}">
      @csrf
      @include('admin.studies._form', ['study' => null])
    </form>

  </div>
</div>
@endsection
