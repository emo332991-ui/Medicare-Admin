@extends('layouts.admin')
@section('content')
@include('admin.partials.admin-style')
<style>
.badge-risk { padding:5px 14px; border-radius:20px; color:#fff; font-weight:700; font-size:12px; }
.c-low      { background:#10b981; }
.c-medium   { background:#f59e0b; }
.c-high     { background:#3b82f6; }
.c-critical { background:#ef4444; }

.stat-card  { padding:22px 20px; border-radius:20px; color:#fff; text-align:center; transition:.2s; }
.stat-card:hover { transform:translateY(-3px); }
.stat-card h2 { font-size:38px; font-weight:800; margin:6px 0 0; }
.stat-card p  { margin:0; font-size:13px; opacity:.85; }

/* ── Chart Boxes ── */
.chart-box {
  background: rgba(255,255,255,.04);
  border: 1px solid rgba(255,255,255,.08);
  border-radius: 20px;
  padding: 22px 24px;
  position: relative;
}
.chart-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 18px;
  font-size: 13px;
  font-weight: 700;
  color: #cbd5e1;
}
.chart-total-badge {
  background: rgba(20,184,166,.15);
  color: #2dd4bf;
  border: 1px solid rgba(20,184,166,.3);
  border-radius: 50px;
  padding: 3px 12px;
  font-size: 11px;
  font-weight: 700;
}

/* ── Doughnut Center ── */
.doughnut-wrap {
  position: relative;
  width: 100%;
  max-width: 240px;
  margin: 0 auto 16px;
}
.doughnut-wrap canvas { max-height: 240px; }
.doughnut-center {
  position: absolute;
  inset: 0;
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  pointer-events: none;
}
.doughnut-num { font-size: 36px; font-weight: 800; color: #fff; line-height: 1; }
.doughnut-lbl { font-size: 12px; color: #64748b; margin-top: 4px; }

/* ── Custom Legend ── */
.custom-legend {
  display: flex;
  flex-wrap: wrap;
  gap: 10px 20px;
  justify-content: center;
  margin-top: 6px;
}
.legend-item {
  display: flex;
  align-items: center;
  gap: 7px;
  font-size: 13px;
  color: #94a3b8;
}
.legend-item strong { color: #e2e8f0; margin-left: 2px; }
.legend-dot {
  width: 10px; height: 10px;
  border-radius: 50%;
  flex-shrink: 0;
}

/* ── Notify Modal ── */
.notify-overlay { display:none; position:fixed; inset:0; background:rgba(0,0,0,.55);
                  backdrop-filter:blur(5px); z-index:99999; align-items:center; justify-content:center; }
.notify-overlay.active { display:flex; }
.notify-modal { background:#1e293b; border:1px solid rgba(255,255,255,.12); border-radius:24px;
                padding:34px 38px; max-width:480px; width:92%;
                box-shadow:0 25px 60px rgba(0,0,0,.5); animation:popIn .3s cubic-bezier(.34,1.56,.64,1); }
.notify-modal h5 { font-size:18px; font-weight:800; color:#fff; margin-bottom:4px; }
.notify-patient { font-size:14px; color:#14b8a6; font-weight:700; margin-bottom:16px; }
.notify-risk    { display:inline-block; padding:4px 14px; border-radius:20px;
                  font-size:12px; font-weight:700; color:#fff; margin-bottom:18px; }
textarea.notify-textarea { height:130px; resize:none; }
/* selects inside modal */
.notify-modal select option { background:#1e293b !important; color:#f1f5f9 !important; }

.btn-notify { background:linear-gradient(135deg,#14b8a6,#0f766e); color:#fff; border:none;
              border-radius:50px; padding:11px 28px; font-weight:700; cursor:pointer; transition:.2s; }
.btn-notify:hover { transform:translateY(-2px); box-shadow:0 6px 18px rgba(20,184,166,.35); }
.notify-no-email { background:rgba(248,113,113,.12); border:1px solid rgba(248,113,113,.3);
                   border-radius:12px; padding:12px 16px; font-size:13px; color:#f87171; margin-top:10px; }

/* ── Risk filter pills ── */
.filter-pill { display:inline-block; padding:5px 14px; border-radius:50px; font-size:12px;
               font-weight:700; cursor:pointer; border:1.5px solid transparent;
               text-decoration:none; transition:.2s; color:#fff; }
.filter-pill:hover { opacity:.85; }
.pill-all      { background:rgba(255,255,255,.1); border-color:rgba(255,255,255,.2); }
.pill-low      { background:rgba(16,185,129,.15); border-color:#10b981; color:#10b981; }
.pill-medium   { background:rgba(245,158,11,.15); border-color:#f59e0b; color:#f59e0b; }
.pill-high     { background:rgba(59,130,246,.15); border-color:#3b82f6; color:#3b82f6; }
.pill-critical { background:rgba(239,68,68,.15);  border-color:#ef4444; color:#ef4444; }
.pill-active   { color:#fff !important; }
.pill-active.pill-low      { background:#10b981; }
.pill-active.pill-medium   { background:#f59e0b; }
.pill-active.pill-high     { background:#3b82f6; }
.pill-active.pill-critical { background:#ef4444; }
.pill-active.pill-all      { background:rgba(255,255,255,.25); }

/* ── Notify Toast (rich) ── */
.notify-toast {
  position: fixed; top: 24px; right: 24px; z-index: 999999;
  min-width: 340px; max-width: 440px;
  background: #fff; border-radius: 18px;
  box-shadow: 0 20px 50px rgba(0,0,0,.22);
  display: flex; align-items: stretch; overflow: hidden;
  transform: translateX(calc(100% + 30px));
  transition: transform .45s cubic-bezier(.34,1.56,.64,1);
}
.notify-toast.show { transform: translateX(0); }
.notify-toast.hide { transform: translateX(calc(100% + 30px)); transition: transform .3s ease-in; }
.nt-stripe { width: 6px; flex-shrink: 0; }
.nt-success .nt-stripe { background: linear-gradient(180deg,#22c55e,#16a34a); }
.nt-error   .nt-stripe { background: linear-gradient(180deg,#ef4444,#dc2626); }
.nt-body { display: flex; align-items: flex-start; gap: 14px; padding: 18px 16px 22px 14px; flex: 1; }
.nt-icon { width: 44px; height: 44px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 20px; flex-shrink: 0; }
.nt-success .nt-icon { background: #dcfce7; color: #16a34a; }
.nt-error   .nt-icon { background: #fee2e2; color: #dc2626; }
.nt-content { flex: 1; }
.nt-title   { font-size: 14px; font-weight: 800; margin-bottom: 4px; }
.nt-success .nt-title { color: #15803d; }
.nt-error   .nt-title { color: #b91c1c; }
.nt-msg     { font-size: 13px; color: #374151; line-height: 1.5; }
.nt-close   { background: none; border: none; color: #9ca3af; font-size: 16px; cursor: pointer; padding: 4px 12px 4px 4px; align-self: flex-start; margin-top: 16px; transition: color .15s; }
.nt-close:hover { color: #111; }
.nt-bar { position: absolute; bottom: 0; left: 0; height: 4px; width: 100%; }
.nt-bar-fill { height: 100%; animation: ntBar var(--dur,5s) linear forwards; }
.nt-success .nt-bar-fill { background: linear-gradient(90deg,#86efac,#22c55e); }
.nt-error   .nt-bar-fill { background: linear-gradient(90deg,#fca5a5,#ef4444); }
@keyframes ntBar { from { width: 100%; } to { width: 0%; } }
</style>

<div class="container my-5"><div class="main-box">

  <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
    <h2 class="page-title"><i class="fa-solid fa-robot"></i> AI Medical Dashboard</h2>
    <div class="d-flex gap-2 flex-wrap">
      <button onclick="window.print()" class="btn btn-secondary px-3 py-2" style="font-size:13px;">
        <i class="fas fa-print me-2"></i>Print / Export
      </button>
      <a href="{{ route('admin.patients.index') }}" class="btn btn-secondary px-3 py-2" style="font-size:13px;">
        <i class="fas fa-users me-2"></i>Manage Patients
      </a>
    </div>
  </div>

  {{-- Risk Summary Cards --}}
  <div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
      <div class="stat-card c-low">
        <p><i class="fa fa-leaf me-1"></i> Low Risk</p>
        <h2>{{ $low }}</h2>
      </div>
    </div>
    <div class="col-6 col-md-3">
      <div class="stat-card c-medium">
        <p><i class="fa fa-exclamation-triangle me-1"></i> Medium</p>
        <h2>{{ $medium }}</h2>
      </div>
    </div>
    <div class="col-6 col-md-3">
      <div class="stat-card c-high">
        <p><i class="fa fa-chart-line me-1"></i> High</p>
        <h2>{{ $high }}</h2>
      </div>
    </div>
    <div class="col-6 col-md-3">
      <div class="stat-card c-critical">
        <p><i class="fa fa-skull-crossbones me-1"></i> Critical</p>
        <h2>{{ $critical }}</h2>
      </div>
    </div>
  </div>

  {{-- Risk Score Breakdown info card --}}
  <div class="table-box p-4 mb-4">
    <div style="font-size:14px;font-weight:700;color:#cbd5e1;margin-bottom:14px;">
      <i class="fas fa-info-circle me-2" style="color:#14b8a6;"></i>How Risk Score is Calculated
    </div>
    <div class="row g-3 text-center">
      <div class="col-6 col-md-3">
        <div style="background:rgba(16,185,129,.1);border:1px solid rgba(16,185,129,.3);border-radius:14px;padding:14px 10px;">
          <div style="font-size:22px;margin-bottom:6px;">🟢</div>
          <div style="font-weight:800;color:#10b981;font-size:14px;">Low</div>
          <div style="font-size:11px;color:#64748b;margin:4px 0;">≤ 40 pts</div>
          <div style="font-size:12px;color:#94a3b8;">Normal vitals — no immediate concern</div>
        </div>
      </div>
      <div class="col-6 col-md-3">
        <div style="background:rgba(245,158,11,.1);border:1px solid rgba(245,158,11,.3);border-radius:14px;padding:14px 10px;">
          <div style="font-size:22px;margin-bottom:6px;">🟡</div>
          <div style="font-weight:800;color:#f59e0b;font-size:14px;">Medium</div>
          <div style="font-size:11px;color:#64748b;margin:4px 0;">41–80 pts</div>
          <div style="font-size:12px;color:#94a3b8;">Borderline — monitor closely</div>
        </div>
      </div>
      <div class="col-6 col-md-3">
        <div style="background:rgba(59,130,246,.1);border:1px solid rgba(59,130,246,.3);border-radius:14px;padding:14px 10px;">
          <div style="font-size:22px;margin-bottom:6px;">🟠</div>
          <div style="font-weight:800;color:#3b82f6;font-size:14px;">High</div>
          <div style="font-size:11px;color:#64748b;margin:4px 0;">81–120 pts</div>
          <div style="font-size:12px;color:#94a3b8;">Elevated risk — follow up soon</div>
        </div>
      </div>
      <div class="col-6 col-md-3">
        <div style="background:rgba(239,68,68,.1);border:1px solid rgba(239,68,68,.3);border-radius:14px;padding:14px 10px;">
          <div style="font-size:22px;margin-bottom:6px;">🔴</div>
          <div style="font-weight:800;color:#ef4444;font-size:14px;">Critical</div>
          <div style="font-size:11px;color:#64748b;margin:4px 0;">> 120 pts</div>
          <div style="font-size:12px;color:#94a3b8;">Immediate attention needed</div>
        </div>
      </div>
    </div>
  </div>

  {{-- Filters --}}
  <div class="table-box p-3 mb-3">
    <form class="row g-2 align-items-end" method="GET">
      <div class="col-md-4">
        <label style="font-size:12px;color:#94a3b8;margin-bottom:6px;">Search Patient</label>
        <input name="search" class="form-control" value="{{ $search }}" placeholder="Patient name…">
      </div>
      <div class="col-md-3">
        <label style="font-size:12px;color:#94a3b8;margin-bottom:6px;">Disease Type</label>
        <select name="disease" class="form-control">
          <option value="">All Diseases</option>
          @foreach($allDiseases as $d)
            <option value="{{ $d }}" {{ $disease===$d ? 'selected':'' }} class="text-dark">{{ $d }}</option>
          @endforeach
        </select>
      </div>
      <div class="col-md-3">
        <label style="font-size:12px;color:#94a3b8;margin-bottom:6px;">Risk Level</label>
        <select name="risk" class="form-control">
          <option value="">All Levels</option>
          @foreach(['Low','Medium','High','Critical'] as $rl)
            <option value="{{ $rl }}" {{ ($risk ?? '')===$rl ? 'selected':'' }} class="text-dark">{{ $rl }}</option>
          @endforeach
        </select>
      </div>
      <div class="col-md-2">
        <button class="btn btn-teal w-100 py-3"><i class="fas fa-filter me-1"></i>Filter</button>
      </div>
    </form>
  </div>

  {{-- Top Critical Patients Alert --}}
  @if($criticalRows->isNotEmpty())
  <div style="background:rgba(239,68,68,.08);border:1px solid rgba(239,68,68,.3);border-radius:16px;padding:20px;margin-bottom:20px;">
    <div class="d-flex justify-content-between align-items-start flex-wrap gap-2 mb-2">
      <div style="font-size:15px;font-weight:800;color:#ef4444;">
        ⚠️ Critical Patients — Immediate Attention Required
      </div>
      @if($filtersActive)
      <span style="background:rgba(239,68,68,.15);color:#fca5a5;border:1px solid rgba(239,68,68,.3);border-radius:50px;padding:3px 12px;font-size:11px;font-weight:700;">
        Showing all critical patients regardless of active filters
      </span>
      @endif
    </div>
    <div style="margin-bottom:14px;"></div>
    <div class="table-responsive">
      <table class="table table-dark align-middle text-center mb-0" style="background:transparent;">
        <thead>
          <tr style="border-color:rgba(239,68,68,.2);">
            <th style="font-size:12px;color:#f87171;">Patient Name</th>
            <th style="font-size:12px;color:#f87171;">BP</th>
            <th style="font-size:12px;color:#f87171;">Sugar</th>
            <th style="font-size:12px;color:#f87171;">BMI</th>
            <th style="font-size:12px;color:#f87171;">Score</th>
            <th style="font-size:12px;color:#f87171;">Notify</th>
          </tr>
        </thead>
        <tbody>
          @foreach($criticalRows as $cr)
          <tr style="border-color:rgba(239,68,68,.15);">
            <td style="font-weight:700;color:#fca5a5;">{{ $cr->name }}</td>
            <td style="color:#94a3b8;">{{ $cr->blood_pressure ?? '—' }}</td>
            <td style="color:#94a3b8;">{{ $cr->sugar_level ?? '—' }}</td>
            <td style="color:#94a3b8;">{{ $cr->bmi ?? '—' }}</td>
            <td>
              <span style="background:#ef4444;color:#fff;padding:3px 10px;border-radius:20px;font-size:12px;font-weight:700;">
                {{ $cr->risk_score }} / 180
              </span>
            </td>
            <td>
              <button type="button"
                class="btn btn-sm"
                style="background:linear-gradient(135deg,#ef4444,#b91c1c);color:#fff;min-width:80px;font-size:12px;"
                onclick="openNotifyModal(
                  {{ $cr->id }},
                  '{{ addslashes($cr->name) }}',
                  '{{ addslashes($cr->email ?? '') }}',
                  '{{ $cr->risk_level }}',
                  '{{ route('admin.csv.notify', $cr->id) }}'
                )">
                <i class="fas fa-envelope me-1"></i>Notify
              </button>
            </td>
          </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </div>
  @endif

  {{-- Patients Table --}}
  <div class="table-box">
    <table class="table table-dark align-middle text-center">
      <thead>
        <tr>
          <th>#</th>
          <th>Name</th>
          <th>Email</th>
          <th>Disease</th>
          <th>BP</th>
          <th>Sugar</th>
          <th>BMI</th>
          <th>AI Score</th>
          <th>Risk Level</th>
          <th>Notify</th>
        </tr>
      </thead>
      <tbody>
        @forelse($rows as $r)
        @php
          $riskClass = match($r->risk_level) {
            'Low'      => 'c-low',
            'Medium'   => 'c-medium',
            'High'     => 'c-high',
            'Critical' => 'c-critical',
            default    => ''
          };
          $riskIcon = match($r->risk_level) {
            'Critical' => '⚠️',
            'High'     => '🔴',
            'Medium'   => '🟡',
            default    => '🟢',
          };
          $barColor = match($r->risk_level) {
            'Medium'   => '#f59e0b',
            'High'     => '#3b82f6',
            'Critical' => '#ef4444',
            default    => '#10b981',
          };
          $scoreWidth = round(($r->risk_score / 180) * 100);
        @endphp
        <tr>
          <td>{{ $r->id }}</td>
          <td style="font-weight:600">{{ $r->name }}</td>
          <td style="font-size:12px;color:#94a3b8">
            {{ $r->email ?: '—' }}
          </td>
          <td>{{ $r->disease_type }}</td>
          <td>{{ $r->blood_pressure ?? '—' }}</td>
          <td>{{ $r->sugar_level ?? '—' }}</td>
          <td>{{ $r->bmi ?? '—' }}</td>
          <td style="min-width:130px;">
            <div style="font-size:11px;color:#94a3b8;margin-bottom:4px;">{{ $r->risk_score }} / 180</div>
            <div style="background:rgba(255,255,255,.08);border-radius:50px;height:8px;overflow:hidden;">
              <div style="width:{{ $scoreWidth }}%;height:100%;border-radius:50px;background:{{ $barColor }};"></div>
            </div>
          </td>
          <td>
            <span class="badge-risk {{ $riskClass }}">{{ $riskIcon }} {{ $r->risk_level }}</span>
          </td>
          <td>
            <button type="button"
              class="btn btn-sm"
              style="background:linear-gradient(135deg,#14b8a6,#0f766e);color:#fff;min-width:100px;"
              onclick="openNotifyModal(
                {{ $r->id }},
                '{{ addslashes($r->name) }}',
                '{{ addslashes($r->email ?? '') }}',
                '{{ $r->risk_level }}',
                '{{ route('admin.csv.notify', $r->id) }}'
              )">
              <i class="fas fa-envelope me-1"></i>Notify
            </button>
          </td>
        </tr>
        @empty
        <tr><td colspan="10" class="text-center py-4" style="color:#94a3b8">No patients found.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>

  {{-- Charts Row 1 --}}
  <div class="row g-4 mt-3">
    <div class="col-md-5">
      <div class="chart-box h-100">
        <div class="chart-header">
          <span><i class="fas fa-circle-half-stroke me-2" style="color:#14b8a6"></i>Risk Distribution</span>
          <span class="chart-total-badge">{{ $low+$medium+$high+$critical }} patients</span>
        </div>
        <div class="doughnut-wrap">
          <canvas id="riskDoughnut"></canvas>
          <div class="doughnut-center">
            <span class="doughnut-num">{{ $low+$medium+$high+$critical }}</span>
            <span class="doughnut-lbl">Total</span>
          </div>
        </div>
        <div class="custom-legend">
          <div class="legend-item"><span class="legend-dot" style="background:#10b981"></span>Low <strong>{{ $low }}</strong></div>
          <div class="legend-item"><span class="legend-dot" style="background:#f59e0b"></span>Medium <strong>{{ $medium }}</strong></div>
          <div class="legend-item"><span class="legend-dot" style="background:#3b82f6"></span>High <strong>{{ $high }}</strong></div>
          <div class="legend-item"><span class="legend-dot" style="background:#ef4444"></span>Critical <strong>{{ $critical }}</strong></div>
        </div>
      </div>
    </div>
    <div class="col-md-7">
      <div class="chart-box h-100">
        <div class="chart-header">
          <span><i class="fas fa-bacteria me-2" style="color:#f59e0b"></i>Patients per Disease</span>
        </div>
        <canvas id="diseaseBar" style="max-height:300px"></canvas>
      </div>
    </div>
  </div>

  {{-- Charts Row 2 --}}
  <div class="row g-4 mt-1">
    <div class="col-12">
      <div class="chart-box">
        <div class="chart-header">
          <span><i class="fas fa-heart-pulse me-2" style="color:#3b82f6"></i>BP · Sugar · BMI — Top 25 Patients</span>
          <span style="font-size:11px;color:#64748b">Hover bars for exact values</span>
        </div>
        <canvas id="vitalsBar" style="max-height:300px"></canvas>
      </div>
    </div>
  </div>

</div></div>

{{-- ═══ Notify Toast ═══ --}}
@php
  $ntSuccess = session('success');
  $ntError   = session('error');
@endphp
@if($ntSuccess || $ntError)
<div class="notify-toast {{ $ntSuccess ? 'nt-success' : 'nt-error' }}" id="notifyToast">
  <div class="nt-stripe"></div>
  <div class="nt-body">
    <div class="nt-icon">
      @if($ntSuccess)
        <i class="fas fa-circle-check"></i>
      @else
        <i class="fas fa-circle-xmark"></i>
      @endif
    </div>
    <div class="nt-content">
      <div class="nt-title">
        @if($ntSuccess) ✅ Notification Sent! @else ❌ Failed to Send @endif
      </div>
      <div class="nt-msg">{{ $ntSuccess ?? $ntError }}</div>
    </div>
  </div>
  <button class="nt-close" onclick="closeNotifyToast()" aria-label="Close">
    <i class="fas fa-xmark"></i>
  </button>
  <div class="nt-bar"><div class="nt-bar-fill" style="--dur:5s"></div></div>
</div>
@endif

{{-- ═══ Notify Modal ═══ --}}
<div class="notify-overlay" id="notifyOverlay">
  <div class="notify-modal">
    <h5><i class="fas fa-paper-plane me-2" style="color:#14b8a6"></i>Send Health Notification</h5>
    <p class="notify-patient" id="notifyPatientName"></p>

    <div id="notifyEmailWrap">
      <span class="notify-risk" id="notifyRiskBadge"></span>

      <form method="POST" id="notifyForm">
        @csrf
        <div class="mb-3">
          <label style="font-size:13px;color:#94a3b8">To (patient email)</label>
          <p id="notifyEmailDisplay" style="color:#38bdf8;font-weight:600;font-size:14px;margin:4px 0 12px;"></p>
        </div>
        <div class="mb-3">
          <label style="font-size:13px;color:#94a3b8;margin-bottom:8px;display:block;">
            Message to patient <span style="color:#f87171">*</span>
          </label>
          <textarea name="message" class="form-control notify-textarea"
            placeholder="e.g. Your blood pressure is elevated. Please schedule a follow-up appointment as soon as possible and take your prescribed medication…"
            id="notifyMessage"></textarea>
        </div>
        <div class="d-flex gap-2 mt-3">
          <button type="submit" class="btn-notify">
            <i class="fas fa-paper-plane me-2"></i>Send Email
          </button>
          <button type="button" onclick="closeNotifyModal()" class="btn-del-cancel">Cancel</button>
        </div>
      </form>
    </div>

    <div id="notifyNoEmail" style="display:none">
      <div class="notify-no-email">
        <i class="fas fa-exclamation-circle me-2"></i>
        This patient has no email address on file. Please
        <a href="#" id="editPatientLink" style="color:#f87171;font-weight:700;">update their profile</a>
        first.
      </div>
      <div class="mt-3 text-center">
        <button onclick="closeNotifyModal()" class="btn-del-cancel">Close</button>
      </div>
    </div>

  </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<script>
/* ══════════════════════════════════════
   Shared helpers
══════════════════════════════════════ */
const gridColor  = 'rgba(255,255,255,.06)';
const tickColor  = '#64748b';
const legendFont = { color:'#cbd5e1', size: 12 };

function tooltipPlugin() {
  return {
    backgroundColor : 'rgba(15,23,42,.92)',
    borderColor     : 'rgba(255,255,255,.1)',
    borderWidth     : 1,
    titleColor      : '#f8fafc',
    bodyColor       : '#94a3b8',
    padding         : 12,
    cornerRadius    : 10,
    displayColors   : true,
    boxWidth        : 10,
    boxHeight       : 10,
  };
}

/* ══════════════════════════════════════
   1. Risk Doughnut
══════════════════════════════════════ */
new Chart(document.getElementById('riskDoughnut'), {
  type: 'doughnut',
  data: {
    labels  : ['Low','Medium','High','Critical'],
    datasets: [{
      data            : [{{ $low }},{{ $medium }},{{ $high }},{{ $critical }}],
      backgroundColor : ['#10b981','#f59e0b','#3b82f6','#ef4444'],
      hoverBackgroundColor: ['#059669','#d97706','#2563eb','#dc2626'],
      borderWidth     : 3,
      borderColor     : '#0f172a',
      hoverOffset     : 8,
    }]
  },
  options: {
    cutout  : '72%',
    plugins : {
      legend : { display: false },
      tooltip: {
        ...tooltipPlugin(),
        callbacks: {
          label: ctx => {
            const total = ctx.dataset.data.reduce((a,b)=>a+b,0);
            const pct   = total ? ((ctx.parsed / total) * 100).toFixed(1) : 0;
            return `  ${ctx.label}: ${ctx.parsed}  (${pct}%)`;
          }
        }
      }
    },
    animation: { animateRotate: true, duration: 900 }
  }
});

/* ══════════════════════════════════════
   2. Disease Horizontal Bar
══════════════════════════════════════ */
const diseaseLabels = {!! json_encode($diseases->keys()->values()) !!};
const diseaseCounts = {!! json_encode($diseases->values()->values()) !!};

// Colour palette cycling
const palette = ['#14b8a6','#3b82f6','#f59e0b','#ef4444','#8b5cf6','#10b981','#f97316','#06b6d4'];
const diseaseColors = diseaseLabels.map((_,i) => palette[i % palette.length]);

new Chart(document.getElementById('diseaseBar'), {
  type: 'bar',
  data: {
    labels  : diseaseLabels,
    datasets: [{
      label          : 'Patients',
      data           : diseaseCounts,
      backgroundColor: diseaseColors.map(c => c + 'cc'),
      hoverBackgroundColor: diseaseColors,
      borderRadius   : 8,
      borderSkipped  : false,
    }]
  },
  options: {
    indexAxis : 'y',          // horizontal bars
    plugins   : {
      legend : { display: false },
      tooltip: {
        ...tooltipPlugin(),
        callbacks: {
          label: ctx => `  ${ctx.parsed.x} patient${ctx.parsed.x !== 1 ? 's':''}`,
        }
      }
    },
    scales: {
      x: {
        grid  : { color: gridColor },
        ticks : { color: tickColor, precision: 0 },
        border: { dash: [4,4] },
      },
      y: {
        grid  : { display: false },
        ticks : { color: '#e2e8f0', font: { weight:'600', size:12 } },
      }
    },
    animation: { duration: 800 }
  }
});

/* ══════════════════════════════════════
   3. Vitals Grouped Bar  (BP / Sugar / BMI)
══════════════════════════════════════ */
@php
  $top25      = $rows->take(25);
  $vitalNames = $top25->pluck('name')->map(fn($n) => strlen($n)>12 ? substr($n,0,12).'…' : $n);
@endphp

new Chart(document.getElementById('vitalsBar'), {
  type: 'bar',
  data: {
    labels  : {!! json_encode($vitalNames->values()) !!},
    datasets: [
      {
        label          : 'Blood Pressure',
        data           : {!! json_encode($top25->pluck('blood_pressure')->map(fn($v)=>(float)$v)->values()) !!},
        backgroundColor: 'rgba(59,130,246,.75)',
        hoverBackgroundColor: '#3b82f6',
        borderRadius   : 5,
        borderSkipped  : false,
      },
      {
        label          : 'Sugar Level',
        data           : {!! json_encode($top25->pluck('sugar_level')->map(fn($v)=>(float)$v)->values()) !!},
        backgroundColor: 'rgba(239,68,68,.75)',
        hoverBackgroundColor: '#ef4444',
        borderRadius   : 5,
        borderSkipped  : false,
      },
      {
        label          : 'BMI',
        data           : {!! json_encode($top25->pluck('bmi')->map(fn($v)=>(float)$v)->values()) !!},
        backgroundColor: 'rgba(20,184,166,.75)',
        hoverBackgroundColor: '#14b8a6',
        borderRadius   : 5,
        borderSkipped  : false,
      },
    ]
  },
  options: {
    plugins: {
      legend : {
        labels    : { ...legendFont, boxWidth: 12, boxHeight: 12, borderRadius: 4, useBorderRadius: true },
        position  : 'top',
      },
      tooltip: {
        ...tooltipPlugin(),
        mode     : 'index',
        intersect: false,
        callbacks : {
          label: ctx => {
            const units = ['mmHg','mg/dL',''];
            return `  ${ctx.dataset.label}: ${ctx.parsed.y} ${units[ctx.datasetIndex]}`;
          }
        }
      }
    },
    interaction : { mode:'index', intersect: false },
    scales: {
      x: {
        grid  : { display: false },
        ticks : { color: tickColor, maxRotation: 35, font:{ size:11 } },
      },
      y: {
        grid  : { color: gridColor },
        ticks : { color: tickColor },
        border: { dash: [4,4] },
      }
    },
    animation: { duration: 900 }
  }
});

/* ══════════════════════════════════════
   Notify Modal
══════════════════════════════════════ */
const riskColors = { Low:'#10b981', Medium:'#f59e0b', High:'#3b82f6', Critical:'#ef4444' };

function openNotifyModal(id, name, email, risk, url) {
  document.getElementById('notifyPatientName').textContent = name;
  document.getElementById('notifyForm').action = url;
  document.getElementById('notifyMessage').value = '';

  const badge = document.getElementById('notifyRiskBadge');
  badge.textContent      = risk + ' Risk';
  badge.style.background = riskColors[risk] || '#64748b';

  const emailWrap  = document.getElementById('notifyEmailWrap');
  const noEmailDiv = document.getElementById('notifyNoEmail');

  if (email && email.trim() !== '') {
    document.getElementById('notifyEmailDisplay').textContent = email;
    emailWrap.style.display  = 'block';
    noEmailDiv.style.display = 'none';
  } else {
    emailWrap.style.display  = 'none';
    noEmailDiv.style.display = 'block';
    document.getElementById('editPatientLink').href = '/admin/patients/' + id + '/edit';
  }
  document.getElementById('notifyOverlay').classList.add('active');
}

function closeNotifyModal() {
  document.getElementById('notifyOverlay').classList.remove('active');
}

document.getElementById('notifyOverlay').addEventListener('click', function(e) {
  if (e.target === this) closeNotifyModal();
});

/* ══════════════════════════════════════
   Notify Toast auto-show & dismiss
══════════════════════════════════════ */
(function () {
  var t = document.getElementById('notifyToast');
  if (!t) return;
  /* slide in */
  requestAnimationFrame(function () {
    requestAnimationFrame(function () { t.classList.add('show'); });
  });
  /* auto-dismiss after 5s */
  var timer = setTimeout(function () { closeNotifyToast(); }, 5000);
  window.closeNotifyToast = function () {
    clearTimeout(timer);
    t.classList.remove('show');
    t.classList.add('hide');
    setTimeout(function () { if (t.parentNode) t.remove(); }, 350);
  };
})();
</script>
@endpush
@endsection
