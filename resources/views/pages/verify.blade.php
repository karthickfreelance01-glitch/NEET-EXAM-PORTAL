@extends('layouts.app')

@section('title', 'Verify Scorecard — Macnus NEET Model Examination')
@section('body_class', 'bg-soft')

@section('body')
<nav class="navbar site-nav py-2"><div class="container"><a href="{{ route('home') }}" class="brand"><span class="brand-mark"><i class="bi bi-heart-pulse"></i></span><span>Macnus NEET<small>Model Examination</small></span></a><a href="{{ route('home') }}" class="btn btn-ghost btn-sm">Home</a></div></nav>
<div class="container py-5" style="max-width:720px">
  <div class="text-center mb-4"><h2 class="fw-800">Verify a scorecard</h2><p class="text-ink-2">Scan the QR code on a scorecard, or enter its scorecard number below.</p></div>
  <form class="card-x card-x-body mb-4" id="vf">
    <div class="input-group input-group-lg"><span class="input-group-text"><i class="bi bi-upc-scan"></i></span><input class="form-control" id="scn" value="SC-NMX03-B03-000142" required><button class="btn btn-navy">Verify</button></div>
  </form>
  <div class="card-x d-none fade-up" id="vres">
    <div class="card-x-head" style="background:var(--green-soft)"><h5 class="text-success"><i class="bi bi-patch-check-fill me-2"></i>Genuine scorecard</h5><span class="pill pill-green">Verified</span></div>
    <div class="card-x-body"><dl class="kv mb-0">
      <dt>Scorecard No.</dt><dd>SC-NMX03-B03-000142</dd><dt>Candidate</dt><dd>Aarav Krishnan</dd><dt>Roll No.</dt><dd>2603B03142</dd>
      <dt>Examination</dt><dd>NEET Model Examination 03</dd><dt>Batch</dt><dd>Batch 03</dd><dt>Total marks</dt><dd>579 / 720</dd>
      <dt>Rank</dt><dd>3 (Batch) · 3 (Overall)</dd><dt>Declared on</dt><dd>30 Nov 2026</dd></dl></div>
  </div>
</div>
@endsection

@push('scripts')
<script>
vf.onsubmit = e => { e.preventDefault(); vres.classList.remove('d-none'); };
</script>
@endpush
