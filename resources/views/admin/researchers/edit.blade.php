@extends('layouts.admin')
@section('content')
@include('admin.partials.admin-style')
@include('admin.partials.form-style')

<div class="container py-5">
  <div class="main-box">

    <div class="form-page-header">
      <div class="form-page-title">
        <div class="form-page-icon" style="background:linear-gradient(135deg,#059669,#047857);">
          <i class="fa-solid fa-user-pen"></i>
        </div>
        <div>
          <h2>Edit Researcher</h2>
          <p>Update account for <strong style="color:#14b8a6;">{{ $researcher->name }}</strong></p>
        </div>
      </div>
      <a href="{{ route('admin.researchers.index') }}" class="btn-back">
        <i class="fa-solid fa-arrow-left"></i> Back to List
      </a>
    </div>

    <form method="POST" action="{{ route('admin.researchers.update', $researcher->id) }}" enctype="multipart/form-data">
      @csrf @method('PUT')
      @include('admin.researchers._form', ['researcher' => $researcher])
    </form>

  </div>
</div>
@endsection
