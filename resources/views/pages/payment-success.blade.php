@extends('layouts.app')

@section('title', 'Payment Successful — Macnus NEET Model Examination')
@section('body_class', 'bg-soft')

@section('body')
<nav class="navbar site-nav py-2"><div class="container"><a href="{{ route('home') }}" class="brand"><span class="brand-mark"><i class="bi bi-heart-pulse"></i></span><span>Macnus NEET<small>Model Examination</small></span></a></div></nav>
<div class="container py-5" style="max-width:860px">
  <div class="stepper">
    <div class="s done"><b><i class="bi bi-check"></i></b> Registration</div><div class="bar"></div>
    <div class="s done"><b><i class="bi bi-check"></i></b> Payment</div><div class="bar"></div>
    <div class="s active"><b>3</b> Confirmation</div><div class="bar"></div>
    <div class="s"><b>4</b> Activate account</div>
  </div>
  <div class="card-x text-center p-4 p-md-5 fade-up">
    <div class="overlay-ico ico-green mx-auto"><i class="bi bi-check-lg"></i></div>
    <h2 class="fw-800 mb-2">Payment successful!</h2>
    <p class="text-ink-2 mb-4">Your payment has been checked and your seat for the <b>NEET Model Exam Series</b> is confirmed.</p>
    <div class="row g-3 text-start mb-4">
      <div class="col-md-6"><div class="bg-soft rounded-3 p-3"><small class="text-ink-3">Registration No.</small><div class="fw-700">NMX26-00142</div></div></div>
      <div class="col-md-6"><div class="bg-soft rounded-3 p-3"><small class="text-ink-3">Amount paid</small><div class="fw-700">₹1,499.00</div></div></div>
      <div class="col-md-6"><div class="bg-soft rounded-3 p-3"><small class="text-ink-3">Transaction ID</small><div class="fw-700">pay_PQx81LmA2bC9</div></div></div>
      <div class="col-md-6"><div class="bg-soft rounded-3 p-3"><small class="text-ink-3">Invoice No.</small><div class="fw-700">INV-2026-0142</div></div></div>
    </div>
    <div class="d-flex flex-column gap-2 text-start mb-4 mx-auto" style="max-width:520px">
      <div class="d-flex gap-2 small"><i class="bi bi-envelope-check text-teal"></i> A payment confirmation and invoice PDF have been sent to <b>aarav.k@gmail.com</b></div>
      <div class="d-flex gap-2 small"><i class="bi bi-key text-teal"></i> An account activation email with a secure link to set your password has been sent</div>
    </div>
    <div class="d-flex flex-wrap gap-2 justify-content-center">
      <a href="{{ route('invoice') }}" class="btn btn-ghost"><i class="bi bi-download me-1"></i> Download invoice</a>
      <a href="{{ route('account.activate') }}" class="btn btn-navy">Activate account <i class="bi bi-arrow-right ms-1"></i></a>
    </div>
  </div>
</div>
@endsection
