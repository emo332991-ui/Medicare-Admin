<div class="row g-4">
  <div class="col-md-6">
    <label>Full Name <span style="color:#f87171">*</span></label>
    <input type="text" name="name" class="form-control" value="{{ old('name', $patient->name ?? '') }}" placeholder="Patient name">
  </div>
  <div class="col-md-6">
    <label>Email Address <span style="color:#64748b;font-size:12px;font-weight:400;">(for notifications)</span></label>
    <input type="email" name="email" class="form-control" value="{{ old('email', $patient->email ?? '') }}" placeholder="patient@email.com">
  </div>
  <div class="col-md-6">
    <label>Age <span style="color:#f87171">*</span></label>
    <input type="number" name="age" class="form-control" min="0" max="150" value="{{ old('age', $patient->age ?? '') }}" placeholder="e.g. 35">
  </div>
  <div class="col-md-6">
    <label>Gender <span style="color:#f87171">*</span></label>
    <select name="gender" class="form-control">
      <option value="">— Select —</option>
      <option value="Male"   {{ old('gender', $patient->gender ?? '') === 'Male'   ? 'selected' : '' }}>Male</option>
      <option value="Female" {{ old('gender', $patient->gender ?? '') === 'Female' ? 'selected' : '' }}>Female</option>
    </select>
  </div>
  <div class="col-md-6">
    <label>Disease Type <span style="color:#f87171">*</span></label>
    <input type="text" name="disease_type" class="form-control" value="{{ old('disease_type', $patient->disease_type ?? '') }}" placeholder="e.g. Diabetes">
  </div>
  <div class="col-md-6">
    <label>Blood Pressure <span style="color:#f87171">*</span></label>
    <input type="text" name="blood_pressure" class="form-control" value="{{ old('blood_pressure', $patient->blood_pressure ?? '') }}" placeholder="e.g. 120">
  </div>
  <div class="col-md-6">
    <label>Sugar Level <span style="color:#f87171">*</span></label>
    <input type="text" name="sugar_level" class="form-control" value="{{ old('sugar_level', $patient->sugar_level ?? '') }}" placeholder="e.g. 90 mg/dL">
  </div>
  <div class="col-md-6">
    <label>BMI <span style="color:#f87171">*</span></label>
    <input type="text" name="bmi" class="form-control" value="{{ old('bmi', $patient->bmi ?? '') }}" placeholder="e.g. 24.5">
  </div>

  {{-- ── New fields ── --}}
  <div class="col-md-6">
    <label>Phone</label>
    <input type="text" name="phone" class="form-control" value="{{ old('phone', $patient->phone ?? '') }}" placeholder="e.g. +20 100 000 0000">
  </div>
  <div class="col-md-6">
    <label>Address</label>
    <textarea name="address" class="form-control" rows="2" placeholder="Street, city, country">{{ old('address', $patient->address ?? '') }}</textarea>
  </div>
  <div class="col-md-12">
    <label>Medical History</label>
    <textarea name="medical_history" class="form-control" rows="4"
      placeholder="Chronic conditions, previous surgeries, allergies, family history...">{{ old('medical_history', $patient->medical_history ?? '') }}</textarea>
  </div>
  <div class="col-md-6">
    <label>Last Visit At <span style="color:#64748b;font-size:12px;font-weight:400;">(auto-updated by visit system)</span></label>
    <input type="date" name="last_visit_at" class="form-control"
      value="{{ old('last_visit_at', isset($patient) && $patient->last_visit_at ? $patient->last_visit_at->format('Y-m-d') : '') }}">
  </div>
</div>
<div class="mt-4 d-flex gap-3">
  <button class="btn btn-teal px-4 py-2"><i class="fa-solid fa-floppy-disk me-2"></i>Save</button>
  <a href="{{ route('admin.patients.index') }}" class="btn btn-secondary px-4 py-2">Cancel</a>
</div>
