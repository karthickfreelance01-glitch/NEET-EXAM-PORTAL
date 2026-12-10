@extends('layouts.student')

@section('title', 'My Examination — Macnus NEET')
@section('page_title', 'My Examination')
@section('crumb', 'Student')

@section('content')
<div class="page-head"><div><h4>My examinations</h4><p>You can see only the examinations assigned to your batch (Batch 02).</p></div></div>
<div class="row g-4">
  <div class="col-md-6 col-xl-4">
    <div class="exam-card">
      <div class="d-flex justify-content-between mb-3"><span class="pill pill-live">LIVE</span><small class="text-ink-3">NMX-02</small></div>
      <h5>NEET Model Examination 02</h5>
      <ul class="meta-list my-3"><li><i class="bi bi-calendar3"></i> Today, 10 Dec 2026</li><li><i class="bi bi-clock"></i> 2:00 PM – 5:20 PM (200 min)</li><li><i class="bi bi-list-ol"></i> 180 questions · 720 marks</li><li><i class="bi bi-people"></i> Batch 02</li></ul>
      <a href="{{ route('exam.live') }}" class="btn btn-navy w-100"><i class="bi bi-play-circle me-1"></i> Start examination</a>
    </div>
  </div>
  <div class="col-md-6 col-xl-4">
    <div class="exam-card">
      <div class="d-flex justify-content-between mb-3"><span class="pill pill-teal pill-dot">Scheduled</span><small class="text-ink-3">NMX-04</small></div>
      <h5>NEET Model Examination 04</h5>
      <ul class="meta-list my-3"><li><i class="bi bi-calendar3"></i> 21 Dec 2026</li><li><i class="bi bi-clock"></i> 2:00 PM – 5:20 PM (200 min)</li><li><i class="bi bi-list-ol"></i> 180 questions · 720 marks</li><li><i class="bi bi-people"></i> Batch 02</li></ul>
      <button class="btn btn-ghost w-100" disabled><i class="bi bi-lock me-1"></i> Opens when the administrator starts it</button>
    </div>
  </div>
  <div class="col-md-6 col-xl-4">
    <div class="exam-card">
      <div class="d-flex justify-content-between mb-3"><span class="pill pill-violet pill-dot">Result published</span><small class="text-ink-3">NMX-03</small></div>
      <h5>NEET Model Examination 03</h5>
      <ul class="meta-list my-3"><li><i class="bi bi-calendar3"></i> 28 Nov 2026</li><li><i class="bi bi-check2-square"></i> Submitted at 5:02 PM</li><li><i class="bi bi-award"></i> Score 579 / 720 · Rank 3</li><li><i class="bi bi-people"></i> Batch 03</li></ul>
      <div class="d-flex gap-2"><a href="{{ route('student.results') }}" class="btn btn-light-navy flex-fill">View result</a><a href="{{ route('scorecard') }}" class="btn btn-ghost"><i class="bi bi-download"></i></a></div>
    </div>
  </div>
</div>
@endsection
