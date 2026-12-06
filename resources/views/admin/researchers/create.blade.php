@extends('layouts.admin')
@section('content')
@include('admin.partials.admin-style')
@include('admin.partials.form-style')

<div class="container py-5">
  <div class="main-box">

    <div class="form-page-header">
      <div class="form-page-title">
        <div class="form-page-icon" style="background:linear-gradient(135deg,#059669,#047857);">
          <i class="fa-solid fa-user-plus"></i>
        </div>
        <div>
          <h2>Add New Researcher</h2>
          <p>Create a new staff account</p>
        </div>
      </div>
      <a href="{{ route('admin.researchers.index') }}" class="btn-back">
        <i class="fa-solid fa-arrow-left"></i> Back to List
      </a>
    </div>

    <form method="POST" action="{{ route('admin.researchers.store') }}" enctype="multipart/form-data">
      @csrf
      @include('admin.researchers._form', ['researcher' => null])
    </form>

  </div>
</div>
@endsection
