@extends('layouts.admin')

@section('title', 'Live Exam Control — TESTIFY Admin')
@section('page_title', 'Live Exam Control')
@section('crumb', 'Exam Management')

@section('content')
<div class="page-head">
  <div><h4>Examination control</h4><p>Students can write only while the examination is LIVE.</p></div>
  <div class="d-flex gap-2 flex-wrap">
    <select class="form-select" id="selExam" style="width:auto" aria-label="Examination"></select>
    <button class="btn btn-ghost" id="reset" title="Put the sample data back"><i class="icon-rotate-ccw me-1"></i> Reset demo</button>
  </div>
</div>

<div class="live-banner mb-4" id="liveBar" hidden><span class="pill pill-live">LIVE</span><b class="flex-grow-1" id="liveT"></b><span class="font-head fw-700 fs-4 text-navy" id="liveC" style="font-variant-numeric:tabular-nums"></span></div>

<div class="row g-4 mb-4">
  <div class="col-xl-5"><div class="card-x h-100">
    <div class="card-x-head"><h5>Examination</h5><span id="statusPill"></span></div>
    <div class="card-x-body">
      <div class="text-center pb-3"><div class="ls-up text-ink-3 mb-2" id="timerLbl"></div><div class="big-timer" id="bigTimer"></div></div>
      <div class="progress mb-3" style="height:8px"><div class="progress-bar bg-navy-grad" id="timeBar"></div></div>
      <dl class="kv mb-0" style="grid-template-columns:150px 1fr" id="facts"></dl>
    </div>
  </div></div>
  <div class="col-xl-7"><div class="card-x h-100">
    <div class="card-x-head"><h5>Controls</h5></div>
    <div class="card-x-body">
      <div class="row g-3">
        <div class="col-6"><button class="control-btn cb-start" id="bStart"><i class="icon-circle-play"></i>START EXAM<small>Open it for the batch</small></button></div>
        <div class="col-6"><button class="control-btn cb-stop" id="bStop"><i class="icon-circle-stop"></i>STOP EXAM<small>Lock answers for now</small></button></div>
        <div class="col-6"><button class="control-btn cb-end" id="bEnd"><i class="icon-flag"></i>END EXAM<small>Submit all and close</small></button></div>
        <div class="col-6"><button class="control-btn cb-publish" id="bPublish"><i class="icon-megaphone"></i>PUBLISH RESULT<small>After approval</small></button></div>
      </div>
      <div class="bg-soft rounded-3 p-3 mt-3 d-flex gap-3 justify-content-between align-items-center flex-wrap"><span class="small text-ink-2" id="hint" style="flex:1 1 260px"></span><a class="btn btn-navy btn-sm" id="next" hidden></a></div>
    </div>
  </div></div>
</div>

<div class="row g-3 mb-4" id="counts"></div>

<div class="row g-4">
  <div class="col-xl-7"><div class="card-x h-100"><div class="card-x-head"><h5>Batch progress</h5><a id="mon" class="small fw-600">Open full monitor</a></div><div class="card-x-body" id="prog"></div></div></div>
  <div class="col-xl-5"><div class="card-x h-100"><div class="card-x-head"><h5>Activity log</h5></div><div class="card-x-body pt-2"><div class="log-feed" id="log"></div></div></div></div>
</div>
@endsection

@push('scripts')
<script>
const $ = id => document.getElementById(id), U = { mon: '{{ route('admin.monitoring') }}', set: '{{ route('admin.exams.questions') }}', calc: '{{ route('admin.results.calculate') }}', rev: '{{ route('admin.results') }}', pub: '{{ route('admin.results.publish') }}' };
const list = NEET.exams.filter(e => e.status !== 'Draft'), want = new URLSearchParams(location.search).get('id');
let code = list.some(e => e.code === want) ? want : (list.find(e => e.status === 'Live') || list[0]).code;
const ex = () => NEET.exam(code) || (location.href = location.pathname, NEET.exams[0]), names = e => e.batches.map(NEET.batchName).join(', ') || 'Selected students';

function paint() {
  const e = ex(), st = e.status, p = NEET.progress(e), left = NEET.secondsLeft(e), total = e.dur * 60, stage = NEET.stage(e);
  $('statusPill').innerHTML = NEET.pill(st); $('liveBar').hidden = st !== 'Live'; $('liveT').textContent = `${e.title} is LIVE for ${names(e)}`; $('liveC').textContent = NEET.clock(left);
  $('timerLbl').textContent = { Upcoming: 'Duration', Live: 'Time left', Stopped: 'Stopped. Time left' }[st] || 'Closed'; $('bigTimer').textContent = NEET.clock(left); $('timeBar').style.width = (100 - left / total * 100).toFixed(1) + '%';
  $('facts').innerHTML = [['Examination name', NEET.esc(e.title)], ['Assigned batch', names(e)], ['Scheduled date', e.date], ['Start time', NEET.time12(e.from)], ['End time', NEET.time12(e.to)], ['Total students', p.total], ['Students started', p.started], ['Students submitted', p.submitted], ['Status', NEET.pill(st)]].map(([k, v]) => `<dt>${k}</dt><dd>${v}</dd>`).join('');
  $('bStart').disabled = !['Upcoming', 'Stopped'].includes(st); $('bStart').innerHTML = st === 'Stopped' ? '<i class="icon-rotate-cw"></i>RESUME EXAM<small>Continue with the time left</small>' : '<i class="icon-circle-play"></i>START EXAM<small>Open it for the batch</small>';
  $('bStop').disabled = st !== 'Live'; $('bEnd').disabled = !['Live', 'Stopped'].includes(st); $('bPublish').disabled = st !== 'Completed' || stage !== 'Approved';
  const need = st === 'Upcoming' && e.q < 180;
  $('hint').textContent = need ? `Only ${e.q} of 180 questions are selected. Complete the set before you start.` : { Upcoming: 'Press START EXAM when the batch is ready. Students then see the Start button.', Live: 'STOP locks the answers but students stay logged in. END submits every open paper.', Stopped: 'Answers are locked and saved. Resume the examination, or end it.', Completed: { Pending: 'The examination is over. Calculate the marks next.', Calculated: 'Marks are ready. Review and approve them next.', Approved: 'The result is approved. You can publish it.' }[stage], 'Result Published': 'Students can see this result.' }[st];
  const go = need ? ['Select questions', U.set + '?id=' + code] : st === 'Completed' && stage === 'Pending' ? ['Calculate results', U.calc + '?exam=' + code] : st === 'Completed' && stage === 'Calculated' ? ['Review results', U.rev + '?exam=' + code] : null;
  $('next').hidden = !go; if (go) { $('next').textContent = go[0]; $('next').href = go[1]; }
  $('counts').innerHTML = [['Total students', p.total, 'icon-users', 'ico-navy'], ['Writing now', p.writing, 'icon-square-pen', 'ico-blue'], ['Submitted', p.submitted, 'icon-send', 'ico-green'], ['Not started', p.absent, 'icon-user-minus', 'ico-gold']].map(([l, v, i, c]) => `<div class="col-6 col-lg-3"><div class="card-x stat"><span class="ico ${c}"><i class="${i}"></i></span><div><div class="lbl">${l}</div><div class="val">${v}</div></div></div></div>`).join('');
  $('mon').href = U.mon + '?id=' + code;
  $('prog').innerHTML = ['Live', 'Stopped'].includes(st) ? `<div class="mb-3"><div class="d-flex justify-content-between small mb-1"><span>Average questions answered</span><b>${p.avg} / 180</b></div><div class="progress" style="height:8px"><div class="progress-bar bg-teal" style="width:${p.avg / 1.8}%"></div></div></div><div class="row g-3 small">${['Physics', 'Chemistry', 'Botany', 'Zoology'].map((s, i) => `<div class="col-md-3 col-6"><div class="bg-soft rounded-3 p-3"><div class="text-ink-3">${s}</div><b class="fs-5">${p.subs[i].toFixed(1)}</b> <span class="text-ink-3">of 45</span></div></div>`).join('')}</div>` : `<div class="text-center text-ink-3 py-4">${st === 'Upcoming' ? 'Progress shows here after the examination starts.' : `${p.submitted} students submitted. This examination is closed.`}</div>`;
  const now = NEET.activity(code); $('log').innerHTML = now.map(l => `<div class="lf"><time>${new Date(l.at).toLocaleTimeString('en-IN', { hour: '2-digit', minute: '2-digit' })}</time><i class="${l.icon} ${l.cls}"></i><span>${NEET.esc(l.text)}</span></div>`).join('') || '<div class="text-center text-ink-3 py-4">No activity yet</div>';
}
const tell = (icon, tone, title, text) => { const e = ex(); if (e.batches.includes('B02') || (e.people || []).includes('STU26-00142')) NEET.notify('student', icon, tone, title, text); };
const act = (id, ask, run) => $(id).onclick = () => { const o = ask(); o && NEET.confirm(o, () => { run(); paint(); }); };
act('bStart', () => { const e = ex();
  if (e.status === 'Stopped') return { title: 'Resume the examination?', text: `Students continue with <b>${NEET.clock(e.left)}</b> left.`, ok: 'Resume exam', cls: 'btn-gold', icon: 'icon-rotate-cw', iconCls: 'ico-gold' };
  if (e.q < 180) return NEET.toast(`Select ${180 - e.q} more questions first.`, 'err', 'The question set is not complete');
  const busy = NEET.exams.find(x => x.code !== code && x.status === 'Live' && x.batches.some(b => e.batches.includes(b)));
  return { title: 'Start the examination?', text: `<b>${NEET.esc(e.title)}</b> goes LIVE now for ${names(e)}, ${NEET.assigned(e)} students. The timer starts at ${NEET.clock(e.dur * 60)}.${busy ? `<br><br><b>Note:</b> ${NEET.esc(busy.title)} is still LIVE for the same batch.` : ''}`, ok: 'Start exam', cls: 'btn-success', icon: 'icon-circle-play', iconCls: 'ico-green' }; },
  () => { const e = ex(), again = e.status === 'Stopped', secs = again ? e.left : e.dur * 60; NEET.saveExam(code, { status: 'Live', endsAt: Date.now() + secs * 1000, sample: false });
    NEET.log(code, again ? 'icon-rotate-cw' : 'icon-circle-play', 'text-success', `Dr. S. Ramya ${again ? 'resumed' : 'started'} ${e.title}`); tell('icon-radio', 'ico-rose', again ? 'Examination resumed' : 'Examination started', `${e.title} is LIVE. Open it from your dashboard.`); NEET.toast('Students can write it now.', 'ok', 'The examination is LIVE'); });
act('bStop', () => ({ title: 'Stop the examination?', text: 'Answers are locked at once. Saved answers are safe and students stay logged in.', ok: 'Stop exam', cls: 'btn-danger', icon: 'icon-circle-stop', iconCls: 'ico-rose' }),
  () => { const e = ex(); NEET.saveExam(code, { status: 'Stopped', left: NEET.secondsLeft(e), sample: false }); NEET.log(code, 'icon-circle-stop', 'text-danger', `Dr. S. Ramya stopped ${e.title}`); tell('icon-octagon-pause', 'ico-rose', 'Examination stopped', `${e.title} is stopped. Your answers are saved.`); NEET.toast('Answers are locked and saved.', 'warn', 'The examination is stopped'); });
act('bEnd', () => ({ title: 'End the examination?', text: `Every open paper is submitted. ${NEET.progress(ex()).writing} students are writing now. You cannot undo this.`, ok: 'End exam', cls: 'btn-navy', icon: 'icon-flag', iconCls: 'ico-navy' }),
  () => { const e = ex(), n = NEET.progress(e).started; NEET.saveExam(code, { status: 'Completed', left: 0, wrote: n, sample: false }); NEET.log(code, 'icon-flag', 'text-navy', `Dr. S. Ramya ended ${e.title}. ${n} papers submitted`); tell('icon-flag', 'ico-navy', 'Examination ended', `${e.title} is over. The result comes after checking.`); NEET.toast(`${n} papers are submitted. Calculate the marks next.`, 'ok', 'The examination has ended'); });
act('bPublish', () => ({ title: 'Publish the result?', text: `${NEET.sizes(ex()).all} students can see their marks and scorecard. Marks are locked after this.`, ok: 'Publish result', cls: 'btn-gold', icon: 'icon-megaphone', iconCls: 'ico-gold' }), () => { NEET.publish(code); NEET.toast('Students can see their marks and scorecard now.', 'ok', 'Result published'); });
$('reset').onclick = () => NEET.confirm({ title: 'Reset the demo?', text: 'Everything you added or changed in this browser is removed and the sample data comes back. Uploaded PDFs in this browser are removed too.', ok: 'Reset', cls: 'btn-danger', icon: 'icon-rotate-ccw', iconCls: 'ico-rose' }, () => { NEET.resetDemo(); location.href = location.pathname; });
NEET.fill($('selExam'), list.map(e => [e.code, NEET.esc(e.title)])); $('selExam').value = code; $('selExam').onchange = e => { code = e.target.value; paint(); };
paint(); document.addEventListener('neet:state', paint); setInterval(() => { const a = ex().status; NEET.tick(); if (a === 'Live') { const o = document.querySelector('.modal.show'); o ? $('bigTimer').textContent = $('liveC').textContent = NEET.clock(NEET.secondsLeft(ex())) : paint(); } }, 1000);
</script>
@endpush
