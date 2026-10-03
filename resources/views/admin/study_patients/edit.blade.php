@extends('layouts.admin')
@section('content')
@include('admin.partials.admin-style')
<div class="container py-5"><div class="main-box">
  @if(session('error'))<div class="alert alert-danger text-center mb-4">{{ session('error') }}</div>@endif
  <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
    <h2 class="page-title"><i class="fa-solid fa-note-sticky"></i> Edit Record</h2>
    <a href="{{ route('admin.study-patients.index') }}" class="btn btn-secondary px-4 py-2"><i class="fas fa-arrow-left me-2"></i>Back</a>
  </div>
  <div class="table-box p-4">
    <form method="POST" action="{{ route('admin.study-patients.update', $record->id) }}">
      @csrf @method('PUT')
      <div class="row g-3">
        <div class="col-md-6">
          <label>Patient <span style="color:#f87171">*</span></label>
          <select class="form-control" name="patient_id">
            <option value="">— Select Patient —</option>
            @foreach($patients as $p)
              <option value="{{ $p->id }}" {{ old('patient_id', $record->patient_id) == $p->id ? 'selected' : '' }}>
                #{{ $p->id }} — {{ $p->name }}
              </option>
            @endforeach
          </select>
        </div>
        <div class="col-md-6">
          <label>Study <span style="color:#f87171">*</span></label>
          <select class="form-control" name="study_id">
            <option value="">— Select Study —</option>
            @foreach($studies as $s)
              <option value="{{ $s->id }}" {{ old('study_id', $record->study_id) == $s->id ? 'selected' : '' }}>
                #{{ $s->id }} — {{ $s->title }}
              </option>
            @endforeach
          </select>
        </div>
      </div>
      <div class="mt-4 d-flex gap-3">
        <button class="btn btn-teal px-4 py-2"><i class="fa-solid fa-floppy-disk me-2"></i>Save</button>
        <a href="{{ route('admin.study-patients.index') }}" class="btn btn-secondary px-4 py-2">Cancel</a>
      </div>
    </form>
  </div>
</div></div>
@endsection
