@extends('layouts.app')

@section('title', 'Terms, Privacy and Refunds — TESTIFY')
@section('body_class', 'bg-soft')

{{-- Starter text. Replace it with the policies your institution has approved. --}}
@section('body')
<nav class="navbar site-nav py-2"><div class="container">@include('partials.logo')<a href="{{ route('home') }}" class="btn btn-ghost btn-sm">Home</a></div></nav>
<div class="container py-5 legal" style="max-width:820px">
  <h2 class="fw-700 mb-2">Terms, privacy and refunds</h2>
  <p>These rules apply to every student who registers for a {{ config('neet.org.name') }} model examination.</p>
  <h4 id="terms">Terms</h4>
  <ul>
    <li>{{ config('neet.org.name') }} conducts independent model examinations for practice. They are not the official NEET (UG) examination.</li>
    <li>Enter correct details at registration. They are printed on your invoice and scorecard.</li>
    <li>Your login is for you only. Do not share it with another person.</li>
    <li>An examination opens only when the administrator starts it. You can submit it once.</li>
    <li>Do not copy, record or share examination questions.</li>
  </ul>
  <h4 id="privacy">Privacy</h4>
  <ul>
    <li>We keep the details you enter at registration, your payment record, your answers and your results.</li>
    <li>We use them to run your examinations, send your invoice and publish your result.</li>
    <li>Payments are handled by Razorpay. Your card and bank details are not stored on this website.</li>
    <li>To correct or remove your details, write to <a href="mailto:{{ config('neet.org.email') }}">{{ config('neet.org.email') }}</a>.</li>
  </ul>
  <h4 id="refund">Refunds</h4>
  <ul>
    <li>You can ask for a refund up to 72 hours before your first examination.</li>
    <li>Approved refunds go back to the original payment method in 5–7 working days.</li>
    <li>No refund is given after you have started an examination.</li>
  </ul>
  <a href="{{ route('register') }}" class="btn btn-gold mt-4">Go to registration</a>
</div>
@include('partials.site-footer')
@endsection
