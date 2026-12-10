@extends('layouts.app')

@section('title', 'Payment — Macnus NEET Model Examination')
@section('body_class', 'bg-soft')

@section('body')
<nav class="navbar site-nav py-2"><div class="container"><a href="{{ route('home') }}" class="brand"><span class="brand-mark"><i class="bi bi-heart-pulse"></i></span><span>Macnus NEET<small>Model Examination</small></span></a><span class="small text-ink-3"><i class="bi bi-lock-fill text-teal"></i> Secure checkout</span></div></nav>

<div class="container py-5" style="max-width:980px">
  <div class="stepper">
    <div class="s done"><b><i class="bi bi-check"></i></b> Registration</div><div class="bar"></div>
    <div class="s active"><b>2</b> Payment</div><div class="bar"></div>
    <div class="s"><b>3</b> Confirmation</div><div class="bar"></div>
    <div class="s"><b>4</b> Activate account</div>
  </div>

  <div class="alert d-flex gap-3 align-items-center border-0 mb-4" style="background:var(--teal-soft);border-radius:14px">
    <i class="bi bi-check-circle-fill fs-4 text-teal"></i>
    <div><b>Registration saved.</b> Your registration number is <b class="text-navy">NMX26-00142</b>. Pay the fee to confirm your seat.</div>
  </div>

  <div class="row g-4">
    <div class="col-lg-7">
      <div class="card-x">
        <div class="card-x-head"><h5>Candidate details</h5><a href="{{ route('register') }}" class="small fw-600"><i class="bi bi-pencil"></i> Edit</a></div>
        <div class="card-x-body">
          <div class="d-flex gap-3 align-items-center mb-4">
            <span class="avatar avatar-lg" style="background:#123274">AK</span>
            <div><h5 class="mb-0">Aarav Krishnan</h5><div class="text-ink-3 small">aarav.k@gmail.com · +91 98431 22014</div></div>
          </div>
          <dl class="kv">
            <dt>Registration No.</dt><dd>NMX26-00142</dd>
            <dt>Category</dt><dd>OBC-NCL</dd>
            <dt>Plan</dt><dd>Model Exam Series (3 exams)</dd>
            <dt>First exam</dt><dd>NEET Model Examination 01 · 14 Dec 2026</dd>
          </dl>
        </div>
      </div>
      <div class="card-x mt-4 card-x-body">
        <h6 class="mb-3">Accepted payment methods</h6>
        <div class="d-flex flex-wrap gap-2">
          <span class="pill pill-gray py-2 px-3"><i class="bi bi-phone"></i> UPI</span>
          <span class="pill pill-gray py-2 px-3"><i class="bi bi-credit-card"></i> Debit / Credit card</span>
          <span class="pill pill-gray py-2 px-3"><i class="bi bi-bank"></i> Net banking</span>
          <span class="pill pill-gray py-2 px-3"><i class="bi bi-wallet2"></i> Wallets</span>
        </div>
      </div>
    </div>
    <div class="col-lg-5">
      <div class="card-x">
        <div class="card-x-head"><h5>Payment summary</h5><span class="pill pill-gold pill-dot">Unpaid</span></div>
        <div class="card-x-body">
          <div class="d-flex justify-content-between small mb-2"><span class="text-ink-2">Examination fee</span><span>₹1,270.34</span></div>
          <div class="d-flex justify-content-between small mb-2"><span class="text-ink-2">CGST (9%)</span><span>₹114.33</span></div>
          <div class="d-flex justify-content-between small mb-2"><span class="text-ink-2">SGST (9%)</span><span>₹114.33</span></div>
          <hr>
          <div class="d-flex justify-content-between align-items-center mb-4"><b>Total</b><span class="font-head fw-800 fs-3 text-navy">₹1,499.00</span></div>
          <button class="btn btn-navy btn-lg w-100" id="payBtn"><i class="bi bi-lock-fill me-1"></i> Pay ₹1,499 securely</button>
          <div class="text-center mt-3"><small class="text-ink-3">Payments by <b>Razorpay</b> · Order ID <code>order_PQx7Za91</code></small></div>
          <div class="bg-soft rounded-3 p-3 mt-3 small text-ink-2"><i class="bi bi-shield-check text-teal me-1"></i> Your exam access turns on only after our server has checked the payment with Razorpay.</div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Simulated checkout modal -->
<div class="modal fade" id="rzp" tabindex="-1"><div class="modal-dialog modal-dialog-centered" style="max-width:400px"><div class="modal-content overflow-hidden">
  <div class="p-3 text-white" style="background:var(--navy-800)"><div class="d-flex justify-content-between align-items-center"><div class="d-flex gap-2 align-items-center"><span class="brand-mark" style="width:34px;height:34px;font-size:1rem"><i class="bi bi-heart-pulse"></i></span><div><b>Macnus NEET Academy</b><div class="small-xs opacity-75">NEET Model Exam Series</div></div></div><b>₹1,499</b></div></div>
  <div class="p-3" id="rzpBody">
    <div class="ls-up text-ink-3 mb-2">Choose a payment method (demo)</div>
    <div class="d-grid gap-2">
      <button class="btn btn-ghost text-start d-flex align-items-center gap-2" onclick="pay(true)"><i class="bi bi-phone fs-5 text-navy"></i> UPI / QR <span class="ms-auto small text-teal">Simulate success</span></button>
      <button class="btn btn-ghost text-start d-flex align-items-center gap-2" onclick="pay(true)"><i class="bi bi-credit-card fs-5 text-navy"></i> Card <span class="ms-auto small text-teal">Simulate success</span></button>
      <button class="btn btn-ghost text-start d-flex align-items-center gap-2" onclick="pay(false)"><i class="bi bi-bank fs-5 text-navy"></i> Net banking <span class="ms-auto small text-danger">Simulate failure</span></button>
    </div>
  </div>
</div></div></div>
@endsection

@push('scripts')
<script>
const m = new bootstrap.Modal(rzp);
payBtn.onclick = () => m.show();
function pay(ok){
  rzpBody.innerHTML = '<div class="text-center py-4"><div class="spinner-border text-primary mb-3"></div><div class="fw-600">Verifying payment on server…</div><small class="text-ink-3">Checking the Razorpay signature</small></div>';
  setTimeout(() => {
    if (ok) location.href = '{{ route('payment.success') }}';
    else { m.hide(); NEET.toast('Payment failed: the bank declined the transaction. No amount was deducted. Please try again.', 'err', 'Payment failed');
      setTimeout(()=>location.reload(), 2500); }
  }, 1400);
}
</script>
@endpush
