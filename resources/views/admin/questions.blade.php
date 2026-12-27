@extends('layouts.admin')

@section('title', 'Question Bank — TESTIFY Admin')
@section('page_title', 'Question Bank')
@section('crumb', 'Question Bank')

@section('content')
<div class="page-head"><div><h4>Question bank</h4><p>One central bank. Pick questions from here for any examination.</p></div>
  <div class="d-flex gap-2"><a href="{{ route('admin.questions.import') }}" class="btn btn-ghost"><i class="icon-upload me-1"></i> Import Excel / CSV</a><a href="{{ route('admin.questions.create') }}" class="btn btn-navy"><i class="icon-plus me-1"></i> Add question</a></div></div>

<div class="stat-row mb-4" id="stats"></div>

<div class="card-x">
  <div class="card-x-head"><div class="toolbar flex-grow-1">
    <div class="search-box" style="min-width:250px"><i class="icon-search"></i><input class="form-control form-control-sm" id="q" placeholder="Search question, ID or topic" aria-label="Search questions"></div>
    <select class="form-select form-select-sm" style="width:auto" id="fSub" aria-label="Subject"><option value="">All subjects</option><option>Physics</option><option>Chemistry</option><option>Biology</option><option value="Botany">— Botany</option><option value="Zoology">— Zoology</option></select>
    <select class="form-select form-select-sm" style="width:auto" id="fTop" aria-label="Topic"></select>
    <select class="form-select form-select-sm" style="width:auto" id="fDiff" aria-label="Difficulty"><option value="">All difficulty</option><option>Easy</option><option>Medium</option><option>Hard</option></select>
    <select class="form-select form-select-sm" style="width:auto" id="fSt" aria-label="Status"><option value="">All statuses</option><option>Active</option><option>Inactive</option></select>
    <button class="btn btn-ghost btn-sm" id="reset"><i class="icon-x me-1"></i> Clear</button>
  </div></div>
  <div class="table-responsive"><table class="table table-x" id="tbl"><thead><tr><th>ID</th><th style="width:38%">Question</th><th>Subject</th><th>Topic</th><th>Difficulty</th><th>Answer</th><th>Marks</th><th>Status</th><th class="text-end">Actions</th></tr></thead><tbody></tbody></table></div>
  <div class="card-x-body border-top d-flex justify-content-between align-items-center flex-wrap gap-2 py-3" id="pager"></div>
</div>

<div class="modal fade" id="mPrev" tabindex="-1"><div class="modal-dialog modal-lg modal-dialog-centered"><div class="modal-content">
  <div class="modal-header"><h5 class="modal-title">Question details</h5><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button></div>
  <div class="modal-body" id="prevBody"></div>
  <div class="modal-footer"><button class="btn btn-ghost" data-bs-dismiss="modal">Close</button><a class="btn btn-navy" id="prevEdit"><i class="icon-pencil me-1"></i> Edit question</a></div>
</div></div></div>
@endsection

@push('scripts')
<script src="{{ asset('assets/js/bank.js') }}?v={{ config('neet.version') }}"></script>
<script>
const editUrl = '{{ route('admin.questions.create') }}';
let bank = NEET.questions;
const find = id => bank.find(q => q.id === id);

function stats() {
  const c = f => bank.filter(f).length;
  document.getElementById('stats').innerHTML = [
    ['Total', bank.length, 'icon-layers', 'ico-navy'], ['Physics', c(q => q.sub === 'Physics'), 'icon-zap', 'ico-navy'],
    ['Chemistry', c(q => q.sub === 'Chemistry'), 'icon-flask-conical', 'ico-teal'], ['Botany', c(q => q.sub === 'Botany'), 'icon-leaf', 'ico-green'],
    ['Zoology', c(q => q.sub === 'Zoology'), 'icon-microscope', 'ico-violet'], ['Active', c(q => q.status === 'Active'), 'icon-circle-check', 'ico-green'], ['Inactive', c(q => q.status === 'Inactive'), 'icon-circle-pause', 'ico-gold']
  ].map(([l, v, i, t]) => `<div class="card-x stat"><span class="ico ${t}"><i class="${i}"></i></span><div><div class="lbl">${l}</div><div class="val">${v}</div></div></div>`).join('');
}

const table = NEET.table({ body: '#tbl tbody', foot: '#pager', noun: 'questions', row: q => `<tr>
  <td class="t-strong text-nowrap">${q.id}</td><td>${NEET.esc(q.text)}${q.img ? ' <span class="text-ink-3 small text-nowrap"><i class="icon-image"></i> Image</span>' : ''}</td><td>${NEET.pill(q.sub)}</td><td>${q.topic}</td><td>${NEET.pill(q.diff)}</td>
  <td><span class="pill pill-green" title="${NEET.esc(q.opts[q.ans])}">${'ABCD'[q.ans]}</span></td>
  <td class="text-nowrap"><span class="text-success fw-600">+${q.pos}</span> / <span class="text-danger fw-600">−${q.neg}</span></td><td>${NEET.pill(q.status)}</td>
  <td><div class="d-flex gap-1 justify-content-end">
    <button class="btn btn-ghost btn-icon btn-sm" onclick="view('${q.id}')" title="View question and answer"><i class="icon-eye"></i></button>
    <a class="btn btn-ghost btn-icon btn-sm" href="${editUrl}?id=${q.id}" title="Edit"><i class="icon-pencil"></i></a>
    <button class="btn btn-ghost btn-icon btn-sm" onclick="toggle('${q.id}')" title="${q.status === 'Active' ? 'Deactivate' : 'Activate'}"><i class="${q.status === 'Active' ? 'icon-pause' : 'icon-play'}"></i></button>
    <button class="btn btn-ghost btn-icon btn-sm text-danger" onclick="del('${q.id}')" title="Delete"><i class="icon-trash-2"></i></button></div></td></tr>` });

function apply(keep) {
  const t = q.value.trim().toLowerCase(), s = fSub.value;
  table.show(bank.filter(x => (!s || x.sub === s || (s === 'Biology' && ['Botany', 'Zoology'].includes(x.sub))) && (!fTop.value || x.topic === fTop.value) && (!fDiff.value || x.diff === fDiff.value)
    && (!fSt.value || x.status === fSt.value) && (!t || (x.id + ' ' + x.text + ' ' + x.topic).toLowerCase().includes(t))), keep === true);
}
const topics = () => NEET.fill(fTop, NEET.topics(fSub.value), 'All topics');
fSub.onchange = () => { topics(); apply(); };
fTop.onchange = fDiff.onchange = fSt.onchange = () => apply(); q.oninput = () => apply();
reset.onclick = () => { q.value = fSub.value = fDiff.value = fSt.value = ''; topics(); apply(); };

window.view = id => { const x = find(id), used = NEET.usedIn(x);
  prevBody.innerHTML = `<div class="d-flex gap-2 mb-3 flex-wrap">${NEET.pill(x.sub)} ${NEET.pill(x.diff)} <span class="pill pill-gray">${x.topic}</span> <span class="pill pill-gray">${x.id}</span> ${NEET.pill(x.status)}</div>
    <p class="fs-6 mb-3">${NEET.esc(x.text)}</p>${x.img ? `<div class="q-img">${x.img}</div>` : ''}${x.opts.map((o, k) => `<div class="q-opt ${k === x.ans ? 'correct' : ''}"><b>${'ABCD'[k]}</b><span>${NEET.esc(o)}</span>${k === x.ans ? '<span class="pill pill-green ms-auto">Correct answer</span>' : ''}</div>`).join('')}
    <div class="bg-soft rounded-3 p-3 mt-3 small"><b>Explanation:</b> ${NEET.esc(x.exp)}</div>
    <div class="small text-ink-3 mt-3"><i class="icon-clipboard-plus me-1"></i> ${used.length ? 'Used in ' + used.join(', ') : 'Not used in an examination yet'} · +${x.pos} / −${x.neg} marks</div>`;
  prevEdit.href = editUrl + '?id=' + id;
  bootstrap.Modal.getOrCreateInstance(mPrev).show(); };
window.toggle = id => { const now = find(id).status === 'Active' ? 'Inactive' : 'Active'; NEET.bank.save(id, { status: now }); bank = NEET.questions; stats(); apply(true); NEET.toast(`${id} is now ${now.toLowerCase()}`, now === 'Active' ? 'ok' : 'warn'); };
window.del = id => NEET.confirm({ title: `Delete ${id}?`, text: 'It leaves the question bank. Examinations that already used it keep their own copy.', ok: 'Delete question', cls: 'btn-danger', icon: 'icon-trash-2', iconCls: 'ico-rose' },
  () => { NEET.bank.remove(id); bank = NEET.questions; stats(); apply(true); NEET.toast('Question deleted', 'err'); });
document.addEventListener('neet:ready', () => { bank = NEET.questions; q.value = new URLSearchParams(location.search).get('q') || ''; stats(); topics(); apply(); });
</script>
@endpush
