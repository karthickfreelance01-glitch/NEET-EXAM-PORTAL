@extends('layouts.admin')

@section('title', 'Admin Dashboard — Macnus NEET')
@section('page_title', 'Dashboard')
@section('crumb', 'Admin')

@section('content')
<div class="page-head">
  <div><h4>Good afternoon, Dr. Ramya 👋</h4><p>Here's what's happening across your NEET model examinations today.</p></div>
  <div class="d-flex gap-2"><select class="form-select form-select-sm" style="width:auto"><option>This month</option><option>Last 7 days</option><option>This year</option></select><a href="{{ route('admin.exams') }}" class="btn btn-navy btn-sm"><i class="bi bi-plus-lg me-1"></i> New examination</a></div>
</div>

<!-- Live strip -->
<div class="live-banner mb-4">
  <span class="status-orb orb-live"></span>
  <div class="flex-grow-1"><b>NEET Model Examination 02 · Batch 02 is LIVE</b><div class="small text-ink-2">Started 2:00 PM · 131 of 142 attempting · 6 submitted · 2:41:18 remaining</div></div>
  <a href="{{ route('admin.monitoring') }}" class="btn btn-ghost btn-sm"><i class="bi bi-display me-1"></i> Monitor</a>
  <a href="{{ route('admin.live-control') }}" class="btn btn-navy btn-sm"><i class="bi bi-broadcast-pin me-1"></i> Control centre</a>
</div>

<div class="row g-3 mb-4">
  <div class="col-sm-6 col-xl-3"><div class="card-x stat card-hover"><span class="ico ico-navy"><i class="bi bi-people"></i></span><div><div class="lbl">Total registered students</div><div class="val">1,284</div><span class="delta text-success"><i class="bi bi-arrow-up-right"></i> 12.4% this month</span></div></div></div>
  <div class="col-sm-6 col-xl-3"><div class="card-x stat card-hover"><span class="ico ico-green"><i class="bi bi-patch-check"></i></span><div><div class="lbl">Paid students</div><div class="val">1,146</div><span class="delta text-ink-3">89.3% conversion</span></div></div></div>
  <div class="col-sm-6 col-xl-3"><div class="card-x stat card-hover"><span class="ico ico-gold"><i class="bi bi-hourglass-split"></i></span><div><div class="lbl">Pending payments</div><div class="val">138</div><span class="delta text-danger"><i class="bi bi-arrow-up-right"></i> 9 today</span></div></div></div>
  <div class="col-sm-6 col-xl-3"><div class="card-x stat card-hover"><span class="ico ico-teal"><i class="bi bi-currency-rupee"></i></span><div><div class="lbl">Total revenue</div><div class="val">₹17.2L</div><span class="delta text-success"><i class="bi bi-arrow-up-right"></i> ₹2.1L this week</span></div></div></div>
  <div class="col-sm-6 col-xl-3"><div class="card-x stat card-hover"><span class="ico ico-violet"><i class="bi bi-journal-medical"></i></span><div><div class="lbl">Total examinations</div><div class="val">12</div><span class="delta text-ink-3">4 batches this series</span></div></div></div>
  <div class="col-sm-6 col-xl-3"><div class="card-x stat card-hover"><span class="ico ico-rose"><i class="bi bi-broadcast"></i></span><div><div class="lbl">Active examinations</div><div class="val">1</div><span class="delta text-danger">Live now · Batch 02</span></div></div></div>
  <div class="col-sm-6 col-xl-3"><div class="card-x stat card-hover"><span class="ico ico-navy"><i class="bi bi-flag"></i></span><div><div class="lbl">Completed examinations</div><div class="val">9</div><span class="delta text-ink-3">2,946 submissions</span></div></div></div>
  <div class="col-sm-6 col-xl-3"><div class="card-x stat card-hover"><span class="ico ico-green"><i class="bi bi-megaphone"></i></span><div><div class="lbl">Published results</div><div class="val">8</div><span class="delta text-warning">1 awaiting approval</span></div></div></div>
</div>

<div class="row g-4 mb-4">
  <div class="col-xl-8"><div class="card-x h-100"><div class="card-x-head"><h5>Registrations & revenue</h5><div class="d-flex gap-3 small"><span><i class="bi bi-circle-fill text-navy"></i> Registrations</span><span><i class="bi bi-circle-fill text-teal"></i> Revenue (₹K)</span></div></div><div class="card-x-body"><canvas id="c1" height="110"></canvas></div></div></div>
  <div class="col-xl-4"><div class="card-x h-100"><div class="card-x-head"><h5>Payment status</h5></div><div class="card-x-body"><canvas id="c2" height="200"></canvas>
    <div class="d-grid gap-2 mt-3 small">
      <div class="d-flex justify-content-between"><span><i class="bi bi-circle-fill text-success"></i> Captured</span><b>1,146</b></div>
      <div class="d-flex justify-content-between"><span><i class="bi bi-circle-fill text-warning"></i> Pending</span><b>138</b></div>
      <div class="d-flex justify-content-between"><span><i class="bi bi-circle-fill text-danger"></i> Failed</span><b>47</b></div>
      <div class="d-flex justify-content-between"><span><i class="bi bi-circle-fill" style="color:var(--violet)"></i> Refunded</span><b>12</b></div>
    </div></div></div></div>
</div>

<div class="row g-4 mb-4">
  <div class="col-xl-6"><div class="card-x h-100"><div class="card-x-head"><h5>Examination performance</h5><select class="form-select form-select-sm" style="width:auto"><option>Average score by subject</option></select></div><div class="card-x-body"><canvas id="c3" height="160"></canvas></div></div></div>
  <div class="col-xl-6"><div class="card-x h-100"><div class="card-x-head"><h5>Score distribution — Model Exam 03</h5></div><div class="card-x-body"><canvas id="c4" height="160"></canvas></div></div></div>
</div>

<div class="row g-4">
  <div class="col-xl-6">
    <div class="card-x h-100"><div class="card-x-head"><h5>Recent registrations</h5><a href="{{ route('admin.students') }}" class="small fw-600">View all</a></div>
      <div class="table-responsive"><table class="table table-x" id="tReg"><thead><tr><th>Student</th><th>Reg. No.</th><th>Batch</th><th>Payment</th></tr></thead><tbody></tbody></table></div></div>
  </div>
  <div class="col-xl-6">
    <div class="card-x h-100"><div class="card-x-head"><h5>Recent payments</h5><a href="{{ route('admin.payments') }}" class="small fw-600">View all</a></div>
      <div class="table-responsive"><table class="table table-x" id="tPay"><thead><tr><th>Student</th><th>Amount</th><th>Method</th><th>Status</th></tr></thead><tbody></tbody></table></div></div>
  </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.js"></script>
<script>
document.querySelector('#tReg tbody').innerHTML = NEET.students.slice(0,6).map(s => `<tr><td><div class="user-cell">${NEET.avatar(s.name)}<div class="t-strong">${s.name}<small>${s.city}, ${s.state}</small></div></div></td><td>${s.reg}</td><td>${s.batch}</td><td>${NEET.pill(s.pay)}</td></tr>`).join('');
document.querySelector('#tPay tbody').innerHTML = NEET.payments.slice(0,6).map(p => `<tr><td><div class="user-cell">${NEET.avatar(p.name)}<div class="t-strong">${p.name}<small>${p.date}</small></div></div></td><td class="t-strong">${NEET.inr(p.amt)}</td><td>${p.method}</td><td>${NEET.pill(p.status)}</td></tr>`).join('');

Chart.defaults.font.family = 'Inter'; Chart.defaults.color = '#7b869c'; Chart.defaults.plugins.legend.display = false;
const grid = { color: '#eef1f6' };
new Chart(c1, { data: { labels: ['Jul','Aug','Sep','Oct','Nov','Dec'], datasets: [
  { type:'bar', label:'Registrations', data:[84,132,176,248,312,332], backgroundColor:'#123274', borderRadius:6, yAxisID:'y', barThickness:22 },
  { type:'line', label:'Revenue (₹K)', data:[118,190,262,371,466,497], borderColor:'#0fa89a', backgroundColor:'rgba(15,168,154,.12)', fill:true, tension:.4, yAxisID:'y1', pointRadius:4, pointBackgroundColor:'#fff', borderWidth:2.5 } ] },
  options: { scales: { y:{ grid, beginAtZero:true }, y1:{ position:'right', grid:{display:false} }, x:{ grid:{display:false} } } } });
new Chart(c2, { type:'doughnut', data:{ labels:['Captured','Pending','Failed','Refunded'], datasets:[{ data:[1146,138,47,12], backgroundColor:['#16a34a','#f3a712','#e2445c','#7c3aed'], borderWidth:0 }] }, options:{ cutout:'72%' } });
new Chart(c3, { type:'bar', data:{ labels:['Model 01','Model 02','Model 03'], datasets:[
  { label:'Physics', data:[92,98,104], backgroundColor:'#123274', borderRadius:5 },
  { label:'Chemistry', data:[108,112,119], backgroundColor:'#0fa89a', borderRadius:5 },
  { label:'Botany', data:[121,126,131], backgroundColor:'#16a34a', borderRadius:5 },
  { label:'Zoology', data:[117,122,128], backgroundColor:'#7c3aed', borderRadius:5 } ] },
  options:{ plugins:{ legend:{ display:true, position:'bottom', labels:{ boxWidth:10, usePointStyle:true } } }, scales:{ y:{ grid, max:180 }, x:{ grid:{display:false} } } } });
new Chart(c4, { type:'line', data:{ labels:['0–100','100–200','200–300','300–400','400–500','500–600','600–720'], datasets:[{ data:[6,22,58,141,124,82,16], borderColor:'#2456b3', backgroundColor:'rgba(36,86,179,.12)', fill:true, tension:.45, pointRadius:3 }] },
  options:{ scales:{ y:{ grid, title:{ display:true, text:'Students' } }, x:{ grid:{display:false}, title:{ display:true, text:'Marks' } } } } });
</script>
@endpush
