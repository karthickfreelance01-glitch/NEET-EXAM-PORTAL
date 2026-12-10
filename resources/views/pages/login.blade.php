@extends('layouts.app')

@section('title', 'Login — Macnus NEET Model Examination')

@section('body')
<div class="auth-wrap">
  <aside class="auth-side">
    <a href="{{ route('home') }}" class="brand position-relative"><span class="brand-mark"><i class="bi bi-heart-pulse"></i></span><span>Macnus NEET<small>Model Examination</small></span></a>
    <div class="position-relative">
      <span class="pill pill-live mb-3">MODEL EXAM 02 IS LIVE</span>
      <h2 class="mb-3">Your exam, your dashboard,<br>your scorecard, all in one place.</h2>
      <p style="color:#c3d0ea;max-width:440px">Log in to check your batch, join live examinations, follow your results and download your scorecard.</p>
      <div class="d-flex gap-4 mt-4">
        <div><div class="font-head fw-800 fs-3">720</div><small style="color:#9fb4dc">Max marks</small></div>
        <div><div class="font-head fw-800 fs-3">180</div><small style="color:#9fb4dc">Questions</small></div>
        <div><div class="font-head fw-800 fs-3">200</div><small style="color:#9fb4dc">Minutes</small></div>
      </div>
    </div>
    <small class="position-relative" style="color:#8fa3cc">© 2026 Macnus NEET Academy · Independent model test series</small>
  </aside>
  <main class="auth-main">
    <div class="auth-box">
      <a href="{{ route('home') }}" class="brand d-lg-none mb-4"><span class="brand-mark"><i class="bi bi-heart-pulse"></i></span><span>Macnus NEET<small>Model Examination</small></span></a>
      <h3 class="fw-800 mb-1">Welcome back</h3>
      <p class="text-ink-3 mb-4">Log in to continue to your dashboard.</p>
      <div class="role-tabs mb-4"><button class="active" data-role="student"><i class="bi bi-mortarboard me-1"></i> Student</button><button data-role="admin"><i class="bi bi-shield-lock me-1"></i> Administrator</button></div>
      <form id="loginForm" novalidate>
        <div class="mb-3"><label class="form-label" id="idLabel">Email or registration number</label><div class="input-group"><span class="input-group-text"><i class="bi bi-person"></i></span><input class="form-control" required id="loginId" placeholder="e.g. NMX26-00142"></div></div>
        <div class="mb-3"><div class="d-flex justify-content-between"><label class="form-label">Password</label><a href="{{ route('password.request') }}" class="small fw-600">Forgot password?</a></div><div class="input-group"><span class="input-group-text"><i class="bi bi-lock"></i></span><input type="password" class="form-control" required placeholder="••••••••"></div></div>
        <div class="form-check mb-4"><input class="form-check-input" type="checkbox" id="rem" checked><label class="form-check-label small" for="rem">Keep me signed in on this device</label></div>
        <button class="btn btn-navy btn-lg w-100" id="loginBtn">Login to student dashboard</button>
      </form>
      <p class="text-center text-ink-3 small mt-4 mb-0" id="regLine">New student? <a href="{{ route('register') }}" class="fw-600">Register for the model examination</a></p>
      <div class="bg-soft rounded-3 p-3 mt-4 small text-ink-2"><i class="bi bi-info-circle text-navy me-1"></i> <b>Demo:</b> enter any value. Student login opens the student dashboard and Administrator opens the admin panel.</div>
    </div>
  </main>
</div>
@endsection

@push('scripts')
<script>
let role = location.hash === '#admin' ? 'admin' : 'student';
const tabs = document.querySelectorAll('.role-tabs button');
function setRole(r){ role = r; tabs.forEach(b => b.classList.toggle('active', b.dataset.role === r));
  idLabel.textContent = r === 'admin' ? 'Admin email' : 'Email or registration number';
  loginId.placeholder = r === 'admin' ? 'admin@macnusneet.in' : 'e.g. NMX26-00142';
  loginBtn.textContent = r === 'admin' ? 'Login to admin panel' : 'Login to student dashboard';
  regLine.style.visibility = r === 'admin' ? 'hidden' : 'visible'; }
tabs.forEach(b => b.onclick = () => setRole(b.dataset.role)); setRole(role);
loginForm.addEventListener('submit', e => { e.preventDefault();
  if (!loginForm.checkValidity()) { loginForm.classList.add('was-validated'); return; }
  loginBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Signing in…';
  setTimeout(() => location.href = role === 'admin' ? '{{ route('admin.dashboard') }}' : '{{ route('student.dashboard') }}', 700); });
</script>
@endpush
