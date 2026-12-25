@extends('layouts.student')

@section('title', 'Question Practice — TESTIFY')
@section('page_title', 'Question Practice')
@section('crumb', 'Student')

@section('content')
<div class="page-head"><div><h4>Question practice</h4><p>Questions come from Model Examination 01, which is over. Practice marks do not change your results.</p></div></div>
<div class="row g-4">
  <div class="col-lg-4"><div class="card-x sticky-side"><div class="card-x-head"><h5>Choose a set</h5></div><form class="card-x-body" id="setup">
    <div class="mb-3"><label class="form-label" for="pS">Subject</label><select class="form-select" id="pS"><option value="">All subjects</option><option>Physics</option><option>Chemistry</option><option value="Botany">Biology (Botany)</option><option value="Zoology">Biology (Zoology)</option></select></div>
    <div class="mb-3"><label class="form-label" for="pT">Topic</label><select class="form-select" id="pT"></select></div>
    <div class="row g-3 mb-3"><div class="col-6"><label class="form-label" for="pD">Difficulty</label><select class="form-select" id="pD"><option value="">Any</option><option>Easy</option><option>Medium</option><option>Hard</option></select></div><div class="col-6"><label class="form-label" for="pN">Questions</label><select class="form-select" id="pN"><option>5</option><option selected>10</option><option>20</option><option>45</option></select></div></div>
    <div class="small text-ink-3 mb-3" id="avail"></div>
    <button class="btn btn-gold w-100" id="go">Start practice</button>
  </form></div></div>
  <div class="col-lg-8">
    <div class="card-x" id="stage"><div class="empty"><i class="icon-brain"></i><h5 class="mt-3">Pick a subject and start</h5><p class="mb-0">You see the correct answer and the working after each question.</p></div></div>
  </div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('assets/js/bank.js') }}?v={{ config('neet.version') }}"></script>
<script>
const $ = id => document.getElementById(id); let pool = [], set = [], at = 0, given = [];
const match = () => pool.filter(q => (!pS.value || q.sub === pS.value) && (!pT.value || q.topic === pT.value) && (!pD.value || q.diff === pD.value));
const count = () => { const n = match().length; $('avail').textContent = n ? `${n} questions match` : 'No questions match. Change the topic or difficulty.'; $('go').disabled = !n; };
const topics = () => NEET.fill(pT, [...new Set(pool.filter(q => !pS.value || q.sub === pS.value).map(q => q.topic))].sort(), 'All topics');
document.addEventListener('neet:ready', () => { pool = NEET.examPaper('NMX-01'); const s = new URLSearchParams(location.search).get('subject'); if (s) pS.value = s; topics(); count(); });
pS.onchange = () => { topics(); count(); }; pT.onchange = pD.onchange = count;
setup.onsubmit = e => { e.preventDefault(); const m = match().slice(); for (let i = m.length - 1; i > 0; i--) { const j = Math.floor(Math.random() * (i + 1)); [m[i], m[j]] = [m[j], m[i]]; } begin(m.slice(0, +pN.value)); };
function begin(list) { set = list; at = 0; given = []; draw(); $('stage').scrollIntoView({ block: 'nearest', behavior: 'smooth' }); }
function draw() {
  if (at >= set.length) return done();
  const q = set[at], a = given[at], shown = a !== undefined;
  $('stage').innerHTML = `<div class="card-x-head"><div class="d-flex align-items-center gap-2 flex-wrap"><b class="font-head">Question ${at + 1} of ${set.length}</b>${NEET.pill(q.sub)}<span class="pill pill-gray">${q.topic}</span></div><b class="small text-success">${given.filter((g, i) => g === set[i].ans).length} correct</b></div>
    <div class="progress rounded-0" style="height:4px"><div class="progress-bar bg-teal rounded-0" style="width:${(at + shown) / set.length * 100}%"></div></div>
    <div class="card-x-body"><p class="q-text">${NEET.esc(q.text)}</p>${q.img ? `<div class="q-img">${q.img}</div>` : ''}
    ${q.opts.map((o, i) => `<button type="button" class="opt ${shown ? (i === q.ans ? 'right' : i === a ? 'bad' : '') : ''}" data-i="${i}" ${shown ? 'disabled' : ''}><span class="k">${'ABCD'[i]}</span><span>${NEET.esc(o)}</span>${shown && i === q.ans ? '<span class="ms-auto small fw-600 text-success">Correct answer</span>' : shown && i === a ? '<span class="ms-auto small fw-600 text-danger">Your answer</span>' : ''}</button>`).join('')}
    ${shown ? `<div class="bg-soft rounded-3 p-3 mt-3"><b>${a === null ? 'Skipped.' : a === q.ans ? 'Correct.' : 'Not correct.'}</b> ${NEET.esc(q.exp)}</div>` : ''}</div>
    <div class="card-x-body border-top d-flex justify-content-between"><button class="btn btn-ghost" id="skip" ${shown ? 'disabled' : ''}>Skip</button><button class="btn btn-navy" id="next" ${shown ? '' : 'disabled'}>${at + 1 === set.length ? 'See my score' : 'Next question'}</button></div>`;
  $('stage').querySelectorAll('.opt').forEach(b => b.onclick = () => { given[at] = +b.dataset.i; draw(); });
  $('skip').onclick = () => { given[at] = null; draw(); }; $('next').onclick = () => { at++; draw(); };
}
function done() {
  const ok = given.filter((g, i) => g === set[i].ans).length, skip = given.filter(g => g === null).length, wrong = set.filter((q, i) => given[i] !== q.ans);
  $('stage').innerHTML = `<div class="card-x-body text-center py-5"><div class="overlay-ico ico-gold"><i class="icon-target"></i></div><h4>${ok} of ${set.length} correct</h4><p class="text-ink-2">${set.length - ok - skip} not correct, ${skip} skipped</p>${wrong.length ? `<p class="small text-ink-2 mb-4">Topics to read again: <b>${[...new Set(wrong.map(q => q.topic))].join(', ')}</b></p>` : '<p class="text-ink-2 mb-4">Every answer was correct.</p>'}<div class="d-flex gap-2 justify-content-center flex-wrap">${wrong.length ? '<button class="btn btn-navy" id="again">Try the missed questions</button>' : ''}<button class="btn btn-gold" id="fresh">New set</button></div></div>`;
  $('again') && ($('again').onclick = () => begin(wrong)); $('fresh').onclick = () => setup.requestSubmit();
}
</script>
@endpush
