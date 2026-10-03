<div class="row g-4">
  <div class="col-md-6">
    <label>Full Name <span style="color:#f87171">*</span></label>
    <input type="text" name="name" class="form-control" value="{{ old('name', $patient->name ?? '') }}" placeholder="Patient name">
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
  <div class="col-md-4">
    <label>Blood Pressure <span style="color:#f87171">*</span></label>
    <input type="text" name="blood_pressure" class="form-control" value="{{ old('blood_pressure', $patient->blood_pressure ?? '') }}" placeholder="e.g. 120/80">
  </div>
  <div class="col-md-4">
    <label>Sugar Level <span style="color:#f87171">*</span></label>
    <input type="text" name="sugar_level" class="form-control" value="{{ old('sugar_level', $patient->sugar_level ?? '') }}" placeholder="e.g. 90 mg/dL">
  </div>
  <div class="col-md-4">
    <label>BMI <span style="color:#f87171">*</span></label>
    <input type="text" name="bmi" class="form-control" value="{{ old('bmi', $patient->bmi ?? '') }}" placeholder="e.g. 24.5">
  </div>
</div>
<div class="mt-4 d-flex gap-3">
  <button class="btn btn-teal px-4 py-2"><i class="fa-solid fa-floppy-disk me-2"></i>Save</button>
  <a href="{{ route('admin.patients.index') }}" class="btn btn-secondary px-4 py-2">Cancel</a>
</div>
