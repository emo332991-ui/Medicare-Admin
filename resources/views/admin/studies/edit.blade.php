@extends('layouts.admin')
@section('content')
@include('admin.partials.admin-style')
@include('admin.partials.form-style')

<div class="container py-5">
  <div class="main-box">

    <div class="form-page-header">
      <div class="form-page-title">
        <div class="form-page-icon" style="background:linear-gradient(135deg,#7c3aed,#5b21b6);">
          <i class="fa-solid fa-flask-vial"></i>
        </div>
        <div>
          <h2>Edit Study</h2>
          <p>Update details for <strong style="color:#14b8a6;">{{ Str::limit($study->title, 40) }}</strong></p>
        </div>
      </div>
      <a href="{{ route('admin.studies.index') }}" class="btn-back">
        <i class="fa-solid fa-arrow-left"></i> Back to List
      </a>
    </div>

    <form method="POST" action="{{ route('admin.studies.update', $study->id) }}">
      @csrf @method('PUT')
      @include('admin.studies._form', ['study' => $study])
    </form>

  </div>
</div>
@endsection
