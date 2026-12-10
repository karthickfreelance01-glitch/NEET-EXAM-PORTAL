@extends('layouts.student')

@section('title', 'Student Dashboard — Macnus NEET')
@section('page_title', 'Dashboard')
@section('crumb', 'Student')

@section('content')
<!-- Live exam banner -->
<div class="live-banner mb-4 fade-up">
  <span class="overlay-ico ico-rose m-0" style="width:56px;height:56px;font-size:1.5rem"><i class="bi bi-broadcast"></i></span>
  <div class="flex-grow-1">
    <div class="d-flex align-items-center gap-2 mb-1"><span class="pill pill-live">LIVE NOW</span><small class="text-ink-3">Started by the administrator at 2:00 PM</small></div>
    <h5 class="mb-0">NEET Model Examination 02 — Batch 02</h5>
    <small class="text-ink-2">180 questions · 720 marks · Time left on the server clock:</small>
  </div>
  <div class="countdown" id="liveCd"><div><b id="lh">02</b><small>Hrs</small></div><div><b id="lm">41</b><small>Min</small></div><div><b id="ls">18</b><small>Sec</small></div></div>
  <a href="{{ route('exam.live') }}" class="btn btn-navy btn-lg"><i class="bi bi-play-circle me-1"></i> Start examination</a>
</div>

<div class="row g-4">
  <div class="col-xl-8">
    <div class="welcome mb-4">
      <div class="position-relative" style="z-index:1">
        <div class="d-flex align-items-center gap-3 mb-3">
          <span class="avatar avatar-lg" style="background:rgba(255,255,255,.15);border:2px solid rgba(255,255,255,.3)">AK</span>
          <div><small style="color:#b9c8e8">Good afternoon,</small><h3 class="mb-0">Aarav Krishnan</h3></div>
        </div>
        <div class="row g-3">
          <div class="col-6 col-md-3"><div class="k">Registration No.</div><div class="v">NMX26-00142</div></div>
          <div class="col-6 col-md-3"><div class="k">Assigned batch</div><div class="v">Batch 02</div></div>
          <div class="col-6 col-md-3"><div class="k">Payment</div><div class="v"><i class="bi bi-patch-check-fill text-info"></i> Paid</div></div>
          <div class="col-6 col-md-3"><div class="k">Plan</div><div class="v">Model Exam Series</div></div>
        </div>
      </div>
    </div>

    <div class="row g-3 mb-4">
      <div class="col-sm-6 col-lg-3"><div class="card-x stat"><span class="ico ico-navy"><i class="bi bi-journal-check"></i></span><div><div class="lbl">Exams taken</div><div class="val">1</div><small class="text-ink-3">of 3 in series</small></div></div></div>
      <div class="col-sm-6 col-lg-3"><div class="card-x stat"><span class="ico ico-teal"><i class="bi bi-graph-up-arrow"></i></span><div><div class="lbl">Best score</div><div class="val">579</div><small class="text-ink-3">out of 720</small></div></div></div>
      <div class="col-sm-6 col-lg-3"><div class="card-x stat"><span class="ico ico-violet"><i class="bi bi-trophy"></i></span><div><div class="lbl">Best rank</div><div class="val">#3</div><small class="text-ink-3">Model Exam 03</small></div></div></div>
      <div class="col-sm-6 col-lg-3"><div class="card-x stat"><span class="ico ico-gold"><i class="bi bi-bullseye"></i></span><div><div class="lbl">Accuracy</div><div class="val">85.8%</div><small class="text-ink-3">last exam</small></div></div></div>
    </div>

    <div class="card-x mb-4">
      <div class="card-x-head"><h5>Upcoming examinations</h5><a href="{{ route('student.exams') }}" class="small fw-600">View all</a></div>
      <div class="table-responsive">
        <table class="table table-x">
          <thead><tr><th>Examination</th><th>Batch</th><th>Date & time</th><th>Status</th><th></th></tr></thead>
          <tbody>
            <tr><td class="t-strong">NEET Model Examination 02</td><td>Batch 02</td><td>Today · 2:00 PM – 5:20 PM</td><td><span class="pill pill-live">LIVE</span></td><td class="text-end"><a href="{{ route('exam.live') }}" class="btn btn-navy btn-sm">Enter</a></td></tr>
            <tr><td class="t-strong">NEET Model Examination 04</td><td>Batch 02</td><td>21 Dec 2026 · 2:00 PM</td><td><span class="pill pill-teal pill-dot">Scheduled</span></td><td class="text-end"><a href="{{ route('student.instructions') }}" class="btn btn-ghost btn-sm">Instructions</a></td></tr>
            <tr><td class="t-strong">NEET Grand Test — Full Syllabus</td><td>Batch 02</td><td>04 Jan 2027 · 10:00 AM</td><td><span class="pill pill-gray pill-dot">Not yet open</span></td><td class="text-end"><button class="btn btn-ghost btn-sm" disabled>Locked</button></td></tr>
          </tbody>
        </table>
      </div>
    </div>

    <div class="card-x">
      <div class="card-x-head"><h5>Previous examination history</h5><a href="{{ route('student.results') }}" class="small fw-600">All results</a></div>
      <div class="card-x-body">
        <div class="d-flex flex-wrap gap-4 align-items-center">
          <div class="flex-grow-1">
            <div class="d-flex justify-content-between mb-1"><b>NEET Model Examination 03</b><span class="pill pill-violet pill-dot">Result published</span></div>
            <small class="text-ink-3">28 Nov 2026 · Batch 03 · Rank 3 of 121</small>
            <div class="row g-3 mt-2 small">
              <div class="col-6 col-md-3"><div class="text-ink-3">Physics</div><b>121</b>/180<div class="progress mt-1" style="height:5px"><div class="progress-bar bg-navy-grad" style="width:67%"></div></div></div>
              <div class="col-6 col-md-3"><div class="text-ink-3">Chemistry</div><b>140</b>/180<div class="progress mt-1" style="height:5px"><div class="progress-bar bg-teal" style="width:78%"></div></div></div>
              <div class="col-6 col-md-3"><div class="text-ink-3">Botany</div><b>161</b>/180<div class="progress mt-1" style="height:5px"><div class="progress-bar bg-success" style="width:89%"></div></div></div>
              <div class="col-6 col-md-3"><div class="text-ink-3">Zoology</div><b>157</b>/180<div class="progress mt-1" style="height:5px"><div class="progress-bar" style="width:87%;background:var(--violet)"></div></div></div>
            </div>
          </div>
          <div class="text-center px-3">
            <div class="font-head fw-800 text-navy" style="font-size:2.4rem;line-height:1">579</div><small class="text-ink-3">out of 720</small>
            <div class="mt-2"><a href="{{ route('scorecard') }}" class="btn btn-light-navy btn-sm"><i class="bi bi-download"></i> Scorecard</a></div>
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
          <li class="t-teal"><b>Examination scheduled</b><div class="text-ink-3 small">Model Exam 04 on 21 Dec · 1 hr ago</div></li>
          <li><b>Result published</b><div class="text-ink-3 small">Model Exam 03 · 30 Nov</div></li>
          <li class="t-gold"><b>Payment successful</b><div class="text-ink-3 small">₹1,499 · INV-2026-0142</div></li>
        </ul>
      </div>
    </div>
    <div class="card-x card-x-body">
      <h6 class="mb-3"><i class="bi bi-info-circle text-navy me-1"></i> Before you start</h6>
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
let left = 2*3600 + 41*60 + 18;
setInterval(() => { left = Math.max(0,left-1); const p = n => String(n).padStart(2,'0');
  lh.textContent = p(Math.floor(left/3600)); lm.textContent = p(Math.floor(left%3600/60)); ls.textContent = p(left%60); }, 1000);
setTimeout(() => NEET.toast('NEET Model Examination 02 is now LIVE for Batch 02. You can start now.', 'info', 'Examination started'), 900);
</script>
@endpush
