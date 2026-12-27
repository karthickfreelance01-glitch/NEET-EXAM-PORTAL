@extends('layouts.student')

@section('title', 'Question Bank — TESTIFY')
@section('page_title', 'Question Bank')
@section('crumb', 'Student')

@section('content')
<div class="page-head"><div><h4>Question bank</h4><p>Question papers and questions from your examination cell.</p></div>
  <div class="search-box" style="min-width:240px"><i class="icon-search"></i><input class="form-control" id="q" placeholder="Search a PDF" aria-label="Search a PDF"></div></div>
<div class="seg mb-4" role="tablist"><button type="button" role="tab" id="sP" data-v="pdfs"><i class="icon-file-text"></i> Question PDFs <span class="n"></span></button><button type="button" role="tab" id="sQ" data-v="questions"><i class="icon-circle-question-mark"></i> Questions <span class="n"></span></button></div>

<div id="vPdfs"><ul class="nav nav-tabs-x mb-4" id="tabs"></ul>
<div class="row g-3" id="cards"></div></div>

<div id="vQuestions" hidden>
  <div class="toolbar mb-3">
    <select class="form-select form-select-sm" style="width:auto" id="fS" aria-label="Subject"><option value="">All subjects</option><option>Physics</option><option>Chemistry</option><option value="Botany">Biology (Botany)</option><option value="Zoology">Biology (Zoology)</option></select>
    <select class="form-select form-select-sm" style="width:auto" id="fT" aria-label="Topic"></select>
    <select class="form-select form-select-sm" style="width:auto" id="fD" aria-label="Difficulty"><option value="">Any difficulty</option><option>Easy</option><option>Medium</option><option>Hard</option></select>
    <div class="form-check form-switch mb-0 ms-1"><input class="form-check-input" type="checkbox" id="fI"><label class="form-check-label small" for="fI">With image only</label></div>
  </div>
  <div class="row g-3" id="qList"></div>
  <div class="card-x card-x-body mt-3 d-flex justify-content-between align-items-center flex-wrap gap-2 py-3" id="pager"></div>
</div>
@endsection

@push('scripts')
@include('partials.question-pdfs')
<script src="{{ asset('assets/js/bank.js') }}?v={{ config('neet.version') }}"></script>
<script>
const TONE = { Physics: 'ico-blue', Chemistry: 'ico-gold', Biology: 'ico-green', 'All subjects': 'ico-navy' }; let sub = '';
function draw() {
  const all = NEET.pdfs().filter(p => !p.hidden), t = q.value.trim().toLowerCase(), list = all.filter(p => (!sub || p.sub === sub) && (!t || (p.title + p.sub).toLowerCase().includes(t)));
  tabs.innerHTML = [['', 'All'], ...Object.keys(TONE).filter(s => all.some(p => p.sub === s)).map(s => [s, s === 'All subjects' ? 'Full papers' : s])].map(([v, l]) => `<li class="nav-item"><button class="nav-link ${v === sub ? 'active' : ''}" data-s="${v}">${l} <span class="pill pill-gray ms-1">${all.filter(p => !v || p.sub === v).length}</span></button></li>`).join('');
  tabs.querySelectorAll('button').forEach(b => b.onclick = () => { sub = b.dataset.s; draw(); });
  cards.innerHTML = list.map(p => `<div class="col-md-6 col-xxl-4"><div class="card-x card-hover pdf-card h-100"><span class="pdf-ico ${TONE[p.sub] || 'ico-navy'}"><i class="icon-file-text"></i></span><div class="flex-grow-1" style="min-width:0"><b class="d-block">${NEET.esc(p.title)}</b><div class="small text-ink-3 mb-3">${p.sub}, PDF, ${NEET.bytes(p.size)}${p.at ? ', added ' + NEET.ago(p.at).toLowerCase() : ''}</div>
    <div class="d-flex gap-2 flex-wrap"><button class="btn btn-navy btn-sm" data-view="${NEET.esc(p.id)}"><i class="icon-eye me-1"></i> View</button><button class="btn btn-ghost btn-sm" data-down="${NEET.esc(p.id)}"><i class="icon-download me-1"></i> Download</button></div></div>${p.at && Date.now() - p.at < 2592e5 ? '<span class="pill pill-gold">New</span>' : ''}</div></div>`).join('')
    || `<div class="col-12"><div class="card-x empty"><i class="icon-file-text"></i><p class="mt-2 mb-0">${all.length ? 'No PDF matches.' : 'No question PDF yet. It appears here when the administrator uploads one.'}</p></div></div>`;
  cards.querySelectorAll('[data-view]').forEach(b => b.onclick = () => NEET.pdfOpen(b.dataset.view)); cards.querySelectorAll('[data-down]').forEach(b => b.onclick = () => NEET.pdfDownload(b.dataset.down));
}

/* Questions, with their images */
const qPager = NEET.table({ body: '#qList', foot: '#pager', noun: 'questions', empty: 'No question matches.', row: x => `<div class="col-xl-6"><article class="card-x h-100" data-id="${x.id}"><div class="card-x-head py-3"><div class="d-flex gap-2 align-items-center flex-wrap">${NEET.pill(x.sub)}<span class="pill pill-gray">${NEET.esc(x.topic)}</span>${NEET.pill(x.diff)}${x.at && Date.now() - x.at < 2592e5 ? '<span class="pill pill-gold">New</span>' : ''}</div><small class="text-ink-3">${x.id}</small></div>
  <div class="card-x-body"><p class="fw-600 mb-3">${NEET.esc(x.text)}</p>${x.img ? `<div class="q-img">${x.img}</div>` : ''}${x.opts.map((o, i) => `<div class="q-opt" data-o="${i}"><b>${'ABCD'[i]}</b><span>${NEET.esc(o)}</span></div>`).join('')}<button type="button" class="btn btn-light-navy btn-sm mt-2" data-show>Show answer</button><div class="bg-soft rounded-3 p-3 mt-3 small" data-why hidden></div></div></article></div>`,
  after: part => { document.querySelectorAll('#qList article').forEach((c, i) => c.querySelector('[data-show]').onclick = e => { const x = part[i], on = e.target.textContent === 'Show answer'; e.target.textContent = on ? 'Hide answer' : 'Show answer'; c.querySelector(`[data-o="${x.ans}"]`).classList.toggle('correct', on); const w = c.querySelector('[data-why]'); w.hidden = !on; w.innerHTML = `<b>Answer: ${'ABCD'[x.ans]}.</b> ${NEET.esc(x.exp || x.opts[x.ans])}`; });
    document.querySelectorAll('#pager [data-p]').forEach(b => b.addEventListener('click', () => document.querySelector('.seg').scrollIntoView({ block: 'start' }))); } });
let bank = [];
function drawQ(keep) { const t = q.value.trim().toLowerCase(); qPager.show(bank.filter(x => (!fS.value || x.sub === fS.value) && (!fT.value || x.topic === fT.value) && (!fD.value || x.diff === fD.value) && (!fI.checked || x.img) && (!t || (x.text + x.topic + x.id).toLowerCase().includes(t))), keep === true); }
const topicsQ = () => { const was = fT.value; NEET.fill(fT, [...new Set(bank.filter(x => !fS.value || x.sub === fS.value).map(x => x.topic))].sort().map(x => [NEET.esc(x), NEET.esc(x)]), 'All topics'); if ([...fT.options].some(o => o.value === was)) fT.value = was; };
function view(v) { const on = v === 'questions'; vPdfs.hidden = on; vQuestions.hidden = !on; sP.classList.toggle('active', !on); sQ.classList.toggle('active', on); sP.setAttribute('aria-selected', !on); sQ.setAttribute('aria-selected', on); q.placeholder = on ? 'Search a question' : 'Search a PDF'; q.setAttribute('aria-label', q.placeholder); }
sP.onclick = sQ.onclick = e => { const v = e.currentTarget.dataset.v; q.value = ''; view(v); history.replaceState(null, '', v === 'questions' ? '#questions' : location.pathname); draw(); drawQ(); };
fS.onchange = () => { topicsQ(); drawQ(); }; fT.onchange = fD.onchange = fI.onchange = () => drawQ();
let seen = '';
function refresh() { draw(); bank = NEET.studentBank(); sP.querySelector('.n').textContent = NEET.pdfs().filter(p => !p.hidden).length; sQ.querySelector('.n').textContent = bank.length;
  const now = JSON.stringify([bank.map(x => [x.id, x.text, x.img, x.opts, x.ans]), NEET.state.c_images]); if (now !== seen) { seen = now; topicsQ(); drawQ(true); } }
q.oninput = () => { draw(); drawQ(); }; document.addEventListener('neet:ready', () => { view(location.hash.slice(1)); refresh(); }); document.addEventListener('neet:state', refresh);
</script>
@endpush
