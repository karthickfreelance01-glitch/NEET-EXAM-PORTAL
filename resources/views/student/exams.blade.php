@extends('layouts.student')

@section('title', 'My Examinations — TESTIFY')
@section('page_title', 'My Examinations')
@section('crumb', 'Student')

@section('content')
<div class="page-head"><div><h4>My examinations</h4><p>Only examinations assigned to you or to Batch 02 are listed.</p></div>
  <ul class="nav nav-tabs-x" id="tabs"></ul></div>
<div class="row g-4" id="cards"></div>

<div class="card-x mt-4"><div class="card-x-head"><h6>What each status means</h6></div><div class="card-x-body"><div class="row g-3" id="legend"></div></div></div>

<div class="modal fade" id="mView" tabindex="-1"><div class="modal-dialog modal-dialog-centered"><div class="modal-content">
  <div class="modal-header"><h5 class="modal-title" id="vT"></h5><button class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button></div>
  <div class="modal-body"><dl class="kv mb-3" id="vB"></dl><div class="bg-soft rounded-3 p-3 small text-ink-2" id="vN"></div></div>
  <div class="modal-footer"><button class="btn btn-ghost" data-bs-dismiss="modal">Close</button><a href="{{ route('student.instructions') }}" class="btn btn-light-navy">Read instructions</a></div>
</div></div></div>
@endsection

@push('scripts')
<script>
const U = { live: '{{ route('exam.live') }}', res: '{{ route('student.results') }}' }, $ = id => document.getElementById(id);
const NOTE = { Upcoming: 'Scheduled. The date has not come yet.', Waiting: 'It is time. The administrator will start it soon.', Live: 'Open now. You can write it.', Stopped: 'Paused by the administrator. Your answers are saved.', Submitted: 'Your answers are recorded.', Completed: 'The examination has ended. The result is being checked.', 'Result Published': 'Your marks and scorecard are ready.' };
const GROUP = { All: null, Upcoming: ['Upcoming', 'Waiting'], Live: ['Live', 'Stopped'], Completed: ['Submitted', 'Completed', 'Result Published'] }, ORDER = ['Live', 'Stopped', 'Waiting', 'Upcoming', 'Submitted', 'Completed', 'Result Published'];
let tab = 'All';
const button = e => e.st === 'Live' ? `<a href="${U.live}?id=${e.code}" class="btn btn-gold w-100">Start examination</a>` : e.st === 'Result Published' ? `<a href="${U.res}?exam=${e.code}" class="btn btn-navy w-100">View result</a>` : `<button class="btn btn-outline-navy w-100" onclick="view('${e.code}')">View details</button>`;
function draw() {
  const mine = NEET.myExams().map(e => ({ ...e, st: NEET.studentStatus(e) })).sort((a, b) => ORDER.indexOf(a.st) - ORDER.indexOf(b.st) || a.iso.localeCompare(b.iso)), inTab = t => mine.filter(e => !GROUP[t] || GROUP[t].includes(e.st));
  $('tabs').innerHTML = Object.keys(GROUP).map(t => `<li class="nav-item"><button class="nav-link ${t === tab ? 'active' : ''}" data-t="${t}">${t} <span class="pill pill-gray ms-1">${inTab(t).length}</span></button></li>`).join('');
  $('tabs').querySelectorAll('button').forEach(b => b.onclick = () => { tab = b.dataset.t; draw(); });
  $('cards').innerHTML = inTab(tab).map(e => `<div class="col-md-6 col-xl-4"><div class="exam-card card-hover d-flex flex-column ${e.st === 'Live' ? 'is-live' : ''}"><div class="d-flex justify-content-between align-items-center mb-3">${NEET.pill(e.st)}<small class="text-ink-3">${e.code}</small></div><h5>${NEET.esc(e.title)}</h5>
    <div class="fact-list"><div><span>Examination date</span><b>${e.date}, ${NEET.time12(e.from)}</b></div><div><span>Duration</span><b>${e.dur} minutes</b></div><div><span>Total questions</span><b>${e.q}</b></div><div><span>Total marks</span><b>${e.marks}</b></div></div>
    <p class="small text-ink-2 mb-3">${NOTE[e.st]}</p><div class="mt-auto">${button(e)}</div></div></div>`).join('') || '<div class="col-12"><div class="card-x empty"><i class="icon-notebook-text"></i><p class="mt-2 mb-0">No examinations here.</p></div></div>';
}
window.view = c => { const e = NEET.exam(c), st = NEET.studentStatus(e); $('vT').textContent = e.title;
  $('vB').innerHTML = [['Status', NEET.pill(st)], ['Date', e.date], ['Time', `${NEET.time12(e.from)} – ${NEET.time12(e.to)}`], ['Duration', e.dur + ' minutes'], ['Questions', e.q], ['Total marks', e.marks], ['Marking', `+${e.pos} correct, −${e.neg} incorrect`], ['Subjects', 'Physics 45, Chemistry 45, Biology 90']].concat(NEET.submitted(c) ? [['Submitted', new Date(NEET.submitted(c)).toLocaleString('en-IN', { dateStyle: 'medium', timeStyle: 'short' })]] : []).map(([k, v]) => `<dt>${k}</dt><dd>${v}</dd>`).join('');
  $('vN').textContent = ['Upcoming', 'Waiting'].includes(st) ? 'The Start button opens here and on your dashboard when the administrator starts this examination.' : NOTE[st];
  bootstrap.Modal.getOrCreateInstance($('mView')).show(); };
$('legend').innerHTML = Object.entries(NOTE).map(([s, t]) => `<div class="col-md-6 col-xl-4 d-flex gap-2 align-items-start small"><span style="min-width:118px">${NEET.pill(s)}</span><span class="text-ink-2">${t}</span></div>`).join('');
draw(); document.addEventListener('neet:state', draw); setInterval(() => { const n = NEET.exams.map(e => e.status).join(); NEET.tick(); if (n !== NEET.exams.map(e => e.status).join()) draw(); }, 2000);
document.addEventListener('neet:ready', () => { const id = new URLSearchParams(location.search).get('id'); if (NEET.myExams().some(e => e.code === id)) view(id); });
</script>
@endpush
