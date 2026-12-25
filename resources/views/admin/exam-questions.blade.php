@extends('layouts.admin')

@section('title', 'Select Questions — TESTIFY Admin')
@section('page_title', 'Select Questions')
@section('crumb', 'Exam Management')

@section('content')
<div class="page-head"><div><h4>Select questions from the bank</h4><p>Each examination keeps its own list. The same question can be used in more than one examination.</p></div>
  <div class="d-flex gap-2 align-items-center"><label class="small text-ink-3" for="ex">Examination</label><select class="form-select" id="ex" style="width:auto"></select></div></div>
<div class="row g-4">
  <div class="col-xl-8"><div class="card-x">
    <div class="card-x-head"><div class="toolbar flex-grow-1">
      <div class="search-box" style="min-width:220px"><i class="icon-search"></i><input class="form-control form-control-sm" id="q" placeholder="Search question or ID" aria-label="Search questions"></div>
      <select class="form-select form-select-sm" style="width:auto" id="fSub" aria-label="Subject"><option value="">All subjects</option><option>Physics</option><option>Chemistry</option><option>Biology</option><option value="Botany">— Botany</option><option value="Zoology">— Zoology</option></select>
      <select class="form-select form-select-sm" style="width:auto" id="fTop" aria-label="Topic"></select>
      <select class="form-select form-select-sm" style="width:auto" id="fDiff" aria-label="Difficulty"><option value="">All difficulty</option><option>Easy</option><option>Medium</option><option>Hard</option></select>
      <div class="form-check form-switch mb-0"><input class="form-check-input" type="checkbox" id="only"><label class="form-check-label small" for="only">Selected only</label></div>
    </div></div>
    <div class="table-responsive"><table class="table table-x" id="tbl"><thead><tr><th style="width:44px"><input class="form-check-input" type="checkbox" id="all" aria-label="Select this page"></th><th>ID</th><th style="width:46%">Question</th><th>Subject</th><th>Topic</th><th>Difficulty</th></tr></thead><tbody></tbody></table></div>
    <div class="card-x-body border-top d-flex justify-content-between align-items-center flex-wrap gap-2 py-3" id="pager"></div>
  </div></div>
  <div class="col-xl-4"><div class="card-x sticky-side">
    <div class="card-x-head"><h6>Question set</h6><span id="stp"></span></div>
    <div class="card-x-body">
      <div class="text-center mb-4"><div class="font-head fw-800 text-navy" style="font-size:2.2rem;line-height:1" id="tot">0</div><small class="text-ink-3">of 180 questions · <span id="mk">0</span> marks</small></div>
      <div class="d-grid gap-3 mb-4" id="bars"></div>
      <div class="d-grid gap-2"><button class="btn btn-light-navy" id="auto"><i class="icon-wand-sparkles me-1"></i> Fill the rest automatically</button><button class="btn btn-ghost" id="clear"><i class="icon-eraser me-1"></i> Clear selection</button><button class="btn btn-navy" id="save"><i class="icon-check me-1"></i> Save question set</button></div>
      <div class="bg-soft rounded-3 p-3 small text-ink-2 mt-3" id="note"></div>
    </div></div></div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('assets/js/bank.js') }}?v={{ config('neet.version') }}"></script>
<script>
const $ = id => document.getElementById(id), NEED = { Physics: 45, Chemistry: 45, Botany: 45, Zoology: 45 };
const COLOR = { Physics: 'bg-navy-grad', Chemistry: 'bg-teal', Botany: 'bg-success', Zoology: '' };
const want = new URLSearchParams(location.search).get('id');
let sel = new Set(), page = [], bank = NEET.questions.filter(x => x.status === 'Active');
const list = NEET.exams.map(e => [e.code, e.title]);
NEET.fill($('ex'), list);
const exam = () => NEET.exams.find(e => e.code === $('ex').value) || { status: 'Draft', q: 0 };
const locked = () => !['Draft', 'Upcoming'].includes(exam().status);
const count = s => bank.filter(x => x.sub === s && sel.has(x.id)).length;
const table = NEET.table({ body: '#tbl tbody', foot: '#pager', noun: 'questions', row: x => `<tr class="${sel.has(x.id) ? 'picked' : ''}"><td><input class="form-check-input" type="checkbox" data-id="${x.id}" ${sel.has(x.id) ? 'checked' : ''} ${locked() ? 'disabled' : ''} aria-label="Select ${x.id}"></td><td class="t-strong text-nowrap">${x.id}</td><td>${NEET.esc(x.text)}</td><td>${NEET.pill(x.sub)}</td><td>${x.topic}</td><td>${NEET.pill(x.diff)}</td></tr>`,
  after: part => { page = part; $('all').checked = part.length > 0 && part.every(x => sel.has(x.id)); $('all').disabled = locked();
    document.querySelectorAll('[data-id]').forEach(c => c.onchange = () => { put(bank.find(x => x.id === c.dataset.id), c.checked); refresh(true); }); } });
function put(x, on) { if (!on) return sel.delete(x.id); if (count(x.sub) >= NEED[x.sub]) { NEET.toast(`${NEET.subLabel[x.sub]} already has ${NEED[x.sub]} questions.`, 'warn'); return false; } sel.add(x.id); return true; }
function refresh(keep) {
  const t = q.value.trim().toLowerCase(), s = fSub.value;
  table.show(bank.filter(x => (!s || x.sub === s || (s === 'Biology' && NEED[x.sub] && ['Botany', 'Zoology'].includes(x.sub))) && (!fTop.value || x.topic === fTop.value) && (!fDiff.value || x.diff === fDiff.value) && (!only.checked || sel.has(x.id)) && (!t || (x.id + x.text).toLowerCase().includes(t))), keep === true);
  $('tot').textContent = sel.size; $('mk').textContent = sel.size * 4;
  $('bars').innerHTML = Object.keys(NEED).map(s => `<div><div class="pick-bar"><span>${NEET.subLabel[s]}</span><span class="${count(s) === NEED[s] ? 'text-success' : 'text-ink-3'}">${count(s)} / ${NEED[s]}</span></div><div class="progress" style="height:7px"><div class="progress-bar ${COLOR[s]}" style="width:${count(s) / NEED[s] * 100}%;${COLOR[s] ? '' : 'background:var(--violet)'}"></div></div></div>`).join('');
  $('stp').innerHTML = NEET.pill(exam().status);
  $('save').disabled = locked() || !sel.size; $('auto').disabled = locked() || sel.size === 180; $('clear').disabled = locked() || !sel.size;
  $('note').innerHTML = locked() ? '<i class="icon-lock me-1"></i> This examination has already started, so its questions and answers are fixed.' : '<i class="icon-info me-1"></i> You can change this set until the examination goes LIVE. ';
}
function load() { sel = new Set(exam().q ? NEET.examPaper($('ex').value).map(x => x.id) : []); bank = NEET.questions.filter(x => x.status === 'Active' || sel.has(x.id)); refresh(); }
const topics = () => NEET.fill(fTop, NEET.topics(fSub.value), 'All topics');
$('all').onchange = e => { page.forEach(x => { if (e.target.checked ? !sel.has(x.id) && count(x.sub) < NEED[x.sub] : sel.has(x.id)) put(x, e.target.checked); }); refresh(true); };
$('auto').onclick = () => { Object.keys(NEED).forEach(s => bank.filter(x => x.sub === s && !sel.has(x.id)).slice(0, NEED[s] - count(s)).forEach(x => sel.add(x.id))); refresh(true); NEET.toast('The set now has 180 questions: 45 per subject'); };
$('clear').onclick = () => NEET.confirm({ title: 'Clear the selection?', text: `${sel.size} questions will be removed from this set. They stay in the bank.`, ok: 'Clear', cls: 'btn-danger', icon: 'icon-eraser', iconCls: 'ico-rose' }, () => { sel.clear(); refresh(); });
$('save').onclick = () => { const order = Object.keys(NEED); NEET.saveExam($('ex').value, { q: sel.size, qids: bank.filter(x => sel.has(x.id)).sort((a, b) => order.indexOf(a.sub) - order.indexOf(b.sub)).map(x => x.id) }); sel.size < 180 ? NEET.toast(`Saved. ${180 - sel.size} more questions are needed before this examination can start.`, 'warn', 'Set is not complete') : NEET.toast('180 questions saved for this examination', 'ok', 'Question set saved'); };
$('ex').onchange = load; fSub.onchange = () => { topics(); refresh(); }; fTop.onchange = fDiff.onchange = only.onchange = () => refresh(); q.oninput = () => refresh();
document.addEventListener('neet:ready', () => { $('ex').value = list.some(l => l[0] === want) ? want : (NEET.exams.find(e => e.status === 'Upcoming') || NEET.exams[0]).code; topics(); load(); });
</script>
@endpush
