<div class="row g-4">
  <div class="col-md-6">
    <label>Full Name <span style="color:#f87171">*</span></label>
    <input type="text" name="name" class="form-control" value="{{ old('name', $researcher->name ?? '') }}" placeholder="Researcher name">
  </div>
  <div class="col-md-6">
    <label>Email Address <span style="color:#f87171">*</span></label>
    <input type="email" name="email" class="form-control" value="{{ old('email', $researcher->email ?? '') }}" placeholder="email@example.com">
  </div>
  <div class="col-md-6">
    <label>Password {{ isset($researcher) ? '<small style="color:#94a3b8;font-weight:400"> — leave blank to keep current</small>' : '<span style="color:#f87171">*</span>' }}</label>
    <div style="position:relative">
      <input type="password" name="password" id="passInput" class="form-control"
             placeholder="{{ isset($researcher) ? 'Leave blank to keep current' : 'Min. 5 characters' }}">
      <button type="button" onclick="togglePass('passInput',this)"
              style="position:absolute;right:12px;top:50%;transform:translateY(-50%);background:none;border:none;color:#94a3b8;cursor:pointer;font-size:14px">
        <i class="fas fa-eye"></i>
      </button>
    </div>
  </div>
  <div class="col-md-6">
    <label>Role <span style="color:#f87171">*</span></label>
    <select name="role" class="form-control">
      <option value="">— Select Role —</option>
      <option value="researcher" {{ old('role', $researcher->role ?? '') === 'researcher' ? 'selected' : '' }}>Researcher</option>
      <option value="admin"      {{ old('role', $researcher->role ?? '') === 'admin'      ? 'selected' : '' }}>Admin</option>
    </select>
  </div>
</div>
<div class="mt-4 d-flex gap-3">
  <button class="btn btn-teal px-4 py-2"><i class="fa-solid fa-floppy-disk me-2"></i>Save</button>
  <a href="{{ route('admin.researchers.index') }}" class="btn btn-secondary px-4 py-2">Cancel</a>
</div>
@push('scripts')
<script>
function togglePass(id,btn){const f=document.getElementById(id),i=btn.querySelector('i');if(f.type==='password'){f.type='text';i.classList.replace('fa-eye','fa-eye-slash');}else{f.type='password';i.classList.replace('fa-eye-slash','fa-eye');}}
</script>
@endpush
