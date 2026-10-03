@extends('layouts.admin')
@section('content')
@include('admin.partials.admin-style')
<style>
  .badge-custom{padding:6px 12px;border-radius:20px;color:white;font-weight:600;}
  .c-low{background:#10b981;}.c-medium{background:#f59e0b;}.c-high{background:#3b82f6;}.c-critical{background:#ef4444;}
  .card-box-sm{padding:20px;border-radius:20px;color:white;text-align:center;}
  .chart-box{background:rgba(255,255,255,.05);border:1px solid rgba(255,255,255,.08);border-radius:20px;height:380px;display:flex;align-items:center;justify-content:center;padding:20px;}
  canvas{width:100%!important;height:320px!important;}
</style>

<div class="container my-5"><div class="main-box">
  <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
    <h2 class="page-title"><i class="fa-solid fa-chart-line"></i> Medical AI Dashboard</h2>
  </div>

  <div class="row mt-3 g-3">
    <div class="col-md-3"><div class="card-box-sm c-low"><i class="fa fa-leaf fa-2x mb-2"></i><div>Low</div><h2>{{ $low }}</h2></div></div>
    <div class="col-md-3"><div class="card-box-sm c-medium"><i class="fa fa-exclamation-triangle fa-2x mb-2"></i><div>Medium</div><h2>{{ $medium }}</h2></div></div>
    <div class="col-md-3"><div class="card-box-sm c-high"><i class="fa fa-chart-line fa-2x mb-2"></i><div>High</div><h2>{{ $high }}</h2></div></div>
    <div class="col-md-3"><div class="card-box-sm c-critical"><i class="fa fa-skull-crossbones fa-2x mb-2"></i><div>Critical</div><h2>{{ $critical }}</h2></div></div>
  </div>

  <div class="table-box mt-4 p-3">
    <form class="row g-2">
      <div class="col-md-6">
        <input name="search" class="form-control" value="{{ $search }}" placeholder="Search patient...">
      </div>
      <div class="col-md-4">
        <select name="disease" class="form-control">
          <option value="">All Diseases</option>
          @foreach($allDiseases as $d)
            <option value="{{ $d }}" {{ $disease===$d?'selected':'' }} class="text-dark">{{ $d }}</option>
          @endforeach
        </select>
      </div>
      <div class="col-md-2">
        <button class="btn btn-success px-4 py-3 w-100">Filter</button>
      </div>
    </form>
  </div>

  <div class="table-box mt-4">
    <table class="table table-dark align-middle text-center">
      <thead><tr><th>Name</th><th>Disease</th><th>BP</th><th>Sugar</th><th>BMI</th><th>Status</th></tr></thead>
      <tbody>
        @forelse($rows as $r)
        @php
          $color = match($r->risk_level) {
            'Low'      => '#10b981',
            'Medium'   => '#f59e0b',
            'High'     => '#3b82f6',
            'Critical' => '#ef4444',
            default    => '#64748b'
          };
        @endphp
        <tr>
          <td>{{ $r->name }}</td>
          <td>{{ $r->disease_type }}</td>
          <td>{{ $r->blood_pressure }}</td>
          <td>{{ $r->sugar_level }}</td>
          <td>{{ $r->bmi }}</td>
          <td><span class="badge-custom" style="background:{{ $color }}">{{ $r->risk_level }}</span></td>
        </tr>
        @empty
        <tr><td colspan="6" class="text-center py-4" style="color:#94a3b8">No patients found.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>

  <div class="row g-4 mt-3 align-items-stretch">
    <div class="col-md-4 d-flex"><div class="chart-box w-100"><canvas id="pie"></canvas></div></div>
    <div class="col-md-4 d-flex"><div class="chart-box w-100"><canvas id="bar"></canvas></div></div>
    <div class="col-md-4 d-flex"><div class="chart-box w-100"><canvas id="disease"></canvas></div></div>
  </div>
</div></div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
new Chart(document.getElementById('pie'),{type:'pie',data:{labels:['Low','Medium','High','Critical'],datasets:[{data:[{{ $low }},{{ $medium }},{{ $high }},{{ $critical }}],backgroundColor:['#10b981','#f59e0b','#3b82f6','#ef4444']}]}});

new Chart(document.getElementById('bar'),{type:'bar',data:{
  labels:{!! json_encode($rows->pluck('name')->toArray()) !!},
  datasets:[
    {label:'BP',data:{!! json_encode($rows->pluck('blood_pressure')->toArray()) !!},backgroundColor:'#3b82f6'},
    {label:'Sugar',data:{!! json_encode($rows->pluck('sugar_level')->toArray()) !!},backgroundColor:'#ef4444'}
  ]
}});

new Chart(document.getElementById('disease'),{type:'pie',data:{
  labels:{!! json_encode($diseases->keys()) !!},
  datasets:[{data:{!! json_encode($diseases->values()) !!},backgroundColor:['#3b82f6','#10b981','#f59e0b','#ef4444','#8b5cf6']}]
}});
</script>
@endpush
@endsection
