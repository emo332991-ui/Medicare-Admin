{{-- ═══ RESEARCHER FORM (shared by create & edit) ═══ --}}

{{-- ── Section 1: Profile Picture ── --}}
<div class="form-section">
  <div class="form-section-head">
    <div class="form-section-icon" style="background:linear-gradient(135deg,#0891b2,#0e7490);">
      <i class="fa-solid fa-image"></i>
    </div>
    <div>
      <div class="form-section-title">Profile Picture</div>
    </div>
  </div>
  <div class="form-section-body">
    <div class="avatar-upload">
      <img id="researcherPhotoPreview"
           src="{{ isset($researcher) && $researcher->profile_picture
                     ? asset('images/researchers/' . $researcher->profile_picture)
                     : asset('images/researchers/default.jpg') }}"
           alt="Avatar"
           class="avatar-preview"
           onerror="this.src='https://ui-avatars.com/api/?name={{ urlencode($researcher->name ?? 'R') }}&background=14b8a6&color=fff&size=90'">
      <div class="avatar-upload-info">
        <label class="upload-btn-label" for="researcher_picture">
          <i class="fa-solid fa-cloud-arrow-up"></i> Choose Photo
        </label>
        <input type="file" name="profile_picture" id="researcher_picture"
               accept=".jpg,.jpeg,.png,.gif,.webp"
               onchange="previewResearcherPhoto(this)">
        <div class="field-hint mt-2">
          <i class="fa-solid fa-circle-info"></i> Max 2 MB · JPG, PNG, GIF, WEBP · Leave empty to keep current
        </div>
      </div>
    </div>
  </div>
</div>

{{-- ── Section 2: Account Information ── --}}
<div class="form-section">
  <div class="form-section-head">
    <div class="form-section-icon" style="background:linear-gradient(135deg,#059669,#047857);">
      <i class="fa-solid fa-user-doctor"></i>
    </div>
    <div>
      <div class="form-section-title">Account Information</div>
    </div>
  </div>
  <div class="form-section-body">
    <div class="row g-3">
      <div class="col-md-6">
        <div class="form-field">
          <label><i class="fa-solid fa-id-card" style="color:#3b82f6;"></i> Full Name <span class="req">*</span></label>
          <div class="input-icon-wrap">
            <i class="f-icon fas fa-user"></i>
            <input type="text" name="name" class="form-control"
                   value="{{ old('name', $researcher->name ?? '') }}"
                   placeholder="Full name">
          </div>
        </div>
      </div>
      <div class="col-md-6">
        <div class="form-field">
          <label><i class="fa-solid fa-envelope" style="color:#06b6d4;"></i> Email Address <span class="req">*</span></label>
          <div class="input-icon-wrap">
            <i class="f-icon fas fa-envelope"></i>
            <input type="email" name="email" class="form-control"
                   value="{{ old('email', $researcher->email ?? '') }}"
                   placeholder="email@example.com">
          </div>
        </div>
      </div>
      <div class="col-md-6">
        <div class="form-field">
          <label>
            <i class="fa-solid fa-lock" style="color:#f59e0b;"></i>
            Password
            @if(isset($researcher))
              <span class="opt">— leave blank to keep current</span>
            @else
              <span class="req">*</span>
            @endif
          </label>
          <div class="input-icon-wrap">
            <i class="f-icon fas fa-lock"></i>
            <input type="password" name="password" id="passInput" class="form-control"
                   placeholder="{{ isset($researcher) ? 'Leave blank to keep current' : 'Min. 6 characters' }}">
            <button type="button" class="pw-eye" onclick="togglePass('passInput', this)" aria-label="Toggle password">
              <i class="fas fa-eye"></i>
            </button>
          </div>
          <div class="field-hint"><i class="fa-solid fa-circle-info"></i> Minimum 6 characters</div>
        </div>
      </div>
    </div>
  </div>
</div>

{{-- ── Section 2: Role Selection ── --}}
<div class="form-section">
  <div class="form-section-head">
    <div class="form-section-icon" style="background:linear-gradient(135deg,#7c3aed,#5b21b6);">
      <i class="fa-solid fa-shield-halved"></i>
    </div>
    <div>
      <div class="form-section-title">Access Role <span style="color:#f87171;font-size:13px;">*</span></div>
    </div>
  </div>
  <div class="form-section-body">
    <div class="role-options" id="roleOptions">
      <label class="role-option {{ old('role', $researcher->role ?? '') === 'researcher' ? 'selected' : '' }}"
             onclick="selectRole(this, 'researcher')">
        <input type="radio" name="role" value="researcher"
               {{ old('role', $researcher->role ?? '') === 'researcher' ? 'checked' : '' }}>
        <div class="role-icon" style="background:linear-gradient(135deg,#059669,#047857);">
          <i class="fa-solid fa-microscope"></i>
        </div>
        <div>
          <div class="role-label">Researcher</div>
          <div class="role-sublabel">Can view &amp; manage patient records</div>
        </div>
      </label>
      <label class="role-option {{ old('role', $researcher->role ?? '') === 'admin' ? 'selected' : '' }}"
             onclick="selectRole(this, 'admin')">
        <input type="radio" name="role" value="admin"
               {{ old('role', $researcher->role ?? '') === 'admin' ? 'checked' : '' }}>
        <div class="role-icon" style="background:linear-gradient(135deg,#dc2626,#991b1b);">
          <i class="fa-solid fa-user-shield"></i>
        </div>
        <div>
          <div class="role-label">Admin</div>
          <div class="role-sublabel">Full access to all system features</div>
        </div>
      </label>
    </div>
  </div>
</div>

{{-- ── Footer ── --}}
<div class="form-footer">
  <button type="submit" class="btn-save">
    <i class="fa-solid fa-floppy-disk"></i>
    {{ isset($researcher) ? 'Update Researcher' : 'Create Researcher' }}
  </button>
  <a href="{{ route('admin.researchers.index') }}" class="btn-cancel-form">
    <i class="fa-solid fa-xmark"></i> Cancel
  </a>
  <span class="form-footer-note">
    <span style="color:#f87171;">*</span> Required fields
  </span>
</div>

@push('scripts')
<script>
function previewResearcherPhoto(input) {
  if (input.files && input.files[0]) {
    var reader = new FileReader();
    reader.onload = function(e) {
      document.getElementById('researcherPhotoPreview').src = e.target.result;
    };
    reader.readAsDataURL(input.files[0]);
  }
}
function togglePass(id, btn) {
  var f = document.getElementById(id);
  var i = btn.querySelector('i');
  if (f.type === 'password') {
    f.type = 'text';
    i.classList.replace('fa-eye', 'fa-eye-slash');
  } else {
    f.type = 'password';
    i.classList.replace('fa-eye-slash', 'fa-eye');
  }
}
function selectRole(label, value) {
  document.querySelectorAll('.role-option').forEach(function(el) {
    el.classList.remove('selected');
  });
  label.classList.add('selected');
  label.querySelector('input[type="radio"]').checked = true;
}
</script>
@endpush
