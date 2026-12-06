@extends('layouts.admin')
@section('content')
@include('admin.partials.admin-style')
@include('admin.partials.show-style')

<style>
/* ── Tab bar ─────────────────────────────────────── */
.patient-tabs .nav-tabs{border-bottom:2px solid rgba(255,255,255,.1);margin-bottom:0;}
.patient-tabs .nav-tabs .nav-link{color:#94a3b8;background:transparent;border:none;border-bottom:2px solid transparent;margin-bottom:-2px;padding:12px 20px;font-weight:600;transition:.2s;border-radius:0;}
.patient-tabs .nav-tabs .nav-link:hover{color:#e2e8f0;background:rgba(255,255,255,.04);}
.patient-tabs .nav-tabs .nav-link.active{color:#14b8a6;border-bottom-color:#14b8a6;background:transparent;}
.patient-tabs .tab-content{background:rgba(255,255,255,.03);border:1px solid rgba(255,255,255,.08);border-top:none;border-radius:0 0 16px 16px;padding:24px;}

/* ── Record cards ────────────────────────────────── */
.record-card{background:#1e293b;border:1px solid rgba(255,255,255,.08);border-radius:12px;padding:18px;margin-bottom:14px;}
.record-card:last-child{margin-bottom:0;}

/* ── Scan grid ───────────────────────────────────── */
.scan-thumb{max-height:120px;border-radius:8px;object-fit:cover;width:100%;display:block;}
.scan-card{background:#1e293b;border:1px solid rgba(255,255,255,.08);border-radius:12px;overflow:hidden;height:100%;}
.scan-card-body{padding:14px;}

/* ── Add-form panels ─────────────────────────────── */
.add-form-panel{background:rgba(255,255,255,.04);border:1px solid rgba(255,255,255,.1);border-radius:12px;padding:20px;margin-top:20px;}
.add-form-panel h6{color:#14b8a6;font-weight:700;margin-bottom:16px;}

/* ── Badges ──────────────────────────────────────── */
.badge-obs{background:#3b82f6;color:#fff;}
.badge-diag{background:#ef4444;color:#fff;}
.badge-treat{background:#10b981;color:#fff;}
.badge-follow{background:#f59e0b;color:#000;}
.badge-xray{background:#a855f7;color:#fff;}
.badge-lab{background:#06b6d4;color:#fff;}
.badge-scan{background:#14b8a6;color:#fff;}
.badge-report{background:#f97316;color:#fff;}
.badge-other{background:#64748b;color:#fff;}

/* ── Header card ─────────────────────────────────── */
.patient-header{background:rgba(255,255,255,.08);border:1px solid rgba(255,255,255,.1);border-radius:16px;padding:24px 28px;margin-bottom:24px;}

/* ── Small label text ────────────────────────────── */
.field-label{font-size:11px;text-transform:uppercase;letter-spacing:.6px;color:#64748b;font-weight:700;margin-bottom:2px;}
.field-value{color:#e2e8f0;font-size:15px;}
.field-null{color:#475569;}
</style>

<div class="container py-5">
  <div class="main-box">

    {{-- Flash messages handled by Global Toast in layouts/admin.blade.php --}}

    {{-- ── Patient Header ────────────────────────────────── --}}
    <div class="patient-header d-flex justify-content-between align-items-start flex-wrap gap-3">
      <div class="d-flex align-items-center gap-4 flex-wrap">
        {{-- Profile picture --}}
        <img src="{{ $patient->profile_picture
                       ? asset('images/patients/' . $patient->profile_picture)
                       : asset('images/patients/default.jpg') }}"
             alt="{{ $patient->name }}"
             style="width:90px;height:90px;border-radius:50%;object-fit:cover;border:3px solid rgba(20,184,166,.5);flex-shrink:0;">
        <div>
          <h2 class="mb-2" style="font-size:28px;font-weight:800;color:#fff;">
            <i class="fa-solid fa-user-injured me-2" style="color:#14b8a6;"></i>{{ $patient->name }}
          </h2>
          <div class="d-flex flex-wrap gap-2 align-items-center mt-2">
          <span class="badge rounded-pill" style="background:rgba(255,255,255,.12);color:#e2e8f0;font-size:13px;">
            <i class="fa-solid fa-cake-candles me-1"></i>{{ $patient->age }} yrs
          </span>
          @if($patient->gender === 'Male')
            <span class="badge rounded-pill" style="background:#1d4ed8;color:#fff;font-size:13px;"><i class="fa-solid fa-mars me-1"></i>Male</span>
          @elseif($patient->gender === 'Female')
            <span class="badge rounded-pill" style="background:#be185d;color:#fff;font-size:13px;"><i class="fa-solid fa-venus me-1"></i>Female</span>
          @else
            <span class="badge rounded-pill" style="background:rgba(255,255,255,.12);color:#e2e8f0;font-size:13px;">{{ $patient->gender }}</span>
          @endif
          <span class="badge rounded-pill" style="background:#0f766e;color:#fff;font-size:13px;">
            <i class="fa-solid fa-virus me-1"></i>{{ $patient->disease_type }}
          </span>
          <span style="color:#94a3b8;font-size:13px;">
            <i class="fa-solid fa-calendar-check me-1" style="color:#14b8a6;"></i>
            Last Visit:
            @if($patient->last_visit_at)
              {{ $patient->last_visit_at?->format('d M Y') ?? 'Never' }}
            @else
              <span class="field-null">Never</span>
            @endif
          </span>
        </div>{{-- /name+badges --}}
      </div>{{-- /photo+info --}}
      <div class="d-flex gap-2 flex-wrap">
        <a href="{{ route('admin.patients.edit', $patient->id) }}" class="btn btn-primary px-4 py-2">
          <i class="fas fa-edit me-2"></i>Edit Patient
        </a>
        <a href="{{ route('admin.patients.index') }}" class="btn btn-secondary px-4 py-2">
          <i class="fas fa-arrow-left me-2"></i>Back
        </a>
      </div>
    </div>

    {{-- ── Tabs ────────────────────────────────────────── --}}
    <div class="patient-tabs">
      <ul class="nav nav-tabs" id="patientTabs" role="tablist">
        <li class="nav-item" role="presentation">
          <button class="nav-link active" id="overview-tab" data-bs-toggle="tab" data-bs-target="#overview" type="button" role="tab">
            <i class="fa-solid fa-chart-simple me-1"></i>Overview
          </button>
        </li>
        <li class="nav-item" role="presentation">
          <button class="nav-link" id="visits-tab" data-bs-toggle="tab" data-bs-target="#visits" type="button" role="tab">
            <i class="fa-solid fa-calendar-days me-1"></i>Visits
            <span class="badge rounded-pill ms-1" style="background:#0f766e;font-size:11px;">{{ $patient->visits->count() }}</span>
          </button>
        </li>
        <li class="nav-item" role="presentation">
          <button class="nav-link" id="notes-tab" data-bs-toggle="tab" data-bs-target="#notes" type="button" role="tab">
            <i class="fa-solid fa-note-sticky me-1"></i>Notes
            <span class="badge rounded-pill ms-1" style="background:#0f766e;font-size:11px;">{{ $patient->notes->count() }}</span>
          </button>
        </li>
        <li class="nav-item" role="presentation">
          <button class="nav-link" id="scans-tab" data-bs-toggle="tab" data-bs-target="#scans" type="button" role="tab">
            <i class="fa-solid fa-images me-1"></i>Scans &amp; Files
            <span class="badge rounded-pill ms-1" style="background:#0f766e;font-size:11px;">{{ $patient->scans->count() }}</span>
          </button>
        </li>
      </ul>

      <div class="tab-content" id="patientTabContent">

        {{-- ═══════════════ TAB 1: OVERVIEW ═══════════════ --}}
        <div class="tab-pane fade show active" id="overview" role="tabpanel">
          <div class="row g-4">
            {{-- Vital Stats --}}
            <div class="col-md-6">
              <div class="record-card h-100">
                <h6 style="color:#14b8a6;font-weight:700;margin-bottom:16px;">
                  <i class="fa-solid fa-heart-pulse me-2"></i>Vital Stats
                </h6>
                <div class="row g-3">
                  <div class="col-6">
                    <div class="field-label">Patient ID</div>
                    <div class="field-value" style="color:#38bdf8;">#{{ $patient->id }}</div>
                  </div>
                  <div class="col-6">
                    <div class="field-label">Blood Pressure</div>
                    <div class="field-value">{{ $patient->blood_pressure ?: '—' }}</div>
                  </div>
                  <div class="col-6">
                    <div class="field-label">Sugar Level</div>
                    <div class="field-value">{{ $patient->sugar_level ?: '—' }}</div>
                  </div>
                  <div class="col-6">
                    <div class="field-label">BMI</div>
                    <div class="field-value">{{ $patient->bmi ?: '—' }}</div>
                  </div>
                  <div class="col-12">
                    <div class="field-label">Email</div>
                    <div class="field-value">
                      @if($patient->email)
                        <a href="mailto:{{ $patient->email }}" style="color:#38bdf8;">{{ $patient->email }}</a>
                      @else
                        <span class="field-null">—</span>
                      @endif
                    </div>
                  </div>
                  <div class="col-6">
                    <div class="field-label">Registered</div>
                    <div class="field-value" style="font-size:13px;">{{ $patient->created_at?->format('d M Y') ?? '—' }}</div>
                  </div>
                </div>
              </div>
            </div>

            {{-- Personal Info --}}
            <div class="col-md-6">
              <div class="record-card h-100">
                <h6 style="color:#14b8a6;font-weight:700;margin-bottom:16px;">
                  <i class="fa-solid fa-address-card me-2"></i>Personal Info
                </h6>
                <div class="mb-3">
                  <div class="field-label">Phone</div>
                  <div class="field-value">
                    @if($patient->phone)
                      <a href="tel:{{ $patient->phone }}" style="color:#38bdf8;">{{ $patient->phone }}</a>
                    @else
                      <span class="field-null">—</span>
                    @endif
                  </div>
                </div>
                <div>
                  <div class="field-label">Address</div>
                  <div class="field-value">
                    @if($patient->address)
                      {!! nl2br(e($patient->address)) !!}
                    @else
                      <span class="field-null">—</span>
                    @endif
                  </div>
                </div>
              </div>
            </div>

            {{-- Medical History --}}
            <div class="col-12">
              <div class="record-card">
                <h6 style="color:#14b8a6;font-weight:700;margin-bottom:12px;">
                  <i class="fa-solid fa-file-medical me-2"></i>Medical History
                </h6>
                @if($patient->medical_history)
                  <p style="color:#e2e8f0;line-height:1.7;margin:0;">{!! nl2br(e($patient->medical_history)) !!}</p>
                @else
                  <p class="field-null mb-0"><i class="fa-solid fa-circle-info me-1"></i>No medical history recorded.</p>
                @endif
              </div>
            </div>
          </div>
        </div>

        {{-- ═══════════════ TAB 2: VISITS ═══════════════ --}}
        <div class="tab-pane fade" id="visits" role="tabpanel">

          {{-- Visit list --}}
          @forelse($patient->visits->sortByDesc('visited_at') as $visit)
            <div class="record-card">
              <div class="d-flex justify-content-between align-items-start flex-wrap gap-2">
                <div class="d-flex align-items-center gap-3 flex-wrap">
                  <div style="background:#0f766e;border-radius:10px;padding:10px 16px;text-align:center;min-width:70px;">
                    <div style="font-size:20px;font-weight:800;color:#fff;line-height:1;">{{ $visit->visited_at?->format('d') ?? '—' }}</div>
                    <div style="font-size:11px;color:#99f6e4;text-transform:uppercase;">{{ $visit->visited_at?->format('M Y') ?? '' }}</div>
                  </div>
                  <div>
                    @if($visit->chief_complaint)
                      <div style="color:#e2e8f0;font-weight:600;margin-bottom:4px;">{{ $visit->chief_complaint }}</div>
                    @endif
                    @if($visit->diagnosis)
                      <div style="color:#94a3b8;font-size:13px;">
                        <i class="fa-solid fa-stethoscope me-1"></i>{{ Str::limit($visit->diagnosis, 80) }}
                      </div>
                    @endif
                    @if($visit->next_visit)
                      <div style="color:#fbbf24;font-size:12px;margin-top:4px;">
                        <i class="fa-solid fa-calendar-plus me-1"></i>Next visit: {{ $visit->next_visit?->format('d M Y') ?? '—' }}
                      </div>
                    @endif
                  </div>
                </div>
                <div class="d-flex align-items-center gap-3">
                  <div style="text-align:right;">
                    <div style="color:#64748b;font-size:12px;">
                      <i class="fa-solid fa-user-doctor me-1"></i>
                      {{ $visit->researcher ? $visit->researcher->name : 'Admin' }}
                    </div>
                    <div style="color:#475569;font-size:11px;">{{ $visit->created_at?->format('d M Y') ?? '—' }}</div>
                  </div>
                  <form method="POST" action="{{ route('admin.patients.visits.destroy', [$patient->id, $visit->id]) }}"
                        onsubmit="return confirm('Delete this visit record?')">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn btn-danger" style="width:36px;height:36px;padding:0;" title="Delete visit">
                      <i class="fa-solid fa-trash-can"></i>
                    </button>
                  </form>
                </div>
              </div>

              @if($visit->prescription)
                <div style="margin-top:12px;padding-top:12px;border-top:1px solid rgba(255,255,255,.07);">
                  <div class="field-label">Prescription</div>
                  <div style="color:#e2e8f0;font-size:13px;">{!! nl2br(e($visit->prescription)) !!}</div>
                </div>
              @endif
            </div>
          @empty
            <div class="text-center py-5" style="color:#475569;">
              <i class="fa-solid fa-calendar-xmark fa-2x mb-3 d-block"></i>
              No visits recorded yet.
            </div>
          @endforelse

          {{-- Add Visit form --}}
          <div class="add-form-panel">
            <h6><i class="fa-solid fa-calendar-plus me-2"></i>Record New Visit</h6>
            <form method="POST" action="{{ route('admin.patients.visits.store', $patient->id) }}">
              @csrf
              <div class="row g-3">
                <div class="col-md-6">
                  <label>Visit Date <span style="color:#f87171">*</span></label>
                  <input type="date" name="visited_at" class="form-control" value="{{ date('Y-m-d') }}" required>
                </div>
                <div class="col-md-6">
                  <label>Next Visit Date</label>
                  <input type="date" name="next_visit" class="form-control">
                </div>
                <div class="col-12">
                  <label>Chief Complaint</label>
                  <input type="text" name="chief_complaint" class="form-control" placeholder="Main reason for visit">
                </div>
                <div class="col-md-6">
                  <label>Diagnosis</label>
                  <textarea name="diagnosis" class="form-control" rows="3" placeholder="Diagnosis notes..."></textarea>
                </div>
                <div class="col-md-6">
                  <label>Prescription</label>
                  <textarea name="prescription" class="form-control" rows="3" placeholder="Medications, dosages..."></textarea>
                </div>
                <div class="col-12">
                  <button type="submit" class="btn btn-teal px-4 py-2">
                    <i class="fa-solid fa-floppy-disk me-2"></i>Save Visit
                  </button>
                </div>
              </div>
            </form>
          </div>
        </div>

        {{-- ═══════════════ TAB 3: NOTES ═══════════════ --}}
        <div class="tab-pane fade" id="notes" role="tabpanel">

          @php
            $noteTypeMeta = [
              'observation' => ['label' => 'Observation', 'class' => 'badge-obs'],
              'diagnosis'   => ['label' => 'Diagnosis',   'class' => 'badge-diag'],
              'treatment'   => ['label' => 'Treatment',   'class' => 'badge-treat'],
              'follow_up'   => ['label' => 'Follow-up',   'class' => 'badge-follow'],
            ];
          @endphp

          @forelse($patient->notes->sortByDesc('created_at') as $note)
            <div class="record-card">
              <div class="d-flex justify-content-between align-items-start flex-wrap gap-2">
                <div class="flex-grow-1">
                  @php $meta = $noteTypeMeta[$note->note_type] ?? ['label' => $note->note_type, 'class' => 'badge-other']; @endphp
                  <span class="badge rounded-pill {{ $meta['class'] }} mb-2" style="font-size:12px;">
                    {{ $meta['label'] }}
                  </span>
                  <p style="color:#e2e8f0;margin:8px 0 0;line-height:1.6;">{!! nl2br(e($note->note)) !!}</p>
                </div>
                <div class="d-flex align-items-center gap-3 ms-3">
                  <div style="text-align:right;">
                    <div style="color:#64748b;font-size:12px;">
                      <i class="fa-solid fa-user-doctor me-1"></i>
                      {{ $note->researcher ? $note->researcher->name : 'Admin' }}
                    </div>
                    <div style="color:#475569;font-size:11px;">{{ $note->created_at?->format('d M Y') ?? '—' }}</div>
                  </div>
                  <form method="POST" action="{{ route('admin.patients.notes.destroy', [$patient->id, $note->id]) }}"
                        onsubmit="return confirm('Delete this note?')">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn btn-danger" style="width:36px;height:36px;padding:0;" title="Delete note">
                      <i class="fa-solid fa-trash-can"></i>
                    </button>
                  </form>
                </div>
              </div>
            </div>
          @empty
            <div class="text-center py-5" style="color:#475569;">
              <i class="fa-solid fa-note-sticky fa-2x mb-3 d-block"></i>
              No notes recorded yet.
            </div>
          @endforelse

          {{-- Add Note form --}}
          <div class="add-form-panel">
            <h6><i class="fa-solid fa-pen-to-square me-2"></i>Add Note</h6>
            <form method="POST" action="{{ route('admin.patients.notes.store', $patient->id) }}">
              @csrf
              <div class="row g-3">
                <div class="col-md-4">
                  <label>Note Type <span style="color:#f87171">*</span></label>
                  <select name="note_type" class="form-control">
                    <option value="observation">Observation</option>
                    <option value="diagnosis">Diagnosis</option>
                    <option value="treatment">Treatment</option>
                    <option value="follow_up">Follow-up</option>
                  </select>
                </div>
                <div class="col-12">
                  <label>Note <span style="color:#f87171">*</span></label>
                  <textarea name="note" class="form-control" rows="4" placeholder="Enter clinical note..." required></textarea>
                </div>
                <div class="col-12">
                  <button type="submit" class="btn btn-teal px-4 py-2">
                    <i class="fa-solid fa-floppy-disk me-2"></i>Save Note
                  </button>
                </div>
              </div>
            </form>
          </div>
        </div>

        {{-- ═══════════════ TAB 4: SCANS & FILES ═══════════════ --}}
        <div class="tab-pane fade" id="scans" role="tabpanel">

          @php
            $scanTypeMeta = [
              'xray'   => ['label' => 'X-Ray',      'class' => 'badge-xray'],
              'lab'    => ['label' => 'Lab Result',  'class' => 'badge-lab'],
              'scan'   => ['label' => 'Scan',        'class' => 'badge-scan'],
              'report' => ['label' => 'Report',      'class' => 'badge-report'],
              'other'  => ['label' => 'Other',       'class' => 'badge-other'],
            ];
            $imageExts = ['jpg', 'jpeg', 'png', 'gif'];
          @endphp

          @if($patient->scans->count())
            <div class="row row-cols-1 row-cols-md-3 g-3 mb-4">
              @foreach($patient->scans->sortByDesc('created_at') as $scan)
                @php
                  $ext  = strtolower(pathinfo($scan->file_name, PATHINFO_EXTENSION));
                  $smeta = $scanTypeMeta[$scan->file_type] ?? ['label' => $scan->file_type, 'class' => 'badge-other'];
                  $url  = asset('storage/' . $scan->file_path);
                @endphp
                <div class="col">
                  <div class="scan-card">
                    @if(in_array($ext, $imageExts))
                      <a href="{{ $url }}" target="_blank" rel="noopener noreferrer">
                        <img src="{{ $url }}" alt="{{ $scan->file_name }}" class="scan-thumb">
                      </a>
                    @else
                      <div style="background:#0f172a;padding:24px;text-align:center;">
                        <a href="{{ $url }}" target="_blank" rel="noopener noreferrer" style="color:#f97316;font-size:48px;">
                          <i class="fa-solid fa-file-pdf"></i>
                        </a>
                      </div>
                    @endif
                    <div class="scan-card-body">
                      <div class="d-flex justify-content-between align-items-start mb-2 flex-wrap gap-1">
                        <span class="badge rounded-pill {{ $smeta['class'] }}" style="font-size:11px;">{{ $smeta['label'] }}</span>
                        <form method="POST" action="{{ route('admin.patients.scans.destroy', [$patient->id, $scan->id]) }}"
                              onsubmit="return confirm('Delete this file?')">
                          @csrf @method('DELETE')
                          <button type="submit" class="btn btn-danger" style="width:28px;height:28px;padding:0;font-size:11px;" title="Delete">
                            <i class="fa-solid fa-trash-can"></i>
                          </button>
                        </form>
                      </div>
                      <div style="color:#e2e8f0;font-size:12px;font-weight:600;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;" title="{{ $scan->file_name }}">
                        {{ $scan->file_name }}
                      </div>
                      @if($scan->description)
                        <div style="color:#94a3b8;font-size:12px;margin-top:4px;">{{ $scan->description }}</div>
                      @endif
                      <div style="color:#475569;font-size:11px;margin-top:6px;">
                        <i class="fa-solid fa-user-doctor me-1"></i>{{ $scan->researcher ? $scan->researcher->name : 'Admin' }}
                        &nbsp;·&nbsp; {{ $scan->created_at?->format('d M Y') ?? '—' }}
                      </div>
                      <a href="{{ $url }}" target="_blank" rel="noopener noreferrer" class="btn btn-secondary mt-2 py-1 px-3" style="font-size:12px;">
                        <i class="fa-solid fa-download me-1"></i>Download
                      </a>
                    </div>
                  </div>
                </div>
              @endforeach
            </div>
          @else
            <div class="text-center py-5" style="color:#475569;">
              <i class="fa-solid fa-images fa-2x mb-3 d-block"></i>
              No files uploaded yet.
            </div>
          @endif

          {{-- Upload form --}}
          <div class="add-form-panel">
            <h6><i class="fa-solid fa-cloud-arrow-up me-2"></i>Upload Scan / File</h6>
            <form method="POST" action="{{ route('admin.patients.scans.store', $patient->id) }}" enctype="multipart/form-data">
              @csrf
              <div class="row g-3">
                <div class="col-md-6">
                  <label>File <span style="color:#f87171">*</span></label>
                  <input type="file" name="scan_file" class="form-control" accept=".jpg,.jpeg,.png,.pdf,.gif" required>
                  <small style="color:#64748b;font-size:11px;">Max 10 MB · JPEG, PNG, GIF, PDF</small>
                </div>
                <div class="col-md-3">
                  <label>File Type <span style="color:#f87171">*</span></label>
                  <select name="file_type" class="form-control">
                    <option value="xray">X-Ray</option>
                    <option value="lab">Lab Result</option>
                    <option value="scan">Scan</option>
                    <option value="report">Report</option>
                    <option value="other" selected>Other</option>
                  </select>
                </div>
                <div class="col-md-3">
                  <label>Description</label>
                  <input type="text" name="description" class="form-control" placeholder="Optional note" maxlength="255">
                </div>
                <div class="col-12">
                  <button type="submit" class="btn btn-teal px-4 py-2">
                    <i class="fa-solid fa-cloud-arrow-up me-2"></i>Upload
                  </button>
                </div>
              </div>
            </form>
          </div>
        </div>

      </div>{{-- /tab-content --}}
    </div>{{-- /patient-tabs --}}

  </div>{{-- /main-box --}}
</div>

@push('scripts')
<script>
// Restore active tab from URL hash or sessionStorage
(function () {
  var hash = window.location.hash || sessionStorage.getItem('patientTab_{{ $patient->id }}');
  if (hash) {
    var trigger = document.querySelector('[data-bs-target="' + hash + '"]');
    if (trigger) { new bootstrap.Tab(trigger).show(); }
  }
  document.querySelectorAll('#patientTabs .nav-link').forEach(function (btn) {
    btn.addEventListener('shown.bs.tab', function (e) {
      sessionStorage.setItem('patientTab_{{ $patient->id }}', e.target.getAttribute('data-bs-target'));
      history.replaceState(null, '', e.target.getAttribute('data-bs-target'));
    });
  });
})();
</script>
@endpush

@endsection
