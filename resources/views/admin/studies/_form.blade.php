<div class="row g-3">
  <div class="col-md-6">
    <label>Title <span style="color:#f87171">*</span></label>
    <input class="form-control" name="title" value="{{ old('title', $study->title ?? '') }}" placeholder="Study title">
  </div>
  <div class="col-md-6">
    <label>Created By <span style="color:#f87171">*</span></label>
    <input class="form-control" name="created_by" value="{{ old('created_by', $study->created_by ?? '') }}" placeholder="Researcher or team">
  </div>
  <div class="col-12">
    <label>Description <span style="color:#f87171">*</span></label>
    <textarea class="form-control" name="description" rows="5" placeholder="Study description">{{ old('description', $study->description ?? '') }}</textarea>
  </div>
</div>
<div class="mt-4 d-flex gap-3">
  <button class="btn btn-teal px-4 py-2"><i class="fa-solid fa-floppy-disk me-2"></i>Save</button>
  <a href="{{ route('admin.studies.index') }}" class="btn btn-secondary px-4 py-2">Cancel</a>
</div>
