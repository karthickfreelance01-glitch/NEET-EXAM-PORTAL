@extends('layouts.app')

@section('title', 'Student Registration — TESTIFY')
@section('body_class', 'bg-soft')

@section('body')
<nav class="navbar site-nav py-2">
  <div class="container">
    @include('partials.logo')
    <div class="d-flex gap-2 align-items-center"><span class="text-ink-3 small d-none d-sm-inline">Already registered?</span><a href="{{ route('login') }}" class="btn btn-ghost btn-sm">Login</a></div>
  </div>
</nav>

<div class="container py-5">
  <div class="row justify-content-center">
    <div class="col-xl-10">
      <div class="stepper">
        <div class="s active"><b>1</b> Registration</div><div class="bar"></div>
        <div class="s"><b>2</b> Payment</div><div class="bar"></div>
        <div class="s"><b>3</b> Confirmation</div><div class="bar"></div>
        <div class="s"><b>4</b> Login</div>
      </div>

      <div class="row g-4">
        <div class="col-lg-8">
          <form class="card-x" id="regForm" novalidate data-demo="Registration saved. Student ID STU26-00142 and Application No. NMX26-00142 are ready. Opening payment…" data-redirect="{{ route('payment') }}">
            <div class="card-x-head"><div><h5>Student registration form</h5><small class="text-ink-3">Fields marked <span class="text-danger">*</span> are required. Enter details exactly as in your Class X certificate.</small></div></div>
            <div class="card-x-body pt-2">

              <div class="form-section"><i class="icon-user"></i> Personal details</div>
              <div class="row g-3">
                <div class="col-md-8">
                  <div class="row g-3">
                    <div class="col-12"><label class="form-label">Student name <span class="req">*</span></label><input class="form-control" required placeholder="As per Class X certificate"><div class="invalid-feedback">Enter the student's full name.</div></div>
                    <div class="col-md-6"><label class="form-label">Date of birth <span class="req">*</span></label><input type="date" class="form-control" required></div>
                    <div class="col-md-6"><label class="form-label">Gender <span class="req">*</span></label>
                      <select class="form-select" required><option value="">Select</option><option>Male</option><option>Female</option><option>Transgender</option></select></div>
                    <div class="col-md-6"><label class="form-label">Category <span class="req">*</span></label>
                      <select class="form-select" required><option value="">Select category</option><option>General</option><option>OBC-NCL</option><option>SC</option><option>ST</option><option>EWS</option></select></div>
                    <div class="col-md-6"><label class="form-label">Nationality</label><input class="form-control" value="Indian"></div>
                  </div>
                </div>
                <div class="col-md-4">
                  <label class="form-label">Profile photograph <span class="req">*</span></label>
                  <label class="upload-box d-block">
                    <img class="upload-preview mb-2 d-none" id="photoPrev" alt="Preview">
                    <div class="upload-preview mb-2" id="photoPh"><i class="icon-scan-face"></i></div>
                    <div class="small fw-600 text-navy">Upload photo</div>
                    <div class="small-xs text-ink-3">JPG/PNG · max 200 KB<br>Passport size, white background</div>
                    <input type="file" accept="image/*" class="d-none" id="photoInput" required>
                  </label>
                </div>
              </div>

              <div class="form-section"><i class="icon-users"></i> Parent details</div>
              <div class="row g-3">
                <div class="col-md-6"><label class="form-label">Father's name <span class="req">*</span></label><input class="form-control" required></div>
                <div class="col-md-6"><label class="form-label">Mother's name <span class="req">*</span></label><input class="form-control" required></div>
              </div>

              <div class="form-section"><i class="icon-phone"></i> Contact & address</div>
              <div class="row g-3">
                <div class="col-md-6"><label class="form-label">Email address <span class="req">*</span></label><div class="input-group"><span class="input-group-text"><i class="icon-mail"></i></span><input type="email" class="form-control" required placeholder="student@example.com"></div><small class="text-ink-3">You log in with this email. Your invoice is sent here too.</small></div>
                <div class="col-md-6"><label class="form-label">Mobile number <span class="req">*</span></label><div class="input-group"><span class="input-group-text">+91</span><input class="form-control" required pattern="[0-9]{10}" maxlength="10" placeholder="10-digit mobile"></div></div>
                <div class="col-md-6"><label class="form-label">State <span class="req">*</span></label>
                  <select class="form-select" required><option value="">Select state</option><option>Tamil Nadu</option><option>Kerala</option><option>Karnataka</option><option>Andhra Pradesh</option><option>Telangana</option><option>Puducherry</option><option>Maharashtra</option><option>Other</option></select></div>
                <div class="col-md-6"><label class="form-label">City <span class="req">*</span></label><input class="form-control" required></div>
                <div class="col-12"><label class="form-label">Address <span class="req">*</span></label><textarea class="form-control" rows="2" required placeholder="House no., street, area, PIN code"></textarea></div>
              </div>

              <div class="form-section"><i class="icon-notebook-pen"></i> Examination preference</div>
              <div class="row g-3">
                <div class="col-md-6"><label class="form-label">Fee plan <span class="req">*</span></label>
                  <select class="form-select" id="planSel" required><option value="999">Single Model Exam — ₹999</option><option value="1499" selected>Model Exam Series (3 exams) — ₹1,499</option><option value="2499">Complete + Grand Test — ₹2,499</option></select></div>
                <div class="col-md-6"><label class="form-label">Preferred examination</label>
                  <select class="form-select" id="prefExam"></select></div>
              </div>

              <div class="form-section"><i class="icon-shield-check"></i> Account security</div>
              <div class="row g-3">
                <div class="col-md-6"><label class="form-label">Password <span class="req">*</span></label><div class="input-group"><input type="password" class="form-control" id="pw" required minlength="8" placeholder="Minimum 8 characters"><button class="btn btn-ghost" type="button" onclick="pw.type=pw.type==='password'?'text':'password'"><i class="icon-eye"></i></button></div>
                  <div class="progress mt-2" style="height:5px"><div class="progress-bar" id="pwBar" style="width:0"></div></div><small class="text-ink-3" id="pwTxt">Use letters, numbers and a symbol</small></div>
                <div class="col-md-6"><label class="form-label">Confirm password <span class="req">*</span></label><input type="password" class="form-control" required minlength="8" id="pw2"><div class="invalid-feedback">The two passwords must be the same.</div></div>
              </div>

              <div class="form-check mt-4">
                <input class="form-check-input" type="checkbox" id="agree" required>
                <label class="form-check-label small text-ink-2" for="agree">I confirm the details above are correct and accept the <a href="{{ route('policies') }}#terms" target="_blank">terms</a>, <a href="{{ route('policies') }}#refund" target="_blank">refund policy</a> and examination rules. I understand this is an independent model examination, not the official NEET (UG).</label>
              </div>
            </div>
            <div class="card-x-body border-top d-flex justify-content-between align-items-center flex-wrap gap-2">
              <a href="{{ route('home') }}" class="btn btn-ghost"><i class="icon-arrow-left me-1"></i> Back</a>
              <button class="btn btn-navy btn-lg">Save & continue to payment <i class="icon-arrow-right ms-1"></i></button>
            </div>
          </form>
        </div>

        <div class="col-lg-4">
          <div class="sticky-side side-stack">
          <div class="card-x">
            <div class="card-x-head"><h6>Order summary</h6></div>
            <div class="card-x-body">
              <div class="d-flex justify-content-between mb-2 small"><span class="text-ink-2" id="planName">Model Exam Series</span><b id="planAmt">₹1,270.34</b></div>
              <div class="d-flex justify-content-between mb-2 small"><span class="text-ink-2">GST (18%)</span><b id="planGst">₹228.66</b></div>
              <hr>
              <div class="d-flex justify-content-between align-items-center"><span class="fw-700">Total payable</span><span class="font-head fw-800 fs-4 text-navy" id="planTotal">₹1,499</span></div>
              <div class="bg-soft rounded-3 p-3 mt-3 small text-ink-2"><i class="icon-shield-check text-teal me-1"></i> Payment by Razorpay: UPI, cards, net banking and wallets. Your payment is checked on our server before your exam access is turned on.</div>
            </div>
          </div>
          <div class="card-x card-x-body">
            <h6 class="mb-3">After you register</h6>
            <ul class="timeline mb-0">
              <li class="t-teal"><b>Student ID and application number</b><div class="text-ink-3 small">Given as soon as you submit</div></li>
              <li><b>Secure payment</b><div class="text-ink-3 small">Razorpay checkout</div></li>
              <li class="t-gold"><b>Invoice & confirmation</b><div class="text-ink-3 small">PDF invoice sent to your email</div></li>
              <li class="t-rose"><b>Login opens</b><div class="text-ink-3 small">Use your email and the password you set here</div></li>
            </ul>
          </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
photoInput.addEventListener('change', e => {
  const f = e.target.files[0]; if (!f) return;
  if (f.size > 204800) { e.target.value = ''; return NEET.toast('The photo is larger than 200 KB. Choose a smaller one.', 'err'); }
  photoPrev.src = URL.createObjectURL(f); photoPrev.classList.remove('d-none'); photoPh.classList.add('d-none');
});
pw.addEventListener('input', () => {
  const v = pw.value; let s = 0;
  if (v.length >= 8) s++; if (/[A-Z]/.test(v)) s++; if (/[0-9]/.test(v)) s++; if (/[^A-Za-z0-9]/.test(v)) s++;
  const map = [['0%','',"Use letters, numbers and a symbol"],['25%','bg-danger','Weak'],['50%','bg-warning','Fair'],['75%','bg-info','Good'],['100%','bg-success','Strong']];
  pwBar.style.width = map[s][0]; pwBar.className = 'progress-bar ' + map[s][1]; pwTxt.textContent = map[s][2];
});
const same = () => pw2.setCustomValidity(pw2.value === pw.value ? '' : 'different');
pw.addEventListener('input', same); pw2.addEventListener('input', same);
const plans = {999:'Single Model Exam',1499:'Model Exam Series',2499:'Complete + Grand Test'};
const q = new URLSearchParams(location.search).get('plan');
if (q) planSel.value = {single:999,series:1499,complete:2499}[q] || 1499;
function upd(){ const t = +planSel.value, base = t/1.18;
  planName.textContent = plans[t]; planAmt.textContent = '₹'+base.toLocaleString('en-IN',{minimumFractionDigits:2,maximumFractionDigits:2}); planGst.textContent = '₹'+(t-base).toFixed(2); planTotal.textContent = '₹'+t.toLocaleString('en-IN'); }
planSel.addEventListener('change', upd); upd();
NEET.fill(prefExam, NEET.exams.filter(e => e.status === 'Upcoming').map(e => `${e.title} — ${e.date}`));
</script>
@endpush
