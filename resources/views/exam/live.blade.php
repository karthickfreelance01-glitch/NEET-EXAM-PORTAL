@extends('layouts.app')

@section('title', 'LIVE — NEET Model Examination 02')
@section('body_class', 'exam')

@section('body')
<header class="exam-top">
  <a href="{{ route('student.dashboard') }}" class="brand d-none d-md-flex"><span class="brand-mark" style="width:38px;height:38px;font-size:1.05rem"><i class="bi bi-heart-pulse"></i></span></a>
  <div class="me-auto lh-sm">
    <div class="d-flex align-items-center gap-2"><span class="pill pill-live">LIVE</span><b class="font-head d-none d-sm-inline">NEET Model Examination 02</b></div>
    <small class="text-ink-3">Batch 02 · 180 Questions · 720 Marks</small>
  </div>
  <span class="save-ind d-none d-md-flex" id="saveInd"><i class="bi bi-cloud-check"></i> All answers saved</span>
  <div class="exam-timer" id="timerBox" title="Time remaining from the server clock"><i class="bi bi-stopwatch fs-5"></i><div><div class="small-xs opacity-75">Time left</div><div class="t" id="timer">02:41:18</div></div></div>
  <button class="btn btn-teal d-none d-sm-inline-flex" id="submitTop"><i class="bi bi-send-check me-1"></i> Submit</button>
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
      <div id="opts"></div>
    </div>
    <div class="q-foot">
      <div class="d-flex gap-2 flex-wrap">
        <button class="btn btn-ghost" id="btnPrev"><i class="bi bi-chevron-left"></i> Previous</button>
        <button class="btn btn-ghost" id="btnClear"><i class="bi bi-eraser me-1"></i> Clear response</button>
      </div>
      <div class="d-flex gap-2 flex-wrap">
        <button class="btn btn-light-navy" id="btnReview" style="color:var(--violet)"><i class="bi bi-bookmark-star me-1"></i> Mark for review & next</button>
        <button class="btn btn-navy" id="btnNext">Save & next <i class="bi bi-chevron-right"></i></button>
      </div>
    </div>
  </section>

  <aside>
    <div class="palette">
      <div class="cand">
        <span class="avatar avatar-lg" style="background:#123274;border-radius:12px;width:56px;height:56px">AK</span>
        <div class="lh-sm"><b>Aarav Krishnan</b><div class="small text-ink-3">NMX26-00142</div><div class="small text-ink-3">Roll: 2602B02142</div></div>
      </div>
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
      <button class="btn btn-teal w-100 mt-3" id="submitSide"><i class="bi bi-send-check me-1"></i> Submit examination</button>
      <div class="small text-ink-3 text-center mt-2"><i class="bi bi-shield-lock"></i> Session secured · activity logged</div>
    </div>
  </aside>
</div>

<!-- Demo controls (for UI preview only — remove in production) -->
<div class="position-fixed bottom-0 end-0 m-3 no-print" style="z-index:1600">
  <div class="dropup">
    <button class="btn btn-sm btn-dark rounded-pill px-3" data-bs-toggle="dropdown"><i class="bi bi-sliders me-1"></i> UI demo states</button>
    <ul class="dropdown-menu">
      <li><a class="dropdown-item" href="#" onclick="adminStop();return false"><i class="bi bi-stop-circle"></i> Admin stops exam</a></li>
      <li><a class="dropdown-item" href="#" onclick="netDrop();return false"><i class="bi bi-wifi-off"></i> Internet disconnect</a></li>
      <li><a class="dropdown-item" href="#" onclick="lastMinutes();return false"><i class="bi bi-alarm"></i> Last 5 minutes</a></li>
    </ul>
  </div>
</div>

<!-- Net status -->
<div class="net-bar" id="netBar"><span class="spinner-border spinner-border-sm"></span> Connection lost. Reconnecting… your answers are safe.</div>

<!-- Submit confirmation -->
<div class="modal fade" id="submitModal" tabindex="-1"><div class="modal-dialog modal-dialog-centered"><div class="modal-content">
  <div class="modal-header"><h5 class="modal-title">Submit examination?</h5><button class="btn-close" data-bs-dismiss="modal"></button></div>
  <div class="modal-body">
    <p class="text-ink-2">Check your attempt summary. <b>Once you submit, you cannot change your answers.</b></p>
    <table class="table table-x border rounded mb-3"><thead><tr><th>Subject</th><th class="text-center">Answered</th><th class="text-center">Review</th><th class="text-center">Unanswered</th></tr></thead><tbody id="sumBody"></tbody></table>
    <div class="form-check"><input class="form-check-input" type="checkbox" id="confirmChk"><label class="form-check-label small" for="confirmChk">I confirm that I want to submit my examination now.</label></div>
  </div>
  <div class="modal-footer"><button class="btn btn-ghost" data-bs-dismiss="modal">Return to exam</button><button class="btn btn-teal" id="finalSubmit" disabled><i class="bi bi-send-check me-1"></i> Final submit</button></div>
</div></div></div>

<!-- Overlays -->
<div class="exam-overlay" id="ovStop"><div class="box">
  <div class="overlay-ico ico-rose"><i class="bi bi-sign-stop"></i></div>
  <h4 class="fw-800">Examination stopped</h4>
  <p class="text-ink-2">The administrator has stopped <b>NEET Model Examination 02</b> for Batch 02. Your answers up to <b id="stopTime">--</b> are saved and can no longer be changed.</p>
  <div class="bg-soft rounded-3 p-3 small text-ink-2 mb-4 text-start"><i class="bi bi-info-circle text-navy me-1"></i> You are still logged in. Only this examination is locked, and your dashboard stays available.</div>
  <a href="{{ route('student.dashboard') }}" class="btn btn-navy w-100">Go to my dashboard</a>
</div></div>

<div class="exam-overlay" id="ovDone"><div class="box">
  <div class="overlay-ico ico-green"><i class="bi bi-check2-all"></i></div>
  <h4 class="fw-800">Examination submitted</h4>
  <p class="text-ink-2">Your answers for <b>NEET Model Examination 02</b> have been recorded. Results will appear on your dashboard after the examination cell reviews and publishes them.</p>
  <div class="row g-2 mb-4 small"><div class="col-4"><div class="bg-soft rounded-3 p-2"><b class="d-block fs-5 text-success" id="dA">0</b>Answered</div></div><div class="col-4"><div class="bg-soft rounded-3 p-2"><b class="d-block fs-5" style="color:var(--violet)" id="dR">0</b>Review</div></div><div class="col-4"><div class="bg-soft rounded-3 p-2"><b class="d-block fs-5 text-danger" id="dU">0</b>Unanswered</div></div></div>
  <div class="small text-ink-3 mb-3">Submission ID: <code>SUB-NMX02-B02-00142-7F3A</code></div>
  <a href="{{ route('student.dashboard') }}" class="btn btn-navy w-100">Back to dashboard</a>
</div></div>
@endsection

@push('scripts')
<script>
(function(){
  /* Build 180 sample questions (45 × 4 subjects) from the sample bank.
     In production questions arrive from the server WITHOUT the answer key. */
  const SUBJECTS = [['Physics','Physics'],['Chemistry','Chemistry'],['Botany','Biology (Botany)'],['Zoology','Biology (Zoology)']];
  const Q = [];
  SUBJECTS.forEach(([key], si) => {
    const pool = NEET.questions.filter(q => q.sub === key);
    for (let i = 0; i < 45; i++) { const b = pool[i % pool.length]; Q.push({ sub: si, text: b.text, opts: b.opts }); }
  });
  const state = Q.map(() => ({ ans: null, rev: false, visited: false }));
  let cur = 0, locked = false;

  const $ = id => document.getElementById(id);
  subTabs.innerHTML = SUBJECTS.map((s,i) => `<button data-s="${i}">${s[1]}<span id="tabc${i}">0/45</span></button>`).join('');
  subTabs.querySelectorAll('button').forEach(b => b.onclick = () => go(+b.dataset.s * 45));

  function status(i){ const s = state[i];
    if (s.ans !== null && s.rev) return 'st-ansrev'; if (s.rev) return 'st-rev';
    if (s.ans !== null) return 'st-ans'; if (s.visited) return 'st-skip'; return ''; }

  function render(){
    const q = Q[cur], s = state[cur], sub = q.sub; s.visited = true;
    qNum.textContent = 'Question ' + (cur + 1);
    qSub.textContent = SUBJECTS[sub][1];
    qText.textContent = q.text;
    opts.innerHTML = q.opts.map((o,i) => `<button class="opt ${s.ans===i?'selected':''}" data-i="${i}" ${locked?'disabled':''}><span class="k">${'ABCD'[i]}</span><span>${o}</span></button>`).join('');
    opts.querySelectorAll('.opt').forEach(b => b.onclick = () => select(+b.dataset.i));
    subTabs.querySelectorAll('button').forEach((b,i) => b.classList.toggle('active', i === sub));
    palTitle.textContent = `${SUBJECTS[sub][0]} · Q${sub*45+1}–${sub*45+45}`;
    qgrid.innerHTML = Array.from({length:45},(_,k) => { const i = sub*45+k;
      return `<button class="qbtn ${status(i)} ${i===cur?'current':''}" data-i="${i}">${i+1}</button>`; }).join('');
    qgrid.querySelectorAll('.qbtn').forEach(b => b.onclick = () => go(+b.dataset.i));
    btnPrev.disabled = cur === 0;
    counts();
  }
  function counts(){
    let a=0,r=0,sk=0,nv=0;
    state.forEach(s => { if (s.rev) r++; if (s.ans!==null) a++; else if (s.visited && !s.rev) sk++; if (!s.visited) nv++; });
    cAns.textContent=a; cRev.textContent=r; cSkip.textContent=sk; cNv.textContent=nv;
    SUBJECTS.forEach((_,i) => $('tabc'+i).textContent = state.slice(i*45,i*45+45).filter(s=>s.ans!==null).length + '/45');
  }
  function saving(){ saveInd.innerHTML = '<span class="spinner-border spinner-border-sm"></span> Saving…'; saveInd.style.color='var(--ink-3)';
    setTimeout(() => { saveInd.innerHTML = '<i class="bi bi-cloud-check"></i> Saved ' + new Date().toLocaleTimeString('en-IN',{hour:'2-digit',minute:'2-digit',second:'2-digit'}); saveInd.style.color=''; }, 450); }
  function select(i){ if (locked) return; state[cur].ans = i; saving(); render(); }
  function go(i){ if (i<0||i>=Q.length) return; cur = i; render(); window.scrollTo({top:0,behavior:'smooth'}); }

  btnNext.onclick = () => go(Math.min(cur+1, Q.length-1));
  btnPrev.onclick = () => go(cur-1);
  btnClear.onclick = () => { if (locked) return; state[cur].ans = null; saving(); render(); };
  btnReview.onclick = () => { if (locked) return; state[cur].rev = true; saving(); go(Math.min(cur+1, Q.length-1)); };
  document.addEventListener('keydown', e => { if (locked || e.target.tagName==='INPUT') return;
    if (['1','2','3','4'].includes(e.key)) select(+e.key-1);
    if (e.key==='ArrowRight') btnNext.click(); if (e.key==='ArrowLeft') btnPrev.click(); });

  /* Timer — display only; authority is the server's end time */
  let left = 2*3600 + 41*60 + 18;
  const fmt = s => [Math.floor(s/3600), Math.floor(s%3600/60), s%60].map(n => String(n).padStart(2,'0')).join(':');
  const tick = setInterval(() => { if (locked) return; left--; timer.textContent = fmt(Math.max(0,left));
    timerBox.classList.toggle('warn', left <= 300); if (left <= 0) { clearInterval(tick); doSubmit(true); } }, 1000);
  window.lastMinutes = () => { left = 299; NEET.toast('Only 5 minutes left. Your answers will be submitted automatically when time runs out.', 'warn', 'Time alert'); };

  /* Submit */
  const sm = new bootstrap.Modal(submitModal);
  function openSubmit(){ if (locked) return;
    sumBody.innerHTML = SUBJECTS.map((s,i) => { const sl = state.slice(i*45,i*45+45);
      const a = sl.filter(x=>x.ans!==null).length, r = sl.filter(x=>x.rev).length;
      return `<tr><td class="t-strong">${s[1]}</td><td class="text-center text-success fw-600">${a}</td><td class="text-center" style="color:var(--violet)">${r}</td><td class="text-center text-danger">${45-a}</td></tr>`; }).join('');
    confirmChk.checked = false; finalSubmit.disabled = true; sm.show(); }
  submitTop.onclick = submitSide.onclick = openSubmit;
  confirmChk.onchange = () => finalSubmit.disabled = !confirmChk.checked;
  finalSubmit.onclick = () => { sm.hide(); doSubmit(false); };
  function doSubmit(auto){ locked = true;
    const a = state.filter(s=>s.ans!==null).length;
    dA.textContent = a; dR.textContent = state.filter(s=>s.rev).length; dU.textContent = 180 - a;
    ovDone.classList.add('show'); if (auto) NEET.toast('Time is up. Your examination was submitted automatically.', 'info'); }

  /* Admin STOP (would arrive via WebSocket broadcast) */
  window.adminStop = () => { locked = true; render();
    stopTime.textContent = new Date().toLocaleTimeString('en-IN',{hour:'2-digit',minute:'2-digit',second:'2-digit'});
    ovStop.classList.add('show'); };
  window.netDrop = () => { netBar.classList.add('show');
    setTimeout(() => { netBar.classList.remove('show'); NEET.toast('Reconnected. Your answers are synced with the server.', 'ok', 'Back online'); }, 3200); };

  /* Pre-fill a few answers so the palette looks realistic */
  [0,1,2,4,5,7,9,10].forEach(i => { state[i].visited = true; state[i].ans = i % 4; });
  state[3].visited = true; state[6].visited = true; state[6].rev = true; state[8].visited = true; state[8].ans = 2; state[8].rev = true;
  cur = 11; render();
})();
</script>
@endpush
