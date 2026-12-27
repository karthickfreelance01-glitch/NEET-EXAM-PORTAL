@extends('layouts.app')

@section('title', 'Examination — TESTIFY')
@section('body_class', 'exam')

@section('body')
<header class="exam-top">
  @include('partials.logo', ['href' => route('student.dashboard')])
  <div class="me-auto lh-sm" style="min-width:0"><b class="font-head d-block text-truncate exT"></b><small class="text-ink-3" id="exSub"></small></div>
  <span class="save-ind d-none d-lg-flex" id="saveInd"><i class="icon-cloud-check"></i> Answers are saved</span>
  <div class="who lh-sm d-none d-md-block"><b class="small">Aarav Krishnan</b><div class="small text-ink-3">STU26-00142</div></div>
  <div class="exam-timer" id="timerBox" role="timer" aria-label="Time left"><i class="icon-timer fs-5"></i><div class="t" id="timer">00:00:00</div></div>
</header>

<nav class="subject-tabs" id="subTabs"></nav>

<div class="exam-body">
  <section class="q-panel">
    <div class="q-head">
      <div class="d-flex align-items-center gap-3"><span class="q-num" id="qNum">Question 1</span><span class="pill pill-navy" id="qSub">Physics</span></div>
      <div class="d-flex gap-2 small"><span class="pill pill-green">+4 Correct</span><span class="pill pill-rose">−1 Incorrect</span></div>
    </div>
    <div class="q-body">
      <div class="q-text" id="qText"></div>
      <div class="q-img" id="qImg" hidden></div>
      <div id="opts"></div>
    </div>
    <div class="q-foot">
      <div class="d-flex gap-2 flex-wrap">
        <button class="btn btn-ghost" id="btnPrev"><i class="icon-chevron-left"></i> Previous Question</button>
        <button class="btn btn-ghost" id="btnClear">Clear Response</button>
      </div>
      <div class="d-flex gap-2 flex-wrap">
        <button class="btn btn-ghost" id="btnReview" style="color:var(--violet)"><i class="icon-bookmark me-1"></i> Mark for Review</button>
        <button class="btn btn-navy" id="btnNext">Next Question <i class="icon-chevron-right"></i></button>
      </div>
    </div>
  </section>

  <aside>
    <div class="palette">
      <div class="counts">
        <div><b class="text-success" id="cAns">0</b><small>Answered</small></div>
        <div><b class="text-danger" id="cSkip">0</b><small>Not answered</small></div>
        <div><b style="color:var(--violet)" id="cRev">0</b><small>Marked for review</small></div>
        <div><b class="text-ink-3" id="cNv">180</b><small>Not visited</small></div>
      </div>
      <div class="legend">
        <span><i class="st-ans">&nbsp;</i> Answered</span><span><i class="st-skip">&nbsp;</i> Not answered</span>
        <span><i class="st-rev">&nbsp;</i> Review</span><span><i class="st-ansrev">&nbsp;</i> Ans. + review</span>
      </div>
      <div class="d-flex justify-content-between align-items-center mb-2"><b class="small" id="palTitle">Physics · Q1–45</b></div>
      <div class="qgrid" id="qgrid"></div>
      <button class="btn btn-gold w-100 mt-3" id="submitSide">Submit Examination</button>
    </div>
  </aside>
</div>

<!-- Net status -->
<div class="net-bar" id="netBar"><i class="icon-wifi-off"></i> No internet. Your answers are kept on this device.</div>

<!-- Submit confirmation -->
<div class="modal fade" id="submitModal" tabindex="-1"><div class="modal-dialog modal-dialog-centered"><div class="modal-content">
  <div class="modal-header"><h5 class="modal-title">Submit Examination?</h5><button class="btn-close" data-bs-dismiss="modal"></button></div>
  <div class="modal-body">
    <p class="text-ink-2">Check your attempt summary. <b>Once you submit, you cannot change your answers.</b></p>
    <table class="table table-x border rounded mb-3"><thead><tr><th>Subject</th><th class="text-center">Answered</th><th class="text-center">Review</th><th class="text-center">Unanswered</th></tr></thead><tbody id="sumBody"></tbody></table>
    <div class="form-check"><input class="form-check-input" type="checkbox" id="confirmChk"><label class="form-check-label small" for="confirmChk">I confirm that I want to submit my examination now.</label></div>
  </div>
  <div class="modal-footer"><button class="btn btn-ghost" data-bs-dismiss="modal">Return to exam</button><button class="btn btn-gold" id="finalSubmit" disabled>Final submit</button></div>
</div></div></div>

<!-- Overlays -->
<div class="exam-overlay" id="ovWait"><div class="box">
  <div class="overlay-ico ico-gold"><i class="icon-hourglass"></i></div><h4 id="wT"></h4><p class="text-ink-2" id="wP"></p>
  <a href="{{ route('student.dashboard') }}" class="btn btn-navy w-100">Go to my dashboard</a>
</div></div>

<div class="exam-overlay" id="ovStop"><div class="box">
  <div class="overlay-ico ico-rose"><i class="icon-octagon-pause"></i></div><h4>Examination stopped</h4>
  <p class="text-ink-2">The administrator has stopped <b class="exT"></b>. Your answers are saved. This page continues by itself when the examination is resumed.</p>
  <a href="{{ route('student.dashboard') }}" class="btn btn-navy w-100">Go to my dashboard</a>
</div></div>

<div class="exam-overlay" id="ovDone"><div class="box">
  <div class="overlay-ico ico-green"><i class="icon-check-check"></i></div><span class="pill pill-green mb-2">SUBMITTED</span><h4>Examination submitted</h4>
  <p class="text-ink-2">Your answers for <b class="exT"></b> are recorded. You will see your marks after the result is published.</p>
  <div class="row g-2 mb-4 small"><div class="col-4"><div class="bg-soft rounded-3 p-2"><b class="d-block fs-5 text-success" id="dA">0</b>Answered</div></div><div class="col-4"><div class="bg-soft rounded-3 p-2"><b class="d-block fs-5" style="color:var(--violet)" id="dR">0</b>Review</div></div><div class="col-4"><div class="bg-soft rounded-3 p-2"><b class="d-block fs-5 text-danger" id="dU">0</b>Not answered</div></div></div>
  <div class="small text-ink-3 mb-3">Submitted on <b id="subAt"></b></div>
  <a href="{{ route('student.dashboard') }}" class="btn btn-navy w-100">Back to dashboard</a>
</div></div>
@endsection

@push('scripts')
<script src="{{ asset('assets/js/bank.js') }}?v={{ config('neet.version') }}"></script>
<script>
document.addEventListener('neet:ready', () => {
  const $ = id => document.getElementById(id), SUBJECTS = [['Physics', 'Physics'], ['Chemistry', 'Chemistry'], ['Botany', 'Biology (Botany)'], ['Zoology', 'Biology (Zoology)']];
  const want = new URLSearchParams(location.search).get('id'), mine = NEET.myExams(), first = mine.find(e => e.code === want) || mine.find(e => NEET.studentStatus(e) === 'Live') || mine.find(e => NEET.submitted(e.code)) || mine[0], CODE = first.code;
  const exam = () => NEET.exam(CODE), KEEP = 'testify.answers.' + CODE;
  document.querySelectorAll('.exT').forEach(x => x.textContent = first.title);

  /* The student never receives the correct answers */
  const paper = NEET.examPaper(CODE), Q = [], from = [];
  SUBJECTS.forEach(([key], si) => { from.push(Q.length); paper.filter(q => q.sub === key).forEach(q => Q.push({ sub: si, text: q.text, img: q.img, opts: q.opts })); }); from.push(Q.length);
  $('exSub').textContent = `Batch 02, ${Q.length} questions, ${Q.length * first.pos} marks`;
  let state = Q.map(() => ({ ans: null, rev: false, visited: false })), cur = 0, locked = true;
  try { const old = JSON.parse(localStorage.getItem(KEEP)); if (old && old.state.length === Q.length) { state = old.state; cur = old.cur; } } catch (e) { /* first visit */ }
  const keep = () => { try { localStorage.setItem(KEEP, JSON.stringify({ state, cur })); } catch (e) { /* private window */ } };
  const size = i => from[i + 1] - from[i];

  subTabs.innerHTML = SUBJECTS.map((s, i) => `<button data-s="${i}">${s[1]}<span id="tabc${i}"></span></button>`).join('');
  subTabs.querySelectorAll('button').forEach(b => b.onclick = () => go(from[+b.dataset.s]));
  const look = i => { const s = state[i]; return s.ans !== null && s.rev ? 'st-ansrev' : s.rev ? 'st-rev' : s.ans !== null ? 'st-ans' : s.visited ? 'st-skip' : ''; };
  const WORD = { 'st-ansrev': 'answered and marked for review', 'st-rev': 'marked for review', 'st-ans': 'answered', 'st-skip': 'not answered', '': 'not visited' };

  function render() {
    const q = Q[cur], s = state[cur], sub = q.sub; if (!locked) s.visited = true;
    qNum.textContent = 'Question ' + (cur + 1); qSub.textContent = SUBJECTS[sub][1]; qText.textContent = q.text;
    $('qImg').hidden = !q.img; if ($('qImg').dataset.q !== String(cur)) { $('qImg').dataset.q = cur; $('qImg').innerHTML = q.img || ''; }
    $('opts').innerHTML = q.opts.map((o, i) => `<button class="opt ${s.ans === i ? 'selected' : ''}" data-i="${i}" aria-pressed="${s.ans === i}" ${locked ? 'disabled' : ''}><span class="k">${'ABCD'[i]}</span><span>${NEET.esc(o)}</span></button>`).join('');
    $('opts').querySelectorAll('.opt').forEach(b => b.onclick = () => select(+b.dataset.i));
    subTabs.querySelectorAll('button').forEach((b, i) => { b.classList.toggle('active', i === sub); $('tabc' + i).textContent = state.slice(from[i], from[i + 1]).filter(x => x.ans !== null).length + '/' + size(i); });
    palTitle.textContent = `${SUBJECTS[sub][1]}, questions ${from[sub] + 1}–${from[sub + 1]}`;
    qgrid.innerHTML = Array.from({ length: size(sub) }, (_, k) => { const i = from[sub] + k; return `<button class="qbtn ${look(i)} ${i === cur ? 'current' : ''}" data-i="${i}" aria-label="Question ${i + 1}, ${WORD[look(i)]}">${i + 1}</button>`; }).join('');
    qgrid.querySelectorAll('.qbtn').forEach(b => b.onclick = () => go(+b.dataset.i));
    btnPrev.disabled = cur === 0; btnNext.disabled = cur === Q.length - 1; btnClear.disabled = locked || s.ans === null;
    btnReview.innerHTML = `<i class="icon-bookmark me-1"></i> ${s.rev ? 'Remove Review Mark' : 'Mark for Review'}`;
    cAns.textContent = state.filter(x => x.ans !== null).length; cRev.textContent = state.filter(x => x.rev).length; cSkip.textContent = state.filter(x => x.visited && x.ans === null && !x.rev).length; cNv.textContent = state.filter(x => !x.visited).length;
  }
  function saved() { keep(); saveInd.innerHTML = '<i class="icon-cloud-check"></i> Saved at ' + new Date().toLocaleTimeString('en-IN', { hour: '2-digit', minute: '2-digit', second: '2-digit' }); }
  function select(i) { if (locked) return; state[cur].ans = i; saved(); render(); }
  function go(i) { if (i < 0 || i >= Q.length) return; cur = i; render(); if (!locked) keep(); window.scrollTo({ top: 0, behavior: 'smooth' }); }
  btnNext.onclick = () => go(cur + 1); btnPrev.onclick = () => go(cur - 1);
  btnClear.onclick = () => { if (locked) return; state[cur].ans = null; saved(); render(); };
  btnReview.onclick = () => { if (locked) return; state[cur].rev = !state[cur].rev; saved(); render(); };
  document.addEventListener('keydown', e => { if (locked || document.querySelector('.modal.show') || /INPUT|TEXTAREA/.test(e.target.tagName)) return; if ('1234'.includes(e.key)) select(+e.key - 1); if (e.key === 'ArrowRight') go(cur + 1); if (e.key === 'ArrowLeft') go(cur - 1); });

  /* Submit */
  const box = new bootstrap.Modal(submitModal);
  submitSide.onclick = () => { if (locked) return;
    sumBody.innerHTML = SUBJECTS.map((s, i) => { const part = state.slice(from[i], from[i + 1]), a = part.filter(x => x.ans !== null).length; return `<tr><td class="t-strong">${s[1]}</td><td class="text-center text-success fw-600">${a}</td><td class="text-center" style="color:var(--violet)">${part.filter(x => x.rev).length}</td><td class="text-center text-danger">${part.length - a}</td></tr>`; }).join('');
    confirmChk.checked = false; finalSubmit.disabled = true; box.show(); };
  confirmChk.onchange = () => finalSubmit.disabled = !confirmChk.checked;
  finalSubmit.onclick = () => { box.hide(); submit(false); };
  function submit(auto) { if (NEET.submitted(CODE)) return; locked = true; keep();
    NEET.remember('submitted', { ...NEET.state.submitted, [CODE]: Date.now() });
    NEET.notify('admin', 'icon-send', 'ico-green', 'Examination submitted', `Aarav Krishnan submitted ${first.title}`);
    if (auto) NEET.toast('Time is over. Your examination was submitted automatically.', 'info'); sync(); }

  /* Follow the examination: started, stopped, resumed, ended */
  let warned = false;
  function show(id) { ['ovWait', 'ovStop', 'ovDone'].forEach(x => $(x).classList.toggle('show', x === id)); }
  function sync() {
    const e = exam(), st = NEET.studentStatus(e), was = locked;
    if (NEET.submitted(CODE)) { locked = true; box.hide(); const a = state.filter(x => x.ans !== null).length; dA.textContent = a; dR.textContent = state.filter(x => x.rev).length; dU.textContent = Q.length - a; subAt.textContent = new Date(NEET.submitted(CODE)).toLocaleString('en-IN', { dateStyle: 'medium', timeStyle: 'short' }); show('ovDone'); }
    else if (st === 'Live') { locked = false; show(null); }
    else if (st === 'Stopped') { locked = true; box.hide(); show('ovStop'); }
    else if (st === 'Completed' && !was) return submit(true);
    else { locked = true; $('wT').textContent = st === 'Completed' || st === 'Result Published' ? 'This examination has ended' : 'This examination has not started'; $('wP').textContent = st === 'Completed' || st === 'Result Published' ? 'You can no longer write it.' : 'The administrator starts it. This page opens by itself when it goes live.'; show('ovWait'); }
    if (was !== locked || !qText.textContent) render();
    clock();
  }
  function clock() { const left = NEET.secondsLeft(exam()); timer.textContent = NEET.clock(left); timerBox.classList.toggle('warn', !locked && left <= 300);
    if (!locked && left <= 300 && !warned) { warned = true; NEET.toast('Five minutes left. Your answers are submitted automatically when the time ends.', 'warn', 'Time'); } }
  setInterval(() => { const a = exam().status; NEET.tick(); exam().status === a ? clock() : sync(); }, 1000);
  document.addEventListener('neet:state', sync);
  window.addEventListener('offline', () => netBar.classList.add('show'));
  window.addEventListener('online', () => { netBar.classList.remove('show'); NEET.toast('You are connected again.', 'ok'); });
  if (!navigator.onLine) netBar.classList.add('show');
  sync(); render();
});
</script>
@endpush
