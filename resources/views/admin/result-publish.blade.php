@extends('layouts.admin')

@section('title', 'Publish Results — TESTIFY Admin')
@section('page_title', 'Publish Results')
@section('crumb', 'Result Management')

@section('content')
<div class="page-head"><div><h4>Publish results to students</h4><p>Only approved results can be published. Students see nothing before that.</p></div></div>
<div class="stepper" id="steps"></div>
<div class="row g-4 mb-4">
  <div class="col-lg-7"><div class="card-x h-100"><div class="card-x-head"><h5>Select the result</h5><span id="pill"></span></div><div class="card-x-body">
    <div class="row g-3 mb-4"><div class="col-md-7"><label class="form-label" for="ex">Examination</label><select class="form-select" id="ex"></select></div><div class="col-md-5"><label class="form-label" for="ba">Batch</label><select class="form-select" id="ba"><option>Batch 02 (B02)</option></select></div></div>
    <div class="d-grid gap-2 mb-4" id="chk"></div>
    <button class="btn btn-gold btn-lg w-100" id="pub"><i class="icon-megaphone me-2"></i>PUBLISH RESULT</button>
  </div></div></div>
  <div class="col-lg-5"><div class="card-x h-100"><div class="card-x-head"><h5>What students get</h5></div><div class="card-x-body"><ul class="timeline mb-0">
    <li class="t-teal"><b>My Results opens</b><div class="text-ink-3">Marks, ranks and result status</div></li>
    <li class="t-rose"><b>Dashboard notification</b><div class="text-ink-3">A message that the result is ready</div></li>
    <li class="t-gold"><b>Result email</b><div class="text-ink-3">Sent to the registered address</div></li>
    <li><b>Scorecard PDF</b><div class="text-ink-3">View, download and print</div></li></ul></div></div></div>
</div>
<div class="card-x"><div class="card-x-head"><h5>Results to publish</h5><a href="{{ route('admin.results') }}" id="rev" class="small fw-600">Open review</a></div>
  <div class="table-responsive"><table class="table table-x" id="tbl"><thead><tr><th>Rank</th><th>Student</th><th class="text-center">Physics</th><th class="text-center">Chemistry</th><th class="text-center">Biology</th><th class="text-center">Total</th><th class="text-center">%</th><th class="text-end">Scorecard</th></tr></thead><tbody></tbody></table></div>
  <div class="card-x-body border-top d-flex justify-content-between align-items-center flex-wrap gap-2 py-3" id="pager"></div></div>

<div class="modal fade" id="mPub" tabindex="-1"><div class="modal-dialog modal-dialog-centered"><div class="modal-content"><div class="modal-body p-4 text-center">
  <div class="overlay-ico ico-gold mx-auto mb-3"><i class="icon-megaphone"></i></div><h5 id="pubT"></h5><p class="text-ink-2">Marks are locked after publication. <span id="pubN"></span> students can see their marks and scorecard now.</p>
  <div class="form-check text-start bg-soft rounded-3 p-3 ps-5 mb-4"><input class="form-check-input" type="checkbox" id="sure"><label class="form-check-label small" for="sure">I have reviewed these results and want to publish them.</label></div>
  <div class="d-flex gap-2 justify-content-center"><button class="btn btn-ghost" data-bs-dismiss="modal">Cancel</button><button class="btn btn-gold" id="yes" disabled>Publish now</button></div></div></div></div></div>
@endsection

@push('scripts')
<script>
const $ = id => document.getElementById(id);
const closed = NEET.closed(), live = NEET.exams.filter(e => ['Live', 'Stopped'].includes(e.status)), want = new URLSearchParams(location.search).get('exam');
$('ex').innerHTML = closed.map(e => `<option value="${e.code}">${NEET.esc(e.title)}</option>`).join('') + live.map(e => `<option disabled>${NEET.esc(e.title)} (still running)</option>`).join('');
if (closed.some(e => e.code === want)) $('ex').value = want;
const ex = () => NEET.exam($('ex').value), batches = () => NEET.fill($('ba'), ex().batches.filter(b => b === 'B02').concat(ex().batches.filter(b => b !== 'B02')).map(b => [b, NEET.batchName(b) + (b === 'B02' ? '' : ' (no sample rows)')])), rowsNow = () => !$('ba').value || $('ba').value === 'B02' ? NEET.resultsFor($('ex').value) : [];
const table = NEET.table({ body: '#tbl tbody', foot: '#pager', noun: 'sample students', row: r => `<tr><td><span class="pill ${r.rank <= 3 ? 'pill-gold' : 'pill-gray'}">#${r.rank}</span></td><td><div class="user-cell">${NEET.avatar(r.name)}<div class="t-strong">${r.name}<small>${r.sid}</small></div></div></td><td class="text-center">${r.phy}</td><td class="text-center">${r.chem}</td><td class="text-center">${r.bio}</td><td class="text-center t-strong">${r.total}</td><td class="text-center">${(r.total / 7.2).toFixed(2)}</td><td class="text-end"><a href="{{ route('scorecard') }}?from=admin&s=${r.reg}&exam=${$('ex').value}" class="btn btn-ghost btn-icon btn-sm" title="Preview scorecard"><i class="icon-file-badge"></i></a></td></tr>` });
function draw() { const st = NEET.stage(ex()), pub = st === 'Published', ok = pub || st === 'Approved', calc = st !== 'Pending';
  $('pill').innerHTML = NEET.pill({ Pending: 'Not calculated', Calculated: 'Awaiting review' }[st] || st);
  const n = pub ? 5 : ok ? 4 : calc ? 2 : 1;
  $('steps').innerHTML = ['Select examination', 'Calculate', 'Review marks', 'Approve', 'Publish'].map((s, i) => `${i ? '<div class="bar"></div>' : ''}<div class="s ${i < n ? 'done' : i === n ? 'active' : ''}"><b>${i < n ? '<i class="icon-check"></i>' : i + 1}</b> ${s}</div>`).join('');
  $('chk').innerHTML = [['The examination has ended', true], ['Marks are calculated', calc, '{{ route('admin.results.calculate') }}', 'Calculate now'], ['Results are reviewed and approved', ok, calc && '{{ route('admin.results') }}', 'Review now']].map(([t, y, u, l]) => `<div class="d-flex justify-content-between align-items-center bg-soft rounded-3 px-3 py-2"><span><i class="${y ? 'icon-circle-check text-success' : 'icon-circle text-ink-3'} me-2"></i>${t}</span>${y || !u ? '' : `<a class="btn btn-navy btn-sm" href="${u}?exam=${ex().code}">${l}</a>`}</div>`).join('');
  $('pub').disabled = !ok || pub; $('pub').innerHTML = pub ? '<i class="icon-check-check me-2"></i>PUBLISHED' : '<i class="icon-megaphone me-2"></i>PUBLISH RESULT'; $('rev').href = '{{ route('admin.results') }}?exam=' + ex().code; table.show(calc ? rowsNow() : []); }
$('ex').onchange = () => { batches(); draw(); }; $('ba').onchange = draw;
$('pub').onclick = () => { $('pubT').textContent = `Publish ${ex().title}?`; $('pubN').textContent = NEET.sizes(ex()).all; $('sure').checked = false; $('yes').disabled = true; bootstrap.Modal.getOrCreateInstance($('mPub')).show(); };
$('sure').onchange = e => $('yes').disabled = !e.target.checked;
$('yes').onclick = () => { bootstrap.Modal.getInstance($('mPub')).hide(); NEET.publish(ex().code); draw(); NEET.toast('Students can now see their marks and download the scorecard.', 'ok', 'Result published'); };
batches(); draw();
</script>
@endpush
