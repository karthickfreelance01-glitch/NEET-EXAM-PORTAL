@extends('layouts.admin')

@section('title', 'Examination Management — TESTIFY Admin')
@section('page_title', 'Examination Management')
@section('crumb', 'Exam Management')

@section('content')
<div class="page-head"><div><h4>Examinations</h4><p>Every examination with its batches, questions, marks and status.</p></div><a href="{{ route('admin.exams.schedule') }}" class="btn btn-navy"><i class="icon-plus me-1"></i> Schedule examination</a></div>
<div class="stat-row mb-4" id="stats"></div>
<div class="card-x">
  <div class="card-x-head"><div class="toolbar"><div class="search-box"><i class="icon-search"></i><input class="form-control form-control-sm" id="q" placeholder="Search examination" aria-label="Search examination"></div>
    <select class="form-select form-select-sm" style="width:auto" id="fs" aria-label="Status"><option value="">All statuses</option><option>Draft</option><option>Upcoming</option><option>Live</option><option>Stopped</option><option>Completed</option><option>Result Published</option></select></div></div>
  <div class="table-responsive"><table class="table table-x" id="tbl"><thead><tr><th>Examination</th><th>Batches</th><th>Schedule</th><th>Questions</th><th>Marking</th><th>Status</th><th class="text-end">Actions</th></tr></thead><tbody></tbody></table></div>
  <div class="card-x-body border-top d-flex justify-content-between align-items-center flex-wrap gap-2 py-3" id="pager"></div>
</div>
@endsection

@push('scripts')
<script>
const U = { edit: '{{ route('admin.exams.schedule') }}', set: '{{ route('admin.exams.questions') }}', live: '{{ route('admin.live-control') }}', res: '{{ route('admin.results') }}' };
const table = NEET.table({ body: '#tbl tbody', foot: '#pager', noun: 'examinations', row: e => `<tr><td><div class="t-strong">${NEET.esc(e.title)}</div><small class="text-ink-3">${e.code}</small></td>
  <td>${e.batches.map(b => `<span class="pill pill-navy me-1">${b}</span>`).join('')}${(e.people || []).length ? `<div class="small text-ink-3 mt-1">+ ${e.people.length} student${e.people.length > 1 ? 's' : ''}</div>` : ''}</td><td>${e.date}<div class="small text-ink-3">${NEET.time12(e.from)} – ${NEET.time12(e.to)}</div></td>
  <td>${e.q >= 180 ? `${e.q}, ${e.marks} marks` : `<span class="text-danger fw-600">${e.q ? e.q + ' of 180' : 'Not selected'}</span>`}</td><td class="text-nowrap"><span class="text-success fw-600">+${e.pos}</span> / <span class="text-danger fw-600">−${e.neg}</span></td><td>${NEET.pill(e.status)}</td>
  <td><div class="d-flex gap-1 justify-content-end">${e.status === 'Result Published' ? `<a href="${U.res}?exam=${e.code}" class="btn btn-light-navy btn-sm">Results</a>` : e.status === 'Draft' ? '' : `<a href="${U.live}?id=${e.code}" class="btn btn-navy btn-sm"><i class="icon-radio-tower"></i> Control</a>`}
    <a class="btn btn-ghost btn-icon btn-sm" href="${U.set}?id=${e.code}" title="Questions"><i class="icon-list-checks"></i></a>
    ${['Draft', 'Upcoming'].includes(e.status) ? `<a class="btn btn-ghost btn-icon btn-sm" href="${U.edit}?id=${e.code}" title="Edit"><i class="icon-pencil"></i></a><button class="btn btn-ghost btn-icon btn-sm text-danger" onclick="del('${e.code}')" title="Delete"><i class="icon-trash-2"></i></button>` : ''}</div></td></tr>` });
function draw() { const c = s => NEET.exams.filter(e => e.status === s).length, t = q.value.toLowerCase();
  document.getElementById('stats').innerHTML = [['All', NEET.exams.length, 'icon-clipboard-plus', 'ico-navy'], ['Upcoming', c('Upcoming'), 'icon-calendar-clock', 'ico-teal'], ['Live', c('Live'), 'icon-radio', 'ico-rose'], ['Completed', c('Completed') + c('Result Published'), 'icon-circle-check', 'ico-green'], ['Draft', c('Draft'), 'icon-square-pen', 'ico-gold']].map(([l, v, i, k]) => `<div class="card-x stat"><span class="ico ${k}"><i class="${i}"></i></span><div><div class="lbl">${l}</div><div class="val">${v}</div></div></div>`).join('');
  table.show(NEET.exams.filter(e => (!fs.value || e.status === fs.value) && (!t || (e.title + e.code).toLowerCase().includes(t)))); }
window.del = c => NEET.confirm({ title: 'Delete this examination?', text: 'Its schedule and question list are removed. The questions stay in the bank.', ok: 'Delete', cls: 'btn-danger', icon: 'icon-trash-2', iconCls: 'ico-rose' }, () => { NEET.removeExam(c); draw(); NEET.toast('Examination deleted', 'err'); });
fs.onchange = q.oninput = draw; const P = new URLSearchParams(location.search); q.value = P.get('q') || ''; fs.value = P.get('st') || ''; draw(); document.addEventListener('neet:state', draw);
</script>
@endpush
