@extends('layouts.admin')

@section('title', 'Scorecard Management — TESTIFY Admin')
@section('page_title', 'Scorecard Management')
@section('crumb', 'Result Management')

@section('content')
<div class="page-head"><div><h4>Scorecards</h4><p>One scorecard for each student of a published result.</p></div>
  <div class="d-flex gap-2 flex-wrap"><button class="btn btn-ghost" id="csv"><i class="icon-file-spreadsheet me-1"></i> Export list</button><button class="btn btn-navy" data-bs-toggle="modal" data-bs-target="#mTpl"><i class="icon-palette me-1"></i> Scorecard settings</button></div></div>
<div class="row g-4">
  <div class="col-xl-9"><div class="card-x">
    <div class="card-x-head"><div class="toolbar"><select class="form-select form-select-sm" style="width:auto" id="ex" aria-label="Examination"></select><div class="search-box"><i class="icon-search"></i><input class="form-control form-control-sm" id="q" placeholder="Search name or number" aria-label="Search scorecards"></div></div></div>
    <div class="table-responsive"><table class="table table-x" id="tbl"><thead><tr><th>Student</th><th>Scorecard No.</th><th>Total</th><th>Rank</th><th>Issued</th><th class="text-end">Actions</th></tr></thead><tbody></tbody></table></div>
    <div class="card-x-body border-top d-flex justify-content-between align-items-center flex-wrap gap-2 py-3" id="pager"></div>
  </div></div>
  <div class="col-xl-3"><div class="card-x"><div class="card-x-head"><h6>Preview</h6><a id="full" class="small fw-600">Full size</a></div><div class="card-x-body"><div class="sc-mini"><iframe id="mini" title="Scorecard preview" tabindex="-1"></iframe></div></div></div></div>
</div>
<div class="modal fade" id="mTpl" tabindex="-1"><div class="modal-dialog modal-dialog-centered"><form class="modal-content" id="fTpl" data-keep="scorecard" data-demo="Scorecard settings saved">
  <div class="modal-header"><h5 class="modal-title">Scorecard settings</h5><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button></div>
  <div class="modal-body"><div class="mb-3"><label class="form-label" for="t0">Name of the signatory</label><input class="form-control" id="t0" value="S. Ramya" required></div>
  <div class="mb-3"><label class="form-label" for="t1">Designation</label><input class="form-control" id="t1" value="Controller of Examinations" required></div>
  <div class="form-check form-switch mb-2"><input class="form-check-input" type="checkbox" checked id="t2"><label class="form-check-label" for="t2">Show percentile</label></div>
  <div class="form-check form-switch"><input class="form-check-input" type="checkbox" checked id="t3"><label class="form-check-label" for="t3">Show category rank</label></div></div>
  <div class="modal-footer"><button type="button" class="btn btn-ghost" data-bs-dismiss="modal">Cancel</button><button class="btn btn-navy">Save</button></div>
</form></div></div>
@endsection

@push('scripts')
<script>
const $ = id => document.getElementById(id), url = r => `{{ route('scorecard') }}?from=admin&s=${r.reg}&exam=${$('ex').value}`, open_ = NEET.closed().filter(e => e.status === 'Result Published');
NEET.fill($('ex'), open_.map(e => [e.code, NEET.esc(e.title)]));
const table = NEET.table({ body: '#tbl tbody', foot: '#pager', noun: 'sample scorecards', row: r => `<tr><td><div class="user-cell">${NEET.avatar(r.name)}<div class="t-strong">${r.name}<small>${r.sid}</small></div></div></td><td class="text-nowrap">${NEET.cardNo(r, $('ex').value)}</td><td class="t-strong text-nowrap">${r.total} / 720</td><td>${r.rank}</td><td class="text-nowrap">${NEET.card($('ex').value, r.reg)?.out.toLocaleDateString('en-GB', { day: '2-digit', month: 'short', year: 'numeric' }) || '—'}</td><td><div class="d-flex gap-1 justify-content-end"><a href="${url(r)}" class="btn btn-ghost btn-icon btn-sm" title="View"><i class="icon-eye"></i></a><a href="${url(r)}&print=1" class="btn btn-ghost btn-icon btn-sm" title="Print or save as PDF"><i class="icon-printer"></i></a><button class="btn btn-ghost btn-icon btn-sm" data-mail="${r.reg}" title="Email to the student"><i class="icon-mail"></i></button></div></td></tr>`,
  after: () => document.querySelectorAll('[data-mail]').forEach(b => b.onclick = () => { const s = NEET.students.find(x => x.reg === b.dataset.mail); NEET.mail(s.email, 'Scorecard'); NEET.toast(`Added to the email queue for ${s.email}`); }) });
const list = () => NEET.resultsFor($('ex').value).filter(r => (r.name + r.sid + NEET.cardNo(r, $('ex').value)).toLowerCase().includes($('q').value.trim().toLowerCase()));
const draw = () => table.show(list()), mini = () => { const r = NEET.resultsFor($('ex').value).find(x => x.reg === 'NMX26-00142'); $('full').href = url(r); $('mini').src = url(r); };
$('ex').onchange = () => { draw(); mini(); }; $('q').oninput = draw; draw(); mini(); $('fTpl').addEventListener('submit', () => setTimeout(mini, 100));
$('csv').onclick = () => NEET.csv(`scorecards-${$('ex').value}.csv`, [['Scorecard No.', 'Student name', 'Student ID', 'Roll number', 'Total', 'Rank'], ...list().map(r => [NEET.cardNo(r, $('ex').value), r.name, r.sid, NEET.roll(r, $('ex').value), r.total, r.rank])]);
</script>
@endpush
