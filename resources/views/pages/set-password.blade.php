@extends('layouts.app')

@section('title', 'Activate Account — Macnus NEET Model Examination')
@section('body_class', 'bg-soft d-flex align-items-center')
@section('body_style', 'min-height:100vh')

@section('body')
<div class="container" style="max-width:480px">
  <div class="text-center mb-4"><a href="{{ route('home') }}" class="brand justify-content-center"><span class="brand-mark"><i class="bi bi-heart-pulse"></i></span><span class="text-start">Macnus NEET<small>Model Examination</small></span></a></div>
  <form class="card-x p-4 p-md-5" novalidate data-demo="Account activated! Redirecting to your dashboard…" data-redirect="{{ route('student.dashboard') }}">
    <div class="overlay-ico ico-navy mx-auto" style="width:64px;height:64px;font-size:1.6rem"><i class="bi bi-key"></i></div>
    <h4 class="text-center fw-800 mb-1">Activate your account</h4>
    <p class="text-center text-ink-3 small mb-4">Set a secure password for <b>NMX26-00142</b><br>aarav.k@gmail.com</p>
    <div class="mb-3"><label class="form-label">New password</label><input type="password" class="form-control" required minlength="8"></div>
    <div class="mb-4"><label class="form-label">Confirm password</label><input type="password" class="form-control" required minlength="8"></div>
    <button class="btn btn-navy btn-lg w-100">Activate & continue</button>
    <p class="text-center small text-ink-3 mt-3 mb-0"><i class="bi bi-clock"></i> This activation link expires in 24 hours.</p>
  </form>
</div>
@endsection
