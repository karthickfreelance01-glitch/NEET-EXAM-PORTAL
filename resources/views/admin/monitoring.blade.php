@extends('layouts.admin')

@section('title', 'Exam Monitoring — TESTIFY Admin')
@section('page_title', 'Exam Monitoring')
@section('crumb', 'Exam Management')

@section('content')
<div class="page-head"><div><h4 id="ttl"></h4><p id="sub"></p></div>
  <div class="d-flex gap-2 flex-wrap"><select class="form-select" id="ex" style="width:auto" aria-label="Examination"></select><a class="btn btn-navy" id="ctl">Exam control</a></div></div>
<div class="stat-row mb-4" id="stats"></div>
<div class="card-x">
  <div class="card-x-head"><div class="toolbar flex-grow-1"><div class="search-box" style="min-width:240px"><i class="icon-search"></i><input class="form-control form-control-sm" id="q" placeholder="Search a student" aria-label="Search a student"></div>
    <select class="form-select form-select-sm" style="width:auto" id="fs" aria-label="State"><option value="">All states</option><option>Attempting</option><option>Submitted</option><option>Disconnected</option><option>Not Started</option></select></div></div>
  <div class="table-responsive"><table class="table table-x" id="tbl"><thead><tr><th>Student</th><th>State</th><th>Started at</th><th>Answered</th><th>Review</th><th>Not answered</th><th style="width:18%">Progress</th><th>Warning</th></tr></thead><tbody></tbody></table></div>
  <div class="card-x-body border-top d-flex justify-content-between align-items-center flex-wrap gap-2 py-3" id="pager"></div>
</div>
@endsection

@push('scripts')
<script>
const $ = id => document.getElementById(id), want = new URLSearchParams(location.search).get('id'), KIND = ['Attempting', 'Submitted', 'Attempting', 'Attempting', 'Attempting', 'Disconnected', 'Attempting', 'Attempting'];
const time = t => new Date(t).toLocaleTimeString('en-IN', { hour: '2-digit', minute: '2-digit' });
const table = NEET.table({ body: '#tbl tbody', foot: '#pager', noun: 'sample students', empty: 'No student here.', row: r => `<tr><td><div class="user-cell">${NEET.avatar(r.s.name)}<div class="t-strong">${NEET.esc(r.s.name)}<small>${r.s.sid}</small></div></div></td><td>${NEET.pill(r.st)}</td><td>${r.at ? time(r.at) : '—'}</td><td class="t-strong text-success">${r.ans}</td><td style="color:var(--violet)">${r.rev}</td><td>${180 - r.ans}</td><td><div class="d-flex align-items-center gap-2"><div class="progress flex-grow-1" style="height:7px"><div class="progress-bar ${r.st === 'Submitted' ? 'bg-success' : 'bg-navy-grad'}" style="width:${r.ans / 1.8}%"></div></div><small class="text-ink-3">${Math.round(r.ans / 1.8)}%</small></div></td><td>${r.warn ? '<span class="pill pill-gold">Tab switch</span>' : '—'}</td></tr>` });
/* The signed-in sample student (Aarav) shows the real answers given on the examination page in this browser */
function mine(e) { try { const a = JSON.parse(localStorage.getItem('testify.answers.' + e.code)); return a && { ans: a.state.filter(x => x.ans !== null).length, rev: a.state.filter(x => x.rev).length }; } catch (x) { return null; } }
function rows(e) {
  const on = ['Live', 'Stopped'].includes(e.status), over = ['Completed', 'Result Published'].includes(e.status), sec = on ? e.dur * 60 - NEET.secondsLeft(e) : 0;
  return NEET.students.filter(s => s.pay === 'Paid' && (e.batches.includes(s.batch) || (e.people || []).includes(s.sid))).map((s, i) => {
    if (s.sid === 'STU26-00142' && !over) { const m = mine(e), done = NEET.submitted(e.code); return { s, st: done ? 'Submitted' : on && m ? 'Attempting' : 'Not Started', at: on && m ? Date.now() - sec * 1000 : null, ans: m ? m.ans : 0, rev: m ? m.rev : 0 }; }
    const st = over ? 'Submitted' : !on ? 'Not Started' : KIND[i % 8] === 'Submitted' && sec < 900 ? 'Attempting' : KIND[i % 8], r = over && NEET.resultsFor(e.code).find(x => x.reg === s.reg);
    return { s, st, at: on && st !== 'Not Started' ? Date.now() - sec * 1000 + i * 9000 : null, ans: r ? r.correct + r.wrong : st === 'Not Started' ? 0 : st === 'Submitted' ? 158 + i : Math.min(180, Math.floor(sec / 60 * (.85 + i * .06))), rev: !on || st === 'Not Started' ? 0 : i % 5, warn: s.sid === 'STU26-00132' && on }; });
}
function draw() {
  NEET.tick(); const e = NEET.exam($('ex').value) || (location.href = location.pathname, NEET.exams[0]), p = NEET.progress(e), t = $('q').value.toLowerCase();
  $('ttl').innerHTML = `${NEET.esc(e.title)} <span class="ms-1 align-middle fs-6">${NEET.pill(e.status)}</span>`; $('ctl').href = '{{ route('admin.live-control') }}?id=' + e.code;
  $('sub').textContent = `${e.batches.map(NEET.batchName).join(', ')}. ${e.status === 'Live' ? `${NEET.clock(NEET.secondsLeft(e))} left. Updates every 3 seconds.` : e.status === 'Stopped' ? 'Stopped by the administrator.' : e.status === 'Upcoming' ? `Starts on ${e.date}.` : 'This examination is closed.'}`;
  $('stats').innerHTML = [['Total', p.total, 'icon-users', 'ico-navy'], ['Started', p.started, 'icon-log-in', 'ico-blue'], ['Writing', p.writing, 'icon-square-pen', 'ico-gold'], ['Submitted', p.submitted, 'icon-send', 'ico-green'], ['Not started', p.absent, 'icon-user-minus', 'ico-rose']].map(([l, v, i, c]) => `<div class="card-x stat"><span class="ico ${c}"><i class="${i}"></i></span><div><div class="lbl">${l}</div><div class="val">${v}</div></div></div>`).join('');
  table.show(rows(e).filter(r => (!$('fs').value || r.st === $('fs').value) && (!t || (r.s.name + r.s.sid + r.s.reg).toLowerCase().includes(t))), true);
}
const list = NEET.exams.filter(e => e.status !== 'Draft'); NEET.fill($('ex'), list.map(e => [e.code, NEET.esc(e.title)])); $('ex').value = list.some(e => e.code === want) ? want : (list.find(e => e.status === 'Live') || list[0]).code;
$('ex').onchange = $('fs').onchange = $('q').oninput = draw; draw(); setInterval(draw, 3000); document.addEventListener('neet:state', draw); window.addEventListener('storage', draw);
</script>
@endpush
