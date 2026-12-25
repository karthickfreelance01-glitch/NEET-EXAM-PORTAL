@extends('layouts.app')

@section('title', 'Login — TESTIFY')

@section('body')
<div class="auth-wrap">
  <aside class="auth-side">
    <div class="logo-plate">@include('partials.logo')</div>
    <div class="position-relative">
      <h2 class="mb-3">Learn. Practice. Achieve.</h2>
      <p style="color:#C9D5E6;max-width:440px">Log in to check your batch, join live examinations, follow your results and download your scorecard.</p>
      <div class="d-flex gap-4 mt-4">
        <div><div class="font-head fw-700 fs-3 text-white">720</div><small style="color:#F8D77A">Max marks</small></div>
        <div><div class="font-head fw-700 fs-3 text-white">180</div><small style="color:#F8D77A">Questions</small></div>
        <div><div class="font-head fw-700 fs-3 text-white">200</div><small style="color:#F8D77A">Minutes</small></div>
      </div>
    </div>
    <small class="position-relative" style="color:#A9BAD2">{{ config('neet.org.platform') }}</small>
  </aside>
  <main class="auth-main">
    <div class="auth-box">
      <div class="d-lg-none mb-3">@include('partials.logo')</div>
      <h3 class="fw-800 mb-1">Welcome back</h3>
      <p class="text-ink-3 mb-4">Log in to continue to your dashboard.</p>
      <div class="role-tabs mb-4"><button class="active" data-role="student"><i class="icon-graduation-cap me-1"></i> Student</button><button data-role="admin"><i class="icon-shield-check me-1"></i> Administrator</button></div>
      <form id="loginForm" novalidate>
        <div class="mb-3"><label class="form-label" id="idLabel">Registered email</label><div class="input-group"><span class="input-group-text"><i class="icon-user"></i></span><input class="form-control" required id="loginId" placeholder="you@example.com"></div></div>
        <div class="mb-3"><div class="d-flex justify-content-between"><label class="form-label">Password</label><a href="{{ route('password.request') }}" class="small fw-600">Forgot password?</a></div><div class="input-group"><span class="input-group-text"><i class="icon-lock"></i></span><input type="password" class="form-control" required placeholder="••••••••"></div></div>
        <div class="form-check mb-4"><input class="form-check-input" type="checkbox" id="rem" checked><label class="form-check-label small" for="rem">Keep me signed in on this device</label></div>
        <button class="btn btn-navy btn-lg w-100" id="loginBtn">Login to student dashboard</button>
      </form>
      <p class="text-center text-ink-3 small mt-4 mb-0" id="regLine">New student? <a href="{{ route('register') }}" class="fw-600">Register for the model examination</a></p>
      <div class="bg-soft rounded-3 p-3 mt-4 small text-ink-2"><i class="icon-info text-navy me-1"></i> <b>Demo:</b> enter any email and password. Choose Student or Administrator first.</div>
    </div>
  </main>
</div>
@endsection

@push('scripts')
<script>
let role = location.hash === '#admin' ? 'admin' : 'student';
const tabs = document.querySelectorAll('.role-tabs button');
function setRole(r){ role = r; tabs.forEach(b => b.classList.toggle('active', b.dataset.role === r));
  idLabel.textContent = r === 'admin' ? 'Admin email' : 'Registered email';
  loginId.placeholder = r === 'admin' ? 'admin@testify.in' : 'you@example.com';
  loginBtn.textContent = r === 'admin' ? 'Login to admin panel' : 'Login to student dashboard';
  regLine.style.visibility = r === 'admin' ? 'hidden' : 'visible'; }
tabs.forEach(b => b.onclick = () => setRole(b.dataset.role)); setRole(role);
loginForm.addEventListener('submit', e => { e.preventDefault();
  if (!loginForm.checkValidity()) { loginForm.classList.add('was-validated'); return; }
  loginBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Signing in…';
  setTimeout(() => location.href = role === 'admin' ? '{{ route('admin.dashboard') }}' : '{{ route('student.dashboard') }}', 700); });
</script>
@endpush
