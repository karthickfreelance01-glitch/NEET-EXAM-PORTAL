@extends('layouts.admin')

@section('title', 'Review Results — TESTIFY Admin')
@section('page_title', 'Review Results')
@section('crumb', 'Result Management')

@section('content')
<div class="page-head"><div><h4>Student submissions and marks</h4><p>Open a student to check every answer. Then approve the results.</p></div><button class="btn btn-ghost" id="csv"><i class="icon-file-spreadsheet me-1"></i> Export</button></div>
<div class="card-x mb-4"><div class="card-x-body"><div class="row g-3 align-items-end">
  <div class="col-md-5"><label class="form-label" for="ex">Examination</label><select class="form-select" id="ex"></select></div>
  <div class="col-md-3"><label class="form-label" for="ba">Batch</label><select class="form-select" id="ba"><option>Batch 02 (B02)</option></select></div>
  <div class="col-md-4 d-flex gap-2 align-items-center justify-content-md-end"><span id="pill"></span><button class="btn btn-teal" id="ok"><i class="icon-circle-check me-1"></i> Approve results</button></div>
</div></div></div>
<div class="stat-row mb-4" id="stats"></div>
<div class="card-x">
  <div class="card-x-head"><div class="toolbar"><div class="search-box" style="min-width:240px"><i class="icon-search"></i><input class="form-control form-control-sm" id="q" placeholder="Search name, student ID or roll no." aria-label="Search students"></div>
    <select class="form-select form-select-sm" style="width:auto" id="fs" aria-label="Submission status"><option value="">All submissions</option><option>Submitted</option><option>Auto-submitted</option></select></div></div>
  <div class="table-responsive"><table class="table table-x tight" id="tbl"><thead><tr><th>Student name</th><th>Student ID</th><th>Roll number</th><th>Examination</th><th class="text-center">Physics</th><th class="text-center">Chemistry</th><th class="text-center">Biology</th><th class="text-center">Total</th><th>Submission</th><th class="text-end">Action</th></tr></thead><tbody></tbody></table></div>
  <div class="card-x-body border-top d-flex justify-content-between align-items-center flex-wrap gap-2 py-3" id="pager"></div>
</div>
@endsection

@push('scripts')
<script>
const $ = id => document.getElementById(id), viewUrl = '{{ route('admin.results.answers') }}';
const closed = NEET.closed(), live = NEET.exams.filter(e => ['Live', 'Stopped'].includes(e.status)), want = new URLSearchParams(location.search).get('exam');
$('ex').innerHTML = closed.map(e => `<option value="${e.code}">${NEET.esc(e.title)}</option>`).join('') + live.map(e => `<option disabled>${NEET.esc(e.title)} (still running)</option>`).join('');
if (closed.some(e => e.code === want)) $('ex').value = want;
const ex = () => NEET.exam($('ex').value), batches = () => NEET.fill($('ba'), ex().batches.filter(b => b === 'B02').concat(ex().batches.filter(b => b !== 'B02')).map(b => [b, NEET.batchName(b) + (b === 'B02' ? '' : ' (no sample rows)')])), rowsNow = () => !$('ba').value || $('ba').value === 'B02' ? NEET.resultsFor($('ex').value) : [];
const st = r => r.auto ? 'Auto-submitted' : 'Submitted';
const table = NEET.table({ body: '#tbl tbody', foot: '#pager', noun: 'sample submissions', row: r => `<tr><td><div class="user-cell">${NEET.avatar(r.name)}<span class="t-strong">${r.name}</span></div></td><td class="text-nowrap">${r.sid}</td><td>${NEET.roll(r, $('ex').value)}</td><td class="text-nowrap" title="${NEET.esc(ex().title)}">${ex().code}</td><td class="text-center">${r.phy}</td><td class="text-center">${r.chem}</td><td class="text-center">${r.bio}</td><td class="text-center t-strong text-nowrap">${r.total} / 720</td><td>${NEET.pill(st(r))}</td><td class="text-end"><a class="btn btn-light-navy btn-sm" href="${viewUrl}?s=${r.reg}&exam=${$('ex').value}">View</a></td></tr>` });
function draw() { const t = q.value.toLowerCase(); table.show(rowsNow().filter(r => (!fs.value || st(r) === fs.value) && (!t || (r.name + r.sid + NEET.roll(r, $('ex').value)).toLowerCase().includes(t)))); }
function state() { const st = NEET.stage(ex()), T = rowsNow().map(r => r.total), size = NEET.sizes(ex());
  $('pill').innerHTML = NEET.pill({ Pending: 'Not calculated', Calculated: 'Awaiting review' }[st] || st);
  $('ok').disabled = st === 'Published'; $('ok').className = 'btn ' + (st === 'Calculated' ? 'btn-gold' : 'btn-navy'); $('ok').innerHTML = { Pending: 'Calculate first', Calculated: '<i class="icon-circle-check me-1"></i> Approve results', Approved: 'Go to publish <i class="icon-arrow-right ms-1"></i>', Published: '<i class="icon-lock me-1"></i> Marks are locked' }[st];
  $('stats').innerHTML = T.length ? [['Papers submitted', size.all, 'icon-send', 'ico-navy'], ['Highest', Math.max(...T), 'icon-trending-up', 'ico-green'], ['Average', (T.reduce((a, b) => a + b) / T.length).toFixed(1), 'icon-chart-column', 'ico-blue'], ['Lowest', Math.min(...T), 'icon-trending-down', 'ico-gold']].map(([l, v, i, k]) => `<div class="card-x stat"><span class="ico ${k}"><i class="${i}"></i></span><div><div class="lbl">${l}</div><div class="val">${v}</div></div></div>`).join('') : ''; }
$('ok').onclick = () => { const st = NEET.stage(ex()); if (st === 'Pending') return location.href = '{{ route('admin.results.calculate') }}?exam=' + ex().code; if (st === 'Approved') return location.href = '{{ route('admin.results.publish') }}?exam=' + ex().code;
  NEET.confirm({ title: 'Approve these results?', text: `You have checked the marks of <b>${NEET.esc(ex().title)}</b>. Students cannot see them until you publish.`, ok: 'Approve', cls: 'btn-gold', icon: 'icon-circle-check', iconCls: 'ico-green' }, () => { NEET.setStage(ex().code, 'Approved'); NEET.log(ex().code, 'icon-circle-check', 'text-success', `Dr. S. Ramya approved the results of ${ex().title}`); state(); NEET.toast('You can publish them now.', 'ok', 'Results approved'); }); };
$('ex').onchange = () => { batches(); state(); draw(); }; $('ba').onchange = () => { state(); draw(); }; fs.onchange = q.oninput = draw;
$('csv').onclick = () => NEET.csv(`results-${$('ex').value}.csv`, [['Student name', 'Student ID', 'Roll number', 'Examination', 'Physics', 'Chemistry', 'Biology', 'Total', 'Submission'], ...rowsNow().map(r => [r.name, r.sid, NEET.roll(r, $('ex').value), ex().title, r.phy, r.chem, r.bio, r.total, st(r)])]);
batches(); state(); draw();
</script>
@endpush
