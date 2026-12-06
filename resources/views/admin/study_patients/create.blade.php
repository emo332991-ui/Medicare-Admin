@extends('layouts.admin')
@section('content')
@include('admin.partials.admin-style')
@include('admin.partials.form-style')

<div class="container py-5">
  <div class="main-box">

    {{-- Header --}}
    <div class="form-page-header">
      <div class="form-page-title">
        <div class="form-page-icon" style="background:linear-gradient(135deg,#0f766e,#134e4a);">
          <i class="fa-solid fa-hospital-user"></i>
        </div>
        <div>
          <h2>New Enrollment</h2>
          <p>Assign a patient to a research study</p>
        </div>
      </div>
      <a href="{{ route('admin.study-patients.index') }}" class="btn-back">
        <i class="fa-solid fa-arrow-left"></i> Back to List
      </a>
    </div>

    <form method="POST" action="{{ route('admin.study-patients.store') }}">
      @csrf

      <div class="form-section">
        <div class="form-section-head">
          <div class="form-section-icon" style="background:linear-gradient(135deg,#0f766e,#134e4a);">
            <i class="fa-solid fa-link"></i>
          </div>
          <div>
            <div class="form-section-title">Patient — Study Assignment</div>
          </div>
        </div>
        <div class="form-section-body">
          <div class="row g-4">
            <div class="col-md-6">
              <div class="form-field">
                <label><i class="fa-solid fa-user-injured" style="color:#2563eb;"></i> Patient <span class="req">*</span></label>
                <div class="input-icon-wrap">
                  <i class="f-icon fas fa-user"></i>
                  <select name="patient_id" class="form-control" style="padding-left:40px;">
                    <option value="">— Select Patient —</option>
                    @foreach($patients as $p)
                      <option value="{{ $p->id }}" {{ old('patient_id') == $p->id ? 'selected' : '' }}>
                        #{{ $p->id }} — {{ $p->name }}
                      </option>
                    @endforeach
                  </select>
                </div>
                <div class="field-hint"><i class="fa-solid fa-circle-info"></i> Select the patient to enroll</div>
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-field">
                <label><i class="fa-solid fa-flask" style="color:#7c3aed;"></i> Study <span class="req">*</span></label>
                <div class="input-icon-wrap">
                  <i class="f-icon fas fa-flask"></i>
                  <select name="study_id" class="form-control" style="padding-left:40px;">
                    <option value="">— Select Study —</option>
                    @foreach($studies as $s)
                      <option value="{{ $s->id }}" {{ old('study_id') == $s->id ? 'selected' : '' }}>
                        #{{ $s->id }} — {{ $s->title }}
                      </option>
                    @endforeach
                  </select>
                </div>
                <div class="field-hint"><i class="fa-solid fa-circle-info"></i> Select the target research study</div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="form-footer">
        <button type="submit" class="btn-save">
          <i class="fa-solid fa-plus"></i> Create Enrollment
        </button>
        <a href="{{ route('admin.study-patients.index') }}" class="btn-cancel-form">
          <i class="fa-solid fa-xmark"></i> Cancel
        </a>
        <span class="form-footer-note"><span style="color:#f87171;">*</span> Required fields</span>
      </div>

    </form>
  </div>
</div>
@endsection
