@extends('layouts.student')

@section('title', 'My Results — Macnus NEET')
@section('page_title', 'My Results')
@section('crumb', 'Student')

@section('content')
<div class="page-head"><div><h4>NEET Model Examination 03</h4><p>Batch 03 · Held on 28 Nov 2026 · Result declared on 30 Nov 2026</p></div>
  <div class="d-flex gap-2"><select class="form-select form-select-sm" style="width:auto"><option>Model Examination 03</option><option disabled>Model Examination 02 — result not yet published</option></select><a href="{{ route('scorecard') }}" class="btn btn-navy btn-sm"><i class="bi bi-download me-1"></i> Download scorecard</a></div></div>

<div class="row g-4 mb-4">
  <div class="col-lg-4">
    <div class="card-x p-4 text-center h-100">
      <div style="position:relative;width:180px;height:180px;margin:0 auto"><canvas id="ring" width="180" height="180"></canvas>
        <div style="position:absolute;inset:0;display:grid;place-items:center"><div><div class="font-head fw-800 text-navy" style="font-size:2.4rem;line-height:1">579</div><small class="text-ink-3">out of 720</small></div></div></div>
      <div class="d-flex justify-content-center gap-2 mt-3"><span class="pill pill-green">Qualified</span><span class="pill pill-navy">80.42%</span></div>
    </div>
  </div>
  <div class="col-lg-8">
    <div class="row g-3 h-100">
      <div class="col-sm-6"><div class="card-x stat h-100"><span class="ico ico-violet"><i class="bi bi-trophy"></i></span><div><div class="lbl">Overall rank</div><div class="val">3 <small class="fs-6 text-ink-3">/ 449</small></div></div></div></div>
      <div class="col-sm-6"><div class="card-x stat h-100"><span class="ico ico-navy"><i class="bi bi-people"></i></span><div><div class="lbl">Batch rank</div><div class="val">3 <small class="fs-6 text-ink-3">/ 121</small></div></div></div></div>
      <div class="col-sm-6"><div class="card-x stat h-100"><span class="ico ico-teal"><i class="bi bi-award"></i></span><div><div class="lbl">Category rank (OBC-NCL)</div><div class="val">1</div></div></div></div>
      <div class="col-sm-6"><div class="card-x stat h-100"><span class="ico ico-gold"><i class="bi bi-percent"></i></span><div><div class="lbl">Overall percentile</div><div class="val">98.35</div></div></div></div>
    </div>
  </div>
</div>

<div class="card-x">
  <div class="card-x-head"><h5>Subject-wise performance</h5></div>
  <div class="table-responsive">
    <table class="table table-x">
      <thead><tr><th>Subject</th><th class="text-center">Attempted</th><th class="text-center">Correct</th><th class="text-center">Incorrect</th><th class="text-center">+ Marks</th><th class="text-center">− Marks</th><th class="text-center">Score</th><th style="width:20%">Performance</th></tr></thead>
      <tbody>
        <tr><td class="t-strong">Physics</td><td class="text-center">44</td><td class="text-center">33</td><td class="text-center">11</td><td class="text-center text-success">+132</td><td class="text-center text-danger">−11</td><td class="text-center t-strong">121 / 180</td><td><div class="progress" style="height:8px"><div class="progress-bar bg-navy-grad" style="width:67%"></div></div></td></tr>
        <tr><td class="t-strong">Chemistry</td><td class="text-center">45</td><td class="text-center">37</td><td class="text-center">8</td><td class="text-center text-success">+148</td><td class="text-center text-danger">−8</td><td class="text-center t-strong">140 / 180</td><td><div class="progress" style="height:8px"><div class="progress-bar bg-teal" style="width:78%"></div></div></td></tr>
        <tr><td class="t-strong">Biology (Botany)</td><td class="text-center">44</td><td class="text-center">41</td><td class="text-center">3</td><td class="text-center text-success">+164</td><td class="text-center text-danger">−3</td><td class="text-center t-strong">161 / 180</td><td><div class="progress" style="height:8px"><div class="progress-bar bg-success" style="width:89%"></div></div></td></tr>
        <tr><td class="t-strong">Biology (Zoology)</td><td class="text-center">43</td><td class="text-center">40</td><td class="text-center">3</td><td class="text-center text-success">+160</td><td class="text-center text-danger">−3</td><td class="text-center t-strong">157 / 180</td><td><div class="progress" style="height:8px"><div class="progress-bar" style="width:87%;background:var(--violet)"></div></div></td></tr>
        <tr class="fw-700"><td class="t-strong">Total</td><td class="text-center t-strong">176</td><td class="text-center t-strong">151</td><td class="text-center t-strong">25</td><td class="text-center text-success">+604</td><td class="text-center text-danger">−25</td><td class="text-center t-strong">579 / 720</td><td></td></tr>
      </tbody>
    </table>
  </div>
</div>
@endsection

@push('scripts')
<script>
const c = ring.getContext('2d'), p = 579/720;
c.lineWidth = 14; c.lineCap = 'round';
c.strokeStyle = '#edf0f6'; c.beginPath(); c.arc(90,90,76,0,Math.PI*2); c.stroke();
const g = c.createLinearGradient(0,0,180,180); g.addColorStop(0,'#123274'); g.addColorStop(1,'#0fa89a');
c.strokeStyle = g; c.beginPath(); c.arc(90,90,76,-Math.PI/2,-Math.PI/2 + Math.PI*2*p); c.stroke();
</script>
@endpush
