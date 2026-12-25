@extends('layouts.admin')

@section('title', 'Result Calculation — TESTIFY Admin')
@section('page_title', 'Result Calculation')
@section('crumb', 'Result Management')

@section('content')
<div class="page-head"><div><h4>Calculate results</h4><p>Marks come from each student's saved answers. An examination appears here after it ends.</p></div></div>
<div class="card-x mb-4"><div class="card-x-body"><div class="row g-3 align-items-end">
  <div class="col-md-5"><label class="form-label" for="ex">Examination</label><select class="form-select" id="ex"></select></div>
  <div class="col-md-3"><label class="form-label" for="ba">Batch</label><select class="form-select" id="ba"><option>Batch 02 (B02)</option></select></div>
  <div class="col-md-4"><button class="btn btn-navy w-100" id="run"><i class="icon-calculator me-1"></i> Calculate results</button></div>
</div></div></div>
<div class="row g-4 mb-4">
  <div class="col-lg-5"><div class="card-x h-100"><div class="card-x-head"><h5>Marking rule</h5></div><div class="card-x-body"><div class="row g-2 text-center mb-3">
      <div class="col-4"><div class="bg-soft rounded-3 py-3"><b class="d-block fs-4 text-success">+4</b><small>Correct</small></div></div><div class="col-4"><div class="bg-soft rounded-3 py-3"><b class="d-block fs-4 text-danger">−1</b><small>Incorrect</small></div></div><div class="col-4"><div class="bg-soft rounded-3 py-3"><b class="d-block fs-4">0</b><small>Unanswered</small></div></div></div>
    <p class="small text-ink-2 mb-0">Equal totals are ranked by Biology marks, then Chemistry marks, then fewer incorrect answers.</p></div></div></div>
  <div class="col-lg-7"><div class="card-x h-100"><div class="card-x-head"><h5>Status</h5><span id="pill"></span></div><div class="card-x-body"><div class="progress mb-3" style="height:10px"><div class="progress-bar bg-teal" id="bar" style="width:0"></div></div><ul class="timeline mb-0" id="log"></ul></div></div></div>
</div>
<div class="card-x d-none" id="out"><div class="card-x-head"><h5>Calculated marks</h5><a id="go" class="btn btn-navy btn-sm">Continue to review <i class="icon-arrow-right ms-1"></i></a></div>
  <div class="table-responsive"><table class="table table-x" id="tbl"><thead><tr><th>Rank</th><th>Student</th><th class="text-center">Correct</th><th class="text-center">Incorrect</th><th class="text-center">Unanswered</th><th class="text-center">Physics</th><th class="text-center">Chemistry</th><th class="text-center">Biology</th><th class="text-center">Total</th></tr></thead><tbody></tbody></table></div>
  <div class="card-x-body border-top d-flex justify-content-between align-items-center flex-wrap gap-2 py-3" id="pager"></div></div>
@endsection

@push('scripts')
<script>
const $ = id => document.getElementById(id);
const closed = NEET.closed(), live = NEET.exams.filter(e => ['Live', 'Stopped'].includes(e.status)), want = new URLSearchParams(location.search).get('exam');
$('ex').innerHTML = closed.map(e => `<option value="${e.code}">${NEET.esc(e.title)}</option>`).join('') + live.map(e => `<option disabled>${NEET.esc(e.title)} (still running)</option>`).join('');
if (closed.some(e => e.code === want)) $('ex').value = want;
const ex = () => NEET.exam($('ex').value), batches = () => NEET.fill($('ba'), ex().batches.filter(b => b === 'B02').concat(ex().batches.filter(b => b !== 'B02')).map(b => [b, NEET.batchName(b) + (b === 'B02' ? '' : ' (no sample rows)')])), rowsNow = () => !$('ba').value || $('ba').value === 'B02' ? NEET.resultsFor($('ex').value) : [];
const table = NEET.table({ body: '#tbl tbody', foot: '#pager', noun: 'sample students', row: r => `<tr><td><span class="pill ${r.rank <= 3 ? 'pill-gold' : 'pill-gray'}">#${r.rank}</span></td><td><div class="user-cell">${NEET.avatar(r.name)}<div class="t-strong">${r.name}<small>${r.sid}</small></div></div></td><td class="text-center text-success">${r.correct}</td><td class="text-center text-danger">${r.wrong}</td><td class="text-center">${180 - r.correct - r.wrong}</td><td class="text-center">${r.phy}</td><td class="text-center">${r.chem}</td><td class="text-center">${r.bio}</td><td class="text-center t-strong">${r.total}</td></tr>` });
const STEPS = ['Submissions collected', 'Answers compared with the answer key', 'Marks added for each subject', 'Ranks worked out'];
const log = n => { $('log').innerHTML = STEPS.map((s, i) => `<li class="${i < n ? 't-teal' : ''}"><b class="${i < n ? '' : 'text-ink-3'}">${s}</b></li>`).join(''); $('bar').style.width = n / STEPS.length * 100 + '%'; };
function reset() { const st = NEET.stage(ex()), pub = st === 'Published', got = st !== 'Pending';
  $('pill').innerHTML = NEET.pill(st); log(got ? 4 : 0); $('run').disabled = pub; $('run').textContent = pub ? 'Published results are locked' : got ? 'Calculate again' : 'Calculate results';
  $('out').classList.toggle('d-none', !got); $('go').href = '{{ route('admin.results') }}?exam=' + ex().code; got && table.show(rowsNow()); }
$('ex').onchange = () => { batches(); reset(); }; $('ba').onchange = reset;
$('run').onclick = () => { let n = 0; log(0); $('run').disabled = true; $('run').innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Calculating';
  const t = setInterval(() => { log(++n); if (n < STEPS.length) return; clearInterval(t); NEET.setStage(ex().code, 'Calculated'); NEET.log(ex().code, 'icon-calculator', 'text-navy', `Results of ${ex().title} calculated`); reset(); NEET.toast('Results are ready for review.', 'ok', 'Calculation complete'); }, 450); };
batches(); reset();
</script>
@endpush
