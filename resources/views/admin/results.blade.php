@extends('layouts.admin')

@section('title', 'Result Management — Macnus NEET Admin')
@section('page_title', 'Result Management')
@section('crumb', 'Results')

@section('content')
<div class="page-head"><div><h4>Result review & publication</h4><p>Results are calculated automatically when an examination ends. Review and approve them before you publish.</p></div></div>
<div class="card-x mb-4"><div class="card-x-body">
  <div class="stepper mb-4">
    <div class="s done"><b><i class="bi bi-check"></i></b> Select exam</div><div class="bar"></div>
    <div class="s done"><b><i class="bi bi-check"></i></b> Select batch</div><div class="bar"></div>
    <div class="s active"><b>3</b> Preview & review</div><div class="bar"></div>
    <div class="s"><b>4</b> Confirm</div><div class="bar"></div>
    <div class="s"><b>5</b> Publish</div>
  </div>
  <div class="row g-3 align-items-end">
    <div class="col-md-4"><label class="form-label">Examination</label><select class="form-select"><option>NEET Model Examination 02</option><option>NEET Model Examination 03 (published)</option></select></div>
    <div class="col-md-3"><label class="form-label">Batch</label><select class="form-select"><option>Batch 02 (B02)</option></select></div>
    <div class="col-md-5 d-flex gap-2 justify-content-md-end"><button class="btn btn-ghost" data-toast="Results recalculated: 142 records, 0 discrepancies"><i class="bi bi-arrow-repeat me-1"></i> Recalculate</button><button class="btn btn-ghost" data-toast="Result sheet exported" data-toast-type="info"><i class="bi bi-file-earmark-excel me-1"></i> Export</button></div>
  </div>
</div></div>

<div class="row g-3 mb-4">
  <div class="col-6 col-lg-3"><div class="card-x stat"><span class="ico ico-navy"><i class="bi bi-people"></i></span><div><div class="lbl">Evaluated</div><div class="val">142</div></div></div></div>
  <div class="col-6 col-lg-3"><div class="card-x stat"><span class="ico ico-green"><i class="bi bi-graph-up"></i></span><div><div class="lbl">Highest</div><div class="val">634</div></div></div></div>
  <div class="col-6 col-lg-3"><div class="card-x stat"><span class="ico ico-teal"><i class="bi bi-bar-chart"></i></span><div><div class="lbl">Average</div><div class="val">412.6</div></div></div></div>
  <div class="col-6 col-lg-3"><div class="card-x stat"><span class="ico ico-gold"><i class="bi bi-check2-square"></i></span><div><div class="lbl">Qualified (≥ 50th pct.)</div><div class="val">71</div></div></div></div>
</div>

<div class="card-x">
  <div class="card-x-head"><h5>Calculated results — preview</h5><div class="d-flex gap-2 align-items-center"><span class="pill pill-gold pill-dot" id="resStatus">Awaiting approval</span><button class="btn btn-teal btn-sm" id="btnApprove"><i class="bi bi-check2-circle me-1"></i> Confirm results</button><button class="btn btn-sm text-white" style="background:var(--violet)" id="btnPublish" disabled><i class="bi bi-megaphone me-1"></i> PUBLISH RESULT</button></div></div>
  <div class="table-responsive"><table class="table table-x" id="tbl"><thead><tr><th>Rank</th><th>Student</th><th>Category</th><th class="text-center">Physics</th><th class="text-center">Chemistry</th><th class="text-center">Biology</th><th class="text-center">Correct</th><th class="text-center">Wrong</th><th class="text-center">Total</th><th class="text-center">%</th><th></th></tr></thead><tbody></tbody></table></div>
  <div class="card-x-body border-top d-flex justify-content-between align-items-center flex-wrap gap-2 py-3">
  <small class="text-ink-3">Showing 1–8 of 142 students</small>
  <ul class="pagination pagination-sm mb-0"><li class="page-item disabled"><a class="page-link" href="#">‹</a></li><li class="page-item active"><a class="page-link" href="#">1</a></li><li class="page-item"><a class="page-link" href="#">2</a></li><li class="page-item"><a class="page-link" href="#">3</a></li><li class="page-item"><a class="page-link" href="#">›</a></li></ul>
</div>
</div>
@endsection

@push('scripts')
<script>
document.querySelector('#tbl tbody').innerHTML = NEET.results.map(r => `<tr><td><span class="pill ${r.rank<=3?'pill-gold':'pill-gray'}">${r.rank<=3?'<i class="bi bi-trophy-fill"></i> ':''}#${r.rank}</span></td><td><div class="user-cell">${NEET.avatar(r.name)}<div class="t-strong">${r.name}<small>${r.reg}</small></div></div></td><td>${r.cat}</td><td class="text-center">${r.phy}</td><td class="text-center">${r.chem}</td><td class="text-center">${r.bio}</td><td class="text-center text-success">${r.correct}</td><td class="text-center text-danger">${r.wrong}</td><td class="text-center t-strong">${r.total}</td><td class="text-center">${(r.total/7.2).toFixed(1)}</td><td class="text-end"><a href="{{ route('scorecard') }}" class="btn btn-ghost btn-icon btn-sm" title="Scorecard"><i class="bi bi-file-earmark-medical"></i></a></td></tr>`).join('');
btnApprove.onclick = () => NEET.confirm({title:'Confirm results?', text:'You have reviewed the scores for 142 students in Batch 02. Confirming locks the marks for publication.', ok:'Confirm results', cls:'btn-teal', icon:'bi-check2-circle', iconCls:'ico-green'}, () => { resStatus.className='pill pill-teal pill-dot'; resStatus.textContent='Approved'; btnApprove.disabled = true; btnPublish.disabled = false; NEET.toast('Results approved. You can now publish them.'); });
btnPublish.onclick = () => NEET.confirm({title:'Publish result?', text:'Results go to <b>142 students</b> in Batch 02: dashboard alerts, result emails, and scorecards ready to download.', ok:'Publish now', cls:'btn-navy', icon:'bi-megaphone', iconCls:'ico-violet'}, () => { resStatus.className='pill pill-violet pill-dot'; resStatus.textContent='Published'; btnPublish.disabled = true; NEET.toast('Result published. 142 notifications and emails queued.', 'ok', 'Published'); });
</script>
@endpush
