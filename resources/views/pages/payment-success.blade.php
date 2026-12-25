@extends('layouts.app')

@section('title', 'Payment Successful — TESTIFY')
@section('body_class', 'bg-soft')

@section('body')
<nav class="navbar site-nav py-2"><div class="container">@include('partials.logo')</div></nav>
<div class="container py-5" style="max-width:860px">
  <div class="stepper">
    <div class="s done"><b><i class="icon-check"></i></b> Registration</div><div class="bar"></div>
    <div class="s done"><b><i class="icon-check"></i></b> Payment</div><div class="bar"></div>
    <div class="s active"><b>3</b> Confirmation</div><div class="bar"></div>
    <div class="s"><b>4</b> Login</div>
  </div>
  <div class="card-x text-center p-4 p-md-5 fade-up">
    <div class="overlay-ico ico-green mx-auto"><i class="icon-check"></i></div>
    <h2 class="fw-800 mb-2">Payment successful!</h2>
    <p class="text-ink-2 mb-4">Your payment has been checked and your seat for the <b>NEET Model Exam Series</b> is confirmed.</p>
    <div class="row g-3 text-start mb-4">
      <div class="col-md-6"><div class="bg-soft rounded-3 p-3"><small class="text-ink-3">Student ID</small><div class="fw-700">STU26-00142</div></div></div>
      <div class="col-md-6"><div class="bg-soft rounded-3 p-3"><small class="text-ink-3">Application No.</small><div class="fw-700">NMX26-00142</div></div></div>
      <div class="col-md-6"><div class="bg-soft rounded-3 p-3"><small class="text-ink-3">Payment status</small><div class="fw-700 text-success"><i class="icon-circle-check"></i> PAID</div></div></div>
      <div class="col-md-6"><div class="bg-soft rounded-3 p-3"><small class="text-ink-3">Amount paid</small><div class="fw-700">₹1,499.00</div></div></div>
      <div class="col-md-6"><div class="bg-soft rounded-3 p-3"><small class="text-ink-3">Transaction ID</small><div class="fw-700">pay_PQx81LmA2bC9</div></div></div>
      <div class="col-md-6"><div class="bg-soft rounded-3 p-3"><small class="text-ink-3">Invoice No.</small><div class="fw-700">INV-2026-0142</div></div></div>
    </div>
    <div class="d-flex flex-column gap-2 text-start mb-4 mx-auto" style="max-width:520px">
      <div class="d-flex gap-2 small"><i class="icon-mail-check text-teal"></i> <span>The payment confirmation and invoice PDF have been sent to <b>aarav.k@gmail.com</b></span></div>
      <div class="d-flex gap-2 small"><i class="icon-key-round text-teal"></i> Your login is active. Use your registered email and password.</div>
    </div>
    <div class="d-flex flex-wrap gap-2 justify-content-center">
      <a href="{{ route('invoice') }}" class="btn btn-ghost"><i class="icon-download me-1"></i> Download invoice</a>
      <a href="{{ route('login') }}" class="btn btn-navy">Log in to dashboard <i class="icon-arrow-right ms-1"></i></a>
    </div>
  </div>
</div>
@endsection
