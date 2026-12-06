{{-- ═══ STUDY FORM (shared by create & edit) ═══ --}}

{{-- ── Section 1: Study Details ── --}}
<div class="form-section">
  <div class="form-section-head">
    <div class="form-section-icon" style="background:linear-gradient(135deg,#7c3aed,#5b21b6);">
      <i class="fa-solid fa-flask"></i>
    </div>
    <div>
      <div class="form-section-title">Study Details</div>
    </div>
  </div>
  <div class="form-section-body">
    <div class="row g-3">
      <div class="col-md-8">
        <div class="form-field">
          <label><i class="fa-solid fa-heading" style="color:#3b82f6;"></i> Study Title <span class="req">*</span></label>
          <div class="input-icon-wrap">
            <i class="f-icon fas fa-flask"></i>
            <input type="text" name="title" class="form-control"
                   value="{{ old('title', $study->title ?? '') }}"
                   placeholder="Enter the full study title">
          </div>
          <div class="field-hint"><i class="fa-solid fa-circle-info"></i> Minimum 3 characters</div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="form-field">
          <label><i class="fa-solid fa-user-pen" style="color:#059669;"></i> Created By <span class="req">*</span></label>
          <div class="input-icon-wrap">
            <i class="f-icon fas fa-user-doctor"></i>
            <input type="text" name="created_by" class="form-control"
                   value="{{ old('created_by', $study->created_by ?? '') }}"
                   placeholder="Researcher or team name">
          </div>
        </div>
      </div>
      <div class="col-12">
        <div class="form-field">
          <label><i class="fa-solid fa-align-left" style="color:#f59e0b;"></i> Description <span class="req">*</span></label>
          <textarea name="description" class="form-control" rows="5"
                    placeholder="Provide a detailed description of the study goals, methodology, and expected outcomes...">{{ old('description', $study->description ?? '') }}</textarea>
          <div class="field-hint"><i class="fa-solid fa-circle-info"></i> Be descriptive — this helps researchers understand the study scope</div>
        </div>
      </div>
    </div>
  </div>
</div>

{{-- ── Footer ── --}}
<div class="form-footer">
  <button type="submit" class="btn-save">
    <i class="fa-solid fa-floppy-disk"></i>
    {{ isset($study) ? 'Update Study' : 'Create Study' }}
  </button>
  <a href="{{ route('admin.studies.index') }}" class="btn-cancel-form">
    <i class="fa-solid fa-xmark"></i> Cancel
  </a>
  <span class="form-footer-note">
    <span style="color:#f87171;">*</span> Required fields
  </span>
</div>
