@extends('layouts.app')

@section('title', 'Forgot Password — Macnus NEET Model Examination')
@section('body_class', 'bg-soft d-flex align-items-center')
@section('body_style', 'min-height:100vh')

@section('body')
<div class="container" style="max-width:460px">
  <div class="text-center mb-4"><a href="{{ route('home') }}" class="brand justify-content-center"><span class="brand-mark"><i class="bi bi-heart-pulse"></i></span><span class="text-start">Macnus NEET<small>Model Examination</small></span></a></div>
  <form class="card-x p-4 p-md-5" novalidate data-demo="If an account exists for that email, a password reset link has been sent.">
    <div class="overlay-ico ico-gold mx-auto" style="width:64px;height:64px;font-size:1.6rem"><i class="bi bi-shield-lock"></i></div>
    <h4 class="text-center fw-800 mb-1">Forgot password?</h4>
    <p class="text-center text-ink-3 small mb-4">Enter your registered email and we'll send you a reset link.</p>
    <div class="mb-4"><label class="form-label">Registered email</label><input type="email" class="form-control" required placeholder="you@example.com"></div>
    <button class="btn btn-navy btn-lg w-100">Send reset link</button>
    <p class="text-center small mt-3 mb-0"><a href="{{ route('login') }}"><i class="bi bi-arrow-left"></i> Back to login</a></p>
  </form>
</div>
@endsection
