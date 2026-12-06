@extends('layouts.admin')
@section('content')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<style>
  .dashboard-title{font-size:36px;font-weight:800;color:var(--text-main);}
  .dashboard-title span{color:#14b8a6;}
  .dashboard-sub{color:var(--text-muted);font-size:15px;}

  /* ── Stat cards ── */
  .card-box{padding:20px 18px;border-radius:22px;color:#fff;text-align:center;overflow:hidden;position:relative;transition:.35s;box-shadow:0 8px 24px rgba(0,0,0,.22);}
  .card-box::before{content:'';position:absolute;width:130px;height:130px;border-radius:50%;background:rgba(255,255,255,.09);top:-50px;right:-40px;pointer-events:none;}
  .card-box:hover{transform:translateY(-5px);box-shadow:0 14px 32px rgba(0,0,0,.3);}
  .card-icon{font-size:28px;margin-bottom:10px;position:relative;z-index:2;}
  .card-box h3{font-size:30px;font-weight:800;margin-bottom:4px;position:relative;z-index:2;line-height:1;}
  .card-box p{font-size:13px;margin:0;position:relative;z-index:2;opacity:.88;font-weight:600;text-transform:uppercase;letter-spacing:.4px;}
  .c1{background:linear-gradient(135deg,#2563eb,#1d4ed8);}
  .c2{background:linear-gradient(135deg,#10b981,#059669);}
  .c3{background:linear-gradient(135deg,#f59e0b,#d97706);}
  .c4{background:linear-gradient(135deg,#ef4444,#dc2626);}
  .c5{background:linear-gradient(135deg,#06b6d4,#0284c7);}

  /* ── Chart cards ── */
  .chart-box{background:var(--bg-stats);border:1px solid var(--border-color);border-radius:24px;padding:24px 22px;box-shadow:var(--shadow-main);transition:.35s, background .35s;height:100%;}
  .chart-box:hover{transform:translateY(-4px);}
  .chart-title{font-size:16px;font-weight:700;margin-bottom:18px;color:var(--text-main);display:flex;align-items:center;gap:8px;}
  .chart-title-icon{width:30px;height:30px;border-radius:8px;display:flex;align-items:center;justify-content:center;font-size:13px;color:#fff;flex-shrink:0;}
  .chart-wrap{position:relative;width:100%;}
  .chart-wrap canvas{position:absolute;top:0;left:0;width:100%!important;height:100%!important;}

  /* ── System Records ── */
  .stats-box{margin-top:28px;background:var(--bg-stats);border-radius:24px;padding:28px;border:1px solid var(--border-color);box-shadow:var(--shadow-main);transition:background .35s;}
  .stats-title{text-align:center;margin-bottom:20px;font-size:20px;font-weight:700;color:var(--text-main);}
  .rec-item{display:flex;align-items:center;gap:14px;padding:10px 0;border-bottom:1px solid var(--border-color);}
  .rec-item:last-child{border-bottom:none;padding-bottom:0;}
  .rec-left{display:flex;align-items:center;gap:10px;min-width:180px;}
  .rec-icon{width:34px;height:34px;border-radius:9px;display:flex;align-items:center;justify-content:center;font-size:14px;flex-shrink:0;}
  .rec-label{font-size:13px;font-weight:600;color:var(--text-main);}
  .rec-count{font-size:18px;font-weight:800;line-height:1;}
  .rec-bar-wrap{flex:1;height:8px;background:var(--bg-table-even);border-radius:20px;overflow:hidden;}
  .rec-bar{height:100%;border-radius:20px;transition:width .8s cubic-bezier(.4,0,.2,1);}
  .rec-pct{font-size:12px;font-weight:700;min-width:36px;text-align:right;}

  @media(max-width:768px){
    .dashboard-title{font-size:24px;}
    .chart-wrap{height:220px!important;}
    .card-box h3{font-size:24px;}
  }
</style>

<div class="container py-4">
  <div class="text-center mb-4">
    <h1 class="dashboard-title">Medical <span>Dashboard</span></h1>
    <p class="dashboard-sub">Smart Hospital Management &amp; Analytics System</p>
  </div>

  {{-- Stat Cards --}}
  <div class="row g-3 mb-4">
    <div class="col-6 col-md-4 col-lg">
      <div class="card-box c1">
        <div class="card-icon"><i class="fa-solid fa-user-injured"></i></div>
        <h3>{{ $patientCount }}</h3><p>Patients</p>
      </div>
    </div>
    <div class="col-6 col-md-4 col-lg">
      <div class="card-box c2">
        <div class="card-icon"><i class="fa-solid fa-user-doctor"></i></div>
        <h3>{{ $researchCount }}</h3><p>Researchers</p>
      </div>
    </div>
    <div class="col-6 col-md-4 col-lg">
      <div class="card-box c3">
        <div class="card-icon"><i class="fa-solid fa-flask"></i></div>
        <h3>{{ $studyCount }}</h3><p>Studies</p>
      </div>
    </div>
    <div class="col-6 col-md-6 col-lg">
      <div class="card-box c4">
        <div class="card-icon"><i class="fa-solid fa-hospital-user"></i></div>
        <h3>{{ $studyPatientCount }}</h3><p>Enrollments</p>
      </div>
    </div>
    <div class="col-6 col-md-6 col-lg">
      <div class="card-box c5">
        <div class="card-icon"><i class="fa-solid fa-file-arrow-up"></i></div>
        <h3>{{ $uploadCount }}</h3><p>Uploads</p>
      </div>
    </div>
  </div>

  {{-- Charts Row 1: System Stats + Gender --}}
  <div class="row g-4 mb-4">

    {{-- System Statistics — Bar --}}
    <div class="col-12 col-lg-5">
      <div class="chart-box">
        <div class="chart-title">
          <div class="chart-title-icon" style="background:linear-gradient(135deg,#2563eb,#1d4ed8);">
            <i class="fas fa-chart-column"></i>
          </div>
          System Statistics
        </div>
        <div class="chart-wrap" style="height:240px;">
          <canvas id="chartBar"></canvas>
        </div>
      </div>
    </div>

    {{-- Gender Distribution — Doughnut --}}
    <div class="col-12 col-lg-3">
      <div class="chart-box">
        <div class="chart-title">
          <div class="chart-title-icon" style="background:linear-gradient(135deg,#0891b2,#0e7490);">
            <i class="fas fa-venus-mars"></i>
          </div>
          Gender
        </div>
        <div class="chart-wrap" style="height:240px;">
          <canvas id="chartGender"></canvas>
        </div>
      </div>
    </div>

    {{-- Disease Types — Horizontal Bar --}}
    <div class="col-12 col-lg-4">
      <div class="chart-box">
        <div class="chart-title">
          <div class="chart-title-icon" style="background:linear-gradient(135deg,#7c3aed,#5b21b6);">
            <i class="fas fa-virus"></i>
          </div>
          Disease Types
        </div>
        <div class="chart-wrap" style="height:240px;">
          <canvas id="chartDisease"></canvas>
        </div>
      </div>
    </div>

  </div>


</div>

@push('scripts')
<script>
(function(){
  function isDark(){ return document.documentElement.getAttribute('data-theme') !== 'light'; }
  function tc(){ return isDark() ? '#cbd5e1' : '#334155'; }
  function gc(){ return isDark() ? 'rgba(255,255,255,.07)' : 'rgba(0,0,0,.06)'; }
  function bc(){ return isDark() ? '#0f172a' : '#f8fafc'; }

  var TT = {
    backgroundColor:'rgba(15,23,42,.93)',titleColor:'#f8fafc',bodyColor:'#94a3b8',
    borderColor:'rgba(255,255,255,.1)',borderWidth:1,padding:12,cornerRadius:10,
    displayColors:true,boxWidth:9,boxHeight:9
  };

  /* ── System Statistics — Vertical Bar ── */
  var bar = new Chart(document.getElementById('chartBar'), {
    type: 'bar',
    data: {
      labels: ['Patients','Researchers','Studies','Enrollments','Uploads'],
      datasets:[{
        label:'Count',
        data:[{{ $patientCount }},{{ $researchCount }},{{ $studyCount }},{{ $studyPatientCount }},{{ $uploadCount }}],
        backgroundColor:['#3b82f6','#10b981','#f59e0b','#ef4444','#06b6d4'],
        borderRadius:10,
        borderSkipped:false,
        hoverBackgroundColor:['#60a5fa','#34d399','#fbbf24','#f87171','#22d3ee'],
      }]
    },
    options:{
      responsive:true, maintainAspectRatio:false,
      plugins:{
        legend:{display:false},
        tooltip:{...TT, callbacks:{label:ctx=>`  ${ctx.parsed.y}`}}
      },
      scales:{
        y:{beginAtZero:true, ticks:{color:tc(),precision:0}, grid:{color:gc()}},
        x:{ticks:{color:tc()}, grid:{display:false}}
      }
    }
  });

  /* ── Disease Types — Horizontal Bar ── */
  @php
    $dLabels = array_keys($diseaseData);
    $dValues = array_values($diseaseData);
    $dPalette = ['#14b8a6','#3b82f6','#f59e0b','#ef4444','#8b5cf6','#10b981','#f97316','#06b6d4'];
    $dColors  = array_slice($dPalette, 0, count($dLabels));
  @endphp
  var disease = new Chart(document.getElementById('chartDisease'), {
    type: 'bar',
    data: {
      labels: @json($dLabels),
      datasets: [{
        label: 'Patients',
        data: @json($dValues),
        backgroundColor: @json($dColors),
        borderRadius: 7,
        borderSkipped: false,
      }]
    },
    options: {
      indexAxis: 'y',
      responsive: true, maintainAspectRatio: false,
      plugins: {
        legend: { display: false },
        tooltip: { ...TT, callbacks: { label: ctx => `  ${ctx.parsed.x} patient${ctx.parsed.x!==1?'s':''}` } }
      },
      scales: {
        x: { beginAtZero:true, ticks:{ color:tc(), precision:0 }, grid:{ color:gc() } },
        y: { ticks:{ color:tc(), font:{ weight:'600', size:11 } }, grid:{ display:false } }
      }
    }
  });

  /* ── Gender — Doughnut ── */
  @php
    $gLabels = array_keys($genderData);
    $gValues = array_values($genderData);
  @endphp
  var gender = new Chart(document.getElementById('chartGender'), {
    type: 'doughnut',
    data: {
      labels: @json($gLabels),
      datasets: [{
        data: @json($gValues),
        backgroundColor: ['#3b82f6','#ec4899','#f59e0b','#64748b'],
        hoverBackgroundColor: ['#60a5fa','#f472b6','#fbbf24','#94a3b8'],
        hoverOffset: 10,
        borderWidth: 4,
        borderColor: bc(),
      }]
    },
    options: {
      responsive: true, maintainAspectRatio: false, cutout: '65%',
      plugins: {
        legend: {
          position: 'bottom',
          labels: { color:tc(), padding:12, font:{ size:11, weight:'600' }, usePointStyle:true, pointStyle:'circle' }
        },
        tooltip: TT
      },
      animation: { animateRotate:true, duration:800 }
    }
  });

  /* ── Theme refresh ── */
  new MutationObserver(function(){
    var t=tc(), g=gc(), b=bc();
    [bar, disease].forEach(function(c){
      if(c.options.scales?.y?.ticks) c.options.scales.y.ticks.color = t;
      if(c.options.scales?.x?.ticks) c.options.scales.x.ticks.color = t;
      if(c.options.scales?.y?.grid)  c.options.scales.y.grid.color  = g;
      if(c.options.scales?.x?.grid)  c.options.scales.x.grid.color  = g;
      c.update('none');
    });
    gender.options.plugins.legend.labels.color = t;
    gender.data.datasets[0].borderColor = b;
    gender.update('none');
  }).observe(document.documentElement, { attributes:true, attributeFilter:['data-theme'] });

})();
</script>
@endpush
@endsection
