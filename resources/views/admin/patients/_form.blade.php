{{-- ═══ PATIENT FORM (shared by create & edit) ═══ --}}

{{-- ── Section 1: Basic Information ── --}}
<div class="form-section">
  <div class="form-section-head">
    <div class="form-section-icon" style="background:linear-gradient(135deg,#2563eb,#1e40af);">
      <i class="fa-solid fa-user-injured"></i>
    </div>
    <div>
      <div class="form-section-title">Basic Information</div>
    </div>
  </div>
  <div class="form-section-body">

    {{-- Avatar upload --}}
    <div class="form-field mb-4">
      <label><i class="fa-solid fa-image" style="color:#14b8a6;"></i> Profile Picture <span class="opt">(optional)</span></label>
      <div class="avatar-upload">
        <img id="photoPreview"
             src="{{ isset($patient) && $patient->profile_picture
                       ? asset('images/patients/' . $patient->profile_picture)
                       : asset('images/patients/default.jpg') }}"
             alt="Profile" class="avatar-preview">
        <div class="avatar-upload-info">
          <label class="upload-btn-label" for="profile_picture">
            <i class="fa-solid fa-cloud-arrow-up"></i> Choose Photo
          </label>
          <input type="file" name="profile_picture" id="profile_picture"
                 accept=".jpg,.jpeg,.png,.gif,.webp"
                 onchange="previewPhoto(this)">
          <div class="field-hint">
            <i class="fa-solid fa-circle-info"></i> Max 2 MB · JPG, PNG, GIF, WEBP · Leave empty to keep current
          </div>
        </div>
      </div>
    </div>

    <div class="row g-3">
      <div class="col-md-6">
        <div class="form-field">
          <label><i class="fa-solid fa-id-card" style="color:#3b82f6;"></i> Full Name <span class="req">*</span></label>
          <div class="input-icon-wrap">
            <i class="f-icon fas fa-user"></i>
            <input type="text" name="name" class="form-control"
                   value="{{ old('name', $patient->name ?? '') }}"
                   placeholder="Patient full name">
          </div>
        </div>
      </div>
      <div class="col-md-6">
        <div class="form-field">
          <label><i class="fa-solid fa-envelope" style="color:#06b6d4;"></i> Email Address <span class="opt">(for notifications)</span></label>
          <div class="input-icon-wrap">
            <i class="f-icon fas fa-envelope"></i>
            <input type="email" name="email" class="form-control"
                   value="{{ old('email', $patient->email ?? '') }}"
                   placeholder="patient@email.com">
          </div>
        </div>
      </div>
      <div class="col-md-3">
        <div class="form-field">
          <label><i class="fa-solid fa-cake-candles" style="color:#f59e0b;"></i> Age <span class="req">*</span></label>
          <input type="number" name="age" class="form-control"
                 min="0" max="150"
                 value="{{ old('age', $patient->age ?? '') }}"
                 placeholder="e.g. 35">
        </div>
      </div>
      <div class="col-md-3">
        <div class="form-field">
          <label><i class="fa-solid fa-venus-mars" style="color:#ec4899;"></i> Gender <span class="req">*</span></label>
          <select name="gender" class="form-control">
            <option value="">— Select —</option>
            <option value="Male"   {{ old('gender', $patient->gender ?? '') === 'Male'   ? 'selected' : '' }}>♂ Male</option>
            <option value="Female" {{ old('gender', $patient->gender ?? '') === 'Female' ? 'selected' : '' }}>♀ Female</option>
          </select>
        </div>
      </div>
      <div class="col-md-6">
        <div class="form-field">
          <label><i class="fa-solid fa-virus" style="color:#7c3aed;"></i> Disease Type <span class="req">*</span></label>
          <div class="input-icon-wrap">
            <i class="f-icon fas fa-stethoscope"></i>
            <input type="text" name="disease_type" class="form-control"
                   value="{{ old('disease_type', $patient->disease_type ?? '') }}"
                   placeholder="e.g. Diabetes, Hypertension">
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

{{-- ── Section 2: Vital Signs ── --}}
<div class="form-section">
  <div class="form-section-head">
    <div class="form-section-icon" style="background:linear-gradient(135deg,#dc2626,#991b1b);">
      <i class="fa-solid fa-heart-pulse"></i>
    </div>
    <div>
      <div class="form-section-title">Vital Signs</div>
    </div>
  </div>
  <div class="form-section-body">
    <div class="row g-3">
      <div class="col-md-4">
        <div class="form-field">
          <label><i class="fa-solid fa-gauge-high" style="color:#ef4444;"></i> Blood Pressure <span class="req">*</span></label>
          <div class="input-icon-wrap">
            <i class="f-icon fas fa-heart-pulse"></i>
            <input type="text" name="blood_pressure" class="form-control"
                   value="{{ old('blood_pressure', $patient->blood_pressure ?? '') }}"
                   placeholder="e.g. 120">
          </div>
          <div class="field-hint"><i class="fa-solid fa-circle-info"></i> Systolic value in mmHg</div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="form-field">
          <label><i class="fa-solid fa-droplet" style="color:#f59e0b;"></i> Sugar Level <span class="req">*</span></label>
          <div class="input-icon-wrap">
            <i class="f-icon fas fa-droplet"></i>
            <input type="text" name="sugar_level" class="form-control"
                   value="{{ old('sugar_level', $patient->sugar_level ?? '') }}"
                   placeholder="e.g. 90">
          </div>
          <div class="field-hint"><i class="fa-solid fa-circle-info"></i> In mg/dL</div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="form-field">
          <label><i class="fa-solid fa-weight-scale" style="color:#14b8a6;"></i> BMI <span class="req">*</span></label>
          <div class="input-icon-wrap">
            <i class="f-icon fas fa-scale-balanced"></i>
            <input type="text" name="bmi" class="form-control"
                   value="{{ old('bmi', $patient->bmi ?? '') }}"
                   placeholder="e.g. 24.5">
          </div>
          <div class="field-hint"><i class="fa-solid fa-circle-info"></i> Body Mass Index</div>
        </div>
      </div>
    </div>
  </div>
</div>

{{-- ── Section 3: Contact & History ── --}}
<div class="form-section">
  <div class="form-section-head">
    <div class="form-section-icon" style="background:linear-gradient(135deg,#059669,#047857);">
      <i class="fa-solid fa-address-card"></i>
    </div>
    <div>
      <div class="form-section-title">Contact & Medical History</div>
    </div>
  </div>
  <div class="form-section-body">
    <div class="row g-3">
      <div class="col-md-6">
        <div class="form-field">
          <label><i class="fa-solid fa-phone" style="color:#22c55e;"></i> Phone Number <span class="opt">(optional)</span></label>
          <div class="input-icon-wrap">
            <i class="f-icon fas fa-phone"></i>
            <input type="text" name="phone" class="form-control"
                   value="{{ old('phone', $patient->phone ?? '') }}"
                   placeholder="e.g. +20 100 000 0000">
          </div>
        </div>
      </div>
      <div class="col-md-6">
        <div class="form-field">
          <label><i class="fa-solid fa-calendar-check" style="color:#0891b2;"></i> Last Visit Date <span class="opt">(auto-updated)</span></label>
          <input type="date" name="last_visit_at" class="form-control"
                 value="{{ old('last_visit_at', isset($patient) && $patient->last_visit_at ? $patient->last_visit_at->format('Y-m-d') : '') }}">
          <div class="field-hint"><i class="fa-solid fa-circle-info"></i> Updated automatically when a visit is added</div>
        </div>
      </div>
      <div class="col-md-12">
        <div class="form-field">
          <label><i class="fa-solid fa-location-dot" style="color:#f59e0b;"></i> Address <span class="opt">(optional)</span></label>
          <textarea name="address" class="form-control" rows="2"
                    placeholder="Street, city, country">{{ old('address', $patient->address ?? '') }}</textarea>
        </div>
      </div>
      <div class="col-md-12">
        <div class="form-field">
          <label><i class="fa-solid fa-notes-medical" style="color:#7c3aed;"></i> Medical History <span class="opt">(optional)</span></label>
          <textarea name="medical_history" class="form-control" rows="4"
                    placeholder="Chronic conditions, previous surgeries, allergies, family history, current medications...">{{ old('medical_history', $patient->medical_history ?? '') }}</textarea>
        </div>
      </div>
    </div>
  </div>
</div>

{{-- ── Footer ── --}}
<div class="form-footer">
  <button type="submit" class="btn-save">
    <i class="fa-solid fa-floppy-disk"></i>
    {{ isset($patient) ? 'Update Patient' : 'Create Patient' }}
  </button>
  <a href="{{ route('admin.patients.index') }}" class="btn-cancel-form">
    <i class="fa-solid fa-xmark"></i> Cancel
  </a>
  <span class="form-footer-note">
    <span style="color:#f87171;">*</span> Required fields
  </span>
</div>

@push('scripts')
<script>
function previewPhoto(input) {
  if (input.files && input.files[0]) {
    var reader = new FileReader();
    reader.onload = function(e) {
      document.getElementById('photoPreview').src = e.target.result;
    };
    reader.readAsDataURL(input.files[0]);
  }
}
</script>
@endpush
