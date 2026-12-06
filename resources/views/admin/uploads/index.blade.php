@extends('layouts.admin')
@section('content')
@include('admin.partials.admin-style')
<style>
/* ── Drop Zone ── */
.drop-zone {
  border: 2px dashed rgba(20,184,166,.45);
  border-radius: 20px;
  padding: 42px 24px;
  text-align: center;
  transition: .25s;
  cursor: pointer;
  position: relative;
}
.drop-zone.drag-over {
  border-color: #14b8a6;
  background: rgba(20,184,166,.08);
  transform: scale(1.01);
}
.drop-zone input[type="file"] {
  position: absolute;
  inset: 0;
  opacity: 0;
  cursor: pointer;
  width: 100%;
  height: 100%;
}
.drop-zone .dz-icon   { font-size: 48px; color: #14b8a6; margin-bottom: 14px; }
.drop-zone .dz-title  { font-size: 17px; font-weight: 700; color: #e2e8f0; margin-bottom: 6px; }
.drop-zone .dz-sub    { font-size: 13px; color: #64748b; }
.file-chosen          { margin-top: 14px; font-size: 14px; color: #2dd4bf; font-weight: 600; display: none; }

/* ── Progress ── */
#importProgress { display: none; margin-top: 18px; }
.progress-bar-wrap { background: rgba(255,255,255,.08); border-radius: 50px; height: 10px; overflow: hidden; }
.progress-bar-fill { height: 100%; border-radius: 50px; background: linear-gradient(90deg,#14b8a6,#0ea5e9);
                     width: 0; transition: width .3s ease; }
.progress-label { font-size: 13px; color: #94a3b8; margin-top: 8px; text-align: center; }

/* ── CSV Preview ── */
#previewWrap { display: none; margin-top: 22px; }
.preview-title { font-size: 14px; font-weight: 700; color: #14b8a6; margin-bottom: 10px; }
.preview-table-wrap { max-height: 260px; overflow-y: auto; border-radius: 14px; border: 1px solid rgba(255,255,255,.08); }
.preview-table { width: 100%; font-size: 12px; border-collapse: collapse; }
.preview-table th { background: #0f766e; color: #fff; padding: 10px 14px; text-align: left; position: sticky; top: 0; z-index: 2; }
.preview-table td { padding: 9px 14px; color: #e2e8f0; border-bottom: 1px solid rgba(255,255,255,.06); }
.preview-table tr:nth-child(even) td { background: rgba(255,255,255,.03); }
.preview-count { font-size: 12px; color: #64748b; margin-top: 8px; }

/* ── Template Download ── */
.template-link { font-size: 12px; color: #38bdf8; text-decoration: none; }
.template-link:hover { text-decoration: underline; }
</style>

<div class="container my-5"><div class="main-box">
  @if(session('message'))<div class="alert alert-success text-center auto-hide mb-4">{{ session('message') }}</div>@endif
  @if(session('error'))  <div class="alert alert-danger  text-center mb-4">{{ session('error') }}</div>@endif

  <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
    <h2 class="page-title"><i class="fa-solid fa-file-arrow-up"></i> Patients Import</h2>
    <button class="btn btn-primary px-4 py-2" data-bs-toggle="collapse" data-bs-target="#csvBox">
      <i class="fas fa-upload me-2"></i>Import CSV
    </button>
  </div>

  {{-- Import Box --}}
  <div id="csvBox" class="collapse mb-4">
    <div class="table-box p-4">

      <form method="POST" action="{{ route('admin.uploads.import') }}" enctype="multipart/form-data" id="importForm">
        @csrf

        {{-- Drop Zone --}}
        <div class="drop-zone" id="dropZone">
          <input type="file" name="csv_file" id="csv_file" accept=".csv,.txt">
          <div class="dz-icon"><i class="fas fa-cloud-arrow-up"></i></div>
          <div class="dz-title">Drag & drop your CSV file here</div>
          <div class="dz-sub">or <span style="color:#14b8a6;font-weight:700;">click to browse</span></div>
          <div class="dz-sub mt-2">
            Supported columns:
            <code style="color:#94a3b8;font-size:11px;">name, email, disease_type, blood_pressure, sugar_level, bmi, age, gender</code>
          </div>
        </div>

        <div class="file-chosen" id="fileChosen">
          <i class="fas fa-file-csv me-2"></i><span id="chosenName"></span>
          &nbsp;<a href="#" id="clearFile" style="color:#f87171;font-size:12px;">(clear)</a>
        </div>

        {{-- CSV Preview --}}
        <div id="previewWrap">
          <div class="preview-title"><i class="fas fa-table me-2"></i>Preview (first 10 rows)</div>
          <div class="preview-table-wrap">
            <table class="preview-table" id="previewTable">
              <thead id="previewHead"></thead>
              <tbody id="previewBody"></tbody>
            </table>
          </div>
          <p class="preview-count" id="previewCount"></p>
        </div>

        {{-- Progress --}}
        <div id="importProgress">
          <div class="progress-bar-wrap"><div class="progress-bar-fill" id="progressFill"></div></div>
          <p class="progress-label" id="progressLabel">Uploading…</p>
        </div>

        <div class="mt-3 d-flex align-items-center gap-3 flex-wrap">
          <button class="btn btn-teal px-4 py-2" id="importBtn" disabled>
            <i class="fas fa-file-import me-2"></i>Import
          </button>
          <a href="{{ route('admin.uploads.template') }}" class="template-link">
            <i class="fas fa-download me-1"></i>Download CSV Template
          </a>
        </div>
      </form>

    </div>
  </div>

  {{-- Uploads Table --}}
  <div class="table-box">
    <table class="table table-dark align-middle text-center">
      <thead>
        <tr>
          <th>#</th>
          <th>File Name</th>
          <th>Uploaded By</th>
          <th>Date</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        @forelse($uploads as $u)
        <tr>
          <td>{{ $u->id }}</td>
          <td><i class="fas fa-file-csv me-2" style="color:#14b8a6"></i>{{ $u->file_name }}</td>
          <td>{{ $u->uploaded_by }}</td>
          <td style="color:#94a3b8;font-size:13px">
            {{ $u->created_at ? $u->created_at->format('d M Y, h:i A') : '—' }}
          </td>
          <td>
            <button type="button" class="btn btn-danger btn-sm"
              onclick="openDelModal({{ $u->id }},'{{ addslashes($u->file_name) }}','{{ route('admin.uploads.destroy', $u->id) }}')">
              <i class="fas fa-trash"></i>
            </button>
          </td>
        </tr>
        @empty
        <tr><td colspan="5" class="text-center py-4" style="color:#94a3b8">No uploads yet.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>

  @if($uploads->lastPage() > 1)
  <div class="pagination-wrap">
    <span class="pagination-info">Showing {{ $uploads->firstItem() }}–{{ $uploads->lastItem() }} of {{ $uploads->total() }}</span>
    <div class="pagination-nav">
      <a href="{{ $uploads->previousPageUrl() ?? '#' }}" class="page-btn {{ $uploads->onFirstPage() ? 'disabled' : '' }}"><i class="fas fa-chevron-left"></i></a>
      @for($pg = 1; $pg <= $uploads->lastPage(); $pg++)
        <a href="{{ $uploads->url($pg) }}" class="page-btn {{ $pg == $uploads->currentPage() ? 'page-active' : '' }}">{{ $pg }}</a>
      @endfor
      <a href="{{ $uploads->nextPageUrl() ?? '#' }}" class="page-btn {{ !$uploads->hasMorePages() ? 'disabled' : '' }}"><i class="fas fa-chevron-right"></i></a>
    </div>
  </div>
  @endif
</div></div>

{{-- Delete Modal --}}
<div class="del-overlay" id="delOverlay">
  <div class="del-modal">
    <div class="del-icon"><i class="fas fa-trash"></i></div>
    <h5 class="fw-bold mb-2">Delete File Record</h5>
    <p style="color:#94a3b8;font-size:14px;margin-bottom:8px">Remove record for<br><span class="del-name" id="delName"></span>?</p>
    <p style="color:#f87171;font-size:12px;margin-bottom:24px">The imported patients will remain in the database.</p>
    <div class="d-flex gap-2 justify-content-center">
      <a href="#" class="btn-del-confirm" onclick="submitDelete(event)"><i class="fas fa-trash me-2"></i>Delete</a>
      <button onclick="closeDelModal()" class="btn-del-cancel">Cancel</button>
    </div>
  </div>
</div>
<form id="deleteForm" method="POST" style="display:none">@csrf @method('DELETE')</form>

@push('scripts')
<script>
/* ── Drop Zone Logic ── */
const dropZone   = document.getElementById('dropZone');
const fileInput  = document.getElementById('csv_file');
const fileChosen = document.getElementById('fileChosen');
const chosenName = document.getElementById('chosenName');
const clearFile  = document.getElementById('clearFile');
const importBtn  = document.getElementById('importBtn');
const previewWrap  = document.getElementById('previewWrap');
const previewHead  = document.getElementById('previewHead');
const previewBody  = document.getElementById('previewBody');
const previewCount = document.getElementById('previewCount');

dropZone.addEventListener('dragover',  e => { e.preventDefault(); dropZone.classList.add('drag-over'); });
dropZone.addEventListener('dragleave', ()  => dropZone.classList.remove('drag-over'));
dropZone.addEventListener('drop', e => {
  e.preventDefault();
  dropZone.classList.remove('drag-over');
  if (e.dataTransfer.files[0]) handleFile(e.dataTransfer.files[0]);
});
fileInput.addEventListener('change', () => { if (fileInput.files[0]) handleFile(fileInput.files[0]); });

clearFile.addEventListener('click', e => {
  e.preventDefault();
  fileInput.value = '';
  fileChosen.style.display = 'none';
  previewWrap.style.display = 'none';
  importBtn.disabled = true;
});

function handleFile(file) {
  chosenName.textContent = file.name;
  fileChosen.style.display = 'block';
  importBtn.disabled = false;
  parseCSVPreview(file);
}

function parseCSVPreview(file) {
  const reader = new FileReader();
  reader.onload = e => {
    const lines = e.target.result.split('\n').filter(l => l.trim() !== '');
    if (lines.length === 0) return;

    const parse  = line => line.split(',').map(c => c.trim().replace(/^"|"$/g,''));
    const header = parse(lines[0]);
    const rows   = lines.slice(1, 11); // max 10 rows

    // Build header
    previewHead.innerHTML = '<tr>' + header.map(h => `<th>${h}</th>`).join('') + '</tr>';

    // Build body
    previewBody.innerHTML = rows.map(line => {
      const cols = parse(line);
      return '<tr>' + cols.map(c => `<td>${c||'—'}</td>`).join('') + '</tr>';
    }).join('');

    previewCount.textContent = `Showing first ${rows.length} of ${lines.length - 1} data rows.`;
    previewWrap.style.display = 'block';
  };
  reader.readAsText(file);
}

/* ── Import Progress Simulation ── */
document.getElementById('importForm').addEventListener('submit', function() {
  const prog  = document.getElementById('importProgress');
  const fill  = document.getElementById('progressFill');
  const label = document.getElementById('progressLabel');
  prog.style.display = 'block';
  importBtn.disabled = true;
  let pct = 0;
  const iv = setInterval(() => {
    pct = Math.min(pct + Math.random() * 15, 90);
    fill.style.width  = pct + '%';
    label.textContent = `Uploading… ${Math.round(pct)}%`;
    if (pct >= 90) clearInterval(iv);
  }, 200);
});

/* ── Delete Modal ── */
function openDelModal(id, name, url) {
  document.getElementById('delName').textContent = name;
  document.getElementById('deleteForm').action = url;
  document.getElementById('delOverlay').classList.add('active');
}
function submitDelete(e) { e.preventDefault(); document.getElementById('deleteForm').submit(); }
</script>
@endpush
@endsection
