@extends('layouts.admin')

@section('title', 'Exam Monitoring — Macnus NEET Admin')
@section('page_title', 'Exam Monitoring')
@section('crumb', 'Examinations')

@section('content')
<div class="page-head"><div><h4 class="d-flex align-items-center gap-2"><span class="status-orb orb-live"></span> Live monitor: Model Exam 02 · Batch 02</h4><p>Updates every few seconds over WebSocket. <span id="upd" class="fw-600"></span></p></div>
  <div class="d-flex gap-2"><a href="{{ route('admin.live-control') }}" class="btn btn-navy"><i class="bi bi-broadcast-pin me-1"></i> Control centre</a></div></div>
<div class="row g-3 mb-4">
  <div class="col-6 col-lg"><div class="card-x stat"><span class="ico ico-navy"><i class="bi bi-people"></i></span><div><div class="lbl">Assigned</div><div class="val">142</div></div></div></div>
  <div class="col-6 col-lg"><div class="card-x stat"><span class="ico ico-teal"><i class="bi bi-box-arrow-in-right"></i></span><div><div class="lbl">Started</div><div class="val">137</div></div></div></div>
  <div class="col-6 col-lg"><div class="card-x stat"><span class="ico ico-gold"><i class="bi bi-pencil-square"></i></span><div><div class="lbl">Attempting</div><div class="val">131</div></div></div></div>
  <div class="col-6 col-lg"><div class="card-x stat"><span class="ico ico-green"><i class="bi bi-send-check"></i></span><div><div class="lbl">Submitted</div><div class="val">6</div></div></div></div>
  <div class="col-6 col-lg"><div class="card-x stat"><span class="ico ico-rose"><i class="bi bi-wifi-off"></i></span><div><div class="lbl">Disconnected</div><div class="val">2</div></div></div></div>
</div>
<div class="card-x">
  <div class="card-x-head"><div class="toolbar flex-grow-1"><div class="search-box" style="min-width:240px"><i class="bi bi-search"></i><input class="form-control form-control-sm" id="q" placeholder="Search student…"></div>
    <select class="form-select form-select-sm" style="width:auto" id="fs"><option value="">All states</option><option>Attempting</option><option>Submitted</option><option>Disconnected</option><option>Not Started</option></select></div></div>
  <div class="table-responsive"><table class="table table-x" id="tbl"><thead><tr><th>Student</th><th>State</th><th>Started at</th><th>Answered</th><th>Review</th><th>Unanswered</th><th style="width:18%">Progress</th><th>Last activity</th><th>Warnings</th></tr></thead><tbody></tbody></table></div>
</div>
@endsection

@push('scripts')
<script>
const states = ['Attempting','Attempting','Submitted','Disconnected','Attempting','Attempting','Not Started','Attempting','Attempting','Submitted','Attempting','Attempting'];
const rows = NEET.students.map((s,i) => ({ s, st: states[i], ans: states[i]==='Not Started'?0:states[i]==='Submitted'?160+i:20+i*4%60, rev: i%5, warn: i===10?1:0 }));
function draw(){ const f = fs.value;
  document.querySelector('#tbl tbody').innerHTML = rows.filter(r => !f || r.st===f).map(r => `<tr><td><div class="user-cell">${NEET.avatar(r.s.name)}<div class="t-strong">${r.s.name}<small>${r.s.reg}</small></div></div></td><td>${NEET.pill(r.st)}</td><td>${r.st==='Not Started'?'—':'2:0'+(r.ans%9)+' PM'}</td><td class="t-strong text-success">${r.ans}</td><td style="color:var(--violet)">${r.rev}</td><td class="text-danger">${180-r.ans}</td><td><div class="progress" style="height:7px"><div class="progress-bar ${r.st==='Submitted'?'bg-success':'bg-navy-grad'}" style="width:${(r.ans/180*100).toFixed(0)}%"></div></div><small class="text-ink-3">${(r.ans/180*100).toFixed(0)}%</small></td><td class="small">${r.st==='Disconnected'?'<span class="text-danger">1 min ago</span>':r.st==='Not Started'?'—':'Just now'}</td><td>${r.warn?'<span class="pill pill-gold"><i class="bi bi-exclamation-triangle"></i> Tab switch</span>':'<span class="text-ink-3">—</span>'}</td></tr>`).join(''); }
fs.onchange = draw; draw(); NEET.bindFilter('#q','#tbl');
setInterval(() => { rows.forEach(r => { if (r.st==='Attempting' && Math.random()<.5) r.ans = Math.min(180, r.ans+1); }); draw(); upd.textContent = 'Last update ' + new Date().toLocaleTimeString('en-IN'); }, 3000);
</script>
@endpush
