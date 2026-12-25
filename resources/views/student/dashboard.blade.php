@extends('layouts.student')

@section('title', 'Student Dashboard — TESTIFY')
@section('page_title', 'Dashboard')
@section('crumb', 'Student')

@section('content')
<div id="banner"></div>

<div class="stat5 mb-4" id="stats"></div>

<div class="row g-4">
  <div class="col-xl-8">
    <div class="welcome mb-4">
      <div class="position-relative" style="z-index:1">
        <div class="d-flex align-items-center gap-3 mb-3">
          <span class="avatar avatar-lg" style="background:rgba(255,255,255,.15);border:2px solid rgba(255,255,255,.3)">AK</span>
          <div><small style="color:#C9D5E6">Welcome back,</small><h3 class="mb-0">Aarav Krishnan</h3></div>
        </div>
        <div class="row g-3">
          <div class="col-6 col-md"><div class="k">Student ID</div><div class="v">STU26-00142</div></div>
          <div class="col-6 col-md"><div class="k">Application No.</div><div class="v">NMX26-00142</div></div>
          <div class="col-6 col-md"><div class="k">Payment</div><div class="v"><i class="icon-badge-check text-info"></i> PAID</div></div>
          <div class="col-6 col-md"><div class="k">Batch</div><div class="v">Batch 02</div></div>
        </div>
      </div>
    </div>

    <div class="card-x mb-4">
      <div class="card-x-head"><h5>Scheduled examinations</h5><a href="{{ route('student.exams') }}" class="small fw-600">View all</a></div>
      <div class="table-responsive">
        <table class="table table-x">
          <thead><tr><th>Examination</th><th>Date and time</th><th>Status</th><th class="text-end">Action</th></tr></thead>
          <tbody id="sched"></tbody>
        </table>
      </div>
    </div>

    <div class="card-x">
      <div class="card-x-head"><h5>Previous examination history</h5><a href="{{ route('student.results') }}" class="small fw-600">All results</a></div>
      <div class="card-x-body">
        <div class="d-flex flex-wrap gap-4 align-items-center">
          <div class="flex-grow-1">
            <div class="d-flex justify-content-between mb-1"><b>NEET Model Examination 01</b><span class="pill pill-violet pill-dot">Result published</span></div>
            <small class="text-ink-3">12 Dec 2026 · Batch 02 · Rank 3 of 121</small>
            <div class="row g-3 mt-2 small">
              <div class="col-6 col-md-3"><div class="text-ink-3">Physics</div><b>121</b>/180<div class="progress mt-1" style="height:5px"><div class="progress-bar bg-navy-grad" style="width:67%"></div></div></div>
              <div class="col-6 col-md-3"><div class="text-ink-3">Chemistry</div><b>140</b>/180<div class="progress mt-1" style="height:5px"><div class="progress-bar bg-teal" style="width:78%"></div></div></div>
              <div class="col-6 col-md-3"><div class="text-ink-3">Botany</div><b>161</b>/180<div class="progress mt-1" style="height:5px"><div class="progress-bar bg-success" style="width:89%"></div></div></div>
              <div class="col-6 col-md-3"><div class="text-ink-3">Zoology</div><b>157</b>/180<div class="progress mt-1" style="height:5px"><div class="progress-bar" style="width:87%;background:var(--violet)"></div></div></div>
            </div>
          </div>
          <div class="text-center px-3">
            <div class="font-head fw-800 text-navy" style="font-size:2.4rem;line-height:1">579</div><small class="text-ink-3">out of 720</small>
            <div class="mt-2"><a href="{{ route('scorecard') }}" class="btn btn-light-navy btn-sm"><i class="icon-download"></i> Scorecard</a></div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="col-xl-4">
    <div class="card-x mb-4">
      <div class="card-x-head"><h6>My profile</h6><a href="{{ route('student.profile') }}" class="small fw-600">Edit</a></div>
      <div class="card-x-body">
        <dl class="kv" style="grid-template-columns:110px 1fr">
          <dt>Email</dt><dd class="text-truncate">aarav.k@gmail.com</dd>
          <dt>Mobile</dt><dd>+91 98431 22014</dd>
          <dt>Category</dt><dd>OBC-NCL</dd>
          <dt>DOB</dt><dd>22 Mar 2008</dd>
          <dt>City</dt><dd>Erode, TN</dd>
        </dl>
      </div>
    </div>
    <div class="card-x mb-4">
      <div class="card-x-head"><h6>Notifications</h6><a href="{{ route('student.notifications') }}" class="small fw-600">All</a></div>
      <div class="card-x-body">
        <ul class="timeline mb-0">
          <li class="t-rose"><b>Examination started</b><div class="text-ink-3 small">Model Exam 02 is now live · just now</div></li>
          <li class="t-teal"><b>Examination scheduled</b><div class="text-ink-3 small">Model Exam 04 on 17 Jan · 1 hr ago</div></li>
          <li><b>Result published</b><div class="text-ink-3 small">Model Exam 01 · 14 Dec</div></li>
          <li class="t-gold"><b>Payment successful</b><div class="text-ink-3 small">₹1,499 · INV-2026-0142</div></li>
        </ul>
      </div>
    </div>
    <div class="card-x card-x-body">
      <h6 class="mb-3">Before you start</h6>
      <ul class="small text-ink-2 ps-3 mb-3 d-grid gap-2">
        <li>Use a stable internet connection and a charged device.</li>
        <li>The timer runs on the server. Refreshing the page does not pause it.</li>
        <li>Each answer saves automatically when you select it.</li>
        <li>+4 for each correct answer, −1 for each incorrect answer.</li>
      </ul>
      <a href="{{ route('student.instructions') }}" class="btn btn-ghost btn-sm w-100">Read full instructions</a>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
const U = { live: '{{ route('exam.live') }}', exams: '{{ route('student.exams') }}', res: '{{ route('student.results') }}' };
function draw() {
  const mine = NEET.myExams().map(e => ({ ...e, st: NEET.studentStatus(e) })), n = (...s) => mine.filter(e => s.includes(e.st)).length;
  const live = mine.find(e => e.st === 'Live'), stop = mine.find(e => e.st === 'Stopped');
  document.getElementById('banner').innerHTML = live ? `<div class="live-banner mb-4"><span class="overlay-ico ico-rose m-0" style="width:56px;height:56px;font-size:1.5rem"><i class="icon-radio"></i></span><div class="flex-grow-1"><span class="pill pill-live mb-1">LIVE</span><h5 class="mb-0">${NEET.esc(live.title)}</h5><small class="text-ink-2">180 questions, ${live.marks} marks</small></div><div class="text-center"><small class="text-ink-3">Time left</small><div class="font-head fw-700 fs-4 text-navy" id="cd" style="font-variant-numeric:tabular-nums">${NEET.clock(NEET.secondsLeft(live))}</div></div><a href="${U.live}?id=${live.code}" class="btn btn-gold btn-lg">Start examination</a></div>`
    : stop ? `<div class="live-banner mb-4"><div class="flex-grow-1"><b>${NEET.esc(stop.title)} is stopped</b><div class="small text-ink-2">Your saved answers are safe. Continue when the administrator resumes it.</div></div>${NEET.pill('Stopped')}</div>` : '';
  document.getElementById('stats').innerHTML = [['Registration status', 'Confirmed', 'icon-clipboard-check', 'ico-green'], ['Payment status', 'Paid', 'icon-badge-check', 'ico-green'], ['Upcoming exams', n('Upcoming', 'Waiting'), 'icon-calendar-days', 'ico-blue'], ['Completed exams', n('Submitted', 'Completed', 'Result Published'), 'icon-circle-check', 'ico-navy'], ['Published results', n('Result Published'), 'icon-trophy', 'ico-gold']].map(([l, v, i, t]) => `<div class="card-x stat card-hover"><span class="ico ${t}"><i class="${i}"></i></span><div><div class="lbl">${l}</div><div class="val">${v}</div></div></div>`).join('');
  document.getElementById('sched').innerHTML = mine.filter(e => ['Live', 'Stopped', 'Waiting', 'Upcoming', 'Submitted'].includes(e.st)).map(e => `<tr><td class="t-strong">${NEET.esc(e.title)}</td><td>${e.date}, ${NEET.time12(e.from)}</td><td>${NEET.pill(e.st)}</td><td class="text-end">${e.st === 'Live' ? `<a href="${U.live}?id=${e.code}" class="btn btn-navy btn-sm">Start examination</a>` : `<a href="${U.exams}?id=${e.code}" class="btn btn-ghost btn-sm">View details</a>`}</td></tr>`).join('') || '<tr><td colspan="4" class="text-center text-ink-3 py-4">No examination is scheduled for you now.</td></tr>';
}
draw(); document.addEventListener('neet:state', draw);
setInterval(() => { const live = NEET.myExams().find(e => NEET.studentStatus(e) === 'Live'), cd = document.getElementById('cd'); NEET.tick(); if (live && cd) cd.textContent = NEET.clock(NEET.secondsLeft(live)); if (!live && cd) draw(); }, 1000);
</script>
@endpush
